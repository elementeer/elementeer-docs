#!/usr/bin/env bash
set -eo pipefail

export PATH="/opt/homebrew/bin:$PATH"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
RED_FIXTURE=0

if [ "${1:-}" = "--red-fixture" ]; then
  RED_FIXTURE=1
elif [ -n "${1:-}" ]; then
  echo "Usage: $0 [--red-fixture]" >&2
  exit 2
fi

TMP_SITE="$(mktemp -d "${TMPDIR:-/tmp}/elm25-docs-site.XXXXXX")"
TMP_FIXTURE=""

cleanup() {
  rm -rf "$TMP_SITE"
  if [ -n "$TMP_FIXTURE" ] && [ -d "$TMP_FIXTURE" ]; then
    rm -rf "$TMP_FIXTURE"
  fi
}
trap cleanup EXIT

TARGET_ROOT="$REPO_ROOT"

if [ "$RED_FIXTURE" -eq 1 ]; then
  TMP_FIXTURE="$(mktemp -d "${TMPDIR:-/tmp}/elm25-docs-red.XXXXXX")"
  cp -R "$REPO_ROOT/README.md" "$REPO_ROOT/mkdocs.yml" "$REPO_ROOT/docs" "$REPO_ROOT/scripts" "$TMP_FIXTURE/"
  cat > "$TMP_FIXTURE/docs/install/red-fixture-bad-truth.md" <<'EOF'
# Red Fixture Bad Product Truth

Elementeer 2.2 is the current release.
Studio is available now for all workspaces.
Active pricing uses Free / Basic / Freelancer / Agency tiers.
EOF
  TARGET_ROOT="$TMP_FIXTURE"
fi

echo "==> Checking derived MCP surface counts artifact"
MCP_ROOT_ARGS=()
RELEASE_MCP_ROOT="/Users/andrelange/Documents/repositories/forgejo/elementeer/.worktrees/elementeer-mcp/elm25-rel252-main"
REVIEWED_MCP_ROOT="/Users/andrelange/Documents/repositories/forgejo/elementeer/.worktrees/elementeer-mcp/elm25-mcp-review"
if [ -n "${ELEMENTEER_MCP_ROOT:-}" ] && [ -d "${ELEMENTEER_MCP_ROOT}" ]; then
  MCP_ROOT_ARGS=(--mcp-root "$ELEMENTEER_MCP_ROOT")
elif [ -d "$RELEASE_MCP_ROOT" ]; then
  MCP_ROOT_ARGS=(--mcp-root "$RELEASE_MCP_ROOT")
elif [ -d "$REVIEWED_MCP_ROOT" ]; then
  MCP_ROOT_ARGS=(--mcp-root "$REVIEWED_MCP_ROOT")
fi
CORE_ROOT_ARGS=()
RELEASE_CORE_ROOT="/Users/andrelange/Documents/repositories/forgejo/elementeer/.worktrees/elementeer/elm25-rel2-main"
if [ -n "${ELEMENTEER_CORE_ROOT:-}" ] && [ -d "${ELEMENTEER_CORE_ROOT}" ]; then
  CORE_ROOT_ARGS=(--core-root "$ELEMENTEER_CORE_ROOT")
elif [ -d "$RELEASE_CORE_ROOT" ]; then
  CORE_ROOT_ARGS=(--core-root "$RELEASE_CORE_ROOT")
fi
if python3 "$REPO_ROOT/scripts/derive-mcp-surface-counts.py" "${MCP_ROOT_ARGS[@]}" "${CORE_ROOT_ARGS[@]}" --check --out "$TARGET_ROOT/docs/reference/derived-surface-counts.json"; then
  :
else
  echo "ERROR: derived-surface-counts.json check failed" >&2
  exit 1
fi

echo "==> Running strict MkDocs build into $TMP_SITE"
mkdocs build --strict -f "$TARGET_ROOT/mkdocs.yml" -d "$TMP_SITE"

echo "==> Running Elementeer 2.5 product truth & count verification"
python3 - "$TARGET_ROOT" <<'PYEOF'
import json
import re
import sys
from pathlib import Path

root = Path(sys.argv[1])
counts_path = root / "docs/reference/derived-surface-counts.json"
counts = json.loads(counts_path.read_text(encoding="utf-8"))

free_count = counts["tools"]["free"]
adv_count = counts["tools"]["advanced_private_beta"]
free_plus_adv_count = counts["tools"]["free_plus_advanced"]
studio_count = counts["tools"]["studio_future_seed"]
total_count = counts["tools"]["total_registered"]
free_registrars = counts["tools"]["registrar_counts"]["free"]
mcp_pkg_ver = counts["source_repos"]["elementeer_mcp"]["package_version"]
cap_domains = counts["capabilities"]["mcp_capability_domains_count"]
shared_caps = counts["capabilities"]["shared_domain_key_capabilities_count"]
core_caps = counts["capabilities"]["core_plugin"]["canonical_capabilities_count"]
core_groups = counts["capabilities"]["core_plugin"]["capability_groups_count"]

errors: list[str] = []

if mcp_pkg_ver != "2.5.2":
    errors.append(f"derived-surface-counts.json package_version={mcp_pkg_ver}, expected 2.5.2")
if (free_count, free_plus_adv_count, total_count, free_registrars) != (153, 285, 286, 42):
    errors.append(
        f"Unexpected derived tool counts: free={free_count}, free+adv={free_plus_adv_count}, "
        f"total={total_count}, free_registrars={free_registrars}"
    )

def check_file(rel: str) -> str:
    p = root / rel
    if not p.exists():
        errors.append(f"Missing required file: {rel}")
        return ""
    return p.read_text(encoding="utf-8")

# 1. Required deliverables wired into mkdocs.yml
mkdocs_text = check_file("mkdocs.yml")
required_nav_files = [
    "use/quickstart.md",
    "install/known-issues.md",
    "install/restore-rollback.md",
    "install/support.md",
]
for rel in required_nav_files:
    check_file(f"docs/{rel}")
    if rel not in mkdocs_text:
        errors.append(f"mkdocs.yml does not wire {rel}")

# 2. Scan all docs + README for forbidden stale claims
all_md_files = [root / "README.md"] + sorted((root / "docs").rglob("*.md"))
for md in all_md_files:
    rel = str(md.relative_to(root))
    text = md.read_text(encoding="utf-8")

    # Strip historical section from changelog.md before scanning for 2.2 release claims
    scan_text = text
    if rel == "docs/changelog.md":
        if "## Elementeer 2.5 (Current Baseline)" not in text or "## Historical Releases (Pre-2.5)" not in text:
            errors.append("docs/changelog.md must distinguish Elementeer 2.5 Current Baseline and Historical Releases (Pre-2.5)")
        scan_text = text.split("## Historical Releases (Pre-2.5)")[0]

    # Forbid 2.2 as current/active Elementeer version (allow WCAG 2.2 and Elementeer Pro 2.2.0)
    for line_no, line in enumerate(scan_text.splitlines(), 1):
        line_clean = re.sub(r"WCAG\s+2\.0,\s*2\.1,\s*2\.2|WCAG\s+2\.2|wcag22aa", "", line, flags=re.I)
        line_clean = re.sub(r"(?:@?elementeer[/-]pro|Pro(?:\s+Addon)?|Advanced(?:\s+`?\([^)]*\)`?|\s+tier)?)[^\n]{0,40}?\bv?2\.2\.0\b", "", line_clean, flags=re.I)
        line_clean = re.sub(r"\bv?2\.2\.0\b[^\n]{0,40}?(?:elementeer[/-]pro|@elementeer/pro|Pro\b|private\s+beta|waitlist)", "", line_clean, flags=re.I)
        if re.search(r"\b(?:v?2\.2(?:\.\d+|x)?)\b", line_clean):
            errors.append(f"{rel}:{line_no}: Forbidden active 2.2 version claim: {line.strip()}")

    # Forbid stale pinned versions and broken archive names in active docs. Only
    # sections 2-3 of the cohort evidence are immutable MCP 2.5.1 history.
    historical_release_lines: set[int] = set()
    if rel == "docs/publish/free-soft-launch-evidence.md":
        in_historical_section = False
        for historical_line_no, historical_line in enumerate(scan_text.splitlines(), 1):
            if historical_line.startswith("## 2. Historical"):
                in_historical_section = True
            elif historical_line.startswith("## 4. Completed"):
                in_historical_section = False
            if in_historical_section:
                historical_release_lines.add(historical_line_no)
    for line_no, line in enumerate(scan_text.splitlines(), 1):
        if re.search(r"\b(?:2\.4\.1|2\.4\.3|2\.1\.10|0\.3\.2)\b|elementeer-plugin\.zip", line):
            errors.append(f"{rel}:{line_no}: Stale pre-release version/artifact reference: {line.strip()}")
        stale_mcp_release = re.search(
            r"elementeer-mcp-v2\.5\.[01]|elementeer-mcp/releases/(?:download|tag)/v2\.5\.[01]",
            line,
        )
        if (stale_mcp_release and line_no not in historical_release_lines) or re.search(
            r"elementeer/releases/(?:download|tag)/v2\.5\.1|releases/download/v2\.5\.1/elementeer\.2\.5\.1\.zip",
            line,
        ):
            errors.append(f"{rel}:{line_no}: Invalid or stale release URL/artifact reference: {line.strip()}")

    # Forbid false Studio availability
    if re.search(r"Studio\s+(?:is|tier\s+is)\s+(?:available\s+now|live\b)", text, re.I):
        errors.append(f"{rel}: Forbidden claim that Studio is currently available")

    # Forbid active Free/Basic/Freelancer/Agency pricing ladder
    for line_no, line in enumerate(text.splitlines(), 1):
        if re.search(r"Basic\s*/\s*Freelancer\s*/\s*Agency|Freelancer\s*/\s*Agency", line):
            if "superseded" not in line.lower() and "historical" not in line.lower():
                errors.append(f"{rel}:{line_no}: Forbidden active Free/Basic/Freelancer/Agency pricing ladder")

    # Forbid claiming Advanced/@elementeer/pro is actively sold/purchasable
    if re.search(r"sold as a perpetual license|Active \(v2\.|Download from \[?elementeer\.xyz/pro", text, re.I):
        errors.append(f"{rel}: Forbidden active/purchasable claim for Advanced/@elementeer/pro")

    # Forbid stale 2.4.2 tool counts / registrar count
    for line_no, line in enumerate(text.splitlines(), 1):
        if re.search(r"\b(?:146|278|279)\b", line) or re.search(r"\b40\s+(?:Free\s+)?registrars\b", line, re.I):
            errors.append(f"{rel}:{line_no}: Stale pre-2.4.3 tool/registrar count: {line.strip()}")

# 3. Verify Elementeer 2.5 baseline & Free / Advanced / Studio truth in core docs
tiers_text = check_file("docs/use/concepts-tiers.md")
for needle in [
    "Elementeer 2.5",
    str(free_count),
    str(adv_count),
    str(total_count),
    "live soft launch",
    "local Elementor Library",
    "site-local API keys",
    "waitlist only",
    "not live or purchasable yet",
    "not currently available",
]:
    if needle.lower() not in tiers_text.lower():
        errors.append(f"docs/use/concepts-tiers.md missing required truth phrase: {needle}")

# 4. Verify derived counts & new 2.4.3 tools across key reference/concept/roadmap docs
count_checks = {
    "docs/reference/mcp-tools.md": [
        str(free_count),
        str(adv_count),
        str(free_plus_adv_count),
        str(studio_count),
        str(total_count),
        str(free_registrars),
        "evaluate_page_editability",
        "publish_page",
        "set_homepage",
        "compose_library_page",
        "patch_composed_page",
        "validate_widget_controls",
        "convert_responsive_controls",
    ],
    "docs/reference/capabilities.md": [str(cap_domains), str(shared_caps), str(core_caps), str(core_groups)],
    "docs/use/concepts-api-keys.md": [str(cap_domains), str(shared_caps), str(core_caps), str(core_groups)],
    "docs/use/concepts-architecture.md": [str(free_count), str(adv_count), str(free_plus_adv_count), str(studio_count), str(total_count), str(free_registrars), str(core_caps), str(core_groups)],
    "docs/publish/roadmap.md": ["Elementeer 2.5", str(free_count), str(adv_count), str(free_plus_adv_count), str(total_count), str(free_registrars), str(cap_domains), str(core_caps), str(core_groups)],
}
for rel, needles in count_checks.items():
    content = check_file(rel)
    for n in needles:
        if not re.search(rf"\b{re.escape(n)}\b", content):
            errors.append(f"{rel} missing derived count {n}")

# 5. Verify Forgejo canonical + GitHub mirror wording & pinned versions in install/roadmap
install_idx = check_file("docs/install/index.md")
for needle in ["git.langevc.com/elementeer", "read-only", "2.5.2", "2.2.0", "0.4.0", "1.0.0", "1.1.3"]:
    if needle.lower() not in install_idx.lower():
        errors.append(f"docs/install/index.md missing pinned/mirror truth: {needle}")

contribute_md = check_file("docs/contribute.md")
if "git.langevc.com/elementeer" not in contribute_md or "read-only" not in contribute_md.lower():
    errors.append("docs/contribute.md missing Forgejo canonical / GitHub read-only mirror wording")

if errors:
    print("FAIL: Product truth verification failed:", file=sys.stderr)
    for err in errors:
        print(f"  - {err}", file=sys.stderr)
    sys.exit(1)

print(
    f"PASS: Elementeer 2.5 product truth & strict MkDocs build verified "
    f"(free={free_count}, advanced={adv_count}, studio_future={studio_count}, total={total_count}, "
    f"domains={cap_domains}, shared_caps={shared_caps}, core_caps={core_caps}, core_groups={core_groups})."
)
PYEOF

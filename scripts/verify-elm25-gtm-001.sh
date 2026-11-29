#!/usr/bin/env bash
set -eo pipefail

export PATH="/Users/andrelange/Library/pnpm:/opt/homebrew/bin:$PATH"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"

RED_FIXTURE=0
RED_CASE="all"

while [ $# -gt 0 ]; do
  case "$1" in
    --red-fixture)
      RED_FIXTURE=1
      if [ -n "${2:-}" ] && [[ "${2}" != -* ]]; then
        RED_CASE="$2"
        shift
      fi
      ;;
    *)
      echo "Usage: $0 [--red-fixture [all|low-clients|telemetry-pii|missing-support|live-tier-claim]]" >&2
      exit 2
      ;;
  esac
  shift
done

DEFAULT_LAUNCH_DIR="/Users/andrelange/workspaces/elementeer-temp/.skillweave/runs/elementeer-2.5-native-delivery-gtm/launch"
LAUNCH_DIR="${ELEMENTEER_LAUNCH_OUT_DIR:-$DEFAULT_LAUNCH_DIR}"

TMP_SITE="$(mktemp -d "${TMPDIR:-/tmp}/elm25-gtm-site.XXXXXX")"
TMP_FIXTURE=""

cleanup() {
  rm -rf "$TMP_SITE"
  if [ -n "$TMP_FIXTURE" ] && [ -d "$TMP_FIXTURE" ]; then
    rm -rf "$TMP_FIXTURE"
  fi
}
trap cleanup EXIT

TARGET_ROOT="$REPO_ROOT"
TARGET_LAUNCH_DIR="$LAUNCH_DIR"

if [ "$RED_FIXTURE" -eq 0 ]; then
  echo "==> [GTM-K1] Running 3-client Free activation cohort proof"
  node "$REPO_ROOT/scripts/run-free-activation-cohort.mjs" --out-dir "$TARGET_LAUNCH_DIR"
else
  echo "==> [--red-fixture=$RED_CASE] Staging isolated red-fixture copy"
  TMP_FIXTURE="$(mktemp -d "${TMPDIR:-/tmp}/elm25-gtm-red.XXXXXX")"
  cp -R "$REPO_ROOT/README.md" "$REPO_ROOT/mkdocs.yml" "$REPO_ROOT/docs" "$REPO_ROOT/scripts" "$TMP_FIXTURE/"
  TARGET_ROOT="$TMP_FIXTURE"
  TARGET_LAUNCH_DIR="$TMP_FIXTURE/launch-out"
  mkdir -p "$TARGET_LAUNCH_DIR"

  if [ -d "$LAUNCH_DIR" ] && [ -f "$LAUNCH_DIR/free-activation-events.jsonl" ]; then
    cp -R "$LAUNCH_DIR/." "$TARGET_LAUNCH_DIR/"
  else
    node "$REPO_ROOT/scripts/run-free-activation-cohort.mjs" --out-dir "$TARGET_LAUNCH_DIR"
  fi

  case "$RED_CASE" in
    all|low-clients)
      python3 - "$TARGET_LAUNCH_DIR" <<'PYEOF'
import json, sys
from pathlib import Path
ldir = Path(sys.argv[1])
rep = json.loads((ldir / "cohort-activation-report.json").read_text())
rep["clientsPassed"] = 2
rep["clients"] = rep["clients"][:2]
(ldir / "cohort-activation-report.json").write_text(json.dumps(rep, indent=2))
ev_lines = [json.loads(l) for l in (ldir / "free-activation-events.jsonl").read_text().splitlines() if l.strip()]
ev_lines = [e for e in ev_lines if e["clientType"] != "antigravity"]
(ldir / "free-activation-events.jsonl").write_text("\n".join(json.dumps(e) for e in ev_lines) + "\n")
PYEOF
      ;;
  esac

  case "$RED_CASE" in
    all|telemetry-pii)
      python3 - "$TARGET_LAUNCH_DIR" <<'PYEOF'
import json, sys
from pathlib import Path
ldir = Path(sys.argv[1])
p = ldir / "free-activation-events.jsonl"
lines = [json.loads(l) for l in p.read_text().splitlines() if l.strip()]
lines[0]["consentGranted"] = False
lines[0]["leakedUrl"] = "https://secret.example.com?apiKey=ek_leak_123"
p.write_text("\n".join(json.dumps(e) for e in lines) + "\n")
PYEOF
      ;;
  esac

  case "$RED_CASE" in
    all|missing-support)
      rm -f "$TARGET_ROOT/docs/install/support.md"
      ;;
  esac

  case "$RED_CASE" in
    all|live-tier-claim)
      cat > "$TARGET_ROOT/docs/publish/red-fixture-live-tier.md" <<'EOF'
# Red Fixture Live Tier Violation

Studio is available now for all workspaces.
Advanced tier is live now and purchasable immediately.
EOF
      ;;
  esac

  if [[ "$RED_CASE" != "all" && "$RED_CASE" != "low-clients" && "$RED_CASE" != "telemetry-pii" && "$RED_CASE" != "missing-support" && "$RED_CASE" != "live-tier-claim" ]]; then
    echo "Unknown --red-fixture case: $RED_CASE" >&2
    exit 2
  fi
fi

echo "==> [GTM-K1 & GTM-K3] Validating telemetry contracts, cohort proof, launch receipt, and tier boundaries"
python3 - "$TARGET_ROOT" "$TARGET_LAUNCH_DIR" <<'PYEOF'
import hashlib
import json
import re
import sys
from datetime import datetime
from pathlib import Path

root = Path(sys.argv[1])
launch_dir = Path(sys.argv[2])
errors: list[str] = []

# ── 1. Validate schema contract metadata ─────────────────────────────
for rel, expected_ver in [
    ("docs/schemas/elementeer-activation-events-v1.schema.json", "elementeer-activation-events/v1"),
    ("docs/schemas/advanced-waitlist-intake-v1.schema.json", "elementeer-advanced-waitlist-intake/v1"),
]:
    sp = root / rel
    if not sp.exists():
        errors.append(f"Missing contract schema: {rel}")
        continue
    schema = json.loads(sp.read_text(encoding="utf-8"))
    contract = schema.get("x-elementeer-contract", {})
    if contract.get("version") != expected_ver:
        errors.append(f"{rel}: x-elementeer-contract.version={contract.get('version')}, expected {expected_ver}")
    for key in ("producer", "consumer", "compatibility", "subjectKind"):
        if not str(contract.get(key, "")).strip():
            errors.append(f"{rel}: missing x-elementeer-contract.{key}")
    if schema.get("additionalProperties") is not False:
        errors.append(f"{rel}: top-level additionalProperties must be false")

# ── 2. Validate emitted activation events against schema ──────────────
events_schema_path = root / "docs/schemas/elementeer-activation-events-v1.schema.json"
events_schema = json.loads(events_schema_path.read_text(encoding="utf-8"))
events_path = launch_dir / "free-activation-events.jsonl"
report_path = launch_dir / "cohort-activation-report.json"
rollback_path = launch_dir / "rollback-plan.json"
receipt_path = launch_dir / "launch-receipt.json"

for p in (events_path, report_path, rollback_path, receipt_path):
    if not p.exists():
        errors.append(f"Missing launch artifact: {p}")

if events_path.exists():
    raw_lines = [ln for ln in events_path.read_text(encoding="utf-8").splitlines() if ln.strip()]
    req_fields = set(events_schema["required"])
    allowed_events = set(events_schema["properties"]["eventName"]["enum"])
    allowed_clients = set(events_schema["properties"]["clientType"]["enum"])
    stack_schema = events_schema["properties"]["stackVersion"]
    stack_req = set(stack_schema["required"])

    # Scan raw JSONL for forbidden credential/PII/URL patterns
    raw_jsonl_text = events_path.read_text(encoding="utf-8")
    for pat_name, pat in [
        ("API key prefix", r"\b(?:ek|elem|sk)_[A-Za-z0-9_-]{4,}"),
        ("URL", r"https?://"),
        ("Email", r"[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}"),
        ("Authorization/Bearer", r"\bBearer\s+[A-Za-z0-9._-]+"),
    ]:
        if re.search(pat, raw_jsonl_text, re.I):
            errors.append(f"GTM-K1 telemetry privacy violation ({pat_name}) detected in free-activation-events.jsonl")

    client_steps: dict[str, set[str]] = {}
    for idx, line in enumerate(raw_lines, 1):
        ev = json.loads(line)
        keys = set(ev.keys())
        if keys != req_fields:
            errors.append(f"free-activation-events.jsonl:{idx}: field mismatch (got={sorted(keys)}, expected={sorted(req_fields)})")
            continue
        if ev["schemaVersion"] != "elementeer-activation-events/v1":
            errors.append(f"free-activation-events.jsonl:{idx}: invalid schemaVersion {ev['schemaVersion']}")
        if not isinstance(ev["eventId"], str) or not re.fullmatch(r"[a-zA-Z0-9._:-]{8,128}", ev["eventId"]):
            errors.append(f"free-activation-events.jsonl:{idx}: invalid eventId {ev['eventId']!r}")
        if ev["eventName"] not in allowed_events:
            errors.append(f"free-activation-events.jsonl:{idx}: invalid eventName {ev['eventName']!r}")
        if ev["clientType"] not in allowed_clients:
            errors.append(f"free-activation-events.jsonl:{idx}: invalid clientType {ev['clientType']!r}")
        if ev["tier"] != "free":
            errors.append(f"free-activation-events.jsonl:{idx}: tier must be 'free', got {ev['tier']!r}")
        if ev["consentGranted"] is not True:
            errors.append(f"free-activation-events.jsonl:{idx}: consentGranted must be true, got {ev['consentGranted']!r}")
        sv = ev["stackVersion"]
        if not isinstance(sv, dict) or set(sv.keys()) != stack_req:
            errors.append(f"free-activation-events.jsonl:{idx}: invalid stackVersion keys {sv!r}")
        else:
            for sk, sval in sv.items():
                if not isinstance(sval, str) or not re.fullmatch(r"[0-9]+\.[0-9]+(?:\.[0-9]+)?", sval):
                    errors.append(f"free-activation-events.jsonl:{idx}: invalid stackVersion.{sk}={sval!r}")
        if not isinstance(ev["durationMs"], int) or isinstance(ev["durationMs"], bool) or ev["durationMs"] < 0:
            errors.append(f"free-activation-events.jsonl:{idx}: invalid durationMs {ev['durationMs']!r}")
        try:
            datetime.fromisoformat(str(ev["timestamp"]).replace("Z", "+00:00"))
        except ValueError:
            errors.append(f"free-activation-events.jsonl:{idx}: invalid ISO timestamp {ev['timestamp']!r}")

        client_steps.setdefault(ev["clientType"], set()).add(ev["eventName"])

    completed_clients = [c for c, steps in client_steps.items() if steps == allowed_events]
    if len(completed_clients) < 3:
        errors.append(
            f"GTM-K1 cohort threshold failed: only {len(completed_clients)} client(s) completed all 4 steps ({completed_clients}); require >= 3"
        )

if report_path.exists():
    rep = json.loads(report_path.read_text(encoding="utf-8"))
    if rep.get("clientsPassed", 0) < 3 or len(rep.get("clients", [])) < 3:
        errors.append(f"cohort-activation-report.json: expected >=3 clientsPassed, got {rep.get('clientsPassed')}")
    if rep.get("elementeerProActive") is not False or rep.get("activationMode") != "standalone-free":
        errors.append("cohort-activation-report.json: must prove pure Free standalone (elementeerProActive=false, activationMode=standalone-free)")
    for c in rep.get("clients", []):
        if c.get("registeredFreeTools") != 153 or c.get("publishGateDecision") != "allow" or c.get("publishedStatus") != "publish":
            errors.append(f"cohort-activation-report.json: client {c.get('clientType')} failed Free/editability/publish assertion")

if rollback_path.exists():
    rb = json.loads(rollback_path.read_text(encoding="utf-8"))
    for k in ("git_revert_cmd", "artifact_pin", "estimated_downtime_sec", "trigger"):
        if not rb.get(k):
            errors.append(f"rollback-plan.json: missing {k}")
    if rb.get("auto_executed") is not False:
        errors.append("rollback-plan.json: auto_executed must be false")

if receipt_path.exists():
    rcpt = json.loads(receipt_path.read_text(encoding="utf-8"))
    if rcpt.get("outcome") != "success":
        errors.append(f"launch-receipt.json: outcome={rcpt.get('outcome')}, expected 'success'")
    if not rcpt.get("commands"):
        errors.append("launch-receipt.json: commands must be non-empty")
    if not rcpt.get("artifact") or not rcpt.get("target") or not rcpt.get("provenance"):
        errors.append("launch-receipt.json: missing artifact, target, or provenance")
    digest = rcpt.get("digest", "")
    without_digest = {k: v for k, v in rcpt.items() if k != "digest"}
    canonical = json.dumps(without_digest, sort_keys=True, separators=(",", ":"), ensure_ascii=False)
    expected_digest = hashlib.sha256(canonical.encode("utf-8")).hexdigest()
    if digest != expected_digest:
        errors.append(f"launch-receipt.json: SHA-256 seal mismatch ({digest} != {expected_digest})")

# ── 3. GTM-K2: Required launch docs exist & are wired into mkdocs.yml ─
mkdocs_text = (root / "mkdocs.yml").read_text(encoding="utf-8") if (root / "mkdocs.yml").exists() else ""
required_launch_docs = [
    "install/quickstart-free.md",
    "use/quickstart.md",
    "install/restore-rollback.md",
    "install/known-issues.md",
    "install/support.md",
    "publish/free-soft-launch.md",
    "publish/free-soft-launch-evidence.md",
    "use/advanced-waitlist.md",
]
for rel in required_launch_docs:
    if not (root / "docs" / rel).exists():
        errors.append(f"GTM-K2 missing required doc: docs/{rel}")
    if rel not in mkdocs_text:
        errors.append(f"GTM-K2 doc not wired in mkdocs.yml: {rel}")

# ── 4. GTM-K3: Scan ALL README.md and docs/**/*.md for live Studio/Advanced claims ─
all_md = [root / "README.md"] + sorted((root / "docs").rglob("*.md"))
for md in all_md:
    if not md.exists():
        continue
    rel = str(md.relative_to(root))
    text = md.read_text(encoding="utf-8")
    for line_no, line in enumerate(text.splitlines(), 1):
        if re.search(r"\bstudio(?:\s+tier)?\s+is\s+(?:now\s+)?(?:available|live|generally\s+available|released|enabled)\b", line, re.I):
            errors.append(f"GTM-K3 {rel}:{line_no}: Studio represented as live/available: {line.strip()}")
        if re.search(r"\badvanced(?:\s+tier)?\s+is\s+(?:now\s+)?(?:available|live|purchasable|generally\s+available|open\s+for\s+purchase)\b", line, re.I):
            errors.append(f"GTM-K3 {rel}:{line_no}: Paid Advanced represented as live/available: {line.strip()}")
        if re.search(r"\b(?:buy|purchase)\s+elementeer\s+advanced\s+now\b", line, re.I):
            errors.append(f"GTM-K3 {rel}:{line_no}: Paid Advanced purchase claim: {line.strip()}")

if errors:
    print("FAIL: ELM25-GTM-001 verification failed:", file=sys.stderr)
    for err in errors:
        print(f"  - {err}", file=sys.stderr)
    sys.exit(1)

print("PASS: GTM-K1 (3-client cohort + telemetry + sealed receipt) and GTM-K3 (tier boundary scan) verified.")
PYEOF

echo "==> [GTM-K2] Running verify-elm25-docs-001.sh and strict MkDocs build"
if [ "$RED_FIXTURE" -eq 1 ]; then
  # Copy derived-surface-counts check against TARGET_ROOT + strict mkdocs build
  python3 "$REPO_ROOT/scripts/derive-mcp-surface-counts.py" --mcp-root "${ELEMENTEER_MCP_ROOT:-/Users/andrelange/Documents/repositories/forgejo/elementeer/.worktrees/elementeer-mcp/elm25-rel2-main}" --check --out "$TARGET_ROOT/docs/reference/derived-surface-counts.json"
  mkdocs build --strict -f "$TARGET_ROOT/mkdocs.yml" -d "$TMP_SITE"
else
  PYTHONDONTWRITEBYTECODE=1 bash -eo pipefail "$REPO_ROOT/scripts/verify-elm25-docs-001.sh"
  mkdocs build --strict -f "$TARGET_ROOT/mkdocs.yml" -d "$TMP_SITE"
fi

echo "PASS: ELM25-GTM-001 launch gate passed (GTM-K1, GTM-K2, GTM-K3)."

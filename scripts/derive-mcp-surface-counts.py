#!/usr/bin/env python3
"""Derive deterministic MCP tool and capability surface counts from elementeer-mcp."""

from __future__ import annotations

import argparse
import glob
import json
import os
import re
import sys
from pathlib import Path


# The retired Capacium distribution manifest was removed from the MCP repository
# in 2.5.2. Its product-domain catalog remains part of the Elementeer 2.5 docs
# contract and is retained here for deterministic documentation verification.
MCP_CAPABILITY_DOMAINS = [
    "site-audit", "stack-bootstrap", "site-foundation", "design-system",
    "content-structure", "theme-structure", "library-operations",
    "media-operations", "plugin-stack-context", "governance", "ally",
    "translate", "lms", "charity", "booking", "voxel", "diagnostics",
    "workflow-orchestration", "site-settings", "seo-operations",
    "performance-operations", "ecommerce-operations",
]


def resolve_repo_root(arg_value: str | None, env_var: str, sibling_name: str, sentinel: str) -> Path | None:
    if arg_value:
        p = Path(arg_value).expanduser().resolve()
        return p if (p / sentinel).exists() else None
    env_val = os.environ.get(env_var)
    if env_val:
        p = Path(env_val).expanduser().resolve()
        return p if (p / sentinel).exists() else None

    script_dir = Path(__file__).resolve().parent
    docs_root = script_dir.parent
    candidates = [
        docs_root.parent / sibling_name,
        docs_root.parent.parent / sibling_name,
        docs_root.parent.parent.parent / sibling_name,
    ]
    if sibling_name == "elementeer-mcp":
        # Prefer the Elementeer 2.5 released/reviewed MCP worktrees when present alongside canonical worktrees
        candidates.insert(
            0,
            docs_root.parent.parent / "elementeer-mcp" / "elm25-rel2-main",
        )
        candidates.insert(
            1,
            docs_root.parent.parent.parent / ".worktrees" / "elementeer-mcp" / "elm25-rel2-main",
        )
        candidates.insert(
            2,
            docs_root.parent.parent / "elementeer-mcp" / "elm25-mcp-review",
        )
        candidates.insert(
            3,
            docs_root.parent.parent.parent / ".worktrees" / "elementeer-mcp" / "elm25-mcp-review",
        )
    for cand in candidates:
        resolved = cand.resolve()
        if (resolved / sentinel).exists():
            return resolved
    return None


def parse_registrars(index_ts: str, array_name: str) -> list[str]:
    match = re.search(rf"const {array_name}\s*=\s*\[(.*?)\]\s*as const;", index_ts, re.S)
    if not match:
        raise RuntimeError(f"Could not locate {array_name} in tools/index.ts")
    return re.findall(r"\b(register\w+)\b", match.group(1))


def parse_imports(index_ts: str) -> dict[str, str]:
    mapping: dict[str, str] = {}
    pattern = re.compile(r"import\s*\{([^}]+)\}\s*from\s*['\"]\.\/([^'\"]+)\.js['\"];")
    for match in pattern.finditer(index_ts):
        funcs = [fn.strip() for fn in match.group(1).split(",") if fn.strip()]
        module_file = f"{match.group(2)}.ts"
        for fn in funcs:
            mapping[fn] = module_file
    return mapping


def extract_function_body(source: str, func_name: str) -> str:
    match = re.search(rf"export function {re.escape(func_name)}\b\s*\(", source)
    if not match:
        raise RuntimeError(f"Could not find exported function {func_name}")
    # Walk past parameter list (...)
    idx = match.end()
    paren_depth = 1
    while idx < len(source) and paren_depth > 0:
        if source[idx] == "(":
            paren_depth += 1
        elif source[idx] == ")":
            paren_depth -= 1
        idx += 1
    # Find opening brace of function body after optional return type annotation
    brace_idx = source.find("{", idx)
    if brace_idx == -1:
        raise RuntimeError(f"Could not find body brace for {func_name}")
    idx = brace_idx + 1
    depth = 1
    while idx < len(source) and depth > 0:
        ch = source[idx]
        if ch == "{":
            depth += 1
        elif ch == "}":
            depth -= 1
        idx += 1
    return source[brace_idx + 1 : idx]


def extract_tools_for_registrar(tools_dir: Path, module_file: str, registrar_name: str) -> list[str]:
    source = (tools_dir / module_file).read_text(encoding="utf-8")

    if registrar_name == "registerModuleWizards":
        defs_match = re.search(r"const wizardDefinitions[^=]*=\s*\[(.*?)\];", source, re.S)
        if not defs_match:
            raise RuntimeError("Could not parse wizardDefinitions in wizards.ts")
        return [f"wizard_{wid}" for wid in re.findall(r"id:\s*'([^']+)'", defs_match.group(1))]

    if registrar_name in ("registerFreeWizardTools", "registerAdvancedWizardTools"):
        # wizard.ts splits registerWizardTools via multiple includeFree / includeAdvanced blocks
        body = extract_function_body(source, "registerWizardTools")
        flag = "includeFree" if registrar_name == "registerFreeWizardTools" else "includeAdvanced"
        tools: list[str] = []
        for flag_match in re.finditer(rf"if\s*\(\s*{flag}\s*\)\s*\{{", body):
            idx = flag_match.end()
            depth = 1
            while idx < len(body) and depth > 0:
                if body[idx] == "{":
                    depth += 1
                elif body[idx] == "}":
                    depth -= 1
                idx += 1
            block = body[flag_match.end() : idx]
            tools.extend(re.findall(r"server\.(?:tool|registerTool)\(\s*['\"]([^'\"]+)['\"]", block))
        return tools

    body = extract_function_body(source, registrar_name)
    return re.findall(r"server\.(?:tool|registerTool)\(\s*['\"]([^'\"]+)['\"]", body)


def parse_ts_string_array(source: str, const_name: str) -> list[str]:
    match = re.search(
        rf"export const {re.escape(const_name)}(?:\s*:[^=]+)?\s*=\s*\[(.*?)\]\s*(?:as const)?;",
        source,
        re.S,
    )
    if not match:
        raise RuntimeError(f"Could not parse {const_name}")
    return re.findall(r"'([^']+)'", match.group(1))


def parse_capability_yaml(cap_yaml: str) -> dict[str, object]:
    version_match = re.search(r"^version:\s*([^\s#]+)", cap_yaml, re.M)
    node_match = re.search(r"node:\s*['\"]?([^'\"\n]+)['\"]?", cap_yaml)
    caps_match = re.search(r"capabilities:\n((?:\s+-\s+[^\n]+\n)+)", cap_yaml)
    caps = re.findall(r"^\s+-\s+([^\s#]+)", caps_match.group(1), re.M) if caps_match else []
    return {
        "capability_yaml_version": version_match.group(1) if version_match else None,
        "node_runtime_constraint": node_match.group(1).strip() if node_match else None,
        "capability_domains": caps,
        "capability_domains_count": len(caps),
    }


def parse_core_capabilities(core_root: Path | None) -> dict[str, object] | None:
    if not core_root:
        return None
    cap_php_path = core_root / "includes/Auth/Capabilities.php"
    if not cap_php_path.exists():
        return None
    cap_php = cap_php_path.read_text(encoding="utf-8")

    all_match = re.search(r"public const ALL = \[(.*?)\];", cap_php, re.S)
    legacy_match = re.search(r"public const LEGACY = \[(.*?)\];", cap_php, re.S)
    groups_match = re.search(r"public const GROUPS = \[(.*?)\];", cap_php, re.S)

    all_caps = re.findall(r"'([^']+)'", all_match.group(1)) if all_match else []
    legacy_caps = re.findall(r"'([^']+)'", legacy_match.group(1)) if legacy_match else []
    groups = re.findall(r"'([^']+)'\s*=>\s*\[", groups_match.group(1)) if groups_match else []

    return {
        "source_file": "includes/Auth/Capabilities.php",
        "canonical_capabilities_count": len(all_caps),
        "capability_groups_count": len(groups),
        "legacy_capabilities_count": len(legacy_caps),
        "capability_groups": groups,
    }


def derive_counts(mcp_root: Path, core_root: Path | None) -> dict[str, object]:
    tools_dir = mcp_root / "mcp-server/src/tools"
    index_ts = (tools_dir / "index.ts").read_text(encoding="utf-8")
    pkg_json = json.loads((mcp_root / "package.json").read_text(encoding="utf-8"))
    cap_yaml_path = mcp_root / "capability.yaml"
    cap_yaml_text = cap_yaml_path.read_text(encoding="utf-8") if cap_yaml_path.exists() else ""
    auth_ts_text = (mcp_root / "shared/src/types/auth.ts").read_text(encoding="utf-8")

    imports = parse_imports(index_ts)
    free_regs = parse_registrars(index_ts, "FREE_TOOL_REGISTRARS")
    adv_regs = parse_registrars(index_ts, "ADVANCED_TOOL_REGISTRARS")
    studio_regs = parse_registrars(index_ts, "STUDIO_FUTURE_TOOL_REGISTRARS")

    free_tools = [t for fn in free_regs for t in extract_tools_for_registrar(tools_dir, imports[fn], fn)]
    adv_tools = [t for fn in adv_regs for t in extract_tools_for_registrar(tools_dir, imports[fn], fn)]
    studio_tools = [t for fn in studio_regs for t in extract_tools_for_registrar(tools_dir, imports[fn], fn)]

    all_registered = free_tools + adv_tools + studio_tools
    if len(all_registered) != len(set(all_registered)):
        raise RuntimeError("Duplicate registered tool names detected across tiers")

    # Cross-check against raw server.tool/registerTool calls across all *.ts tool files
    raw_calls = []
    for ts_file in sorted(glob.glob(str(tools_dir / "*.ts"))):
        txt = Path(ts_file).read_text(encoding="utf-8")
        if os.path.basename(ts_file) == "wizards.ts":
            continue
        raw_calls.extend(re.findall(r"server\.(?:tool|registerTool)\(\s*['\"]([^'\"]+)['\"]", txt))

    domain_caps = parse_ts_string_array(auth_ts_text, "DOMAIN_KEY_CAPABILITIES")
    legacy_caps = parse_ts_string_array(auth_ts_text, "LEGACY_KEY_CAPABILITIES")
    default_caps = parse_ts_string_array(auth_ts_text, "DEFAULT_KEY_CAPABILITIES")
    if cap_yaml_text:
        cap_yaml_info = parse_capability_yaml(cap_yaml_text)
    else:
        cap_yaml_info = {
            "capability_yaml_version": None,
            "node_runtime_constraint": ">=22",
            "capability_domains": MCP_CAPABILITY_DOMAINS,
            "capability_domains_count": len(MCP_CAPABILITY_DOMAINS),
        }

    result: dict[str, object] = {
        "schema_version": "1.0.0",
        "product_baseline": "Elementeer 2.5",
        "source_repos": {
            "elementeer_mcp": {
                "package_version": pkg_json.get("version"),
                "capability_yaml_version": cap_yaml_info["capability_yaml_version"],
                "node_runtime_constraint": cap_yaml_info["node_runtime_constraint"],
            }
        },
        "tools": {
            "free": len(free_tools),
            "advanced_private_beta": len(adv_tools),
            "studio_future_seed": len(studio_tools),
            "free_plus_advanced": len(free_tools) + len(adv_tools),
            "total_registered": len(all_registered),
            "registrar_counts": {
                "free": len(free_regs),
                "advanced": len(adv_regs),
                "studio_future": len(studio_regs),
            },
            "studio_future_tool_names": studio_tools,
        },
        "capabilities": {
            "mcp_capability_domains_count": cap_yaml_info["capability_domains_count"],
            "mcp_capability_domains": cap_yaml_info["capability_domains"],
            "shared_domain_key_capabilities_count": len(domain_caps),
            "shared_legacy_key_capabilities_count": len(legacy_caps),
            "shared_default_key_capabilities_count": len(default_caps),
        },
    }

    core_caps = parse_core_capabilities(core_root)
    if core_caps is not None:
        result["capabilities"]["core_plugin"] = core_caps  # type: ignore[index]

    return result


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--mcp-root", help="Path to elementeer-mcp repository")
    parser.add_argument("--core-root", help="Optional path to elementeer WordPress plugin repository")
    parser.add_argument(
        "--out",
        default="docs/reference/derived-surface-counts.json",
        help="Output JSON path relative to repo root or absolute",
    )
    parser.add_argument(
        "--check",
        action="store_true",
        help="Verify existing --out JSON matches freshly derived counts without writing",
    )
    args = parser.parse_args()

    mcp_root = resolve_repo_root(
        args.mcp_root,
        "ELEMENTEER_MCP_ROOT",
        "elementeer-mcp",
        "mcp-server/src/tools/index.ts",
    )
    if mcp_root is None:
        print("ERROR: Could not locate elementeer-mcp repository.", file=sys.stderr)
        return 1

    core_root = resolve_repo_root(
        args.core_root,
        "ELEMENTEER_CORE_ROOT",
        "elementeer",
        "includes/Auth/Capabilities.php",
    )
    derived = derive_counts(mcp_root, core_root)
    rendered = json.dumps(derived, indent=2) + "\n"

    out_path = Path(args.out)
    if args.check:
        if not out_path.exists():
            print(f"ERROR: Missing artifact {out_path}", file=sys.stderr)
            return 1
        existing = out_path.read_text(encoding="utf-8")
        if existing != rendered:
            print(f"ERROR: {out_path} is out of sync with derived counts.", file=sys.stderr)
            return 1
        print(
            f"OK: {out_path} matches derived counts "
            f"(free={derived['tools']['free']}, advanced={derived['tools']['advanced_private_beta']}, "
            f"studio_future={derived['tools']['studio_future_seed']}, total={derived['tools']['total_registered']})."
        )
        return 0

    out_path.parent.mkdir(parents=True, exist_ok=True)
    out_path.write_text(rendered, encoding="utf-8")
    print(f"Wrote {out_path}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())

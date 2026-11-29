# Open-Core Model

Elementeer 2.5 uses an open-core model. The protocol and WordPress Core plugin are open source under **Free**, while deeper workflow automation (**Advanced**, upcoming private paid beta — waitlist only) and future cross-site orchestration (**Studio**, deferred — not available) are proprietary.

## What's Open Source (Free)

### MCP Server — Apache 2.0
The `@elementeer/mcp` npm package (`2.5.1`) is licensed under Apache 2.0:

```bash
# Canonical Forgejo source
git clone https://git.langevc.com/elementeer/elementeer-mcp.git
# Or read-only GitHub mirror
git clone https://github.com/elementeer/elementeer-mcp.git
```

It contains the MCP protocol server (`153` Free-tier tools), Zod validation schemas, REST API client, CLI (`init`, `sites`, `version`), and local multi-site configuration.

### WordPress Core Plugin — GPL-2.0-or-later
The core `elementeer` WordPress plugin (`2.5.2`) is licensed under the GPL:

- Install on unlimited WordPress sites
- Modify and redistribute under GPL terms
- Exposes `/wp-json/elementeer/v1/`, site-local API keys, **66 canonical capabilities across 23 groups**, and L0–L3 governance

## What's Proprietary

### Elementeer Pro (`@elementeer/pro` / `elementeer-pro` `2.2.0`) — Advanced (Waitlist Only)
The **Advanced** workflow layer (**132 additional MCP tools**) is proprietary and is currently an **upcoming private paid beta (waitlist only — NOT live or purchasable yet)**. Planned capabilities include WooCommerce CRUD, AI batch translation, Amelia booking CRUD, Change Queue, environment staging, `wizard_theme_builder`, design token extraction, output critique, Critical CSS, and AI image generation.

### Studio Tier — Deferred (Not Available)
The **Studio** tier (cross-site cloud library, control plane, and policy engine) is **deferred** and **not currently available**.

## Why Open-Core?

- **Free delivers real value.** `153` registered MCP tools for unlimited sites is a complete native Elementor delivery toolkit.
- **No lock-in.** Open MCP protocol + GPL WordPress Core plugin.
- **Inspectable security.** Audit every REST endpoint and capability check directly.

## License Summary

| Component | License | Canonical Forgejo / Public Mirror |
|-----------|---------|-----------------------------------|
| MCP Server (`@elementeer/mcp` `2.5.1`) | Apache 2.0 | `git.langevc.com/elementeer/elementeer-mcp` / [github.com/elementeer/elementeer-mcp](https://github.com/elementeer/elementeer-mcp) |
| WordPress Plugin (`elementeer` `2.5.2`) | GPL | `git.langevc.com/elementeer/elementeer` / [github.com/elementeer/elementeer](https://github.com/elementeer/elementeer) |
| Elementeer Bridge (`0.4.0`) | Apache 2.0 | `git.langevc.com/elementeer/elementeer-bridge` / [github.com/elementeer/elementeer-bridge](https://github.com/elementeer/elementeer-bridge) |
| Elementeer Specs (`1.0.0`) | Contracts / Schemas | `git.langevc.com/elementeer/elementeer-specs` / [github.com/elementeer/elementeer-specs](https://github.com/elementeer/elementeer-specs) |
| `@elementeer/pro` (`2.2.0`) | Proprietary | Private (`git.langevc.com/elementeer/elementeer-pro` — upcoming paid beta, waitlist only) |
| Documentation | CC BY 4.0 | `git.langevc.com/elementeer/elementeer-docs` / [github.com/elementeer/elementeer-docs](https://github.com/elementeer/elementeer-docs) |

See the [License](../legal/license.md) page for full details.

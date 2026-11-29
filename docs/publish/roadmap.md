# Roadmap

Elementeer's development roadmap from the **Elementeer 2.5** Free soft-launch baseline through the upcoming **Advanced** private paid beta and deferred **Studio** tier.

## Current Baseline: Elementeer 2.5 (Free Soft Launch)

Elementeer 2.5 establishes native, reusable, editor-friendly Elementor delivery as a unified contract across Core (`2.5.1`), MCP (`2.5.0`), Bridge (`0.4.0`), Specs (`1.0.0`), and Voxel (`1.1.3`):

- **153 Free MCP tools** (`42` Free registrars) in `@elementeer/mcp` `2.5.0` (**285** Free+Advanced; **286 total** registered tools including 1 Studio-future seed)
- **22 MCP capability domains** (`capability.yaml`), **27 shared MCP domain key capabilities**, and **66 WordPress plugin capabilities across 23 groups**
- **Native-first delivery (`native-elementor`):** Editability and publish gates (`evaluate_page_editability`, `publish_page`, `set_homepage`), library-first composition & granular delta patching (`compose_library_page`, `patch_composed_page`), typed responsive/widget control validation (`validate_widget_controls`, `convert_responsive_controls`), and Bridge Playwright visual/editor verification (`0.4.0`)
- **Site-local API keys & L0–L3 governance:** Keys generated and scoped directly in WordPress (**Settings → Elementeer → API Keys**)
- **5 supported MCP clients:** Claude Desktop, Cursor, OpenCode, Antigravity, and Codex CLI
- **Soft-launch operational readiness:** Compatibility matrix, [Known Issues & Limitations](../install/known-issues.md), [Restore & Rollback Guide](../install/restore-rollback.md), and [Support Intake](../install/support.md)

---

## Up Next: Advanced Tier (Upcoming Private Paid Beta — Waitlist Only)

**Status:** **Waitlist only — NOT live or purchasable yet.**

The **Advanced** workflow layer (`elementeer-pro` `2.2.0`, **132 additional MCP tools**) will enter private paid beta only after commercial runtime gates are complete:

- Server-side entitlement enforcement, license issuance/activation/revocation, checkout, and subscription lifecycle
- Secure Pro artifact and update distribution with Free fallback/downgrade behavior
- **Workflow & creation depth:** `wizard_theme_builder`, `advanced_creator_mode`, `extract_design_tokens`, `plan_brand_adaptation`, `critique_elementor_output`
- **Governed operations:** Change Queue (`queue_change`, `review_change`, `apply_change`), environment staging/promotion, and template versioning
- **Ecosystem depth:** Full WooCommerce CRUD, Amelia booking CRUD, AI batch translation, Critical CSS, and curated Elementeer Library import

Join the Advanced waitlist via [Support Intake](../install/support.md).

---

## Deferred: Studio Tier (Not Currently Available)

**Status:** **Deferred — NOT currently available.** Out of scope for Elementeer 2.5.

Studio is the planned future cross-site, cloud-library, and delivery orchestration layer (`1` internal seed tool `suggest_pipeline_path`):

- Cloud template library across sites and accounts
- Centralized multi-site control plane and organizational policy engine
- Cross-site delivery pipelines and batch portfolio orchestration

---

## Pinned Version Support (Elementeer 2.5)

| Component | Pinned Version | Status | Canonical Forgejo / Read-Only GitHub Mirror |
|-----------|---------------|--------|--------------------------------------------|
| **Elementeer Core Plugin** | `2.5.1` | Current (Free soft launch) | `git.langevc.com/elementeer/elementeer` / `github.com/elementeer/elementeer` |
| **Elementeer MCP Server** | `2.5.0` | Current (Free soft launch) | `git.langevc.com/elementeer/elementeer-mcp` / `github.com/elementeer/elementeer-mcp` |
| **Elementeer Bridge** | `0.4.0` | Current (Companion runtime) | `git.langevc.com/elementeer/elementeer-bridge` / `github.com/elementeer/elementeer-bridge` |
| **Elementeer Specs** | `1.0.0` | Current (Cross-product contracts) | `git.langevc.com/elementeer/elementeer-specs` / `github.com/elementeer/elementeer-specs` |
| **Voxel Addon** | `1.1.3` | Current (WordPress `6.5+`) | `git.langevc.com/elementeer/elementeer-addon-voxel` |
| **Elementeer Pro Addon** | `2.2.0` | Upcoming private paid beta (waitlist only) | `git.langevc.com/elementeer/elementeer-pro` (private) |

## Feedback & Issue Tracking

- **Public Issue Tracker (GitHub Mirror):** [github.com/elementeer/elementeer-mcp/issues](https://github.com/elementeer/elementeer-mcp/issues)
- **Canonical Source (Forgejo):** [git.langevc.com/elementeer](https://git.langevc.com/elementeer)
- **Support & Advanced Waitlist:** [Support Intake](../install/support.md)

# Changelog

All notable releases and baseline changes for Elementeer.

## Elementeer 2.5 (Current Baseline)

Elementeer 2.5 establishes the unified native Elementor delivery baseline and Free soft-launch surface, pinning compatible component versions across the stack:

- **Pinned Stack:** Core WordPress Plugin `2.5.2`, MCP Server `@elementeer/mcp` `2.5.1`, Pro Addon `2.2.0` (private paid-beta surface, waitlist only), Bridge `0.4.0`, Specs `1.0.0`, Voxel Addon `1.1.3`.
- **Native-First Delivery Contract:** `native-elementor` default production mode with editability gates (`evaluate_page_editability`, `publish_page`, `set_homepage`), library-first composition (`compose_library_page`, `patch_composed_page`), typed control validation (`validate_widget_controls`, `convert_responsive_controls`), and Bridge Playwright render verification (`0.4.0`).
- **Exact Derived MCP Surface:** **153 Free tools** (`42` Free registrars), **132 Advanced tools** (`285` Free+Advanced; upcoming private paid beta, waitlist only), and **1 Studio-future seed tool** (deferred; not available) — **286 total registered MCP tools** across **22 MCP capability domains** (`capability.yaml`), **27 shared MCP domain key capabilities**, and **66 WordPress Core plugin capabilities across 23 groups**.
- **Tier Alignment (Free / Advanced / Studio):**
  - **Free** is live for soft launch with native page/section/widget delivery, local Elementor Library operations, and site-local API keys.
  - **Advanced** is an upcoming private paid-beta workflow layer (waitlist only; not purchasable yet).
  - **Studio** is a deferred future cross-site/cloud orchestration layer (not currently available).
- **Soft-Launch Operational Docs:** Added explicit compatibility matrix, [Known Issues & Native-Page Limitations](install/known-issues.md), [Restore & Rollback Guide](install/restore-rollback.md), and [Support Intake](install/support.md).

---

## Historical Releases (Pre-2.5)

> The entries below are retained strictly as historical records and do **not** represent the current release baseline.

### v2.4.x Series (Historical Intermediate Releases)

- **Core `2.4.0`–`2.4.1` / MCP `2.4.0`–`2.4.3` / Bridge `0.3.0`–`0.3.2`:** Added delta widget patching (`patch_widget`, `apply_content_map`, `session_begin` / rollback), page diffing (`diff_pages`), projection resource caching, screenshot verification (`request_screenshot`), and canonical domain capability normalization.

### v2.2.0 (Historical — July 2026)

#### Added (Historical)

- **Creator Mode** — compose Elementor pages from section templates with structural role matching.
- **Theme Builder Wizard** — automated creation of Elementor Theme Builder templates with display conditions.
- **Brand Setup Wizard** — single-command brand configuration: Elementor Kit colors, typography, site logo, and homepage assignment.
- **Navigation Menu CRUD** — create, read, update, delete for menus, menu items, and locations.
- **Media Management** — upload, stock image search/sideload, metadata updates, media audit.
- **SEO Multi-Plugin** — unified interface for Yoast, RankMath, SEOPress, and AIOSEO.
- **Performance Tools** — Elementor CSS cache flush, database cleanup, performance reports.
- **Global Styles** — Elementor Kit colors, typography, buttons, forms, and custom CSS.
- **Ecosystem Adapters** — Voxel, booking, LMS, charity, accessibility (WCAG 2.0 / 2.1 / 2.2), and translation detection.
- **Agent Support** — Claude Desktop, Cursor, OpenCode, Antigravity, Codex CLI setup guides.

### v2.1.0 (Historical — April 2026)

- Multi-site configuration support in `~/.elementeer/config.json`
- Environment variable configuration (`ELEMENTEER_SITE_URL`, `ELEMENTEER_API_KEY`)
- Zod input validation and per-level governance rate limiting

### v2.0.0 (Historical — January 2026)

- Initial public release of the WordPress REST API (`/wp-json/elementeer/v1/`), MCP server (`@elementeer/mcp`), L0–L3 governance model, and capability-based API keys.

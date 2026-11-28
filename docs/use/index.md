# Using Elementeer

Elementeer 2.5 connects AI agents to Elementor through the Model Context Protocol. This section covers the concepts, guides, integrations, and agent setup you need for native Elementor delivery.

## Core Concepts

- **[Architecture](concepts-architecture.md)** — Layered system from AI agent to Elementor 3.28+, with Zod validation, site-local API keys, and Bridge render verification
- **[API Keys & Capabilities](concepts-api-keys.md)** — **66** WordPress plugin capabilities across **23** groups (**22** MCP capability domains; **27** shared domain key capabilities)
- **[Governance Model](concepts-governance.md)** — L0–L3 tiers from instant reads to consent-required operations, with local snapshots
- **[Product Tiers](concepts-tiers.md)** — **Free** (**153** tools, live soft launch), **Advanced** (**+132** tools, `285` combined, upcoming private paid beta — waitlist only), and **Studio** (deferred, not available)

## Quickstart

New to Elementeer 2.5? Start here:

[:octicons-arrow-right-24: Quickstart Guide](quickstart.md)

## Feature Guides

### Site Building (Free Core & Workflows)
- **[Template Library](guides/templates.md)** — List, import, export, duplicate, and organize your local Elementor Library
- **[Creator Mode](guides/creator-mode.md)** — Creator Light page composition from your local Elementor Library
- **[Brand Setup Wizard](guides/brand-setup.md)** — Configure colors, typography, logo, and homepage in one operation
- **[Theme Builder Wizard](guides/theme-builder.md)** — Structural header/footer/single/archive concepts (`wizard_theme_builder` is part of the upcoming **Advanced** private paid beta)

### Content & Media
- **[Navigation Menus](guides/menus.md)** — Full CRUD for menus, items, and location assignments
- **[Media Management](guides/media.md)** — Upload, manage metadata, and audit media library (AI image generation & stock sideloading are part of the upcoming **Advanced** private paid beta)

### Diagnostics & Optimization
- **[Site Assessment](guides/assessment.md)** — 10-category analysis with prioritized recommendations
- **[SEO Operations](guides/seo.md)** — Multi-plugin support for Yoast, RankMath, SEOPress, and AIOSEO
- **[Performance](guides/performance.md)** — Cache management, performance reports, and cleanup (Critical CSS is part of the upcoming **Advanced** private paid beta)
- **[Global Styles](guides/global-styles.md)** — Read/write Elementor Kit colors, typography, buttons, forms, and custom CSS

## Integrations

| Integration | Tier | What It Covers |
|------------|------|---------------|
| [WooCommerce](integrations/woocommerce.md) | Advanced (Waitlist Only) | Full product, order, category, and store settings CRUD |
| [Voxel Marketplace](integrations/voxel.md) | Free / Advanced (Waitlist) | Post types, taxonomies, listings (Free); Pro marketplace workflows (Advanced) |
| [Booking Systems](integrations/booking.md) | Free / Advanced (Waitlist) | Booking plugin detection & reads (Free); Amelia booking CRUD (Advanced) |
| [LMS Platforms](integrations/lms.md) | Free | LearnDash, Tutor LMS — course structure and enrollment inspection |
| [Charity Plugins](integrations/charity.md) | Free | GiveWP, Charitable — forms, donations, campaigns |
| [Accessibility](integrations/accessibility.md) | Free | WCAG scanning, Ally integration, remediation workflows |
| [Translation](integrations/translation.md) | Free / Advanced (Waitlist) | WPML, Polylang — coverage analysis (Free); AI batch translation (Advanced) |

## Agent Setup

Connect Elementeer to your AI agent:

- **[Claude Desktop](agents/claude.md)** — `claude_desktop_config.json` setup
- **[Cursor](agents/cursor.md)** — `~/.cursor/mcp.json` configuration
- **[OpenCode](agents/opencode.md)** — MCP server config for the open-source CLI agent
- **[Antigravity](agents/antigravity.md)** — Antigravity MCP configuration
- **[Codex CLI](agents/codex.md)** — Terminal-native setup with environment variables

## Troubleshooting & Operational Safety

- **[Agent Troubleshooting](troubleshooting.md)** — MCP connection problems, tool discovery failures, and governance blocks
- **[Known Issues & Limitations](../install/known-issues.md)** — Native-page editability rules and platform boundaries
- **[Restore & Rollback](../install/restore-rollback.md)** — Delta session rollback, snapshots, and version pinning
- **[Support Intake](../install/support.md)** — Bug reporting checklist and Advanced private beta waitlist

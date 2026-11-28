---
hide:
  - toc
---

# Elementeer 2.5 — Agent-native Elementor delivery.

Elementeer connects AI agents to Elementor through the Model Context Protocol (MCP) — delivering native, editable pages, sections, and widgets against your local Elementor Library with capability-scoped governance.

<div class="grid cards" markdown>

-   :material-rocket-launch:{ .lg .middle } __Get Started in 5 Minutes__

    ---

    Install the WordPress plugin (`2.4.1`) and MCP server (`2.4.3`), generate a site-local API key, and run your first assessment.

    [:octicons-arrow-right-24: Quickstart](use/quickstart.md)

-   :material-puzzle:{ .lg .middle } __153 Free Tools__

    ---

    Native page/section/widget delivery, local Elementor Library CRUD, site assessment, global styles, SEO, navigation, media, and diagnostics.

    [:octicons-arrow-right-24: Tool Reference](reference/mcp-tools.md)

-   :material-shield-check:{ .lg .middle } __Safe by Design__

    ---

    L0–L3 governance model with site-local API key capabilities (`66` plugin capabilities across `23` groups; `22` MCP capability domains). Reads are instant, writes are intentional.

    [:octicons-arrow-right-24: Governance](use/concepts-governance.md)

-   :material-storefront:{ .lg .middle } __Elementor-Ecosystem First__

    ---

    Adapters for Elementor addons, Voxel, booking systems, LMS platforms, charity plugins, accessibility, and SEO — built for real WordPress stacks.

    [:octicons-arrow-right-24: Integrations](use/index.md#integrations)

-   :material-robot:{ .lg .middle } __Agent-Native Protocol__

    ---

    Works with Claude Desktop, Cursor, OpenCode, Antigravity, and Codex CLI. One typed MCP protocol across your local sites.

    [:octicons-arrow-right-24: Agent Setup](use/agents/claude.md)

-   :material-download:{ .lg .middle } __Free Soft Launch Now__

    ---

    **Free** is live now with unlimited sites and no billing required. **Advanced** is an upcoming private paid beta (waitlist only); **Studio** is deferred.

    [:octicons-arrow-right-24: Product Tiers](use/concepts-tiers.md)

</div>

---

## Product Packaging (Elementeer 2.5)

| Tier | Status | Scope |
|------|--------|-------|
| **Free** | **Live (Soft Launch)** | **153 MCP tools** — native page/section/widget delivery (`native-elementor`), local Elementor Library, brand setup, site assessment, and site-local API keys |
| **Advanced** | **Upcoming Private Paid Beta (Waitlist Only — Not Purchasable)** | **+132 MCP tools** (`285` combined) — Theme Builder automation, Change Queue, WooCommerce CRUD, AI translation, snapshots & critique workflows |
| **Studio** | **Deferred (Not Available)** | Future cross-site orchestration, cloud library, and policy control plane (`1` future seed tool; out of scope for 2.5) |

---

## How it works

```mermaid
graph LR
    A[AI Agent<br>Claude / Cursor / OpenCode] -->|MCP Protocol| B[Elementeer MCP Server 2.4.3<br>Node.js 22+ / TypeScript]
    B -->|REST API + Site-Local Key| C[WordPress Plugin 2.4.1<br>PHP 8.0+]
    C -->|Elementor API| D[Elementor 3.28+<br>+ Local Library]
    C -->|WordPress API| E[WordPress 6.0+<br>Plugins & Themes]
```

1. **Install** the WordPress plugin (`2.4.1`) on your site and `@elementeer/mcp` (`2.4.3`) on your machine.
2. **Generate** a site-local API key under **Settings → Elementeer → API Keys**.
3. **Connect** your AI agent via MCP and verify native editability and render output.
4. **Ship safely** — review [Known Issues & Limitations](install/known-issues.md) and [Restore & Rollback](install/restore-rollback.md).

[:octicons-arrow-right-24: Install now](install/index.md)

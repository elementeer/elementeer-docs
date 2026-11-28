# Architecture

Elementeer 2.5 is a layered system that connects AI agents to Elementor-powered WordPress sites through typed MCP contracts, site-local capability checks, and native Elementor delivery gates.

## System Layers

```mermaid
graph TD
    A[AI Agent<br>Claude / Cursor / OpenCode / Antigravity / Codex] -->|MCP Protocol<br>stdio transport| B[MCP Server 2.4.3<br>Node.js 22+ / TypeScript]
    B -->|Zod Schema<br>Validation| C[JSON-RPC Layer]
    C -->|Authenticated REST API<br>Site-Local Key| D[WordPress Plugin 2.4.1<br>PHP 8.0+]
    D -->|Elementor API| E[Elementor 3.28+<br>Widgets / Local Library / Kits]
    D -->|WordPress API| F[WordPress 6.0+<br>Posts / Pages / Media]
    D -->|Companion Bridge| G[Elementeer Bridge 0.3.2<br>Playwright Render Evidence]
```

### Layer 1: AI Agent
The agent (Claude Desktop, Cursor, OpenCode, Antigravity, Codex CLI) communicates via the **Model Context Protocol** over stdio transport using structured JSON-RPC requests.

### Layer 2: MCP Server (`@elementeer/mcp` `2.4.3`)
The `@elementeer/mcp` package (`Node.js >=22`):

- Registers tools by product tier (`153` Free across `42` registrars, `132` Advanced [private paid beta, waitlist only; `285` combined], `1` Studio-future seed [deferred; `286` total])
- Validates tool inputs with Zod schemas before sending HTTP requests
- Authenticates requests using site-local API keys from `~/.elementeer/config.json` or `ELEMENTEER_API_KEY`
- Supports local multi-site switching (`list_sites`, `switch_site`) without cloud coupling

### Layer 3: WordPress REST API (`elementeer` `2.4.1`)
The WordPress Core plugin exposes `/wp-json/elementeer/v1/` and enforces:

- Site-local API key verification against **66 canonical plugin capabilities across 23 groups**
- Governance tier rules (`L0`–`L3`) and pre-write structural validation
- Native Elementor document integrity (`native-elementor` default mode)

### Layer 4: Elementeer Bridge (`0.3.2`)
Elementeer Bridge provides runtime inspection and Playwright viewport screenshot verification (`request_screenshot`) so delivery is verified in a real browser rather than relying on API write status alone.

## Tool Distribution (Derived from Source)

| Tier | Status in 2.5 | Registered MCP Tools | Scope |
|------|---------------|---------------------|-------|
| **Free** | **Live (Soft Launch)** | **153** | Native page/section/widget delivery, editability/publish gates, library composition, local Elementor Library CRUD, delta sessions, site assessment, brand setup, SEO, navigation, media, performance, diagnostics, and module wizards |
| **Advanced** | **Upcoming Private Paid Beta (Waitlist Only)** | **132** (`285` combined) | Theme Builder automation, Change Queue, WooCommerce CRUD, Amelia CRUD, AI batch translation, design tokens, critique/adaptation, and Critical CSS |
| **Studio** | **Deferred (Not Available)** | **1** future seed (`286` total) | Cross-site cloud library, control plane, and policy orchestration (`suggest_pipeline_path` seed only; unavailable in 2.5) |

The exact counts are generated reproducibly by `scripts/derive-mcp-surface-counts.py` into [`derived-surface-counts.json`](../reference/derived-surface-counts.json).

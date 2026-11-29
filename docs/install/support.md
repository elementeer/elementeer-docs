# Support Intake

Use this guide when reporting bugs, requesting compatibility help for the Elementeer 2.5 Free soft launch, or joining the Advanced private paid-beta waitlist.

## Canonical vs. Public Issue Channels

Elementeer source repositories are developed on our canonical Forgejo host (`git.langevc.com/elementeer/`) and mirrored read-only to GitHub (`github.com/elementeer/`) for public visibility, releases, and issue tracking:

| Channel | Purpose | Link |
|---------|---------|------|
| **MCP Server Issues (Public)** | MCP tools, client setup, Zod schema errors | [github.com/elementeer/elementeer-mcp/issues](https://github.com/elementeer/elementeer-mcp/issues) |
| **Core Plugin Issues (Public)** | WordPress REST API, Elementor writes, API keys | [github.com/elementeer/elementeer/issues](https://github.com/elementeer/elementeer/issues) |
| **Docs Issues (Public)** | Documentation gaps or inaccuracies | [github.com/elementeer/elementeer-docs/issues](https://github.com/elementeer/elementeer-docs/issues) |
| **Canonical Source (Forgejo)** | Upstream source & maintainer workflows | [git.langevc.com/elementeer](https://git.langevc.com/elementeer) |
| **Direct Email / Waitlist** | Security reports & Advanced beta waitlist | [hello@elementeer.xyz](mailto:hello@elementeer.xyz) |

---

## Free Soft-Launch Bug Report Checklist

To resolve issues quickly, include the following environment metadata in every bug report:

1. **Pinned component versions:**
   - Elementeer Core Plugin (`elementeer`): e.g. `2.5.1`
   - Elementeer MCP Server (`@elementeer/mcp`): e.g. `2.5.0`
   - Elementeer Bridge (if used): e.g. `0.4.0`
   - Elementeer Specs (if referenced): e.g. `1.0.0`
   - Elementeer Addon Voxel (if used): e.g. `1.1.3`
2. **Runtime stack versions:**
   - WordPress version (e.g. `6.7`)
   - Elementor version and whether Elementor Pro is active (e.g. `3.28+`)
   - PHP version (e.g. `8.2`)
   - Node.js version (`node --version`, `22+`)
   - MCP client (Claude Desktop, Cursor, OpenCode, Antigravity, or Codex CLI)
3. **Sanitized diagnostic output:**
   - Output of `get_site_info` / `assess_site` (or `curl -s https://your-site.com/wp-json/elementeer/v1/site`)
   - Exact MCP tool name and sanitized input payload
   - Expected vs. actual behavior and any Elementor editor recovery messages

!!! danger "Never share API keys or private site secrets"
    Redact all `elem_` / `ek_` API keys, WordPress credentials, and confidential client URLs or content before posting in public GitHub issues.

---

## Advanced Private Paid-Beta Waitlist

- **Status:** **Upcoming private paid beta (waitlist only — NOT live or purchasable yet).**
- Commercial licensing, checkout, billing, and paid support SLAs are not live during the Elementeer 2.5 Free soft launch.
- To request early-access consideration for the Advanced workflow beta, contact [hello@elementeer.xyz](mailto:hello@elementeer.xyz) with your agency/site profile and target workflows (e.g. Theme Builder automation, WooCommerce, Change Queue).

## Studio Tier

- **Status:** **Deferred (NOT currently available).** Cross-site cloud library and control-plane requests are tracked as future roadmap input only.

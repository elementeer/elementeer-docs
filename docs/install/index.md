# Install Elementeer

Elementeer 2.5 ships in two core parts: a WordPress plugin that runs on your site, and an MCP server (`@elementeer/mcp`) that runs on your machine. This page covers installation options, prerequisites, and the pinned compatibility matrix.

## What you're installing

| Component | What it does | Where it runs |
|-----------|-------------|---------------|
| **Elementeer WordPress Plugin** (`elementeer`) | Exposes `/wp-json/elementeer/v1/`, enforces site-local API keys, capability governance, and native Elementor writes | Your WordPress site |
| **Elementeer MCP Server** (`@elementeer/mcp`) | Translates MCP protocol commands into authenticated REST API calls; handles Zod validation and tool registration | Your local machine or CI/CD runner |

## Pinned Compatibility Matrix (Elementeer 2.5)

Elementeer 2.5 is the current soft-launch baseline for Free native page, section, and widget delivery using the local Elementor Library and site-local API keys.

| Component | Pinned Version | Status / Availability | Canonical Source (Forgejo) | Public Read-Only Mirror (GitHub) |
|-----------|---------------|----------------------|----------------------------|----------------------------------|
| **Elementeer Core Plugin** (`elementeer`) | `2.5.1` | **Free** — live soft launch | `git.langevc.com/elementeer/elementeer` | `github.com/elementeer/elementeer` |
| **Elementeer MCP Server** (`@elementeer/mcp`) | `2.5.0` | **Free** — live soft launch (GitHub & Forgejo Release tarball) | `git.langevc.com/elementeer/elementeer-mcp` | `github.com/elementeer/elementeer-mcp` |
| **Elementeer Pro Addon** (`@elementeer/pro`) | `2.2.0` | **Advanced** — upcoming private paid beta (waitlist only; not purchasable) | `git.langevc.com/elementeer/elementeer-pro` (private) | Private |
| **Elementeer Bridge** (`elementeer-bridge`) | `0.4.0` | Companion runtime & Playwright acceptance bridge | `git.langevc.com/elementeer/elementeer-bridge` | `github.com/elementeer/elementeer-bridge` |
| **Elementeer Specs** (`elementeer-specs`) | `1.0.0` | Cross-product JSON schemas, capability IDs, and contract fixtures | `git.langevc.com/elementeer/elementeer-specs` | `github.com/elementeer/elementeer-specs` |
| **Voxel Addon** (`elementeer-addon-voxel`) | `1.1.3` | Voxel extension (requires WordPress `6.5+`) | `git.langevc.com/elementeer/elementeer-addon-voxel` | — |

### Runtime Requirements

- **WordPress:** `6.0+` (`6.5+` for Voxel addon; tested reference baseline: `6.7`)
- **Elementor:** `3.28+` (Free or Pro; Elementor Pro required for Theme Builder templates)
- **PHP:** `8.0+` (tested reference baseline: `8.2`)
- **Node.js:** `22+` (`>=22` per `elementeer-mcp/capability.yaml`)
- **MCP Client:** Any Model Context Protocol client (Claude Desktop, Cursor, OpenCode, Antigravity, Codex CLI)

!!! info "Elementor Pro not required for Free core"
    Elementeer 2.5 Free works with both Elementor Free and Elementor Pro. The Free tier
    includes **153 registered MCP tools** covering native page/section/widget delivery,
    local Elementor Library CRUD, site assessment, global styles, SEO, navigation, and media.

!!! note "Canonical Forgejo vs. Read-Only GitHub Mirrors"
    Canonical development and release tagging happen on Forgejo (`git.langevc.com/elementeer/`).
    The public `github.com/elementeer/` repositories are **read-only distribution mirrors** for
    visibility, ZIP releases, and public issue tracking.

## Two installation approaches

### Approach 1: Standalone WordPress plugin

Install the Elementeer plugin on each WordPress site you want to manage. This is the standard approach for production sites.

1. [Install the WordPress plugin](plugin.md) on your site
2. [Install the MCP server](mcp.md) on your machine
3. [Configure the CLI](cli.md) with your site URL and site-local API key

### Approach 2: Embedded (for plugin developers)

If you're building a WordPress plugin or theme that uses Elementeer internally, you can embed the Elementeer plugin as a Composer dependency:

```json
{
    "require": {
        "elementeer/elementeer-plugin": "^2.5"
    }
}
```

Embedded installations inherit Elementeer's REST API without requiring end users to install the plugin separately. See [Addon Development](../publish/addon-development.md) for details.

## Installation order

1. Install the **WordPress plugin** (`2.5.1`) first — the MCP server needs a live WordPress site to connect to
2. Generate a **site-local API key** under **Settings → Elementeer → API Keys**
3. Install the **MCP server** (`@elementeer/mcp` `2.5.0`) and configure it with your site URL and key
4. Configure your **AI agent** to use the Elementeer MCP server
5. Review [Known Issues & Limitations](known-issues.md) and [Restore & Rollback](restore-rollback.md) before production edits

Continue to [WordPress Plugin](plugin.md) to begin.

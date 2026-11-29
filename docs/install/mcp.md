# MCP Server Installation

The Elementeer MCP Server (`@elementeer/mcp` `2.5.1`) is a Node.js (`>=22`) package that runs locally on your machine or in a CI/CD environment. It implements the Model Context Protocol and translates agent commands into authenticated REST API calls to your WordPress site.

!!! note "Distributed via GitHub & Forgejo Releases"
    `@elementeer/mcp` is published as an installable npm release tarball on [GitHub Releases](https://github.com/elementeer/elementeer-mcp/releases/tag/v2.5.1) and [Forgejo Releases](https://git.langevc.com/elementeer/elementeer-mcp/releases) (not on the public `npmjs.org` registry). Install directly from the release tarball URL below.

## Global Installation

Install the pinned MCP server tarball globally with `npm`:

```bash
npm install -g https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.1/elementeer-mcp-v2.5.1.tgz
```

Verify the installation:

```bash
elementeer-mcp --version
```

Create a starter local config and verify configured sites:

```bash
elementeer-mcp init
elementeer-mcp sites
```

## npx Usage (No Installation)

If you prefer not to install globally, run via `npx` using the release tarball URL:

```bash
npx -y --package=https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.1/elementeer-mcp-v2.5.1.tgz elementeer-mcp --version
```

This is useful for CI/CD pipelines and ephemeral environments where you want a pinned package version without a global install. If `@elementeer/mcp` is already installed globally, you can also run `elementeer-mcp` directly.

## Configuration

Create or edit `~/.elementeer/config.json`:

```json
{
  "sites": [
    {
      "id": "default",
      "name": "My Elementor Site",
      "url": "https://your-site.com",
      "apiKey": "elem_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
      "activationMode": "standalone-free",
      "default": true
    }
  ]
}
```

The MCP server reads this file on startup. Set `"activationMode": "standalone-free"` to expose the **153 Free-tier tools** only. You can also configure single-site credentials with environment variables:

| Variable | Description |
|----------|-------------|
| `ELEMENTEER_SITE_URL` | Your WordPress site URL (overrides config) |
| `ELEMENTEER_API_KEY` | Your site-local Elementeer API key (overrides config) |
| `ELEMENTEER_LOG_LEVEL` | Logging verbosity: `debug`, `info`, `warn`, `error` |

## Local Multi-Site Configuration

Manage multiple locally configured WordPress sites from a single MCP config:

```json
{
  "sites": [
    {
      "id": "production",
      "name": "Production",
      "url": "https://production.example.com",
      "apiKey": "elem_prod_xxxxxxxxxx",
      "activationMode": "standalone-free",
      "default": true
    },
    {
      "id": "staging",
      "name": "Staging",
      "url": "https://staging.example.com",
      "apiKey": "elem_stage_xxxxxxxxxx",
      "activationMode": "standalone-free"
    }
  ]
}
```

Switch sites inside your agent session using the `switch_site` and `list_sites` MCP tools. (Local multi-site switching in `config.json` is an operator convenience, not the deferred Studio cloud control plane.)

## Testing the Connection

1. Verify the WordPress REST endpoint directly:

```bash
curl -s -H "Authorization: Bearer elem_your_key_here" https://your-site.com/wp-json/elementeer/v1/site | jq .
```

2. In your connected MCP client (Claude Desktop, Cursor, OpenCode, Antigravity, or Codex CLI), run `get_site_info` or `verify_tool_registration` to confirm WordPress, Elementor (`3.28+`), and API key capabilities are detected.

If the check fails, see [Troubleshooting](troubleshooting.md) and [Known Issues & Limitations](known-issues.md).

# Quickstart

Get Elementeer 2.5 running in five minutes. You'll install the WordPress plugin (`2.5.1`), generate a site-local API key, configure `@elementeer/mcp` (`2.5.0`), and run your first site assessment and native page check.

## 1. Install the WordPress Plugin (`2.5.1`)

Download [`elementeer.2.5.1.zip`](https://github.com/elementeer/elementeer/releases/download/v2.5.1/elementeer.2.5.1.zip) (`v2.5.1`) from the [GitHub mirror releases](https://github.com/elementeer/elementeer/releases/tag/v2.5.1) (or [Forgejo canonical releases](https://git.langevc.com/elementeer/elementeer/releases)), upload it via **Plugins → Add New → Upload Plugin**, and activate it.

```bash
# Or clone from canonical Forgejo (or read-only GitHub mirror)
git clone https://git.langevc.com/elementeer/elementeer.git wp-content/plugins/elementeer
```

### Verify Installation

```bash
curl -s https://your-site.com/wp-json/elementeer/v1/site | jq .
```

You should see your WordPress version (`6.0+`), Elementor version (`3.28+`), and active theme.

!!! info "Full plugin install guide"
    See [WordPress Plugin Installation](../install/plugin.md) for detailed steps, permissions, and troubleshooting.

## 2. Generate a Site-Local API Key

1. Go to **Settings → Elementeer** in WordPress admin
2. Click the **API Keys** tab
3. Click **Add New Key**
4. Name it (e.g., "Claude Desktop")
5. Select the capabilities needed for your workflow (for example, read scopes + `content-structure:write`, `library-operations:write`, `design-system:write`)
6. Click **Generate Key**
7. **Copy the key immediately** — it won't be shown again

## 3. Install the MCP Server (`2.5.0`)

Requires **Node.js 22+**. `@elementeer/mcp` is distributed via GitHub & Forgejo Releases (not public `npmjs.org`):

```bash
npm install -g https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz
```

Verify the installation:

```bash
elementeer-mcp --version
```

## 4. Configure the Connection

Create `~/.elementeer/config.json` (or run `elementeer-mcp init` and edit the generated file):

```json
{
  "sites": [
    {
      "id": "default",
      "name": "My WordPress Site",
      "url": "https://your-site.com",
      "apiKey": "elem_paste_your_key_here",
      "activationMode": "standalone-free",
      "default": true
    }
  ]
}
```

Or use environment variables:

```bash
export ELEMENTEER_SITE_URL="https://your-site.com"
export ELEMENTEER_API_KEY="elem_your_key_here"
```

## 5. Connect Your AI Agent

Choose your agent:

=== "Claude Desktop"
    Add to `claude_desktop_config.json`:
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "npx",
          "args": [
            "-y",
            "--package=https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz",
            "elementeer-mcp"
          ],
          "env": {
            "ELEMENTEER_SITE_URL": "https://your-site.com",
            "ELEMENTEER_API_KEY": "elem_your_key_here"
          }
        }
      }
    }
    ```

=== "Cursor"
    Add to `~/.cursor/mcp.json`:
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "npx",
          "args": [
            "-y",
            "--package=https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz",
            "elementeer-mcp"
          ],
          "env": {
            "ELEMENTEER_SITE_URL": "https://your-site.com",
            "ELEMENTEER_API_KEY": "elem_your_key_here"
          }
        }
      }
    }
    ```

=== "OpenCode"
    Add to your OpenCode MCP config:
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "npx",
          "args": [
            "-y",
            "--package=https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz",
            "elementeer-mcp"
          ],
          "env": {
            "ELEMENTEER_SITE_URL": "https://your-site.com",
            "ELEMENTEER_API_KEY": "elem_your_key_here"
          }
        }
      }
    }
    ```

Restart your agent after configuration.

## 6. Run Your First Commands

Ask your AI agent:

```
Verify my Elementeer site connection with get_site_info and run assess_site.
```

The agent inspects your WordPress and Elementor versions, lists local Elementor Library templates and pages, checks SEO/performance status, and returns prioritized recommendations.

To build or edit a native Elementor page safely:

```
List my local Elementor templates, compose a native landing page from sections, and validate the write before saving.
```

## What's Next

- **[Known Issues & Native-Page Limitations](../install/known-issues.md)** — `native-elementor` editability rules and verification gates
- **[Restore & Rollback Guide](../install/restore-rollback.md)** — delta session rollback, snapshots, and version pinning
- **[Support Intake](../install/support.md)** — bug report checklist and Advanced beta waitlist
- **[Architecture Overview](concepts-architecture.md)** — understand how Elementeer 2.5 works under the hood

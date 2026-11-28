# Free Soft-Launch Quickstart (Elementeer 2.5)

Elementeer 2.5 **Free** is live now with **zero registration, zero account, and zero waitlist**. Install the pinned Core plugin and `@elementeer/mcp` server, generate a site-local API key in WordPress, and run your first native Elementor page build in minutes.

## Pinned Immutable Release Artifacts (`P10` Ledger)

Verify downloaded artifacts against the immutable Elementeer 2.5 release ledger before installation:

| Component | Pinned Version | Artifact Filename | Size (bytes) | SHA-256 Digest |
|-----------|----------------|-------------------|--------------|----------------|
| **Elementeer Core Plugin** | `2.4.1` | `elementeer.2.4.1.zip` | `185755` | `38ab84d09ef82666eb4ab9e0133c89a65434a375ad754c681d18270869f44359` |
| **Elementeer MCP Server** | `2.4.3` | `elementeer-mcp-2.4.3.tgz` | `455287` | `1c47248131b6b415895062c0b6b7b57154b170851a80122d8c5a64ab28dd33b9` |

```bash
# Verify SHA-256 checksums locally
shasum -a 256 elementeer.2.4.1.zip
# 38ab84d09ef82666eb4ab9e0133c89a65434a375ad754c681d18270869f44359

shasum -a 256 elementeer-mcp-2.4.3.tgz
# 1c47248131b6b415895062c0b6b7b57154b170851a80122d8c5a64ab28dd33b9
```

## Step 1: Install Core Plugin (`2.4.1`) & Generate a Site-Local API Key

1. Upload and activate `elementeer.2.4.1.zip` in **WordPress Admin → Plugins → Add New → Upload Plugin** (requires WordPress `6.0+`, Elementor `3.28+`, PHP `8.0+`).
2. Open **Settings → Elementeer → API Keys** inside WordPress.
3. Click **Add New Key**, choose the required capabilities (for native page delivery: `site-audit:read`, `content-structure:read`, `content-structure:write`, `library-operations:read`, `library-operations:write`, `design-system:read`, `design-system:write`), and copy the generated `ek_` / `elem_` key immediately.

No Elementeer account, central portal, or Elementor Pro license is required for Free standalone activation (`standalone-free`).

## Step 2: Install `@elementeer/mcp` (`2.4.3`) & Configure `standalone-free`

Requires **Node.js 22+**.

```bash
npm install -g @elementeer/mcp@2.4.3
elementeer-mcp --version
```

Create `~/.elementeer/config.json` (or run `elementeer-mcp init`) with `activationMode: "standalone-free"` so only the **153 Free tools** (`42` Free registrars) are registered:

```json
{
  "sites": [
    {
      "id": "default",
      "name": "My WordPress Site",
      "url": "https://your-site.com",
      "apiKey": "ek_paste_your_site_local_key_here",
      "activationMode": "standalone-free",
      "default": true
    }
  ]
}
```

Connect any supported MCP client (`claude-code`, `cursor`, `antigravity`, `codex`, `opencode`):

=== "Claude Code / Desktop"
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "elementeer-mcp",
          "args": ["start"]
        }
      }
    }
    ```

=== "Cursor"
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "elementeer-mcp",
          "args": ["start"]
        }
      }
    }
    ```

=== "Antigravity"
    ```json
    {
      "mcpServers": {
        "elementeer": {
          "command": "elementeer-mcp",
          "args": ["start"]
        }
      }
    }
    ```

## Step 3: Verify Handshake, Site Assessment & Native Page Publish

Ask your connected agent to execute the 4-step Free activation sequence:

1. **Install & Handshake (`get_site_info`):** Confirm `/wp-json/elementeer/v1/site` returns `activation_mode: standalone-free` and active site capabilities.
2. **Site Assessment (`assess_site`):** Inspect WordPress/Elementor versions, active kit tokens, local Elementor Library templates, and prioritized issues.
3. **Native Composition (`compose_library_page`):** Compose native Elementor containers and widgets via the local Elementor Library (`mode: "native-elementor"`).
4. **Editability Gate & Publish (`evaluate_page_editability` → `publish_page`):** Verify `publishGateDecision: "allow"` (`nativeWidgetShare: 1`, zero monolithic HTML widgets) and publish with the hash-bound `contentHash`.

## Operational Links

- **[Restore & Rollback Guide](restore-rollback.md)** — delta session rollback, WordPress snapshots, version pinning, and emergency API key revocation
- **[Known Issues & Native-Page Limitations](known-issues.md)** — `native-elementor` editability gates and tier boundaries
- **[Support Intake](support.md)** — bug report checklist and public issue channels
- **[Advanced Private Paid-Beta Waitlist](../use/advanced-waitlist.md)** — waitlist only for the upcoming Advanced layer (not live yet)

# Restore & Rollback Guide

Every Elementeer 2.5 deployment should have a verified rollback path before modifying production pages, templates, or plugin versions. This guide covers content recovery, Elementor Library backup, and software version rollback.

## 1. Rollback Page or Template Content

### Option A: Delta Session Rollback (Recommended During Agent Edits)
When an AI agent uses Elementeer's delta editing tools (`session_begin` → `patch_widget` / `apply_content_map`), changes are tracked inside the editing session before finalization:

1. Ask your agent to run `session_rollback` (or abort before commit) to revert uncommitted widget edits in that session.
2. Re-open the page in Elementor or verify via `get_page_data` that the original element tree is restored.

### Option B: Elementor Core Snapshots (Up to 10 Per Post in Free)
Elementeer Core (`2.5.2`) retains up to **10 recent snapshots per post/page** in the WordPress database before L1/L2 writes:

1. In WordPress admin, inspect the page's revision/snapshot history or query the Core REST endpoint (`/wp-json/elementeer/v1/snapshots`) with an authenticated key.
2. Restore the target snapshot and immediately flush Elementor CSS cache (`flush_elementor_cache`).

### Option C: WordPress Native Revisions
Elementor pages and templates are WordPress post types (`page`, `post`, `elementor_library`):

1. Open the page in **WordPress Admin → Pages** (or **Templates → Saved Templates**).
2. Open **Revisions** (or **Elementor Editor → History → Revisions**).
3. Select the last known-good revision and click **Restore This Revision**.
4. Go to **Elementor → Tools → Regenerate Files & Data** and click **Regenerate Files** (or call `flush_elementor_cache`).

### Option D: Elementor JSON Template Export (Pre-Change Backup)
Before running major page compositions (`creator_mode`, `compose_page_from_templates`) or global style updates:

1. Export existing templates via `get_template_data` or **Elementor → Saved Templates → Export Template** (`.json`).
2. Keep the exported JSON files in version control or local backups.
3. To restore, re-import the `.json` file into the local Elementor Library and re-assign the page or template.

---

## 2. Roll Back the Elementeer WordPress Plugin

If a plugin update causes issues on your WordPress site:

1. Download the previous pinned release ZIP from the canonical [Forgejo releases](https://git.langevc.com/elementeer/elementeer/releases) or read-only [GitHub mirror releases](https://github.com/elementeer/elementeer/releases).
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin** and upload the target version ZIP, choosing **Replace current with uploaded** (or deactivate/delete `wp-content/plugins/elementeer/` and extract the previous release).
3. Verify the plugin activates cleanly and check `/wp-json/elementeer/v1/site` returns expected version metadata.

Via WP-CLI:

```bash
wp plugin install https://github.com/elementeer/elementeer/releases/download/v2.5.2/elementeer.2.5.2.zip --force --activate
```

---

## 3. Roll Back the MCP Server (`@elementeer/mcp`)

Pin or downgrade `@elementeer/mcp` to a specific known-good release tarball (pinned 2.5 baseline: `2.5.1`):

```bash
# Global install pinned to 2.5.1
npm install -g https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.2/elementeer-mcp-v2.5.2.tgz

# Or run pinned version via npx
npx -y --package=https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.2/elementeer-mcp-v2.5.2.tgz elementeer-mcp --version
```

Verify your local `~/.elementeer/config.json` remains intact (`elementeer-mcp sites`).

---

## 4. Emergency Isolation (Immediate Stop)

If an agent or API key is making unwanted modifications:

1. **Revoke the API key immediately** in **WordPress Admin → Settings → Elementeer → API Keys**. Revocation takes effect immediately on the next request (`401`).
2. **Restrict governance settings** under **Settings → Elementeer → Governance** to allow read-only capabilities only (`site-audit:read`, `content-structure:read`, `library-operations:read`).
3. **Verify public rendering** on desktop and mobile and regenerate Elementor CSS if styling appears stale.

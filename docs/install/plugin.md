# WordPress Plugin Installation

The Elementeer Core WordPress plugin (`2.5.2`) adds a secure REST API layer (`/wp-json/elementeer/v1/`) for agent-to-site communication. It requires Elementor `3.28+` (Free or Pro), WordPress `6.0+`, and PHP `8.0+`.

## Install from Release Archive

Canonical releases are tagged on Forgejo (`git.langevc.com/elementeer/elementeer`) and mirrored to the read-only GitHub distribution mirrors (`github.com/elementeer/elementeer`).

1. Visit the [GitHub mirror releases page](https://github.com/elementeer/elementeer/releases/tag/v2.5.2) (or [Forgejo canonical releases](https://git.langevc.com/elementeer/elementeer/releases))
2. Download `elementeer.2.5.2.zip` from the pinned `v2.5.2` release (Elementeer 2.5 baseline)
3. In your WordPress admin, go to **Plugins → Add New → Upload Plugin**
4. Choose the ZIP file and click **Install Now**
5. Click **Activate**

```bash
# Alternative: download pinned v2.5.2 release via command line
wget https://github.com/elementeer/elementeer/releases/download/v2.5.2/elementeer.2.5.2.zip
```

## Install from Source

For development or if you prefer to build from source, clone from the canonical Forgejo repository (or the read-only GitHub distribution mirror):

```bash
# Canonical Forgejo source
git clone https://git.langevc.com/elementeer/elementeer.git /wp-content/plugins/elementeer

# Or read-only GitHub distribution mirror
git clone https://github.com/elementeer/elementeer.git /wp-content/plugins/elementeer

cd /wp-content/plugins/elementeer
composer install
```

Then activate from **Plugins → Installed Plugins** in WordPress admin.

## Verify Installation

After activation, verify the REST endpoints are reachable:

```bash
curl -s https://your-site.com/wp-json/elementeer/v1/site | jq .
```

You should see a JSON response with your site's WordPress version, Elementor version, and active theme information.

!!! warning "REST API must be enabled"
    Elementeer requires the WordPress REST API to be accessible. Some security plugins and
    hosting configurations may block REST access. Verify that `/wp-json/wp/v2/` returns data
    before troubleshooting Elementeer.

If you receive a `404` response, check that:

- The plugin is active under **Plugins → Installed Plugins**
- Pretty permalinks are enabled (**Settings → Permalinks → Post name**)
- No security plugin is blocking the `/wp-json/elementeer/` namespace

## Generate Your First Site-Local API Key

Elementeer 2.5 uses site-local API key authentication generated directly inside each WordPress site (there is no central account control plane):

1. Go to **Settings → Elementeer** in WordPress admin
2. Click the **API Keys** tab
3. Click **Add New Key**
4. Give it a descriptive name (e.g., "Claude Desktop" or "CI Pipeline")
5. Select the capabilities this key should have. For your first key, start with minimal read scopes:
    - **Read-Only** — `site-audit:read`, `content-structure:read`, `library-operations:read`
    - **Standard** — adds `content-structure:write`, `library-operations:write`, `design-system:write`, `media-operations:write`, `seo-operations:write`, `performance-operations:write`
    - **Admin / Wildcard (`*`)** — local development only
6. Click **Generate Key**
7. Copy the key immediately — it will not be shown again

!!! tip "Start with Read-Only"
    For initial testing, use a Read-Only key. Once you've confirmed the connection works,
    create additional keys with the specific capabilities your workflows need. See
    [API Keys & Capabilities](../use/concepts-api-keys.md) for scoping guidance.

## Plugin Updates & Rollback

When updating Elementeer Core, pin compatible versions across Core (`2.5.2`) and `@elementeer/mcp` (`2.5.2`). See [Restore & Rollback](restore-rollback.md) if you need to downgrade to a prior release.

## Plugin Status

The Elementeer admin page shows your plugin version, active capabilities, recent operation logs, and your site-local API keys. Use this dashboard to monitor agent activity and revoke keys immediately if needed.

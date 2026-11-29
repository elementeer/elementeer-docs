# Free Soft-Launch Cohort Evidence (`GTM-K1`)

Deterministic summary of **Elementeer 2.5 Free** (`standalone-free`, Elementeer Pro disabled) launch verification across three distinct evidence classes:

1. **Pre-Release Launch Rehearsal (`7388f616` / `launch_rehearsal_only`)** — local ephemeral `php -S` rehearsal (`ELM25-GTM-001`).
2. **Fresh External-Endpoint Automated Verification (`ELM25-GTM-002.ops` v2)** — isolated Docker WordPress `6.9.4` + Elementor Free `4.4.2` running the remediated public `v2.5.2` Core zip and `v2.5.1` MCP tarball across `claude-code`, `cursor`, and `antigravity`.
3. **External Human Operator Activation (`awaiting_single_operator_activation`)** — no external human operator cohort activation is claimed yet.

## Published Release Artifacts (Active Pinned Baseline)

| Component | Version | Artifact | Size (bytes) | SHA-256 Digest |
|-----------|---------|----------|--------------|----------------|
| **Elementeer Core Plugin** | `2.5.2` | [`elementeer.2.5.2.zip`](https://github.com/elementeer/elementeer/releases/download/v2.5.2/elementeer.2.5.2.zip) | `186362` | `2e3f5a7abe490e2b9f7c74dd0fc1b63696f771f186004e363bb3dc20dcff53e3` |
| **Elementeer MCP Server** | `2.5.1` | [`elementeer-mcp-v2.5.1.tgz`](https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.1/elementeer-mcp-v2.5.1.tgz) | `457182` | `4a8d87b3559ce229ad75f19e733fa209efe48111602321d6f374e7ba3d2fd2aa` |

## 1. Pre-Release Three-Client Cohort Rehearsal (`7388f616` / `launch_rehearsal_only`)

!!! warning "Pre-Release Launch Rehearsal Evidence Only (`launch_rehearsal_only`)"
    The local ephemeral three-client cohort run recorded below (`7388f616` / rehearsal `25322ee8...`) is classified strictly as **Pre-Release Launch Rehearsal Evidence Only** (`launch_rehearsal_only`). It executed against a mock `php -S` router (`scripts/lib/wp-free-ephemeral-router.php`) prior to live public artifact release.

Executed by [`scripts/run-free-activation-cohort.mjs`](https://git.langevc.com/elementeer/elementeer-docs/src/branch/release/elm25-v2.5/scripts/run-free-activation-cohort.mjs) against isolated ephemeral `php -S` Core-only runtimes (`activation_mode: standalone-free`, Elementeer Pro disabled, `153` Free MCP tools registered over stdio):

| Client | Config File Pattern | `install_verified` | `client_connected` | `site_assessed` | `native_page_completed` | Gate Decision |
|--------|---------------------|--------------------|--------------------|-----------------|-------------------------|---------------|
| `claude-code` | `.mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `c625fc7c3fd338009bbf4027b17c523b7d818e7edbe138f2d5c195eb9e075459`) | `allow` |
| `cursor` | `.cursor/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `0fea17ce3eb7fa7e067339c294d22602a3906b83d52829c464cf55f0d0edc417`) | `allow` |
| `antigravity` | `.antigravity/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `3085dce848e7b11d6f74646ac362561279188839d164462eac85fb04c058eba4`) | `allow` |

## 2. Defect Remediation (`elementeer v2.5.2` + `elementeer-mcp v2.5.1`)

The initial post-release external Docker verification (`ELM25-GTM-002.ops` v1 against `elementeer` `2.5.1` + `@elementeer/mcp` `2.5.0`) surfaced two live parity defects between Core and MCP:

- **`EXT-GTM-DEFECT-001` (Resolved in `elementeer v2.5.2`):** `publish_page` returned `404` (`No route was found matching the URL and request method.`) because `PUT /elementeer/v1/pages/{id}/status` was absent from `elementeer.2.5.1.zip` (`includes/Api/Router.php`). Remediated in `elementeer` `v2.5.2` (PR `#39`, `dcb1089975f251193bccd87f9ea79fdbd2ccfc2a`).
- **`EXT-GTM-DEFECT-002` (Resolved in `elementeer-mcp v2.5.1`):** `update_page_data` failed with `pro_required` in `standalone-free` because `L2` governance routed writes through `POST /changes/queue` instead of direct `PUT /pages/{id}/data`. Remediated in `@elementeer/mcp` `v2.5.1` (PR `#54`, `58c3d922063cd57fb46b73575146e5e57ac304a1`).

## 3. Clean External-Endpoint Automated Verification (`ELM25-GTM-002.ops` v2)

Executed against a fresh isolated Docker WordPress `6.9.4` + MySQL `8.0` stack (`elementor` `4.4.2` Free + `elementeer` `2.5.2` installed directly from GitHub release ZIP, zero Pro plugins, `activation_mode: standalone-free`) and three completely isolated `npm install` directories using `@elementeer/mcp` `2.5.1` from the public GitHub release tarball, with **zero WP-CLI workarounds**:

| Client | `serverInfo` / Tools | `get_site_info` & `assess_site` | `create_page` + `update_page_data` (`standalone-free`) | `compose_library_page` + `get_page_data` | `evaluate_page_editability` | `publish_page` + `set_homepage` (MCP) | Live Frontend HTTP (`200`) |
|--------|----------------------|-----------------------------------|--------------------------------------------------------|------------------------------------------|-----------------------------|---------------------------------------|----------------------------|
| `claude-code` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 6`, `✅ Page 6 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`ok: true`, `status: "publish"`) | `200` (`elementor-widget` + headline verified) |
| `cursor` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 11`, `✅ Page 11 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`ok: true`, `status: "publish"`) | `200` (`elementor-widget` + headline verified) |
| `antigravity` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 15`, `✅ Page 15 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`status: "publish"`); `set_homepage`: Pass (`homepagePageId: 15`) | `200` on `/` (`301` slug canonical redirect to `/`, `elementor-widget` + headline verified) |

- **Public Entry & Intake Surfaces Verified (`HTTP 200`):** `https://elementeer.xyz/`, `https://docs.elementeer.xyz/` (`153` Free tools, `0` stale `128+` claims), `/install/quickstart-free/`, `/install/support/`, `/use/advanced-waitlist/`, `/schemas/advanced-waitlist-intake-v1.schema.json`, public GitHub issue trackers (`elementeer`, `elementeer-mcp`, `elementeer-docs`), and `MX elementeer.xyz` (`mx1.hostinger.com.`, `mx2.hostinger.com.`).

## 4. External Human Operator Activation Status (`awaiting_single_operator_activation`)

- **Current Status:** `awaiting_single_operator_activation` — automated external-endpoint verification (`ELM25-GTM-002.ops` v2) is green across all 3 clients (`v2.5.2` Core + `v2.5.1` MCP); external human operator cohort activation (1 real human operator onboarding end-to-end) remains pending and is not claimed yet.

## Telemetry & Seal Guarantees

- **Consented Telemetry (`elementeer-activation-events/v1`):** `12` events emitted (`3` clients x `4` milestones) in rehearsal, all with `consentGranted: true`, `tier: "free"`, and zero credentials, API keys, URLs, emails, or site/page content.
- **Launch Receipt & Rollback Plan:** Every run emits a SHA-256-sealed `launch-receipt.json` (`outcome: "success"` in rehearsal) and a documented human-triggered `rollback-plan.json` (`auto_executed: false`).
- **Tier Truth (`GTM-K3`):** Free (`2.5.2` / `2.5.1`) is live with zero registration or waitlist; **Advanced** (`2.2.0`) remains waitlist-only (not live or purchasable); **Studio** remains deferred and not currently available.

# Free Soft-Launch Cohort Evidence (`GTM-K1` / `GTM-K2` / `GTM-K3`)

Deterministic summary of **Elementeer 2.5 Free** (`standalone-free`, Elementeer Pro disabled) launch verification across three distinct evidence classes:

1. **Pre-Release Launch Rehearsal (`7388f616` / `launch_rehearsal_only`)** — local ephemeral `php -S` rehearsal (`ELM25-GTM-001`).
2. **Historical External-Endpoint Automated Verification (`ELM25-GTM-002.ops` v2)** — isolated Docker WordPress `6.9.4` + Elementor Free `4.4.2` running the then-current public `v2.5.2` Core zip and `v2.5.1` MCP tarball across `claude-code`, `cursor`, and `antigravity`.
3. **Completed External Operator Activation (`ELM25-GTM-003`)** — real hosted WordPress verification on `https://preview.elementeer.xyz` in both `standalone-free` and operator-configured `standalone-pro`, independently reviewed green with the homepage untouched.

## Published Release Artifacts (Active Pinned Baseline)

| Component | Version | Artifact | Size (bytes) | SHA-256 Digest |
|-----------|---------|----------|--------------|----------------|
| **Elementeer Core Plugin** | `2.5.2` | [`elementeer.2.5.2.zip`](https://github.com/elementeer/elementeer/releases/download/v2.5.2/elementeer.2.5.2.zip) | `186362` | `2e3f5a7abe490e2b9f7c74dd0fc1b63696f771f186004e363bb3dc20dcff53e3` |
| **Elementeer MCP Server** | `2.5.2` | [`elementeer-mcp-v2.5.2.tgz`](https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.2/elementeer-mcp-v2.5.2.tgz) | `457199` | `c85a020d9ff0b6ec6036017a00d4cafa3b783e2fc48f9e8b8eb1de72a2a3a59d` |

## 1. Pre-Release Three-Client Cohort Rehearsal (`7388f616` / `launch_rehearsal_only`)

!!! warning "Pre-Release Launch Rehearsal Evidence Only (`launch_rehearsal_only`)"
    The local ephemeral three-client cohort run recorded below (`7388f616` / rehearsal `25322ee8...`) is classified strictly as **Pre-Release Launch Rehearsal Evidence Only** (`launch_rehearsal_only`). It executed against a mock `php -S` router (`scripts/lib/wp-free-ephemeral-router.php`) prior to live public artifact release.

Executed by [`scripts/run-free-activation-cohort.mjs`](https://git.langevc.com/elementeer/elementeer-docs/src/branch/release/elm25-v2.5/scripts/run-free-activation-cohort.mjs) against isolated ephemeral `php -S` Core-only runtimes (`activation_mode: standalone-free`, Elementeer Pro disabled, `153` Free MCP tools registered over stdio):

| Client | Config File Pattern | `install_verified` | `client_connected` | `site_assessed` | `native_page_completed` | Gate Decision |
|--------|---------------------|--------------------|--------------------|-----------------|-------------------------|---------------|
| `claude-code` | `.mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `c625fc7c3fd338009bbf4027b17c523b7d818e7edbe138f2d5c195eb9e075459`) | `allow` |
| `cursor` | `.cursor/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `0fea17ce3eb7fa7e067339c294d22602a3906b83d52829c464cf55f0d0edc417`) | `allow` |
| `antigravity` | `.antigravity/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `3085dce848e7b11d6f74646ac362561279188839d164462eac85fb04c058eba4`) | `allow` |

## 2. Historical Defect Remediation (`elementeer v2.5.2` + `elementeer-mcp v2.5.1`)

The initial post-release external Docker verification (`ELM25-GTM-002.ops` v1 against `elementeer` `2.5.1` + `@elementeer/mcp` `2.5.0`) surfaced two live parity defects between Core and MCP:

- **`EXT-GTM-DEFECT-001` (Resolved in `elementeer v2.5.2`):** `publish_page` returned `404` (`No route was found matching the URL and request method.`) because `PUT /elementeer/v1/pages/{id}/status` was absent from `elementeer.2.5.1.zip` (`includes/Api/Router.php`). Remediated in `elementeer` `v2.5.2` (PR `#39`, `dcb1089975f251193bccd87f9ea79fdbd2ccfc2a`).
- **`EXT-GTM-DEFECT-002` (Resolved in `elementeer-mcp v2.5.1`):** `update_page_data` failed with `pro_required` in `standalone-free` because `L2` governance routed writes through `POST /changes/queue` instead of direct `PUT /pages/{id}/data`. Remediated in `@elementeer/mcp` `v2.5.1` (PR `#54`, `58c3d922063cd57fb46b73575146e5e57ac304a1`).

## 3. Historical Clean External-Endpoint Verification (`ELM25-GTM-002.ops` v2)

Executed against a fresh isolated Docker WordPress `6.9.4` + MySQL `8.0` stack (`elementor` `4.4.2` Free + `elementeer` `2.5.2` installed directly from GitHub release ZIP, zero Pro plugins, `activation_mode: standalone-free`) and three completely isolated `npm install` directories using `@elementeer/mcp` `2.5.1` from the public GitHub release tarball, with **zero WP-CLI workarounds**:

| Client | `serverInfo` / Tools | `get_site_info` & `assess_site` | `create_page` + `update_page_data` (`standalone-free`) | `compose_library_page` + `get_page_data` | `evaluate_page_editability` | `publish_page` + `set_homepage` (MCP) | Live Frontend HTTP (`200`) |
|--------|----------------------|-----------------------------------|--------------------------------------------------------|------------------------------------------|-----------------------------|---------------------------------------|----------------------------|
| `claude-code` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 6`, `✅ Page 6 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`ok: true`, `status: "publish"`) | `200` (`elementor-widget` + headline verified) |
| `cursor` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 11`, `✅ Page 11 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`ok: true`, `status: "publish"`) | `200` (`elementor-widget` + headline verified) |
| `antigravity` | `2.5.1` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 15`, `✅ Page 15 updated. Elementor cache cleared.`) | Pass (`native-elementor`, `element_count: 1`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | `publish_page`: Pass (`status: "publish"`); `set_homepage`: Pass (`homepagePageId: 15`) | `200` on `/` (`301` slug canonical redirect to `/`, `elementor-widget` + headline verified) |

- **Public Entry & Intake Surfaces Verified (`HTTP 200`):** `https://elementeer.xyz/`, `https://docs.elementeer.xyz/` (`153` Free tools, `0` stale `128+` claims), `/install/quickstart-free/`, `/install/support/`, `/use/advanced-waitlist/`, `/schemas/advanced-waitlist-intake-v1.schema.json`, public GitHub issue trackers (`elementeer`, `elementeer-mcp`, `elementeer-docs`), and `MX elementeer.xyz` (`mx1.hostinger.com.`, `mx2.hostinger.com.`).

## 4. Completed External Operator Activation (`ELM25-GTM-003`)

- **Current Status:** `green` — external operator verification completed on `https://preview.elementeer.xyz` with WordPress `7.1.5`, Elementor `4.4.2`, Elementor Pro `4.4.2`, Elementeer Core `2.5.2`, and Elementeer Pro `2.2.0`.
- **Execution pin:** The operator run used the then-installed MCP CLI `2.5.1`. MCP `2.5.2` is the active published distribution baseline; it retires Capacium packaging metadata without changing the operator-tested page-building contract.
- **Free mode:** `standalone-free` exposed exactly `153` tools, bypassed the Pro governance queue for direct native Elementor writes, published a test page with `nativeWidgetShare: 1`, returned frontend `HTTP 200`, and reverted the page to draft.
- **Operator-configured Pro mode:** `standalone-pro` exposed `286` tools, completed queue → review → approve → apply, published successfully with frontend `HTTP 200`, and reverted the test page to draft.
- **Independent reproduction:** A separate reviewer created page `43`, verified native editability, published it, observed the rendered heading over `HTTP 200`, and reverted it to draft.
- **Safety:** Homepage page `12` remained untouched and returned `HTTP 200` before and after the run; the local Elementeer configuration hash was unchanged; the operational evidence, receipts, and review contained no API-key leak.
- **Evidence seals:** `operator-activation-evidence.json` SHA-256 `215d2884191333b82fb2115e1b53a1c2f8c5184fecbaf07f8b4fbf73191f2d3a`; ops receipt `5b5222feace255e9fdf2b7d3affe742eff17b60a7b585980cb5968e1b9877b7e`; independent review receipt `67b9ec83ee96b687acceb0c4b33dcdf943881f46e66916932ee959765e6a3858`.

## Telemetry & Seal Guarantees

- **Consented Telemetry (`elementeer-activation-events/v1`):** `12` events emitted (`3` clients x `4` milestones) in rehearsal, all with `consentGranted: true`, `tier: "free"`, and zero credentials, API keys, URLs, emails, or site/page content.
- **Launch Receipt & Rollback Plan:** Every run emits a SHA-256-sealed `launch-receipt.json` (`outcome: "success"` in rehearsal) and a documented human-triggered `rollback-plan.json` (`auto_executed: false`).
- **Tier Truth (`GTM-K3`):** Free (Core `2.5.2` / MCP `2.5.2`) is live with zero registration or waitlist; **Advanced** (`2.2.0`) remains waitlist-only (not live or purchasable); **Studio** remains deferred and not currently available.

# Free Soft-Launch Cohort Evidence (`GTM-K1`)

Deterministic summary of **Elementeer 2.5 Free** (`standalone-free`, Elementeer Pro disabled) launch verification across three distinct evidence classes:

1. **Pre-Release Launch Rehearsal (`7388f616` / `launch_rehearsal_only`)** — local ephemeral `php -S` rehearsal (`ELM25-GTM-001`).
2. **Fresh External-Endpoint Automated Verification (`ELM25-GTM-002.ops`)** — isolated Docker WordPress `6.9.4` + Elementor Free `4.4.2` running the published `v2.5.1` Core zip and `v2.5.0` MCP tarball across `claude-code`, `cursor`, and `antigravity`.
3. **External Human Operator Activation (`awaiting_single_operator_activation`)** — no external human operator cohort activation is claimed yet.

## Published Wave 1 Artifacts (`P10` Release Ledger)

| Component | Version | Artifact | SHA-256 Digest |
|-----------|---------|----------|----------------|
| **Elementeer Core Plugin** | `2.5.1` | [`elementeer.2.5.1.zip`](https://github.com/elementeer/elementeer/releases/download/v2.5.1/elementeer.2.5.1.zip) | `c257df8b038d4c315c9e6ce57a8354f899f3175f9b82bd4e89306c3cf52cd70b` |
| **Elementeer MCP Server** | `2.5.0` | [`elementeer-mcp-v2.5.0.tgz`](https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz) | `49dae8b655cf108c473cbeacaa90280997070385885bb9c10488a30b248d276d` |

## 1. Pre-Release Three-Client Cohort Rehearsal (`7388f616` / `launch_rehearsal_only`)

!!! warning "Pre-Release Launch Rehearsal Evidence Only (`launch_rehearsal_only`)"
    The local ephemeral three-client cohort run recorded below (`7388f616` / rehearsal `25322ee8...`) is classified strictly as **Pre-Release Launch Rehearsal Evidence Only** (`launch_rehearsal_only`). It executed against a mock `php -S` router (`scripts/lib/wp-free-ephemeral-router.php`) prior to live public artifact release.

Executed by [`scripts/run-free-activation-cohort.mjs`](https://git.langevc.com/elementeer/elementeer-docs/src/branch/release/elm25-v2.5/scripts/run-free-activation-cohort.mjs) against isolated ephemeral `php -S` Core-only runtimes (`activation_mode: standalone-free`, Elementeer Pro disabled, `153` Free MCP tools registered over stdio):

| Client | Config File Pattern | `install_verified` | `client_connected` | `site_assessed` | `native_page_completed` | Gate Decision |
|--------|---------------------|--------------------|--------------------|-----------------|-------------------------|---------------|
| `claude-code` | `.mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `c625fc7c3fd338009bbf4027b17c523b7d818e7edbe138f2d5c195eb9e075459`) | `allow` |
| `cursor` | `.cursor/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `0fea17ce3eb7fa7e067339c294d22602a3906b83d52829c464cf55f0d0edc417`) | `allow` |
| `antigravity` | `.antigravity/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `3085dce848e7b11d6f74646ac362561279188839d164462eac85fb04c058eba4`) | `allow` |

## 2. Fresh External-Endpoint Automated Verification (`ELM25-GTM-002.ops`)

Executed after public release against an isolated Docker WordPress `6.9.4` + MySQL `8.0` stack (`elementor` `4.4.2` Free + `elementeer` `2.5.1` installed directly from GitHub release ZIP, zero Pro plugins, `activation_mode: standalone-free`) and three completely isolated `npm install` directories using `@elementeer/mcp` `2.5.0` from the public GitHub release tarball:

| Client | `serverInfo` / Tools | `get_site_info` & `assess_site` | `create_page` + `compose_library_page` | `evaluate_page_editability` | `publish_page` (MCP) | Diagnostic Frontend HTTP (`200`) |
|--------|----------------------|-----------------------------------|----------------------------------------|-----------------------------|----------------------|----------------------------------|
| `claude-code` | `2.5.0` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 21`, `native-elementor`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | **Fail (`404`)** — `PUT /pages/21/status` missing in Core `2.5.1` | `200` (`elementor-widget` + headline verified after diagnostic WP-CLI publish) |
| `cursor` | `2.5.0` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 26`, `native-elementor`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | **Fail (`404`)** — `PUT /pages/26/status` missing in Core `2.5.1` | `200` (`elementor-widget` + headline verified after diagnostic WP-CLI publish) |
| `antigravity` | `2.5.0` / `153` Free (`0` Advanced/Studio) | Pass | Pass (`pageId: 30`, `native-elementor`) | `allow` (`nativeWidgetShare: 1`, `3/3` editable) | **Fail (`404`)** — `PUT /pages/30/status` missing in Core `2.5.1` | `200` (`elementor-widget` + headline verified after diagnostic WP-CLI publish) |

### Findings from Live External-Endpoint Verification

- **Blocker — `publish_page` Route Parity Gap (`EXT-GTM-DEFECT-001`):** `@elementeer/mcp` `v2.5.0` `publish_page` calls `PUT /elementeer/v1/pages/{id}/status`, which is not registered in `elementeer.2.5.1.zip` (`includes/Api/Router.php`), returning `INTERNAL_GATE_ERROR` (`No route was found matching the URL and request method.`). The pre-release rehearsal router (`scripts/lib/wp-free-ephemeral-router.php`) stubbed `/pages/(?P<id>\d+)/status`, masking this gap until live Docker testing.
- **High — `update_page_data` Governance Routing in `standalone-free` (`EXT-GTM-DEFECT-002`):** `update_page_data` (governance level `L2`) attempts `POST /changes/queue` (Pro-only, absent in Core `2.5.1`) and fails with `pro_required` in `standalone-free`; direct native writes succeed via `compose_library_page` (`PUT /pages/{id}/data`).
- **Public Entry & Intake Surfaces Verified (`HTTP 200`):** `https://elementeer.xyz/`, `https://docs.elementeer.xyz/` (`153` Free tools, `0` stale `128+` claims), `/install/quickstart-free/`, `/install/support/`, `/use/advanced-waitlist/`, `/schemas/advanced-waitlist-intake-v1.schema.json`, public GitHub issue trackers (`elementeer`, `elementeer-mcp`, `elementeer-docs`), and `MX elementeer.xyz` (`mx1.hostinger.com.`, `mx2.hostinger.com.`).

## 3. External Human Operator Activation Status (`awaiting_single_operator_activation`)

- **Current Status:** `awaiting_single_operator_activation` — external human operator cohort activation has **not** been completed yet and is not claimed. Completion of human operator onboarding remains gated on resolving `EXT-GTM-DEFECT-001` (`PUT /pages/{id}/status` Core/MCP parity).

## Telemetry & Seal Guarantees

- **Consented Telemetry (`elementeer-activation-events/v1`):** `12` events emitted (`3` clients x `4` milestones) in rehearsal, all with `consentGranted: true`, `tier: "free"`, and zero credentials, API keys, URLs, emails, or site/page content.
- **Launch Receipt & Rollback Plan:** Every run emits a SHA-256-sealed `launch-receipt.json` (`outcome: "success"` in rehearsal) and a documented human-triggered `rollback-plan.json` (`auto_executed: false`).
- **Tier Truth (`GTM-K3`):** Free (`2.5.1` / `2.5.0`) is live with zero registration or waitlist; **Advanced** (`2.2.0`) remains waitlist-only (not live or purchasable); **Studio** remains deferred and not currently available.

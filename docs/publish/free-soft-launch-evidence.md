# Free Soft-Launch Cohort Evidence (`GTM-K1`)

Deterministic summary of the **Elementeer 2.5 Free** (`standalone-free`, Elementeer Pro disabled) three-client end-to-end activation proof (`ELM25-GTM-001`).

!!! warning "Pre-Release Launch Rehearsal Evidence Only (`launch_rehearsal_only`)"
    The local ephemeral three-client cohort run recorded below (`7388f616` / rehearsal `25322ee8...`) is classified strictly as **Pre-Release Launch Rehearsal Evidence Only** (`launch_rehearsal_only`).
    Live external-endpoint fresh installation against the published public Wave 1 release artifacts (`v2.5.1` Core + `v2.5.0` MCP) is verified separately in `P11` after public release.

## Published Wave 1 Artifacts (`P10` Release Ledger)

| Component | Version | Artifact | SHA-256 Digest |
|-----------|---------|----------|----------------|
| **Elementeer Core Plugin** | `2.5.1` | [`elementeer.2.5.1.zip`](https://github.com/elementeer/elementeer/releases/download/v2.5.1/elementeer.2.5.1.zip) | `c257df8b038d4c315c9e6ce57a8354f899f3175f9b82bd4e89306c3cf52cd70b` |
| **Elementeer MCP Server** | `2.5.0` | [`elementeer-mcp-v2.5.0.tgz`](https://github.com/elementeer/elementeer-mcp/releases/download/v2.5.0/elementeer-mcp-v2.5.0.tgz) | `49dae8b655cf108c473cbeacaa90280997070385885bb9c10488a30b248d276d` |

## Pre-Release Three-Client Cohort Rehearsal (`launch_rehearsal_only`)

Executed by [`scripts/run-free-activation-cohort.mjs`](https://git.langevc.com/elementeer/elementeer-docs/src/branch/release/elm25-v2.5/scripts/run-free-activation-cohort.mjs) against isolated ephemeral `php -S` Core-only runtimes (`activation_mode: standalone-free`, Elementeer Pro disabled, `153` Free MCP tools registered over stdio; pre-release rehearsal commit `7388f616` / `25322ee8...` prior to `P11` live external-endpoint fresh-install verification of `v2.5.1` Core + `v2.5.0` MCP):

| Client | Config File Pattern | `install_verified` | `client_connected` | `site_assessed` | `native_page_completed` | Gate Decision |
|--------|---------------------|--------------------|--------------------|-----------------|-------------------------|---------------|
| `claude-code` | `.mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `c625fc7c3fd338009bbf4027b17c523b7d818e7edbe138f2d5c195eb9e075459`) | `allow` |
| `cursor` | `.cursor/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `0fea17ce3eb7fa7e067339c294d22602a3906b83d52829c464cf55f0d0edc417`) | `allow` |
| `antigravity` | `.antigravity/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `3085dce848e7b11d6f74646ac362561279188839d164462eac85fb04c058eba4`) | `allow` |

## Telemetry & Seal Guarantees

- **Consented Telemetry (`elementeer-activation-events/v1`):** `12` events emitted (`3` clients x `4` milestones), all with `consentGranted: true`, `tier: "free"`, and zero credentials, API keys, URLs, emails, or site/page content.
- **Launch Receipt & Rollback Plan:** Every run emits a SHA-256-sealed `launch-receipt.json` (`outcome: "success"`) and a documented human-triggered `rollback-plan.json` (`auto_executed: false`).
- **Tier Truth (`GTM-K3`):** Free (`2.5.1` / `2.5.0`) is live with zero registration or waitlist; **Advanced** (`2.2.0`) remains waitlist-only (not live or purchasable); **Studio** remains deferred and not currently available.

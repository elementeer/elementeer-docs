# Free Soft-Launch Cohort Evidence (`GTM-K1`)

Deterministic summary of the **Elementeer 2.5 Free** (`standalone-free`, Elementeer Pro disabled) three-client end-to-end activation proof (`ELM25-GTM-001`).

## Pinned Artifacts Verified (`P10` Release Ledger)

| Component | Version | Artifact | SHA-256 Digest |
|-----------|---------|----------|----------------|
| **Elementeer Core Plugin** | `2.4.1` | `elementeer.2.4.1.zip` | `38ab84d09ef82666eb4ab9e0133c89a65434a375ad754c681d18270869f44359` |
| **Elementeer MCP Server** | `2.4.3` | `elementeer-mcp-2.4.3.tgz` | `1c47248131b6b415895062c0b6b7b57154b170851a80122d8c5a64ab28dd33b9` |

## Three-Client End-to-End Cohort Results

Executed by [`scripts/run-free-activation-cohort.mjs`](https://git.langevc.com/elementeer/elementeer-docs/src/branch/release/elementeer-2.5/scripts/run-free-activation-cohort.mjs) against isolated ephemeral `php -S` Core-only runtimes (`activation_mode: standalone-free`, Elementeer Pro disabled, `153` Free MCP tools registered over stdio):

| Client | Config File Pattern | `install_verified` | `client_connected` | `site_assessed` | `native_page_completed` | Gate Decision |
|--------|---------------------|--------------------|--------------------|-----------------|-------------------------|---------------|
| `claude-code` | `.mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `c625fc7c3fd338009bbf4027b17c523b7d818e7edbe138f2d5c195eb9e075459`) | `allow` |
| `cursor` | `.cursor/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `0fea17ce3eb7fa7e067339c294d22602a3906b83d52829c464cf55f0d0edc417`) | `allow` |
| `antigravity` | `.antigravity/mcp.json` | Pass | Pass (`153` Free tools) | Pass (`WordPress 7.1.5` / `Elementor 4.4.2`) | Pass (`pageId: 100`, `nativeWidgetShare: 1`, `publish`, hash `3085dce848e7b11d6f74646ac362561279188839d164462eac85fb04c058eba4`) | `allow` |

## Telemetry & Seal Guarantees

- **Consented Telemetry (`elementeer-activation-events/v1`):** `12` events emitted (`3` clients x `4` milestones), all with `consentGranted: true`, `tier: "free"`, and zero credentials, API keys, URLs, emails, or site/page content.
- **Launch Receipt & Rollback Plan:** Every run emits a SHA-256-sealed `launch-receipt.json` (`outcome: "success"`) and a documented human-triggered `rollback-plan.json` (`auto_executed: false`).
- **Tier Truth (`GTM-K3`):** Free (`2.4.1` / `2.4.3`) is live with zero registration or waitlist; **Advanced** (`2.1.10`) remains waitlist-only (not live or purchasable); **Studio** remains deferred and not currently available.

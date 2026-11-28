# Free Soft-Launch Operations & Weekly Review Runbook

This runbook governs controlled cohort operations, telemetry consent, weekly blocker reviews, and rollback readiness for the **Elementeer 2.5 Free soft launch** (`elementeer` `2.4.1`, `@elementeer/mcp` `2.4.3`, `standalone-free`).

## Controlled Cohort Operations

- **Scope:** Public Free tier only (**153 MCP tools** across **42 registrars**, local Elementor Library, site-local API keys, zero registration or waitlist).
- **Non-live tiers:** **Advanced** (`elementeer-pro` `2.1.10`) remains an **upcoming private paid beta (waitlist only — not live or purchasable yet)**. **Studio** remains **deferred and not currently available**.
- **Supported cohort clients:** `claude-code`, `cursor`, `antigravity`, `codex`, and `opencode`.
- **Cohort proof bar (`GTM-K1`):** At least 3 distinct supported MCP clients must pass all 4 activation milestones end-to-end against an isolated `standalone-free` WordPress + Elementeer Core runtime with Elementeer Pro disabled:
  1. `install_verified` — immutable `P10` Core ZIP & MCP tarball digests verified and client configuration valid
  2. `client_connected` — site-local API key handshake against `/wp-json/elementeer/v1/site`
  3. `site_assessed` — full `assess_site` diagnostic inspection
  4. `native_page_completed` — native library-first page build, `evaluate_page_editability` (`allow`), and `publish_page`

See [Soft-Launch Evidence](free-soft-launch-evidence.md) for the latest deterministic three-client proof summary.

## Privacy-Minimal Activation Telemetry & Consent Rules

Activation telemetry uses the versioned contract [`elementeer-activation-events-v1.schema.json`](../schemas/elementeer-activation-events-v1.schema.json) (`x-elementeer-contract`: `elementeer-activation-events/v1`):

- **Explicit opt-in only:** Every event requires `"consentGranted": true`. Unconsented sessions emit **zero** events.
- **Strict schema (`additionalProperties: false`):** Only `schemaVersion`, `eventId`, `eventName`, `clientType`, `tier` (`"free"`), `consentGranted` (`true`), `stackVersion` (`core`, `mcp`, `wordpress`, `elementor`), `durationMs`, and `timestamp` are allowed.
- **Zero sensitive data:** Credentials, `ek_`/`elem_` API keys, site URLs, hostnames, email addresses, IP addresses, and site/page content are **explicitly forbidden** and rejected by launch gates.

## Weekly Review Runbook (Support Load & Activation Blockers)

Run a weekly operational review every Monday during the Free soft launch covering:

1. **Support Load Triage:**
   - Review open issues in the public GitHub mirror trackers (`elementeer/issues`, `elementeer-mcp/issues`, `elementeer-docs/issues`) and `hello@elementeer.xyz` waitlist/support intake.
   - Classify reports by activation milestone (`install_verified`, `client_connected`, `site_assessed`, `native_page_completed`) and client (`claude-code`, `cursor`, `antigravity`, `codex`, `opencode`).
2. **Activation Blocker Analysis:**
   - Check cohort completion rates across the 4 milestones and inspect `durationMs` regressions.
   - Audit top `evaluate_page_editability` block codes, REST `401`/`403` capability mismatches, and PHP/Node runtime compatibility issues.
3. **Truth & Tier-Boundary Audit:**
   - Verify docs, release notes, and waitlist responses keep Free self-serve, Advanced waitlist-only, and Studio deferred.
4. **Action & Hotfix Decision:**
   - Triage blockers into either documentation clarifications (`elementeer-docs`), pinned patch candidate, or documented rollback trigger.

## Documented Rollback Plan (Never Auto-Executed)

Per `skillweave-launch`, every soft-launch state maintains a documented, human-triggered rollback plan (never auto-executed):

- **Artifact Pin:** Pin operators back to verified `elementeer` `2.4.1` (`38ab84d09ef82666eb4ab9e0133c89a65434a375ad754c681d18270869f44359`) and `@elementeer/mcp` `2.4.3` (`1c47248131b6b415895062c0b6b7b57154b170851a80122d8c5a64ab28dd33b9`).
- **Docs / Config Revert:** `git revert <launch-commit-sha>` on `elementeer-docs` `release/elementeer-2.5` (estimated downtime: `~30s`).
- **Site-Level Recovery:** Follow [Restore & Rollback Guide](../install/restore-rollback.md) for delta session rollback, Core snapshots, WordPress revisions, and immediate API key revocation.
- **Trigger Conditions:** Cohort completion below 3 clients, telemetry PII/consent contract violation, or critical install/handshake regression affecting `standalone-free`.

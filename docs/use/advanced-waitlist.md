# Advanced Private Paid-Beta Waitlist

**Status:** **Upcoming private paid beta — waitlist only (NOT live or purchasable yet).**

Elementeer **Advanced** (`elementeer-pro` `2.1.10`) is the upcoming workflow layer on top of Elementeer 2.5 Free. Commercial checkout, billing, license issuance, and entitlement enforcement are **not live** during the Elementeer 2.5 Free soft launch.

!!! info "Free requires zero registration or waitlist"
    Elementeer 2.5 **Free** (`elementeer` `2.4.1` + `@elementeer/mcp` `2.4.3`, **153 MCP tools**) is live now with **zero registration, zero account, and zero waitlist**. You only need a WordPress site and a site-local API key generated under **Settings → Elementeer → API Keys**. See the [Free Soft-Launch Quickstart](../install/quickstart-free.md).

## What Advanced Will Add (When Private Beta Opens)

When the private paid beta opens, Advanced adds **132 workflow tools** (**285** combined with Free), including:

- **Theme Builder & Advanced Creator:** `wizard_theme_builder`, `advanced_creator_mode`, `route_advanced_scenario`
- **Brand Adaptation & Critique:** `extract_design_tokens`, `plan_brand_adaptation`, `critique_elementor_output`
- **Governed Operations:** Change Queue (`queue_change`, `review_change`, `apply_change`) and environment staging/promotion
- **Ecosystem Depth:** WooCommerce CRUD, Amelia booking CRUD, AI batch translation, Critical CSS, and curated Elementeer Library asset import

*(Note: **Studio** cross-site cloud orchestration remains **deferred** and **not currently available**.)*

## Waitlist Intake Contract (`elementeer-advanced-waitlist-intake/v1`)

Waitlist intake follows the privacy-minimal schema [`advanced-waitlist-intake-v1.schema.json`](../schemas/advanced-waitlist-intake-v1.schema.json) (`x-elementeer-contract`: `elementeer-advanced-waitlist-intake/v1`):

| Field | Allowed Values / Format | Purpose |
|-------|-------------------------|---------|
| `schemaVersion` | `"elementeer-advanced-waitlist-intake/v1"` | Contract version identifier |
| `role` | `"agency"`, `"freelancer"`, `"in-house"`, `"plugin-developer"`, `"other"` | Operator context |
| `intendedWorkflow` | `"theme-builder"`, `"woocommerce"`, `"change-queue"`, `"brand-adaptation"`, `"multi-env"`, `"curated-library"`, `"other"` | Primary workflow interest |
| `teamSizeBand` | `"solo"`, `"2-5"`, `"6-20"`, `"21+"` | Team scale band |
| `consentGranted` | `true` | Explicit opt-in consent |
| `submittedAt` | ISO 8601 `date-time` | Submission timestamp |

## How to Request Early-Access Consideration

Send your `role`, `intendedWorkflow`, and `teamSizeBand` to [hello@elementeer.xyz](mailto:hello@elementeer.xyz) or follow updates via [Support Intake](../install/support.md). Never include WordPress credentials, `elem_`/`ek_` API keys, or confidential site content.

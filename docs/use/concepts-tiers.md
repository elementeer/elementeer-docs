# Product Tiers

Elementeer 2.5 uses a three-tier product model: **Free**, **Advanced**, and **Studio**. Every operational capability is anchored to exact source-derived counts in [`derived-surface-counts.json`](../reference/derived-surface-counts.json).

| Tier | Current Status in Elementeer 2.5 | Registered MCP Tools | Availability |
|------|----------------------------------|---------------------|--------------|
| **Free** | **Live (Soft Launch)** | **153** (`42` registrars) | Public open-core release — unlimited sites, no expiration, site-local API keys |
| **Advanced** | **Upcoming Private Paid Beta (Waitlist Only)** | **132** (`285` combined) | Private workflow layer — **not live or purchasable yet** |
| **Studio** | **Deferred (Future)** | **1** future seed tool (`286` total) | Future cross-site/cloud orchestration — **not currently available** |

---

## Free Tier (Live Soft Launch)

**153 MCP tools. Unlimited sites. Site-local API keys. No billing required.**

Free is a complete, production-capable toolkit for native Elementor delivery on your WordPress sites. It uses your **local Elementor Library** as its primary template target and site-local API keys generated under **Settings → Elementeer → API Keys**.

### Native Delivery, Editability Gates & Local Library Operations
- Native page, section, and widget delivery (`native-elementor` default mode)
- Hash-bound editability and publish gates (`evaluate_page_editability`, `publish_page`, `set_homepage`)
- Library-first idempotent composition and responsive/widget control validation (`compose_library_page`, `patch_composed_page`, `validate_widget_controls`, `convert_responsive_controls`)
- Granular widget patching, content maps, and transactional delta sessions (`patch_widget`, `apply_content_map`, `session_begin`, rollback)
- Page diffing (`diff_pages`) and pre-write structural validation (`validate_elementor_write`)
- Local Elementor Library full CRUD (`list_templates`, `get_template`, `create_template`, `update_template`, `delete_template`, `rename_template`, `duplicate_template`, `bulk_rename`, `extract_sections`, `audit_library`)
- Bridge screenshot request support (`request_screenshot`)

### Front-Door Wizards & Brand Setup
- Guided scenario front-door (`route_intent_wizard`, `plan_stack_bootstrap`, `wizard_new_site_lite`, `wizard_stack_bootstrap`, `wizard_relaunch_lite`, `wizard_optimization_lite`, `wizard_extension_lite`, `run_free_wizard_preset`, `run_free_guided_transition`)
- Module diagnostic wizards (`wizard_acf`, `wizard_comments`, `wizard_multi`, `wizard_plugin`, `wizard_export`, `wizard_health`, `wizard_forms`, `wizard_ally`, `wizard_lms`, `wizard_charity`)
- **Brand Setup Wizard** (`wizard_brand_setup`, `set_site_logo`, `set_global_colors`, `set_global_typography`)
- **Creator Light** (`creator_mode`, `compose_page_from_templates`) — compose pages from your local Elementor Library

### Site Intelligence, Content, SEO & Ecosystem Adapters
- Site assessment (`assess_site`), context (`set_site_context`, `get_site_context`), and prioritized recommendations (`get_recommendations`)
- Pages, posts, taxonomies, navigation menus, media library, WordPress settings, and form creation (`create_form`, `create_form_light`)
- Multi-plugin SEO (`get_seo_meta`, `update_seo_meta`), performance cache flush (`flush_elementor_cache`), database cleanup (`clean_database`), and accessibility scanning (`ally.ts`)
- Free addon/integration inspection & CRUD: Voxel (`voxel.ts`), Booking detection (`booking.ts`), LMS (`lms.ts`), Charity (`charity.ts`), Translation coverage (`translation.ts`), and 8 Elementor addon adapters (`essential-addons`, `ultimate-addons`, `crocoblock`, `powerpack`, `happy-addons`, `elementskit`, `premium-addons`, `the-plus-addons`)

---

## Advanced Tier (Upcoming Private Paid Beta — Waitlist Only)

!!! info "Not Live or Purchasable Yet"
    **Advanced** (`elementeer-pro` `2.1.10`) is an **upcoming private paid-beta workflow layer (waitlist only)**.
    Commercial licensing, checkout, billing, and entitlement gates are not open for public purchase during the Elementeer 2.5 Free soft launch. Join the waitlist via [Support Intake](../install/support.md).

When launched into private paid beta, Advanced adds **132 additional MCP tools** (`285` combined with Free):

- **Deeper Scenario & Creator Workflows:** `route_advanced_scenario`, `advanced_creator_mode`, `wizard_theme_builder`, `get_advanced_recommendations`, `plan_advanced_upgrade_path`
- **Brand Adaptation, Tokens & Output Critique:** `extract_design_tokens`, `plan_brand_adaptation`, `plan_rebuild_strategy`, `critique_rebuild_strategy`, `critique_elementor_output`
- **Governed Operations & Environments:** `queue_change`, `list_change_queue`, `review_change`, `apply_change`, environment staging/promotion tools, and template versioning
- **Curated Elementeer Library & Media Depth:** `list_premium_library_assets`, `inspect_premium_library_asset`, `plan_premium_library_usage`, `import_premium_library_asset`, stock image sideloading, and AI image generation
- **Deep E-Commerce, Booking & Performance:** WooCommerce full product/order/store CRUD, Amelia booking CRUD, AI batch translation, Critical CSS generation, mass export/import, and addon optimization

---

## Studio Tier (Deferred — Not Available)

!!! warning "Deferred Future Layer"
    **Studio** is **NOT currently available** and is out of scope for Elementeer 2.5.

Studio is the deferred future cross-site, cloud-library, and delivery orchestration layer (`1` internal seed tool `suggest_pipeline_path` in source; no cloud control plane or cross-site template storage exists today).

---

## Feature Comparison

| Feature | Free (Live Soft Launch) | Advanced (Private Beta — Waitlist Only) | Studio (Deferred — Not Available) |
|---------|-------------------------|----------------------------------------|-----------------------------------|
| **Availability** | **Live now** | **Waitlist only (not purchasable)** | **Deferred (not available)** |
| **Registered MCP Tools** | **153** | **+132 (285 combined)** | **+1 seed (286 total)** |
| **Sites & API Keys** | Unlimited sites; site-local keys | Unlimited sites; gated beta entitlement | Cross-site control plane (future) |
| **Native Page/Widget Delivery** | Full (`native-elementor` + delta sessions) | Full + critique/adaptation | Planned |
| **Local Elementor Library CRUD** | Full | Full + curated asset import | Planned cloud library |
| **Brand Setup & Creator Light** | Full | Full + `advanced_creator_mode` | Planned |
| **Theme Builder Automation** | Manual local templates | `wizard_theme_builder` | Planned |
| **WooCommerce / Amelia / AI Batch** | Detection / read coverage | Full CRUD & batch workflows | Planned |
| **Change Queue & Multi-Env Staging** | Local snapshots (10/post) | Change Queue + environment tools | Planned policy engine |
| **Cross-Site Cloud Orchestration** | — | — | Future |

*(Note: Any earlier historical `Free / Basic / Freelancer / Agency` pricing ladder concepts are superseded by the active **Free / Advanced / Studio** model.)*

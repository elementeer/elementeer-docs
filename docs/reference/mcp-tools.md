# MCP Tool Reference

Summary of the Elementeer 2.5 MCP tool surface (`@elementeer/mcp` `2.4.3`), derived directly from `elementeer-mcp/mcp-server/src/tools/index.ts` and recorded in [`derived-surface-counts.json`](derived-surface-counts.json).

## Derived Tool Counts by Tier

| Tier | Status in Elementeer 2.5 | Registered MCP Tools | Notes |
|------|--------------------------|---------------------|-------|
| **Free** | **Live (Soft Launch)** | **153** | Registered via `FREE_TOOL_REGISTRARS` (`42` registrars) |
| **Advanced** | **Upcoming Private Paid Beta (Waitlist Only)** | **132** | Registered via `ADVANCED_TOOL_REGISTRARS` (`32` registrars; `285` Free+Advanced; not live/purchasable yet) |
| **Studio Future** | **Deferred (Not Available)** | **1** | `suggest_pipeline_path` (`STUDIO_FUTURE_TOOL_REGISTRARS`; out of scope for 2.5) |
| **Total Registered** | — | **286** | Exact unique runtime tool count in `registerAllTools` |

---

## Core Free Tier Tools (153 Registered across 42 Registrars)

### Front-Door Wizards & Site Intelligence
- `route_intent_wizard`, `plan_stack_bootstrap`, `wizard_new_site_lite`, `wizard_stack_bootstrap`, `wizard_relaunch_lite`, `wizard_optimization_lite`, `wizard_extension_lite`, `run_free_wizard_preset`, `run_free_guided_transition`
- `assess_site`, `set_site_context`, `get_site_context`, `get_recommendations`, `explain_recommendation`
- `get_site_info`, `verify_tool_registration`, `list_sites`, `switch_site`, `get_site_fingerprint`, `get_destination_capabilities`, `validate_elementor_write`
- Module diagnostic wizards (`wizards.ts`): `wizard_acf`, `wizard_comments`, `wizard_multi`, `wizard_plugin`, `wizard_export`, `wizard_health`, `wizard_forms`, `wizard_ally`, `wizard_lms`, `wizard_charity`

### Native Page Delivery, Editability Gates & Library Composition
- **Editability & publish gates (`editability.ts`):**
  - `evaluate_page_editability` — Evaluate a page against `native-elementor` editability, deterministic SHA-256 `contentHash`, and `fallback-debt-v1` limits; records hash-bound `elementeer-editability/v1` report
  - `publish_page` — Publish an Elementor page (fails closed unless a fresh `allow` `EditabilityReport` exists for the exact `pageId` and current `contentHash`)
  - `set_homepage` — Assign WordPress `page_on_front` (fails closed when `page_id > 0` unless a fresh `allow` `EditabilityReport` exists for the exact `pageId` and `contentHash`)
- **Library-first composition & responsive controls (`library-composition.ts`):**
  - `compose_library_page` — Idempotent page composer that upserts Elementor Library templates by `componentKey` + `componentVersion` + `structureHash`, validates `nav-menu` and `tp_*` controls, and emits `elementeer-composition-manifest/v1`
  - `patch_composed_page` — Granular delta patch on a single widget/container with `expected_page_content_hash` optimistic locking
  - `validate_widget_controls` — Pre-write schema validation for `nav-menu` and `tp_*` widget controls against installed plugin versions
  - `convert_responsive_controls` — Lossless conversion between canonical `ResponsiveLayoutControls` (`desktop`/`tablet`/`mobile`) and Elementor settings + `__globals__` tokens
- **Page & delta operations:** `list_elementor_pages`, `get_page_data`, `describe_widget_type`, `update_page_data`, `compose_page_from_templates`, `save_page_section_as_template`, `save_full_page_as_template`, `diff_pages`
- **Delta session & surgical editing (`delta.ts`):** `patch_widget`, `apply_content_map`, `session_begin`, plus session inspection/commit/rollback tools
- **Bridge render evidence (`render.ts`):** `request_screenshot`
- **Content & Creator Light:** `creator_mode`, `create_page`, `create_post`, `update_post_meta`, `delete_post`, `list_taxonomies`, `create_term`, `update_term`, `delete_term`, `list_post_types`, `get_template_data`, `update_template_data`, `extract_sections`

### Local Elementor Library & Brand Setup
- `list_templates`, `get_template`, `create_template`, `update_template`, `delete_template`, `rename_template`, `duplicate_template`, `bulk_rename`, `list_by_type`, `set_category`, `set_tags`, `audit_library`
- `get_global_styles`, `set_global_colors`, `set_global_typography`, `set_site_logo`, `wizard_brand_setup`

### Navigation, Media, SEO, Performance & Forms
- Menus (`9` tools): `list_menus`, `create_menu`, `delete_menu`, `list_menu_items`, `create_menu_item`, `update_menu_item`, `delete_menu_item`, `list_menu_locations`, `assign_menu_location`
- Media (`4` tools): `list_media`, `get_media`, `update_media`, `delete_media`
- Settings & SEO (`4` tools): `get_site_settings`, `update_site_settings`, `get_seo_meta`, `update_seo_meta`
- Performance (`6` Free tools): `flush_elementor_cache`, `get_performance_report`, `clean_database`, plus cache/asset diagnostics
- Forms (`3` Free tools): `create_form_light`, `list_form_templates`, `create_form`

### Ecosystem Integrations (Free Surface)
- Addon detection & Free adapters: `list_active_addons` plus Free inspection/widget inventory across Essential Addons, Ultimate Addons, Crocoblock, PowerPack, Happy Addons, ElementsKit, Premium Addons, and The Plus Addons
- Domain integrations: Voxel (`voxel.ts`), Accessibility / Ally (`ally.ts`), Booking detection (`booking.ts`), LMS (`lms.ts`), Charity (`charity.ts`), and Translation coverage (`translation.ts`)

---

## Advanced Tier Tools (132 Registered — Upcoming Private Paid Beta, Waitlist Only)

> **Status:** Upcoming private paid-beta workflow layer (**waitlist only**; NOT live or purchasable yet).

- **Scenario & Theme Builder Workflows:** `route_advanced_scenario`, `advanced_creator_mode`, `wizard_theme_builder`, `get_advanced_recommendations`, `plan_advanced_upgrade_path`
- **Brand Adaptation, Tokens & Output Critique:** `extract_design_tokens`, `plan_brand_adaptation`, `plan_rebuild_strategy`, `critique_rebuild_strategy`, `critique_elementor_output`
- **Governed Change Queue & Environments:** `queue_change`, `list_change_queue`, `review_change`, `apply_change`, `list_environments`, `switch_environment`, `promote_environment`, `refresh_staging`, `cleanup_drafts`, `get_environment_status`, plus template versioning and workflow staging
- **Curated Library & Deeper Media:** `list_premium_library_assets`, `inspect_premium_library_asset`, `plan_premium_library_usage`, `import_premium_library_asset`, `search_stock_images`, `sideload_stock_image`, `generate_ai_image`, `audit_unused_media`
- **E-Commerce, Booking, Translation & Addon Optimization:** WooCommerce full CRUD (`13` tools), Amelia booking CRUD (`10` tools), AI batch translation, Critical CSS generation, mass import/export, and addon configuration optimization

---

## Studio Future Seed (1 Registered — Deferred, Not Available)

> **Status:** Deferred future cross-site/cloud orchestration layer (**NOT currently available**).

- `suggest_pipeline_path` — internal orchestration seed only; no Studio cloud control plane is available in Elementeer 2.5.

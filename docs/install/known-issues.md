# Known Issues & Native-Page Limitations

Elementeer 2.5 makes native, reusable, and editor-friendly Elementor delivery the default guarantee for the Free soft launch. Before deploying pages to production, review these known constraints and boundary rules.

## Native-Page Production Guarantee

### 1. Monolithic HTML/Shortcode Pages Fail Production Mode
Elementeer 2.5 distinguishes between `native-elementor`, `prototype-embed`, and bounded embeds:

- **`native-elementor` (default production mode):** Pages must be composed of native Elementor containers, headings, text widgets, buttons, images, and addon widgets stored in the local Elementor Library or page JSON.
- **Full-page HTML/shortcode embeds fail production validation:** Placing an entire page inside a single HTML or shortcode widget breaks site-owner editability in the Elementor editor and is rejected by production validation gates.
- **Bounded fallbacks only:** Small HTML/CSS/script embeds are permitted only when explicitly bounded and documented with fallback evidence.

### 2. API Write Success ≠ Render or Editability Proof
A successful REST API or MCP write confirms only that the Elementor payload passed schema validation and saved to WordPress post meta. It does **not** by itself prove visual rendering or editor health.

Always verify after significant writes:

- **Responsive viewports:** Check desktop, tablet, and mobile layouts (`1440px`, `768px`, `375px`) for overflow, wrapping, and spacing.
- **Theme Builder shell & backgrounds:** Confirm page layout templates, theme/page/root backgrounds, and sticky/mobile menu behaviors render as expected.
- **Elementor editor-open smoke:** Open the target page in the Elementor editor and confirm it loads without recovery or migration warnings.
- **Render evidence:** When using Elementeer Bridge (`0.3.2`), capture Playwright viewport screenshots (`request_screenshot`) to verify visual output.

### 3. Responsive & Control-Surface Validation
The Elementor widget contract exposes typed responsive values for typography, spacing, sizing, alignment, white-space, and style controls.

- Unknown or version-incompatible widget controls are rejected **before write** rather than silently dropped.
- Custom third-party Elementor widgets outside the supported Elementor core and adapter surface may require inspecting `describe_widget_type` before writing structured payloads.

### 4. Theme Builder & Elementor Pro Dependencies
- **Elementor Pro required for Theme Builder:** Creating or managing site-wide Theme Builder templates (`header`, `footer`, `single`, `archive`, `404`) requires Elementor Pro active on the WordPress site.
- **Display condition overlap:** Multiple active Theme Builder templates with overlapping conditions can cause duplicate headers/footers or suppress intended templates. Always inspect normalized conditions and verify exactly one intended template renders per location.
- **Tier boundary:** Guided `wizard_theme_builder` automation is part of the **Advanced** workflow layer (upcoming private paid beta, waitlist only). On **Free**, standard local template CRUD and page composition (`creator_mode` / `compose_page_from_templates`) operate against your local Elementor Library.

### 5. Library-First Composition & Delta Edits
- Reusable sections should live in the local Elementor Library and be referenced consistently rather than duplicated inline across pages.
- Granular widget/content edits should use targeted delta operations (`patch_widget`, `apply_content_map`, `session_begin`) instead of rewriting full page trees.

## Platform & Packaging Limitations (Elementeer 2.5)

### Site-Local API Keys Only (No Central Account Control Plane)
In Elementeer 2.5, API keys are generated and stored locally inside each WordPress site under **Settings → Elementeer → API Keys**. There is no central cloud account portal or centrally issued API key service in the Free soft launch.

### Advanced Tier: Upcoming Private Paid Beta (Waitlist Only)
- The **Advanced** tier (`elementeer-pro` `2.1.10`) is an **upcoming private paid-beta workflow layer (waitlist only)** and is **not live or purchasable yet**.
- Commercial license issuance, checkout, billing, and entitlement enforcement gates are not open for public purchase during the Elementeer 2.5 Free soft launch.

### Studio Tier: Deferred (Not Available)
- The **Studio** tier (cross-site orchestration, cloud template library, centralized policy control plane) is **deferred** and **not currently available**.
- Multi-site entries in `~/.elementeer/config.json` let an operator switch between locally configured sites, which is local client convenience—not Studio cloud sync.

### CLI Subcommand Scope
The `@elementeer/mcp` Node.js CLI directly exposes `init`, `sites`, `version` (`--version`), and `start` (default stdio MCP server). Operational diagnostics, site assessments, and page operations are executed as MCP tools through your connected AI client or via WordPress REST endpoints under `/wp-json/elementeer/v1/`.

## Need Help or Found a Bug?
- Review [Restore & Rollback](restore-rollback.md) before making major structural changes.
- See [Support Intake](support.md) to report bugs or join the Advanced waitlist.

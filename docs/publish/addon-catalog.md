# Addon Catalog

Available Elementeer addons and ecosystem extensions in the **Elementeer 2.5** stack. Addons install as WordPress plugins alongside Elementeer Core (`2.5.2`).

## Official Addons

### Elementeer Pro (`@elementeer/pro` / `elementeer-pro`)

The **Advanced** workflow layer (**132 additional MCP tools** including WooCommerce CRUD, AI batch translation, Amelia booking CRUD, Change Queue, environment staging, design tokens, and `wizard_theme_builder`).

- **Version:** `2.2.0` (`elementeer-pro`)
- **Status:** **Upcoming Private Paid Beta (Waitlist Only — NOT live or purchasable yet)**
- **License:** Proprietary
- **Canonical Source:** `git.langevc.com/elementeer/elementeer-pro` (private)
- **Waitlist:** Request private beta consideration via [Support Intake](../install/support.md)

### Elementeer Addon — Voxel (`elementeer-addon-voxel`)

Voxel Marketplace integration providing post type, taxonomy, listing, search, field, order, and membership operations.

- **Version:** `1.1.3`
- **Status:** Compatible with Elementeer 2.5 (`WordPress 6.5+`, `PHP 8.0+`, requires `elementeer`)
- **Canonical Source:** `git.langevc.com/elementeer/elementeer-addon-voxel`

Capabilities registered in Core/Voxel (`Capabilities.php`): `voxel:read`, `voxel:write`, `voxel:marketplace:read`, `voxel:marketplace:write`, `voxel:post-type:write`, `voxel:taxonomy:read`, `voxel:taxonomy:write`, `voxel:search:read`, `voxel:search:write`, `voxel:field:read`, `voxel:field:write`.

## Compatibility Matrix (Elementeer 2.5)

| Component / Addon | Elementeer Core `2.5.2` | `@elementeer/mcp` `2.5.1` | Elementor `3.28+` | PHP `8.0+` | Node.js `22+` |
|-------------------|-------------------------|---------------------------|-------------------|------------|---------------|
| `elementeer-addon-voxel` (`1.1.3`) | ✓ (`WP 6.5+`) | ✓ | ✓ | ✓ | ✓ |
| `@elementeer/pro` (`2.2.0`, private beta) | ✓ | ✓ | ✓ | ✓ | ✓ |

## Community Addons

Third-party WordPress plugins can register custom capabilities and tools via `elementeer_register_addons`. See [Addon Development](addon-development.md) and submit catalog proposals via the [GitHub mirror issues](https://github.com/elementeer/elementeer-mcp/issues).

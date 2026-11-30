# Capability Registry

The complete Elementeer 2.5 capability registry, matching the canonical authorization definitions in `elementeer/includes/Auth/Capabilities.php` and `elementeer-mcp/shared/src/types/auth.ts` (see [`derived-surface-counts.json`](derived-surface-counts.json)). The 22 documented MCP product domains remain part of the Elementeer 2.5 documentation contract after the Capacium distribution manifest was retired in MCP `2.5.2`.

## Derived Capability Counts

| Surface | Count | Source of Truth |
|---------|-------|-----------------|
| **Documented MCP Product Domains** | **22** | Elementeer 2.5 documentation contract, cross-checked against Core and shared authorization definitions |
| **Shared MCP Domain Key Capabilities** | **27** (+ **17** legacy aliases) | `elementeer-mcp/shared/src/types/auth.ts` |
| **WordPress Core Plugin Capabilities** | **66** across **23** groups (+ **29** legacy aliases) | `elementeer/includes/Auth/Capabilities.php` |

---

## WordPress Plugin Canonical Capabilities (66 across 23 Groups)

### Site Audit (`Site Audit`)
| Capability | Description |
|-----------|-------------|
| `site-audit:read` | Read site information, WordPress/Elementor status, and run site assessments |

### Stack Bootstrap (`Stack Bootstrap`)
| Capability | Description |
|-----------|-------------|
| `stack-bootstrap:read` | Inspect WordPress/Elementor bootstrap readiness |
| `stack-bootstrap:prepare` | Plan bootstrap prerequisites and dependency steps |
| `stack-bootstrap:write` | Apply stack bootstrap steps |

### Site Foundation (`Site Foundation`)
| Capability | Description |
|-----------|-------------|
| `site-foundation:read` | Read site foundation state |
| `site-foundation:write` | Apply foundational site setup |

### Design System (`Design System`)
| Capability | Description |
|-----------|-------------|
| `design-system:read` | Read Elementor Kit global colors, typography, buttons, forms |
| `design-system:write` | Update Elementor Kit colors, typography, and global design tokens |

### Content Structure (`Content Structure`)
| Capability | Description |
|-----------|-------------|
| `content-structure:read` | List and read pages, posts, templates, and widget schemas |
| `content-structure:write` | Create, update, and patch native Elementor pages, posts, and templates |

### Theme Structure (`Theme Structure`)
| Capability | Description |
|-----------|-------------|
| `theme-structure:read` | Read navigation menus, menu locations, and Theme Builder structures |
| `theme-structure:write` | Manage navigation menus, menu items, and Theme Builder templates |

### Library Operations (`Library Operations`)
| Capability | Description |
|-----------|-------------|
| `library-operations:read` | List, inspect, and audit local Elementor Library templates |
| `library-operations:write` | Create, update, rename, duplicate, and organize local Elementor templates |
| `library-operations:import` | Import templates into the local Elementor Library |
| `library-operations:export` | Export templates from the local Elementor Library |

### Media Operations (`Media Operations`)
| Capability | Description |
|-----------|-------------|
| `media-operations:read` | List, inspect, and audit WordPress media library items |
| `media-operations:write` | Upload, update, and manage media library items |

### Plugin Stack Context (`Plugin Stack Context`)
| Capability | Description |
|-----------|-------------|
| `plugin-stack-context:read` | Inspect installed plugins, addons, and wizard diagnostics |
| `plugin-stack-context:prepare` | Prepare plugin-stack recommendations |

### Governance (`Governance`)
| Capability | Description |
|-----------|-------------|
| `governance:read` | Read governance rules and queued change items |
| `governance:review` | Approve or reject queued changes (Advanced private paid beta) |
| `governance:apply` | Apply approved queued changes (Advanced private paid beta) |
| `governance:write` | Update governance settings |
| `governance:queue` | Enqueue operations for review |

### Workflow Orchestration (`Workflow Orchestration`)
| Capability | Description |
|-----------|-------------|
| `workflow-orchestration:read` | Inspect workflow state |
| `workflow-orchestration:prepare` | Plan multi-step workflow transitions |
| `workflow-orchestration:write` | Execute staged workflows |

### Site Settings (`Site Settings`)
| Capability | Description |
|-----------|-------------|
| `site-settings:read` | Read WordPress core and Elementor settings |
| `site-settings:write` | Update WordPress and Elementor settings |

### SEO Operations (`SEO Operations`)
| Capability | Description |
|-----------|-------------|
| `seo-operations:read` | Detect SEO plugins (Yoast, RankMath, SEOPress, AIOSEO) and read SEO metadata |
| `seo-operations:write` | Update SEO metadata and focus keywords |

### Performance Operations (`Performance Operations`)
| Capability | Description |
|-----------|-------------|
| `performance-operations:read` | Read Elementor CSS cache status and performance reports |
| `performance-operations:write` | Flush Elementor CSS cache and run database cleanup |

### E-commerce Operations (`E-commerce Operations`)
| Capability | Description |
|-----------|-------------|
| `ecommerce-operations:read` | Inspect WooCommerce store status, products, and orders |
| `ecommerce-operations:write` | Create/update WooCommerce products, orders, and settings (Advanced private paid beta) |

### Ecosystem & Diagnostics Groups
| Group | Canonical Capabilities |
|-------|-----------------------|
| `Ally` | `ally:read`, `ally:trigger` |
| `Translation` | `translate:read`, `translate:write` |
| `LMS` | `lms:read` |
| `Charity` | `charity:read` |
| `Booking` | `booking:read`, `booking:write` |
| `Voxel` | `voxel:read`, `voxel:write`, `voxel:marketplace:read`, `voxel:marketplace:write`, `voxel:post-type:write`, `voxel:taxonomy:read`, `voxel:taxonomy:write`, `voxel:search:read`, `voxel:search:write`, `voxel:field:read`, `voxel:field:write` |
| `Diagnostics` | `diagnostics:read`, `diagnostics:write` |
| `Addon Analysis` | `addon-analysis:read`, `addon-analysis:write` |

Additional specialized capabilities registered in `Capabilities::ALL` (`66` total): `snapshot:read`, `snapshot:write`, `workflow:read`, `workflow:write`, `plugin-stack:write`, `media-stock:search`, and `media-ai:generate`.

---

## Documented MCP Product Domains (22)

`site-audit`, `stack-bootstrap`, `site-foundation`, `design-system`, `content-structure`, `theme-structure`, `library-operations`, `media-operations`, `plugin-stack-context`, `governance`, `ally`, `translate`, `lms`, `charity`, `booking`, `voxel`, `diagnostics`, `workflow-orchestration`, `site-settings`, `seo-operations`, `performance-operations`, `ecommerce-operations`.

## Legacy Aliases

`Capabilities::LEGACY` (`29` entries in Core PHP; `17` in `@elementeer/shared`) maps older capability strings such as `site:read`, `templates:read`, `templates:write`, `pages:write`, `global-styles:write`, and `media:read` to canonical domain capabilities automatically.

## Wildcard Keys (Local Development Only)

```
*
```

!!! warning
    Wildcard keys grant unrestricted access. Use only in local development/test containers. Never deploy wildcard keys to production.

# API Keys & Capabilities

API keys are the primary authentication mechanism between the Elementeer MCP server (`@elementeer/mcp` `2.5.2`) and your WordPress site (`elementeer` `2.5.2`). Every key is **site-local** (generated inside your WordPress admin) and scoped to a set of capabilities.

## Site-Local Key Structure

In Elementeer 2.5, there is no central cloud account or key-issuance portal. Keys are generated directly on each WordPress site under **Settings → Elementeer → API Keys**:

```
elem_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

Keys are displayed only once upon creation. Store them securely in `~/.elementeer/config.json` or environment variables (`ELEMENTEER_API_KEY`).

## Capability System (Derived Counts)

Elementeer's capability surface is organized across the MCP contract and the WordPress Core plugin:

- **22 documented MCP capability domains** in the Elementeer 2.5 product contract
- **27 shared MCP domain key capabilities** in `elementeer-mcp/shared/src/types/auth.ts` (plus **17** legacy key aliases)
- **66 canonical WordPress plugin capabilities across 23 groups** in `elementeer/includes/Auth/Capabilities.php` (plus **29** transitional legacy aliases)

See the complete [Capability Registry](../reference/capabilities.md) and [`derived-surface-counts.json`](../reference/derived-surface-counts.json).

### Core Capability Groups (23 Plugin Groups)

| Group | Example Capabilities |
|-------|---------------------|
| `Site Audit` | `site-audit:read` |
| `Stack Bootstrap` | `stack-bootstrap:read`, `stack-bootstrap:prepare`, `stack-bootstrap:write` |
| `Site Foundation` | `site-foundation:read`, `site-foundation:write` |
| `Design System` | `design-system:read`, `design-system:write` |
| `Content Structure` | `content-structure:read`, `content-structure:write` |
| `Theme Structure` | `theme-structure:read`, `theme-structure:write` |
| `Library Operations` | `library-operations:read`, `library-operations:write`, `library-operations:import`, `library-operations:export` |
| `Media Operations` | `media-operations:read`, `media-operations:write` |
| `Plugin Stack Context` | `plugin-stack-context:read`, `plugin-stack-context:prepare` |
| `Governance` | `governance:read`, `governance:review`, `governance:apply`, `governance:write`, `governance:queue` |
| `Workflow Orchestration` | `workflow-orchestration:read`, `workflow-orchestration:prepare`, `workflow-orchestration:write` |
| `Site Settings` | `site-settings:read`, `site-settings:write` |
| `SEO Operations` | `seo-operations:read`, `seo-operations:write` |
| `Performance Operations` | `performance-operations:read`, `performance-operations:write` |
| `E-commerce Operations` | `ecommerce-operations:read`, `ecommerce-operations:write` |
| `Ally` | `ally:read`, `ally:trigger` |
| `Translation` | `translate:read`, `translate:write` |
| `LMS` | `lms:read` |
| `Charity` | `charity:read` |
| `Booking` | `booking:read`, `booking:write` |
| `Voxel` | `voxel:read`, `voxel:write`, `voxel:marketplace:*`, `voxel:taxonomy:*`, `voxel:search:*`, `voxel:field:*` |
| `Diagnostics` | `diagnostics:read`, `diagnostics:write` |
| `Addon Analysis` | `addon-analysis:read`, `addon-analysis:write` |

*(Legacy scope strings such as `site:read`, `templates:read`, `templates:write`, `pages:write`, `global-styles:write`, and `media:read` remain accepted as transitional aliases in `Capabilities.php`, mapping automatically to canonical domain scopes.)*

## Scoping Keys Minimally

Create separate site-local keys with the minimum capabilities needed per workflow:

```json
// Read-only key for site audits
{
  "name": "Read-Only Audit",
  "capabilities": [
    "site-audit:read",
    "content-structure:read",
    "library-operations:read",
    "design-system:read",
    "media-operations:read"
  ]
}
```

```json
// Standard native page-delivery key
{
  "name": "Claude Desktop",
  "capabilities": [
    "site-audit:read",
    "design-system:read", "design-system:write",
    "content-structure:read", "content-structure:write",
    "library-operations:read", "library-operations:write",
    "media-operations:read", "media-operations:write",
    "seo-operations:read", "seo-operations:write",
    "performance-operations:read", "performance-operations:write"
  ]
}
```

!!! tip "One key per agent"
    Create a separate site-local API key for each AI client or CI pipeline so you can revoke one without disrupting others.

## Wildcard Keys

For local development and testing only, you can create a wildcard key:

```
capabilities: ["*"]
```

!!! warning "Never use wildcard keys in production"
    A wildcard key bypasses all capability checks. Use it only in local test containers.

## Key Management

- **Generation:** **Settings → Elementeer → API Keys → Add New Key**.
- **Revocation:** Immediate — revoking a key in WordPress admin blocks subsequent requests with HTTP `401`.
- **Rotation:** Generate a replacement key, update `~/.elementeer/config.json` or `ELEMENTEER_API_KEY`, verify connectivity, then revoke the old key.

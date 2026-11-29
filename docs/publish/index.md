# Publish & Extend Elementeer

Elementeer is built for extensibility. The open-core architecture lets you build addons, register custom capabilities, and publish integrations that extend what AI agents can do with Elementor.

## What You Can Build

### Addons

Addons are WordPress plugins that hook into Elementeer's extension system. They can:

- **Register new MCP tools** — expose additional operations to AI agents
- **Register new capabilities** — define custom permission scopes for your tools
- **Add REST endpoints** — create new API routes under the Elementeer namespace
- **Integrate third-party plugins** — bridge any WordPress plugin to AI agents through Elementeer

### Conversion Bridges

The Conversion Bridge API lets external systems convert their formats into Elementor JSON — HTML to Elementor, design tool exports, or any structured format that maps to Elementor's widget model.

### Custom Policies

For the deferred **Studio** tier (not currently available in Elementeer 2.5), organizational policies are planned for cross-site portfolio governance.

## Extension Architecture

```
Elementeer Core Plugin (2.4.1)
    │
    ├── Core REST API (elementeer/v1)
    │
    ├── Extension Registry
    │   ├── Addon Loader
    │   ├── Capability Registry (66 capabilities / 23 groups)
    │   └── Tool Discovery
    │
    └── Addons
        ├── elementeer-pro (2.1.10 — Advanced private paid beta, waitlist only)
        ├── elementeer-addon-voxel (1.1.3 — Voxel integration)
        └── Your Custom Addon
```

## Getting Started

1. **[Build an Addon](addon-development.md)** — Register with Elementeer, create tools, and expose capabilities
2. **[Register Capabilities](capabilities.md)** — Define permission scopes that control tool access
3. **[Browse the Addon Catalog](addon-catalog.md)** — See available addons and compatibility
4. **[Use the Bridge API](bridge-api.md)** — Convert external formats and capture render evidence
5. **[Roadmap](roadmap.md)** — See Elementeer 2.5 status and upcoming phases

## Developer Resources

- **License:** Elementeer MCP server is Apache-2.0. The Core WordPress plugin is GPL-2.0-or-later.
- **Canonical Forgejo:** [git.langevc.com/elementeer](https://git.langevc.com/elementeer)
- **Read-Only GitHub Mirrors:** [github.com/elementeer/elementeer-mcp](https://github.com/elementeer/elementeer-mcp) & [github.com/elementeer/elementeer](https://github.com/elementeer/elementeer)
- **Public Issues:** [GitHub Mirror Issues](https://github.com/elementeer/elementeer-mcp/issues)

# Contribute

Elementeer is open-core — the MCP server (`@elementeer/mcp`, Apache-2.0) and WordPress Core plugin (`elementeer`, GPL-2.0-or-later) welcome contributions. Canonical development happens on our self-hosted Forgejo instance (`git.langevc.com/elementeer/`); the GitHub repositories are **public read-only distribution mirrors**.

> [!NOTE]
> **Bug reports are welcome via GitHub Mirror Issues.** Pull requests, releases, and canonical tags are applied upstream on Forgejo (`git.langevc.com`) and synced back to the read-only GitHub mirrors.

## Ways to Contribute

### Report Bugs

Found an issue in Elementeer 2.5? Follow the [Support Intake](install/support.md) checklist and open an issue on the public GitHub mirror:

- Elementeer Core / MCP / Bridge / Specs versions (`2.5.1` / `2.5.0` / `0.4.0` / `1.0.0`)
- WordPress (`6.0+`), Elementor (`3.28+`), PHP (`8.0+`), and Node.js (`22+`) versions
- Steps to reproduce, sanitized tool output, and expected vs. actual behavior

| Component | Canonical Repository (Forgejo) | Read-Only Mirror (GitHub) |
|---|---|---|
| WordPress Plugin (`elementeer`) | [git.langevc.com/elementeer/elementeer](https://git.langevc.com/elementeer/elementeer) | [github.com/elementeer/elementeer](https://github.com/elementeer/elementeer) |
| MCP Server (`elementeer-mcp`) | [git.langevc.com/elementeer/elementeer-mcp](https://git.langevc.com/elementeer/elementeer-mcp) | [github.com/elementeer/elementeer-mcp](https://github.com/elementeer/elementeer-mcp) |
| Elementeer Bridge (`elementeer-bridge`) | [git.langevc.com/elementeer/elementeer-bridge](https://git.langevc.com/elementeer/elementeer-bridge) | [github.com/elementeer/elementeer-bridge](https://github.com/elementeer/elementeer-bridge) |
| Documentation (`elementeer-docs`) | [git.langevc.com/elementeer/elementeer-docs](https://git.langevc.com/elementeer/elementeer-docs) | [github.com/elementeer/elementeer-docs](https://github.com/elementeer/elementeer-docs) |

### Documentation

Improvements to clarity, accuracy, and completeness are always welcome. Open an issue on the [elementeer-docs GitHub mirror](https://github.com/elementeer/elementeer-docs/issues).

### Addon Development

Build and publish your own Elementeer addons. The addon system is documented in [Addon Development](publish/addon-development.md).

## Development Setup

Clone from the canonical Forgejo instance (or use the read-only GitHub mirrors for local inspection):

### MCP Server (Node.js 22+)

```bash
# Canonical Forgejo
git clone https://git.langevc.com/elementeer/elementeer-mcp.git
# Or read-only GitHub mirror:
# git clone https://github.com/elementeer/elementeer-mcp.git

cd elementeer-mcp
npm install
npm run dev
```

### WordPress Plugin (PHP 8.0+)

```bash
# Canonical Forgejo
git clone https://git.langevc.com/elementeer/elementeer.git
# Or read-only GitHub mirror:
# git clone https://github.com/elementeer/elementeer.git

cd elementeer
composer install
```

## License

By contributing, you agree that your contributions will be licensed under the same terms as the repository:

- **MCP Server:** Apache-2.0
- **WordPress Plugin:** GPL-2.0-or-later
- **Documentation:** CC BY 4.0

See [License](legal/license.md) for full license texts.

## Community & Support

- **Support Intake:** [Support Intake](install/support.md)
- **GitHub Mirror Issues:** [github.com/elementeer/elementeer-mcp/issues](https://github.com/elementeer/elementeer-mcp/issues)
- **Email / Advanced Waitlist:** [hello@elementeer.xyz](mailto:hello@elementeer.xyz)
- **Docs:** [docs.elementeer.xyz](https://docs.elementeer.xyz)

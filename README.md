# Elementeer Documentation

> [!NOTE]
> **Canonical vs. Public Mirror.** Canonical development happens on our self-hosted Forgejo instance (`https://git.langevc.com/elementeer/elementeer-docs`).
> The GitHub copy (`https://github.com/elementeer/elementeer-docs`) is a **read-only distribution mirror** kept in sync for visibility and installation. Bug reports are welcome via GitHub Issues; pull requests and releases are applied upstream on Forgejo and synced back.

Public, user-facing documentation for **Elementeer 2.5** — built with [MkDocs Material](https://squidfunk.github.io/mkdocs-material/).

**Site:** [docs.elementeer.xyz](https://docs.elementeer.xyz)

## Product Truth (Elementeer 2.5)

- **Current Baseline:** **Elementeer 2.5** (Core `2.5.1`, MCP `@elementeer/mcp` `2.5.0`, Pro `2.2.0` [private beta], Bridge `0.4.0`, Specs `1.0.0`, Voxel `1.1.3`)
- **Free:** Live soft launch for native Elementor page/section/widget delivery, local Elementor Library operations, and site-local API keys (`153` registered MCP tools across `42` Free registrars; `285` Free+Advanced; `286` total registered).
- **Advanced:** Upcoming private paid-beta workflow layer (**waitlist only** — NOT live or purchasable yet; `132` additional MCP tools).
- **Studio:** Deferred future cross-site/cloud/delivery orchestration layer (**NOT currently available**; `1` future seed tool).

## Local development

```bash
pip install mkdocs mkdocs-material
mkdocs serve
```

## Build & Verify

```bash
python3 scripts/derive-mcp-surface-counts.py --check --out docs/reference/derived-surface-counts.json
bash -eo pipefail scripts/verify-elm25-docs-001.sh
```

## Deploy

Push to `main` on Forgejo triggers `.forgejo/workflows/deploy.yml`, which builds and publishes to `docs.elementeer.xyz`, and `.forgejo/workflows/mirror.yml`, which syncs to the read-only GitHub mirror.

## Structure

- `mkdocs.yml` — Site configuration and navigation
- `docs/` — All Markdown content (including `docs/reference/derived-surface-counts.json`)
- `scripts/derive-mcp-surface-counts.py` — Deterministic tool/capability count derivation from `elementeer-mcp`
- `scripts/verify-elm25-docs-001.sh` — Strict MkDocs build and product-truth verification gate
- `docs/assets/` — Brand CSS, logos, favicon

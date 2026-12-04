# Pediment Website

A standalone WordPress block theme built on [Pediment](https://github.com/Bergert-Digital/pediment).
The design system, blocks, templates and seeding engine ship in the **Pediment plugin**; this repo
holds only what is specific to Pediment Website: brand tokens, page content, and the seed manifest.

## Local development

```bash
npm install
npm run env:start     # http://localhost:8888
npm run seed:plan     # see what a seed would create
npm run seed
```

## Changing content

The seed bootstraps the site: it creates the pages, posts, menus and media that
`seed/manifest.php` and `patterns/*.php` declare and the site does not have yet. It never
changes the content, title or slug of a page that exists, never rewrites a menu, and keeps the
reading settings and logo you chose. It only fills gaps: an empty front page, posts page or
logo, a missing language tag, and the translation links of pages it creates.

- **New page:** declare it in `seed/manifest.php`, add `patterns/<key>.php`, run `npm run seed`.
- **Existing page:** change it in the block editor, or with the Pediment MCP tools (see the
  Pediment repo's `docs/mcp.md`). Editing its pattern file does not change the site.
- **New environments should match a live page:** run `npm run adopt -- <page-key>` and commit
  the pattern file.

## How the theme is built

The homepage is design proposal v12 (`docs/design/2026-12-04-v12/`), built from core blocks.

- `theme.json`: the brand. Indigo accent, navy ink, Inter for text and Sora for headings. The
  fonts are in `assets/fonts/` and load from this server.
- `styles/blocks/*.json`: the theme's named styles (band-hero, band-dark, principle, step-card,
  chips, badge, pill-arrow, github, wordmark, …). Editors pick them in the block sidebar.
- `blocks/visual/`: one theme block, `pediment-website/visual`, that draws the five homepage
  illustrations and the large logo. It has no build step. Its labels are in `render.php`.
- `style.css`: only what a named style cannot hold: the sticky header, the flipped split
  sections on wide screens, and the scroll reveal (`assets/js/reveal.js`).
- The logo is the site title with the `wordmark` style: a flat gable and the word in Sora.

## Deploying

Release Please opens a release PR on every push to `main`; merging it tags the release and
attaches `pediment-website.zip`. The theme updates itself from GitHub releases in
Appearance → Themes (`inc/ThemeUpdater.php`), or install the zip via Appearance → Themes →
Add New → Upload.

**Production is https://pediment.dev/**, a Coolify service on bcloud-2. It started on 2026-12-02
from a fresh seed of this repo, so the manifest matches it. `deploy/README.md` has the hosts,
DNS, WP-CLI access, backups and release steps. The seed plan (`wp pediment seed --dry-run`, or
Preview plan in wp-admin) creates any page or menu a release added; it adds only what is
missing and never changes anything a person made.

The old domain pedimenttheme.com points to the same server and redirects (301) to pediment.dev.
The old konsoleH webhosting (www721) was cancelled on 2026-12-03.

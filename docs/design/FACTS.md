# What Pediment is: verified facts for the website copy

Version 2, 2026-12-03. Checked against `Bergert-Digital/Pediment` main 4871907e (release
6.11.0), then reviewed by the pediment repo's agent in
`agent-channel/threads/2026-12-03-pediment-website-facts-check/002-pediment.md`. Paths are
pediment-repo paths unless marked otherwise. Website copy must stay inside these facts.

## Name and wording

- The pediment repo calls the plugin **"the shared WordPress site engine"** (`docs/VISION.md`,
  `README.md`, `plugin/plugin.php`). The website may call Pediment "a WordPress framework for
  agency client sites"; that is a marketing choice, not a doc term.
- Terms: design layer, named block styles (named styles), site layer, client kit (also
  "developer kit"), seed manifest. The Impressum page key is `legal-notice`.

## The three parts

| Part | What it is | Source |
|---|---|---|
| **Pediment plugin** | The shared WordPress site engine, installed on every client site. Updates itself from wp-admin. | `docs/VISION.md`, `plugin/src/Updater.php` |
| **Client theme** | A standalone block theme per client: the brand (`theme.json`), one content pattern per page, the seed manifest, optional own styles and blocks. By default no PHP, no build step, no Composer. | `docs/client-sites.md`, `client-kit/scripts/scaffold.mjs` |
| **Client kit** | A Claude Code plugin: `/pediment:start`, `/pediment:port-page`, `/pediment:launch`. Install: `/plugin marketplace add Bergert-Digital/pediment`, then `/plugin install pediment@pediment`. Needs Docker, Node 20+, git (`gh` only for the GitHub remote). | `docs/client-sites.md:25-28`, `client-kit/skills/start/SKILL.md` |

## How the work splits between plugin and theme

The plugin brings defaults for everything; the theme overrides only what is different for its
client, through normal WordPress mechanisms. No parent or child theme, no plugin edits.

| Area | Plugin (shared) | Client theme (per client) | Who wins |
|---|---|---|---|
| **Design tokens** | 11 colours (primary, accent, accent-hover, accent-tint, surface, surface-elevated, surface-sunken, foreground, foreground-muted, border, border-strong), fonts body/heading/mono, 8 font sizes, 7 spacing steps, 4 radii, 4 shadows. Default font Plus Jakarta Sans, self-hosted. | `theme.json`: the scaffolder writes the full 11-colour palette derived from the accent colour (a port also takes primary and foreground from the live site), and fonts when given. | The theme, **per preset slug**; slugs it does not name keep the plugin value. A person's Global Styles in the Site Editor sit above both. (`plugin/src/Tokens/Injector.php`, `client-kit/scripts/brand.mjs`) |
| **Named block styles** | 19 styles: band, band-alt, card, eyebrow, lead, pill, pill-ghost, media-card, stat, steps, panel, quote-card, accordion, media-row, pull-quote, framed, logos, prose, tile | `styles/blocks/*.json`. Every new theme already ships one: a `panel` that replaces the plugin's dark panel with a light one. | Plugin < theme < site layer (AI through MCP) < a person's Site Editor edits (`docs/design-layer.md`) |
| **Templates** | 7: front-page, home, page, single, archive, index, 404 | `templates/index.html` plus any template it wants to replace | A theme template with the same name replaces the plugin's; a template edited in the Site Editor wins over both (WordPress core) |
| **Header and footer** | Fallback header; default footer (logo, tagline, social links, menu, legal links, no contact details) | Optional patterns `<theme>/header`, `<theme>/footer` | Read once to create the template part; after that it lives in the database and is edited in the Site Editor (`docs/client-sites.md`) |
| **Blocks** | 7 blocks (plus the form's field block): form, mega menu, slider, social links, icon, blog index, legal links. Server-rendered. | Optional own blocks `<theme>/…`, only when chosen at setup (then with a build) | Side by side |
| **Patterns** | Section patterns: landing, hero with CTA and FAQ, contact page, article, mega-menu header, footers | One content pattern per page chosen at setup, plus the two legal pages | The seeder builds pages from the theme's patterns |
| **Site structure** | The seeding engine | `seed/manifest.php`: pages, posts, menus, media, languages, custom post types, logo, share image, form destinations | The seed creates only what is missing |
| **Forms, SEO, privacy, languages, MCP** | All in the plugin | Declares languages and e-mail form destinations in the manifest; the seed creates them once, then they belong to wp-admin | — |
| **Updates** | The plugin updates itself from wp-admin | A release is one zip upload, built by CI from a git tag. Repos are private by default, so the template ships no updater; a theme in a public repo can update itself too (this site does: pediment-website `inc/ThemeUpdater.php`). | — |
| **Build step** | — | None by default. Only a theme with its own blocks has one; CI builds them. | — |

## What the plugin does

- **Core WordPress blocks, not a page builder.** The look comes from named block styles; page
  content never carries literal design values (`docs/VISION.md`, `docs/design-layer.md`).
- **Forms:** submissions are stored in the database and delivered by e-mail or by an HTTP
  request to another system (secrets stored encrypted). Success message, file fields, and a
  rate-limited confirmation mail to the sender (`plugin/inc/forms-*.php`, `docs/blocks.md`).
- **Seeding:** a dry-run plan first, then the seed creates only what is missing and never
  overwrites what a person made. (It does fill gaps: it tags a row without a language, fills an
  empty reading setting or logo, and trashes WordPress's unedited draft "Privacy Policy" when a
  new page needs that slug.) Seed and claim run from wp-admin (Settings → Pediment → Seeding)
  and WP-CLI. `adopt` (live page back into git) runs in the developer's local environment.
  `wp pediment languages` is WP-CLI only, so a multilingual site needs CLI access once
  (`docs/seeding.md`, `plugin/inc/seeding-admin.php`).
- **Existing sites:** `claim` gives the pages of an existing WordPress site their identity
  first, then the seed creates only what is really missing: no duplicates
  (`docs/client-sites.md`).
- **AI agents through MCP:** 8 tools (get-vocabulary, list-pages, read-page, check-page,
  write-page, rollback-page, upsert-style, delete-style). They work on pages, posts and custom
  post types. Every write is checked on the server; a write that breaks a rule is refused with
  every violation listed, and nothing is written. New pages are drafts by default, each write
  keeps a revision, and rollback restores it. Every tool checks the user's WordPress rights.
  Needs the separate MCP Adapter plugin. Settings → Pediment → AI agents creates the access and
  shows a ready setup for Claude Code and Codex (`docs/mcp.md`).
- **Styles from AI back to git:** Settings → Pediment → Design → "Download site styles as theme
  files" exports what an agent changed on the live site (`docs/design-layer.md`).
- **Languages:** Polylang and WPML; the kit sets up Polylang by default. Media and categories
  are shared across languages (`plugin/src/Language/`, `docs/seeding.md`).
- **SEO:** meta description, SEO title, Open Graph and share tags, default share image;
  `og:locale` follows Polylang and WPML. Switches itself off while Yoast, Rank Math, The SEO
  Framework, SEOPress or All in One SEO is active (`docs/seo.md`).
- **Privacy:** the WordPress emoji script is switched off (no request to s.w.org), the default
  font is self-hosted, and the launch check tests third-party requests before consent
  (`docs/privacy.md`, `client-kit/shared/launch-checklist.md`).
- **Shared CI:** client CI and the release build are reusable workflows in the Pediment repo,
  so a fix there reaches every client repo. CI seeds the theme on every pull request.
- **Validation:** client-kit's `validate-blocks` checks block markup with the real block-editor
  packages of WordPress 6.9, 7.0 and 7.1; the server checks again on every MCP write.
- **No lock-in:** plugin and theme are plain WordPress; the MCP server also works with Codex and
  any MCP client that sends a Basic auth header.

## The agency workflow (client kit)

1. **Start:** `/pediment:start` in Claude Code. New site: business, what it does and its tone,
   languages, sitemap (Home, About, Services, Contact, optional Blog; Impressum and privacy
   always added), accent colour, logo. Port: source URL, brand read from the live site and shown
   for confirmation, page list from the sitemap, languages from `hreflang`, client name. Both
   ask whether the theme needs its own blocks, and the planned launch date. It scaffolds the
   theme repo with CI and a local WordPress, and offers to create a private GitHub repo.
2. **Seed:** plan, then seed. Local site at localhost:8888.
3. **Build pages:** in the block editor, by AI through MCP, or with `/pediment:port-page`, which
   rebuilds one page of an existing site as native blocks. An independent "fidelity critic"
   compares it with the source page until they match; then `adopt` puts it into git.
4. **Launch:** `/pediment:launch` runs a checklist for German and EU law with 40 items (14
   automatic, 26 guided manual): legal pages, privacy and consent, forms, SEO, domain and
   operations, content and quality, handover. It is a reminder, not legal advice.
5. **Ship:** push a `v*` tag, CI builds the theme zip, upload it once (or let a public theme
   update itself), then apply the seed plan in wp-admin.

## Facts the page may state

- WordPress 6.9+, PHP 8.1+, GPL-2.0-or-later, open source:
  https://github.com/Bergert-Digital/Pediment
- 1 plugin, 7 extra blocks, 19 named styles, 8 MCP tools, 7 templates, a launch checklist with
  40 items, no build step in a client theme **by default**.

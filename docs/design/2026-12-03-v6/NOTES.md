# v6: design notes

## What changed from v5

- **New logo.** The triangle-over-bar mark is gone. The page uses option A from `logos.html`: a
  plain, wide, low triangle with the wordmark "Pediment".
- **One icon system.** Every icon on the page comes from one set of line icons, used the same way
  everywhere (see below).
- **Simple visuals.** Each scene has one idea and 3 to 5 elements, with big shapes and labels of 1
  to 3 words. There are no numbers, palette strips, font samples, URL bars, detail lines or
  reason lists in the visuals.
- **Fewer numbers in the text.** Only the requirements (WordPress 6.9+, PHP 8.1+) and the
  validated WordPress versions (6.9, 7.0, 7.1) remain. The copy is the fact-checked v5 copy,
  shortened. No new claims were added.

Style, gradient band, page order, scroll-triggered scenes and reduced motion are as in v5.

## Logo (`logos.html`)

**Option A, used on the page: triangle + wordmark.** A pediment shape with round corners,
about 2.6 times as wide as it is high (`M2.5 12.2 L16 2 L29.5 12.2 Z`, stroked 2.6 with round
joins, in a 32 × 14 box). It has no bar and no second shape, so it does not read as a play or
eject button. Gradient indigo → orchid → coral; one-colour versions are navy, or white on navy
and on the gradient. The wordmark is "Pediment" in Inter 700, −0.03em. The favicon is a slightly
taller version (2:1) in a 32 × 32 box, so it still reads at 16 px.

**Option B: wordmark only.** "Pediment" in Inter 700, −0.01em. The dot of the "i" is a small
gradient pediment triangle; the "i" is a dotless "ı" with a CSS `::before` triangle. The favicon
is a white "P" on a gradient tile.

**To switch the page to option B:**
1. In `index.html`, replace the two `.brand` links' contents (the `<svg><use href="#mark"/></svg>`
   plus the text) with `<span class="wm">Ped<span class="i">ı</span>ment</span>`. Keep
   `aria-label="Pediment home"` on the link.
2. Copy the `.wm` and `.wm .i::before` rules from `logos.html` into the page CSS.
3. Replace the favicon data URI with the `favP` symbol from `logos.html` as a standalone SVG.
4. In the CTA, replace the triangle with the "P" tile, or drop it. The scenes keep the triangle as
   the "Pediment" symbol, or use the "P" tile there too.

## Icon system

All icons are 24 × 24, 2 px stroke, round caps and joins, no fill, `currentColor`, in the style of
Lucide. They are drawn once as `<symbol id="i-…">` and placed with `<use>`. In tiles, an icon
takes 52% of the tile, and tiles have a 28% corner radius.

| Thing | Icon id | Drawing | Used in |
|---|---|---|---|
| Design system (styles) | `i-design` | palette | hero, scene 1, features ("Named styles") |
| Templates | `i-templates` | layout of three panels | hero, scene 1 |
| Blocks | `i-blocks` | four squares | hero, scene 1, scene 6 (the AI's change), features ("Extra blocks") |
| Forms | `i-forms` | form with lines | hero, scene 1, features |
| Updates | `i-updates` | two circling arrows | hero, scene 3 |
| Languages | `i-languages` | globe | features |
| SEO | `i-seo` | magnifier | features |
| Privacy | `i-privacy` | closed lock | features |
| No lock-in | `i-unlock` | open lock | features |
| AI agents | `i-ai` | sparkles | scene 2 (AI changes), scene 6 |
| Site structure (pages) | `i-pages` | sitemap | scene 4 ("Plan") |
| Launch checklist | `i-checklist` | checklist | scene 4 ("Launch") |
| Client theme / brand | `i-theme` | brush | hero theme cards, scene 1, scene 2 |
| Editing | `i-edit` | pen | scene 2 (your edits), scene 4 ("Build"), scene 6 (draft) |
| Start (questionnaire) | `i-start` | speech bubble | scene 4 |
| Ship (release) | `i-ship` | package | scene 4 |
| Server check | `i-shield` | shield | scene 6 |
| Validation | `i-validate` | checked square | features |
| Check, refused, arrow | `i-check`, `i-x`, `i-arrow` | | badges and arrows |

"Pediment" itself is always shown by the logo triangle.

## Scenes (each plays once, 2 to 3 s, then rests)

| Scene | The one idea | Elements | Motion |
|---|---|---|---|
| Hero | One plugin, a small theme per client, a site per client | Pediment card with 5 icon rows · 2 theme cards (brush + initial) · 2 client sites | The plugin card pops in, its rows appear, then for each client a line draws, the theme card pops in, and its site appears |
| 1. Defaults and differences | Defaults + differences = the client site | "Defaults" card (grey icons) · "Differences" card (brush + colour dot) · arrow · client site | The differences card rises in, the arrow appears, the grey site takes the client colour |
| 2. Style layers | The top layer wins | 4 bars: Plugin, Client theme, AI changes, Your edits · up arrow · "Wins" | The bars stack up from the bottom; the top bar gets a gradient outline and "Wins" |
| 3. One update | One update reaches every site | Pediment card with the update icon · 3 sites | One pulse runs down every line at once; each site gets a green check |
| 4. Claude Code flow | Five steps, in order | Start, Plan, Build, Launch, Ship | The line fills and each step lights up in turn (vertical on phones) |
| 5. Existing sites | An existing page becomes native blocks | Existing site (grey, square) · arrow · new site · check | The new page's blocks snap in one by one, then a check |
| 6. AI with guardrails | A change that breaks a rule bounces off; a good one lands as a draft | AI agent · Server check (shield) · Draft card | One change flies to the shield, turns red with an x and falls back; a second passes (green ring) into the Draft card, which gets a check |

The phone drawings use the same elements, stacked where needed. The smallest text inside a scene at
375 px is 12.3 px. With reduced motion or without JS, every scene shows its final state.

## Palette and fonts

As in v5. Inter only (Plus Jakarta Sans is no longer needed, because the font sample is gone).
Client colours in the illustrations: teal `#0D9488` (A), orange `#C2410C` (B), blue `#1D4ED8`
(C).

## Mapping to WordPress core blocks

As in v5. The icon set would live in the plugin as an SVG sprite or an icon block (the plugin
already has an `icon` block). The scenes need the same custom `pediment/scene` block.

## Copy: still open from the v5 check

The copy is the checked v5 copy, shortened. These points from the v5 notes still apply:

1. Scene 1 shows the per-slug principle (the theme names only its differences). The scaffolder in
   fact writes the whole 11-colour palette, derived from the accent.
2. "A short questionnaire asks for the brand, the pages, the languages and the accent colour":
   "brand" sums up business, tone and logo.
3. "They work with the site's own blocks, styles and rules" is an inference from get-vocabulary
   and the server checks.
4. "A fix in Pediment reaches every client site": each site applies the update in its own
   wp-admin. Scene 3 shows the sites updating at the same moment, which is illustrative.
5. "A client theme ships as one release upload": FACTS says one zip upload, built by CI from a
   git tag.

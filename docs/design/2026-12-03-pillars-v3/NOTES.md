# Pillars v3: design notes

## Concept

This keeps the chosen Pillars style: a light Stripe-like page, one bold mesh gradient behind the
hero, glassy pillars and soft shadows. The page does not describe a problem. It explains what
Pediment does with five short animated scenes, all built from the same parts: a platform (the
plugin), pillars (the shared parts) and pediments on browser cards (each client's site). There
is no code anywhere. Words and pictures carry the whole explanation.

## Page structure

1. Header: logo, Features, How it works, Docs, GitHub, "Get started".
2. Hero: headline, two plain sentences, two buttons, the pillars animation (no floating cards).
3. How it works: an intro that explains the name, then five explainers. Each has a number, one
   headline, one or two sentences and one scene:
   1. One plugin carries the shared parts.
   2. Every client gets its own look.
   3. One update reaches every site.
   4. Editors keep working in WordPress.
   5. AI that follows your design rules.
4. Features: six short cards, words only.
5. "Built on WordPress. Open source.": plain text (WordPress 6.9+, PHP 8.1+, GPL, GitHub link).
6. Closing call to action, footer.

## Palette

| Token | Hex | Name | Use |
|---|---|---|---|
| `--white` | `#FFFFFF` | White | Page background, cards |
| `--surface` | `#F6F9FC` | Cloud | Features band |
| `--surface-tint` | `#F1F0FF` | Lilac mist | Eyebrow pill, icon tiles, CTA card |
| `--stage` | `#F2F1FF → #F8F2FF → #FFF3EE` | Pastel stage | Background of the five scenes (a soft echo of the gradient) |
| `--line` | `#E3E8EF` | Hairline | Borders |
| `--ink` | `#0A2540` | Deep navy | Headlines (15.9:1 on white) |
| `--body` | `#425466` | Slate | Body text (7.6:1) |
| `--muted` | `#5B6B7F` | Steel | Captions (5.4:1) |
| `--indigo` | `#4F46E5` | Indigo | Buttons, links (6.3:1 with white) |
| `--indigo-deep` | `#3730A3` | Deep indigo | Hover, labels in scenes |
| Gradient | `#4F46E5 → #7C3AED → #C056E0 → #FF7A59 → #FFB547` | Indigo → violet → orchid → coral → amber | Used boldly once: the hero band. Small echoes: headline words, logo, number rings, AI cursor |
| `--ok` | `#047857` | Green | "Updated", "Kept", "Up to date" |

Client colours (illustration only): Bakery `#C2410C`, Law firm `#1D4ED8`, Dental clinic `#0D9488`.

## Fonts

**Inter** (400–800) only. Hero headline 800, up to 74 px, −0.045em. Section and explainer
headlines 700, −0.035 to −0.04em. There is no monospace font, because there is no code.

## Logo mark

An abstract pediment: a round-cornered triangle in the indigo → orchid → coral gradient over one
thin navy bar (the entablature). No columns. Its viewBox is 32 × 32: the triangle spans 2.5–29.5
wide and 5.5–17.5 high, the bar is 28 × 4.5 at y 22. At 16 px the triangle is 13 px wide and the
bar 2 px high, so both stay crisp. In one colour, fill both shapes with navy (or white on dark).
It is used in the header, the CTA and the footer, and as the SVG favicon. Wordmark: "pediment",
Inter 700, lowercase, −0.03em.

## Animations

All scenes reserve their space with `aspect-ratio` (hero 560:500, explainers 560:400), so nothing
shifts. The CSS default of every animated element is its final state. A small script in the head
adds `js-anim` only when motion is allowed and IntersectionObserver exists. Then the scene
animations wait (paused) until the scene is half in view, play once, and rest. With
`prefers-reduced-motion: reduce`, or without JS, every scene shows its final state at once.

**Hero (on load, about 3.1 s).** 0–0.8 s: the platform rises and its shadow fades in. 0.45–1.7 s:
four glass pillars grow, one after another, and their labels appear (Design system, Templates,
Forms, Updates). 1.55–2.1 s: a browser bar drops onto the capitals. 1.95–2.75 s: the white
pediment with the teal cornice settles with a small overshoot. 2.6–3.1 s: the client's logo tile
and "Dental clinic" pop in. Then it rests. No colour cycle.

**1. One plugin carries the shared parts (about 2.8 s).** A browser page sits on four pillars;
its parts are dashed outlines. In turn, each pillar glows, a light beam rises from it, its label
turns solid indigo, and its part of the page fills in: Design system → hero and cards,
Templates → header and footer, Forms → the form, Updates → an "Up to date" badge.

**2. Every client gets its own look (about 2.2 s).** One long platform labelled "Pediment
plugin" with nine identical pillars. Three client sites drop on, 0.6 s apart: Bakery (orange),
Law firm (blue), Dental clinic (teal), each with its own colour and initial.

**3. One update reaches every site (about 2.5 s).** The same row at rest. 0.2 s: a "Plugin
update" pill pops up under the platform. 0.45 s: the platform glows. 0.6–1.6 s: a band of light
rises through all nine pillars at once. 1.45 s: a progress line fills under each site.
1.9–2.4 s: an "Updated" badge pops over each site.

**4. Editors keep working in WordPress (about 3.2 s).** A browser with a generic block-editor
layout (dark corner tile, blue add button, Update button, Pages sidebar). A pointer clicks the
heading, it is selected, and "Fresh bread daily" becomes "Fresh bread, every morning". The Home
page gets a green "Kept" badge. A missing "Contact" page slides into its reserved slot with
"+ Added".

**5. AI that follows your design rules (about 3.4 s).** Left: a "Design system" panel (Hero,
Cards, Stats, FAQ, Form). Right: a page. A gradient "AI agent" cursor carries the Hero block from
the panel and it snaps into place. Then it brings an off-system block (wrong colours, square
corners); the block shakes, a red "Breaks a design rule" pill shows, and it falls away. The
cursor then brings the FAQ block, it snaps in, and a toast says "Follows your design rules".

## Mapping to WordPress core blocks

| Section | Blocks | Custom? |
|---|---|---|
| Header, footer | `core/template-part` with `core/site-logo`, `core/site-title`, `core/navigation`, `core/buttons` | No |
| Hero copy | `core/columns`, `core/paragraph` (pill style), `core/heading` (gradient-text block style), `core/buttons` | Block styles only |
| Hero band and scene | Group with a band block style; the animated temple | **Custom block** `pediment/temple-hero` (labels, client name, colour) |
| Explainer rows | `core/columns` (text + media, alternating), `core/heading`, `core/paragraph` | No |
| Explainer scenes | The five animated SVG scenes with their play-on-view script | **Custom block** `pediment/scene` with a `scene` attribute (carry, brands, update, editor, ai). One block, one shared script |
| Features | Plugin card blocks in a grid group | No |
| Open source strip | `core/columns` with `core/heading` and `core/paragraph` | No |
| CTA | `core/group` (block style), `core/heading`, `core/paragraph`, `core/buttons` | No |

## Open questions

- Scene text (labels, names) scales down with the scene. At 375 px it is about 7–8 px. The
  section copy explains each scene, so the labels are support only. A taller phone version of
  each scene would make them larger, at the cost of five more drawings.
- Scene 4 draws a generic block editor, not the WordPress logo, to avoid copying a trademark.
- The features card "Ready for AI agents" uses the brief's fact (nine tools). The explainer
  text avoids the number.

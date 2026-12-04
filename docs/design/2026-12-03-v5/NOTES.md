# v5: design notes

## Concept

The same light, Stripe-like page as v4: Inter, navy and slate text, one bold mesh gradient behind
the hero, floating UI cards, connection lines and soft shadows. The copy is rewritten from
`docs/design/FACTS.md` only. The page now leads with the real core: the plugin brings the
defaults, and each client theme holds only what makes it different. Seven animated
illustrations (the hero plus six scenes) explain it step by step. There is no code, no file name,
no command, no temple and no problem section.

## Page structure

1. Header: logo, "Pediment" wordmark, Features, How it works, Docs, GitHub, "Get started".
2. Hero: eyebrow "A WordPress framework for agency client sites" (the only use of that line),
   headline, two sentences, two buttons, the docking animation.
3. How it works: the three parts (plugin, client theme, client kit), then six explainers:
   1. Defaults in the plugin, differences in the theme.
   2. Who owns what: the style layers.
   3. One update reaches every site.
   4. From first question to launch, in Claude Code.
   5. Bring existing sites along.
   6. AI with guardrails.
4. Features grid, no animation: forms, 7 extra blocks, SEO and share tags, privacy defaults,
   languages, block validation, core blocks, no lock-in.
5. "Built on WordPress. Open source.": WordPress 6.9+, PHP 8.1+, GPL-2.0-or-later, GitHub link.
6. Closing call to action (install the client kit in Claude Code), footer.

## Palette

| Token | Hex | Name | Use |
|---|---|---|---|
| `--white` | `#FFFFFF` | White | Page, cards |
| `--surface` | `#F6F9FC` | Cloud | Features band |
| `--surface-tint` | `#F1F0FF` | Lilac mist | Eyebrow pill, icon tiles, CTA |
| `--stage` | `#F2F1FF → #F8F2FF → #FFF3EE` | Pastel stage | Scene backgrounds |
| `--line` | `#E3E8EF` | Hairline | Borders |
| `--ink` | `#0A2540` | Deep navy | Headlines (15.9:1) |
| `--body` | `#425466` | Slate | Body text (7.6:1) |
| `--muted` | `#5B6B7F` | Steel | Captions, scene labels (5.4:1) |
| `--indigo` | `#4F46E5` | Indigo | Buttons, links (6.3:1 with white) |
| Gradient | `#4F46E5 → #7C3AED → #C056E0 → #FF7A59 → #FFB547` | Indigo → amber | Bold once: the hero band. Echoes: headline words, logo, timeline fill, match meter, AI cursor |
| `--ok` | `#047857` | Green | "Updated", "Accepted", checks |
| Refused | `#B91C1C` | Red | "Refused" and its reasons |

Illustration clients: Client A teal `#0D9488`, Client B orange `#C2410C`, Client C blue
`#1D4ED8`. They are labelled "Client A/B/C", so no customer is made up. The plugin palette in the
scenes is illustrative; it is not Pediment's real default palette.

## Fonts

**Inter** (400–800) for the whole page. **Plus Jakarta Sans** (600, 700) appears only inside the
illustrations, because it is the plugin's default font (FACTS: "Default font Plus Jakarta Sans,
self-hosted"). The client site cards use it too, to show that the font comes from the plugin.
No serif, no monospace.

## Logo mark

Unchanged from v3/v4: an abstract pediment, a round-cornered gradient triangle (indigo → orchid →
coral) over one thin navy bar, 32 × 32. It works at 16 px (the favicon) and in one colour. The
wordmark is now "Pediment", with a capital P, Inter 700.

## Animations

The rules are the same as in v4. The CSS default of every animated element is its final state. A head script
adds `js-anim` only when motion is allowed. Each scene waits until it is half in view, plays once
and rests. Motion along lines uses SVG `animateMotion`, started by the same script. With reduced
motion or without JS, every scene shows its final state. Every illustration has a wide and a phone
drawing. At 375 px the smallest scene text is 11.1 px (a logo initial); labels are 12–13 px.

**Hero (on load, about 3.3 s, then rests).** 0.1 s: the Pediment card pops in. 0.4–1.0 s: its
contents appear: the 11-colour strip, "Aa Plus Jakarta Sans", 19 named styles, 7 templates and 7
blocks. 1.0 s: Client A's theme card (accent, logo, pages) docks onto the plugin, and a teal
connector shows. 1.6 s: a line draws out, and 1.8 s: Client A's site appears, built from both.
2.1–2.9 s: the same happens again for Client B, with an orange accent.

**1. Defaults and differences (about 2.7 s).** A "Client theme: sets only the accent" card pops
in. A line draws from it to the plugin's 11-colour palette. The three accent slots flip to the
theme's teal one after another and get a teal ring. The other eight stay. A site preview
re-tints from indigo to teal. A legend appears: "Set by the theme" / "Kept from the plugin".

**2. Style layers (about 3 s).** Four layer cards drop in from the bottom up: Pediment plugin
(19 named styles), Client theme (its own panel style), Site layer (changes AI made on the live
site), Site Editor (a person's own edits). As each lands, the example panel takes its look:
dark → light → tinted with an accent edge → warm. The label under it says where the look
comes from. A green "Wins" badge marks the top layer.

**3. One update (about 2.4 s).** The Pediment card ("Updates from wp-admin") sits above three
client sites (two on phones). An "Update" badge travels down each line in turn. Each site
flashes green and gets an "Updated" badge.

**4. From first question to launch (about 3.5 s).** A gradient line fills from Start to Ship
(vertical on phones). At each stop a card rises: Questions (brand, pages, languages, accent),
Plan (6 pages to create: Home, About, Services, Contact, Impressum, Privacy), Editor, Checklist
(40 items; Legal pages, Consent, Forms, SEO, Operations and Handover tick green), Release (a
package that gets "Uploaded").

**5. Bring existing sites along (about 3 s).** An original page (dated grey look) on the left.
On the right the same page is rebuilt block by block: header, hero, cards, footer snap into
their dashed block outlines. A "Compared" meter fills in steps, then "They match".

**6. AI with guardrails (about 3.8 s).** The AI cursor writes a section with literal colours.
The "Server check" card shows "Refused" with two reasons and "Nothing was written". The bad
section falls away. The corrected section snaps in with a "Draft" badge, the check card
turns to "Accepted", and a new row "AI change, just now" appears in "Revisions" above
"Earlier version / Roll back".

## Mapping to WordPress core blocks

| Section | Blocks | Custom? |
|---|---|---|
| Header, footer | `core/template-part`, `core/site-logo`, `core/site-title`, `core/navigation`, `core/buttons` | No |
| Hero copy | `core/columns`, `core/paragraph` (pill style), `core/heading` (gradient-text style), `core/buttons` | Block styles only |
| Hero band and illustration | Group with a band style; the docking animation | **Custom block** `pediment/hero-diagram` |
| Explainers | `core/columns` (alternating text and media), `core/heading`, `core/paragraph` | No |
| Explainer illustrations | Six animated SVG scenes, wide and phone drawings, play-on-view script | **Custom block** `pediment/scene` with a `scene` attribute (tokens, layers, update, flow, port, ai) |
| Features | Plugin `card` style on groups in a grid | No |
| Open source strip, CTA | `core/columns`, `core/group`, `core/heading`, `core/paragraph`, `core/buttons` | No |

## Copy check against FACTS.md

I checked every sentence on the page against FACTS.md. These are the ones I was unsure about:

1. **Scene 1, "Sets only the accent", and the eight slots that "stay".** FACTS: the theme wins
   per preset slug, and slugs it does not name keep the plugin value. But FACTS also says the
   scaffolder writes the full 11-colour palette, derived from the accent. So a scaffolded theme
   names all 11 colours. The scene shows the per-slug principle as the brief asked. Which three
   slots change (accent, accent-hover, accent-tint) is my choice; FACTS does not say. The body
   copy says "overrides single settings, such as its colours" to stay accurate.
2. **"A short questionnaire asks for the brand, the pages, the languages and the accent colour."**
   FACTS lists: business, what it does and its tone, languages, sitemap, accent colour, logo.
   "Brand" sums up business, tone and logo.
3. **"Pediment is a WordPress plugin that brings the defaults for every client site."** This is
   FACTS' "the plugin brings defaults for everything", narrowed to client sites.
4. **"They work with the site's own blocks, styles and rules."** FACTS says the agents read the
   vocabulary (get-vocabulary) and that every write is checked against the rules. "Own blocks and
   styles" is an inference from that.
5. **Refusal reasons in scene 6 ("Literal colour value", "Not a named style").** These are
   illustrative. They rest on FACTS: "page content never carries literal design values". They
   are not quoted from the plugin's real error messages.
6. **"A fix in Pediment reaches every client site."** This follows from "updates itself from
   wp-admin" and "installed on every client site". In practice the update still has to be
   applied in each wp-admin.
7. **"CI builds each client theme release. You upload it once."** FACTS: "A release is one zip
   upload, built by CI from a git tag." "Once" means once per release.
8. **Scene 4, "6 pages to create".** These are the four default sitemap pages plus Impressum and
   privacy, with the optional blog left out. The label "Privacy" stands for the privacy page.
9. **Scene 3 and the hero show the sites changing at the same moment.** This is illustrative;
   each site updates when its wp-admin applies the update.
10. **"Read the docs"** links to the GitHub README, since FACTS names no separate docs site.

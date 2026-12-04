# v4: design notes

## Concept

The same light, Stripe-like page as v3: Inter, navy and slate text, one bold mesh gradient behind
the hero, soft shadows, no code and no problem section. All temple visuals are gone. The page now
explains Pediment with Stripe-style product illustrations: a white "Pediment" plugin card, thin
connection lines with moving dots, and floating browser cards of client sites. Each client has its
own colour, logo initial, name and font (Bakery, Law firm, Dental clinic).

## Page structure

1. Header: logo, Features, How it works, Docs, GitHub, "Get started".
2. Hero: headline, two sentences, two buttons, the plugin-to-sites illustration.
3. How it works: "Build the shared parts once. Use them on every site." Then five explainers:
   1. One plugin carries the shared parts.
   2. Every client gets its own look.
   3. One update reaches every site.
   4. Editors keep working in WordPress.
   5. AI that follows your design rules.
4. Features: six cards, words only.
5. "Built on WordPress. Open source.": plain text (WordPress 6.9+, PHP 8.1+, GPL, GitHub link).
6. Closing call to action, footer.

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
| `--muted` | `#5B6B7F` | Steel | Captions (5.4:1) |
| `--indigo` | `#4F46E5` | Indigo | Buttons, links, "Update" badge (6.3:1 with white) |
| Gradient | `#4F46E5 → #7C3AED → #C056E0 → #FF7A59 → #FFB547` | Indigo → amber | Bold once: the hero band. Echoes: headline words, logo, chip icons, AI cursor |
| `--ok` | `#047857` | Green | "Updated", "Kept", success toast |
| Connection lines | `#FFFFFF` on the band, `#8B7CF6` / `#C9C3F5` on stages | | |

Client brands (illustration only): Bakery `#C2410C` + Fredoka, Law firm `#1D4ED8` + Inter 800
caps, Dental clinic `#0D9488` + Nunito.

## Fonts

**Inter** (400–800) for the whole page. **Fredoka 600** and **Nunito 800** appear only inside the
illustrations, as two clients' brand fonts. Both are sans, so there is no serif anywhere. No
monospace font.

## Logo mark

The same as v3: an abstract pediment. It is a round-cornered gradient triangle (indigo → orchid
→ coral) over one thin navy bar, in a 32 × 32 box. At 16 px the triangle is 13 px wide and the
bar is 2 px high. In one colour, both shapes are navy (or white on dark). It appears in the
header, the CTA and the footer, and as the SVG favicon.

## Two drawings per illustration

Every illustration has a wide drawing (viewBox 560 wide) and a phone drawing (340 wide). CSS
shows one of them at 600 px (`.v-d` / `.v-m`). The phone drawings are simpler, with 2 client
sites instead of 3 and stacked layouts, so text keeps its size. Measured at 375 px, the smallest
text inside any illustration is 11.1 px (a logo initial); labels are 12–13 px. Each container
reserves its space with `aspect-ratio` per breakpoint, so nothing shifts.

## Animations

The CSS default of every animated element is its final state. A head script adds `js-anim` only
when motion is allowed and IntersectionObserver exists. Scene animations then wait until the
scene is half in view, play once, and rest. Motion along the lines uses SVG `animateMotion`,
started by the same script. With reduced motion, or without JS, each scene shows its final state,
and the hero's dot flow is hidden.

**Hero (on load, about 3 s).** 0.1–0.7 s: the Pediment card pops in. 0.45–1.2 s: its four
parts (Design system, Templates, Forms, Updates) slide in. 1.05–2.25 s: three white lines draw
out to the right, 0.3 s apart (on phones: two lines down). 1.55–2.7 s: the Bakery, Law firm and
Dental clinic browser cards pop in at the line ends. From 3.3 s: a slow white dot flows along
each line, every 2.6 s. This is the only idle motion.

**1. One plugin carries the shared parts (about 2.8 s).** The plugin card shows four dashed
slots. The four parts fly in from the right (on phones: from below), slightly rotated, and snap
into their slots, 0.25 s apart. The card's gradient outline glows. A line draws out, a dot runs
along it, and the Dental clinic site pops in.

**2. Every client gets its own look (about 2 s).** Three grey wireframes of the same page. The
brand skins fade in one after another: logo, name in the brand font, hero tint, button, card
icons and footer in the brand colour. Under each page a small pill pops in with its colour, an
"Aa" in its font, and its logo initial. The layout lines never move.

**3. One update reaches every site (about 2.4 s).** The Pediment card ("New version") sits
above three sites. An indigo "Update" badge leaves the card and travels down each line in turn.
As it arrives, the site gets a green outline flash and a white "Updated" badge with a green
check.

**4. Editors keep working in WordPress (about 3.2 s).** As in v3: a generic block editor. A
pointer clicks the heading, "Fresh bread daily" becomes "Fresh bread, every morning", the Home
page gets "Kept", and a missing Contact page slides in with "+ Added". On phones the page list
sits under the content.

**5. AI that follows your design rules (about 3.4 s).** As in v3: the AI cursor places the
Hero block, an off-system block is turned away ("Breaks a design rule"), the FAQ block snaps
in, and a toast says "Follows your design rules". On phones the design-system panel is a chip
row above the page.

## Mapping to WordPress core blocks

| Section | Blocks | Custom? |
|---|---|---|
| Header, footer | `core/template-part` with `core/site-logo`, `core/site-title`, `core/navigation`, `core/buttons` | No |
| Hero copy | `core/columns`, `core/paragraph` (pill style), `core/heading` (gradient-text style), `core/buttons` | Block styles only |
| Hero band and illustration | Group with a band block style; the animated plugin-to-sites diagram | **Custom block** `pediment/hero-diagram` (parts list, clients with name, colour, font) |
| Explainers | `core/columns` (alternating text and media), `core/heading`, `core/paragraph` | No |
| Explainer illustrations | Five animated SVG scenes, wide and phone drawings, play-on-view script | **Custom block** `pediment/scene` with a `scene` attribute (parts, brands, update, editor, ai) |
| Features | Plugin card blocks in a grid group | No |
| Open source strip | `core/columns`, `core/heading`, `core/paragraph` | No |
| CTA | `core/group` (block style), `core/heading`, `core/paragraph`, `core/buttons` | No |

## Open questions

- The illustrations load two extra Google Fonts (Fredoka, Nunito) only to show "own font". Drop
  them if page weight matters more. The skins then differ by colour and logo only.
- The phone drawings double the illustration markup. A real block would draw both from one
  data set.

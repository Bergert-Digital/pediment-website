# Pillars: design notes

## Concept

A light, Stripe-style page with one bold move: a diagonal mesh-gradient band (indigo → violet →
coral → amber) behind the hero, with a softly 3D temple front standing on it. Four glass pillars
labelled with what the plugin carries (Design system, Forms, Seeding, Updates) rise from a
platform, a browser bar settles on them, and a white pediment with a client's logo and colour
drops on top: the plugin carries, the client's site sits on top. Everything below the hero is
clean white and cloud-grey, with navy Inter headlines, product UI cards with soft shadows and
light code panels.

## Palette

| Token | Hex | Name | Use |
|---|---|---|---|
| `--white` | `#FFFFFF` | White | Page background, cards |
| `--surface` | `#F6F9FC` | Cloud | Tinted sections, code chips |
| `--surface-tint` | `#F1F0FF` | Lilac mist | Eyebrow pill, icon tiles, CTA card |
| `--line` | `#E3E8EF` | Hairline | Card borders, dividers |
| `--line-strong` | `#CBD5E1` | Rule | Secondary button border |
| `--ink` | `#0A2540` | Deep navy | Headlines, UI text (15.9:1 on white) |
| `--body` | `#425466` | Slate | Body text (7.6:1 on white) |
| `--muted` | `#5B6B7F` | Steel | Captions, labels (5.4:1 on white) |
| `--indigo` | `#4F46E5` | Indigo | Buttons, links, eyebrows (6.3:1 with white) |
| `--indigo-deep` | `#3730A3` | Deep indigo | Hover, chip text |
| `--violet` | `#7C3AED` | Violet | Gradient stop, code keywords |
| `--orchid` | `#C056E0` | Orchid | Gradient stop |
| `--coral` | `#FF7A59` | Coral | Gradient stop |
| `--amber` | `#FFB547` | Amber | Gradient end |
| `--ok` / `--warn` / `--bad` | `#047857` / `#B45309` / `#B91C1C` | Status | Status pills, terminal ticks |
| Code | `#4338CA` key, `#0F766E` string, `#C2410C` number, `#7C3AED` keyword, `#64748B` comment | | On `#FBFCFE` panel, all ≥ 4.5:1 |

The gradient is used boldly in one place only: the hero band (and its mobile version behind the
scene). Small echoes: the headline's last words, the logo's pediment, tab underlines, step rings
and the three stat numbers.

Illustration-only client colours: teal `#0D9488` (Acme Clinic), burnt orange `#C2410C`
(Acme Bakery), blue `#1D4ED8` (Acme Legal). The "Acme … / *.example" names are clear
placeholders, not customers.

## Fonts (Google Fonts)

- **Inter** 400–800 for everything. Hero headline 800 at up to 74 px with −0.045em tracking;
  section headlines 700 with −0.04em.
- **JetBrains Mono** 400/500 for code, terminal cards, file tabs and requirement badges.
  Ligatures are off, so `=>` reads as typed.

## The hero animation, second by second

Total about 3.3 s, then it rests. Space is reserved with `aspect-ratio: 560/500`, so nothing shifts.

| Time | What happens |
|---|---|
| 0.0–0.8 s | Ground shadow fades in; the white platform rises 18 px into place. |
| 0.45–1.7 s | The four glass pillars grow up from their bases, one after another (0.16 s apart, 0.75 s each). Each label chip on the platform fades up with its pillar. |
| 1.55–2.1 s | The browser bar (the entablature, with traffic lights and `clinic.example`) drops onto the capitals. |
| 1.95–2.75 s | The white pediment, with the client's colour strip, drops from above and settles with a small overshoot. |
| 2.6–3.1 s | The client logo (initial tile + "Acme Clinic") pops in inside the pediment. |
| 2.75–3.55 s | Two product cards float in: `theme.json` (accent colour) top left, a terminal with `npm run seed` top right. |
| Idle, from 6 s | Every 4 s the same pillars carry the next client: the logo, name, URL, cornice colour and the `theme.json` hex cross-fade (Clinic → Bakery → Legal). A soft light glint crosses the glass pillars every 6 s. |
| Reduced motion | The final state is shown at once. No cycle, no glint. |

On phones (< 600 px) the two floating cards are hidden, and the band sits behind the scene with
a diagonal top edge.

## Logo mark

A 32 × 32 mark: a flat, round-cornered pediment triangle in the indigo → orchid → coral
gradient, over three navy pill-shaped columns on a navy base line. The gradient part is "the
client's brand on top"; the navy part is the plugin that carries it. Wordmark: "pediment" in
Inter 700, lowercase, −0.03em. Used in the header, the "With Pediment" row, the CTA and the
footer. It works one-colour (all navy) at favicon size.

## Mapping to WordPress core blocks

| Section | Blocks | Custom? |
|---|---|---|
| Header | `core/template-part` with `core/site-logo`, `core/site-title`, `core/navigation`, `core/buttons` | No (mobile menu = navigation overlay) |
| Hero copy | `core/group` + `core/columns`, `core/paragraph` (pill), `core/heading` (gradient span via a `highlight`-style format or block style), `core/buttons`, `core/code` inline | Gradient text: a block style on heading |
| Hero band | `core/cover` or group with a `pediment/band` block style (clip-path + mesh gradient in the plugin CSS) | Block style only |
| Hero scene | Animated temple, floating cards, brand cycle | **Custom block** `pediment/temple-hero` (attributes: pillar labels, client list with name/url/colour) |
| Problem | `core/columns` of plugin "panel" blocks; site rows as a list pattern | Plugin's panel/card blocks; status pill could be a small custom block or a block style on `core/paragraph` |
| How it works | Layers = plugin card blocks stacked in `core/group`; chips = `core/paragraph` styles | Code panel with file tabs: **custom block** `pediment/code-tabs` (core/code has no tabs or syntax colours) |
| Features | `core/columns` / grid `core/group` of plugin card blocks with icon, `core/heading`, `core/paragraph`, inline `core/code` | No |
| Workflow | Plugin "steps" block; snippet = `core/code` with a block style (title bar) | No, if steps accepts inner blocks |
| Open source strip | Plugin "stats" block + `core/paragraph` badges | No |
| CTA | `core/group` with block style + `core/heading`, `core/paragraph`, `core/buttons` | No |
| Footer | `core/template-part` with `core/navigation` (two menus), `core/site-logo` | No |

## Open questions

- The scene uses fictional "Acme" client names on `.example` domains. If even that reads like a
  customer list, swap to "Client A/B/C".
- The step-2 and features snippets show `theme.json` keys in a shortened form; check they match
  the real client-kit template before shipping.

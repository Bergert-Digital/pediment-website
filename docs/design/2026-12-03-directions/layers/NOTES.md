# Direction: Layers

## Concept

A pediment is built from three horizontal layers: a wide, heavy base (the Pediment plugin),
a thin band of what is unique (the client theme), and the apex that people see (the client's
site). The hero shows the triangle assemble itself from these layers. Then the apex changes
colour twice while the base stays the same: one shared base, many different sites. The rest of
the page uses the same layered triangle as a quiet graphic system: figure panels, step icons,
the logo and the closing art.

## Palette

All colours are CSS custom properties on `:root`.

| Token | Hex | Use |
|---|---|---|
| Paper | `#FFFFFF` | Page background |
| Mist | `#F4F5F7` | Figure panels, "For developers" band |
| Rule | `#E3E5EA` | Hairlines between sections |
| Rule strong | `#C9CDD4` | Card borders, dividers in panels |
| Ink | `#0F1217` | Headlines, body text, the plugin layer |
| Graphite | `#3C434E` | Lead and body copy |
| Slate | `#5A6270` | Captions, labels (5.6:1 on Mist) |
| Pediment Blue | `#1D3FD8` | The one accent: buttons, links, apex (7.6:1 on white) |
| Blue deep | `#1532B0` | Button hover |
| Blue mid | `#7F93EC` | The client-theme layer (decorative only) |
| Blue soft | `#E9EDFC` | Reserved tint |
| Client green / mid | `#0E7A4F` / `#5FB08C` | Illustration only: a second client |
| Client clay / mid | `#C2410C` / `#E58A5C` | Illustration only: a third client |

The client colours never carry text. They only show that the apex differs per client.

## Fonts

Inter Tight (Google Fonts), weights 400, 500 and 600, for everything. Headlines 600 with tight
tracking (-0.03 to -0.042 em). Labels are 13 px uppercase with 0.08 em tracking. Numbers use
tabular figures.

## The animation, second by second

The figure has a fixed size from the SVG `viewBox` (460 × 236), so nothing moves around it.
All motion is CSS. Easing is `cubic-bezier(.16, 1, .3, 1)`.

| Time | What happens |
|---|---|
| 0.1 – 0.8 s | The base rule draws out from the centre. End ticks follow at 0.35 s. |
| 0.4 – 1.3 s | The plugin layer (ink) rises 22 px into place and fades in. |
| 0.95 – 1.85 s | Three fine hairlines draw across the plugin layer (the shared machinery). |
| 1.0 – 1.75 s | A dot appears on the plugin edge, the leader line draws, the label "Pediment plugin, shared by every site" slides in. |
| 1.2 – 2.0 s | The client-theme layer (blue mid) drops 20 px into place. Its dot, leader and label follow at 1.65 – 2.5 s. |
| 1.8 – 2.7 s | The apex (Pediment Blue) drops into place. Its dot, leader and label follow at 2.3 – 3.15 s. |
| 2.7 – 4.3 s | The apex and theme layer change to the green client, then the clay client, then back to blue. A small swatch row next to "The client's site" marks the active client. |
| after 4.3 s | Rest. No idle motion. |

With `prefers-reduced-motion: reduce` all animation is off and the final state shows
(blue apex, first swatch marked). Below 720 px the labels move into a legend under the
triangle and the leader lines are hidden.

## Logo mark

The layered triangle in miniature (32 × 24 grid): a wide ink trapezoid at the base, a thin
blue-mid band above it, and a Pediment Blue apex, with 1.5-unit gaps between the layers.
It sits left of the wordmark "Pediment" in Inter Tight 600. A one-colour version (all ink, or
all white on ink) keeps the gaps, so it still reads as three layers at 16 px. The geometry is
in the header `<svg>` of `index.html`.

## Mapping to WordPress core blocks

| Section | Blocks |
|---|---|
| Header | Template part: `core/site-logo` (the mark as SVG) + `core/site-title`, `core/navigation` (it gives the mobile menu), `core/buttons`. |
| Hero copy | `core/group` with `core/columns`; `core/paragraph` (eyebrow), `core/heading` h1, `core/paragraph`, `core/buttons`, a small `core/paragraph` list for the meta line. |
| Hero animation | **Custom block** (for example `pediment/layer-stack`): server-rendered inline SVG plus CSS, with the three labels as attributes. Needs a fixed aspect ratio and the reduced-motion rule. |
| Section kickers ("01 The problem") | `core/paragraph` with a block style. |
| Problem cards | `core/columns` of `core/group` cards; the bars and "Fixed / Not yet" tags are small `core/html` or a block style on `core/list`. A static SVG (`core/image`) is the simple option. |
| How it works figure | Static inline SVG: `core/image` with an SVG file, or the same custom block with a "many sites" variant. Legend and the three "parts" are `core/group` + `core/heading` + `core/paragraph`. |
| Benefits | `core/columns` (4) or `core/group` grid; icons as `core/image` SVG files. Fits the plugin's existing card/panel styles. |
| Workflow | The plugin's steps pattern (`is-style-steps` grid) with `core/heading` + `core/paragraph`; icons as `core/image` SVG. |
| For developers | `core/group` (Mist background), `core/heading`, a facts row (the plugin's stats style), `core/list` with a block style, `core/paragraph` link. |
| Closing CTA | `core/columns`: `core/heading`, `core/paragraph`, `core/buttons`; the outline triangle as `core/image` SVG. |
| Footer | Template part: `core/site-logo`, `core/paragraph`, three `core/navigation` (or `core/list`) columns, `core/separator`. |

Only the hero animation needs a custom block. Everything else is core blocks with theme.json
presets and block styles.

## Open questions

- `hello@pediment.dev` is a placeholder contact address.
- The "Fixed / Not yet" cards in the problem section are an illustration, not data.

# Portico: design notes

## Concept

The page is a calm, architectural portrait of the product: a stone-coloured page, ink lines, and
one terracotta accent that always means "the client's brand". The hero builds a temple front:
the base and four columns are the plugin (design system, forms, updates, structure), and the
terracotta pediment that settles on top is the client's brand. The same geometry comes back
through the page: drifting temples for the problem, three different-coloured pediments on one
shared base for "how it works", and the four workflow steps standing as four columns under one
roof.

## Palette

| Token | Hex | Name | Use |
|---|---|---|---|
| `--stone` | `#F5F1EA` | Stone | Page background |
| `--stone-deep` | `#ECE6DB` | Deep stone | Workflow band, stylobate fill |
| `--marble` | `#FBF9F5` | Marble | Column fill, cards, "How it works" band, text on terracotta |
| `--ink` | `#1C2227` | Ink | Headlines, body, line drawings |
| `--ink-soft` | `#4F565C` | Slate | Secondary text (6.7:1 on Stone) |
| `--ink-mute` | `#66696B` | Pewter | Captions, eyebrows (4.8:1 on Stone) |
| `--rule` | `#D3CABB` | Travertine | Thin rules, fluting |
| `--terracotta` | `#9C4A2C` | Terracotta | The one accent: buttons, links, pediments (5.4:1 on Stone) |
| `--terracotta-deep` | `#7F3B22` | Fired clay | Hover |
| `--client-teal` | `#2F5F5C` | Verdigris | Illustration only: "another client's brand" |
| `--client-ochre` | `#B08433` | Ochre | Illustration only: "a third client's brand" |

## Fonts (Google Fonts)

- Headlines: **Instrument Serif** (regular and italic). Italic terracotta words carry the
  emphasis in headlines.
- Text and UI: **Instrument Sans** (400, 500, 600). Eyebrows are 13 px uppercase with 0.14em
  tracking.

## The hero animation, second by second

Total about 3.8 s, then it rests with no idle motion.

| Time | What happens |
|---|---|
| 0.0 to 1.0 s | The three steps of the stylobate draw their outlines, bottom step first (0.12 s apart), then their stone fill fades in. |
| 0.7 to 2.2 s | The four columns rise out of the base one by one, 0.25 s apart, each revealed from the bottom up over 0.75 s with a soft ease-out. |
| 1.25 to 2.5 s | Each column's label (DESIGN SYSTEM, FORMS, UPDATES, STRUCTURE, set vertically) fades in just after its column is complete. |
| 2.2 to 3.25 s | The entablature and the terracotta pediment come down as one piece: they fall 56 px with an ease-in (weight), overshoot by 2 px, and settle. |
| 3.0 s | A faint contact shadow appears where the beam meets the capitals. |
| 3.15 to 3.75 s | "Your client's brand" fades in on the pediment, in italic serif. |

- The final state is the element's default style; the keyframes only describe the way in. With
  `prefers-reduced-motion: reduce`, all animation is removed and the finished temple shows.
- The figure has a fixed `aspect-ratio`, so nothing moves around it.
- On phones the temple sits below the headline. A small IntersectionObserver starts the
  animation when 10% of the figure is on screen; without JavaScript it plays on load.
- Possible extension (not built): after a long rest, cross-fade the pediment to Verdigris and
  then Ochre to say "same columns, any client". Left out because it risks feeling busy.

## Logo mark

A solid terracotta pediment (a low triangle) above an ink beam, four ink columns, and an ink base,
drawn on a 32 × 32 grid. It reads as a temple front at 16 px and keeps the brand rule of the
page: terracotta is the part on top. Wordmark: "Pediment" in Instrument Serif, 27 px in the
header. One-colour version: all ink, with the triangle as an outline.

## Mapping to WordPress core blocks

| Section | Blocks |
|---|---|
| Header | Template part `header`: Group (flex) with Site Logo (the SVG mark) + Site Title, Navigation (core overlay menu on phones), Buttons. |
| Hero | Columns (2): Paragraph (eyebrow style), Heading h1 (italic span via a rich-text format), Paragraph, Buttons, Paragraph or List (facts with diamond bullets as a block style). Right column: **custom block `pediment/portico-hero`** (the SVG animation, with the four column labels and the pediment label as block attributes). Caption: Group with two Paragraphs. |
| Divider | Separator with a "pediment" block style (CSS pseudo-element for the small triangle). |
| Problem | Group > Columns (section head) + Columns (4) of Image (static SVG drawings) + Paragraph; closing Paragraph in a serif "statement" style. |
| How it works | Group (marble background) > section head + Image (static SVG diagram) + Columns (2) of Heading, Paragraph, List with a "ruled" list style. |
| Benefits | Columns (4), each Image (SVG icon) + Heading h3 + Paragraph. Column borders via a block style. |
| Workflow | Group (deep stone) > section head + **custom block `pediment/portico-steps`** (or the plugin's existing steps block with a "portico" style: roof SVG and base drawn by CSS around a Columns/List of 4 cards). |
| For developers | Group > a stats row (plugin's stats block, or Columns with Heading + Paragraph) + Columns (2): Paragraph badge, Heading, Paragraphs with a link. |
| Closing CTA | Group (centred) > Image (SVG) + Heading + Paragraph + Buttons. |
| Footer | Template part `footer`: Columns (3) with Site Logo + Site Title + Paragraph, two Navigation/List blocks; Group row with two Paragraphs. |

Only the hero animation needs a truly custom block. The workflow portico can be a block style on
an existing steps or columns block. All other illustrations are static SVGs placed as images.

## Open points

- `hello@pediment.dev` is a placeholder contact address; it may not exist.
- The "Get started" buttons point to the GitHub repository; a docs or "first site" page may be a
  better target once it exists.

# Direction: Stack

## Concept

A bright, exact developer page in the spirit of tailwindcss.com: white canvas, a fine grid in the
hero, sky-to-indigo accents, tight bold Inter headlines and light code panels with filename tabs.
The hero builds a temple front from its three parts: the Pediment plugin (base and columns), the
client theme (a thin band) and the client's site (the triangle on top). Then the triangle and a
`theme.json` panel change colour together for three example clients, while the base stays the
same: one base, many clients.

## Palette

All values are CSS custom properties on `:root`.

| Token | Hex | Use |
|---|---|---|
| White | `#FFFFFF` | Page background, cards |
| Slate 50 | `#F8FAFC` | Alternate sections, code panel background |
| Slate 100 | `#F1F5F9` | Tab bars, segmented control |
| Slate 200 | `#E2E8F0` | 1px borders |
| Slate 300 | `#CBD5E1` | Dot pattern, hover borders |
| Slate 500 | `#64748B` | Code comments and punctuation (4.6:1 on Slate 50) |
| Slate 600 | `#475569` | Body copy, muted text (7.5:1) |
| Slate 900 | `#0F172A` | Headlines, text, primary button |
| Sky 500 | `#0EA5E9` | Client theme band, icon gradient start |
| Sky 600 | `#0284C7` | Headline gradient start (large text only), focus ring |
| Sky 700 | `#0369A1` | Eyebrows, links, code strings (5.9:1) |
| Cyan 400 | `#22D3EE` | Band gradient end |
| Indigo 500 | `#6366F1` | Plugin slab, logo columns |
| Indigo 600 | `#4F46E5` | Headline gradient end, plugin slab, step numbers |
| Indigo 700 | `#4338CA` | Code keys, logo base |
| Violet 600 | `#7C3AED` | Code keywords |
| Pink 700 | `#BE185D` | Code numbers |
| Rose 600 | `#E11D48` | Example client "Bakery" (illustration only) |
| Emerald 600 | `#059669` | Example client "Dental" (illustration only) |
| Amber 600 | `#D97706` | Example client "Law firm" (illustration only) |

Brand colours are only Slate, Sky/Cyan and Indigo. Rose, Emerald and Amber appear only as client
brands in the illustration and the drift tags.

## Fonts

- **Inter** (400 to 800) for all text. Headlines 800, letter-spacing -0.035em to -0.045em, line
  height about 1.05.
- **JetBrains Mono** (400 to 600) for code, file names and chips. Ligatures are off, so `=>`
  stays `=>`.

## Animation, second by second

The hero card holds a 560 x 380 SVG in a box with a fixed aspect ratio, so nothing shifts.

- **0.0 to 0.15 s:** the card is there with its dot grid. The floor shadow fades in.
- **0.15 to 0.85 s:** the plugin base (two indigo slabs) rises 40 px into place.
- **0.45 to 1.2 s:** the four columns grow up from the base, one after the other (80 ms apart).
- **0.95 to 1.5 s:** the leader line and the label "Pediment plugin" appear.
- **1.15 to 1.75 s:** the sky/cyan band "Client theme" slides in from the left and locks with a
  small overshoot. Its label appears at 1.7 s.
- **1.65 to 2.3 s:** the triangle "Your client's site" drops from above and locks. A thin white
  outline flashes once around the band and the triangle (2.2 to 2.9 s). Its label appears at
  2.25 s.
- **2.8 s:** the triangle turns from rose to emerald. The `theme.json` panel below changes the
  accent value and swatch at the same moment, and the label changes `bakery.example` to
  `dental.example`.
- **Idle:** a slow swap to the next client every 3.2 s. It stops when the pointer or focus enters
  the card, or when a visitor clicks a client tab (Bakery, Dental, Law firm).
- **Reduced motion:** the final state shows at once (rose client), with no auto swap. The tabs
  still work, without transitions.

## Logo mark

A 32 x 32 geometric temple: a triangle with a sky-to-indigo gradient, a thin sky band, three
rounded indigo columns and a dark indigo base. It is the hero illustration in small, so the logo
and the animation tell the same story (plugin below, brand on top). It sits left of the wordmark
"Pediment" in Inter 700, and appears again as the update icon in step 4 and above the closing
call to action.

## Mapping to WordPress core blocks

| Section | Core blocks | Custom block or pattern needed |
|---|---|---|
| Header | Site Logo, Site Title, Navigation, Buttons | None. The mobile menu is the Navigation block's overlay. |
| Hero text | Group, Paragraph (pill), Heading, Paragraph, Buttons, Code | Gradient text through a Heading style variation. |
| Hero animation | none | **Custom block** "Stack illustration": SVG, client tabs and the synced `theme.json` panel. A static SVG in an HTML block works as a fallback. |
| Problem | Columns, Heading, Paragraph, List | Repo cards: a Pediment card/panel pattern with a List; tags as an inline format or a small "badge" block. |
| How it works | Columns, Group (cards), List, Code | **Custom block** for the tabbed code panel (filename tabs, syntax colours). Core Code works without tabs and colours. |
| Features | Grid (Group), Heading, Paragraph, Image (icon) | Pediment card pattern. |
| Workflow | List/Grid, Heading, Paragraph, Code | Pediment "steps" block plus the code panel block. The "After launch" UI snippet is a small pattern. |
| Open source | Group, Heading, List | Pediment "stats" block for 1 / 0 / 9. |
| Closing CTA | Cover or Group, Heading, Paragraph, Buttons | Dot background as a Group style variation. |
| Footer | Columns, Navigation, Paragraph | None. |

## Open questions

- The illustration uses example client domains on the reserved `.example` domain. Real client
  names or logos are not shown, as the brief asks.
- "Docs" links to the GitHub README, because the site has no docs URL yet.

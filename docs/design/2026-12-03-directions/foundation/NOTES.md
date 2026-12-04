# Direction: One foundation, many facades

## Concept

Agencies run many client sites, and Pediment is the one foundation they all stand on. The page
reads like a calm annual report: a warm paper background, a serif headline, thin rules and soft
cards. One picture carries the message: identical columns on a shared base, each crowned by a
pediment in its own client colour, and one light that passes under all of them.

## Palette

| Token            | Hex       | Use                                              |
| ---------------- | --------- | ------------------------------------------------ |
| `--paper`        | `#F6F3EE` | Page background (warm paper)                     |
| `--paper-deep`   | `#EEE9E1` | "For developers" band                            |
| `--surface`      | `#FCFBF8` | Cards, hero stage                                |
| `--line`         | `#E1DAD0` | Thin borders and rules                           |
| `--line-strong`  | `#CFC6B8` | Secondary button border, brackets                |
| `--ink`          | `#1E2830` | Text, base line                                  |
| `--ink-soft`     | `#4B5761` | Secondary text (about 6.6:1 on paper)            |
| `--stone`        | `#66737E` | Columns: the shared structure                    |
| `--stone-light`  | `#E6DFD3` | Steps and foundation slab                        |
| `--accent`       | `#1F5F5B` | Foundation teal: brand, buttons, links (white text about 7:1) |
| `--accent-deep`  | `#174845` | Button hover                                     |
| `--accent-tint`  | `#E3EDEA` | Icon tiles                                       |
| `--lamp`         | `#E8B04B` | The travelling light (decorative only)           |
| `--sage`         | `#A2B69B` | Client facade 1                                  |
| `--sand`         | `#DCC39A` | Client facade 2                                  |
| `--slate-blue`   | `#8DA3BE` | Client facade 3                                  |
| `--clay`         | `#CC9277` | Client facade 4, pull-quote rule                 |

The client colours are only ever fills, never text, so they need no text contrast.

## Fonts

- Headlines: **Newsreader** (Google Fonts), regular 400, italic for one accent word in the hero.
- Text and UI: **Inter** 400 / 500 / 600.

## Hero animation, second by second

The stage has a fixed `aspect-ratio`, so nothing moves around it.

| Time        | What happens                                                                 |
| ----------- | ---------------------------------------------------------------------------- |
| 0.2 – 1.2 s | The long base line draws from left to right. The slab under it fades in.     |
| 0.9 s       | Caption "Pediment, the shared foundation" fades in.                          |
| 0.9 – 2.4 s | Four temple fronts rise 14 px into place, 0.2 s apart. Each pediment settles on top 0.35 s after its columns. Labels (Law firm, Bakery, Clinic, Architects) fade in on screens 900 px and wider. |
| 2.5 – 3.8 s | A soft warm light travels along the base from left to right.                 |
| 2.3 – 4.1 s | As the light passes each front, a warm halo glows behind it and its pediment brightens, then settles. |
| 3.6 – 4.2 s | Caption "One update. Every client site improved." fades in (space reserved). |
| from 8 s    | Idle: a faint copy of the light crosses the base once every 14 s.            |

With `prefers-reduced-motion: reduce`, all animation is off and the final state shows at once.

## Logo mark

A small temple front on a long base: a teal pediment, a slate entablature and three slate
columns, standing on a base bar that is wider than the temple. The wide base is the foundation
that other sites can stand on. It works at 16 px (the base bar and the triangle stay readable)
and in one colour (all ink). Wordmark: "Pediment" in Newsreader 500.

## Mapping to WordPress blocks

| Section            | Core blocks                                                                 | Custom |
| ------------------ | --------------------------------------------------------------------------- | ------ |
| Header             | Site Logo (the SVG), Site Title, Navigation, Buttons in a Group (row)        | —      |
| Hero text          | Columns (7/5), Paragraph (eyebrow style), Heading, Paragraph, Buttons        | —      |
| Hero animation     | —                                                                           | **Yes**: a "facade-street" block (inline SVG + CSS), or a pattern with a Custom HTML block. The caption row is a Group with two Paragraphs. |
| Problem            | Columns, Heading, Quote (pull style), List or Group rows with Heading + Paragraph | —  |
| How it works       | Columns; left an Image (static SVG diagram), right two Groups (card style) with a List as tags | —  |
| Facts row          | Group (grid) of four Groups with Paragraph (large serif number) + Paragraph  | Could use the plugin's stats component |
| Benefits           | Group (grid, 4 columns) of card Groups with icon Image, Heading, Paragraph; Paragraph for "Also included" | — |
| Workflow           | List (ordered) or Group grid; the line and triangle markers are a block style | Block style for the step line |
| For developers     | Group (full width, deep paper) with Columns, Heading, Details or Group pairs | —      |
| Closing CTA        | Group (card) with Heading, Paragraph, Buttons, Image (static street SVG)     | —      |
| Footer             | Site Logo, Site Title, Paragraph, three Navigation blocks, Group row         | —      |

Only the animated hero needs a custom block. Everything else is core blocks with block styles
for "card", "eyebrow" and "step line".

# Direction: Workbench

## Concept

The product is the hero: the page opens on a composed scene of three real tools (the client
theme's `seed/manifest.php` in an editor, the plugin's seed plan, and the finished client site in
a browser), and a large pediment triangle ties them together. The three corners are the three
parts of Pediment: Theme, Plugin and Site, and a line lights up from corner to corner as each
panel slides in. The rest of the page reads like a polished developer product: white and light
grey surfaces, 1px borders, small shadows, a 12-column grid, real code and real commands.

## Palette

All colours are CSS custom properties on `:root`. Teal is Pediment (the plugin, the base). Amber
is the client's brand (the triangle on top): the apex node, the client site in the browser and
the "Ship" step.

| Token | Hex | Use |
|---|---|---|
| `--bg` White | `#FFFFFF` | Page, cards, panels |
| `--bg-soft` Mist | `#F7F8FA` | Problem band, panel headers, fact strip |
| `--bg-sunk` Fog | `#F1F3F6` | Inline code, skeleton blocks, hover |
| `--line` Hairline | `#E4E7EC` | All 1px borders |
| `--line-strong` Rule | `#D0D5DD` | Secondary button border, resting triangle outline |
| `--ink` Ink | `#0B1220` | Headlines, strong text (18.7:1 on white) |
| `--ink-2` Graphite | `#344054` | Body text (10.5:1) |
| `--muted` Slate | `#5D6679` | Leads, captions, labels (5.8:1 on white, 5.4:1 on Mist) |
| `--teal-700` Pediment Teal | `#0F766E` | Primary button, links, eyebrows, strings in code (5.5:1) |
| `--teal-800` Teal deep | `#115E59` | Button hover |
| `--teal-600` Teal | `#0D9488` | Lit base line, nodes, focus ring, tab marker (decorative) |
| `--teal-50` / `--teal-100` | `#F0FDFA` / `#CCFBF1` | Tints and tag borders |
| `--amber-500` Brand Amber | `#F59E0B` | Apex node, client-site button, drift dots (decorative) |
| `--amber-700` Amber deep | `#B45309` | Amber text, keys in code (5.0:1) |
| `--amber-50` / `--amber-100` | `#FFFBEB` / `#FEF3C7` | Tints |
| `--syn-kw` Violet | `#7C3AED` | Code keywords (`return`, `array`, `true`) (5.7:1) |
| `--syn-num` Clay | `#C2410C` | Numbers in code (5.2:1) |
| `--syn-punc` Pewter | `#667085` | Punctuation (5.0:1, 4.8:1 on code background) |

Text on `--teal-700` buttons is white (5.5:1). The client-site button in the browser mock uses
dark text `#3B2304` on amber.

## Fonts

- **Geist** (400, 500, 600, 700) for all text. Headlines are 600 with tight tracking (-0.025em
  to -0.04em).
- **Geist Mono** (400, 500) for code, file names, commands, eyebrows and small labels.
- Both from Google Fonts. No serif anywhere.

## Animation (hero scene, 3.6 s, plays once)

The final state is the default CSS. Every animation is a `backwards`-filled keyframe, so with
`prefers-reduced-motion: reduce` (all animations off) the scene simply shows its final state. The
stage has a fixed aspect ratio, so nothing shifts while it plays.

| Time | What happens |
|---|---|
| 0.0 – 0.7 s | The triangle outline draws in light grey; its soft amber-to-teal fill fades in. |
| 0.3 s | The **Theme** node (bottom left) pops in. |
| 0.35 – 0.9 s | The editor with `seed/manifest.php` slides in from the left; its 12 lines fade in one by one (0.55 – 1.15 s). The caret starts to blink. |
| 1.0 – 1.6 s | The base line lights up in teal, from Theme to Plugin. |
| 1.55 s | The **Plugin** node (bottom right) pops in. |
| 1.6 – 2.15 s | The "Seed plan" panel slides in from the right. Its four rows (`+ page Home`, `+ page Features`, `+ page Contact`, `+ menu Header Navigation`) tick in, then the footer "4 to create · 0 to overwrite" (2.4 s). |
| 2.3 – 2.9 s | Both sides of the triangle light up from the base to the apex (teal to amber gradient). The browser window slides up, showing grey skeleton blocks. |
| 2.85 s | The **Site** node at the apex pops in, in amber. |
| 3.0 – 3.6 s | The skeleton fades out and the client site fades in: amber brand, nav (Features, Contact), hero, three cards. |
| 3.4 s + | Idle: a soft amber ring pulses out of the apex node every 3.2 s. The caret blinks. |

A small "Replay" button replays it. Layouts: a wide stage (1200 × 600 units) when the scene is at
least 1000 px wide, and a compact, taller stage (380 × 680 units, max 480 px wide) below that. All
sizes inside the stage are in `em` from a container-query font size, so the scene scales as one
drawing.

## Logo mark

A 32 px rounded tile with a 1px border. Inside: a teal outline triangle (the pediment) over a
short teal bar (the base, the entablature). Its two base corners are white nodes with teal rings,
and its apex is a solid amber dot. It is the hero triangle in miniature: plugin and theme carry,
the client's brand sits on top. Wordmark: "Pediment" in Geist 600. The mark is an inline SVG
`<symbol id="mark">`, used in the header and the footer.

## Mapping to WordPress blocks

| Section | Core blocks | Custom block needed? |
|---|---|---|
| Header | Template part `header`: `core/site-logo`, `core/site-title`, `core/navigation`, `core/buttons` | No. The mobile menu is the navigation block's overlay. |
| Hero copy | `core/group` (constrained, centred), `core/paragraph` (pill), `core/heading`, `core/paragraph`, `core/buttons`, `core/code` inline | No |
| Hero scene | — | **Yes: `pediment/hero-scene`.** Panels, nodes and the timed SVG are one composed illustration. Its attributes could hold the manifest text and plan rows. Fallback: a static SVG in `core/image` (the final state). |
| Problem | `core/columns` (5 / 7), heading, paragraph; the two comparison cards as `core/group` with `core/paragraph` chips | Better as a static SVG in `core/image`, or a small `pediment/diagram` block; the chips are fiddly as core blocks. |
| How it works | `core/columns` with two cards (plugin `card` style). Plugin list: `core/list` with a custom style. | **Yes: `pediment/code-panel`** for the file-tree + tabbed code box (filename tabs, syntax colours). `core/code` has no tabs or highlighting. |
| Features | `core/group` grid layout (3 columns), 6 × plugin card pattern: icon, `core/heading`, `core/paragraph`, inline `core/code` | No (uses the plugin's card + icon set) |
| Workflow | The plugin's `steps` pattern (`is-style-steps`, grid with 4 children already supported by this theme's CSS) | The small snippets reuse `pediment/code-panel` in a compact variant. The "Plugins" mock in step 4 is a static image or group. |
| Open source strip | `core/group` (2 columns), heading, paragraph, `core/buttons`; facts with the plugin's `stats` pattern | No |
| Closing CTA | `core/group` with background gradient, heading, paragraph, `core/buttons`; the thin pediment line as a decorative `core/image` (SVG) | No |
| Footer | Template part `footer`: `core/site-logo`, `core/paragraph`, `core/navigation` | No |

## Open questions

- The browser mock shows a generic "Client site" with an amber brand. It is not a real client.
- The seed plan panel is styled UI, not the literal CLI output of `wp pediment seed --dry-run`.
  If the real output differs a lot, the panel could quote it directly.
- "Docs" links to the GitHub README until a docs site exists.

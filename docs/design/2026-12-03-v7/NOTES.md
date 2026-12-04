# v7: design notes

v7 is v6 with two changes the owner asked for: a stylized wordmark instead of a separate mark, and
a large pediment triangle behind the hero instead of the diagonal gradient band. Everything else
is unchanged from v6: icon system, simple scenes, copy from FACTS.md, colours and all rules.

## Files

| File | What it shows |
|---|---|
| `index.html` | The full page with the chosen wordmark (Unbounded) and hero B |
| `wordmarks.html` | 5 wordmark candidates: header size, large, 32 px and 16 px favicon, one colour, reversed, on the hero gradient |
| `heroes.html` | The 3 hero variants, stacked, each with a label bar |
| `shot-1440.png`, `shot-375.png` | Full page |
| `heroes-1440.png`, `heroes-375.png` | All three hero variants |
| `wordmarks-1440.png`, `wordmarks-375.png` | The wordmark sheet |

## Wordmark: Unbounded 600

Candidates: Unbounded 600, Space Grotesk 700, Syne 800, Bricolage Grotesque 800, Sora 700. All of
them are modern sans faces. Each has the same small detail: the dot of the "i" is a tiny gradient
pediment triangle (a dotless "ı" plus a CSS `::before` triangle). It reads as a dot at small
sizes and as a gable at large sizes.

**Why Unbounded:** it is wide and squarish, with round terminals. It looks confident and
technical without being cold, and it is the most recognisable of the five at header size. It
also pairs well with Inter, which stays the text face. Its broad letters make the "i"
triangle sit cleanly. Its "P" makes a strong favicon on the gradient tile, and it holds at 16 px.
Runner-up: Space Grotesk, which is calmer and more "tool-like", but less distinctive. Syne is too
wide for the header on phones. Bricolage and Sora are good, but generic next to Inter.

Use on the page: header and footer wordmark (`.brand .wm`, Unbounded 600, −0.02em, 20 px). In the
scenes the plugin is a gradient "P" tile with the word "Pediment" in Unbounded. The triangle-over-bar
and the v6 triangle mark are gone. The favicon is a white "P" on the gradient tile. In
production, export the favicon "P" and the wordmark to outlines; an SVG favicon cannot load a
web font, so the data-URI favicon here uses a drawn "P".

## Hero variants (`heroes.html`)

All three triangles are wide and low gables (width about 3 times the height, slopes about
30–33°), with round corners and no bar under them, so they do not read as play or eject icons.
They are SVGs with a fixed size, centred or anchored, so the angle stays the same at every
screen width; on phones they bleed off both sides.

- **A, text inside the triangle.** A centred hero. A soft pastel triangle (lilac → pink →
  peach, with a faint gradient outline) spans almost the full width. Eyebrow, headline and
  subline sit inside it; the buttons sit on its base. The v6 plugin-to-client visual sits below,
  with lilac lines. Contrast: navy and slate text on pastel, AA. Weakness: the explaining visual
  falls below the fold at 1440 × 900, and on phones the triangle is mostly cropped.
- **B, triangle partly behind the text (chosen).** A left-aligned headline. A large triangle sits
  right of centre, and its left slope runs behind the end of the headline, the subline and the
  buttons. The fill runs from pastel lilac on the left (where it meets the text) to the vivid v6
  gradient on the right, where the v6 visual sits on top. On phones the triangle sits behind the
  visual only, in the vivid gradient.
- **C, outline triangle.** One very large, thin, gradient-outlined triangle with an extremely
  light fill frames the whole hero, plus a second faint inner outline. The text crosses its
  left edge. Contrast is AA everywhere, but on phones the thin line runs through the headline and
  the subline, which looks busy.

**Why B:** it keeps the one bold gradient (now in the shape of a pediment, so the name is in the
picture). It keeps the explaining visual above the fold, next to the headline. The text visibly
overlaps the triangle, as the owner described ("behind the text"). The overlap region is
pastel, so the headline, the subline and the buttons keep AA contrast. A is the most literal
"text in the gable" and a strong runner-up if the owner prefers a centred, poster-like hero.

**Contrast details:**
- B's gradient stays pastel (`#EEEAFF` → `#E4DCFF`) for the left third of the triangle. That is
  where the text overlaps.
- The headline's gradient words now use deeper stops (`#4338CA` → `#7C3AED` → `#C026D3` →
  `#D9480F`). Every part keeps at least 3:1 on white and on the pastel, which AA requires for
  large text. The v6 coral end did not.

## Echo of the triangle

The closing call-to-action card now has a white background, and a very light pastel pediment
triangle sits behind its text, anchored to the bottom edge. The old logo mark above the CTA
headline is gone.

## Unchanged from v6

The icon system, the six scenes and their motion, the copy (FACTS.md only) and its open points,
reduced motion, the scroll-triggered scenes, and at least 11 px scene text on phones (measured:
12.3 px). There is no horizontal scroll at 375, 768 or 1440 px. See `../2026-12-03-v6/NOTES.md`.

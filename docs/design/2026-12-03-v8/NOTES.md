# v8: design notes

v8 is v6 with a new logo: the word "Pediment" in Sora, with a pediment triangle as the background
of the word. The hero is v6's again (the diagonal gradient band, and the plugin card feeding two
client sites). There is no large triangle in the hero. Icon system, scenes and copy (FACTS.md
only) are unchanged from v6.

## Files

| File | What it shows |
|---|---|
| `index.html` | The full page with lockup D in the header, the footer and the closing call to action |
| `logos.html` | 5 lockup variants: header size (36 px tall), large, one colour (dark on light, light on dark), on the hero gradient; plus the app icon at 32 px and 16 px |
| `shot-1440.png`, `shot-375.png` | Full page |
| `logos-1440.png`, `logos-375.png` | The lockup sheet |

## Lockup variants (`logos.html`)

All lockups use Sora 700, −0.02em, and one SVG each (word and triangle in one piece, no mark
beside the word). The triangles are wide, low gables with round corners, with slopes between
20 and 36 degrees, so they do not read as play, eject or warning signs. The v7 triangle "i" dot is
gone.

- **A, filled gable, white word inside.** A vivid gradient triangle, much wider than the word,
  with the word in white near its base. It is strong large, but the word must be small to fit,
  so it is the least legible at header size.
- **B, pale gable, word on its base.** A pastel triangle as wide as the word, with dark letters
  over its base line. It is calm and legible, but the triangle almost disappears at header size.
- **C, outline gable over the word.** A thin gradient outline gable, with the word under its base
  line like the beam under a gable. It is the most "architectural", and makes the lockup tall.
- **D, gable behind part of the word (chosen).** A mid-tone gradient triangle (lilac → pink →
  orange) with its apex over the "di". The word runs past it on both sides.
- **E, knockout gable.** A vivid triangle behind the middle of the word. Letters turn white where
  they cross it and stay navy outside. It is clever large, but busy at header size, where half
  letters change colour.

**Why D:**
- The word stays the hero. The letters are navy and full size, so "Pediment" reads at 34 px.
- The triangle is clearly behind the word and clearly a gable, as the owner described ("IN the
  wordmark there is the triangle as background").
- Its mid-tone gradient keeps navy letters at high contrast: 5.9:1 or more on every stop.
- It works in one colour (a 16–24% tint behind solid letters), on dark, and on the hero gradient.
- It is compact: about 4 times as wide as it is tall.

**App icon / favicon.** A large Sora "P" with the same wide, low gable behind it, like variant D.
A "P" inside a triangle only fits if the triangle is steep, and then it looks like a warning
sign. So the P overlaps the gable instead. It reads at 16 px. The favicon data URI in
`index.html` draws the "P" as a path, because an SVG favicon cannot load a web font. Export the
final lockup and icon to outlines for production.

## Use on the page

- Header and footer: lockup D, 34 px tall, inside the home link (the link carries
  `aria-label="Pediment home"`, so the SVG is `aria-hidden`).
- Closing call to action: lockup D, 72 px tall, above the headline.
- The small "Pediment" symbol in the hero card and the scenes is the same gable, now in the
  lockup's gradient (lilac → pink → orange), so the logo and the illustrations match.

## Sora for headlines: yes

All headlines (h1, h2, h3) and the short labels inside the scenes are now set in Sora 700. Body
text, buttons and the navigation stay in Inter. The lockup and the headlines now read as one
system, and Sora's open, geometric forms suit a developer tool. The hero headline is a little
smaller than in v6 (up to 4.2 rem), because Sora is wider than Inter.

## Unchanged from v6

The hero, the icon system, the six scenes and their motion, the copy and its open points (see
`../2026-12-03-v6/NOTES.md`), reduced motion, and the scroll-triggered scenes. The smallest scene text
on phones is 12.3 px. There is no horizontal scroll at 375, 768 or 1440 px.

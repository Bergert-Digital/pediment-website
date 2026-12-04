# v11: simple logo proposals and a new homepage storyline

A new session took over after v10. The owner was not happy with the state: the logo had become
too fancy, and the homepage did not make clear what Pediment does.

## Review of v5 to v10

- **Logo.** Rounds v7 to v10 all refined one idea: a gradient gable behind or through the word.
  Each round added masks, knockouts and gradients. The word became harder to read, most of all
  at header size, and the favicon needed its own drawing.
- **Storyline.** The v10 page explains the mechanism before the purpose. The headline ("One
  shared engine. A small theme per client.") and the six scenes (style layers, who wins, claim,
  seed) need knowledge that a new visitor does not have. The page never says what Pediment is
  for. Twelve items (six scenes, eight feature tiles) have the same weight.

## Logo (`logos.html`)

Six flat proposals. One colour (indigo `#4F46E5`) plus the navy word in Sora 700. No gradient,
no mask. Each one shows header size, large, on dark, and the favicon at 16, 32 and 56 px.

| | Proposal | Note |
|---|---|---|
| A | Wordmark only | "P" tile as favicon |
| B | Solid gable + word | Recommended. Wide and low, so it reads as a roof |
| C | Outline gable + word | Also reads as a caret |
| D | Gable with a tip + word | Base = shared plugin, tip = client part |
| E | Roof on the P | No separate mark |
| F | Tile + word | Logo, favicon and avatar are one shape |

`index.html` uses B. The marks are plain SVG paths. The word is live text in Sora; convert it to
outlines for the production files.

## Storyline (`index.html`)

Every claim comes from `../FACTS.md`. The goal sentence is new wording, not a quote from
Pediment's `docs/VISION.md`; the owner must confirm it.

1. **What it is.** "One plugin for everything your client sites have in common." One diagram:
   one plugin, three client sites with different brands.
2. **The goal.** "A client site should hold only what makes that client different." Four
   principles: build the shared part once, keep each client site small, stay plain WordPress,
   let AI agents work inside rules.
3. **How it works.** Three steps: start, build, launch.
4. **After launch.** One update reaches every site, client edits are safe, AI changes can be
   undone.
5. **Features.** Eight tiles, one icon each.
6. **Is it for you?** When Pediment fits, and what it is not (the non-goals from VISION.md).
7. **Start.** Guide and GitHub.

Kept from earlier feedback: no code snippets, no temple visuals, no numbers in visuals, one icon
per feature, sans-serif only, no "problem" section (the goal section states the purpose in a
positive way).

Checked at 375, 768 and 1440 px: no horizontal scroll.

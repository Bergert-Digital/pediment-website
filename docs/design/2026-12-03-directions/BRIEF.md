# Redesign brief: pediment.dev home page (2026-12-03)

## Goal

A new home page for https://pediment.dev, designed from scratch. The owner finds the current
site "garbage": it reads like developer documentation. The new site must look **professional
and clean, not nerdy**. Three designers explore three directions in parallel. The owner picks
one (or a mix), and it is then built as a Pediment client theme.

## The product, in plain words

Pediment is a **WordPress framework for agency client sites**.

- Agencies build the same website machinery for every client: the hero, the FAQ, the contact
  form, the deployment. Every copy drifts apart, and every fix must be made once per site.
- Pediment puts that machinery into **one WordPress plugin**, maintained in one place. Fixes
  and improvements reach every client site through normal WordPress updates.
- Each client site keeps a **small theme of its own** that holds only what makes it that
  client: brand colours and fonts, page content, and the list of pages. No build step.
- The page structure lives in git, so a site can be set up, reviewed and released like any
  software project. Setting up a new site takes one command.
- A shared design system (cards, panels, stats, steps, FAQs, forms) keeps every page
  consistent. Editors work in the normal WordPress block editor.
- AI assistants can build and edit pages through the plugin, which checks every change
  against the design rules.
- Multilingual sites are supported. It is open source: https://github.com/Bergert-Digital/Pediment

The name: a **pediment** is the triangular gable on top of a classical temple, carried by
columns. Use this metaphor: the plugin is the foundation and the columns that carry the load;
the client's brand is the pediment on top, the part people see.

## Audience and tone

- Primary reader: the owner or lead of a small-to-mid web agency. Secondary: their developers.
- Tone: calm, confident, precise. Short sentences. Benefits first, mechanism second.
- **Not nerdy**: no terminal windows, no code blocks, no dark "hacker" look, no jargon above
  the fold. Do not use "MCP", "manifest", "seed", "block styles", "theme.json" in the hero or
  the first sections. One clearly marked section lower down ("For developers") may name the
  technical parts in plain sentences.
- No fake testimonials, no logos of real companies, no invented numbers. Allowed facts:
  1 plugin for all sites, 1 command to set up a site, 0 build steps in a client theme,
  WordPress 6.9+, PHP 8.1+, open source.

## What to deliver

One folder per direction: `docs/design/2026-12-03-directions/<slug>/` with:

1. `index.html`: a complete, self-contained home page mockup. Inline CSS and JS. Google Fonts
   are allowed; no other external files. All graphics as inline SVG. Sections, in this order
   (you may merge or rename them, but keep the content):
   - header: logo mark + wordmark, nav (Features, How it works, About, Contact), one button
   - hero: headline, one supporting sentence, primary and secondary button, **the animation**
   - the problem (agencies rebuild the same things for every client)
   - how it works: one plugin carries the load, each client keeps a small theme of its own
   - 3 to 4 benefits
   - the workflow in 4 steps: Set up, Brand, Build pages, Release
   - "For developers": a short, plain-language strip with the technical facts
   - closing call to action, footer
2. `NOTES.md`: the concept in 3 sentences, the palette (hex values with names), the fonts,
   what the animation does second by second, a proposed logo mark, and how the page maps to
   WordPress core blocks (which parts need a custom block, for example the animation).

## Rules for the page

- Colours and fonts as CSS custom properties on `:root`. Light design. Good contrast (WCAG AA).
- Responsive at 375, 768 and 1440 px wide. No horizontal scroll. 16 px side gutter on phones.
- The animation: inline SVG with CSS (or small JS) animation, plays once on load in about 2 to
  4 seconds, then rests (a very subtle idle motion is fine). It must look refined, not playful
  or gimmicky. With `prefers-reduced-motion: reduce`, show the final state with no motion.
- No layout shift: the animation has fixed space reserved; nothing moves the content around it.
- Real English copy everywhere. No lorem ipsum.
- Accessible: semantic landmarks, alt text or `aria-hidden` on decorative SVG, focus styles.

## Check your own work

Before you report, take screenshots at 375 px and 1440 px (full page) and look at them. Fix what
looks off. Playwright with Chromium is installed; for example:
`npx -y playwright@1.61.0 screenshot --viewport-size=1440,900 --full-page --wait-for-timeout=4500 file:///abs/path/index.html /abs/path/shot-1440.png`.
Put the screenshots in your folder as `shot-1440.png` and `shot-375.png`.

Do not commit, do not push, and do not change files outside your folder.

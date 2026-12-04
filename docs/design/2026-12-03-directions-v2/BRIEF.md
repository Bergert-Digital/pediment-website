# Redesign brief v2: pediment.dev home page (2026-12-03)

## Why v2

Round 1 (`../2026-12-03-directions/`) was rejected. It aimed at agency owners and came out
editorial: serif headlines, warm stone colours, an architecture-studio look. The owner said: "it's
a website for developers, so these editorial / serif designs don't work at all for me."

## The target look

- **Readers: developers.** WordPress developers and tech leads at web agencies.
- **References: Stripe and Tailwind CSS.** Both are light and bright, with precise sans-serif
  type and confident colour accents. Both use rich product illustrations, and code samples that
  look polished. They are friendly, but exact.
- **Light theme.** White or near-white background, dark text.
- **Professional and clean, not nerdy:** no dark terminal or hacker look, no neon, no matrix
  effects. Code is welcome, shown the way Stripe and Tailwind show it: a light or softly tinted
  panel with good syntax colours, a filename tab, and short real snippets.
- **No serif fonts anywhere.** Use one modern sans-serif (for example Inter, Geist or Plus
  Jakarta Sans) and one monospace font for code (for example JetBrains Mono or Geist Mono).

## The product

Pediment is a **WordPress framework for agency client sites**.

- **The problem:** agencies rebuild the same site machinery for every client: the hero, the FAQ,
  the contact form, the deployment. Every copy drifts apart, and each fix is made once per site.
- **One plugin:** Pediment puts that machinery into one WordPress plugin. It holds the design
  system (cards, panels, stats, steps, FAQs, forms), templates, patterns and design tokens. You
  maintain it in one place, and fixes reach every client site through normal WordPress updates.
- **A small client theme:** each client site has a standalone block theme. It holds only brand
  tokens (`theme.json`), content patterns and a seed manifest. There is no build step.
- **Structure in git:** pages, menus and languages are declared in `seed/manifest.php`.
  `npm run seed:plan` shows a dry run, and `npm run seed` creates only what is missing. It never
  overwrites what an editor made. `npm run adopt -- <page>` brings live editor changes back into git.
- **Set up a site in one step:** the `/pediment:start` command (a Claude Code plugin, "client
  kit") scaffolds a new client theme repo with CI and a local WordPress (wp-env).
- **AI agents:** 9 MCP tools let AI agents read the design vocabulary and build pages. The plugin
  rejects any write that breaks a content or design rule.
- **Normal WordPress:** editors use the core block editor. Multilingual through Polylang.
- **Facts you may use:** WordPress 6.9+, PHP 8.1+, GPL-2.0-or-later, open source at
  https://github.com/Bergert-Digital/Pediment, 1 plugin for all sites, 0 build steps in a client
  theme, 9 MCP tools. Do not invent other numbers, testimonials or customer logos.

A real manifest, from this site's own repo, that you may show (you may shorten it):

```php
<?php
return array(
	'version' => 1,
	'pages' => array(
		'home'     => array( 'title' => 'Home', 'pattern' => 'pediment-website/home', 'front_page' => true ),
		'features' => array( 'title' => 'Features', 'pattern' => 'pediment-website/features' ),
		'contact'  => array( 'title' => 'Contact', 'pattern' => 'pediment-website/contact' ),
	),
	'navs' => array(
		'primary' => array(
			'title' => 'Header Navigation',
			'items' => array( array( 'entry' => 'features' ), array( 'entry' => 'contact' ) ),
		),
	),
);
```

A client theme's `theme.json` can be as small as an accent colour and a font. The name: a
pediment is the triangle on top of a classical temple, carried by columns. The plugin is the
base and the columns; the client's brand is the triangle on top.

## The animation

The owner likes two ideas: the **pediment triangle** (made of its parts: plugin, theme, the
client site) or the **pillars that hold up the pediment**. Your direction names which one to use.
Render it in the Stripe/Tailwind style: crisp geometry, gradients or bright flat colour, light
background, maybe isometric or with soft depth. It plays once on load in 2 to 4 seconds, then rests
(subtle idle motion is fine). With `prefers-reduced-motion: reduce`, show the final state. Reserve
its space, so nothing shifts.

## What to deliver

Your folder: `docs/design/2026-12-03-directions-v2/<slug>/` with:

1. `index.html`: a complete, self-contained home page. Inline CSS and JS. Google Fonts allowed, no
   other external files. Graphics as inline SVG or CSS. Sections (merge or rename as you like):
   - header: logo mark + wordmark, nav (Docs, Features, How it works, GitHub), one button
   - hero: headline, one sentence, primary button ("Get started" → GitHub), secondary button,
     **the animation**
   - the problem, short
   - how it works: plugin vs. client theme, with a code panel (manifest or theme.json)
   - features grid (design system, seeding, git workflow, updates, AI agents/MCP, multilingual)
   - workflow in 4 steps: Scaffold, Brand, Seed, Ship (with small code or UI snippets)
   - open source / requirements strip
   - closing call to action, footer
2. `NOTES.md`: the concept in 3 sentences, the palette (hex values with names), the fonts, the
   animation second by second, a proposed logo mark, and how the page maps to WordPress core
   blocks (and which parts need a custom block).

## Rules

- Colours and fonts as CSS custom properties on `:root`. WCAG AA contrast.
- Responsive at 375, 768 and 1440 px. No horizontal scroll. 16 px side gutter on phones.
- No layout shift. Semantic landmarks, focus styles, `aria-hidden` on decorative SVG.
- Real English copy. Short sentences. No lorem ipsum.
- Before you report, take screenshots at 1440 px and 375 px (full page) and look at them; fix
  what looks off. For example:
  `npx -y playwright@1.61.0 screenshot --viewport-size=1440,900 --full-page --wait-for-timeout=4500 file:///abs/path/index.html /abs/path/shot-1440.png`.
  Save them in your folder as `shot-1440.png` and `shot-375.png`.
- Do not commit, push, or change files outside your folder.

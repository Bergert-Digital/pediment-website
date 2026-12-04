# v12: storyline from the owner's four motivations

The owner chose logo **B** (solid gable + word, `../2026-12-04-v11/logos.html`). He rejected the
v11 storyline: it was built from the repo docs, not from his reasons. v12 is built on the four
motivations he gave on 2026-12-04:

1. Keep WordPress: it is established, and clients know it.
2. Make it adaptable: no start from scratch for each new client site.
3. Guardrails for the AI, and easy access to the content for clients.
4. Faster pages, because fewer plugins are needed.

## Storyline (`index.html`)

1. **Hero.** "One plugin as the base for every WordPress client site."
2. **Why Pediment.** The four goals, one card each. Each card links to its section.
3. **One plugin instead of many.** Forms, SEO, slider, mega menu, core blocks in place of a
   page builder.
4. **The WordPress editor, with ready-made blocks.** For clients.
5. **Your AI builds with the same blocks.** The server check as the guardrail.
6. **A new client is a new theme, not a new project.**
7. **A client site in three steps.** Start, build, launch.
8. **Start.**

## Facts checked for the new claims (pediment main 4871907e)

- A block's script loads only on a page that uses the block: `viewScript` / `viewScriptModule`
  in `plugin/src/blocks/{form,slider,mega-menu,blog-index}/block.json`.
- The editor offers only the site's own colours and font sizes: `plugin/tokens/theme.json` sets
  `color.custom`, `color.defaultPalette`, `color.customGradient` and
  `typography.customFontSize` to `false`.
- What the server refuses on an AI write: literal design values, `core/html`, blocks that are
  not allowed (`docs/mcp.md`, "Rules an agent must follow").
- There is no speed benchmark in the pediment repo. The page says "less code loads on every
  page" and gives no measured speed.
- Languages need Polylang or WPML, and the AI tools need the MCP Adapter plugin. So neither is
  in the "one plugin instead of many" list.
- "Pediment started in an agency" is from the owner, not from the repo.

Checked at 375, 728 and 1440 px: no horizontal scroll.

# Build prompts: anna.kiwi block theme

These are the prompts for turning the approved design in this folder into a block theme. Paste each one into Claude Code on your Mac, in order. Each task is one branch, one worktree and one pull request.

## How the setup works

| Who | Role |
|---|---|
| **Anna** | Decides, tests in the browser, pushes, merges. Only Anna pushes or merges |
| **Claude Code** (lead) | Plans in `planning/PLAN.md`, builds, runs checks, writes a DONE entry |
| **Codex** (reviewer) | Reviews each task through `duo-review`. Uses the metered OpenAI Enterprise workspace, so only for real tasks |
| **Claude (chat)** | Design work in Claude Design. Geocities Mode is designed (see Prompt 6) |

Where things live:

- Repo: `~/Automattic/anna-kiwi` (GitHub `annacmc/anna-kiwi`, use `GH_HOST=github.com`)
- Theme folder: `~/Automattic/anna-kiwi/themes/anna-kiwi`
- Studio site: "Anna McPhee" (`~/Studio/anna-mcphee`). Its `wp-content/themes/anna-kiwi` is a symlink to the repo theme folder, so Studio shows the repo's code
- WordPress.com copy: annacmc3.wpcomstaging.com (Coming Soon). Studio sync with it uses Jetpack backups
- Live site: blog.anna.kiwi on Pressable. Not touched until the domain move (Phase 5)
- Duo scripts: `~/Automattic/agent-home/bin/duo` and `duo-review`

The loop for every task:

1. `duo start <branch> "<task>"` makes a worktree with its own `planning/` folder. Claude Code works only in that worktree.
   Then point the Studio site at that worktree, so Studio shows the branch you are working on:
   `ln -sfn ~/Automattic/anna-kiwi-worktrees/<branch>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi`
   After the task, point it back at the main checkout: `ln -sfn ~/Automattic/anna-kiwi/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi`
2. Claude Code writes the plan in `planning/PLAN.md` before any edit, and follows `planning/PROTOCOL.md`.
3. Claude Code builds, checks in the browser against `docs/design/html/`, and writes a DONE entry.
4. Claude Code runs `duo-review trunk`. Codex reviews. Claude Code fixes what Codex finds and notes the decisions.
5. Anna looks at the Studio site, then pushes and opens the PR. After the merge, Anna asks for `duo done`.

Rules for every prompt (already in each one, repeated here so you can check):

- Never add a co-author line or a "Generated with" line to a commit or PR.
- Never commit `planning/`. It is excluded through `.git/info/exclude`.
- Never push, mark a PR ready or merge.
- Never use Studio Push. Code goes through GitHub.
- Never change the live Pressable site.
- Keep WPCode snippet 114400 active. Do not add a second Person or WebSite schema.

---

## Prompt 0: add the design package to the repo

Paste in the main checkout (`~/Automattic/anna-kiwi`). Quick, so no duo.

```
The folder docs/design/ in this repo is the approved design for the theme: static HTML for six templates, a theme.json draft, HANDOFF.md and this PROMPTS.md. Make a branch called design-package from trunk, commit only docs/design/ with the message "Add approved design package from site day", and stop. Do not push. No co-author or "Generated with" lines.
```

**Then you:** push `design-package`, open the pull request and merge it into trunk. Every `duo start` makes its worktree from trunk, so prompts 2 to 5 can only see `docs/design/` once it is merged.

## Prompt 1: one-time tool setup

```
Set up the tools for building the anna.kiwi block theme. Install or enable these for this repo, reading each README for the exact install command:

1. The "Build with WordPress" Claude Code plugin from https://github.com/Automattic/build-with-wordpress, including its studio skill, and make sure the WordPress Studio MCP server is connected to Claude Code. This is how Studio's own knowledge (block validation and repair, previews, performance and audit tools) reaches you. Prefer the Studio MCP tools over shell commands for WordPress operations.
2. html-to-block-theme from https://github.com/a8cteam51/claude-code-plugins (plugins/html-to-block-theme)
3. The official WordPress agent skills from https://github.com/WordPress/agent-skills, especially wp-block-themes, for Claude Code and also for Codex, so the reviewer knows the same WordPress rules
4. Kosh from https://github.com/a8cteam51/kosh (QA for functional, design, accessibility and performance problems)
5. visual-screenshots from https://github.com/lancewillett/ai-plugins (plugins/visual-screenshots) for matching before and after screenshots

Confirm the Studio site "Anna McPhee" is running and that wp-content/themes/anna-kiwi is a symlink to this repo's themes/anna-kiwi. Report what you installed and anything that failed. Change no theme files.
```

## Prompt 2: theme foundation

```
duo start theme-foundation "Theme foundation: theme.json tokens, fonts, style variations"

Work only in the worktree that duo start printed. Point the Studio site at it first: ln -sfn <worktree>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi. Read planning/PROTOCOL.md, then docs/design/HANDOFF.md and docs/design/theme.json.draft. Write the plan in planning/PLAN.md before any edit.

Goal: the theme's foundation matches the design tokens exactly.

1. Ask me first: keep themes/anna-kiwi as a child of Twenty Twenty-Five, or make it a standalone block theme. HANDOFF.md recommends standalone. Wait for my answer.
2. Before you activate anything, check the issue about exporting the existing Twenty Twenty-Five Site Editor changes. If those changes are not saved to files yet, stop and tell me.
3. Build theme.json from theme.json.draft. Turn off default palettes, custom colours, custom font sizes and default spacing sizes, so the editor offers only our tokens.
4. Self-host the fonts as WOFF2 in assets/fonts: Saira Extra Condensed 900 only, Inter variable 400 to 500, Inter italic 400. Subset to Latin plus the characters in Māori and Spanish names (ā ē ī ō ū ñ á é í ó ú). No Google Fonts requests.
5. Add style variations styles/sage.json and styles/blue.json (pink is the default).
6. Add the night-mode custom properties from custom.night as a small stylesheet that applies on .page[data-mode="night"], matching docs/design/html/assets/site.css.

Check: open the Studio site, confirm the fonts load from the theme, and confirm the Site Editor shows only our colours, sizes and spacing. Write the DONE entry, then run duo-review trunk. Fix what Codex finds. Do not push. No co-author or "Generated with" lines. Never commit planning/.
```

## Prompt 3: templates, parts and patterns with HTML to Block Theme

```
duo start theme-templates "Build templates, template parts and patterns from the design"

Work only in the new worktree. Point the Studio site at it first: ln -sfn <worktree>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi. Read planning/PROTOCOL.md and docs/design/HANDOFF.md, then write planning/PLAN.md before any edit.

Use html-to-block-theme with docs/design/html/ as the source and the Studio site "Anna McPhee" as the target, building into themes/anna-kiwi. Follow the Component map in HANDOFF.md, not a literal copy of the HTML:

- Template parts: header (large name), header-small (other templates), footer.
- Templates: front-page (index.html), single (single.html), page (page.html), archive and category (archive.html), search (search.html), 404 (404.html). The home/blog index uses the archive layout with the "WRITING" tag.
- Patterns: book-feature, intro, subscribe band, related writing, 404 content.
- Block styles: is-style-tag (Paragraph), is-style-full-stop (Heading), is-style-leader-list (Query Loop / Post Template), is-style-side-tabs (Navigation), and card styles for previous/next.
- Use core blocks wherever they exist. Leave placeholders, clearly marked, for the custom blocks that Prompt 4 builds (collections, appearance toggle, botanical, voice note).
- Only theme.json tokens. No inline pixel values except the ones HANDOFF.md lists as custom tokens.
- Nothing hard-coded: menus are Navigation blocks, the site name is the Site Title block, lists are Query Loops, the footer link columns are menus.

Check every template in the browser against its file in docs/design/html/ at 1440px, 768px and 390px, using visual-screenshots for matching pairs. List the differences that remain. Write the DONE entry and run duo-review trunk. Fix what Codex finds. Do not push. No co-author or "Generated with" lines. Never commit planning/.
```

## Prompt 4: custom blocks and behaviours

```
duo start theme-blocks "Custom blocks and front-end behaviours"

Work only in the new worktree. Point the Studio site at it first: ln -sfn <worktree>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi. Read planning/PROTOCOL.md and docs/design/HANDOFF.md, then write planning/PLAN.md before any edit.

Build these inside the theme (or a small companion plugin in the repo if a block needs PHP that should not live in a theme; say which in the plan):

1. anna-kiwi/collections: dynamic block listing the child categories of "Blog" by post count. Name, count, optional short line from term meta, falling back to the first sentence of the description. Whole cards only: 3, 2 or 1 per view, with ← → buttons that disable at the ends.
2. anna-kiwi/appearance-toggle: the three theme dots and the day/night button, plus the phone/tablet MENU overlay. Store choices in localStorage as anna-theme and anna-mode. Follow prefers-color-scheme on a first visit. Esc and CLOSE close the overlay and return focus to MENU.
3. anna-kiwi/botanical: separator block with flower, sprig and runner variations. Draws once when 60% in view. Already drawn under prefers-reduced-motion.
4. Side tabs: menu location side-tabs, icon picker with the four current icons plus email, RSS and common social icons. Start inside the header band, ease to the middle on scroll, stop 24px above the footer, take the opposite colour of what is behind them, fill with ink when open. Hidden on touch screens and at ≤900px.
5. The dot field: port the dot-field part of docs/design/html/assets/site.js as a theme script. Fixed canvas, breathing plus cursor bloom, 30 frames a second at most, paused when the tab is hidden, off for prefers-reduced-motion and Save-Data, softer behind the reading column.
6. Post meta: "N min read // N words", computed on the server at about 230 words a minute.

Split site.js into small modules and load each only on the templates that use it, with defer. No dependencies. Keep the total under 10 KB gzipped.

Check behaviour in the browser in day and night, all three colours, at 1440, 768 and 390, and with reduced motion turned on. Write the DONE entry and run duo-review trunk. Fix what Codex finds. Do not push. No co-author or "Generated with" lines. Never commit planning/.
```

## Prompt 5: QA with Kosh

```
duo start theme-qa "QA pass: Kosh, accessibility, performance, structured data"

Work only in the new worktree. Point the Studio site at it first: ln -sfn <worktree>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi. Read planning/PROTOCOL.md, then write planning/PLAN.md before any edit.

1. Run Kosh against the Studio site: homepage, a post with sidenotes and a footnote, the Speaker page, the Places & People archive, search for "MCP", and a missing URL for the 404. Do this in day and night mode.
2. Targets: Lighthouse accessibility 100 and performance 95 or more on the homepage and the post. WCAG 2.2 AA contrast in both modes. Keyboard only: every control reachable, visible focus, the menu overlay traps nothing and closes with Esc.
3. Structured data: compare the JSON-LD on the homepage and a post with docs/baseline/jsonld-baseline-2026-12-03.json. The Person @id must stay https://anna.kiwi/#anna. Report any difference. Do not remove or deactivate WPCode snippet 114400.
4. Fix what you can in this branch. List the rest as issues in the repo with GH_HOST=github.com, in the matching milestone.

Write the DONE entry with the scores before and after, then run duo-review trunk. Fix what Codex finds. Do not push. No co-author or "Generated with" lines. Never commit planning/.
```

## Prompt 6: Geocities Mode

```
duo start geocities-mode "Geocities Mode: a second look for the same content"

Work only in the new worktree. Point the Studio site at it first: ln -sfn <worktree>/themes/anna-kiwi ~/Studio/anna-mcphee/wp-content/themes/anna-kiwi. Read planning/PROTOCOL.md and the "Geocities Mode" section of docs/design/HANDOFF.md, then write planning/PLAN.md before any edit.

The targets are docs/design/html/geocities/index.html and single.html, with assets/geocities.css and assets/geocities.js.

1. In the plan, compare the ways to switch to Geocities Mode that HANDOFF.md lists (query variable, cookie or localStorage, style variation). Say how each one works with WordPress.com edge caching. Stop and ask Anna which one to use before you build the switch.
2. Build Geocities Mode templates for the homepage and single posts, and a fallback for every other template (archive, page, search, 404) that uses the Geocities header, frame and footer around the normal content.
3. Use the same blocks and data as the main theme. No new content and no hard-coded text, except the theme labels HANDOFF.md lists for Anna to approve.
4. Load geocities.css and geocities.js only in Geocities Mode, with defer. No dependencies. The VT323 font is self-hosted as WOFF2, like the other fonts.
5. The "Geocities Mode" side tab enters the mode. "Back to 2026 →" leaves it and stays on the same post or page.
6. Accessibility: keyboard and screen reader check of the dial-up screen (focus, Esc, status read out), reduced motion turns off the dial-up screen, sparkles, ticker and blinking, and contrast is AA for the body text.

Check both templates in the browser against the targets at 1440 and 390, with reduced motion on and off. Write the DONE entry and run duo-review trunk. Fix what Codex finds. Do not push. No co-author or "Generated with" lines. Never commit planning/.
```

## Codex review brief

`duo-review` sends Codex the diff. If Codex asks for a brief, or you start a review by hand, use this:

```
Review this branch of the anna.kiwi block theme against docs/design/HANDOFF.md.

Check:
1. It looks like docs/design/html/ at 1440, 768 and 390.
2. Only theme.json tokens are used. Flag any raw colour, size or spacing value that is not a listed custom token.
3. Nothing is hard-coded that Anna should be able to edit.
4. Accessibility: semantic HTML, focus states, 44px targets, reduced-motion fallbacks, alt text, contrast in day and night.
5. Performance: no new dependencies, scripts deferred and only where needed, fonts self-hosted and limited to the listed weights.
6. Structured data unchanged against the baseline.
7. No co-author or "Generated with" lines in commits. planning/ is not committed.

Reply with blocking issues first, then suggestions. Be specific: file, line, and what to change.
```

## After the build

- Anna reviews each PR on the Studio site, then pushes and merges.
- Then GitHub deployments to the WordPress.com copy, and Kosh again on annacmc3.wpcomstaging.com.
- Geocities Mode is designed on the "Geocities Mode" page of the same canvas. Build it with Prompt 6 after Prompts 2 to 5.

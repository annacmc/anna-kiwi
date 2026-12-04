# anna.kiwi design handoff

This folder is the approved design for the anna.kiwi block theme. It was designed with Anna in Claude Design on 4 December 2026 (site day). The source canvas is https://claude.ai/artifact/Hia5Z7ueJMSM2YQnoQcjM2.

Build a WordPress **block theme** that looks and behaves exactly like the pages in `html/`. Do not ship the HTML as it is. Turn it into templates, template parts, patterns, block styles and a few small custom blocks, as this file describes.

## What is in this folder

| Path | What it is |
|---|---|
| `html/index.html` | Homepage |
| `html/single.html` | Single post (sidenotes, footnote preview, voice note, related writing) |
| `html/page.html` | Page (uses the real Speaker page) |
| `html/archive.html` | Collection / category archive, grouped by year |
| `html/404.html` | Not found |
| `html/search.html` | Search results |
| `html/assets/site.css` | All styles. Tokens are the custom properties on `.page` |
| `html/assets/site.js` | All front-end behaviour, plain JavaScript, about 8 KB |
| `html/assets/img/` | Images used in the mockups (real content from the blog) |
| `theme.json.draft` | Starting `theme.json` with every token |
| `PROMPTS.md` | The exact prompts for the build, in order |

Open any HTML file in a browser to see the target. Resize the window to see the tablet (≤900px) and phone (≤600px) layouts.

## Rules for the whole theme

1. **Nothing is hard-coded.** Every piece of content comes from WordPress: posts, categories, menus, site title, patterns that Anna can edit. If a piece cannot be edited in the Site Editor, it needs a reason in the PR.
2. **Only the tokens.** Use the palette, font sizes and spacing in `theme.json.draft`. No other values in templates or patterns. Turn off custom colours, custom font sizes and default palettes so the editor offers only these.
3. **Accessible.** WCAG 2.2 AA in day mode and night mode. Real buttons and links. Visible focus (2px outline in the current colour, 3px offset). Tap targets at least 44px. Every animation has a still version under `prefers-reduced-motion`. Headings in order. Alt text on every image.
4. **Fast.** No jQuery, no page builder, no icon fonts. Self-host the two fonts as WOFF2 and load only Saira Extra Condensed 900 and Inter 400 to 500 plus italic 400. One small script, loaded with `defer`, only the parts a template needs. Target Lighthouse 95 or more for performance and 100 for accessibility on the homepage and a post.
5. **Standalone block theme** is the recommendation. The repo theme is currently a child of Twenty Twenty-Five. These designs replace every template, so the parent adds weight and nothing else. Anna decides; ask before you change it.
6. **Preserve structured data.** The Yoast schema graph and WPCode snippet 114400 ("Author identity sameAs URLs", Person `@id` `https://anna.kiwi/#anna`) stay as they are. Do not add a second Person or WebSite schema in the theme. Compare against `docs/baseline/jsonld-baseline-2026-12-03.json` before and after.
7. **Do not touch the live Pressable site.** Build on the Studio site "Anna McPhee", which is linked to the WordPress.com copy (annacmc3.wpcomstaging.com). Code goes through GitHub. Never use Studio Push.

## Tokens (summary)

| Group | Values |
|---|---|
| Page margin | `clamp(24px, 4vw, 56px)` everywhere, left and right |
| Spacing | 8, 16, 24, 40, 72, 112 (72 becomes 56 and 112 becomes 80 on phones) |
| Type | Saira Extra Condensed 900 at 72 and 40. Inter at 24, 16, 13. Long reading at 18 with line height 1.65 |
| Name in header | Large on the homepage, small on every other template (see `custom.name-*`) |
| Colour | ink `#2A1E2C`, theme colour (pink `#F2C9C4`, sage `#C9D8C2`, blue `#C8D6E5`), paper, white, soft ink |
| Night | paper `#1C141D`, text `#F3ECEF`, dark blocks `#2E2331`. Colour blocks (header band, tags, buttons, subscribe band) stay pastel with ink text |
| Lines | 1.5px solid ink borders. Square corners everywhere. The only rounded shape is the portrait arch |
| Motion | `cubic-bezier(.2,.7,.2,1)`, 0.3s for hovers |

## Component map

| Design piece | Build it as | Notes |
|---|---|---|
| Header band with "Anna." and the vine | Template part `header` (homepage) and `header-small` (other templates) | Name is the Site Title block styled. The vine is an inline SVG that draws itself once; keep it in the template part, not in content. Full stop after the name is ink |
| Main menu | Navigation block | Hidden at ≤900px and replaced by the MENU button |
| Theme dots and day/night toggle | Small custom block `anna-kiwi/appearance-toggle` | Stores the choice in `localStorage` (`anna-theme`, `anna-mode`). Colours are theme.json style variations: `pink` (default), `sage`, `blue` |
| Phone/tablet menu overlay | Same custom block, or the Navigation block's overlay restyled | Full screen in the theme colour, large Saira links, the four Things, the theme dots. Esc and CLOSE close it and return focus |
| Side tabs (Geocities Mode, 42 countries, Voice notes, The garden) | A Navigation block in a `side-tabs` menu location, with a block style `is-style-side-tabs` | Each item needs an icon. Offer a small set in the theme (the four here plus email, RSS and the main social networks). Hidden on touch screens and at ≤900px; the same items appear in the menu overlay |
| Intro line | Paragraph in a homepage pattern | Anna edits it |
| Collections cards | Custom dynamic block `anna-kiwi/collections` | Lists the child categories of "Blog", in order of post count. Card text: name, post count, optional short line from term meta, falling back to the first sentence of the description. Shows 3, 2 or 1 at a time, never partial cards, with ← → buttons |
| Book block | Pattern `book-feature` | Cover image, tag "MY BOOK IS OUT NOW", title, subtitle, two buttons. All editable |
| Recent writing | Query Loop with a block style `is-style-leader-list` | Title, dotted leader on the text baseline, category, date. Seven posts. Phones: meta under the title, no leader |
| "All 103 posts" link | Link to the posts page with the live count | |
| Subscribe band | Jetpack Subscribe block (or Newsletter form) restyled | Hidden label "Email address", placeholder "Enter your email" |
| Footer | Template part `footer` | Portrait arch with the tagline tag across its bottom edge, big name with pink full stop, two link columns (menus), credits row with official WordPress and Automattic marks |
| Footer flower drawing | Botanical separator block (below) placed above the footer | |
| Tag (pink label) | Block style `is-style-tag` on Paragraph | Used for categories, "MY BOOK IS OUT NOW", the photo tagline, COLLECTION, 404, SEARCH |
| Pink full stop on headings | Block style `is-style-full-stop` on Heading | Section headings only (Recent writing, Related writing, Comments, page titles). Not on post titles. Not on the pink band |
| Botanical separator | Custom block `anna-kiwi/botanical` with variations (flower, sprig, runner) | Draws itself when 60% in view, once. Still under reduced motion |
| Dot field background | Theme script, not a block | Fixed full-window canvas. Breathing plus cursor bloom. Pauses when the tab is hidden. Off for reduced motion and Save-Data. Softened behind the reading column |
| Post meta | Post Date, plus "N min read // N words" | Compute both on the server from the post content (about 230 words a minute) |
| Voice note player | Custom block `anna-kiwi/voice-note` | Separate open-source repo `voice-notes`. Shows only when a post has audio |
| Sidenotes | Separate open-source plugin `footnote-sidenotes` | Margin notes at ≥1100px, pink boxes below that. Built in this project, not an external plugin; credits Derek Hanson ([decision 0006](../decisions/0006-build-sidenotes-ourselves.md)) |
| Footnote previews | Same plugin | Hover or focus shows a card; full notes under NOTES |
| Previous / next | Two cards, Post Navigation Link blocks restyled | Previous is white, next is the theme colour |
| Related writing | Query Loop by shared tags, excluding previous and next | Same leader list style |
| Comments | Core comment blocks restyled | Labels above fields, square inputs |
| Archive year groups | Custom render or Query Loop grouped by year | Year in Saira 40, soft ink, sticky beside its posts. Stacks on phones |
| Pagination | Query Pagination restyled as square buttons | Current page filled with the theme colour |

## Things still to confirm with Anna

- The 404 sentence is placeholder text.
- "Hosted on WordPress.com" in the credits row is placeholder text.
- The one-line collection descriptions come from the first sentence of each category description. Anna may want shorter lines.
- The speaker page ends with four social links that point to `#`. Remove or fix them in content.

## Credits for the colophon

Derek Hanson (footnote previews idea, resources post), Tufte CSS (sidenotes), Bartosz Budzanowski (the line field that inspired the dot field), Christos Koumenides (footer credits), Adam Pickering (portrait and token discipline), Chuck's blog (dotted leader list), Jeremy Herve (theme in Git), Team 51 (HTML to Block Theme, Kosh), Dave Martin (two-agent workflow).

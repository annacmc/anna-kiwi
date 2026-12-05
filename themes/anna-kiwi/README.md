# Anna Kiwi theme

A standalone block theme for [anna.kiwi](https://anna.kiwi). It is built from the approved design in [`docs/design/`](../../docs/design/).

- Requires WordPress 6.7 and PHP 7.2 or later.
- Text domain: `anna-kiwi`.
- Licence: GPL-2.0-or-later.

## What it does

### Colour and mode

- **Three colour themes.** Pink is the palette in `theme.json`. Sage and Blue are the style variations in `styles/`. Each one changes only the band colour.
- **Day and night.** Night mode changes the paper, text and surface colours. Colour blocks keep their pastel background with dark text.
- **Without JavaScript,** the site follows the system's dark setting.
- **How the choice is kept.** A small script in the `<head>` sets `data-theme` and `data-mode` on `<html>` before the first paint, so the page does not flash. The choice is saved in `localStorage`. See `inc/appearance.php` and `assets/css/night.css`.

### Dot field

A fixed canvas behind the page.
- The dots breathe slowly and bloom around the cursor.
- It runs at most 30 frames a second and pauses while the tab is hidden.
- It never starts with reduced motion or Save-Data. A still CSS dot background shows instead.

### Theme blocks

Each block is in `blocks/` and is rendered on the server.

| Block | What it does |
| --- | --- |
| `anna-kiwi/appearance-toggle` | The colour dots, the day and night button, and the menu button for phones and tablets |
| `anna-kiwi/side-tabs` | Tabs on the right edge of wide screens, from the Side tabs menu |
| `anna-kiwi/footer-menu` | One footer column of links, from a footer menu |
| `anna-kiwi/collections` | Cards for the child categories of Blog, with previous and next buttons |
| `anna-kiwi/botanical` | A line drawing that draws itself once when it scrolls into view |

### Templates and parts

- **Templates** for the front page, blog, single post, page, archive, category, search and 404.
- **`page-about-me.html`** is used only for the page with the slug `about-me` (the live About page). It matches `page.html`, but blocks set to full width can go out to the wide size (972px), so the life story has room. Other blocks keep the 640px reading width.
- **Template parts:** `header`, `header-small` (inner pages) and `footer`.

### Patterns

| Pattern | What it shows |
| --- | --- |
| Intro | One large line about who Anna is |
| Recent writing | The seven newest posts |
| Related writing | Three posts that share a tag with this one |
| Book feature | The book with its cover and two buttons |
| Subscribe band | The email subscribe form in a band of the theme colour |
| Footer identity | The portrait and the site title |
| Not found | The 404 page |

## Editing the site

### Side tabs

1. In **Appearance → Menus**, edit the menu assigned to the **Side tabs** location.
2. Each top-level item becomes a tab. Pick an icon for each one.
3. Items that link to `#` or have no link stay hidden until they have a page.

### Footer links

1. In **Appearance → Menus**, edit the menus assigned to **Footer: first column** and **Footer: second column**.
2. The menu's name is the column heading.
3. To mark a profile link as yours (for example Mastodon), put `me` in the item's **Link relationship (XFN)** field. Turn that field on under **Screen Options** if you cannot see it.
4. Items that link to `#` or have no link stay hidden. A column with no menu assigned does not show.

### Collection cards

The cards show a category's **Short line** when the `anna-kiwi-site` plugin is active and the category has one. Otherwise they show the first sentence of the category description.

## Folders

| Path | What it holds |
| --- | --- |
| `theme.json`, `styles/` | Design tokens, the palette and the two colour variations |
| `templates/`, `parts/`, `patterns/` | Block templates, template parts and patterns |
| `blocks/` | The theme's own blocks, each with a `block.json` |
| `inc/` | PHP, one file per concern, loaded from `functions.php` |
| `assets/css/` | `night.css`, plus one stylesheet per core block in `blocks/`, loaded only where that block is used |
| `assets/js/` | One small script per behaviour |
| `assets/fonts/` | Self-hosted fonts; see [the fonts README](assets/fonts/README.md) |
| `assets/images/`, `assets/svg/` | The portrait, the book cover and line art |

## How it is built

- **Tokens, not values.** Colours, spacing and type come from `theme.json` as `--wp--preset--*` and `--wp--custom--*` properties.
- **CSS rules.** Class names use BEM. The CSS never uses `!important`.
- **Small stylesheets.** Block styles are loaded with `wp_enqueue_block_style`, so a page loads only the CSS for the blocks it uses.
- **Cache busting.** Each asset is versioned by its file's modification time, so a deploy reaches visitors straight away.
- **Motion.** Every animation respects `prefers-reduced-motion`.
- **Keyboard.** Everything works with a keyboard and has a visible focus ring.
- **Fonts.** They are self-hosted, so the site makes no requests to Google Fonts.

## Tests

The tests are plain PHP and need no WordPress. Run them from the root of the repository:

```sh
php tests/theme/menus-test.php
php tests/theme/side-tabs-test.php
php tests/theme/asset-versions-test.php
```

## Deployment

A merge to `trunk` deploys this folder to the live site on WordPress.com. See the [repository README](../../README.md#how-it-is-deployed).

## Credits

- [Inter](https://rsms.me/inter/) by Rasmus Andersson.
- [Saira Extra Condensed](https://github.com/Omnibus-Type/Saira) by Omnibus-Type.

Both fonts are under the SIL Open Font License 1.1.

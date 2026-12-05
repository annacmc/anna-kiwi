# anna-kiwi

The theme, site plugin, plan and decisions for the overhaul of [anna.kiwi](https://anna.kiwi), a WordPress site that moved from Pressable to WordPress.com Business. The old blog.anna.kiwi address redirects there.

The overhaul brings a new design, one consistent identity in structured data across every site, and a set of small features built in the open. Claude Code leads, Codex reviews, and Anna merges.

## What is here

| Path | What it holds |
| --- | --- |
| [`themes/anna-kiwi/`](themes/anna-kiwi/) | The block theme. See [its README](themes/anna-kiwi/README.md) |
| [`plugins/anna-kiwi-site/`](plugins/anna-kiwi-site/) | Site-only plugin: Person structured data, the book call to action and the collection short line |
| [`tests/`](tests/) | Plain PHP tests for the theme |
| [`docs/plan.md`](docs/plan.md) | Goals, principles, phases and open questions |
| [`docs/design/`](docs/design/) | The approved design, the handoff notes and the design tokens |
| [`docs/baseline/`](docs/baseline/) | Structured data and meta tags as they were before the overhaul |
| [`docs/decisions/`](docs/decisions/) | One short file per decision |
| [`.github/workflows/`](.github/workflows/) | Deployment to the live site on WordPress.com |
| [`.github/ISSUE_TEMPLATE/`](.github/ISSUE_TEMPLATE/) | Issue templates |
| [`AGENTS.md`](AGENTS.md) | Rules for coding agents |

## Where things stand

The plan has seven phases, from recording the site as it was to switching the domain. [`docs/plan.md`](docs/plan.md) lists them, and the [issues](https://github.com/annacmc/anna-kiwi/issues) track the work in each.

## How it is deployed

A merge to `trunk` runs [`wpcom.yml`](.github/workflows/wpcom.yml), which deploys `themes/anna-kiwi` to the live site on WordPress.com through WordPress.com GitHub Deployments. There is no separate staging site, so a merge is live within a minute or two. Check changes on a local Studio site first.

The deployment does not include `plugins/anna-kiwi-site`. To update the plugin on the live site, zip the folder without its `tests/` folder and upload it in **Plugins → Add New → Upload Plugin**, replacing the installed copy. Then check the live structured data against [`docs/baseline/`](docs/baseline/).

## Working on it

1. Run a local site with [WordPress Studio](https://developer.wordpress.com/studio/).
2. Link `themes/anna-kiwi` into its `wp-content/themes/` folder and `plugins/anna-kiwi-site` into its `wp-content/plugins/` folder.
3. Run the tests. Each one is plain PHP and needs no WordPress:

   ```sh
   for t in tests/theme/*-test.php plugins/anna-kiwi-site/tests/*-test.php; do php "$t" || break; done
   ```

Before a pull request is ready, `theme.json` must be valid, there must be no PHP warnings, and the change must meet WCAG 2.1 AA, work with a keyboard and respect `prefers-reduced-motion`. Any change to structured data is compared with [`docs/baseline/`](docs/baseline/). [`AGENTS.md`](AGENTS.md) has the full list.

## Related repositories

Reusable features will live in their own repositories. They have not been created yet, so these links will not work until they are.

- [footnote-sidenotes](https://github.com/annacmc/footnote-sidenotes)
- [voice-notes](https://github.com/annacmc/voice-notes)
- [places-map-block](https://github.com/annacmc/places-map-block)
- [author-book-patterns](https://github.com/annacmc/author-book-patterns)

## Licence

[GPL-2.0-or-later](LICENSE). The theme's fonts are under the SIL Open Font License 1.1; see [`themes/anna-kiwi/assets/fonts/`](themes/anna-kiwi/assets/fonts/).

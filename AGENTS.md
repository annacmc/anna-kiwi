# Agent rules

This repository is public. Never commit anything secret or private.

## Workflow

- Work through the duo setup: `~/Automattic/agent-home/bin/duo start <branch> "task"`. Read `planning/PROTOCOL.md` first.
- One issue = one branch = one worktree = one small pull request.
- `planning/` is local only. Never commit it and never add it to `.gitignore`; it is excluded through `.git/info/exclude`.
- No agent merges its own work. Never push to `trunk`, mark a pull request ready or merge. Anna does that.
- Codex reviews are metered. Skip them for trivial changes.
- Never add co-author lines, "Generated with" lines or any AI attribution to commits or pull requests.

## Writing

- NZ/British English everywhere.
- Never publish text in Anna's voice. Draft it, mark it `DRAFT`, and ask her.
- Voice notes go only next to the text they are about. Unclear matches go to Anna.

## Site rules

- The structured data Person `@id` is `https://anna.kiwi/#anna` on every site. Compare any structured data change with `docs/baseline/` first.
- Do not deactivate WPCode snippet 114400 "Author identity sameAs URLs" until `plugins/anna-kiwi-site` prints the same data and it matches the baseline.
- Keep every post URL (`/blog/<category>/<slug>/`).

## Sites

| Site | Role |
| --- | --- |
| anna.kiwi on WordPress.com | The live site and the entity home. blog.anna.kiwi redirects here. A merge to `trunk` deploys the theme here, so it is live straight away |
| Old Pressable site | No longer serves the domain. Do not change it |
| whatmachinescantreplace.com | Book site |

## Checks before a pull request is ready

- `theme.json` is valid.
- No PHP warnings.
- WCAG 2.1 AA.
- Everything works with a keyboard.
- `prefers-reduced-motion` is respected.
- Structured data matches the baseline, or each difference is intended and explained.

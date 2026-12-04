# blog.anna.kiwi overhaul plan

## Goals

- Move blog.anna.kiwi from Pressable to a WordPress.com Business site without losing URLs, comments, subscribers, followers or search identity.
- Keep the theme and site-only code in Git, deployed from this repository.
- Redesign the site: homepage, book hub, sidenotes, voice notes, Geocities Mode and a map of places.
- Describe one person consistently in structured data across every site.
- Share what was learnt.

## Principles

- Record the before, then change things.
- Copy first, switch the domain last. The WordPress.com copy is the staging site.
- Keep every post URL (`/blog/<category>/<slug>/`).
- Open source by default. Reusable features get their own repositories.
- Accessible: WCAG 2.1 AA, keyboard use and reduced motion.
- Small changes: one issue, one branch, one pull request.

## Phases

| Phase | Name | What happens |
| --- | --- | --- |
| 0 | [Record the before](#phase-0-record-the-before) | Snapshots, structured data export, screenshots |
| 1 | [Copy to WordPress.com](#phase-1-copy-to-wordpresscom) | Create the site, copy, compare |
| 2 | [Theme in Git](#phase-2-theme-in-git) | Deployments, local setup, mockups, build |
| 3 | [Clean up](#phase-3-clean-up) | Links, metadata, plugins, accessibility, taxonomy |
| 4 | [Build](#phase-4-build) | Site plugin, book hub, schema and features |
| 5 | [Switch the domain](#phase-5-switch-the-domain) | Final check, sync, DNS, cancel Pressable |
| 6 | [Share](#phase-6-share) | Write it up and send feedback |

### Phase 0: Record the before

- Wayback snapshots of key pages
- JSON-LD baseline export
- Full-page before screenshots

### Phase 1: Copy to WordPress.com

- Create the WordPress.com site on the Business plan
- Copy from Pressable with the migration tool; the domain stays where it is
- Compare the copy with Pressable (site-launch-comparison plugin) and its JSON-LD with the baseline

### Phase 2: Theme in Git

- Connect GitHub deployments: `themes/anna-kiwi` to the copy
- Set up Studio with the copy for local theme work
- Mockups: homepage, book hub, sidenote layout with a wide margin, Geocities Mode, map page
- Build the theme from the approved mockups, with a wide margin column
- Run checks on pull requests: `theme.json`, JSON and PHP lint

**Before activating the child theme:** Site Editor changes (templates, template parts and global styles) and theme settings are saved against the active theme. Activating `anna-kiwi` may not carry over what is set on Twenty Twenty-Five. Export or recreate those first, then compare with the before screenshots. The site must look the same until the redesign.

### Phase 3: Clean up

- Fix every canonical that points at `anna.kiwi` (including the homepage's `anna.kiwi/anna-meanders-3/`) and the homepage description
- Add top navigation: the blog header is empty
- Replace the 8 placeholder footer links and the Blog/About links; build `/about/`
- Remove the tag cloud and the duplicate book post on the homepage
- Plugin audit: remove WordPress MCP 0.2.5 and WordPress Importer; decide on Site Kit and WPCode
- Alt text on every image
- Accessibility check of the whole site
- Find and fix broken internal and external links in 103 posts
- Cross-links and series navigation (Lesvos, Overland Asia)
- Tidy categories and tags
- Replace placeholder text from the design handoff (404, credits row, collections, Speaker links)

### Phase 4: Build

- Site plugin: Person `@id` `https://anna.kiwi/#anna` and `sameAs`, replacing snippet 114400
- Book hub at `/book/` (Stage A)
- Site plugin: book call to action after content, replacing snippet 114566
- Book schema on `/book/`; fix `#author` and `datePublished` on whatmachinescantreplace.com
- `ProfilePage` on `/about/`, `rel="me"` links
- Sidenotes and footnote previews (footnote-sidenotes repository), built by us with credits ([decision 0006](decisions/0006-build-sidenotes-ourselves.md))
- Voice notes block and placement script (voice-notes repository)
- Geocities Mode, built in the theme (spec in [the design handoff](design/HANDOFF.md))
- 42 Countries map, country taxonomy and `Place` schema (places-map-block repository)
- Author book patterns (author-book-patterns repository)
- Colophon page with credits
- Anna approves the country for each travel post

### Phase 5: Switch the domain

- Final check: JSON-LD, redirects, links, accessibility
- Sync posts, comments, subscribers and followers from Pressable
- Point blog.anna.kiwi at WordPress.com; check SSL, Search Console and kiwi@blog.anna.kiwi
- Cancel Pressable after two weeks

### Phase 6: Share

- Before and after post with #MakeMySiteAwesome
- Add to the site-day sheet and Lucas's before/after app; MCP and Studio feedback
- Matticspace profile and WordPress.com Web address

## Structured data fixes

See [the baseline](baseline/README.md) for the evidence.

| Fix | Where | Phase |
| --- | --- | --- |
| One Person `@id`, `https://anna.kiwi/#anna`, replacing the Yoast hash ID | blog.anna.kiwi | 4 |
| Replace the relative `#author` ID with `https://anna.kiwi/#anna` | whatmachinescantreplace.com | 4 |
| Make the book `datePublished` a consistent full date | whatmachinescantreplace.com and anna.kiwi | 4 |
| Use one form of the Wikidata URL in `sameAs` ([decision 0007](decisions/0007-wikidata-url-form.md)) | All three sites | 4 |
| Fix canonicals that point at anna.kiwi and redirect back (homepage, posts and tag pages) | blog.anna.kiwi | 3 |
| Fix the homepage description | blog.anna.kiwi | 3 |
| Add `ProfilePage` on `/about/` and `rel="me"` links | blog.anna.kiwi | 4 |
| Add Book schema on `/book/` | blog.anna.kiwi | 4 |
| Add `Place` schema for travel posts | blog.anna.kiwi | 4 |

## Book hub stages

- **Stage A:** a book hub at `/book/` on blog.anna.kiwi.
- Later stages are not defined yet.

## Open questions

- Book email list: move to Jetpack Newsletter or keep the current provider?
- Which Goodreads book URL is right: 252448134 or 252137450? The book site currently uses both.
- Where is whatmachinescantreplace.com hosted?
- What are the book hub stages after Stage A?
- What is the garden, the fourth side tab?
- How do visitors switch in and out of Geocities Mode?

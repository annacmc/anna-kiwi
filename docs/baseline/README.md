# Baseline, 3 December 2026

[`jsonld-baseline-2026-12-03.json`](jsonld-baseline-2026-12-03.json) records the JSON-LD blocks, meta tags and link relations of each page before the overhaul. Compare any structured data change with it.

Each entry has a `key`, `source` (`live` or `wayback`), `url`, `title`, `jsonld`, `meta` and `links`. `links` holds every `<link>` with a `rel`, plus any `<a rel="me">`. Meta tags whose names mention a nonce, token or CSRF are left out.

Wayback pages were fetched with the `id_` form of the URL, which returns the page as captured.

## Pages

| Page | Live | Wayback snapshot |
| --- | --- | --- |
| https://blog.anna.kiwi/ | yes | 20261203004250 |
| https://blog.anna.kiwi/blog/my-book-has-a-publish-date-and-i-need-your-help/ | yes | 20261203012221 |
| https://blog.anna.kiwi/blog/places-people/oaxaca-market-guide/ | yes | 20261203012243 |
| https://blog.anna.kiwi/blog/work-systems/bridging-vibe-coding-to-production-with-mcp/ | yes | none |
| https://blog.anna.kiwi/tag/mcp/ | yes | none |
| https://anna.kiwi/ | yes | 20261203012101 |
| https://whatmachinescantreplace.com/ | yes | 20261203012202 |

## What was found

### Three different Person IDs

| Site | Person `@id` | `sameAs` entries |
| --- | --- | --- |
| blog.anna.kiwi | `https://blog.anna.kiwi/#/schema/person/c2efde2ea86887835cf634c228c8c84a` (typed `Person` and `Organization`) | 19 |
| anna.kiwi | `https://anna.kiwi/#anna` | 18 |
| whatmachinescantreplace.com | `#author` (relative) | 19 |

The blog and book site lists include `https://anna.kiwi/`, which anna.kiwi leaves out of its own. They also use `https://wikidata.org/wiki/Q139793812`, while anna.kiwi uses `https://www.wikidata.org/entity/Q139793812`.

### Canonicals pointing at redirects

These blog pages name an `anna.kiwi` URL as canonical (and in `og:url` and their JSON-LD IDs). Each of those URLs returns a 301 back to blog.anna.kiwi.

| Page | Canonical |
| --- | --- |
| Homepage | `https://anna.kiwi/anna-meanders-3/` |
| Oaxaca guide | `https://anna.kiwi/blog/places-people/oaxaca-market-guide/` |
| MCP tag archive | `https://anna.kiwi/tag/mcp/` |

The book post and the MCP post use `blog.anna.kiwi` canonicals. Only the pages listed above were checked, so the full extent is unknown.

### Descriptions

- The blog homepage description still says "8 years on the road" and the page title is "Home".
- The MCP post and MCP tag archive have no meta description.
- The book post has an `og:description` but no meta description.

### Book data

- `datePublished` is `2026` on whatmachinescantreplace.com and `2026-08` on anna.kiwi. The book site FAQ gives 13 August 2026.
- The book site uses two Goodreads book IDs: 252448134 on the book and 252137450 on the ebook edition.

### Other

- None of the pages has a `rel="me"` link.
- The Oaxaca guide also outputs `HowTo` data.
- The blog runs Twenty Twenty-Five and Yoast SEO 29.0.
- The book site's page title differs between its Wayback snapshot and the live fetch later the same day.

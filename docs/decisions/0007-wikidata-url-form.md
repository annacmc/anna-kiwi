# 0007: One Wikidata URL form

Date: 2026-12-04
Status: accepted

## Decision

Every site lists Anna's Wikidata item in `sameAs` as `https://www.wikidata.org/wiki/Q139793812`.

## Why

The baseline had two forms: `https://wikidata.org/wiki/Q139793812` on the blog and the book site, and `https://www.wikidata.org/entity/Q139793812` on anna.kiwi. Checked on 4 December 2026:

| URL | Response |
| --- | --- |
| `https://wikidata.org/wiki/Q139793812` | 301 to `https://www.wikidata.org/wiki/Q139793812` |
| `https://www.wikidata.org/entity/Q139793812` | 303 to `Special:EntityData` |
| `https://www.wikidata.org/wiki/Q139793812` | 200 |

The chosen form is the only one that loads without a redirect. Anna asked for whichever form is best.

The old WPCode snippet 114400 warned against `www.` because of a Markdown link bug in how its URLs were written. The site plugin writes plain strings, so that bug does not apply.

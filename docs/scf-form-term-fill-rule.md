# Form term fill rule (proposal only, 1 Dec 2026, not run)

**Proposed rule:** a Page whose saved content carries a Fluent Forms block (block name starting `fluentform/` or `fluentfom/`, or the shortcode `[fluentform`) gets the content type term Form (child of nothing; top level), unless it already has one.

**Dry run on live (read only, 1 Dec 2026):** the rule would touch **0 pages**. The pages that take input hold no Fluent Forms markup in their saved content; their forms are placed by code:

| Page | ID | Fluent in saved content |
|---|---|---|
| Claim this listing (`/claim/`) | 12587 | no (rendered by DirectoryWeb's claim page) |
| Contact us (`/contact/`) | 61 | no |
| Register as a volunteer (`/volunteer/`) | 8965 | no |
| Newsletter | none found | there is no Newsletter page on live |
| Campaign form | none found by slug | not identified |

Term `Form` does not exist on live yet (it exists on staging, id 2715 to 2717 range, empty).

**So the rule as worded cannot work.** Two alternatives for the owner to choose between:
1. A named list: Form on the pages `claim`, `contact`, `volunteer` (3 pages) and later any page added to the list in code or a filter (`kits_form_pages`).
2. A marker the pages already have in code: a page template or a pattern that renders a form sets a flag the fill can read.
Nothing was run; `kits_content_type` on live is untouched by this note.

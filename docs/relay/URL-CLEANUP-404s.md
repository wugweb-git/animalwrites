# URL clean-up: `/contact-2/`, `/blog/` and the 404 list (Cowork, 4 Dec 2026)
**Owner, 4 Dec, in chat:** *"delete contact-2 / and blog too we do not have any content in blog / also 404 monitor and redirect — list is long"*, then *"either redirect or delete."*

## The rule I have applied
**A URL Google has indexed should never simply vanish.** Deleting the page without a rule leaves a 404 on a URL that still has links and impressions. So: **where a real equivalent exists, 301 to it. Where nothing equivalent exists, return 410 Gone** — 410 tells Google to drop the URL and stop retrying, where a 301 to the homepage is read as a soft 404 and keeps the URL alive for months. Only one URL below is left as a plain 404, and that one is ours on purpose.

## 1. `/contact-2/` — trash the page, 301 the URL
**State today (checked live):** HTTP 200, title "Contact", H1 "Contact", `robots: follow, index`. **The lorem ipsum is gone** — the old pending note is out of date on that point — but it is now an **indexable duplicate of `/contact/`**, which is also 200. Two indexable contact pages compete for the same query.
**Do:** move page to trash, then **301 `/contact-2/` → `/contact/`** (Rank Math redirect). Not a delete on its own; the URL is indexed.
**Check after:** `/contact-2/` returns 301, `/contact/` 200, and nothing in the menus or patterns still links to `/contact-2/`.

## 2. `/blog/` — 410 Gone, and the record corrected
**State today:** already **404**. `docs/pending.md` records it as "returned 200 on 28 Nov … nothing to fix", which is now wrong. **Owner's answer settles it: there is no blog content, so the removal is deliberate.**
**Do:** return **410 Gone** rather than 404, remove any menu, pattern or sitemap reference, and confirm no internal link points at it. **No redirect** — it carried 2 impressions and there is no equivalent destination; sending it to `/news/` or the homepage would be a soft 404.
**Record:** the pending bullet is corrected to "removed deliberately, 410".

## 3. The 404s with real traffic
Measured, not guessed: I took the **GA4 page paths for 6 Nov to 3 Dec and tested every one of 998 live** (986 × 200, 6 × 404, 6 × 301). **Caveat: GA4 returned 3,723 rows and the connector capped me at the top 1,000, so this is the trafficked head of the list, not all of it.** Rank Math's 404 monitor is the authoritative table — see section 5.

| Views | URL | Do this | Why |
|---|---|---|---|
| 7 | `/bento/index.html` | **410 Gone** | Legacy artefact, no equivalent page. A redirect to home would be a soft 404 |
| 6 | `/campaigns/la` | **301 → `/campaigns/lab-animals-rules-2026/`** | A **truncated path** — something is emitting a cut link. Fix the source as well as the URL |
| 5 | `/amp/` | **410 Gone** | AMP was never implemented here; crawler probing |
| 4 | `/library/directorate-of-revenue-intelligence-dri-and-central-bureau-of-narcotics-cbn-destroy-2-87-hectares-7-08-acres-of-illicit-cannabis-ganja-cultivation-in-wildlife-sanctuary-district-dhule-mahara/` | **301 → `/library/`** | Slug is **truncated at "mahara"** and the item is in **no sitemap**, so it is gone or was never live. The hub is the honest destination |
| 3 | `/cd2.html` | **410 Gone** | Legacy file |
| 6 | `/no-such-page-xyz/` | **leave as 404** | Our own 404 test URL (`404_view` verification). Leave it working |

**Two of these are symptoms, not just URLs.** `/campaigns/la` and the truncated Library slug are both **cut-off paths**. One source is probably truncating hrefs — worth finding, because it will keep producing new 404s whatever we redirect today.

## 4. The six 301s already in place — all correct, no action
`/campaigns/diwali-firecrackers-animals-2026/` → `/campaigns/diwali/`; three `/directory/org/...` consolidations; `/directory/org/the-bai-sakarbai-dinshaw-petit-hospital-for-animals/` → `/directory/org/bombay-spca/`; `/news/niagara-falls-man-charged.../` → `/news/`. Chains are single-hop. Nothing to fix.

## 5. The long list — what I cannot see from here
**Rank Math's 404 monitor is the authoritative table and I cannot read it.** Please export it: URL, hits, last accessed, referrer. Then the policy above applies mechanically:
- **a real equivalent exists** → 301 to it;
- **the page is gone and nothing replaces it** → 410;
- **a bot probe or a path that never existed** (`wp-login` variants, `.php` probes, `/amp/`, random strings) → **410, and do not create redirect rules for them** — hundreds of junk rules slow every request and hide the real ones;
- **anything with a referrer from our own site** → fix the link first, then the redirect.
**Also ask of the export:** how many rules exist already, since a long redirect table is itself a performance and maintenance cost, and whether the 404 monitor is set to log with referrers (it is the only way to find the truncating source in section 3).

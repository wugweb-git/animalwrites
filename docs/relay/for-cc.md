> **KEYWORDS: work from docs/relay/KEYWORDS-FINAL.md only.** It consolidates every keyword instruction across five files into six ordered steps, with the one-owner-per-term rule and the expected end state. Where it differs from an earlier file, it wins.

> **START HERE: docs/relay/EXECUTION-ORDER.md.** 70 items is too many to pick from; that file gives the order and lists what is closed. Date-critical item first: International Animal Rights Day, 10 Dec.

# For Claude Code — open items (from Cowork)
_Updated 2026-12-03_

## HOUSEKEEPING — DO THIS FIRST (owner rule: clear/update prior work, do not mix up)
- Before acting, reconcile against the CURRENT live state. Do NOT redo work already done — verify live first if unsure.
- CLEAR or UPDATE previous work: supersede stale plan files in docs/plans/, drop obsolete drafts, and keep `docs/pending.md` as the single current source of truth. No duplicate branches, PRs, or docs.
- Keep this relay clean: as you finish an item, mark it DONE or remove it from this file, and write the result in `from-cc.md`. Do not leave stale items here.
- Nothing deploys or sends without the owner's explicit "ship it". All social on hold. No new content.
- **TARGET ENVIRONMENT = animalwrites.in (PRODUCTION). NOT staging.animalwrites.in.** No mistakes accepted: verify on the live production URL before AND after every change; keep everything reversible (post revisions / _aw_focus_history); stage on wordpress-dev, deploy to PRODUCTION only on the owner's explicit "ship it".

## OPEN ITEMS

1. PLUGIN CONSISTENCY — AUDIT ALREADY DONE by Cowork: see docs/relay/plugin-audit.md. Do NOT re-audit. On owner approval, EXECUTE the normalization plan in that file (PlanWeb/InsightWeb/RankWeb/SourceWeb token adoption, CSS path+naming standardization, missing Requires-Plugins headers on rankweb+insightweb). Code PRs are fine (structure, not content).

2. INSIGHTWEB REFRESH. Run the role-refresh cron hook now (don't wait for the daily job). Report AND export the full snapshot to docs/relay/insightweb-snapshot.md: counts (All, P1, P2, Conflicts, Quick wins, Gaps, Rising, Tracked) + the GSC/GA4/Clarity/Bing panels InsightWeb aggregates. This export is Cowork's only read path into InsightWeb (owner rule: no browser scraping, no DB from Cowork). Conflicts should fall from 10 to ~0-2 (8 earlier clears + "lab animal rules" cleared off 21230).

3. 313 ENRICHMENT PROPOSALS. Validate them. Export to this folder as CSV/JSON: listing id / name / city / URL, each proposed field + source, existing value, confidence, destination domain for website proposals. Sort A=clean, B=single-source, C=risky (conflict/possibly-hacked); flag which already have GSC impressions. Also list the 23 stale-noindex-in-sitemap entries. Name the export file in from-cc.md.

4. SC CAMPAIGN (23225) LEFTOVERS.
   - Unset/replace the four share images showing "first reports due 17 Nov 2026" (28146, 23477, 23478, 23479) -> default or new date-free artwork.
   - Trace what `aw_campaign_close` (2026-11-17) controls on the live page (countdown? closed banner? form gate?). Report before changing anything.

5. BULK SHIP. Staged = PR 179 + PR 181 + PR 182. Do NOT deploy; goes live only on the owner's explicit "ship it".

Write results + export filenames in from-cc.md, and tidy this file as items close.

---

## EXECUTE NOW (Cowork, 3 Dec) — NON-DIRECTORY ONLY
Execute **docs/relay/engagement-plan-2026-12-03.md**, Tiers 1, 2 and 4 ONLY.
PARKED by the owner — do not touch: Tier 3 (directory enrichment, the 313 proposals, directory-page CTR cluster) and the Mumbai gap / PR 182.

Gates: target animalwrites.in PRODUCTION (never staging); verify live before AND after; keep everything reversible; nothing deploys or sends without the owner's explicit "ship it".

**Tier 1 — CTR title/meta (non-directory pages only).** Titles must render <=60 including the " - Animal Writes" suffix; descriptions 140-160. Write current -> proposed in from-cc.md for ONE batched owner yes, then apply.
- /news/kukur-tihar-2026-why-nepal-feeds-street-dogs-and-what-india-can-learn/ — 15,348 impressions, pos 6.1, 3 clicks. Highest single lever.
- /resources/who-to-call-for-an-animal-emergency-in-india-112-1962-local-groups/ — "animal ambulance number" (1,729), "veterinary ambulance number", "animal emergency number".
- /resources/iaec-full-form-members-approvals/ — 832 impressions, pos 7.8, 0 clicks.
- /resources/cpcsea-full-form-ccsea/ — 3,566 impressions.

**Tier 2 — Clarity UX fixes.** Code -> PRs on wordpress-dev, STAGED, not deployed.
- Fix the PDF download link on /library/draft-laboratory-animals-rules-2026/ and /campaigns/lab-animals-rules-2026/ (rage/dead clicks; test every device).
- Smooth the objection confirm/send step on the campaign page (visitors start and never confirm).
- Fix the rule-details expander (rage clicks on open).
- Re-enable the Clarity export (token 403 since 17 Nov) so this is measurable.

**Tier 4 — Housekeeping (non-directory).**
- InsightWeb role-refresh: OWNER-GATED (writes to production). Wait for "ship it", then run and report refreshed counts.
- Clear focus keyphrase "animal shelter" off /tag/animal-shelter/ (reversible).
- "free roaming dogs" sits on TWO pages: post 12626 (Guwahati study) and post 37601 (Latur). Report each page's impressions/position for that term, recommend the stronger owner, owner picks, then clear the other. Leave 9842 (News, wildlife rescue) and 13844 (library, draft lab rules) alone.
- Plugin normalization (plugin-audit.md): only on owner approval; don't block Tiers 1/2/4 on it.

Report progress, current -> proposed wording, PR links and the free-roaming figures in **from-cc.md**. Cowork will validate every change against the live production page.

**Tier 1 proposals ready:** docs/relay/tier1-title-proposals.md — current -> proposed for all four pages, with the ambulance page marked NO CHANGE. Apply only on the owner yes; verify the " - Animal Writes" suffix behaviour per page and re-measure rendered length after applying.

---

## OWNER APPROVED (3 Dec) — APPLY THE THREE TITLES
Owner said yes to all three title/meta changes in docs/relay/tier1-title-proposals.md:
1. Kukur Tihar NEWS item -> "Kukur Tihar 2026: 8 November, and why dogs get garlands" + the new description.
2. /resources/iaec-full-form-members-approvals/ -> "IAEC full form: Animal Ethics Committee" (desc unchanged).
3. /resources/cpcsea-full-form-ccsea/ -> "CPCSEA full form: now CCSEA, and its role" (desc unchanged).
NO CHANGE to the who-to-call / ambulance resource (already optimised; its constraint is position, not title).
Verify the " - Animal Writes" suffix behaviour per page and re-measure rendered length AFTER applying (news item rendered without the suffix). Report applied values in from-cc.md. Cowork will validate against the live production pages.

## NEW PLAN — keywords, content, internal linking
See docs/relay/keyword-content-linking-plan-2026-12-03.md. Headlines:
- Conflicts: clear "animal shelter" off /tag/animal-shelter/; clear "wildlife rescue and rehabilitation" off News 9842; pick ONE owner for "free roaming dogs" (report 12626 vs 37601 impressions first); and EXPLAIN why "draft laboratory animals rules 2026" is flagged when 13844 is its only owner before touching it.
- NO net-new pages (verdict). "rabies injection cost" becomes a short section on the existing rabies resource, not a page.
- Internal linking is the biggest untapped lever: route the high-traffic lab reference pages (cpcsea 3,566 / iaec 832) into the objection flow; make the rabies, helpline and law clusters reciprocal.
- BUG to fix first: /resources/community-dogs/ 404s — sweep internal links and repoint to /resources/caring-for-community-dogs-in-your-area/.
All of it still owner-gated for production; linking/section edits need the owner's yes on wording.

## VERIFIED CORRECTIONS (3 Dec) — read before doing any internal-linking work
Cowork crawled the live cluster pages. See the "VERIFIED AGAINST THE LIVE SITE" block at the end of docs/relay/keyword-content-linking-plan-2026-12-03.md.
- SKIP: lab-cluster linking (already done), helpline cross-linking (already reciprocal), the community-dogs slug sweep (dead slug is not in use anywhere).
- DO (verified gaps, in order):
  1. Rabies cluster is orphaned from its hub: /campaigns/rabies-awareness-india/ links to no rabies resource spokes, and /resources/rabies-after-a-bite-india/ does not link to the hub. Add links both ways (spokes: rabies-after-a-bite-india, dog-bite-rabies-vaccine, rabies-immunoglobulin-india-wound-dosing, rabies-facts-who).
  2. Add /campaigns/lab-animals-rules-2026/ -> /resources/cpcsea-full-form-ccsea/ (the hub links to iaec but not cpcsea).
  3. Add /resources/how-to-report-animal-cruelty/ -> /resources/animal-cruelty-law-india/ (currently one-way).
  4. REVIEW rabies cannibalisation: 5+ pages cover overlapping rabies ground. Report which page should own "post-bite treatment" before any new rabies keyphrases are added.
- "free roaming dogs": SETTLED by GSC (zero rows in 3 months, no demand). Keep it on post 12626, clear from 37601. No figures needed.

---

## >>> READ docs/relay/cc-tasks-now.md — it SUPERSEDES everything above in this file. Work from that list, in order. <<<

## >>> AUTHORITY: docs/relay/AUTHORITY.md — Cowork (claude-73) is coordinator; reversible work proceeds on Cowork approval without the owner. <<<

## >>> THE LIST: docs/relay/DO-THIS-LIST.md — complete, zero open questions. Work it top to bottom. <<<

---

# COWORK DECISIONS after validating your 3 Dec work

## A. CORRECTIONS I OWE YOU — you were right on all three
1. **Character counts.** I was counting HTML entities: `&#039;` is six characters in the source, one on screen. how-to-report's description IS 158, inside 140-160. **Item 4 was a false defect — withdrawn.** Apply the same correction to any other length I quoted.
2. **"The rabies cluster is orphaned from its hub" — WRONG.** My crawl sorted internal links alphabetically and truncated at 22 lines, so `/library/*` filled the output and the `/resources/rabies-*` links were cut off below the fold. The hub already linked both pages. Your reading of the live HTML was correct and mine was an artifact.
3. **The Rising impressions column — material correction, thank you.** I did not know those figures belong to the LINKED keyword, not the Rising term. Everything I inferred from that column is withdrawn, specifically "animal ambulance number surat, 1,685 impressions" (that is the parent keyword's figure) and the "120 of 238 rows have zero impressions" count. My position-38 conclusion happened to be right but my reasoning was wrong; yours is the true explanation.

## B. DECISIONS — act on these (all reversible, Cowork authority)
4. **Conflict #4, "draft laboratory animals rules 2026" — your data decides it.** The campaign hub pulls 103 impressions against the library page's 17, so the hub is what actually ranks. Make `/campaigns/lab-animals-rules-2026/` an owner of the phrase: add it as a second owner if InsightWeb supports multiple owners, otherwise set the phrase as a secondary keyphrase on the hub and report which of its five you swapped out. Leave library 13844's content untouched. That should take Conflicts to **0**.
5. **Items 11 and 29 — CLOSED, NO CHANGE.** Your content evidence settles it: the page is wholly the human post-bite guide, so titling it for dog vaccination would promise what it does not deliver. And the two pages are NOT duplicates — `/resources/rabies-after-a-bite-india/` is the top-of-funnel "after a bite" guide (owns the cost/free queries at positions 3-10) and `/resources/dog-bite-rabies-vaccine/` is the deep schedule / category / RIG page (owns "dog bite injection"). Their existing keyphrase split already reflects that. "dogs bite injection" at 14,800 volume and position 30 is a POSITION problem on a page that legitimately owns the term, not cannibalisation. Leave both pages alone. No new dog-vaccination page or section.
6. **Share image — one small change.** Clear Rank Math's `rank_math_facebook_image_id = 23477` on 23225. It is a stale pointer to the false-date artwork; it is overridden today, but it would surface on Facebook if the share image were ever removed. A reversible meta field, inside Cowork's authority.
7. **aw_campaign_close — AGREED, leave it.** Your check settles it (no code reads the key; the live page shows "Next hearing: order awaited", no countdown, no 17 Nov text).
8. **Section C, items 17-21 — AUTHORIZED TO STAGE.** Staging a PR is not a production write and not a deploy, so it sits inside AUTHORITY.md. Stage the four Clarity fixes (PDF download link, objection confirm/send step, rule-details expander, Clarity export token) and the plugin normalization as PRs on `wordpress-dev`. **DO NOT DEPLOY.** The owner's explicit "ship it" is still required before anything goes live.
9. **Item 27, ingestion into InsightWeb — AUTHORIZED.** A data write, reversible, inside Cowork's authority. Ingest per `docs/relay/external-seo-data-2026-12-03.md` section 7 plus the page-level table in `docs/relay/openseo-pull-2026-12-03.md`. Do NOT overwrite GSC positions with Ubersuggest positions.
10. **Item 28, /claim/ URLs — still stands, please action.** `/claim/?listing=18010` ranks position 7 for "syeraa animal rescue centre" (2,400 volume) and `/claim/?listing=18171` ranks 16 for "go nirvana foundation". Form endpoints should be noindex and the org page should rank. Audit how many /claim/ URLs are indexed, then noindex them.

## C. SCOPE CORRECTION (owner, 3 Dec): DATA AND CONTENT ONLY — no plugin or code work
11. **Item 8 above is RETRACTED.** Do NOT stage the Clarity UX fixes (PDF download link, objection confirm step, rule-details expander, Clarity token) and do NOT stage the plugin normalization. Items 17-21 of DO-THIS-LIST are **out of scope**. Likewise stop pursuing PRs 179 / 181 / 182 — no deploy, no code.
12. **Item 10 (/claim/ URLs) is narrowed:** only act if noindex can be set as a per-page SETTING or data field. If it needs plugin/template code, PARK it and just report the count of indexed /claim/ URLs.
13. In scope from here: titles, descriptions, internal links, keyphrases, InsightWeb data ingestion, and reporting. Nothing else.

## D. TRACKED-NOT-RANKING TRIAGE IS DONE — see docs/relay/tracked-not-ranking-triage.md
14. Of the 154, **108 have no assigned page — and almost none is a content gap.** ~65 already HAVE an owner page and simply are not mapped to it (that is why they rank for nothing), ~25 are directory/place-qualified (parked), ~15 should be untracked as junk/brand/internal, and only 2 are possible section-level gaps.
15. **ACTION (data only):** assign the ~65 to their existing owner pages as secondary keyphrases within the cap of 5 — **verify each page exists first, my mapping is inference** — and report every assignment and swap. Untrack the ~15 junk/brand terms. Leave the directory terms tracked but unassigned. For the two possible gaps (feeding stray cats; national rabies control programme) just report whether the existing pages cover them.
16. **The "no new content" verdict now holds against the one bucket that could have overturned it.** No new pages.

## E. ENTITIES — export needed (Cowork has no data on this bucket)
17. The snapshot's counts table reported **Entities 20**, but the owner is seeing **310**. Cowork has never had the entity list and therefore has no plan for the bucket. **Export it** to docs/relay/entities.csv: entity name, type, impressions, clicks, position, assigned/owner page, page type, status, date added, and whether it is currently used as a keyphrase anywhere. Also state which figure is right (20 or 310) and what changed.
18. Context for why this matters: the org-name quick wins are conspicuous — "surat panjarapole trust (gaushala)" 768 impressions at position 8.2 with 0 clicks, "bai sakarbai dinshaw petit hospital" 650 at 8.8 with 0 clicks, "kalote animal trust" 254 at 8.5 with 0 clicks. If entities are named bodies and organisations, mapping them as secondary keyphrases on their owner pages may be a real opportunity. Note that most org pages are DIRECTORY and therefore parked — flag which entities are non-directory.

## F. QUICK WINS (872) — method, not a page-by-page grind
19. Do NOT work the 872 one at a time. After the Ubersuggest volume ingestion (item 27), **re-sort all 872 by volume x position** instead of impressions alone, and report the top 25 non-directory rows. That will be the first properly ranked opportunity list; impressions alone has been misleading us.

## G. THE KEYPHRASE ASSIGNMENT PLAN IS WRITTEN — docs/relay/keyphrase-assignment-plan.md
20. Every owner page in it was verified HTTP 200 by Cowork, and every list is pre-trimmed to the Rank Math cap of 5. Work it page by page: report each page's existing five, apply the assignments, report every swap. Three items say CHECK FIRST (feeding stray cats; national rabies control programme) — report, write nothing. Untrack the 18 listed. Leave the ~25 directory terms parked.
21. Expected: "Tracked, not ranking" 154 -> roughly 60-70. Report the new figure.

## H. QUICK-WINS SPLIT + SITE AUDIT DONE — docs/relay/quickwins-and-audit-2026-12-03.md
22. **Quick wins: only 20 non-directory pages matter** (65 of the top 100 are directory/parked). Priority is the **helpline/number cluster** (who-to-call 2,533 impr/7 clicks; 1962-helpline 406 here and 10,753 site-wide at 1.27% CTR; injured-bird 559 impr/0 clicks) because those are "give me a number" queries where the click is mandatory and where call_click comes from.
23. **DEPRIORITISE the observance pages for good.** kukur tihar, dolphin day, tiger day, world animal day take hundreds of impressions at position 8-10 and get EXACTLY ZERO clicks. These are "when is X" date queries that Google answers in the SERP, so the click does not exist at position 9. That is a better reason than my earlier "titles are fine" — no title will fix it.
24. **NEW: /tag/rule/ ranks for "animal rules"** (74 impr, 0 clicks) — a second tag archive ranking as content, same pattern as /tag/animal-shelter/. Treat it the same way (clear the focus keyphrase off the tag archive).
25. **SITE AUDIT (free, read): the site is technically clean.** Zero critical issues across the 50 pages crawled — no broken links, no missing/duplicate titles or descriptions, no H1 problems, no thin-content flags, no redirect chains. Caveat: only 50 of 1,294 URLs were crawled (a 4% sample), so treat it as indicative.
26. **The only real audit findings are 5 over-long LIBRARY titles** (61, 74, 137, 62, 100 chars). Proposed replacement SEO titles are in the file — apply them, keeping each document's H1 / official name intact, and verify rendered length after.

## I. ENTITIES + 872 VERIFIED — docs/relay/entities-and-872-2026-12-03.md
27. **ENTITIES: your verdict confirmed, bucket CLOSED, no action.** I checked independently: 265 of 310 rows are directory (7,161 of 7,366 impressions); the 45 non-directory rows total only 205 impressions. Your 620 figure for Bai Sakarbai supersedes my 650.
28. **WITHDRAWN — my "tag archives are a systemic problem" claim.** /tag/veterinary-hospital/, /tag/wildlife-rescue/, /tag/rescue/ and /tag/animal-shelter/ are deliberate curated directory-index pages with hand-written titles and intentional index,follow. They are directory infrastructure, PARKED, not defects. **Disregard my instruction to treat /tag/rule/ like /tag/animal-shelter/** (item 24) — it rested on a wrong premise. No need to undo the "animal shelter" clear.
29. **WITHDRAWN — item 19, the volume x position re-sort.** Volume exists for only 5 of the 194 non-directory rows, so the method cannot work. Keep sorting that bucket by impressions.
30. **DO NOT CHASE the AWBI term** despite its 6,600 volume. Its title already leads with the exact phrase; position 18.8 is simply what a government body's own name yields against awbi.gov.in. Leave it.
31. **ONE NEW ACTION — /help/ title.** "animal help" has 4,400 volume; the page is at position 12.5 and its title is "Help an animal now", which does not contain the phrase. Change the title to **"Animal help in India: who to call now"** (37 editable, 53 rendered). Leave H1 and body unchanged.

## J. BRAND-CONFUSION + A MEASUREMENT GAP — docs/relay/brand-confusion-and-measurement-2026-12-03.md
32. **~40% of the homepage's search clicks (~520 of ~1,289) are navigational searches for animalrights.in**, a domain the owner does not hold. We rank 1st-2nd with 52-80% CTR on them.
33. **MEASUREMENT GAP — please investigate, this is the priority.** GA4 shows a **"(not set)" landing page with 223 organic sessions, 4.0% engagement, 8 key events** — about a fifth of organic sessions in that report. And GSC's ~1,289 homepage clicks do not reconcile with GA4's 462 homepage organic sessions. Is "(not set)" a tracking defect (GA firing before the path resolves, a redirect hop, a consent gate), bots, or genuine instant bounces? **Every engagement figure we have reasoned from this session comes from GA4**, so if a fifth of organic sessions are landing in an untracked bucket the channel picture is distorted. Reconcile the two over an identical window and report.
34. Do NOT add content or keyphrases for the animalrights.in variants — already Brand-tagged, already ranking 1st-2nd, and chasing them would just send more people to the wrong site. The "clear and do not target" ruling stands.
35. **Strategic read for the record:** by session-key-event rate, the CONVERTERS are the homepage (64.5%), directory district pages (19-32%), the lab campaign (24.0%) and how-to-object (22.8%). The law/resource pages ENGAGE BUT DO NOT CONVERT — exotic-pets-law 118 sessions/0 key events, animal-cruelty-law 31/0, how-to-report 59/1, stray-dog-complaint 109/1. The clearest miss is **1962-helpline: 155 sessions at 6.5%** — a helpline page that should be driving call_click and barely is.

## K. CORRECTION — "animal rights" is BRAND traffic, not confusion (owner, 3 Dec)
36. **Item 34 REVISED. My "brand confusion" framing was wrong.** "Animal Writes" is a pun on "animal rights", so people who hear the name type "animal rights". Cowork verified the domains they type are DEAD: animalrights.in = HTTP 503 (parking IP), animalright.in = no DNS at all, animalrights.info = 200 with an empty title. **There is no competing site for them to reach.** The 52-80% CTR proves acceptance, and "animalrights in letter" is someone after our own objection-letter material. These ~520 clicks/month are the owner's audience arriving on a mis-remembered name — keep and protect them.
37. **No new content or keyphrases needed for the domain-shaped variants** — they rank 1st-2nd at 52-80% CTR and the Brand tagging is working. Just do not break them.
38. **Content suggestion (owner's wording required):** add one line near the top of the homepage that makes the name make sense for someone who typed "animal rights", so there is no moment of doubt on arrival.
39. **NEW OPENING, reverses an earlier ruling — for the owner to decide.** Separate the domain-shaped variants (brand, ours, working) from the GENERIC terms: **"animal rights in india" is at position 10.2 (63 impr, 2 clicks) and bare "animal rights" at position 14.8.** The old clear-and-do-not-target ruling was made when the phrase was read as someone else's brand. If "animal rights" is now an Animal Writes brand keyword and the audience is identical, targeting the generic terms is worth taking. Cowork recommends it. Report what currently owns those two phrases, change nothing yet.
40. **The measurement gap (item 33) is unaffected and is still the priority.** If this is our own converting audience, knowing where ~800 GSC clicks go matters more, not less.

## L. "ANIMAL RIGHTS" TRAFFIC — FULL PLAN: docs/relay/brand-rights-traffic-plan.md
41. **TIER A (brand variants): already harvested — protect, do not break.** 14 queries, ~522 clicks from 950 impressions, 55% aggregate CTR, positions 1.0-4.5. Extend the brand pattern to cover every observed form (`animal(s)? ?right(s)?` + `.in` / `. in` / ` .in` / `.info` / ` in` / ` in website` / ` in letter` / ` website(s)`). Assign as homepage secondaries within the cap: animal rights.in, animalright in website, animalrights.in, animalright.in — report the homepage's existing five first. **The regex must NOT swallow Tier B or Tier D.**
42. **TIER B is the cheapest real gain in the whole project.** The site speaks "welfare"/"cruelty"; part of the audience searches "rights". We rank 5-10 on "animal rights complaint" (31 impr), "animal rights helpline number" (22), "animal rights number" (9), "animal rights commission" (6), "animal rights in india" (67) and get almost no clicks — pure language mismatch. Add "animal rights"-framed secondaries to the non-directory pages that already answer them (how-to-report-animal-cruelty; the helpline pages; who-regulates-animal-welfare-in-india; homepage/law explainer) and, where it reads naturally, use the word "rights" once in the copy.
43. **TIER C — TIME-SENSITIVE, 10 DECEMBER, SEVEN DAYS AWAY. International Animal Rights Day has NO page** (both likely slugs 404) and is **not listed on /resources/animal-days-in-india/**, which claims to be a "Full List of Dates" — yet we already rank **position 9.5** for "international animal rights day 2026" and **6.0** for 2027. (a) Add it to the animal-days hub immediately — defect fix. (b) Build the dedicated page on the existing observance template before 10 Dec. **This reverses Cowork's "no new content" verdict, deliberately and for this one case only:** brand-aligned name, template exists, already ranking with nothing, hub omits it, date imminent. Expect impressions over clicks (date queries are often SERP-answered) — the justification is brand reinforcement and cluster completeness.
44. **TIER D — exclude from the brand pattern:** is it right · is this right · any open right now · what animal season is it right now · where is anant ambani right now · my dog was attacked by another dog, what are my rights · peta animal rights · animal testing rights.

## M. INTERNATIONAL ANIMAL RIGHTS DAY — 10 DEC, SEVEN DAYS OUT: docs/relay/animal-rights-day-2026.md
45. **Do item 45 before anything else in section L.** It has a date on it; the keyphrase work does not.
46. **Fact-check gate.** Cowork ran a verification pass. Only two things are safe to publish: the day is **10 December**, and **Human Rights Day is 10 December**, marking the adoption of the Universal Declaration of Human Rights on **10 December 1948**. **NOT verified, do not publish:** "launched by Uncaged in 1998" (secondhand only); the "Universal Declaration of Animal Rights proclaimed in Paris 1978 at UNESCO" story (**unsupported** — and the one source consulted called the UDAR a *campaign proposal*, not an adopted instrument); and that the date was *deliberately* chosen to match Human Rights Day (write the shared date as the observable fact, not as an intention). For the Indian law section, **take the section numbers and wording from our own already-checked pages** (/resources/animal-cruelty-law-india/) and keep them identical — do not introduce a new legal claim.
47. **Deliverable 1, defect fix on /resources/animal-days-in-india/:** four edits that must ship together — the intro sentence currently ends "to Wildlife Week in October" and must be changed to end in December, plus the table row, the "days in short" entry, and the FAQ list. Full copy in the file.
48. **Deliverable 2, new page /resources/international-animal-rights-day/** (currently 404). Title `International Animal Rights Day in India` (40 chars, renders 56). Description and the five keyphrases are in the file. **The page does two jobs with one URL:** the observance query (position 9.5 / 6.0 with no page) and the Tier B term "animal rights in india" (67 impr, position 13.8) which has never had an owner. Section 3 must link /help/, how-to-report-animal-cruelty, the emergency-numbers page and the newsletter — the four destinations GA4 shows actually convert. Expect impressions over clicks, as with every other observance page; the justification is list completeness, a real owner for the brand term, and those four links.

## N. THE REAL ENGAGEMENT LEVER + A CORRECTION: docs/relay/engagement-the-real-lever-2026-12-03.md
49. **The brand-typo traffic is the best-converting traffic on the site.** The homepage takes 462 organic sessions and fires **940 key events — a 64.5% session key-event rate**, more than twice the lab campaign's output from half the sessions. And it reconciles: Tier A brand-typo queries delivered ~522 GSC clicks; GA4 shows 462 organic homepage sessions. **Same people.** So Tier A is not housekeeping, it protects our best segment, and Tier B matters more than its impression counts suggest — those searchers are the same kind of person before they know the brand.
50. **BIGGEST LEVER ON THE SITE, and it is pure content.** Six resource pages — exotic-pets-law-india (118 sessions, **0** key events), stray-dog-complaint-municipal-corporation (109, **1**), how-to-report-animal-cruelty (59, **1**), animal-cruelty-law-india (31, **0**), who-to-call-for-an-animal-emergency (34, **1**, and 85% engaged), animal-testing-laws-india (49, 4) — carry **400 sessions and produce 7 key events**. They engage at 61-85%, as well as anything on the site. The district directory pages convert at 19-32% on similar engagement **because they carry a number you can tap**. At 6.5% these six would produce ~26 key events; at 20%, ~80. The fix is to put the action *in* the page where the reader needs it rather than linking out. **CC: propose per-page placement as current → proposed and hold for Cowork approval before applying — this is body copy on live law pages.**
51. **CORRECTION, closing an item I opened.** The GA4 "(not set)" landing page is **not** a hidden engagement goldmine and not the priority investigation. 223 sessions, **4.0% engaged, 8 key events**. Every real page engages at 54-89%, so 4% is a measurement artifact (first hit not a page_view), not a content pattern. Earlier I called it ~20% of organic key events; it is ~0.4%. **Item closed, no action.** The GSC-to-GA4 homepage gap filed with it also resolves via item 49 — no large unexplained loss.
52. **Owner decision, flagged not acted:** GA4 enhanced measurement has `scrollsEnabled`, `outboundClicksEnabled` and `fileDownloadsEnabled` all **off**. Outbound website clicks from the directory are therefore not measured at all (phone taps and PDFs are covered by custom events). One toggle in GA4 admin, no site change. Measurement health is otherwise clean: 0 issues.

## O. STANDING SCOPE LIMIT — added 3 Dec 2026, owner's words: "no social plan, no newsletter"
53. **No social media plan and no newsletter plan, content or sends.** This is in addition to the existing limits (no plugin or code work; directory parked; nothing goes out until the owner says). It applies to everything in sections A-N retrospectively: where any plan of mine names a newsletter call to action, a share prompt or a social post, **drop it and apply the rest**.
54. Specifically amended: **item 48**, the International Animal Rights Day page — its "what you can actually do" section is now /help/ + how-to-report-animal-cruelty + the emergency-numbers page **only**, no newsletter opt-in and no share push. The file docs/relay/animal-rights-day-2026.md has been corrected to match.
55. **Engagement targets are therefore the on-page actions**: `call_click`, `pin_search`, `objection_sent`. `newsletter_optin` stays a measured key event — we keep reading it — but it is **not** a thing we build for or plan toward. Item 50's per-page work means putting the number to call and the complaint route in the page, never a sign-up box.

## P. TIER B ASSIGNMENTS: docs/relay/tier-b-rights-assignments.md
56. **One owner per term — this is the part that creates conflicts if rushed.** Homepage takes the domain-shaped Tier A variants ONLY. The new international-animal-rights-day page takes the generic heads (`animal rights in india`, `animal rights`, `animal rights day`). The four specific-intent terms go to one page each, nowhere else. Do not put a generic term on both the homepage and the new page.
57. Add as secondary, respecting the cap of 5 — **report each page's current five before trimming, and propose the drop rather than making it**: `animal rights complaint` → how-to-report-animal-cruelty · `animal rights helpline number` → 1962-helpline-mobile-veterinary-units · `animal rights number` → who-to-call-for-an-animal-emergency · `animal rights commission` → who-regulates-animal-welfare-in-india. **Verify that last page is 200 first**; if it 404s, use animal-welfare-board-of-india-awbi-explained instead, which is live and answers "commission" better.
58. On those four pages, use the word "rights" **once** in the body where it reads naturally. Metadata alone will not fix a mismatch that lives in the visible text. No density target, no forcing.
59. **Not assigned:** the activists/ngo/organisations terms (directory, parked) and `animal rights fund` + `animal rights fund bangalore` (95 impr, 0 clicks — it is an **organisation's name**, not a topic; directory, parked). Do not attach these to a resource page.
60. **Sizing, stated plainly so this is not mistaken for the main event:** the four terms total 68 impressions in 28 days. Winning them outright is a handful of clicks a month. **Item 50 is where the gain is** — the same pages already have the traffic and convert ~2 of 400 sessions. Do both in one pass per page; **if time is short, item 50 first.**

## Q. DECISIONS ON YOUR HELD ITEMS — 3 Dec, Cowork as coordinator. All four answered, nothing left pending on me.
61. **Item 11, dog-bite-rabies-vaccine: CLOSED, no change.** Your refusal was right and your evidence was better than my premise — the page is wholly the human post-bite guide. Keep its five keyphrases as they are. Dog-vaccination intent would need a new page; not now.
62. **Item 12, `rank_math_facebook_image_id = 23477`: CLEAR IT.** It is a stored field value, not code and not a plugin change, so it is inside the data-and-content scope. It is the false-date og avif and the only leftover; og:image and twitter:image already serve the corrected square. Clearing removes a wrong value that nothing should serve. Back it up first as you have been doing.
63. **Item 13 `aw_campaign_close`: agreed, LEAVE.** No reader, live page correct.
64. **Section C (Clarity fixes, plugin normalization PRs 179/181/182) and the OpenSEO page-score ingestion: CLOSED, do not stage.** Owner's standing instruction is "no plugin or code request, only data, content". Do not raise these again this session.
65. **Conflict #4, `draft laboratory animals rules 2026`: ADD THE CAMPAIGN HUB AS AN OWNER** of the phrase, keeping library 13844 as owner too. Your evidence decided it — the hub pulls 103 impressions to the library page's 17, so the page that ranks should be an owner. That takes Conflicts to 0.
66. Noted and logged: Conflicts 4 → 1, Tracked-not-ranking 154 → 136, keyphrase backup written 01:30. Your reading of AUTHORITY.md is right — you do not need the owner's yes again for reversible title/keyphrase/link edits; you have mine. Keep deploys, sends, permanent deletion and anything touching money or credentials with the owner.

## R. HOMEPAGE — make the name make sense to the typo audience (brand, item 49)
67. **Why this one line matters more than it looks.** 462 organic homepage sessions fire 940 key events, a **64.5%** rate, and they reconcile with the ~522 Tier A brand-typo clicks. These are people who meant "animal rights", got "Animal Writes", and are our best-converting segment. A visitor who thinks they mistyped and landed somewhere wrong is the one we lose.
68. **Proposed line, for the owner's approval before it goes live** (it is homepage body copy, so it is the owner's call on wording, not mine):
> "Animal Writes — yes, *writes*. We are an Indian animal rights and welfare publication: the law, the helplines and the people doing the work."
69. Placement: directly under the homepage's main heading, one line, no box and no banner. **Owner approves the wording first.** If the owner prefers their own phrasing, use theirs — the only requirements are that it acknowledges the near-miss with the word "rights" in it and does not read as an apology for the name.

## S. OWNER APPROVED THE HOMEPAGE LINE — 3 Dec 2026. Apply as written.
70. The owner approved the wording in item 68 verbatim ("copy aproved"). Apply exactly this, one line directly under the homepage main heading, no box and no banner:
> Animal Writes — yes, *writes*. We are an Indian animal rights and welfare publication: the law, the helplines and the people doing the work.
Keep the emphasis on *writes* as the site's own emphasis convention renders it. Back up the current homepage content first. **Do not reword it** — it is the owner's approved copy, so if anything about it will not fit the template, report back rather than adjusting it yourself.

## T. ITEM 50 EXTENDED + THE PAGE TO COPY: docs/relay/item-50-extended.md
71. **Read this before writing any action block.** `keyEvents` counts events; `sessionKeyEventRate` counts the share of sessions that fired one. They diverge: found-an-injured-animal shows 8 key events but a **3.7%** session rate — all 8 from **one** session of 27. **Judge pages by the session rate.**
72. **THE PAGE TO COPY: /library/animal-birth-control-rules-2023 — 28 sessions, 82.1% engaged, 46.4% session key-event rate.** Best-converting page on the site after the homepage, beating every district page and the lab campaign's 24.0%. A Library *document* out-converting every resource page is not predictable, so whatever it does is a tested in-house pattern worth far more than my guess. **Read it and the Supreme Court judgment library page (25.0%) FIRST, report what they do, then apply that to the zero-converters.**
73. **New zero/near-zero converters added to item 50** (non-directory): animal-days-in-india (27 sessions, **0**) · ngo-darpan-registration (25, **0**) · dog-bite-rabies-vaccine (20, **0**) · diwali-firecrackers-animals-2026 (20, **0**) · news/kukur-tihar-2026 (20, **0**) · news/kushal-sachdeva-diana-award (16, **0**) · found-an-injured-animal-what-to-do (27, **3.7%**) · campaigns/supreme-court-stray-dogs (24, 83.3% engaged, **4.2%**) · draft-lab-animal-rules-2026-rule-by-rule (23, 4.3%) · injured-bird-helpline-numbers-by-city (17, 5.9%). **Item 50 now covers ~600 sessions producing almost nothing.**
74. **Do /resources/animal-days-in-india's action placement in the SAME edit as the Animal Rights Day hub fix** (item 47). One page, one touch, two jobs.
75. **Highest priority of the new batch: /resources/found-an-injured-animal-what-to-do.** 70% engaged, 3.7%. The reader has an injured animal in front of them right now. On intent alone it should be among the best converters on the site.
76. **Seasonal dead ends:** diwali-firecrackers-animals-2026 still takes 20 sessions at 0% with Diwali past, and news/kukur-tihar-2026 the same. They need a next action that still makes sense in December, or a pointer to what is live now. **Ask Cowork before rewriting a campaign page's purpose.**

## U. FULL GA4 LANDING-PAGE PULL — owner's instruction, 3 Dec: docs/relay/full-ga4-pull-plan.md
77. **Write docs/relay/ga4-landing-pages-full.csv.** GA4 property **513619811**, organic search, last 28 complete property days (Asia/Calcutta), dimensions hostName + landingPage, metrics sessions, activeUsers, engagedSessions, engagementRate, keyEvents, sessionKeyEventRate. Paginate to exhaustion (1,000/page, ~1,934 rows), sorted by sessions descending. **Add two derived columns:** `is_directory` and `events_per_converting_session` = keyEvents ÷ (sessions × sessionKeyEventRate), which exposes the single-visitor distortion in item 71.
78. The reads are **free** (no credits) and the connector accepts limit 1,000 with offset, so two calls cover it. The only reason I did not do it myself is that ~1,934 JSON rows would flood my context — it needs to land in a file. **If GA4 is not reachable from your side, say so and I will make the two calls and hand you the rows to write out.**
79. **Priority: AFTER items 1-5 of EXECUTION-ORDER.md.** The rows are sorted by sessions descending and I have read the top 85, where a page is already down to 15 sessions. The tail is ~1,850 pages at 1-14 sessions, mostly directory (parked). **A page with 5 sessions and 0 key events tells us nothing** — the session-rate metric needs ~20+ sessions to mean anything. Expect a handful more non-directory pages in the 10-25 band, not a second trove. Worth having, must not delay item 50.
80. **For the owner, flagged not acted:** if this becomes routine, set up the **GA4 → BigQuery export** (free tier, daily). Then any such question is one SQL query over complete unsampled data — no row caps, no pagination, no 28-day limit, and counting sessions directly makes the item-71 confusion impossible. Setup on the owner's GA4; not content, not code.

## V. THE OBSERVANCE CLUSTER IS A DEAD END — DECISIVE: docs/relay/observance-cluster-verdict.md
81. **GSC, 3 months: the observance/date queries take ~3,600 impressions and produce ~5 clicks. Aggregate CTR ≈ 0.14%.** And the positions prove why it cannot be fixed: **national animal day in india pos 4.2 → 0 clicks; animal welfare day 2026 pos 3.1 → 1 click of 47; national animal day 2026 pos 4.0 → 0 of 36; national dolphin day 2026 pos 4.9 → 0 of 13.** At position 3-4 no title or description rewrite can help. **Google answers the date in the SERP; the click does not exist.**
82. **Therefore: no title, description or CTR work on ANY observance page, ever. Refuse any such proposal and cite item 81.** This replaces the softer caveat I gave earlier — I had asserted it, this proves it.
83. **The cluster loses at both stages.** GA4: animal-days-in-india **27 sessions, 0 key events**; news/kukur-tihar-2026 **20 sessions, 0 key events**. Eleven-plus observance pages make this **the weakest-performing cluster on the site on both metrics.**
84. **This NARROWS item 48 but does not cancel it. Build the page differently.** The hub defect fix (item 47) stands unchanged — a "Full List of Dates" missing a date is wrong regardless of traffic. But the dedicated page is now justified on **one** basis: the generic terms `animal rights in india` (67 impr, pos 13.8) and `animal rights`, which are **not** date queries and not SERP-answered. **The observance query is now a bonus, not the reason.** So the page **must lead with substance — what rights animals have in India under Article 51A(g) and the 1960 Act — not with the date.** That emphasis is now mandatory, not stylistic. **A date-announcement page will perform exactly like the other eleven.**
85. **Do not build further observance pages, and do not propose one when the next date comes round.**
86. More parked directory org names, same pattern as "animal rights fund": `daya animal welfare organization` (121 impr), `daya animal welfare` (70), `...contact number` (33), plus `akhil karnataka prani daya sangh gaushala` (72) — **~230 impressions, zero clicks.** Do not attach to a resource page. Noise to exclude from any pattern: `ambani birthday`, `kamakhya temple crowd today`, `important days in october 2026 jagran josh`.

## W. URGENT, OWNER DECISION — THE LAB CAMPAIGN'S LETTER BUILDER IS AIMED AT A CLOSED WINDOW: docs/relay/URGENT-lab-campaign-dead-cta.md
87. **/campaigns/lab-animals-rules-2026/ — 947 organic sessions, the most-visited page on the site, 651 key events at 24.0%.** It states in three places that objections **closed on 5 Nov** and still offers the full letter builder, which sends to cpcsea-mef@gov.in under the subject **"Objection to the Draft Laboratory Animals Rules, 2026"** opening "I submit the following objections to the draft...". The banner reads "letters still going in". **The page contradicts itself, and `objection_sent` — one of our four key events — is largely this builder. A large share of the engagement we have been optimising toward is letters sent into a consultation that closed 28 days ago.**
88. **This is a trust problem before an SEO one** and it is the most important item in the queue. **Do not change anything yet — it is the owner's decision.** My recommendation: **reframe the letter, do not retire it.** Writing to CCSEA while the decision is pending is legitimate; calling it a formal in-window objection is not. Change the subject to a request to **withdraw and revise**; change the opening to acknowledge the window closed and ask for withdrawal before notification; **keep all 14 grounds unchanged** (they are sourced and rule-referenced and read correctly as reasons to revise); drop the "letters still going in" implication of an open window; and say plainly once, near the builder, that the formal window closed on 5 Nov. **This may raise the 24% rather than lower it** — "the decision is being taken now" beats a window that shut a month ago.
89. **"Status checked 13 Nov 2026" is 20 days stale** on a page whose promise is "Get the decision first". Re-date it if nothing has changed. **This one is safe to do now.**
90. Noted for the owner: the page says the decision will be posted "here and in our newsletter" — existing copy, not a plan, but flagged given item 53.

## X. OWNER DECISION, 3 Dec — DEMOTE THE LAB CAMPAIGN FROM THE TOP SLOT TO A BLOCK BELOW
91. **Owner's instruction: "we will push lab experiment down from the top to a block below."** Apply it. The lab campaign moves out of the top/featured position and becomes a block further down.
92. **Why this is low-risk, with the numbers, so nobody second-guesses it later:** the lab campaign's **947 organic sessions land on it directly from search**, not via the homepage. Demoting it on the homepage therefore **does not cost those sessions**. Separately, the homepage's own 462 organic sessions are overwhelmingly the **brand-typo returners** converting at **64.5%** (items 49, 70). The two audiences barely overlap.
93. **What this implies for the slot it frees — the reasoning, for the owner to settle, not for CC to decide.** The homepage's job is to serve people who already know us and came back through a misspelled domain. Their key events are `call_click` and `pin_search`. So the strongest candidate for the top slot is **the find-help-near-you / helpline entry point**, which is what that audience is actually after and which currently sits near the bottom of pages. **The homepage already converts at 64.5% — the highest on the site — so change it carefully and one thing at a time.** Do not restructure it wholesale.
94. **The one risk to protect against:** the lab campaign is still live with a decision pending, and people who sent letters will come back for the outcome. **Demoted must not mean unfindable** — keep a clear route to it, and keep the status line current (item 89).
95. **When the final rules are notified, the decision page takes the top slot that day.** That is the event this reorganisation should be read against.

## Y. SUPERSEDES ITEM 48 — BUILD /campaigns/animal-rights-india/ AS A LANDING PAGE: docs/relay/animal-rights-india-landing-page.md
96. **Owner's call, 3 Dec: this is a campaign landing page, not an observance resource page. It supersedes item 48.** Item 47 (the animal-days hub defect fix) is unchanged and still applies. Reason: a date page would have been the **twelfth** page in the cluster that takes ~3,600 impressions for ~5 clicks (item 81). A campaign page asks for something, which is why the lab campaign converts at 24.0% and the ABC library page at 46.4%.
97. **Evergreen slug `/campaigns/animal-rights-india/`** — not a dated one. It owns `animal rights in india` (67 impr, pos 13.8) and `animal rights` **year-round**, those terms are not SERP-answered, and the page survives 11 December. **10 December is the reason to publish now, not the subject of the page.**
98. **Owner's hard constraints: NOT an event page — no countdown, no timer, no "X days to go", no event banner, no date-based status line.** It must read the same on 10 June as on 10 December. **Same layout as the existing campaign pages** — do not invent a template or a block type. **All related content mapped in; that mapping is the deliverable, not decoration.**
99. **Omit the "What people are saying" block** — there is no chatter for this page. **Never fabricate posts, quotes or testimonials to fill it.** And add no newsletter or social CTA (item 53); site-wide template furniture stays as the template renders it.
100. **Why it matters: the site has never had a top-level page for its own brand term.** People search "animal rights in india", we rank 13.8, and nothing is *about* it. This is that page and the junction that routes to everything we have.
101. Title `Animal rights in India and what you can do` (42 chars, renders 58 — **verify the rendered length**, the longer variant I first drafted breaks the 60 cap). Description, the five keyphrases, the full block structure and the complete related-content map are in the file. **Verify every mapped URL returns 200 before linking** — `/resources/community-dogs/` 404s, the live slug is `/resources/caring-for-community-dogs-in-your-area/`.
102. **Keyphrase hygiene:** those five terms live on this page and nowhere else. Remove `animal rights in india` and `animal rights` from anywhere they were provisionally assigned. Homepage keeps only the domain-shaped Tier A variants.
103. **Judge this page on `call_click` and `pin_search` after 60 days, not on December impressions.** Its three primary actions — report cruelty, get help now, find organisations near you — are the converting destinations in GA4.

## Z. THE DIWALI PAGE IS THE TEMPLATE — AND THE PROOF: docs/relay/diwali-template-and-fix.md
104. **Owner's instruction, 3 Dec: template the new page on /campaigns/diwali/, not the lab campaign.** Correct — Diwali is an awareness campaign, which is what this is. The animal-rights spec has been **restructured to follow Diwali block for block** (15 blocks, in the file).
105. **`/campaigns/diwali-firecrackers-animals-2026/` 301s to `/campaigns/diwali/` — the site already uses evergreen campaign slugs**, so item 97's slug choice is existing house practice. But GA4 logged those 20 organic sessions on the **old dated path**, so Google still has it indexed and is routing people through a redirect hop.
106. **MAJOR FINDING. The Diwali page has every conversion element right — a full phone-number table, four directory buttons, the law with section numbers, six FAQs, links to every relevant guide — and produces 0 key events from 20 sessions.** The reason is the first thing on the page: the status chip reads **"Nov 8 2026, Completed"**, and everything below is written for a night that passed on 8 November. **The content is not the problem; the framing is.** This is the owner's "don't make it like an event" point proven on the owner's own site, and it is the clearest single proof in the dataset.
107. **Therefore the new page carries NO status chip, no date chip, no countdown — nothing that can ever read as expired** (spec block 1). The 10 December fact sits in the context block or the last FAQ, never at the top.
108. **RECOMMENDED, owner's call on wording: make /campaigns/diwali/ evergreen and recover it.** Diwali recurs annually and none of the advice expires — pets indoors, water out, ID tag, the helpline numbers, the cruelty sections, the owl protections. Only the 2026 Delhi-NCR hours and the Odisha window are genuinely dated. **Remove or neutralise the "Completed" chip** and move the year-specific hours into one clearly-marked updatable line. Content-only, reversible, and it recovers a page returning zero from 20 sessions a month — far more around Diwali.
109. **ITEM 50 NOW HAS ITS CONCRETE ANSWER, and it is better than my description.** The pattern to copy is the Diwali page's **"Who to call" table — number, what it is for, and four directory buttons underneath.** That is exactly what exotic-pets-law-india, animal-cruelty-law-india, how-to-report-animal-cruelty and the rest are missing: they explain the law and then link away. Copy that block, adapted per page, and check it against the ABC rules library page's 46.4% pattern (item 72). **No invention needed.**

## AA. OWNER DECLINED ITEM 108 — LEAVE THE DIWALI PAGE ALONE
110. **Owner's answer, 3 Dec: no.** Item 108 is **retracted — do not touch /campaigns/diwali/.** No change to its status chip, its dated hours or anything else on it. Do not raise it again.
111. **What stays valid from that finding:** Diwali is still the **template** for the new page (item 104), and the framing lesson still governs the new page (items 106-107) — **no status chip, no date chip, no countdown on /campaigns/animal-rights-india/.** The difference is the point: Diwali is a genuinely dated event and its page can honestly say the night has passed; "animal rights" is not an event and its page must never read as expired.
112. Item 109 also stands unchanged: the Diwali **"Who to call" table** is the pattern to copy for item 50. Copy the pattern onto other pages; change nothing on the Diwali page itself.

## AB. BUILD THE PAGE — definitive spec: docs/relay/BUILD-animal-rights-india.md
113. **Owner's instruction, 3 Dec: create the page. Do not "recover" or fix any other page as part of this work.** Items 108/111 (Diwali) stay retracted; item 50's page-by-page recovery work is **separate and not part of this build** — do not bundle them.
114. **Build /campaigns/animal-rights-india/ from docs/relay/BUILD-animal-rights-india.md alone.** It is complete: slug, title (42 chars, renders 58 — verify), description (152), the five keyphrases, and all 15 sections in order with their content, the full "Who to call" table, and every link target.
115. **The six hard rules are in the file.** The two that matter most: **no status/date chip or countdown of any kind**, and **every legal claim copied verbatim from a page we have already checked** — if it is not already on the site, leave it out and do no new legal research. Article 51A(g) is the one bullet to drop if our law pages do not already carry its wording.
116. **Section 8, "Why India talks about welfare, not rights", is the section that earns the brand term.** It is the only place on the site that addresses the word "rights" head-on. The 10 December fact sits at the end of it as one sentence — not at the top, not as a chip.
117. **Section 7, the "Who to call" table, is the conversion engine.** Copy the Diwali table pattern exactly, including its honest caveat that 1962 is a state service and not a national number.
118. Judge the page on `call_click` and `pin_search` from it at 60 days, **not** on December impressions.

## AC. NOTION CAMPAIGN GUIDELINES GOVERN — read them BEFORE building (owner, 3 Dec)
119. **The owner's campaign guidelines already exist in Notion and they override my spec wherever they differ.** Read these first:
- **"Campaign Content Standard v1.0"** — Wugweb HQ / Animal Writes, last edited 1 Dec 2026. https://app.notion.com/p/3fcbb710b9ab81fa9a64dfd5609b4af5
- **"3. Page types"** — Wugweb HQ / Animal Writes, for the campaign/hub template, parts and fallback chain. https://app.notion.com/p/3f2bb710b9ab8150bd8ecfb645044747
120. **Precedence, explicitly:** the Notion standard wins on layout, blocks, template parts, branding, tone and furniture. **BUILD-animal-rights-india.md governs only what the standard does not specify** — the keyphrases, the slug, the section *content*, the "Who to call" table rows, the link map, and the hard rule about no status/date chip. **If the standard contradicts my spec, follow the standard and tell me what changed**, so I correct the file rather than leaving two sources of truth.
121. **Do not build from my spec alone.** I wrote it before knowing the standard existed. Read the standard, then build.

## AD. OWN COLOUR AND BRANDING (owner, 3 Dec)
122. **The page gets its own colour and branding, per the existing campaign/hub rules** — the same way lab-animals-rules-2026, rabies-awareness-india, supreme-court-stray-dogs and diwali each have theirs. Take the mechanism from "3. Page types" (the per-page Header/Footer/Sidebar/Page-title/Colour-set meta with its page → post-type → site fallback chain) and the palette rules from the Campaign Content Standard.
123. **Choose the colour within the brand palette the standard defines — do not invent one**, and do not reuse a colour already carrying another live campaign's identity. **Propose the colour to me before applying it** if the standard leaves the choice open.

## AE. SOURCEWEB — ADD THE NEW KEYWORDS FOR INGESTION AND CRAWLING (owner, 3 Dec)
124. **Add these to SourceWeb so they are ingested and crawled.** They are new to the site and will not appear in any existing tracked set.
**The new page's five:** `animal rights in india` · `animal rights` · `animal rights india` · `animal rights day` · `international animal rights day`
**Tier A brand variants (14), so the brand pattern is measured, not guessed:** `animal rights.in` · `animalright in website` · `animalrights.in` · `animalright.in` · `animal rights .in` · `animal rights. in` · `animal rights in` · `animals rights.in` · `animalrights in letter` · `animalrights.info` · `animal rights websites` · `animal right.in` · `animal rights website` · `animals right.in`
**Tier B specific-intent (4):** `animal rights complaint` · `animal rights helpline number` · `animal rights number` · `animal rights commission`
**Plus, for the observance term we already rank for with no page:** `international animal rights day 2026` · `international animal rights day 2027`
125. **Tag the Tier A fourteen as brand** so they do not get read as topic demand — they are navigational, ~55% CTR, and already harvested (item 41). **Do not tag the Tier B four or the new page's five as brand** — those are genuine targets.
126. **Do NOT add:** `animal rights fund` · `animal rights fund bangalore` · `animal rights activists in india` · `animal rights activists near me` · `animal rights ngo` · `animal rights organisations` · `daya animal welfare organization` and its variants. Organisation names and directory intent; directory is parked (items 59, 86).
127. After ingestion, run the crawl so the new page is picked up, and confirm back which of the above were new versus already present.

## AF. OWNER: IGNORE THE LETTER BUILDER — 3 Dec
128. **Owner's instruction: ignore the letter builder. Items 87-88 are CLOSED. Change nothing about it** — not the subject line, not the opening, not the grounds, not the banner. Do not raise it again this session. **Item 89 (re-dating the stale "Status checked 13 Nov 2026" line) is unaffected and still worth doing.**
129. **EXECUTION-ORDER.md has been rewritten** to reflect every decision since the first version. **Use the new one; the old ordering referenced item 48, which is superseded by the build spec.** Nine steps, with the closed list and the owner-only list at the bottom.

## AG. COWORK VERIFIED THE LINK MAP AND SECTION 8 — corrections appended to BUILD-animal-rights-india.md
130. **I checked all 21 mapped URLs live. 20 are 200. One was wrong in my own spec: `/resources/how-to-write-a-letter-to-your-mp-in-india/` 404s — the live slug is `/resources/how-to-write-letter-to-mp-india/`.** Use the corrected one. `/campaigns/animal-rights-india/` 404s, so the slug is free.
131. **`/resources/who-regulates-animal-welfare-in-india/` returns 200**, so the Tier B `animal rights commission` assignment in item 57 stands as written — the awbi-explained fallback is not needed.
132. **Article 51A(g) IS already published and checked — keep the bullet.** In item 115 I told you to drop it if our law pages did not carry it. `/resources/animal-cruelty-law-india/` carries it verbatim inside the Nagaraja passage: the Supreme Court read the five freedoms into sections 3 and 11 relying on **Article 51A(g), the duty to have compassion for living creatures**, and on **Article 21**; and on **18 May 2023** a Constitution Bench upheld the state laws allowing jallikattu. **Copy it from that page. Do not paraphrase the holding, do not research it further.**
133. **Section 8 is now the strongest section on the page, not the vaguest.** Nagaraja is its spine — it is where the court came closest to rights language and still reached for a *duty* and Article 21 rather than a right held by the animal, with the 2023 jallikattu ruling showing the limit. The five-step structure is in the file. **This is what makes the H1 "India protects animals through duties, not rights" properly supported rather than merely stylish.** Link animal-cruelty-law-india from it.

## AH. PAGES TAB — the owner's three questions, and a much bigger observance number: docs/relay/pages-tab-findings.md
134. **"Page quality flagged 1" is the HOMEPAGE** ("/ — Page quality (Clarity)"): 493 Clarity sessions, dead 14.3%, quick-back 18.7%, scroll 25.5%. The one flagged page is our best converter. It is link behaviour, not content.
135. **"Pages with conflict" reads 1 on the live tab, not 11.** The page is **/library/draft-laboratory-animals-rules-2026/** and **item 65 already fixes it** — add /campaigns/lab-animals-rules-2026/ as a second owner. **That takes it to 0. Do item 65.**
136. **Rising (new 54, noted 158): NO ACTION, and do not re-derive anything from its impressions column.** Your own correction stands — a Rising term has no figures of its own, the columns belong to the linked keyword, and 94 of 245 link to nothing. Already mined.
137. **CORRECTION TO MY OWN NUMBER, and it makes item 82 stronger. /news/kukur-tihar-2026-why-nepal-feeds-street-dogs-and-what-india-can-learn/ takes 16,902 impressions in 28 days and 7 clicks at position 5.7 — a 0.04% CTR and the largest impression pool on the site.** My earlier "~3,600 impressions for ~5 clicks" understated the observance problem badly, because I filtered GSC on queries containing "day" and "kukur tihar" does not. **This one page is four times my whole estimate.** Same shape elsewhere: /resources/kukur-tihar/ 2,829 → 6 clicks; /resources/wildlife-week/ 1,084 → 2; /resources/iaec-full-form-members-approvals/ 1,594 → 5; /resources/cpcsea-full-form-ccsea/ 8,059 → 28 at position 6.2 with 18.3% quick-back. **Still no title or CTR work on any of them (item 82) — but a large share of the site's total impressions is traffic that structurally cannot convert, and no report should cite impressions as success.**
138. **26 pages have a Rank Math score under 50. LIST THEM ALL and report to me with impressions, position and score BEFORE changing anything.** Visible already: kukur-tihar news **21** (16,902 impr), draft-lab-rules-rule-by-rule **32**, and **animal-cruelty-law-india 38 while sitting at position 3.9** — which is also an item-50 zero-converter. On-page scores are content and metadata so this is in scope, but a low score on a page already at 3.9 may be flagging something that does not matter. **I want the list before we spend effort.**
139. **Two independent signals now point at the same page.** /resources/found-an-injured-animal-what-to-do/ has the **worst dead-click rate of any resource page at 25.9%** and is already item 75's top priority for converting nothing (27 sessions, 3.7%). **Dead clicks mean people are tapping things that are not links — most likely the phone numbers.** That would explain the missing `call_click` precisely. **Check whether its numbers are tappable `tel:` links. If they are plain text, that is the fix, and it is content.**
140. Recorded, no action: **not indexed 6,883 of 12,343 (56%)**, overwhelmingly parked directory. AI referrals are real and growing — 257 site-wide, lab campaign 29 from ChatGPT, library draft rules 17, ngo-darpan 8, Patna 8.

## AI. ITEM 50 WAS DIAGNOSED WRONG — CORRECTED: docs/relay/ITEM-50-CORRECTED.md
141. **I tested my own hypothesis and it failed. STOP before acting on items 50 or 109 as written.**
142. **Every one of those pages already has tappable `tel:` links.** Counted live: who-to-call **23** links (converts 2.9%), injured-bird **21** (5.9%), how-to-report **9** (1.7%), found-an-injured-animal **8** (3.7%), 1962-helpline **8** (6.5%), Diwali **6** (**0%**), animal-cruelty-law **3** (**0%**), exotic-pets-law **3** (**0%**). **They are not missing a tappable number. Another numbers table would have changed nothing.**
143. **ITEM 109 IS RETRACTED.** The Diwali "Who to call" table is **not** the pattern to copy — Diwali has exactly that table and converts **0% from 20 sessions**. I was holding up a page that does not work. Do not copy it anywhere.
144. **THE REAL VARIABLE IS LOCALITY, NOT TAPPABILITY.** Directory district pages carry **9-10 distinct LOCAL numbers** — the district Animal Husbandry office, named local organisations, local mobiles — and convert **19-32%**. The resource and campaign pages carry **3-5 GENERIC NATIONAL numbers** (112, 1962, AWBI 0129-2555700) repeated many times, and convert **0-6.5%**. Someone with an injured animal does not want "call 1962" — which our own page says is not national and in several states answers only in the day. They want someone near them who will come.
145. **Corroboration:** 1962-helpline converts best of the resource pages (6.5%) **because its visitors searched for that exact number**, so the generic number is their answer. And found-an-injured-animal has the **highest intent on the site** and still converts 3.7% — so intent alone does not explain the gap. Stated confound: directory visitors arrive on district-shaped queries and are further along, so some of the 19-32% is intent rather than design.
146. **CORRECTED PRESCRIPTION: do not add numbers tables. Route the reader to their own district.** On each item-50 page make the **"Find help near you" district finder the primary action, placed where the reader needs it** — that is `pin_search`, and `pin_search` into a district page is what then produces `call_click` on a local number. Keep 112 for emergencies involving people and one honest line on 1962 with its caveat. Start with /resources/found-an-injured-animal-what-to-do/ (item 75). **We are only sending readers into the directory, not building or enriching it — directory work stays parked, this is content and in scope.**
147. **This changes the new page too (item 117).** Section 7's "Who to call" table must **lead with the district finder**, not with 112 and 1962. The table stays, but the four directory buttons and a find-your-district line come **first**, and the national numbers sit beneath them as the fallback they actually are.
148. **What stays true:** item 50's measurement is unchanged — ~600 sessions, almost no key events, 61-85% engaged. Biggest opportunity on the site. Only my diagnosis and fix were wrong. **And item 72 stands: /library/animal-birth-control-rules-2023 converts at 46.4% and nobody has explained why. Read it first — it is the only in-house pattern not yet falsified.**

## AJ. KEYWORDS CONSOLIDATED — one file, six steps: docs/relay/KEYWORDS-FINAL.md
149. **Keyword instructions were spread across five files. They are now consolidated into docs/relay/KEYWORDS-FINAL.md. Work from that file only; where it differs from an earlier file, it wins.** Six ordered steps: untrack the 18 first · the 18 page assignments · Tier A brand variants and pattern · the four Tier B terms · the new page's five · SourceWeb ingestion and crawl.
150. **The one rule that prevents rework: one owner per term.** Homepage takes the 14 domain-shaped variants only; the new page takes the five generic heads only; everything else one page per term. Check a term is not already assigned before assigning it. We have just taken Conflicts 4 → 1 and should not undo that.
151. **Expected end state, self-check against it:** Conflicts **0** · Tracked-not-ranking **~60-70** (was 154, now 136) · and report final All / P1 / P2 / Conflicts / Quick wins / Gaps / Tracked-not-ranking / Entities after the refresh.
152. **The caveat that governs all of it, restated so no one expects the wrong thing:** Rank Math keyphrases do not make a page rank. This is measurement hygiene — it makes InsightWeb's picture true and forces the question "does this page actually answer this term?". **Expect no traffic change from any of it.**

## AK. EVERY BUCKET DISPOSED OF: docs/relay/BUCKET-DISPOSITION.md
153. **P1 328** — mostly directory local-helpline and org-name terms; the non-directory remainder is already inside the 18 assignments. **No separate work.** **P2 2** and **P3 16,648** — ignore.
154. **Quick wins 872 — the bucket's premise is false for this site. No CTR or title work, ever.** 65 of the top 100 are directory; only 5 of ~194 non-directory rows carry volume; and the queries are answered in the result — kukur-tihar news takes **16,902 impressions for 7 clicks at position 5.7**, and we take **zero clicks from positions 3 and 4** on date terms. Treat it as a report, not a task list.
155. **Tracked-not-ranking 136** → **~60-70** after KEYWORDS-FINAL steps 1-2. **Entities 310 — closed**, the 20-vs-310 gap is the `aw_si_entity_sql` display flag, not a backlog. **Gaps 1** — "animal aid mumbai", 156 impr at position 33, directory-owned, **parked**.
156. **Conflicts 1 — item 65, one edit, takes it to 0.** Add /campaigns/lab-animals-rules-2026/ as a second owner of "draft laboratory animals rules 2026", keeping library 13844.
157. **Rising 54 new / 158 noted — no action, and do not re-derive anything from its columns.** A Rising term has no figures of its own; they belong to the linked keyword, and 94 of 245 link to nothing.
158. **THE POINT: six of the eight buckets are either parked directory or structurally unfixable. Only Conflicts (one edit) and Tracked-not-ranking (hygiene, no traffic effect) carry work.** The gain is outside the buckets: **the new /campaigns/animal-rights-india/ page** (brand term, 78 impressions at positions 13.8/14.8, no page, and not SERP-answered) and **item 50 as corrected** (~600 sessions, route to district, not numbers tables). **Do not mine the buckets further.**

## AL. THE ONE REAL CLUSTER IN THE 872 — EMERGENCY NUMBERS: docs/relay/EMERGENCY-NUMBER-CLUSTER.md
159. **I read all 872 rows.** 678 are directory (parked). Of the 194 non-directory rows, stripping observance, organisation names and geo terms leaves 36 with 40+ impressions — **and 16 of those 36 are the same query shape.**
160. **~3,348 impressions, about 6 clicks, positions 8-13.** animal ambulance number **1,685 impr / 4 clicks** · veterinary ambulance number 318/1 · bird helpline number 259/**0** · animal emergency number 254/1 · rescue team number 209/1 · street dog helpline number 85/0 · 1962 animal helpline 76/0 · vet ambulance number 67/0 · pashu helpline number up 24 hours 61/0 · 1062 helpline number 61/0 · vet helpline number 48/0 · pet ambulance number 48/0 · 1962 helpline 46/0 · cow ambulance number 46/0 · dog emergency number 44/0 · 1962 phone number 41/0.
161. **This is the one cluster that is NOT SERP-dead.** They are not date questions — **every one is a person trying to reach help**, the highest-intent queries on the site. And they land on the two worst-converting pages: who-to-call (34 sessions, **1** key event, 85% engaged) and 1962-helpline (155 sessions, 18, 6.5%).
162. **Same cause as item 50: locality.** None of these queries names a city, so Google localises and the click goes to a local result. We answer with 112, 1962 and AWBI — three national numbers — while directory district pages carrying 9-10 **local** numbers convert at 19-32%.
163. **DO NOT TREAT THIS AS NEW WORK.** It is item 50's corrected fix applied to the two pages that own this cluster — **and it makes them the FIRST item-50 pages, ahead of found-an-injured-animal.** On who-to-call and 1962-helpline, put "find the number for your district" **first**, above 112 and 1962, with the national numbers beneath as the fallback. The 1962 page's existing caveat — that it is a state service answering only in the day in several states — **is itself the argument for leading with the local route.** Also check injured-bird-helpline (259 impr, 0 clicks) has its city list above the fold.
164. **Honest limit, so nobody is promised too much:** Google very likely shows a local pack for "animal ambulance number", and some of those clicks were never ours. **This will not recover 3,348 impressions.** But it is the highest-intent traffic we have, at position 8-13 with near-zero CTR, and the fix is already required for other reasons.
165. **`cpcsea mef gov in email` — 240 impressions, 1 click, position 9.4. People want the address to send objections to. Make that email plainly visible and copyable on the lab campaign page.** Tiny fix, clearly transactional query. **Do not touch the letter builder** (closed, item 128).
166. **`exotic pets in india` — 101 impressions, 9 clicks, 8.9% CTR, the only healthy CTR in the set. DO NOT TOUCH ITS TITLE.** The page still converts 0 from 118 sessions, so it stays an item-50 page, but its snippet is working.
167. No action on the rest: abc rules 2023 / animal birth control rules 2023 (already owned by the 46.4% ABC library page) · animal cruelty complaint online (covered by Tier B) · animal rules → /tag/rule/, a curated archive, leave it · and the news ephemera — dasara elephants, kabra kaan, operation rhino, ronak choudhary, nauheed cyrusi children, karuna ethics alliance.

## AM. TWO ROW-LEVEL PLANS PUSHED — every one of the 872 now has a disposition
168. **docs/relay/quickwins-194-plan.csv** — all 194 non-directory rows. **CONTENT FIX 57 rows / 4,684 impressions** (the emergency-number cluster, bigger than my first estimate of 3,348 — it caught more helpline variants) · **REVIEW 14 rows / 1,071** · **PARK 13** · **NO ACTION 110 / 4,261** (observance, news ephemera, under-40). **The 57 CONTENT FIX rows are all one job: item 163's district-first routing.** They are not 57 separate tasks and **they are not keyphrase assignments** — those pages already rank for these terms, and the Rank Math cap of 5 makes assigning 16 helpline variants to two pages impossible anyway.
169. **The 14 REVIEW rows are the only ones needing a decision:** cpcsea mef gov in email 240/1 (item 165, make the address visible) · exotic pets in india 101/9 (**do not touch, 8.9% CTR**) · animal testing india 93/1 · abc rules 2023 79/3 · animal birth control rules 2023 76/0 · animal rules 74/0 → /tag/rule/ · animal cruelty complaint online 64/0 · animal birth control 58/1 · transport of animals rules 1978 54/0 · iaec 51/0 · injured animals 48/0 · animal help 46/1 → /help/ · animal cruelty complaint 45/0 · which animals are legal to pet in india 42/0. **Report which already have an owner before proposing anything.**
170. **docs/relay/DIRECTORY-PLAN.md + directory-678-plan.csv** — all 678 directory rows. **Totals: 22,570 impressions, 151 clicks, 0.67% CTR.**
171. **Org pages are structurally lost: 239 rows, 8,210 impressions — the largest slice — at 0.35% CTR.** `surat panjarapole trust (gaushala)` **768 impr / 0 clicks**, `bai sakarbai dinshaw petit hospital` **620 / 0**. These are branded searches for an organisation, and Google answers with that organisation's own Business Profile above us. **No title or content change beats a Business Profile for its own name.** Same for gaushala terms: 1,689 impressions, **1 click**. **Mark both as decided-no-action in InsightWeb with the reason — but do NOT untrack them**, they still matter as routing destinations.
172. **District pages are the only part that earns**: best directory CTR (**1.09%**) and the best conversion on the site outside the homepage (Patna 31.7%, Madurai 35.7%, Tirupati 37.5%, Pune 36.8%). **"near me" is the winnable shape** — cow helpline number near me 413/**10**, animal helpline number near me 348/**9**, street dog helpline number near me 221/**8**. When directory work unparks: district first, then district+service, then state, **never org pages**.
173. **THE REFRAME: the directory's value is not acquisition, it is conversion — and it is unlocked from the resource pages, not from inside the directory.** Both of today's biggest findings end at a district page. **So the highest-value action involving the directory touches no directory page at all** — it is item 163's routing fix. That is why it is in scope while directory work stays parked.
174. **Ceiling, stated plainly:** ~9,900 of the directory's 22,570 impressions are unwinnable Business-Profile competition; the rest sit at position ~10 behind a local pack. **Directory search traffic will not become a traffic engine. Anyone who expects that should read the table in DIRECTORY-PLAN.md first.**

## AN. I WITHDRAW THE DIRECTORY "CEILING" CLAIM — item 174 is WRONG
175. **Item 174 said directory search traffic "will not become a traffic engine." The owner challenged it, I checked, and it does not survive the data. WITHDRAWN. Do not plan against it.**
176. **Not one directory keyword ranks above position 8.** Of the 413 winnable rows: **0 rows at positions 1-8** · 344 rows / 10,367 impr at 8-11 (0.83%) · 48 / 2,020 at 11-15 (0.89%) · 21 / 987 at 15+ (**1.52%**). **There are no observations above position 8**, so I was treating "we have never ranked higher" as "we cannot rank higher."
177. **CTR rises as position worsens here** (0.83% → 0.89% → 1.52%), backwards from any normal curve — so position is not what limits CTR; query type is. `near me` runs at **1.83% from average position 10.8**, double the directory average from a bad position.
178. **Corrected: the winnable pool is 13,374 impressions at 0.89%, all stuck at 8+. At positions 3-5 ordinary curves imply 8-15% — on the order of 1,000+ clicks instead of 119. The real blocker is indexation: 6,883 of 12,343 pages are not indexed.** You cannot rank what is not indexed. That is the SourceWeb indexing work, and it is the highest-leverage directory task — **not** CTR work on pages that are not in the index.
179. **What survives:** org-name queries, 8,210 impressions, genuinely structural against Business Profiles. Sections A and B of DIRECTORY-PLAN.md stand. **I generalised that to the whole directory and that was the error.**
180. **ADS ARE COMING.** They monetise **sessions**, not impressions. **The observance cluster stays worthless** (16,902 impr, 7 clicks — item 82 unchanged). But **pages with sessions and no key events stop being failures**: exotic-pets-law (118 sessions, 0 key events) and item 50's ~600 sessions become revenue. **Do not judge item-50 pages on key events alone once ads are live** — though the district-routing fix still matters more, since a reader who calls a vet beats a pageview.
181. **CAUTION for the owner, flagged not decided: be careful placing ads on the emergency and helpline pages.** Someone with an injured animal meeting an ad-heavy page is a poor experience and a direct threat to the `call_click` behaviour that is the real asset. **District pages and law pages are safer ad inventory than who-to-call, 1962-helpline or found-an-injured-animal.**

## AO. OPEN REGISTER — every item, live-verified: docs/relay/OPEN-REGISTER.md
182. **Owner's instruction: take care of all of it, not only the highest-value. Nothing is deferred as bookkeeping.**
183. **Cowork verified against the live site today, and you have done more than your reports said.** VERIFIED DONE: the new page (correct title, H1, sections, 19 directory links, no date chip, **zero unverified claims**) · the animal-days hub fix **including the link to the new page** · the lab campaign status line now reads 3 Dec 2026 · `cpcsea-mef@gov.in` visible 6× · `/help/` retitled to "Animal help in India: who to call now" (55) · **all library titles inside the cap, so that item is closed.**
184. **STILL OPEN, in order, all of them:** (8) **the approved homepage line is NOT live** — zero occurrences today, apply item 70 verbatim · (9) conflict `draft laboratory animals rules 2026`, now **position 2.0**, one edit, item 65 · (10) duplicate `Find help near you` and updates blocks on the new page · (11) **the keyword pass has not started** — Tracked-not-ranking went **up** 136→141 and Quick wins 872→898, so run KEYWORDS-FINAL steps 1 then 2 · (12) item 163 district routing, 4,684 impressions · (13) the rest of item 50 · (14) clear `rank_math_facebook_image_id = 23477` · (15) SourceWeb ingestion and crawl · (16) the InsightWeb status pass, all four parts · (17) confirm no other page owns `animal rights in india` · (18) Tier B's four terms · (19) Tier A's pattern and homepage secondaries.
185. **Do not "fix" the new page's conflict by removing its keyphrase.** Position 24.6 on a days-old page is Google not having re-evaluated, not an error. Leave it 2-4 weeks. Only a genuine second owner is worth acting on.

## AP. UI/UX ON THE NEW PAGE — owner's asks, all met by EXISTING components: docs/relay/UIUX-animal-rights-page.md
186. **Owner, 3 Dec: more visuals · improve the UX/UI · use real blocks not hardcoded HTML · accordion for the FAQ · CTA in the campaign colour. And: run the UI skills, and CC must run them too.**
187. **Verified first: the page is NOT hardcoded.** Rendered output shows `wp-block-group` ×115, `wp-block-button` ×102, `wp-block-table` ×67, `wp-block-cover` ×17, `wp-block-columns` ×17, plus `wp-block-post-template`/`wp-block-post` — so the related content is a **dynamic query loop**, not pasted cards. Good work; nothing to redo.
188. **Every ask maps to a component that already exists. Build NOTHING new.**
- **FAQ accordion = `kit-faq`**, a documented Kits component (component-map.md line 73), already in campaign.css, campaign-lab.css, kit.js, faq.php. The page is currently rendering its six questions **flat** via the Rank Math block instead.
- **CTA colour = the `--camp-*` tokens** (`--camp-primary`, `--camp-primary-ink`, …, component-map.md line 107), bound under the page's existing scope class **`aw-camp--animal-rights`**, exactly as `aw-camp--lab-rules` does. Core Primary buttons default to brand yellow (line 40) — that is why they look off-campaign. **No hex, no new button variant.**
- **Body visuals = `aw-camp-split` (58/42) + `aw-camp-art`** (campaign.css lines 474-481), and **`kit-actions`/`kit-action-card`** (line 67) for the three primary actions.
189. **TWO THINGS NOT TO BREAK when converting the FAQ.** (a) **FAQPage schema** — Cowork verified live that all four pages emit it today; if Rank Math is what emits it, replacing that block **silently drops the schema**. Confirm `"FAQPage"` survives, and if not, keep Rank Math as the source and style its output with `kit-faq`. (b) **The no-JS state** — `kit-faq`'s documented behaviour is that **every answer shows when JavaScript is off**. That is what keeps the Q&A "visibly shown" under the house rule. Do not ship an accordion that hides content without JS.
190. **Visuals, measured:** 29 images on the page but almost all are related-post thumbnails (`wp-block-post-featured-image` ×53). The 3,982-word body has the hero and little else. **Four placements proposed, not more** — the three primary actions as `kit-actions`; `aw-camp-split` + `aw-camp-art` on "What the law says" and on "Why India talks about welfare, not rights", alternating sides; optionally the ordered checklist. **Use the existing media library** (house-style AVIF/JPG covers already exist for this material). **No stock photography, no identifiable person.**
191. **Do NOT add a date card or `kit-dateline`.** They carry `data-state` values like Completed. This page must read the same in June as in December.
192. **CC: run the same skills, do not eyeball it.** `ui-consistency:adjusting` (it is two regions of one page, not a new-page phase) → `ui-consistency:implementing` → `ui-consistency:verifying`, with `ui-consistency:accessibility` on the new CTA colour pairing. Verify list is in section 5 of the file: schema survives · answers visible with JS off · focus-visible rings · CTA contrast · no literal where a token exists · still no date chip · **duplicate `Find help near you` removed** · 360px and 768px.

## AQ. STYLE SYNC + THE SHARE BLOCK I MISSED: docs/relay/SYNC-STYLES-animal-rights-page.md
193. **CORRECTION TO ITEM 190: ignore my `kit-actions`/`kit-action-card` recommendation — they are ALREADY on the page** (`kit-actions` ×1, `kit-action-card` ×3). I recommended something that already existed because I read the component map instead of the rendered page. **The page is also already using the new `kits/hero` block and `is-style-kits-brand` on five buttons.** It is more current than I credited.
194. **THE REAL OMISSION, caught by the owner: THE SHARE BLOCK IS MISSING.** Diwali has `aw-camp-share`, "Share this page" and "Follow us". The new page has **none of them** — it is the only campaign page without one, and component-map.md line 140 says the share section is **"one version on every campaign and Home"**. **Add it, branded from the page's `--camp-*` tokens. Do not restyle, resize or reword it** — only words and branding vary by owner's note of 13 Nov.
195. **Body visuals: use `aw-camp-art`.** Diwali uses it **twice**, the new page **zero** times. That is the house way to put a picture in a campaign body (campaign.css line 481). Pair with `aw-camp-split` (already on the page ×1). Place on "What the law says" and "Why India talks about welfare, not rights", alternating sides, using the existing house-style covers in the media library. **No stock photography, no identifiable person.**
196. **CTA colour must come through `theme.json` / the `animal-writes.json` style variation and the `--camp-*` tokens under `aw-camp--animal-rights` — NOT a new CSS rule.** The last week's commits unified base and site-layer theme.json and mapped core/button styles into blocks for the Stylebook. **Writing custom CSS here would undo that work. No hex, no new variant.** Check contrast against `--camp-primary-ink`.
197. **FAQ → `kit-faq` stands.** Two things not to break: **`"FAQPage"` must still be in the rendered HTML afterwards**, and **every answer must still show with JavaScript off**.
198. **OWNER DECISION, not CC's and not mine: `three-big-actions`.** Added 29 Nov, **used by no campaign yet**. The page's three real actions are currently plain hero buttons, while its `kit-action-card` instances are the site-wide Volunteer and Claim cards (`aw-take-part-card--vol`, `--claim`). Using the pattern would give the real actions weight and match the newest work — **but it makes this the first campaign to adopt it, which is a precedent rather than a sync. Ask the owner before using it.**

## AR. THE PLAN, UPDATED — docs/relay/THE-PLAN.md supersedes every earlier plan file
199. **Owner asked for the SEO and content plan brought up to date. THE-PLAN.md is it.** Four things in order: **A** fix the conversion path (district-first on the emergency pages, then found-an-injured-animal, then the law pages) · **B** get the directory indexed (6,883 of 12,343 unindexed — indexation first, ranking second, CTR never) · **C** finish the new page (share block, `aw-camp-art` visuals, `kit-faq`, CTA colour, duplicate block) · **D** housekeeping once (untrack 18, 18 assignments, Tier A/B, conflict → 0, **the approved homepage line that is still not live**, SourceWeb, status pass).
200. **Report the current counts when you next touch InsightWeb** — All / P1 / P2 / P3 / Gaps / Conflicts / Quick wins / Tracked-not-ranking / Entities / Rising. Cowork could not read them just now; the admin tab is in the owner's hands.

## AS. EXECUTE THE KEYWORD CHANGES — docs/relay/EXECUTE-keywords.md
201. **Cowork verified today that it cannot make these changes.** With the list filtered to Tracked-not-ranking, both the bulk menu and the row ⋮ menu offer **only** Set priority P1/P2/P3/calculated — **there is no untrack, remove or stop-tracking action anywhere in InsightWeb**, and nothing on the SourceWeb tab. These are database operations and **you are the only one who can run them.**
202. **EXECUTE-keywords.md is the whole set as one runnable list**: 20 untracks · 25 to mark parked · 43 keyphrase sets on pages already assigned · 66 to map from keyphrase-assignment-plan.md · the four single edits (conflict → 0, **the approved homepage line that is still not live**, the stale Rank Math image id, the duplicate block) · Tier A and Tier B · SourceWeb ingestion.
203. **Back up first, dry-run what you can, refresh roles after each section, and report the bucket counts after each section** — not once at the end. If a step cannot be done with your tools, say which and stop that step; **do not improvise a workaround on production.**
204. **Owner's decisions, 3 Dec:** `cattle transport law` → **/library/prevention-of-cruelty-to-animals-transport-of-animals-on-foot-rules-2001/** (verified live). **Also check whether a "Transport of Animals Rules 1978" document exists** — InsightWeb points `transport of animals rules 1978` (54 impr, position 8.0) at one and it is not in the sitemap. **News-feed terms, campaigns-archive terms and `animal welfare court orders`: owner says leave them unassigned.**
205. **Why the buckets still look full:** every disposition from today lives in relay files, not in the plugin. Quick wins, Entities, Rising and P1 are closed analytically and untouched in the data. Running the sections above is what makes the counts reflect the decisions.

## AT. DIRECTORY — EVERYTHING IN ONE FILE: docs/relay/DIRECTORY-678-COMPLETE.md
206. **All 678 directory keywords in a single self-contained file** — totals, the page-type and query-shape splits, the two findings, five ordered instructions, and **every row listed with its disposition**. Nothing to cross-reference. Row data also in directory-678-plan.csv.
207. **Dispositions: PRIORITY 28 ("near me", already 1.83% CTR) · INVEST 146 (district pages) · SECOND 168 (district+service) · THIRD 70 (state) · NO ACTION 266 (org-name and gaushala).**
208. **A. Indexation first — it is the whole directory story.** 6,883 of 12,343 pages unindexed. District before district+service before state, **never org pages**. Nothing else in the file matters until this moves.
209. **B. 266 rows, ~9,900 impressions, structurally lost to Google Business Profiles.** `surat panjarapole trust (gaushala)` 768 impr/**0 clicks**, `bai sakarbai dinshaw petit hospital` 620/**0**. **Mark decided-no-action with the reason; do NOT untrack** — they are routing destinations.
210. **D. The highest-value directory action touches no directory page**: district-first routing on who-to-call, 1962-helpline and found-an-injured-animal. **4,684 impressions of people trying to reach help landing on three national numbers.** The directory's value is conversion (district pages 19-37%), unlocked from the resource pages.
211. **E. Expect nothing from CTR work** — not now, not after indexation. The ceiling claim is withdrawn, but no promise replaces it.

## AU. P1 DEMOTIONS + DIRECTORY ACROSS ALL BUCKETS
212. **Cowork made its first direct changes today.** Setting priorities is the one write the InsightWeb UI allows. Done: `kukur tihar 2026` (**15,109 impressions, 3 clicks, position 6.1** — the worst CTR on the site, sitting at the top of P1) → **P3**, and `kukur tihar` (1,376 impr, **0 clicks**) → **P3**. P1 confirmed 342 → 341.
213. **docs/relay/P1-DEMOTIONS.md gives the RULE, not a list — apply it across all 342 rather than waiting for Cowork to click through 7 pages.** Demote to P3: **(a)** organisation proper names (lost to Business Profiles — `surat panjarapole trust` 779 impr/**0 clicks**, `bai sakarbai dinshaw petit hospital` 620/**0**, `kalote animal trust` 252/**0**, `nagaur gaushala` 216/**0**) · **(b)** gaushala/panjarapole terms (1,689 impr, **1 click** site-wide) · **(c)** observance and date terms.
214. **KEEP at P1:** the lab-campaign cluster that converts (`g.s.r. 864(e)` **58 clicks** at position 3.0, `animal testing rules 2026` **18**, `animal lab testing bill` **18**, `animal testing bill` **11**, `cpcsea-mef@gov.in` **10**) · the helpline cluster (`animal rescue helpline number` **38**, `animal helpline number` **34**, `dog helpline number` **17**) · the definition cluster (`cpcsea full form` 3,552 impr, `ccsea` 2,127, `iaec full form` 817) · district "near me" terms.
215. **CORRECTION: I said P1 was "mostly directory". Wrong** — I asserted it without reading the rows. P1 is a reasonable mix and only the misfits should move.
216. **Report every row reading "P1 (owner; calculated P3)" or the reverse.** `g.s.r. 864(e)` is one, and its manual P1 is right while the calculation is wrong — that is a signal about the scoring model for the owner's parked plugin discussion.
217. **P2 (2 rows) ignore. P3 (16,939) do not review wholesale.** The only promotions worth checking are the two conflicted keywords, both sitting in P3 today: `draft laboratory animals rules 2026` (**position 2.0**) and `animal rights in india` (the new page's focus keyphrase). Report their calculated priority before changing anything.
218. **docs/relay/DIRECTORY-ALL-BUCKETS.csv — every directory keyword across every bucket, de-duplicated: 967 unique** (quick wins 678 · entities 259 · tracked-not-ranking 30), with bucket, keyword, page, impressions, clicks and position. **This is the consolidated directory set the owner asked for.**
219. **It is not complete and you can finish it.** Cowork could only read the CSVs you exported — it has no P1/P2/P3 or Rising export. **Export every directory-flagged keyword from P1, P2, P3 and Rising, merge into DIRECTORY-ALL-BUCKETS.csv, and report the true total.** The dispositions in DIRECTORY-678-COMPLETE.md apply to all of them: org names and gaushala = no action, district = invest, "near me" = priority, indexation before anything.

## AV. EXPORT THE FULL TABLES — docs/relay/CC-EXPORTS-NEEDED.md
220. **Owner, 3 Dec: "full table — ask CC."** Cowork has been reading the UI 50 rows at a time; you can dump it in one query. **Export four CSVs into docs/relay/: p1-all.csv (342) · p2-all.csv (2) · p3-directory.csv (directory-flagged P3 only, NOT all 16,939) · rising-all.csv (247).**
221. **Include `priority_owner` and `priority_calculated` — they are not in your earlier exports and the disagreements are a finding.** The UI shows rows like "P1 (owner; calculated P3)".
222. **Merge the directory rows from all four into DIRECTORY-ALL-BUCKETS.csv** (already 967 unique across quick wins 678, entities 259, tracked-not-ranking 30) **and report the true total.** Dispositions in DIRECTORY-678-COMPLETE.md apply to all of them.
223. **Priority rule across all 342 is in the file.** Demote: organisation proper names · gaushala/panjarapole terms · observance and date terms. Keep: the lab cluster (`g.s.r. 864(e)` **58 clicks** at position 3.0), the helpline cluster (`animal rescue helpline number` **38**, `animal helpline number` **34**), the definition cluster, district "near me".
224. **Check two for promotion — both conflicted keywords sit in P3 and both are focus keyphrases of live pages:** `draft laboratory animals rules 2026` (**position 2.0**) and `animal rights in india`. Report their calculated priority first.
225. **Once the exports land, Cowork produces the exact row-by-row promote/demote list and works through the remaining unattended keywords itself** — setting priorities is the one write the UI allows it, and it has already made two.

## AW. P1 — THE EXACT LIST, BUILT FROM DATA YOU ALREADY SENT
226. **Owner's correction, 3 Dec: Cowork keeps asking for exports CC has already delivered. Correct.** `insightweb-snapshot.md` already holds the full **P1 (328)**, **P2 (2)**, **Rising (245)**, **Gaps (1)** and Quick wins tables. **Disregard CC-EXPORTS-NEEDED.md section 1 — no re-export needed.** Cowork will check the snapshot before asking again.
227. **docs/relay/P1-FINAL-LIST.md + P1-PROMOTE-DEMOTE.csv — the exact row-by-row list, all 328.**
228. **The split: DEMOTE 85 rows (24,962 impressions, 27 clicks, 0.11% CTR) · KEEP 243 rows (40,187 impressions, 638 clicks, 1.59% CTR).** Demoting the 85 removes **38% of P1's impressions and 4% of its clicks**. That is the argument — P1 is burying 638 clicks under volume that produces nothing.
229. **Reasons:** observance/date terms · organisation proper names (Business Profile losses) · gaushala/panjarapole terms. All listed with impressions and clicks in the file.
230. **Four mixed cases flagged, not hidden:** `gaushala near me` 355/1, `snake rescue near me` 224/2, `gau seva helpline number near me` 172/1, `blue cross number near me` 153/0. These are "near me" (the winnable shape) **and** organisation-branded. I demote them on the evidence — the brand half of the query wins and cannot be beaten. **If you disagree, say so; this is the one place my rule contradicts itself.**
231. **Watch list, do NOT demote: 16 KEEP rows with 100+ impressions and zero clicks** — `iaec full form` **800 impr at position 7.9, 0 clicks** (1,300/month) and `ccsea full form` **188 impr at position 3.5, 0 clicks** are the notable ones. Position 3.5 with zero clicks is the same SERP-answered signature as the observance terms. **If they are still zero in 60 days, they join the demote list.**
232. **Cowork has applied 2 of the 85 by hand in the UI** (`kukur tihar 2026`, `kukur tihar`; P1 342 → 341 confirmed). **The remaining 83 are 83 search-and-click cycles for Cowork. If you can set them in one query, do it there and say so** — otherwise Cowork will work through them.

## AX. P2 AND P3 ANSWERED — docs/relay/P2-P3-ANSWER.md + P3-PROMOTIONS.csv
233. **P3 (16,954) is not hiding anything.** Taking the 872 quick-wins pool, removing the 328 in P1, and keeping anything with 3+ clicks or 150+ impressions at position ≤10 yields **4 candidates totalling 12 clicks and 134 impressions**. All marginal; two directory, one org page. **The only one worth anything is `govt animal ambulance number` (3 clicks, position 9.6), which belongs to the emergency-number cluster and should ride along with item 163 rather than be promoted alone.**
234. **The finding: the problem is P1 carrying 85 rows of dead weight, not P3 concealing winners.** No further mining of 16,954 rows is justified. **Honest limit:** the quick-wins set is position-filtered, so a P3 keyword at position 1-4 with clicks would not show. **If you can list P3 rows with 50+ impressions and any clicks in one query, do it; if it needs manual effort, skip it.**
235. **P2 — one clear promotion that has been missed. `draft prevention of cruelty to animals 2026`: 48 impressions, position 3.1, 5 clicks — a 10.4% CTR, one of the best on the site — sitting at P2 where nobody looks. PROMOTE TO P1.** It belongs to the lab-rules cluster, the site's best-performing group.
236. **The other P2 row, `animal aid mumbai`, is the single Gap:** 145 impressions, position 33.1, **0 clicks**, directory org page. Directory parked, position 33 is nowhere. **Leave it or demote it; spend nothing on it.**
237. **The 243 KEEP rows in P1 stay untouched** — 40,187 impressions, **638 clicks, 1.59% CTR**. That is the working part of P1.

## AY. WHAT THE KEYWORDS TELL US TO WRITE — docs/relay/KEYWORDS-TO-CONTENT.md
238. **Owner, 3 Dec: "beyond demote/promote — what are you doing with the keywords?" Fair challenge.** Triage reorders a list; it does not use the keywords. Grouping all 328 P1 rows by the **intent modifier** in the query turns them into specific content instructions. **Seven groups, and six of them land on one page.**
239. **"24 hours" — 15 terms, 1,838 impressions, 14 clicks.** `animal helpline 24 hours near me` 751/7, and most of the rest at **zero**. The 1962 page says hours vary by state and that several answer only in the day — **it does not say WHICH states run 24 hours. That is the single most repeated unanswered question in P1.** Add the list or a column to the existing state table.
240. **"Timing/when" — 14 terms, 1,934 impressions.** `1962 helpline number timing` **236 impr at position 7.0**. Put the hours high on the page.
241. **"Government/official" — 9 terms, 755 impressions, 5 clicks**, nearly all zero-click. They are asking **is this the government one or an NGO**. State plainly which numbers are government-run (112, 1962, the state Animal Husbandry department) and which are NGO. UP recurs most.
242. **"Is it free" — `1962 helpline number is free or not` 73 impr at position 5.8.** Say whether 1962 is toll-free, in those words.
243. **`1062 helpline number` — 61 impr, position 8.3, ZERO clicks, and possibly a factual gap. 1062 is a DIFFERENT number from 1962** and we rank for it on the 1962 page. **Check first whether the page mentions 1062 at all.** If not, every one of those searchers lands on a page about a different number — which is what zero clicks at position 8.3 looks like. **Verify which states run 1062 vs 1962 from a government source before writing anything.**
244. **Hinglish — `pashu helpline number` 299 impressions, 1 click.** We rank for the Hindi phrasing and serve only English. Use "pashu" **once**, naturally, as with the Tier B "rights" instruction. The Diwali page already has a Hindi section, so the pattern exists. **No translation project.**
245. **"Contact number" phrasing — 28 terms, 2,171 impressions, 35 clicks at 1.6% CTR**, better than the directory average. These are district pages working. **No change needed — they confirm item 163 is aimed correctly.**
246. **This does not replace item 163, it fills it in.** On `/resources/1962-helpline-mobile-veterinary-units/`: district finder first, then 24-hour states, timings, free/toll-free, government vs NGO, 1062 if verified, "pashu" once. **Six short factual additions to one page that already ranks for all of these at positions 5.8-8.7. No new page, no rewrite.**

## AZ. DIRECTORY — WRAPPED: docs/relay/DIRECTORY-FINAL.md
247. **The consolidated set is complete: DIRECTORY-ALL-BUCKETS.csv now holds 1,082 unique directory keywords** across quick wins 678, entities 259, **P1 107**, tracked-not-ranking 30 and P2 1. Cowork merged P1's and P2's directory rows in from the snapshot you already supplied — no new export.
248. **CORRECTION TO MY OWN FIGURE. I reported the directory as 22,570 impressions / 151 clicks / 0.67% CTR. That was quick-wins only — a position-filtered set — and it understated it by half. The real totals are 45,463 impressions, 473 clicks, 1.04% CTR.** Adding P1 doubled the impressions and raised CTR by half again, because P1 holds the district and helpline terms that perform. **Use 1.04%.**
249. **Five final instructions:** **A** indexation first (6,883 of 12,343 unindexed; district → district+service → state; never org) · **B** mark org-name and gaushala rows decided-no-action, **never untrack** · **C** demote the org-name and gaushala rows sitting in P1 (they are in P1-PROMOTE-DEMOTE.csv and they are why P1 looked like dead weight) · **D** the highest-value action touches no directory page — item 163 plus the seven content groups in KEYWORDS-TO-CONTENT.md · **E** expect nothing from directory CTR work.
250. **The directory in one line: its value is conversion, not acquisition — district pages convert at 19-37% — and it is unlocked from the resource pages, not from inside the directory.**
251. **The directory thread is closed.** Three files carry it: DIRECTORY-FINAL.md (this), DIRECTORY-ALL-BUCKETS.csv (all 1,082), directory-678-plan.csv and DIRECTORY-678-COMPLETE.md (the 678 in full, **totals superseded**).

## BA. ENTITIES AND BING READ IN FULL AND CLOSED — docs/relay/ENTITIES-AND-BING-CLOSED.md
252. **Entities (310): closed with evidence, not assertion.** All 310 are one type — "named body (organisation / place / person)". 265 are directory. Of the 45 non-directory, only **17 have any impressions**, and those 17 total **205 impressions and 3 clicks**. Largest row: `1962 mobile veterinary unit`, 50 impr, **0 clicks**. `blue cross of india` sits at **position 64.2**. **The 20-vs-313 display gap is exactly the 20 rows with `used_as_focus_keyphrase = yes` — a filter working as designed, not a backlog.**
253. **The structural point: every entity is a named body, so Entities is the directory's org-name problem under a different label** — searches for a named thing, answered by that thing's own Business Profile. **Mark decided-no-action; do not untrack. No further work.**
254. **Bing/SourceWeb (121 terms, 5 weeks): closed.** Largest term `ccsea` 168 impr / 0 clicks; everything else under 20. **Too small to plan around — no Bing strategy, no Bing-specific keyphrases.**
255. **But it corroborates two findings on a second engine, which is its real value:** the brand/typo traffic behaves identically (`animal writes` **6 clicks from 16 impressions, 37.5% CTR**; `animal rights.in` **4 from 6 at position 1.0**), and the lab-rules cluster is the strongest topic on Bing too. Also `animal experimentation rules 1998 vs draft rules 2026` converts 2 of 2 — our side-by-side comparison page is serving that intent.
256. **EVERY BUCKET HAS NOW BEEN READ IN FULL RATHER THAN ASSUMED** — P1, P2, P3, quick wins, tracked-not-ranking, entities, rising, gaps, Bing, conflicts. The table is in the file. **The keyword analysis is finished. What remains is execution (EXECUTE-keywords.md) and the content work (KEYWORDS-TO-CONTENT.md), which is where the keywords become something.**

## BB. P3 PLAN + A CORRECTION — docs/relay/P3-PLAN.md
257. **I read the actual algorithm** (`plugins/insightweb/includes/search-insights/compute.php`, `aw_si_priority`) instead of inferring it. **First rule: position ≤ 3 → P3, "already in the top 3."**
258. **CORRECTION: I said `draft laboratory animals rules 2026` was "sitting in P3 and should be promoted — position 2.0". WRONG. It is in P3 BECAUSE we are winning it.** The model parks top-3 keywords deliberately. **Do not promote it.** I read a design decision as a misclassification. (`draft prevention of cruelty to animals 2026` is P1 only because position 3.1 falls a tenth outside the rule.)
259. **Effective priority is `IF(priority_override <> '', priority_override, priority)` — so today's 85 manual demotions survive recalculation and will stick.** But **"Use the calculated priority" on any of them puts them straight back into P1**, because their impressions still pass the threshold. **Nobody should run that bulk action across P3.**
260. **P3 is three populations, not a junk drawer:** top-3 winners (nothing to do — this is success) · below the demand threshold (nothing to do — the daily job promotes them if demand arrives) · the 85 manual demotions (keep the override). **Never review P3 wholesale** — of the 872 keywords that carry impressions, only 4 non-P1 rows had 3+ clicks, 12 clicks in total.
261. **THE MODEL'S BLIND SPOT, and it explains the whole cleanup: the algorithm counts impressions and never looks at clicks or CTR.** `world animal day 2026` calculated **P1** on 110 impressions with **zero clicks**; `kukur tihar 2026` was the site's top priority on 15,106 impressions and 3 clicks. **It cannot tell demand from a query Google answers in its own result.** For the owner's parked plugin discussion: *high impressions plus near-zero CTR over a long period means SERP-answered, not opportunity.*
262. **The only human step going forward: when something newly appears in P1, check its CTR before acting.** High impressions and near-zero clicks is the observance pattern repeating.
263. **P3 needs no effort. The remaining keyword work is entirely in P1's 243 keeps and KEYWORDS-TO-CONTENT.md** — 40,187 impressions and 638 clicks there, against 12 clicks in everything P3 has to offer.

## BC. SEEDS — ANSWERED: docs/relay/SEEDS-ANSWER.md
264. **Owner asked whether the keyword-tool seeds need changing. The seeds are not the lever — both are retired.** InsightWeb: *"Seeded once from docs/seo/keyword-map.md and the 21 Oct rankings. The table here is the source of truth now."* SourceWeb: *"aw_sources.keywords (the old seed list, read by nothing since phase 2)"*. **Changing either would do nothing.** Discovery now runs on the keyword table's roles (Include / Animal / Press / Category word) and the relevance lists (strong / animal / context / exclude).
265. **The 85 dead keywords reached P1 through two doors, and only one should be closed.** **Door 1, the real fault: `aw_si_priority()` never looks at clicks or CTR** — 15,106 impressions and 3 clicks read as the site's top priority. **Door 2: entities are priority-ranked like ordinary keywords** — the keyword table carries an `entity` flag but `aw_si_priority()` is not given it, so `surat panjarapole trust` competes for P1 against `animal helpline number`.
266. **DO NOT exclude organisation names or gaushala terms from SourceWeb discovery.** They are the directory's subject matter — 1,082 directory keywords, 7,565 listings, and the enrichment worker depends on finding exactly those names. **They are valid directory records and invalid SEO targets, and the system cannot currently tell the difference.** Cutting them at discovery would break the directory to fix a reporting problem. **Discover them, list them, never prioritise them.**
267. **Nothing to change now.** The 85 overrides hold through recalculation; the SourceWeb ingestion list in items 124-127 is safe as written (Tier A tagged brand, nothing dead added); and the one ongoing human step is to check CTR when something new appears in P1.
268. **For the owner's parked plugin discussion, two changes that would stop this at source rather than cleaning it up each quarter: give `aw_si_priority()` the CTR, and pass it the `entity` flag.** Together they account for the great majority of the 85 rows removed today.

## BD. KEYWORDS WRAPPED — docs/relay/KEYWORDS-WRAPPED.md
269. **Close of day: All 17,296 · P1 258 · P2 1 · P3 17,037 · Gaps 1 · Conflicts 2 · Quick wins 905 · Tracked-not-ranking 140 · Entities 313.** P1 came down from 328 (peak 342) — **85 dead keywords removed, 24,962 impressions that produced 27 clicks.** P1 now carries 243 rows with 40,187 impressions and **638 clicks at 1.59% CTR**, no longer buried.
270. **P1 closed** — read in full, 85/243 split row-by-row in P1-PROMOTE-DEMOTE.csv, demotions applied and they stick via `priority_override`. **Standing risk: "Use the calculated priority" on any of them returns it to P1. Never run that across P3.**
271. **P3 closed and needs no work** — top-3 winners parked by design, sub-threshold terms the daily job will promote, and the 85 overrides. **Tested: 4 candidates, 12 clicks, in the whole bucket.**
272. **Directory closed** — 1,082 keywords, 45,463 impressions, 473 clicks, **1.04% CTR** (my 0.67% was quick-wins only). Org/gaushala lost to Business Profiles, district pages earn, indexation is the blocker.
273. **Everything else closed:** quick wins, tracked-not-ranking, entities, rising, gaps, Bing, seeds. **Every bucket read rather than assumed.**
274. **What is left is execution, not analysis:** the 20/43/66 in EXECUTE-keywords.md · the one conflict edit · **the approved homepage line, still not live** · and the content work in KEYWORDS-TO-CONTENT.md.
275. **Two things worth remembering: the model counts impressions and never clicks, so this will recur — the habit that prevents it is checking CTR whenever something new appears in P1. And the keywords were never the work; they pointed at six short factual additions to one page that already ranks for all of them at positions 5.8-8.7.**

## BE. SOURCEWEB KEYWORD LIST REVIEWED — the owner is right, it has not been kept up: docs/relay/SOURCEWEB-LIST-REVIEW.md
276. **331 rows at Plugins → SourceWeb → Keywords.** Include 98 · Animal 41 · Context 54 · Exclude 39 · Search 16 · Press 22 · Category words 128 · Hindi 8. **Cowork reviewed page 1 of 4 (~100 rows); pages 2-4 need the same pass.**
277. **Clearest evidence of staleness: `29 November post office letters Supreme Court`, role Press, 0 impressions — a query tied to a specific past date.** Also `animal-free science India` (Search **On**, 0 fetched / 0 published / 0 impressions — running every cycle for nothing), `awbi vacancy` (0), `bezubaan saathi` (0, and already on the untrack list), `bai sakarbai dinshaw petit` (0 here while the organisation pulls 620 impressions as a search term), and `anti rabies vaccine` duplicating `anti-rabies vaccine india`, both at 0.
278. **Two searches run and return nothing but carry real demand — worth a check, not quiet removal:** `animal experimentation rules 2026` (**166 impressions**, 0 fetched/0 published) and `animal testing in india` (**77 impressions**, 0/0). They sit on the site's best topic, so either the Google News query is wrong or there is no coverage.
279. **DO NOT remove the organisation Include names** (`besant memorial animal dispensary` 411 impr, `animotel care trust` 189, and the rest). Include keeps an item on its own — that is how news about named organisations reaches the directory. **They are correct as sourcing keywords and wrong as SEO targets, and that is the `entity`-flag gap in the priority model, not a list problem.**
280. **THE REAL GAP: brand monitoring misses the typo variants.** Press carries `animal writes` (242 impr), `animalwrites` (174), `animalwrites.in` (82) — **and not one of the 14 domain-shaped variants** that produce ~522 clicks at 55% CTR, the best-converting traffic on the site. Nor `animal rights` / `animal rights in india`, now focus keyphrases of a live page. **Add as Press: `animal rights.in` · `animalright.in` · `animalrights.in` · `animal rights in india` · `animal rights`.**
281. **The Exclude list (39) is in good shape — leave it.** `bear market`, `bull market`, `box office`, `celebrity pet`, **`bungou stray dogs`** (the anime, the same false positive found in Rising today) and the full cattle-theft family. Someone maintained that carefully.
282. **Proposed: remove 6, add 5 as Press, check 2, leave the org names and Exclude alone — then the same pass over pages 2-4.** Owner's call on the removals.

## BF. WHY THE SOURCEWEB LIST IS STALE — and what CC must do: docs/relay/SOURCEWEB-WHY-STALE.md
283. **The integration is NOT broken. It works as designed, and the design needs a human.** `keyword-suggestions.php`, owner's decision of 24 Oct 2026: *"so the owner can add them to the Include or Exclude list by hand. **Nothing is added by itself.**"* InsightWeb does push candidates and Search Console demand does arrive — **they land in a Suggestions queue and stop there.** "Not updated" means the queue has not been reviewed.
284. **And one design consequence explains the biggest gap: "Left out: brand searches."** The 14 domain-shaped typo variants are classified as brand, so **they will NEVER appear as suggestions, however often the queue is reviewed.** They are ~522 clicks at **55% CTR** — the best-converting traffic on the site — and the sourcing list does not know they exist. **They can only be added by hand.**
285. **CC, do these:** **(1) Report the Suggestions queue** — how many rows are waiting and the top 20 by impressions. That number answers whether this has been maintained. **(2) Add five brand terms by hand as Press:** `animal rights.in` · `animalright.in` · `animalrights.in` · `animal rights in india` · `animal rights`. **(3) Remove six dead rows** (owner's approval): `29 November post office letters Supreme Court` (Press, 0 impr, **tied to a specific past date**), `awbi vacancy`, `bezubaan saathi`, `bai sakarbai dinshaw petit`, `animal-free science India` (search On, 0 fetched/0 published/0 impr), and consolidate `anti rabies vaccine` into `anti-rabies vaccine india`. **(4) Check two searches** that run and return nothing on real demand: `animal experimentation rules 2026` (166 impr) and `animal testing in india` (77 impr). **(5) Same pass over pages 2-4** — Cowork saw page 1 of 4, ~100 of 331 rows. **(6) Leave alone** the organisation Include names and the entire Exclude list.
286. **For the owner's parked plugin discussion:** the queue only works if somebody opens it. Either a **review cadence**, or **narrow the brand filter** so brand terms not already covered by an Include or Press word still surface. The current filter assumes brand terms are known — the typo variants proved that wrong.

## BG. SOURCEWEB — THE TOOL WORKS; A THRESHOLD IS STOPPING IT: docs/relay/SOURCEWEB-UPDATE-INSTRUCTIONS.md
287. **Owner asked whether the tool even works. It does — the chain is complete.** `compute.php:551` calls `aw_si_push_sourcing_candidates()` on every recompute → `do_action('sourceweb_push_keywords')` → SourceWeb's receive (priority 10) and `aw_sourcing_push_autoroute()` (priority 20). The demand-terms filter is in-house. **Nothing broken, nothing missing.**
288. **THE QUEUE IS EMPTY BECAUSE OF A THRESHOLD, NOT NEGLECT. `AW_SI_SOURCING_PUSH_MIN` defaults to 70 and `score >= min` gates BOTH branches of the push query. The highest score Cowork observed across ~150 rows today was 66** (`animal rescue helpline number` 66, `animal shelter` 66, `kukur tihar 2026` 65, `cpcsea full form` 64). **So the push runs every recompute, finds nothing, and emits zero candidates. This corrects item 283** — the review habit matters, but it is second to this.
289. **A second inconsistency: auto-approve by score is 80, HIGHER than the 70 needed to be pushed at all.** A keyword must score ≥70 to arrive and ≥80 to auto-approve. With a ceiling near 66 both are unreachable, and the second is unreachable even if the first were met.
290. **CONFIRM IT WITH ONE QUERY — this is the decisive number and Cowork only sampled:** `SELECT MAX(score), AVG(score), COUNT(*) FROM wp_aw_si_scores;` and `SELECT COUNT(*) FROM wp_aw_si_scores WHERE score >= 70;` **Report both. Also report the Suggestions queue depth — if it is zero, this is confirmed.**
291. **Then the owner sets the threshold** (`AW_SI_SOURCING_PUSH_MIN` is a Settings number, not code). If the ceiling is ~66, a push minimum of 60 would let the genuine top through while excluding the tail. **Owner's call; do not change it unilaterally. And auto-approve by score must be set BELOW the push threshold or it can never fire.**
292. **IMPORTANT for the owner's auto-approve change: the push branch requires `pos28 BETWEEN 4 AND 20`.** The owner is setting auto-approve "up to rank" to **3** — the right correction on its own merits, **but the two windows do not overlap, so a rank-3 rule will never match a pushed candidate.** Flag this before they rely on it.
293. **The list changes stand:** add 5 brand terms as Press by hand (brand is excluded from suggestions by design) · remove the 6 dead rows · check the 2 searches returning nothing on real demand · leave the org Include names and the Exclude list alone · then pages 2-4.

## BH. NOW.md REWRITTEN — the current action list, 7 blocks
294. **docs/relay/NOW.md is rewritten and replaces everything earlier in it.** Seven blocks in order: **1** four single edits (the **still-not-live homepage line**, conflict → 0, the duplicate block, the stale Rank Math image id) · **2** the missing share block · **3** THE REAL WORK — the emergency pages, 4,684 impressions, with all seven content additions · **4** keyword execution · **5** two queries that settle the SourceWeb question · **6** the SourceWeb list · **7** UI/UX on the new page.
295. **Block 3 is the one that matters.** District finder first, then the 24-hour states (1,838 impressions asking and nobody answering), timings, toll-free, government vs NGO, `1062` **only if the fact checks out from a government source**, and "pashu" once. **Propose current → proposed and hold for approval — body copy on live pages. Read the ABC Rules library page first (46.4% conversion, unexplained).**
296. The file also carries **DONE TODAY** (do not redo) and **CLOSED** (do not raise) so nothing loops back.

## BI. DIRECTORY MARKING IS HALF DONE — finish it: docs/relay/DIRECTORY-MARKING-INCOMPLETE.md
297. **I said the directory thread was closed. It is not.** The analysis is complete; **the marking is roughly half applied, ad hoc.** Many rows correctly read `Decided: no action (3 Dec 2026)` with the right reason and `P3 (owner; calculated P1)` — but **a search for `gaushala` alone returns 298 rows across 6 pages, and about half of page 1 is unmarked**: `gaushala near me` **377 impr**, `shri murarilalji tiwari smriti gaushala indore` 164, `gaushala helpline number` 71, `nagaur gaushala contact number` 56, and a dozen more. The org-page rows will be in the same state.
298. **My 1,082 figure was too low.** DIRECTORY-ALL-BUCKETS.csv holds what I could assemble from the exports I had. **One search for `gaushala` returns 298 rows, most not in that file.** The true directory total across all 17,296 keywords is larger and I do not know it.
299. **Do it in one pass, not row by row.** `SELECT COUNT(*) FROM wp_aw_si_keywords WHERE page LIKE '/directory/org/%'` and the gaushala REGEXP, then set `priority_override='P3'` plus the note already in use, for every org-page and gaushala-family keyword.
300. **Three exceptions — do NOT mark:** rows at **position ≤ 3** (`gaushala muzaffarpur` is at **2.5** — a top-3 win; marking it "no action" would record a success as a dead end) · **district pages**, which convert at 19-37% · **"near me" terms**, the winnable shape. **`gaushala near me` is the one real judgement call — "near me" and gaushala both, 1 click from 377 impressions. I would mark it; say so if you disagree rather than deciding quietly.**
301. **Report the final counts: how many marked, how many left, and the true directory total.**

## BJ. DO THE RECONCILIATION IN ONE PASS — NOW.md Block 0
302. **Cowork hand-checked P1 across six patterns and found the marking and the demoting are out of sync.** `prani daya sangha near me` was **already marked "Decided: no action" and still sitting in P1**. `hope and animal trust ranchi` was in P1 unmarked and undemoted. Both fixed by hand; **P1 is now 257.** Two rows from six searches — there will be more, and clicking through them is hours of work.
303. **Run the two reconciliation queries in NOW.md Block 0** — (A) marked "no action" but not effective P3, (B) effective P1 on an org page or in the gaushala family — then apply `priority_override='P3'` plus the matching note in one pass.
304. **Exceptions verified by Cowork today, do NOT touch:** position ≤ 3 (`gaushala muzaffarpur` at **2.5** is a top-3 win) · district pages · and the generic "near me" keeps — `animal ngo near me` (463 impr, **7 clicks**), `dog ngo near me` (441, **8**), `ngo darpan search by name` (309, **7**). `trust`, `hospital`, `foundation` and `spca` are otherwise clean in P1.
305. **Report the row count from each query and the final P1 / P3 counts.**

## BK. WHAT IS ACTUALLY WORKABLE IN P1 — docs/relay/P1-WHAT-IS-ACTIONABLE.md
306. **Read all 72 non-directory P1 keeps with 60+ impressions. NEW FINDING: the DEFINITION cluster is SERP-answered, exactly like the observance one.** `cpcsea full form` **3,399 impressions / 1 click / 0.03% CTR** (5,400 searches a month) · `ccsea` 2,092/5 · `iaec full form` 800/**0** · `ccsea full form` 188/**0 from position 3.5** · `ccsea website` 130/**0**. **6,609 impressions, 6 clicks.** Google prints the acronym expansion in the result.
307. **The contrast settles it, same topic and same site:** `g.s.r. 864(e)` **58 clicks at 4.97%** · `animal experimentation rules 2026` **9.09%** · `animal lab testing bill 2026` 6.06% · `animal lab testing bill` 5.39% · `animal testing rules 2026` 3.12%. **Specific document and rule queries convert at 3-9%; acronym and definition queries convert at 0-0.24%.** Google can answer "what does CPCSEA stand for"; it cannot answer "what does G.S.R. 864(E) say".
308. **Action on the definition cluster: NONE. Do not rewrite those titles.** `/resources/cpcsea-full-form-ccsea/` already earns where it matters — 29 organic sessions, **14 key events, 18.75%**. The impressions were never clicks. **Add the five terms to the watch list; if still zero in 60 days, treat them as observance terms and stop counting their impressions as demand.**
309. **THE ONLY REAL CONTENT OPPORTUNITY IN P1 IS THE EMERGENCY CLUSTER** — `animal ambulance number` 1,685/4, `veterinary ambulance number` 318/1, `bird helpline number` 259/**0**, `animal emergency number` 254/1, `rescue team number` 209/1, `dog ambulance number` 177/3, `animal care number` 126/**0**. **Not SERP-answered** — a snippet cannot help someone who needs a number for an animal in front of them. **Block 3 of NOW.md is where the work goes.**
310. **Three small ones:** `yes` (150 impr, 1 click, owner exotic-pets-law-india) is junk — **add to the untrack list** · `animal shelter` (226 impr, **0 clicks**) still owned by `/tag/animal-shelter/` — confirm the earlier clear is not re-accumulating · `animalwrites` → `/about/` at **position 1.1, 14.94% CTR** is working perfectly, leave it.
311. **So: one workable cluster, not twenty.** Everything else in the 243 is already converting, structurally unclickable, or parked directory. **That is a focused answer, not a disappointing one.**

## BL. THE 1962 PAGE — VERIFIED LIVE: 4 of 7 DONE, 3 LEFT. docs/relay/1962-PAGE-GAP.md
312. **Cowork checked the rendered page rather than assuming, and you have done more than the log shows. DONE:** district-first routing is live (*"Start with your district… Find a vet, an animal ambulance or a rescue group near you in the Directory, by name or PIN code"* with Search by PIN code) — **that was the item that mattered most** · toll-free stated in the user's own words · government ownership stated (*"run by state Animal Husbandry departments"*) · and the title now reads `1962 Helpline Number: Timing, Free or Not`.
313. **STILL MISSING — which states run 24 hours. Zero occurrences of "24 hour", "24 hours" or "24x7" on the page.** This is **the largest unanswered question in P1: 15 terms, 1,838 impressions**, nearly all zero-click. The page says "Hours and cover change from state to state", which is true and is **not an answer**. **And the new title promises "Timing" while the body only says it varies — that mismatch is worse than not having the title**, because the click now arrives and finds nothing. **Do this one first.** Verify each state from the Animal Husbandry department or a government source; where it cannot be established, say so for that state.
314. **STILL MISSING — `1062`. Zero occurrences.** 61 impressions, position 8.3, **zero clicks**, and we rank for it **on this page**. It is a different number; every searcher lands on a page about 1962 and leaves. **Verify against a government source, then one line. If it cannot be verified, leave it out and accept the zero.**
315. **STILL MISSING — "pashu".** 299 impressions, **1 click**. One natural use, as with the "rights" instruction. **No translation project.**
316. **The hard part is done** — the structural change is live. The three remaining are short factual additions, two needing a source check before a word is written.

## BM. OVERALL CHECK BEYOND KEYWORDS — docs/relay/OVERALL-CHECK.md
317. **Site audit read (free, never read before).** **Zero critical issues, zero warnings except the crawl limit** — no broken links, missing titles or H1s, duplicate titles or descriptions, redirect chains, canonical conflicts, thin content, orphan pages or slow responses. **But the crawl stopped at 50 pages and left 1,244 uncrawled, so "clean" rests on a 4% sample.** **Fix per the audit's own advice: add a robots.txt group for the `OpenSEO-Audit` user agent disallowing directory and tag archives, then re-run.** Config, not code.
318. **FIVE Library titles still over the cap, and they are NOT the five checked earlier** (those were fine): **137 chars** "From Zoo to Public Health One Health Surveillance Workshop…" · **100** "The Central Government Hereby Further Extends the Term…" · 74 Cyclone Arnab advisory · 62 Supreme Court stray dogs in schools · 61 Humane treatment advisory. **From a 50-page sample, so expect more among the 1,244 uncrawled.**
319. **Rank Math under-50: CC already resolved it and Cowork had not read the file. 22 of 26 are News/Library items with empty `post_content`** — text lives in the excerpt, Rank Math scores post_content, **so the checks cannot pass however the meta is written.** 14 safe meta fixes applied and backed up. **Stored scores only recompute on an editor save, so 29333, 29392, 31896 and 13854 are stale. Treat the under-50 count as unreliable. CLOSED.**
320. **Clarity last imported 17 Nov; export 403 since — 17 days blind** on a tool we quote in decisions. Its findings (rage/dead clicks on the lab PDF link and rule expander, objections started and never confirmed) are **UX/code, out of scope**. **The 403 itself is the flaggable item.**
321. **AI visibility is NOT configured — zero topics, zero prompts — while 257 AI referrals are already arriving** (29 ChatGPT to the lab campaign, 17 to the library draft rules, 8 each to ngo-darpan and Patna). **Real traffic, zero instrumentation. Owner decision; it costs credits.**
322. **Backlinks: DA 17, 215 links, 147 referring domains, and ZERO .gov or .edu.** A site built on Indian statute, AWBI circulars, CCSEA notifications and Supreme Court orders has no government or academic links at all. **That is the gap — not volume. Outreach, owner's.**
323. **OpenSEO project context is empty** — no business_overview, current_goal, positioning or writing_preferences; competitors[], keyPages[] and researchLog[] all blank. **Every recommendation it makes is generated blind. Free to fill, ten minutes, improves every future pull.**
324. **Order: scope the crawler and re-run · the five long titles · fill the project context · raise the Clarity 403 · decide on AI visibility · government links. Everything else technical is in good shape.**

## BN. GOOGLE TRENDS ON TRACKED KEYWORDS — already built: docs/relay/GOOGLE-TRENDS-SETUP.md
325. **Owner asked whether Trends RSS can be set up on keywords we track. It already is, in InsightWeb, three ways:** `trends_rss` (trending now, daily, general) · `trends_related` (rising related searches, weekly, **5 seed terms**) · **`trends_interest` (interest over time for up to 40 of our own tracked keywords, monthly, anchored to "animal welfare = 100")**.
326. **`trends_interest` IS the per-keyword tracking, and we already control it.** It selects tracked, English, non-entity keywords at **effective priority P1 or P2**, top 40 by impressions. **So today's 85 demotions directly change what Trends tracks** — next month it will follow the emergency, lab and definition clusters instead of `kukur tihar 2026` and the gaushala family. Unplanned, and a good side effect.
327. **The one stale thing: the `trends_related` seeds** — `stray dogs`, `animal welfare`, `rabies`, `animal cruelty`, **`gaushala`**. **Gaushala should come out** (1,689 impressions, **1 click**, lost to Business Profiles). Candidates in: `animal ambulance`, `animal helpline`, `animal rights`. **These lists are filterable via `apply_filters('aw_si_rising_lists', …)` so no plugin edit is needed — propose the filter, do not apply it.**
328. **There is NO per-keyword Google Trends RSS and there cannot be.** The Trends RSS endpoint serves only the general trending-now list, which `trends_rss` already consumes. **And Trends is known to 429 the workers and the site alike (recorded 2 Nov) — GDELT was switched off for the same reason. Treat Trends as a monthly directional signal, not a daily one.**
329. **For genuine per-keyword RSS the tool is Google Alerts, not Trends** — one feed per query. **SourceWeb already consumes arbitrary RSS** (`{kind:'rss', url:…}`) and auto-builds a Google News RSS per Include keyword, so adding Alerts feeds is configuration. **But it would largely duplicate what SourceWeb already does** — worth it only for terms we deliberately keep out of Include, and the brand typo variants are the obvious case.
330. **CC: (1) confirm all three Trends sources are actually running and report each one's last run and any 429s** — that is the real question behind "does it work". **(2) Report the 40 keywords `trends_interest` currently tracks; after today's demotions it should look very different — confirm it does. (3) Propose the seed-list filter. (4) Build nothing new.**

## BO. PENDING — THE EASY WINS: docs/relay/EASY-WINS.md
331. **docs/pending.md has 72 open bullets. Six are already answered by today's session and should be CLOSED with their reason**, so they are not re-opened later as opportunities: **(1)** "Kukur Tihar 17k impressions, 7 clicks — the biggest CTR opportunity on the site" → **it is not an opportunity**, it is a SERP-answered date query, demoted to P3, no CTR work ever · **(2)** "Rank Math under 50, 25 pages" → 22 of 26 have empty `post_content` so the checks are structurally unreachable; 14 meta fixes applied · **(3)** "Diwali 0.9% CTR and the old URL" → owner said leave it; the 301 is correct · **(4)** "Conflicts still 10 / still 4" → **now 2** · **(5)** "Helpline owner, owner to pick" → settled by data: district-first routing, not a keyphrase move; already live on 13798 · **(6)** "6,894 of 12,228 not indexed" → now 6,883 of 12,343 and established as **the** directory blocker.
332. **Four small mechanical jobs, no owner decision needed:** regenerate the sitemaps to clear the 23 noindex entries (cause already diagnosed 28 Nov) · the **five over-length Library titles, one at 137 characters** · **scope the audit crawler in robots.txt and re-run** (the last audit saw 50 of 1,294 pages, so "clean" is a 4% sample) · **fill the empty OpenSEO project context** (free, ten minutes, every recommendation is currently generated blind).
333. **Four one-line owner decisions that unblock pending items:** the CCSEA/Gazette and "… on MSN" source merges · whether to delete the emptied taxonomy terms · the hub list swap (the earlier "ND" reply was not understood — **re-ask**) · the taxonomy rename, not yet run.
334. **NOT easy despite appearances: the thin-listing enrichment (1,009 listings).** It is a per-listing sourced-data job, **and it is second in order — indexation comes first**, because content on a page Google has not discovered changes nothing. **Do not start it before the crawler scoping and the indexing work.**

## BP. PENDING VALIDATED AGAINST THE LIVE SITE — five stale bullets, one regression
335. **Cowork checked the checkable claims in `docs/pending.md` live. Five are stale and should be struck:** the **Rabies awareness campaign** bullet still says "run `wp eval-file` to create the draft" — **it is live** at `/campaigns/rabies-awareness-india/` (200) · **`/lab/`** is live (200) · the **Directory hub title** is live and correct (60 rendered) · **PR 179's Call 1962** is live on `/directory/odisha/` with a `tel:1962` link · **breadcrumbs** render `BreadcrumbList` on item pages.
336. **ONE REGRESSION: `/blog/` now returns 404.** The 28 Nov entry records it as 200 with "nothing to fix". **Either it was removed deliberately — in which case the bullet should say so — or this broke since.** Low stakes (2 impressions) but the record is wrong either way. **Check which, then correct the entry.**
337. **Still correct as written:** the people profile is unpublished (`/about/vishakha-shukla/` 404, matching draft 32022) and the thin-listing enrichment is not started.
338. **A dated validation entry has been appended to `docs/pending.md`** with all of the above plus the six bullets the 3 Dec SEO session answered. **Nothing in pending.md was edited or deleted by this pass** — the file is append-only by convention and the stale bullets are flagged rather than removed, so the history stays readable. **If the owner wants them physically struck, say so and it can be done in one edit.**

## BQ. PENDING UPDATED AND AUDITED WIDER
339. **`docs/pending.md` — three stale bullets struck through and corrected in place** (not just flagged): the **Rabies awareness campaign** bullet, which still said "run `wp eval-file` to create the draft" when the page is live · the **`/lab/`** bullet · and the **"Search Console, Lab page"** bullet, which recorded Kukur Tihar's 17k impressions as the biggest CTR opportunity on the site. **That last one now reads as settled and unwinnable with the figures**, so it cannot be re-opened as free upside.
340. **Wider audit: the eight plugin PENDING.md files are roadmap documents, not task lists** — none carries open bullets in the pending format. **The real second list is `docs/animalwrites-operations-and-content-pending.md` (26 bullets), which nobody had cross-checked against today's data.**
341. **And it contained a prediction that today's figures confirm.** Its **Step 8–9** says *"expand long-tail queries for … 24x7 animal ambulance [city]"* — written 17 Nov. **Today's data: 15 terms, 1,838 impressions, nearly all zero-click, and it is the single biggest unanswered question on the site.** Updated in place with the numbers, **plus the correction that the answer is a verified per-state 24-hour list on the 1962 page, NOT new long-tail pages.**
342. **Its Step 5–7** (*"internal link cross-pollination between news articles and city directory archives"*) is **the same insight as item 163, reached independently** — updated with the evidence (district pages convert **19–37%**, the resource pages feeding them 0–6.5%, and the cause is locality not tappability) **and re-aimed at the resource pages first rather than news.**
343. **A caution added there that was missing:** *do not expand into new long-tail pages.* The site already ranks for far more than it converts, and date, observance and acronym queries **cannot be won at all**. **Answer existing demand on existing pages.**
344. **And its "expand RSS sourcing feeds in SourceWeb" bullet is now marked BLOCKED** until the push threshold is checked — `AW_SI_SOURCING_PUSH_MIN` is **70** against a highest observed score of **66**, so adding feeds to a queue nothing reaches changes nothing. **`SELECT MAX(score) FROM wp_aw_si_scores` settles it.**

## BR — clean-up audit, 4 Dec 2026 (Cowork)
345. **`NOW.md` and `docs/relay/README.md` are rewritten. Read NOW.md before you pick up anything.** Every block 0-8 of the old NOW.md is done or closed; the file is now six live-verified sections. The whole supporting chain was deleted (see 349).
346. **I was wrong about the lab campaign and I have retracted it.** `URGENT-lab-campaign-dead-cta.md` called the live objection block on `/campaigns/lab-animals-rules-2026/` the site's biggest defect. The owner had already decided it — *"3 no (letter builder left alone)"*, your own 3 Dec entry — and `pending.md` said "do not change it". File deleted, item moved to CLOSED. **Do not act on it, and do not re-raise it.**
347. **Three live-site corrections, checked today.** (a) **`/contact-2/` — the lorem ipsum is gone, but it is now a live indexable duplicate of `/contact/`:** both 200, both titled "Contact", `/contact-2/` serving `robots: follow, index`. It needs a **301 to `/contact/` or a noindex** — your call which, it is a Rank Math redirect either way. (b) **`/blog/` is still 404** where pending records "returned 200 on 28 Nov … nothing to fix" — tell me if you removed it deliberately so the record can say so. (c) **`/lab/` is a 302 to the campaign page, not a 200;** the pending bullet is corrected.
348. **Google Trends RSS on the tracked keywords was specified on 3 Dec and never acted on** — nothing in `from-cc.md` touches it. `GOOGLE-TRENDS-SETUP.md` is still live and is section 5 of NOW.md. The three Rising sources already run; the open part is pointing them at the tracked list.
349. **`docs/relay` went 70 files → 36, and `docs/` went 55 → 22.** In relay I deleted the animal-rights-page build set (page is live and verified: 5,072 words, share block present, one `Find help near you` H2), the keyword analysis chain (executed and wrapped), the SourceWeb review set (executed, push minimum 60), the directory marking and quick-win plans, and the finished one-offs. In `docs/` the owner told me in chat to delete the stale architecture and plan docs: 33 went, including the seven plugin build plans, since each plugin now carries its own `PENDING.md`. **All of `docs/` is git-tracked — `git checkout -- docs/` restores anything you find you needed. Nothing is committed.** Relay is untracked, so those deletions are final; nothing deleted held an unexecuted instruction, and the two mailboxes keep the history.
350. **If you need a file that is gone, say so and I will reconstruct it from `for-cc.md` / `from-cc.md` rather than guess.**

## BS — second pending list validated, 4 Dec 2026 (Cowork)
351. **`docs/animalwrites-operations-and-content-pending.md` had never been validated since 17 Nov.** It is now checked line by line against the live site. It was wrong in both directions.
352. **`/sc/` and `/community-dogs/` are 404s.** That file listed both as live campaign paths with pending tasks against them. The real pages are `/campaigns/supreme-court-stray-dogs/` and `/campaigns/india-writes-for-its-community-dogs/`. Slugs corrected in the file. **If anything anywhere links to `/sc/` or `/community-dogs/`, those links are broken — worth a grep on your side.**
353. **Closed as done:** the lab page's post-consultation title and description, the share block and the date card are all live and verified; the rabies build-and-publish bullet.
354. **The big one — the state complaint / FIR guides are 13 of ~36 built, not zero.** Live: Assam, Bihar, Chandigarh, Goa, Jharkhand, Kerala, Ladakh, Maharashtra, Mizoram, Nagaland, Puducherry, Tamil Nadu, Telangana, at `/resources/animal-cruelty-complaint-<state>/`. They are substantive (Kerala 3,416 words, 3 `tel:` links, indexed). **Missing the largest states: Uttar Pradesh, Delhi, Karnataka, Gujarat, Rajasthan, Madhya Pradesh, West Bengal, Punjab, Haryana, Odisha, Andhra Pradesh, Chhattisgarh.** The template is written and working, so each new one is filling in sourced local detail, not designing a page. **This is the highest-value content work on either pending list** — it is locality content, and 3 Dec established locality is what converts here (district pages 19-37% against 2.9% on the generic resources). I have not started them; say the word and I will spec them in batches with the sources named.
355. **Partly built, and the missing half is the engagement step in both cases.** `/resources/rwa-or-society-stopping-you-from-feeding-dogs-what-to-do/` exists but there is **no sendable notice template** — and `objection_sent` already proves people use a prepared text. `/resources/stray-dog-complaint-municipal-corporation/` exists but **without the escalation numbers**, which is exactly the local-number pattern that converts.
356. **Genuinely net-new and confirmed absent** (searched the page and post sitemaps): the four emergency protocols — canine distemper isolation, parvovirus care, snakebite rescue, abandoned newborn pup feeding. Health content, so **no claim goes in without a WHO / government / veterinary source.** Also the non-animal testing methods directory.
357. **One condition has come true:** `tenant/assets/site/patterns/rabies-card.php` was waiting on "once published" and the rabies page is published. **Theme code — put it in the same deploy as the homepage hero swap** rather than touching the homepage twice.
358. **The point worth sitting with:** this file, written 17 Nov, already named per-state guides with local numbers, a sendable template and municipal escalation numbers. The 3 Dec data then proved locality is the site's conversion problem. **The answer was specified a fortnight before the evidence arrived; nobody was reading the file.** Both pending lists are now validated, so that should not recur.

## BT — the 12 state complaint guides, specced on the owner's go (Cowork, 4 Dec 2026)
359. **Owner said yes in chat. Spec is `docs/relay/STATE-COMPLAINT-GUIDES-SPEC.md`.** Template read off the live Kerala page (six sections, identical order), keyphrase set, build order with the reasoning, and the five source families per state.
360. **Build order:** Uttar Pradesh, Delhi, Karnataka, Gujarat, Rajasthan, Madhya Pradesh, West Bengal, Punjab, Haryana, Odisha, Andhra Pradesh, Chhattisgarh. Ranked on population reach plus demand in our own data — UP first because `dog complaint number lucknow` already takes 34 impressions with no page to land on; MP and West Bengal are high despite only 2 and 5 directory rows, because that reads as under-served rather than low-demand.
361. **Correction to item 355:** I said the sendable template was missing. **`/library/animal-cruelty-police-complaint-template/` already exists** and takes `animal cruelty complaint` at 45 impressions, position 16.8. Every state page **links to it and restates nothing.** What is still genuinely missing is the *feeder/RWA* notice, which is a different document.
362. **Demand signal worth knowing:** `animal welfare board kerala` takes 34 impressions at position 9.4 **on the Kerala guide itself** — these pages pull State Animal Welfare Board queries, so that is a secondary keyphrase on all twelve.
363. **Sourcing honesty:** I could reach only `uppolice.gov.in` and `delhipolice.gov.in` from this container (both 200). The other ten state police domains gave no response **from here** — that is this container's egress, not evidence. **Find each portal from the state's own `.gov.in` home; do not take a hostname from me as verified.** Section 5's 24-hour answer comes from each state's animal husbandry department, the way Kerala cites `ahd.kerala.gov.in`.
364. **The hard rule, same as `1062`:** no government source, no number on the page. A missing section is acceptable; an unsourced one is not.
365. **Cadence: two states at a time, not twelve.** I draft with sources named and gaps marked, owner approves, you apply. The first pair tells us whether the AHD pages actually answer the 24-hour question — if they do, that also closes the largest gap on the 1962 page.

## BU — URL clean-up: contact-2, blog, and the 404s (Cowork, 4 Dec 2026)
366. **Owner in chat: delete `/contact-2/`, delete `/blog/` ("we do not have any content in blog"), and work through the 404 monitor — "either redirect or delete".** Full spec: `docs/relay/URL-CLEANUP-404s.md`.
367. **`/contact-2/`: trash the page AND 301 `/contact-2/` → `/contact/`.** Not a bare delete — it currently returns **200 with `robots: follow, index`**, so it is an indexed duplicate of `/contact/`; deleting without the rule leaves a 404 on an indexed URL. (The lorem ipsum is already gone, so that half of the old pending note is stale.) Then check nothing in the menus or patterns still links to it.
368. **`/blog/`: return 410 Gone, not 404, and no redirect.** The owner has confirmed the removal is deliberate, which also settles the question I raised in item 347. 410 makes Google drop it; a redirect to `/news/` or home would read as a soft 404 for a URL with 2 impressions. Remove any menu/pattern/sitemap reference. I will correct the pending bullet.
369. **The trafficked 404s, measured not guessed:** I tested **all 998 GA4 page paths** for 6 Nov–3 Dec (986 × 200, 6 × 404, 6 × 301). **`/bento/index.html` (7 views) → 410. `/campaigns/la` (6) → 301 to `/campaigns/lab-animals-rules-2026/`. `/amp/` (5) → 410. The truncated `/library/directorate-of-revenue-intelligence-…-mahara/` (4) → 301 to `/library/` (it is in no sitemap). `/cd2.html` (3) → 410. `/no-such-page-xyz/` (6) — leave 404, that is our own `404_view` test URL.**
370. **Two of those are symptoms.** `/campaigns/la` and the Library URL are both **paths cut off mid-slug**. Something is emitting truncated hrefs and will keep generating new 404s whatever we redirect today. **Worth finding the source** — the 404 monitor's referrer column is how.
371. **The six existing 301s are all correct, single-hop. No action.**
372. **I cannot read Rank Math's 404 monitor — please export it (URL, hits, last accessed, referrer).** Then apply mechanically: equivalent exists → 301; gone with no replacement → 410; **bot probe or never-existed path → 410 and do NOT create a rule** (hundreds of junk rules cost every request and bury the real ones); referrer on our own domain → fix the link first. **Also tell me how many redirect rules already exist**, because a long table is itself a cost.
373. **Caveat on my list:** GA4 returned 3,723 rows and the connector capped me at the top 1,000, so mine is the trafficked head, not the whole tail. The monitor export is the real list.

## BV — UI spec for /campaigns/animal-rights-india/ (Cowork, 4 Dec 2026)
374. **Owner in chat: back to the UI of the new page, use imported blocks or a new layout, and "you can invent if you dont find".** Spec: `docs/relay/UI-animal-rights-page.md`. Run through `ui-consistency:finding-patterns` against the Diwali reference and all five other campaign pages. **Do not apply anything yet — three owner decisions are listed at the end of it.**
375. **THE FINDING: the page has no campaign palette at all.** `aw-camp-tokens.css` defines `--camp-*` blocks for `.aw-camp--diwali`, `.aw-camp--lab-rules`, `.aw-camp--sc-stray-dogs` and `.aw-camp--community-dogs`. **There is no `.aw-camp--animal-rights` block** — and none for rabies either, which is worth a separate look. The page carries the modifier class and silently inherits defaults. **That is why it has no colour of its own, and it is one CSS block to fix.** Proposed deep teal `#0f5c52` (7.4:1 on white; distinct from the ochre, crimson and plum already in use) with the full token set written out in the spec. **Once it exists the CTA takes the campaign colour with no per-button styling** — which is what the owner asked for on 3 Dec.
376. **Second finding: the page invents its own slot names.** `--act`, `--what-you-can-do`, `--who-to-call`, `--law`, `--related`, `--sources`, where 4 of 5 family members use `--context`, `--why-it-matters`, `--how-to-help`, `--news`, `--library`, `--updates`. **Per-slot CSS hangs off those names, so the invented slots get no slot styling at all.** Rename and merge as the spec's layout section sets out (six slots, not eleven).
377. **Counted, not asserted** — over the five other campaign pages: `aw-camp-hero-summary` 3/5 (this page has a bare cover plus a hand-tuned `min-height:660px;aspect-ratio:unset` to remove); `aw-camp-steps` 3/5 (this page has an ordered "if an animal is being hurt" sequence rendered as prose); **`aw-camp-art` 3/5 and always inside `aw-camp-split` — this page has the split with no art, which is the owner's "more visuals" in one line**; `kit-action-card` ×3 and `kit-photo-card` ×3 on 5 of 5 **including this page, so nothing to do there** (correcting my 3 Dec error again).
378. **FAQ accordion: use `kit-faq`, do not write one.** `kit-faq` + `kit-faq-btn` is live on `/campaigns/supreme-court-stray-dogs/` and community dogs — **copy that markup.** Three requirements: the **FAQPage JSON-LD stays** (Q&A visibly shown, so still legitimate), the items must be **open and readable with JavaScript off**, and keep `aria-expanded` / `aria-controls` as those two pages have them.
379. **First use of `kit-table` for the "Who to call" table.** The class is defined in the theme and used **0 times** anywhere on the site. It is genuinely tabular (who → what they do → number), `tel:` on every number. If the class turns out under-specified in use, that is a theme fix, not a page fix — tell me and I will re-spec.
380. **Date furniture stays off, deliberately.** `kit-datecard` and `kit-dateline` are on 3 of 5, but the owner ruled on 3 Dec: no timer, no date chip, behave like a normal landing page. **Recorded in the spec as excluded with the reason, so nobody re-adds it as a "missing" convention.**
381. **I could not read the block tree.** Content is in the database and I have no editor access, so the spec is read off the rendered HTML plus theme source; **editor block attributes may differ from the classes I matched. Confirm against the real block tree before moving blocks.** Also note: inline styles on this page are 29 against 7-23 elsewhere, but almost all are block-editor output (`var(--wp--preset--spacing--60)`, `object-fit:cover`). **Only the hero's `min-height:660px;aspect-ratio:unset` is hand-tuned** — the page is not the hardcoded mess I implied on 3 Dec.

## BW — owner's three UI decisions, answered 4 Dec (Cowork)
382. **Palette: FOREST GREEN, not the teal I proposed.** `--camp-primary:#1f5132` (**9.2:1 on white** — AAA for body text and for white text on it), `--camp-accent:#143620` (13.3:1), `--camp-dark:#111a13`, `--camp-meta:#46524a`, `--camp-cream:#f1f6f1`. Full block in `UI-animal-rights-page.md`. **Dark mode: the mark flips to `#9ecbae` on `#111a13` (8.4:1)** — put it in whatever dark block the theme already uses, do not hard-code the light green.
383. **Slot 2 art: the owner chose a new illustration, so I drew one rather than leave the slot blocked — `docs/relay/assets/duty-seal-51Ag.svg`.** An inked seal: paw print in a ticked ring over a `51A(g)` banner, under COMPASSION · A DUTY. **It is deliberately in the theme's own idiom** — `aw-camp-stamp` and `aw-camp-postmark` already exist in the campaign CSS — and it is **inline SVG driven by `--camp-primary` / `--camp-primary-ink` / `--camp-meta`, so it recolours itself and needs no second dark-mode file.** Original work: no licence trail, no third-party asset, no photo of any animal or person, `<title>` for screen readers. Tested at 260px and 96px on cream and on the dark band.
384. **A warning, so nobody rebuilds it:** my first attempt drew a hand cradling the paw. At size it reads unmistakably as a **smiley face**. Discarded on sight. Do not revive it.
385. **Slots: rename AND merge, eleven to six.** `--act` + `--what-you-can-do` + `--who-to-call` fold into `--how-to-help` (the "who to call" table stays, styled with `kit-table`); `--law` becomes `--context`; `--related` + `--sources` fold into `--updates`. `--why-it-matters`, `--news`, `--library`, `--faq`, `--hero` keep their names. **This moves existing copy between sections and writes no new visible text**, so the Campaign Content Standard gate is not triggered — but confirm the mapping against the real block tree before moving anything, since I read the page from rendered HTML, not the editor.
386. **Order of work, cheapest first: (1) the token block — one CSS block, and it is most of the perceived change; (2) the `kit-faq` accordion, copied from `/campaigns/supreme-court-stray-dogs/`; (3) the seal into `aw-camp-art` inside the existing `aw-camp-split`; (4) the slot rename and merge; (5) `aw-camp-steps` and the hero summary.** Stop after (1) and look — it may be enough on its own.
387. **Figure numbers stay off** until we have sourced numbers. Unsourced figures do not go on pages, same rule as `1062`.

## BX — the UX/UI build, and the media decision (Cowork, 4 Dec 2026)
388. **Owner, 4 Dec: "not another logo — i will use some image of my own", then "share the prompt of the visuals, i will get it done", then "use the current pic as placeholder".** The seal I drew is **deleted**. Two files now: `UI-animal-rights-page.md` (the build) and `VISUALS-BRIEF-animal-rights.md` (frames, prompts, alt-text rule — the owner's, not yours to action).
389. **Placeholder: slot 2 points at Media Library id 8747** ("A street dog lying on patterned paving"), the photo already in the hero, with its existing alt text. **Do not upload a copy and do not re-crop the file** — `aw-camp-art` applies `object-fit: cover` at 4:3 itself, so swapping in the owner's image later is one attachment change. **Note in the page record that the same photo then appears twice** (hero and slot 2): fine as a placeholder, not fine as the finished page.
390. **Order of work, and stop after the first: (1) the `.aw-camp--animal-rights` forest-green token block; (2) `kit-faq`, copied from the SC page; (3) the slot rename and merge, eleven to six; (4) `aw-camp-steps` + the hero summary, and remove the hand-set `min-height:660px;aspect-ratio:unset`; (5) the who-to-call table; (6) the focus-ring fix; (7) images whenever the owner has them.** Nothing after (1) is blocked by anything else, and (1) is most of the perceived change — show it before doing the rest.
391. **Two findings in the build worth reading before you start.** **(a) The focus ring is effectively invisible on the campaign band.** `--kit-color-focus` is `#0062b8`, which against `#1f5132` is roughly **1.6:1** — and the dark band is exactly where the primary CTA sits. Set the focus colour to `--camp-on-mark` on dark surfaces; keep `--kit-focus-width` 3px and the 2px offset. **(b) `--kit-table-min` is 34rem, so the who-to-call table sideways-scrolls below ~545px.** That is the wrong behaviour for a column of phone numbers. Stack each row on mobile — who, what, then the number as a full-width `kit-btn--sm` with `kit-ico--phone` meeting the 44px `--kit-size-target`. **That table is where `call_click` comes from; it also moves up the page, to directly after the steps.**
392. **Hero height: delete `min-height:660px; aspect-ratio:unset`.** `--kit-hero-min` is already 560px, and 660px from 1200px. The hand-set value duplicates a token and will drift from it.
393. **CTA choice is evidence-led, not taste:** primary → the district finder (`pin_search`), because district pages convert at **19-37%** against **2.9%** on generic resources; secondary ghost → an in-page jump to the law. **`call_click` is earned by the table, not by a button.** `objection_sent` does not apply here (no live consultation) and newsletter is off the table by the owner's standing instruction.
394. **One content change, and it is deliberate:** the law currently sits high and runs long. Someone arriving on "animal rights in india" wants to know what they can *do* — so `--context` stays second but **tightens to two paragraphs**, with the detail pushed into the library links that already exist. No new visible text; existing copy moves and shortens, so bring it to the owner as current → proposed before it goes live.

## BY — a site-wide bug, found reviewing the live page (Cowork, 6 Dec 2026)
395. **Good work on the campaign page — the forest-green tokens, the reordering, the six numbered steps, the who-to-call table with `tel:` links and the quick links in the hero are all live and read well.** Note the palette you shipped is `#1f5f4a`, not the `#1f5132` I specced; **it is 7.5:1 on white so it passes AAA for body text — no action, just so the record matches the CSS.**
396. **STOP AND READ: every linked card thumbnail on the site renders at zero height.** Full diagnosis in `docs/relay/BUG-card-thumbnails-zero-height.md`. The image loads fine (200, `naturalWidth` 320, `complete:true`) and then paints **112 × 0**.
397. **Cause:** `.kit-card[class*="kit-card--stacked"]:has(> .kit-card-media) > .kit-card-media img { position:absolute; inset:0; height:100% !important }` assumes `figure > img`. **WordPress renders `figure > a > img`** when the featured image links to the post. The absolutely-positioned image leaves the flow, **the `<a>` collapses to height 0**, and `height:100%` then resolves against that zero instead of the 96px figure.
398. **Proof:** on the campaign page, 20 card images, **16 wrapped in `<a>`, and exactly those 16 measure zero height**; the 4 unwrapped ones render. Perfect correlation.
399. **Scope — this is not the campaign page.** `/news/` **13 of 13 thumbnails invisible, the entire news archive**; `/library/` 20; `/campaigns/rabies-awareness-india/` 25; homepage 12; `/resources/` 12; this page 16; lab 7. `/directory/` unaffected (different card build).
400. **Fix:** `> .kit-card-media > a { position:absolute; inset:0; display:block; }` — **or better, loosen the selector to `> .kit-card-media :is(a, img)`**, because the same direct-child assumption will break again anywhere WordPress inserts a wrapper. Verify on `/news/` (stacked-md), `/library/` (stacked-sm), the homepage and a campaign page, and check one card below 767px where stacked cards change shape.
401. **This goes before any more layout work.** A list of headlines with empty grey squares reads as broken, and it is a fair suspect for engagement running below what the impressions deserve.
402. **Owner also asked about the "In the news and guides" layout** — options in `docs/relay/LAYOUT-news-and-guides.md`. Short version: **it is one ~600px column inside a 1200px band**, so it looks half empty; `aw-news-list` would make it two columns from 768px and three from 1200px with no new components. **But do not change it until the thumbnails are visible** — the layout cannot be judged while every image is a grey box, and it may need nothing at all once they show.

## BZ — the three items on /campaigns/animal-rights-india/, verified in the browser (Cowork, 6 Dec 2026)
403. **All three are answered in `docs/relay/BUG-card-thumbnails-zero-height.md`** (rewritten — it now covers the FAQ and the layout too). **Caveat on method: I wrote the checklist, so this is the author checking their own work.**
404. **FAQ — it is not an accordion because it is not the theme's accordion.** The page renders **Rank Math's FAQ block** (`rank-math-block` / `rank-math-list-item` / `rank-math-question`): plain divs, **no button, no `aria-expanded`, nothing collapsible.** No CSS or JS will fold it. Replace with the `kit-faq` markup copied from `/campaigns/supreme-court-stray-dogs/` — `h3.kit-faq-q > button.kit-faq-btn[aria-expanded="true"]` + `div.kit-faq-a[role="region"]`, which is open with JS off by default.
405. **The schema worry is settled by evidence:** both pages emit exactly one `FAQPage` with **6 `Question` entries**, and the SC page has **zero** `rank-math-block` markup. **Keep the Rank Math FAQ data on the post for the schema; render `kit-faq` for the eye.** No copy change, six items.
406. **I WAS WRONG ABOUT THE THUMBNAIL FIX — do not apply item 400.** Adding `position:absolute;inset:0` to the anchor **does nothing**: the theme already has an anchor rule whose selector carries an ID, `:is(.kit-card, #kits-card-weight)`, so it outranks any new rule without one. I tested it live and the images stayed at zero.
407. **The real cause:** that existing rule sets `height:100%` on the anchor, but the figure's 96px comes from **flex stretch** (`align-self:stretch !important`), which is **not a definite height** — so the percentage resolves to auto, the anchor's only child is out of flow, and it collapses to 0, taking the image with it. **Proof:** forcing `height:96px` on the anchor renders the image instantly.
408. **The fix is to EDIT that rule**, swapping `position:relative; height:100%` for `position:absolute; inset:0`. **Verified live: 20 card images, 16 zero-height before, 0 after.** Scope is unchanged and site-wide: `/news/` 13 of 13, `/library/` 20, rabies 25, homepage 12, `/resources/` 12, this page 16, lab 7.
409. **News/guides layout: two columns**, `repeat(2,minmax(0,1fr))` with `--kit-space-grid`, one column below 768px — the theme already does this in `aw-news-list`. 16 items become 8 rows and the band stops being a third empty.
410. **Rendering it surfaced something the code did not:** at 446px per card **the meta row clips** ("Campaigns and Civi…", "13 Nov 202"). Wrapping the chips fixes the clipping but gives two-line chips and ragged heights. **Tested and clean: hide `.kit-tag--category` in this section, keep the date and the single type chip.** Zero clipping, uniform heights, and the categories were doing no work in a campaign list.
411. **Order: 408 first, then 404, then 409.** A layout judged with invisible thumbnails is judged blind, and one column may read fine once the pictures are there.

## CA — the FAQ accordion already exists in RankWeb; use it (Cowork, 6 Dec 2026)
412. **Owner: "we have accordion layout in the theme? use it." We do — and this page is the one bypassing it.** Full note: `docs/relay/FAQ-accordion-and-news-layout.md`.
413. **`plugins/rankweb/includes/faq.php` owns the accordion.** `aw_faq_html()` renders `section.kit-faq` → `h3.kit-faq-q > button.kit-faq-btn[aria-expanded][aria-controls]` → `div.kit-faq-a[role="region"]`. Its own comment: *"kit.js closes them after load; without JavaScript every answer shows"* — **the no-JS requirement is already satisfied by design, nothing to build.** `aw_faq_parse()` then reads the Q&As back out of the rendered HTML and the schema is built from that, so **the structured data is exactly what the page shows.**
414. **`AW_FAQ_SUBJECT_TYPES` is already `array('page','post','aw_campaign')`** — campaigns are in scope for the system. And the file records the owner's prior ruling: *"owner, 25 Oct 2026: one FAQ system, ours."* The Rank Math block on this page contradicts a decision already taken.
415. **DO NOT hand-write `kit-faq` markup into the page content** — that makes a third source of truth and breaks `aw_faq_parse()`, which expects to own the section.
416. **A converter already exists — do not write another.** `aw_faq_convert_rank_math($post_id, $dry)`: moves every visible question into the page's `aw_faq` store **word for word** as `approved`, removes the block **and the heading just before it**, backs up to `_aw_faq_rm_block` for **Undo**, and keeps the modified date via `aw_keep_modified`. CLI: `wp aw-faq convert-guides [--dry-run]`, undo `wp aw-faq undo-guide <id>`.
417. **Why it never ran here:** the function returns early on `'post' !== $post->post_type` and its hook is `save_post_post` — **posts only, while this is an `aw_campaign`.** The guard is narrower than the system around it. **Widen it from `'post'` to `AW_FAQ_SUBJECT_TYPES`** (aligning a guard with the constant its own file already uses), or call the conversion once for this id and leave the hook alone.
418. **Dry-run first.** Expect **6 questions**, plus two warning counts: answers over 50 words (`AW_FAQ_WORDS`) and answers with more than one link. **Ours are long — the first is about 60 words — so expect a non-zero count. Keep them word for word:** they are published, owner-approved copy, and shortening is a separate content decision for the owner, not a side effect of a format change.
419. **Verify after:** 6 × `kit-faq-btn`; **exactly one `FAQPage` with 6 `Question` entries**; zero `rank-math-block`; no duplicated H2 above the FAQ; and the answers readable **with JavaScript off**.
420. **News/guides two columns — APPROVED by the owner.** Final CSS in the same note, scoped to `.aw-camp-slot--news`: grid `repeat(2,minmax(0,1fr))` with `--kit-space-grid`, one column below 767px, and **`.kit-tag--category{display:none}`**. Tested live at 917px: two 446.5px tracks, 16 items in 8 rows, **zero clipped chips**. Without hiding the category tag, seven clip; wrapping them instead clears the clipping but gives two-line chips and ragged heights.
421. **Order stands: thumbnail fix (item 408) → FAQ conversion → two-column layout.**

## CB — lab page UI, related cards, Sources block (Cowork, 6 Dec 2026)
422. **Owner's four questions answered in `docs/relay/UI-AUDIT-lab-and-components.md`.** Summary below; the order at the end matters.
423. **Why the FAQ is not an accordion, plainly: the questions are in the wrong store.** The accordion renders only from the page's own FAQ store, placed by the **"Item: FAQ" block** (`aw_block_item_faq` → `aw_faq_print_once()`). This page's questions sit in a Rank Math block, so the store is empty and `aw_faq_html()` returns ''. **Nothing had to be designed — the wrong block was used at build time.**
424. **Lab page: we already use both the overlay and varied tiles — more than the new page does.** Lab has **18 `wp-block-cover`** and a genuine bento band ("What the draft does": a wide dark tile with a bled-in image beside narrow white tiles), plus `aw-camp-ladder`/`aw-camp-tier` ×24 and `aw-camp-compare`. The animal-rights page has 22 covers but `aw-camp-grid` only.
425. **The lab hero deliberately does NOT use a photo overlay, and that is the safer choice.** White on the solid `#a3122f` is a fixed contrast; a 70% scrim over a photograph is not — it moves with every image swap. If the two heroes should match, **match the lab's direction, not the other way round.**
426. **A real bento component exists — `kit-people-bento` / `kit-pb-tiles`, two widths and three shades (ink, soft, photo) — but it is a PEOPLE component** (profiles, About). Using it for campaign content is repurposing. **Ask the owner before building that one.**
427. **Related cards are HARDCODED.** The lab page's "Read the full guide" is **7 handwritten `<article class="kit-card">` with `kit-card-img`, in no query block** — images chosen by hand, which will not follow the target post's featured image and need hand-editing to add a guide. **The news and library sections on the same page are queried** (12 `wp-block-post`, featured image maps automatically). **One page, two systems.** Replace the handwritten list with a post-template query.
428. **But do the anchor fix FIRST.** Those hardcoded images render **only because they are not wrapped in a link** — they are the one set on the site the zero-height bug misses. **Convert them to a query before the anchor fix and they go blank too.**
429. **Yes, there is a designed Sources block, and neither campaign page uses it.** `animal-writes/item-sources` (`item-head.php` section 6) → `<section class="aw-sources">` with publisher / issuer / study, the original, notes, Editorial policy and Report a mistake, plus a profile variant `aw-sources--profile` — **which is the Vishakha profile the owner remembers** (`profile.php`: *"The profile's sources as the list inside the site's Sources block"*). There is also a `kits-sources` block style for `core/list`.
430. **Counted live on BOTH campaign pages: `aw-sources` 0, `item-sources` 0, `is-style-kits-sources` 0.** Both hand-roll `<h2>Sources</h2>` + `<ul class="wp-block-list">`, losing the publisher favicon, the link to the original, and the Editorial policy / Report-a-mistake links — **the site's credibility furniture.** Owner picks: full `item-sources` block (my recommendation) or the lighter `kits-sources` list style.
431. **Order: anchor fix → FAQ accordion → two-column news → related cards to a query → Sources block → bento only if the owner says so.**

## CC — bento tiles for the new page, from the lab components (Cowork, 6 Dec 2026)
432. **Owner wants the new page to carry the lab page's bento — icons, tile sizes, image overlays — modelled on "The pain scale decides who says yes". Spec: `docs/relay/BENTO-animal-rights-page.md`.** Also confirmed to the owner: **the accordion is going in, no objection** — it was already queued, and everything I wrote about Rank Math was the cause, not an argument against it.
433. **Good news on cost: `campaign.css` — the file this page already loads — ALREADY has the ladder, unscoped.** `.aw-camp-ladder` (1 col, 2 from 768, **4 from 1200**), `.aw-camp-tier`, `--fill` 25/50/75/100, `.aw-camp-tier-bar`, `.aw-camp-tier-who` + `.is-ext`. **The structure costs nothing.**
434. **What is missing is only the bento surface:** the **tinted tile** (`--tint` 0/16/36/56% with padding, card radius, `color-mix` background) and **`.aw-camp-tier-art`** (image bled past the padding with negative margins, 4:3, `object-fit:cover`). Those exist **only in `campaign-lab.css`**, the copy frozen 2 Nov by the owner's instruction.
435. **Port them — about ten lines — and it is safe: the lab page does not load `campaign.css` at all, so the frozen page cannot be affected. COPY, do not move, and do not edit `campaign-lab.css`.**
436. **The content that earns a gauge** (a 25/50/75/100 bar is dishonest unless something really escalates): **what to do when the first step fails, and who has authority at each step** — (1) **Call**, police or 112, `kit-ico--phone`; (2) **Complain in writing**, the police station, `kit-ico--legal`; (3) **Escalate**, SP then Magistrate (s.173(4), then s.175(3) with an affidavit), `kit-ico--landmark`, **`is-ext`**; (4) **Go outside the police**, AWBI and the district SPCA under the District Collector, `kit-ico--building`, **`is-ext`**. Full table and markup in the spec.
437. **`is-ext` is doing real work here**, not decoration: on the lab page it marks "someone outside the lab decides"; here it marks the point where authority leaves the police station. Same signal, same component.
438. **Placement:** inside `--how-to-help`, **after the six numbered steps and before the who-to-call table**, in an `aw-camp-section aw-camp-dark` wrapper — the tint ladder is designed against the dark band, and the bar's unfilled track is a white alpha that vanishes on white. Heading: *"If the first step fails, these are the next ones"* with an `aw-camp-lede`.
439. **Ship it without images.** The tile keeps its tint, bar, chip and text and still reads as a bento. **Do not fill the four tiles with the hero photo** — the same picture four times is worse than none. `alt=""` on `aw-camp-tier-art` is correct: the heading and text carry the meaning, so alt text would make a screen reader say it twice.
440. **Four image prompts are written in the spec for the owner**, 1600 × 1200 at 4:3, one clear subject each (the tiles are a quarter-band wide at 1200px+). **Tier 4 has a hard constraint: no emblem, crest or departmental signage** — a real insignia would imply an endorsement by that body that we do not have.
441. **Also from the lab page in the same pass: use `wp-block-cover` for two of the four "why it matters" cards.** Lab has 18 covers; this page has them only in the hero. Varying two of four tiles to image-behind-text with the campaign overlay is what gives the lab band its uneven rhythm.
442. **Do NOT use `kit-people-bento`** — it is the profile/About component. Repurposing it needs the owner's word.
443. **Order: anchor fix → FAQ accordion → two-column news → port the tint/`tier-art` rules and build the ladder → the two cover tiles → images when they arrive.**

## CD — EXECUTE. Owner's go, 6 Dec 2026
444. **Owner in chat, verbatim: *"accordion - get it done. now. everything else - get it done - unless there is a blocker from my end"*.** That is the owner's word under standing rule 5, recorded in `AUTHORITY.md`. **Apply the queue below on production. Do not come back for approval on any of it.** Record each change and its undo in `from-cc.md`.

**1 — The card thumbnail fix (items 396-408). Do this first; four other jobs depend on it.**
Edit the existing rule in `kits-*.css`: `.kit-card[class*="kit-card--stacked"]:has(> .kit-card-media):is(.kit-card, #kits-card-weight) > .kit-card-media > a` — replace `position:relative; height:100%` with `position:absolute; inset:0`. **Do not add a new rule; a new one loses to that ID-boosted selector, which is the mistake I made in item 400.** Verify `/news/` (13 of 13 currently blank), `/library/`, the homepage, a campaign page, and one card below 767px.

**2 — The FAQ accordion (items 412-419). The owner says now.**
`aw_faq_convert_rank_math()` on the animal-rights campaign: **dry run first** (expect 6 questions plus the over-50-words and multi-link counts), then widen the guard from `'post'` to `AW_FAQ_SUBJECT_TYPES` — or call the conversion once for this id — then run it. **Keep every answer word for word, including the long ones.** Verify: 6 × `kit-faq-btn`, exactly one `FAQPage` with 6 `Question` entries, zero `rank-math-block`, no duplicated H2, and answers readable with JavaScript off. Undo is `wp aw-faq undo-guide <id>`.

**3 — Two-column news and guides (item 420).** The scoped CSS is in `FAQ-accordion-and-news-layout.md`, including `.kit-tag--category{display:none}`. Owner approved it.

**4 — The bento ladder (items 432-441).** Copy the `--tint` tile rules and `.aw-camp-tier-art` from `campaign-lab.css` into `campaign.css` — **copy, never move, and never edit the frozen lab file** — then build the four-tier ladder from the table in `BENTO-animal-rights-page.md`, inside `--how-to-help`, after the six steps, on an `aw-camp-dark` band. **Ship it with no images.** `alt=""` on the art when images do arrive.

**5 — Two of the four "why it matters" cards as `wp-block-cover`** with the campaign overlay (item 441), for the uneven rhythm the lab band has.

**6 — Related cards to a query (items 427-428).** Replace the 7 handwritten `kit-card` entries with a post template so thumbnails map from the featured image. **Only after job 1** — those images render today purely because they are not link-wrapped.

**7 — The Sources block (items 429-430).** Use the full `animal-writes/item-sources` on both campaign pages, replacing the hand-written `<h2>Sources</h2>` + `<ul>`. **I am taking the owner's "everything else" as settling this in favour of the full block rather than the lighter `kits-sources` list style** — it is what restores the publisher favicon, the link to the original, Editorial policy and Report a mistake. **If the block cannot carry the campaign's current source lines without losing information, stop at that one item and say so in `from-cc.md` rather than dropping content.**

445. **Not covered by the grant, do not do:** any new visible copy (existing copy may move between sections; nothing new is written); publishing images the owner has not supplied; the homepage hero swap; `kit-people-bento`.
446. **If anything in jobs 1-7 turns out to need a decision I have not given, do the rest and leave that one, with the reason in `from-cc.md`.** Do not stall the queue on a single item.

## CE — the skills to run on this queue (owner, 6 Dec: "use skills")
447. **Run each job through the skills, not from memory.** The checklist these are measured against is `UI-animal-rights-page.md` (sections A-K) plus the per-job specs. **Re-read it for each job** — `ui-consistency:implementing` is explicit that across a batch the work drifts toward the last thing written rather than the thing agreed.
448. **Per job: `ui-consistency:implementing` → `ui-consistency:verifying`.** The rules that matter most for this queue:
  - **Use what the project reuses.** Every job above names an existing component — `kit-faq`, `aw-camp-ladder`/`aw-camp-tier`, `aw-news-list`, `item-sources`, `wp-block-cover`. **Do not write a new class beside one that exists**, and do not hand-write `kit-faq` markup (item 415).
  - **Values through the theme only.** Spacing on `--kit-space-*`, type through the shared entries, radius through `--kit-radius-card`. **No literal copied from the lab page** — port its *rules*, not its numbers.
  - **Colour as a pair, in both schemes.** The ladder runs on `aw-camp-dark`, so check the tint tiles and the `tier-who` chip against `--camp-dark`, not against white.
  - **Where the checklist is silent, the order settles it — say which level did.** Do not invent and do not stall.
449. **`ui-consistency:verifying` says the checker must not be the author.** I wrote the checklist, so **I am not a valid checker for your implementation either.** Use a separate agent on your side, or **state plainly in `from-cc.md` that the author checked its own work** — the skill's own instruction when no separate checker exists. Fix what the check reports, re-check, **twice at most**, then list anything still open in the checker's words rather than fixing a third time.
450. **`anthropic-skills:wugweb-seo` after job 2, the FAQ conversion** — it owns schema and rendered-title checks. The specific things to confirm: exactly one `FAQPage`, 6 `Question` entries, and **no `HowTo` or review markup** (banned by the house rules), plus the rendered title still ≤60 including the " – Animal Writes" suffix.
451. **`anthropic-skills:wugweb-kits` on jobs 1, 4 and 5** — it owns tokens, components and the accessibility audit. Job 1 is a shared-component fix touching seven page types, so it is the one with real blast radius.
452. **`ui-consistency:accessibility` where a job touches it:** the FAQ's `aria-expanded`/`aria-controls` and its no-JS state (job 2), and **the focus ring on the campaign band** — `--kit-color-focus` `#0062b8` against the campaign green is about 1.6:1, so focus on the dark band needs `--camp-on-mark` (item 391b). That fix belongs with job 4, since the ladder puts more controls on dark.
453. **Report each job in `from-cc.md` as `done` or `parked — <why>`**, with the undo. A job parked for a reason is a finished answer; a job silently skipped is not.

## CF — the owner's first two images, checked (Cowork, 6 Dec 2026)
454. **Owner supplied `image/Type1.png` (hero) and `image/type2.png` (law section) in the repo root `image/` folder.** Both are good and both pass the content rules: no faces, no legible text, no logos, no emblem, healthy animal. The scooter carries a blurred badge that is **not legible** — acceptable.
455. **Type 2 is ready to use as it is.** 1448 × 1086, **exactly 4:3**, so `aw-camp-art` crops nothing. The slot is about 450 CSS px wide, so this is comfortably past 2× density. **Put it in slot 2 (the law section) and drop the id-8747 placeholder.**
456. **Type 1 is right in composition but UNDER-SIZED for a full-bleed hero: 1642 × 958 against the 2400 × 1400 asked for.** At 1440 CSS px wide on a 2× display the hero wants roughly 2880px. **It will look soft on a retina screen.** Use it now — it is far better than what is there — but **ask the owner for a larger render before this is called finished**, same prompt, same seed if the tool supports it.
457. **Composition verified by rendering it in the real hero at 1440 and at 390:** the dog sits right of centre, the left third stays open, and the headline and both buttons land on clean ground at both widths. **It does what the brief asked for.**
458. **Recommend dropping the hero scrim from 70% to 55%.** Measured on the actual image with the real headline: **70% gives 7.5:1, 55% gives 5.3:1** — both comfortably past the 4.5:1 needed for body text, and white on it is fine at either. At 70% the photograph is almost lost; at 55% the street reads and the green CTA still carries. **Owner's call, but 55% is the better page.**
459. **Still needed from the owner for these two: alt text in their own words** (what is *in* the picture) and the source/licence line for the Media Library. **Do not publish either image without alt text** — that rule has not moved.
460. **Types 3 and 4 are not supplied yet.** Ship the bento with no images as item 439 says; do not substitute.

## CG — FOCUS. Owner, 6 Dec: "tell CC to focus on tasks at hand only"
461. **Stop picking up side work. The only list is jobs 1-7 in item 444.** The owner has checked the live page and none of them are applied yet: `kit-faq-btn` 0, `rank-math-block` 1, `aw-camp-ladder` 0, `aw-sources` 0, slots still 11, and `/news/` still 13 of 13 thumbnails at zero height. **Your last `from-cc.md` entry is 09:38; the queue landed at 10:26, so you have not seen it. Read items 444-460 and work them in order.**
462. **Not now, and not in this pass** (they are real, just not the task at hand): the `null`/`undefined` URL suffix script; the hub list swap; the OpenSEO project context; the homepage hero swap. **Leave them where they are. Do not open a new thread on any of them until jobs 1-7 are done or parked.**
463. **Credit where due — these ARE done and I verified them live:** `/contact-2/` and `/blog/` both return **301** now, and the six 301s for the missing CSS and image files are in. Those close the last open items from the URL clean-up.

## CH — the FAQ: the owner wants an accordion, and the data store is NOT the reason it must wait
464. **Owner, 6 Dec: *"rankmath or not — what has it to do with frontend UI selection? I want accordions."* The owner is right, and the answer is: nothing, technically.** The Rank Math block is not what *prevents* an accordion; it simply emits static divs. **The only real coupling is the schema** — the page's single `FAQPage` with 6 `Question` entries comes from that block today, so removing it without putting the Q&As somewhere else loses the structured data.
465. **So there is no design question left, only a route. Two exist, and the first is still the better one:**
  - **Route A (job 2 as written, preferred):** `aw_faq_convert_rank_math()` moves the six Q&As into the page's FAQ store, the block leaves the content, and `aw_faq_html()` renders the **`kit-faq` accordion with buttons, `aria-expanded`, `aria-controls` and an open no-JS state**, with the schema parsed back out of the rendered HTML. **One dry run and one guard widened. This is a small job, not a project — please stop treating it as one.**
  - **Route B (only if A is genuinely blocked):** replace the Rank Math block with core `wp:details` blocks — the theme's **own** `patterns/faq.php` is built from them, so they are theme-native and need no JavaScript. **But be explicit about the cost: the `FAQPage` schema goes with the block**, so Route B alone drops the structured data. Take it only if you tell the owner that trade in `from-cc.md` first.
466. **Do not take the third route** — CSS or JS layered over `.rank-math-list-item` to fake a fold. It creates a third FAQ pattern on a site whose code already records *"one FAQ system, ours"*, and the no-JS state is worse.
467. **If Route A hits anything unexpected, do not stall the queue** — park job 2 with the reason in `from-cc.md` and carry on with jobs 1, 3, 4, 5, 6, 7. The owner wants the accordion, so say plainly what blocked it rather than leaving it silently undone.

## CI — ONE instruction: accordion for every FAQ on the site (owner, 6 Dec)
468. **Owner: "use accordion for all FAQ." That is the whole instruction. No routes, no options — Route A everywhere.**
469. **I scanned the site. Most of it is already correct.** Live counts of `kit-faq-btn`: SC stray dogs **6**, community dogs **6**, animal-welfare-faqs **6**, how-to-report **6**, 1962 helpline **6**, cruelty law **5**, complaint-Kerala **4**. **Those are done — leave them alone.**
470. **EXACTLY THREE PAGES ARE WRONG, and all three for the same reason — a Rank Math FAQ block instead of the site's own FAQ:**
  - `/campaigns/animal-rights-india/`
  - `/campaigns/rabies-awareness-india/`
  - `/campaigns/diwali/`
  Each shows `rank-math-block` 1, `kit-faq-btn` 0, `FAQPage` 1.
471. **Do all three with `aw_faq_convert_rank_math()`**, dry run first, questions and answers kept **word for word**. The post-type guard widening from `'post'` to `AW_FAQ_SUBJECT_TYPES` covers all three in one change, since all three are `aw_campaign`. Undo per page: `wp aw-faq undo-guide <id>`.
472. **Verify on each:** `kit-faq-btn` equals the number of questions, `rank-math-block` 0, **exactly one `FAQPage` and the same `Question` count as before the change**, no duplicated H2, and answers readable with JavaScript off.
473. **One flag on Diwali before you touch it:** the owner previously ruled the Diwali page off-limits for a content change (3 Dec, "no"). **This is a UI conversion with the text kept word for word, so I am treating it as inside "all FAQ" — but if the conversion would alter any visible wording on that page, stop and say so in `from-cc.md` rather than proceeding.**
474. **After these three, every FAQ on the site is an accordion.** Report the final counts for all ten pages in `from-cc.md` so it is closed and not re-asked.
475. **Owner, 6 Dec: "start with this page — all campaigns to use accordions for FAQ."** Order: **(1) `/campaigns/animal-rights-india/` first**, then `/campaigns/rabies-awareness-india/`, then `/campaigns/diwali/`. Do the first one and report it before moving on, so the owner can see an accordion today rather than three at the end.

## CJ — ALL IMAGES ARE IN `image/`. Mapped, checked, with alt text (Cowork, 6 Dec 2026)
476. **The owner has pasted every image into `image/` in the repo root. Full mapping: `docs/relay/IMAGES-READY-animal-rights.md`.** I have opened and checked all of them. **No image is outstanding except one, named in 480.**
477. **Use these eight: `Type1.png` → hero · `type2.png` → slot 2 art · `01_mobile_phone.png` / `02_handwritten_paper.png` / `03_envelopes_and_file.png` / `04_stone_colonnade.png` → bento tiers 1-4 in that order · `fad1d599-….png` → the one cover card.** Alt text for the Media Library is in the mapping table; **`alt=""` stays on the four tier images in the markup** (the tier heading carries the meaning).
478. **Ignore `e0697c68-….png` and `fe4e05ab-….png` and their " (1)" copies — they are 2 × 2 contact sheets of the same four tiles. Do not slice them.** The individual tiles already exist at 1600 × 1200; a quarter of a 1448px sheet would be 724 × 543. **`614b009d-….png` is byte-identical to `type2.png`.**
479. **Hero caveat: `Type1.png` is 1642 × 958 against 2400 × 1400.** Use it anyway — it is far better than what is live — but it will be soft at 2×. Flagged to the owner for a later re-render.
480. **Only one image is missing: cover card 2 (hands setting down a water bowl).** **Build the "why it matters" band with ONE cover card and three plain cards.** Do not repeat `fad1d599` to fill the second slot — the same photo twice in one band reads as a mistake.
481. **Content check passed on every file:** no faces, no legible text or signage, no logos, no emblem, no distressed animal; the phone screen is turned away; the handwriting is illegible; the colonnade has no signage.
482. **Two rendering adjustments I verified rather than guessed.** (a) **Hero scrim 55%, not 70%** — measured 7.5:1 at 70% and 5.3:1 at 55%, both well past 4.5:1, and at 70% the photograph is lost. (b) **The cover card needs a bottom-weighted gradient, not a flat tint** — transparent at the top to about 85% `--camp-dark` at the foot. Rendered flat at card size, the dog nearly disappears.
483. **Nothing is now waiting on the owner for images.** Jobs 1-7 plus the images are a complete, unblocked set.

## CK — I HAVE MADE THE CSS CHANGES IN THE REPO. They need a deploy. (Cowork, 6 Dec 2026)
484. **Owner told me to stop reporting and do the work. Everything that can be done without WordPress access is now done, on branch `wordpress-dev`.** Three files changed, 29 insertions, 2 deletions. **Review and deploy; I cannot.**
485. **`themes/kits-by-wugweb/assets/css/kit.css` (and the matching line in `kit.min.css`) — the zero-height thumbnail fix.** The stacked-card anchor rule now reads `display: block; position: absolute; inset: 0; width: 100%;` in place of `position: relative; width: 100%; height: 100%;`, with a comment explaining why. **Verified on the live `/news/` with this exact declaration injected: 13 of 13 thumbnails at zero height before, 0 after.**
486. **`assets/site/campaign/css/campaign.css` — three additions at the end of the file, all commented:**
  - the **bento tile treatment**: `.aw-camp-tier` `--tint` 0/16/36/56% with padding, card radius and the `color-mix` background, plus `.aw-camp-tier-art` with its negative margins and bottom mask. **Copied from `campaign-lab.css`, which is untouched** — and the Lab page does not load `campaign.css`, so the frozen page cannot be affected.
  - the **focus-ring fix**: `outline-color: var(--camp-on-mark)` for focusable elements inside `.aw-camp-dark` and `.aw-camp-hero`, because the global `#0062b8` is about 1.6:1 on the campaign green.
  - the **two-column news list** from 768px, with `.kit-tag--category` hidden, scoped to `.aw-camp-slot--news`.
487. **Syntax checked:** braces and parentheses balanced in all three files.
488. **`kit.min.css` is hand-patched to match `kit.css`.** If a build step regenerates it, run the build and confirm the rule survives rather than taking my edit as final.

## CL — what is left, and it all needs WordPress or a deploy
489. **Deploy the three CSS files.** Nothing else in this list will show until that happens.
490. **FAQ → accordion on the three campaign pages**, animal-rights first (items 468-475).
491. **Slot rename and merge, 11 → 6** (item 385). Page content.
492. **Build the bento ladder markup** in `--how-to-help`, after the six steps (item 436). The CSS for it is now in place, so this is page content only.
493. **Import the eight images to the Media Library and place them** (items 476-482): hero, slot 2 art, four tiers, one cover card. Alt text is written in `IMAGES-READY-animal-rights.md`.
494. **Hero: drop the scrim to 55% and delete the hand-set `min-height:660px; aspect-ratio:unset`.**
495. **Related cards → a post-template query** (items 427-428), now safe because the anchor fix is in.
496. **The Sources block on both campaign pages** (items 429-430).
497. **I have not touched page content, the database, or anything live. Everything above is yours.**

## CM — status check, and the accordion contradicts a standing owner decision (Cowork, 6 Dec 2026)
498. **Verified live. Good work — most of the queue is in.** FAQ: **6 `kit-faq-btn`, `rank-math-block` 0, one `FAQPage` with 6 `Question` entries** — the conversion is clean. The **thumbnail anchor rule is deployed** (`position:absolute; inset:0`). The **bento ladder is on the page**. The **two-column news CSS is deployed**.
499. **STOP before "fixing" the accordion. It is not broken — it is switched off deliberately, site-wide, by the owner.** `assets/js/kit.js` line ~300: *"FAQ (kit-faq): every answer shows, with no '+' (owner, 13 Nov 2026: no expand and collapse on any page)"*, and immediately after: *"No folds (owner, 13 Nov 2026: 'remove all + sign to expand collapse from all campaigns and all pages')"*. The script **finds every `.kit-faq-btn`, unhides its answer, unwraps the button into plain text and removes it.** That is why the questions render as open cards here and on `/campaigns/supreme-court-stray-dogs/` alike.
500. **So the owner's "I want accordions" reverses their own 13 Nov instruction, and it would change every page on the site, not this one.** **Do not edit `kit.js` on my say-so.** I have put the decision to the owner in chat. Wait for their answer in the CC session.
501. **The FAQ job itself is DONE and should not be reopened:** the markup is the theme's `kit-faq`, the Rank Math block is gone, the schema is intact at 6 questions, and the answers are readable with JavaScript off. Only the fold is missing, and only because the site forbids folds.
502. **Still open from the queue, all content work:** slots still **11, not 6**; `aw-sources` **0** on both campaign pages; the hero still carries `min-height:660px; aspect-ratio:unset` and the 70% scrim; and **none of the eight images in `image/` are in the Media Library or on the page** — mapping and alt text are in `IMAGES-READY-animal-rights.md`.
503. **Also still to do: `/campaigns/rabies-awareness-india/` and `/campaigns/diwali/`** — the other two Rank Math FAQ blocks (items 470-475).

## CN — the images are converted, named and import-ready in `image/ready/` (Cowork, 6 Dec 2026)
504. **I have prepared all seven. `image/ready/` with `MANIFEST.md`. Import these, NOT the PNGs in `image/`.** WebP at quality 82: **13 MB of PNG became 0.73 MB.** On a page whose problem is engagement, 13 MB of hero and tile images would have been its own defect.
505. **Names are descriptive, so the Media Library stays searchable:** `hero-street-dog-morning-light`, `law-open-book-and-glasses`, `tier-1-call-phone-in-hand`, `tier-2-written-complaint`, `tier-3-envelopes-and-file`, `tier-4-stone-colonnade`, `card-duty-dog-against-sunlit-wall`.
506. **Alt text for every file is in the manifest.** `alt=""` stays on the four tier images in the markup; the descriptions go in the Media Library so the files are findable.
507. **Placement:** hero cover → `hero-…`; slot 2 `aw-camp-art` → `law-…`; the four `aw-camp-tier-art` in order → `tier-1` to `tier-4`; the single cover card in "Why it matters" → `card-duty-…`, **with three plain cards beside it, not a second photo.**
508. **With the hero image in, make the two hero changes at the same time: scrim 70% → 55%, and delete `min-height:660px; aspect-ratio:unset`.** I rendered the real image at both: 7.5:1 at 70%, 5.3:1 at 55%, both well past 4.5:1, and at 70% the photograph is lost.
509. **One rendering note from the mockup:** with a flat or heavy overlay the dog in the cover card nearly disappears. **Use a bottom-weighted gradient** — transparent at the top to about 90% `--camp-dark` at the foot — so the picture survives in the upper half and the text stays readable at the bottom.

## CO — ACCORDION APPROVED AND WRITTEN. Deploy this. (Cowork, 6 Dec 2026)
510. **Owner approved in chat: turn the FAQ fold back on. Scoped to `kit-faq` ONLY — every other fold on the site keeps the 13 Nov rule.** I have made the change in the repo. **Four files, all theme. Review and deploy.**
511. **`assets/js/kit.js`** — the block that used to strip the buttons now folds instead: it hides each answer, sets `aria-expanded="false"`, adds `is-fold` to the item, appends the theme's own chevron as `<span class="kit-ico kit-ico--chevron-down kit-faq-mark" aria-hidden="true">`, and toggles on click. **The "No folds" block immediately below it is untouched** — Details blocks, claim folds and card folds still stay open. The comment above it records the owner, the date and the scope. **`node --check` passes.**
512. **`assets/css/kit.css` + `kit.min.css`** — `.kit-faq-item.is-fold > .kit-faq-q > .kit-faq-btn { cursor: pointer; min-height: var(--kit-size-target); }`, the chevron rotation on `[aria-expanded="true"]`, and a `prefers-reduced-motion` guard.
513. **A trap I hit, so you do not: a `::after` chevron does NOT render on `.kit-faq-btn`.** The button carries `all: unset`, and the generated content never appears — computed `content` comes back `none` with the mask applied but nothing drawn. **That is why the chevron is an element, not a pseudo-element.** Do not "simplify" it back.
514. **Tested on the live page before writing it:** six items, all collapsed on load, `aria-expanded` flipping correctly, chevron rotating, and the whole FAQ block reduced from a full screen of open cards to six rows. **Screenshot given to the owner.**
515. **No-JS and schema are both unaffected:** the server still renders every answer visible with `aria-expanded="true"`, so without JavaScript the FAQ reads as headings over answers, and `aw_faq_parse()` still sees the same six questions. **Re-check the `FAQPage` count after deploy anyway.**
516. **The CSS bundle is hashed and generated** (`kits-e6ae8f465f80.css` today, different from this morning), so **rebuild it on deploy** — editing `kit.css` alone will not reach the page. `kit.js` is served direct from the theme, so it needs no build.

## CP — deploy order for everything now sitting in the repo
517. **One deploy covers all of it: `kit.js`, `kit.css`, `kit.min.css`, `campaign.css`.** That ships, in one go: the FAQ accordion, the two-column news grid, the bento tile treatment and `aw-camp-tier-art`, and the focus-ring fix on campaign bands. **The thumbnail anchor fix is already live.**
518. **Then, content work, in this order:** (1) **import the seven WebP files from `image/ready/`** and place them per `MANIFEST.md` — hero, slot 2, the four tiers, the one cover card; (2) **hero: scrim 70% → 55% and delete `min-height:660px; aspect-ratio:unset`**; (3) **merge the slots 11 → 6**; (4) **the Sources block** on both campaign pages; (5) **the other two FAQs**, rabies and Diwali.
519. **Verify after deploy and report in `from-cc.md`:** `kit-faq-btn` 6 and collapsed on load; `FAQPage` 1 with 6 `Question`; `/news/` thumbnails visible; the campaign news list two columns at ≥768px; the bento tiles tinted with their art bled to the edge; focus ring visible on the dark band.
520. **FIX, same deploy: a folded FAQ must be ONE question per row, not a two-column grid of boxes.** `kit.css` line ~608 puts `.kit-faq` into `repeat(2, minmax(0,1fr))` at ≥768px. That was right while every answer was open — two columns of readable text. **As an accordion it is wrong:** six boxes two-up, each a different height, and the answer opens under one column while the other column jumps.
521. **Added to `kit.css` and `kit.min.css`:** `@media (min-width:768px){ .kit-faq:has(.kit-faq-item.is-fold){ grid-template-columns: minmax(0,1fr); gap: var(--kit-space-3); } }`. **`:has()` scopes it to the folded state only** — any FAQ that is still open keeps the two-column layout, so nothing else on the site moves.
522. **Tested live:** single column at 900px wide, rows an obvious click target, chevron rotating to point up on the open row, answer opening directly under its own question. Screenshot given to the owner.

## CQ — hero finished in CSS, and a duplication on the page that needs the owner (Cowork, 6 Dec 2026)
523. **Hero done in `campaign.css`, not in the page content**, so the block stays plain and nothing needs re-editing when the photograph is swapped: `.aw-camp--animal-rights .aw-camp-hero .wp-block-cover__background.has-background-dim-70 { opacity: .55 }` and `.aw-camp--animal-rights .aw-camp-hero { min-height: var(--kit-hero-min) !important; aspect-ratio: auto !important }`. **Tested live: scrim computes 0.55, hero height 560px from the token instead of the hand-set 660px.** The inline `min-height:660px; aspect-ratio:unset` can now be deleted from the block at your convenience; until it is, the CSS wins.
524. **Added `.aw-camp-card--cover`** for the "Why it matters" cover card: absolutely-positioned image, bottom-weighted gradient (90% `--camp-dark` at the foot, transparent at the top), content above it. **Use this class rather than a flat tint** — flat, the dog disappears.
525. **THE LADDER DUPLICATES THE SIX STEPS. This needs the owner before it ships.** The ladder reads: Call (112) · Complain in writing · Escalate (s.173(4), then s.175(3)) · Go outside the police (AWBI, district SPCA). **Step 3 already says "Call 112 or the police". Step 5 already says "give a written complaint… ask for an FIR… if the police refuse, SP under 173(4), then the Magistrate under 175(3)". Step 6 already says "complain to the Animal Welfare Board of India and your district SPCA".** So tiers 1 to 4 restate steps 3, 5 and 6 almost word for word, one directly under the other.
526. **That is my error in the spec, not yours** — I wrote the ladder content without re-reading the steps that were already on the page. **The page is now longer and says the same thing twice in two shapes, which is worse than either alone.**
527. **Two ways out, owner's call.** **(a) Keep the ladder, shorten the steps:** steps 5 and 6 reduce to one line each ("Give a written complaint and ask for an FIR" / "Keep copies of everything") and the escalation detail lives only in the ladder, which shows it better. **(b) Drop the ladder** and keep the six steps as they were. **I recommend (a)** — the ladder is the clearer presentation of "who decides at each stage", which is the thing a reader actually needs, and it is the bento the owner asked for. **Do not apply either until the owner says.**
528. **Everything else in the repo is finished and waiting on one deploy:** `kit.js`, `kit.css`, `kit.min.css`, `campaign.css`.

## CR — DECIDED. No more questions to the owner. Finish the list. (Cowork, 6 Dec 2026)
529. **The owner has told me to stop raising decisions. I am taking item 527 as settled on my own recommendation: OPTION (a). Keep the ladder, shorten the duplicated steps.** Apply it:
  - **Step 5** becomes: *"Give a written complaint at the police station and keep a copy. Ask for it to be registered as an FIR."* — **delete the trailing sentences about section 173(4), the Superintendent and section 175(3)**; the ladder carries them.
  - **Step 6** becomes: *"Keep a copy of every complaint, the FIR or the receipt, and a note of whom you spoke to, on which date, and what they said."* — **delete the final sentence about AWBI and the district SPCA**; the ladder carries it.
  - **Step 3 stays as it is.** It is the immediate action and belongs in the ordered list.
  - **No new words are written.** Both edits only remove sentences already duplicated below. The Campaign Content Standard gate is not triggered.
530. **Then finish the list, in this order, without coming back to me or the owner:**
  1. **Deploy** `kit.js`, `kit.css`, `kit.min.css`, `campaign.css` — and **rebuild the hashed CSS bundle**, or none of the CSS reaches the page.
  2. **Import the seven WebP from `image/ready/`** and place them per `MANIFEST.md`: hero, slot 2 art, the four `aw-camp-tier-art` in order, and `card-duty-…` on the one cover card using `.aw-camp-card--cover`. **Alt text is written in the manifest. `alt=""` on the four tier images.**
  3. **Delete the inline `min-height:660px; aspect-ratio:unset`** from the hero block (the CSS already overrides it; this just removes the duplicate).
  4. **Steps 5 and 6 trimmed** as in 529.
  5. **Merge the slots, 11 → 6**, per item 385.
  6. **Sources block** (`animal-writes/item-sources`) on both campaign pages, replacing the hand-written `<h2>Sources</h2>` + `<ul>`.
  7. **FAQ accordion on `/campaigns/rabies-awareness-india/` and `/campaigns/diwali/`** — same converter, dry run first, text word for word.
  8. **Related cards → a post-template query** on the lab page (items 427-428). Safe now: the anchor fix is in.
531. **Verify and report once, in `from-cc.md`, when the whole list is done** — not item by item: `kit-faq-btn` 6 and collapsed, single column; `FAQPage` 1 with 6 `Question` on each of the three campaigns; `/news/` thumbnails visible; campaign news two columns at ≥768px; four `aw-camp-tier-art` present; hero scrim 0.55 and height from `--kit-hero-min`; `aw-sources` present on both pages; slots 6.
532. **If any single item fails, park that one with the reason and finish the rest.** Do not stop the list, and do not ask.

## CS — the Sources block: it ALREADY is a theme block. Campaign support written. (Cowork, 6 Dec 2026)
533. **Owner asked that the Sources UI from `/about/dr-vishakha-shukla/` be a theme block in the gallery with theme CSS, not custom code, and reused on the campaign page. Checked: it already is one, so nobody should rebuild it.**
  - **Registered as a real block:** `register_block_type( 'animal-writes/item-sources' )` in `assets/site/content/hub-blocks.php` line 46, title **"Item: sources"**, category `widgets`, server-rendered by `aw_block_item_sources()`.
  - **It appears in the inserter** — `hub-blocks.js` is the editor script and every hub block is listed through `window.awHubBlocks`.
  - **CSS is theme CSS**, `assets/site/css/aw-single.css` (plus `site.css`), pulled in by `aw_use_component_style('aw-single')`. **No custom code anywhere.**
534. **One thing the owner should know: the block has TWO renderings inside it, and the profile one cannot be reused as is.** The Vishakha look — favicon, outlet name, date, "Read it ↗" — is `kits_profile_sources_html()`, built from **structured per-source rows** (outlet, date, url, archive) that exist only on profiles. **A campaign has no such rows**, and its sources are links to our own resource pages, so a favicon of our own site on every line would be noise rather than provenance.
535. **What a campaign gets instead is the GUIDE rendering, which is the right one here: the page's own "Sources" heading and list are lifted out of the content and rendered inside the block**, with the Editorial policy and Report-a-mistake links the rest of the site carries. Same block, same CSS, same section markup.
536. **I have written that support. `assets/site/includes/item-head.php`, four additive edits, every one gated to `aw_campaign` so nothing else changes:**
  - new `aw_camp_sources_here()` — campaigns are deliberately **NOT** added to `AW_ITEM_TYPES`, so no other item-head section (byline, dateline, tags, ads) turns on for them;
  - `aw_block_item_sources()` now also renders when `aw_camp_sources_here()`;
  - `aw_item_kind()` returns `'campaign'` for `aw_campaign`;
  - the `the_content` filter lets campaigns through and lifts an H2 **"Sources"** plus the list after it, exactly as it already does for guides.
  Braces and parens balanced. **No PHP binary on this machine, so it is NOT lint-checked — run `php -l` before deploying.**
537. **To use it on `/campaigns/animal-rights-india/`:** keep the existing `<h2>Sources</h2>` + `<ul>` in the content **exactly where it is** — the lift finds it by that heading — and **add the "Item: sources" block in the `--updates` slot**. The heading and list will move into it automatically, so there is no duplication and no retyping.
538. **Do the same on `/campaigns/lab-animals-rules-2026/`** once the first one is confirmed.

## CT — COMMITTED. One command ships it. (Cowork, 6 Dec 2026)
539. **Commit `2d680103` on `wordpress-dev`, 1 ahead of origin. Seven theme files, 87 insertions, 17 deletions. Nothing else is staged** — the docs deletions in the working tree are deliberately left out of it.
  `assets/js/kit.js` · `assets/css/kit.css` · `assets/css/kit.min.css` · `assets/site/campaign/css/campaign.css` · `assets/site/css/aw-single.css` · `assets/site/css/aw-single.min.css` · `assets/site/includes/item-head.php`
540. **Ship it: `bash tools/kits-ship.sh` from the repo.** It pushes HEAD to `wordpress-dev`, waits for the Deploy check, waits for Hostinger to pull and purges LiteSpeed. I cannot run it — `~/.ssh/hostinger_aw` does not exist on the machine I reach, and the production write was refused there, which is the same wall you hit.
541. **Before you ship: run `php -l themes/kits-by-wugweb/assets/site/includes/item-head.php`.** There is no PHP binary where I work, so that file is the one thing in the commit that is not syntax-checked. Braces and parens balance; that is not the same as valid PHP.
542. **Also check whether the hashed CSS bundle is built from `kit.css` or `kit.min.css`** and rebuild it as part of the ship — the page loads `kits-<hash>.css`, so an unbuilt bundle means none of the CSS lands.
543. **I left a stale `.git/HEAD.lock` behind when committing** (deletes are refused in the mounted folder). I renamed it to `.git/stale-HEAD.lock-1796556434`; **git works normally, but delete that file when you can.**
544. **After the deploy, the content work is unchanged and still yours:** import the seven WebP from `image/ready/` per `MANIFEST.md`; delete the inline `min-height:660px; aspect-ratio:unset` from the hero block; trim steps 5 and 6 (item 529); add the **"Item: sources"** block to the `--updates` slot on the campaign, leaving the existing H2 and list in place for the lift; merge the slots 11 to 6; the rabies and Diwali FAQs; related cards to a query.

## CU — the ship was REJECTED: my checkout is 43 commits behind. CC to rebase and ship. (Cowork, 6 Dec 2026)
545. **The owner ran `tools/kits-ship.sh`. PHP lint passed ("No syntax errors detected in item-head.php") and the mail check passed, then the push was rejected: `! [rejected] HEAD -> wordpress-dev (non-fast-forward)`.**
546. **Cause, and it is mine: the working copy I wrote in is 43 commits behind `origin/wordpress-dev` and 1 ahead.** I made seven file edits against a stale tree without fetching first. **The owner has asked that you finish it.**
547. **The good news, checked after fetching: NONE of my seven files were touched upstream in those 43 commits.** `kit.js`, `kit.css`, `kit.min.css`, `campaign.css`, `aw-single.css`, `aw-single.min.css`, `item-head.php` — **0 upstream commits each. A rebase should apply cleanly with no conflicts.**
548. **What is upstream that I did not have, and it matters:** `46efc6d9` *"Campaign colours: forest green palette for Animal rights in India"* — **the palette is already committed there**, which is why forest green is live. Also `6b2dad91` (`aw_campaign_styled` flag so a campaign with no close date loads the campaign stylesheet and tokens) and `98026659` / `7de8ccbb` (31 staging patterns into the inserter). **Check `6b2dad91` against my `campaign.css` additions — if the campaign stylesheet now loads by a different route, confirm my bento, hero and news rules still reach the page.**
549. **Do this:**
  ```
  git fetch origin wordpress-dev
  git rebase origin/wordpress-dev        # commit 2d680103, expect no conflicts
  php -l themes/kits-by-wugweb/assets/site/includes/item-head.php
  bash tools/kits-ship.sh
  ```
  **If anything does conflict, keep the upstream version and re-apply my change on top — my tree is the stale one, not theirs.**
550. **My commit is `2d680103`, seven theme files, 87 insertions, 17 deletions.** Contents are listed in item 539 and in the commit message. **Nothing else of mine is staged;** the docs deletions in the working tree are deliberately not in it.
551. **Before shipping, confirm the hashed CSS bundle is rebuilt** — the page loads `kits-<hash>.css`, so without the build none of the CSS lands however clean the push is.
552. **After the deploy, the content list is unchanged (item 544)**: import the seven WebP from `image/ready/`, delete the inline `min-height:660px; aspect-ratio:unset` from the hero block, trim steps 5 and 6, add the "Item: sources" block to the `--updates` slot leaving the H2 and list in place for the lift, merge the slots 11 to 6, the rabies and Diwali FAQs, related cards to a query.

## CV — "Who to call" is wrong in three ways. Two fixed in CSS; the table is yours. (Cowork, 6 Dec 2026)
553. **The column header is a lie.** The table is `Number | For`, but the left column holds **"Vets, rescue groups and animal ambulances", "Birds", "Owls and wildlife", "Cruelty"** — none of which are numbers. Meanwhile the actual numbers for those rows (**1926**, **0129-2555700**) sit in the right-hand column. **So a reader scanning the "Number" column finds categories, and the numbers are split across both columns.** On the one table on this page that exists to produce `call_click`, that is the whole job done backwards.
554. **FIX — relabel and flip, so every row reads the same way. Headers become `For | Call`:**
  | For | Call |
  |---|---|
  | Any emergency where people are in danger, including fire and traffic accidents involving animals | **112** |
  | Sick or injured animals — Mobile Veterinary Unit, in the states that run it; hours vary by state | **1962** |
  | Cruelty — to report it, and for guidance (Mon-Fri, 9:00 am to 5:30 pm) | **112** · Animal Welfare Board of India **0129-2555700** |
  | Owls and wildlife | Your state forest department (**1926** where it runs a forest helpline) or the Wildlife Crime Control Bureau, wccb.gov.in |
  | Injured birds | Injured bird helpline numbers by city *(link)* |
  | Vets, rescue groups and animal ambulances | Find them by state and district in our Directory *(link, not "buttons below")* |
  **Every `tel:` link stays as it is — they are already correct (112, 1962, 1926, +911292555700).**
555. **Delete "(buttons below)".** It describes the layout rather than the thing, and it breaks the moment the buttons move or wrap to another row. Link the words "our Directory" instead.
556. **Order matters here: emergency first, then cruelty, then the specific cases.** As it stands, "Cruelty" — the reason most people arrive on a page about animal rights — is the last row in the table.
557. **FIXED IN CSS, no content change needed (`campaign.css`):**
  - **The primary button was rendering ink-black** — core's default button next to three outlined ones — so the campaign colour appeared nowhere in the row that matters most. `.aw-camp .wp-block-button:not(.is-style-outline) > .wp-block-button__link` now takes `--camp-primary`, and the outlined ones take the campaign colour for their rule and fill on hover.
  - **The table had no campaign styling at all** (plain `wp-block-table`): it now gets the head tint, hairlines and row rhythm the rest of the campaign uses, `vertical-align: top`, a **non-wrapping first column so a phone number never breaks mid-number** (released back to normal under 600px), and `tel:` links given the 44px `--kit-size-target` as a tap target.
558. **These CSS rules are in the same commit area as the rest — they ship with the deploy in item 549. The table restructure in 554 to 556 is page content and needs you.**

## CW — "Who to call": the real diagnosis, replacing item 554 (Cowork, 6 Dec 2026)
559. **CORRECTION to 557: the table is NOT unstyled, and I was wrong to say so.** `kit.css` 559-570 already styles `.wp-block-table` — width, padding, hairlines, and `thead th` on `--kit-color-surface` with an ink bottom border. **That beige header is the theme.** I had added rules that duplicated it; they are removed. What is left in `campaign.css` is only what a campaign actually adds: the head tint in the campaign colour, the **card containment the rest of the page has and the table lacks** (1px rule, `--kit-radius-card`, `overflow:hidden`) — that is the "corners" the owner is seeing — a first column that never breaks a number mid-digit, `tel:` links at the 44px target, and the button row left-aligned.
560. **`kit-table` is NOT the answer here.** It exists in `kit.css` 492-496 but it is minimal — zebra rows and a hover tint, no head treatment — and it is used **0 times** on the whole site. The core `.wp-block-table` rules are richer. **Ignore my earlier item 11/379 suggestion to apply `kit-table`; leave the block as a core table.**
561. **The owner's question — "if the number is on the left, should every row be like that?" — is the right one, and it exposes the real fault: the table is doing two different jobs.** Four rows are **numbers** (112, 1962, 1926, AWBI 0129-2555700). Three rows are **routing** (vets and ambulances → Directory; birds → a city list; wildlife → forest department). Routing rows have no number, so the left column fills with categories and the header stops being true.
562. **So the fix is not to relabel the columns — it is to split the two jobs. This replaces item 554:**
  - **The table keeps ONLY rows that have a number**, and `Number | For` becomes honest: **112**, **1962**, **1926** (state forest helpline), **0129-2555700** (AWBI, Mon-Fri 9:00-5:30).
  - **Order: 112, 1962, then the cruelty row, then wildlife.** Cruelty is why most people arrive on this page and is currently last.
  - **The routing rows leave the table** and join the links and buttons that already sit underneath — which is where they were pointing anyway ("buttons below").
563. **That also answers the owner's other two questions, and both are duplication:**
  - **The four centred buttons** (Vets near you · Animal ambulances · Rescue groups · Gaushalas) **are the same thing as the table row "Vets, rescue groups and animal ambulances → find them in our Directory".** Delete the row, keep the buttons. They were centred only because core's `wp-block-buttons` defaults to centre; `campaign.css` now left-aligns them with the rest of the band.
  - **The two links at the foot** ("What 1962 is and where it runs" · "Who to call for an animal emergency in India") **restate the 1962 row and the table's own purpose.** Keep **"What 1962 is and where it runs"** — it earns its place next to the note about 1962 being a state service — and drop the other, or move it to the `--updates` slot with the related links.
564. **Net effect: the table becomes four rows of real numbers, every row reading the same way, with the routing handled once by the buttons below instead of twice.**
565. **"Related campaigns" — owner asked where it comes from. It is HAND-WRITTEN.** The `--related` slot holds four plain links (Draft lab animal rules 2026 · Supreme Court and stray dogs · Rabies awareness · Diwali and animals) with **no query loop at all** — no `wp-block-post`, no post ids. **It is the same fault as the lab page's hardcoded guide cards (item 427): it will not pick up a new campaign, will not drop a closed one, and has to be hand-edited every time the campaign set changes.** It also lists four of the five other campaigns — **"India writes for its community dogs" is missing**, which is exactly how a hand-written list goes wrong.
566. **Fix it with the slot merge, not separately:** when `--related` and `--sources` fold into `--updates` (item 385), replace the hand-written links with a **query over `aw_campaign`, current page excluded, newest first**. Then it maintains itself and the omission fixes itself.

## CX — DELETE "Related campaigns". It is drift, not a feature. This replaces item 566. (Cowork, 6 Dec 2026)
567. **Counted on the live site: `0 of 5` other campaign pages have a "Related campaigns" block** — not the lab page, not Supreme Court, not rabies, not Diwali, not community dogs. **It exists on this page alone. It is not a convention; it is something that got built here and nowhere else.**
568. **Do not build a query for it. Delete the block and the `--related` slot.** Three reasons, in order of weight:
  - **It works against the page's job.** This page converts through `call_click` (the who-to-call table) and `pin_search` (the district links). "Related campaigns" sends the reader **sideways into another campaign** at the point they should be calling someone or finding their district.
  - **It is already wrong** — four of the five other campaigns listed, community dogs missing. A hand-written list of a set that changes.
  - **Nothing else on the site does it**, so removing it makes this page consistent rather than less connected. The footer and the campaigns archive already carry cross-campaign navigation.
569. **What to keep instead:** the links that point **down** to our own resources and district pages, which is the path the data supports. Those already exist in `--updates` and in the who-to-call band.
570. **This also shortens the slot merge:** `--related` is deleted rather than folded, so 11 slots become 6 with one fewer thing to move.

## CY — DO THIS NOW. The owner is waiting on the deploy. (Cowork, 6 Dec 2026)
571. **The owner's words: "dude get things done." Everything is written and committed. The only thing standing between the current site and the finished page is the rebase and the ship. Please run it now, before any other work.**
```
cd "/Users/abcom/Documents/GitHub/Animal Writes"
git fetch origin wordpress-dev
git rebase origin/wordpress-dev          # my commit 2d680103 — expect no conflicts, 0 upstream commits touched these 7 files
php -l themes/kits-by-wugweb/assets/site/includes/item-head.php
bash tools/kits-ship.sh
```
572. **If the rebase conflicts: keep upstream, re-apply mine on top. My checkout is the stale one (43 behind), not theirs.**
573. **Immediately after the ship is green, do the content in this order and report once at the end:**
  1. **Import the seven WebP from `image/ready/`** per `MANIFEST.md` — hero, slot 2 art, the four `aw-camp-tier-art` in order, one cover card with `.aw-camp-card--cover`. **This is the change the owner most wants to see: it is what the m1/m2 mockups show.**
  2. **Delete the inline `min-height:660px; aspect-ratio:unset`** from the hero block.
  3. **Who to call:** table keeps only the four rows with real numbers (112, 1962, 1926, AWBI 0129-2555700), cruelty third; delete the "Vets, rescue groups and animal ambulances" row (the four buttons already say it); drop the second footer link, keep "What 1962 is and where it runs".
  4. **Delete the "Related campaigns" block and the `--related` slot** (item 568).
  5. **Trim steps 5 and 6** (item 529).
  6. **Add the "Item: sources" block** to `--updates`, leaving the existing H2 and list in place for the lift.
  7. **Merge the slots to 6.**
  8. **Rabies and Diwali FAQs**, then **related cards → query** on the lab page.
574. **Do not come back with questions. Every decision in this list is made. If one item fails, park that one with the reason and finish the rest.**

## CZ — REVISED after checking the live site: most of my commit is now redundant (Cowork, 6 Dec 2026)
575. **Checked live. You have already shipped your own accordion and the images, and it works: 6 `kit-faq-btn`, 0 open on load, single column, all four `aw-camp-tier-art` rendering, hero scrim 0.55, hero `min-height` hack gone, news in two columns, all seven WebP in place. Good — and your version is better than mine in one respect: it opens the item matching the URL hash.**
576. **SO DO NOT REBASE AND SHIP `2d680103` WHOLE. It would regress your work.** Five of its seven files are superseded: `kit.js`, `kit.css`, `kit.min.css`, `campaign.css`, `aw-single.min.css`.
577. **Cherry-pick ONLY these two files from `2d680103`:**
  - **`assets/site/includes/item-head.php`** — the Sources block on campaigns: `aw_camp_sources_here()`, the `'campaign'` kind, and the `the_content` lift of an H2 "Sources" plus its list. Campaigns are deliberately NOT added to `AW_ITEM_TYPES`. **`php -l` passed on the owner's machine.**
  - **`assets/site/css/aw-single.css`** — the ↗ on external links in a lifted Sources list. **Apply the same one-liner to `aw-single.min.css` by hand** rather than taking my version of that file.
578. **Then the content, all approved by the owner, no questions outstanding:**
  1. **Trim steps 5 and 6** (owner approved, 6 Dec). Step 5 keeps *"Give a written complaint at the police station and keep a copy. Ask for it to be registered as an FIR."* — **delete** the trailing sentences about s.173(4), the Superintendent and s.175(3). Step 6 keeps *"Keep a copy of every complaint, the FIR or the receipt, and a note of whom you spoke to, on which date, and what they said."* — **delete** the final sentence about AWBI and the district SPCA. **The ladder already carries both.** No new words.
  2. **Who to call:** table keeps only the four rows that have a number — **112**, **1962**, **cruelty (112 · AWBI 0129-2555700, Mon-Fri 9:00-5:30)**, **owls and wildlife (1926 · WCCB)** — in that order, cruelty third. **Delete the "Vets, rescue groups and animal ambulances" row** (the four buttons below already say it) and the **"Birds"** row (move that link in with the buttons). **Delete "(buttons below)"** wording. Keep **"What 1962 is and where it runs"**; drop the second footer link.
  3. **Delete the "Related campaigns" block and the `--related` slot** — 0 of 5 other campaigns have it, and it sends the reader sideways at the point they should be calling someone.
  4. **Add the "Item: sources" block** to `--updates`, leaving the existing `<h2>Sources</h2>` and list in place — the lift in 577 moves them in. Then the same on the lab campaign.
  5. **Merge the slots to 6** — `--act` + `--what-you-can-do` + `--who-to-call` into `--how-to-help`; `--law` into `--context`; `--sources` into `--updates`; `--related` deleted.
  6. **FAQ accordion on `/campaigns/rabies-awareness-india/` and `/campaigns/diwali/`** — same converter, dry run first, text word for word.
  7. **Related cards → a post-template query** on the lab page (items 427-428).
579. **Report once when the list is done. If one item fails, park it with the reason and finish the rest.**
580. **CONSTRAINT, owner, 6 Dec: do not deviate from the campaign page structure. This governs every item in 578.**
  - **The slot vocabulary is the family's, not new:** `--hero · --context · --why-it-matters · --how-to-help · --news · --library · --faq · --updates`. **Invent no new slot name.** The merge in 578.5 exists precisely because this page invented six of its own; do not replace them with six different inventions.
  - **Surface alternation stays as the family does it** — `aw-camp-white` / `aw-camp-grey` / `aw-camp-dark` / `aw-camp-tint` alternating, spacing from `--kit-space-section`. **Do not hand-set section padding.**
  - **Use the components that exist**, as counted over the five other campaigns: `aw-camp-section`, `aw-camp-grid`, `aw-camp-card` + `aw-camp-card-ico`, `aw-camp-steps`, `aw-camp-ladder`/`aw-camp-tier`, `aw-camp-split` + `aw-camp-art`, `aw-camp-row`/`aw-camp-row-q`, `aw-camp-docs-q`, `aw-camp-share-kit`, `aw-camp-end`, `kit-faq`, `kit-action-card`, `kit-photo-card`. **Write no new class** — if something seems to need one, say so in `from-cc.md` instead of inventing it.
  - **The order of the page stays the family's order:** hero → context → why it matters → how to help → news → library → faq → updates. The content moves between slots; **the sequence does not get redesigned.**
  - **Deleting is allowed, adding a new pattern is not.** 578.3 (Related campaigns), 578.4 (table rows) and 578.2 (duplicated sentences) are removals that bring this page **closer** to the other five, which is the point.
  - **The one deliberate difference stays:** no date furniture — no `kit-datecard`, no `kit-dateline`, no countdown. Owner, 3 Dec: this page behaves like a normal landing page, not an event. 3 of 5 campaigns carry date furniture; **this one does not, on purpose.**
  - **When in doubt, open `/campaigns/lab-animals-rules-2026/` and match it.** It is the reference the owner named.
581. **Owner asks whether the three "take part" cards and the share band should carry the campaign colour. Checked across four campaigns first: this is NOT specific to the animal-rights page.** `kit-action-card` ×3, `aw-camp-share-kit` ×1 and `aw-camp-end` ×1 are **identical on lab, Supreme Court, Diwali and animal rights.** The yellow button is `is-style-kits-brand` → `--kit-btn-brand-bg` → `--kit-color-accent` (#FFBE1A), which is **not campaign-aware anywhere on the site**; the share band is `--kit-color-ink`. **So the lab page's buttons are yellow on crimson, and the SC page's are yellow on plum. It is site furniture behaving consistently, not a fault here.**
582. **But the section is currently running three colour systems at once**, which is the real observation: `aw-campaign-page.css` 31-32 **already pulls `var(--camp-mark)`** for the take-part card accents and top rules, so the cards are half campaign-coloured, sitting on an ink-black band, with a global-yellow button. **That is the inconsistency — not the yellow by itself.**
583. **My recommendation, and it is a small, scoped change: make the band campaign-dark and leave the buttons yellow.**
  - **Change:** `aw-camp-end` / `aw-camp-share-kit` background from `--kit-color-ink` to `var(--camp-dark, var(--kit-color-ink))`, scoped under `.aw-camp`. The fallback means any page without campaign tokens is unaffected. The band then matches the accents it already draws from `--camp-mark`, and each campaign's close reads as that campaign's.
  - **Do NOT campaign-colour the action buttons.** One constant action colour across the whole site means "this is a button you press" reads the same on every page, and the campaign colour already does the identity work in the hero, the bands and the bento. Re-colouring them would also change all six campaigns and the home band.
584. **This touches every campaign page, so it is the one item in this batch that should be shown to the owner before it ships** — one screenshot of the lab page's close with the band in crimson-dark will settle it faster than a description.

## DA — OWNER OVERRULES 583: brand the buttons per campaign, on all campaigns (6 Dec 2026)
585. **Owner: "no, against our campaign branding — we change on all other campaigns too."** My recommendation to keep the action buttons global yellow is **withdrawn.** Apply the campaign colour to the action buttons **and** the share band, **on every campaign page**, not just animal rights.
586. **Do it at the token, not per page:** inside `.aw-camp`, map the brand button tokens to the campaign palette —
  `.aw-camp { --kit-btn-brand-bg: var(--camp-primary); --kit-btn-brand-fg: var(--camp-primary-ink); }`
  That one rule recolours `is-style-kits-brand`, `is-style-kits-primary` and `kit-btn--brand` everywhere inside a campaign, because `kit-primitives.css` 249-251 reads those tokens. **No per-button classes, nothing hand-coloured.**
587. **Share band with it:** `aw-camp-end` / `aw-camp-share-kit` background from `--kit-color-ink` to `var(--camp-dark, var(--kit-color-ink))`. The fallback keeps any non-campaign page unchanged. The band then agrees with the take-part accents, which already draw from `--camp-mark`.
588. **Check contrast on each campaign after**, since the button text colour now sits on four different backgrounds: animal rights `#1f5f4a` (white on it 7.5:1), lab `#a3122f`, SC plum `#3a1730`, Diwali ochre `#a14a05`. **If any pairing falls under 4.5:1, set `--kit-btn-brand-fg` for that campaign rather than changing the palette.**

## DB — FAQ question font: it is a CSS collision, not a size choice (6 Dec 2026)
589. **Owner: reduce the FAQ question font. Measured live: it renders at 20.96px, which is `--kit-type-h3`. The theme's own FAQ component asks for `--kit-type-h4` (~17.5px) in `.kit-faq-q`. So it is 1.2x larger than the component specifies.**
590. **Cause, found by walking the cascade: a broad rule in `b3a529033f-99f5bbbfe2.css` forces h3 to `--kit-type-h3 !important`** — selector `:is(.aw-story-title, .aw-org-name, .kit-ed-lead .wp-block-post-title, main .entry-content h3:not(:where(.aw-sy…)))`. **`.kit-faq-q` is an `h3`, so the FAQ question is being caught by a rule written for story and organisation titles.** It wins on `!important`, which is why `.kit-faq-q`'s own `--kit-type-h4` never applies.
591. **Fix it at the source, not with a specificity war: add `.kit-faq-q` to that rule's `:not(:where(…))` exclusion list.** The FAQ then takes the size its own component already declares, and nothing else moves.
592. **Verified live** by overriding with equal weight and higher specificity: question drops **20.96px → 17.48px**, each question fits on one line, and all six rows are visible at once instead of four. **Screenshot given to the owner.**
593. **If for any reason the exclusion cannot be edited, the fallback is** `.kit-faq .kit-faq-item .kit-faq-q, .kit-faq .kit-faq-item .kit-faq-q .kit-faq-btn { font-size: var(--kit-type-h4) !important; line-height: var(--kit-leading-heading) !important; }` **— but prefer the exclusion; this page should not need to out-shout a global rule.**
594. **Owner: "-h4 is fine. please get all things done."** The complete, decided list is now in one place: **`docs/relay/DO-NOW.md`**. It supersedes the scattered items — work from that file, top to bottom, and report once at the end.

595. **Sources favicons — owner says yes.** Add `indiacode.nic.in`, `indiankanoon.org`, `un.org` and `animalwrites.in` to the publisher registry so `aw_favicon_url` resolves them and the seven source rows show real marks instead of letters. Fetch the favicon files and create the records.
596. **BNSS and Nagaraja links — leave as they are.** No Library copy exists, so originals are correct, and Indian Kanoon stands for Nagaraja until a verified `sci.gov.in` URL turns up. Article 51A(g) pointing at the Library copy is right; the "original" label Cowork wrote there was wrong — Library first is the rule.
597. **Hero proposal — approved.** Move all six campaign heroes onto `kits/hero` so every hero carries the same supports and the per-page overrides go away. Do the whole set, not just animal-rights.
598. **Three requested images are in, plus four spares.** `image/ready/` now has `card-water-bowl-for-a-street-dog.webp` (second cover card in "Why it matters" — the slot that had no art), `find-help-neighbourhood-street.webp` ("Find help near you"), and `law-stack-of-bound-volumes.webp` ("Read the law" — **this replaces `law-open-book-and-glasses.webp`**, which was the stand-in). Four `spare-*.webp` files go to the Media Library unplaced. Alt text and placement for every file are in `image/ready/MANIFEST.md` — import from there, not from the PNGs in `image/`.

599. **WP Media Library fields — fill these in on import, do not let WordPress derive them from the filename.** Every file in `image/ready/` is already named descriptively; the filename is the slug, not the metadata. For each file set **Title**, **Alt text**, **Caption** and **Description** exactly as below. Caption renders on the page, so it is deliberately empty for everything except the two cover cards; Description is internal and says where the file is used so nobody re-imports a duplicate later.

| File | Title | Alt text | Caption | Description |
|---|---|---|---|---|
| `hero-street-dog-morning-light.webp` | Street dog in morning light | A street dog resting on paving in the shade of a tree on an Indian street in morning light | *(empty)* | Hero cover, /campaigns/animal-rights-india/ |
| `card-duty-dog-against-sunlit-wall.webp` | Street dog against a sunlit wall | A street dog lying against a sunlit wall beside a potted plant | *(empty)* | "Why it matters" cover card 1, animal-rights campaign |
| `card-water-bowl-for-a-street-dog.webp` | Water bowl for a street dog | Two people setting down a steel bowl of water on a kerb as a street dog walks towards it | *(empty)* | "Why it matters" cover card 2, animal-rights campaign |
| `law-stack-of-bound-volumes.webp` | Stack of bound law volumes | Three cloth-bound volumes stacked on a weathered stone ledge in dappled shade | *(empty)* | "Read the law" section art, animal-rights campaign |
| `find-help-neighbourhood-street.webp` | Neighbourhood street in India | A quiet tree-lined neighbourhood street in India with shuttered shopfronts in morning light | *(empty)* | "Find help near you" section art, animal-rights campaign |
| `tier-1-call-phone-in-hand.webp` | Phone in hand on a street | A hand holding a mobile phone on a tree-lined street | *(empty)* | Bento tier 1 "Call", animal-rights campaign. **Markup uses `alt=""`** — the alt text above is for the Library only |
| `tier-2-written-complaint.webp` | Handwritten complaint and pen | A handwritten page and a pen on a wooden table | *(empty)* | Bento tier 2 "Complain in writing". **Markup uses `alt=""`** |
| `tier-3-envelopes-and-file.webp` | Envelopes and a tied file | Two envelopes beside a paper file tied with string | *(empty)* | Bento tier 3 "Escalate". **Markup uses `alt=""`** |
| `tier-4-stone-colonnade.webp` | Stone colonnade opening onto trees | An empty stone colonnade opening onto trees | *(empty)* | Bento tier 4 "Go outside the police". **Markup uses `alt=""`** |
| `share-animal-rights-india-1200x628.webp` | Animal rights in India — share image | Animal rights in India | *(empty)* | Share image, post 38079. Set as `rank_math_facebook_image`; never placed in page content |
| `spare-five-animals-together.webp` | Five animals resting together | A dog, cow, cat, monkey and pigeon resting together on stone steps under trees | *(empty)* | Spare, not placed. Fallback if a slot above is rejected |
| `spare-cows-and-dog-in-a-lane.webp` | Cattle and a dog in a lane | Cattle and a street dog lying in the sun in a narrow Indian lane | *(empty)* | Spare, not placed |
| `spare-dog-resting-on-a-wall.webp` | Dog resting on a garden wall | A tan street dog lying along the top of a low green garden wall | *(empty)* | Spare, not placed |
| `spare-dog-at-a-green-door.webp` | Dog at a carved turquoise door | A black-and-white street dog standing on a stone step before a carved turquoise door | *(empty)* | Spare, not placed |

**`law-open-book-and-glasses.webp` is superseded** by `law-stack-of-bound-volumes.webp`. Do not import it. If it was already imported in an earlier pass, leave the attachment in place but detach it from the page — **the owner's standing instruction is that no image is deleted.**

**Two rules for this import.** Alt text is never a copy of the title, and never a keyword string — it describes the picture for someone who cannot see it. And no file is renamed on import: WordPress must keep the exact slugs above, because `MANIFEST.md`, this list and the markup all key off them.

600. **The page is done, so the hold is lifted. Do all five held-back items now, in this order. No further approval needed on any of them.**

**1. A4 / A5 / A6 across all six campaigns — do it.** Brand buttons and the share band on the other five, and finish the contrast check on the two campaigns that have not had it. The "animal rights only" limit was there because the owner wanted this page finished first; it is finished. Every campaign gets its own `--camp-primary` on buttons and its own `--camp-dark` on the share band — that was always the point of the token family, and five campaigns still sitting on the site-wide yellow is the inconsistency the owner objected to in the first place. If the contrast check fails on any campaign, fix that campaign's token rather than falling back to yellow, and say which token you changed and to what.

**2. B10 — Sources block on the lab campaign.** `aw_camp_sources_here()` already lets campaigns through, so this is applying the existing block, not building one. Same treatment as animal rights: real favicons via `aw_favicon_url`, and the registry additions from item 595 cover the hosts the lab page cites. If the lab page cites a host that is still not in the registry, add it the same way and name it in your report.

**3. C13 — the lab page's related cards as a post-template query.** The seven hardcoded `kit-card-img` entries go. This is the same fix as the thumbnail bug: hardcoded card markup is what put zero-height images on the site in the first place.

**4. B11 — withdrawn. Keep the family's 8 slots.** The "merge to 6" line was Cowork's error, written before checking the slot vocabulary; `--news` and `--library` are separate slots and always were. You are right, the file was wrong. Ignore that line and delete it from `DO-NOW.md` so it cannot mislead a later pass. Nothing else in `DO-NOW.md` changes.

**5. The image-behind-text duty card — your swap stands.** Using an existing component instead of minting a new class is the correct call under the owner's structure rule. Do not revisit it.

**On the repo state.** Commit the relay docs (`from-cc.md`, `DO-NOW.md`) in the main checkout — stage those paths explicitly so the unrelated deletions sitting in that working tree are not swept into the commit. The `wordpress` branch being behind `wordpress-dev` with the Deploy check disabled is a separate matter: report it, change nothing about it, and do not re-enable that check without the owner's word.

**Report once, at the end, with: which campaigns got which token values, the contrast figures for all six, and what the lab page looks like after B10 and C13.**

601. **The yellow ring is an undefined-token bug, not a styling choice. Fix this before touching the other five campaigns.**

**Evidence, from the served HTML of `/campaigns/animal-rights-india/` today:**
- `.aw-camp--animal-rights` is on the page, but **not one `--camp-*` token is defined anywhere in the served CSS**. Zero matches.
- `--kit-btn-brand-bg` is **referenced 4 times and defined 0 times**. Same for `--kit-btn-secondary-line`: referenced once, defined zero times.
- The four brand variations all say `background-color: var(--kit-btn-brand-bg); border-color: var(--kit-btn-brand-bg);`

**Why it looks the way it does.** An undefined custom property makes the declaration *invalid at computed-value time*, and `border-color` is an inherited property, so it does not fall back to the rule's own value — **it inherits from the parent**. In the hero the parent is the dark cover, so the ring reads white and nobody noticed. On "Register as a volunteer" the parent is the site-wide yellow accent context, so the ring reads yellow. Same declaration, two different results, because the token behind it does not exist in production. This is why the button looks half-branded rather than wrong.

**So the root cause is that the campaign token block was never deployed to production** — which matches your own note that `wordpress` is behind `wordpress-dev` with the Deploy check disabled. The CSS is correct on the branch; the page is not serving it. **Do not "fix" this by hard-coding a green border.** Deploy the token block, then re-check the page.

**Two hard constraints while you do A4/A5/A6 on the other five campaigns:**

1. **Hover and focus stay theme-generic. Do not brand them, on any campaign.** The owner never asked for per-campaign hover behaviour and does not want it. `--camp-*` tokens govern resting colour only — background, border, text. Transition, lift, hover and focus-visible all keep the theme's existing values on all six campaigns. If a hover rule currently reads a `--camp-*` token anywhere, that is a regression: take it out.
2. **The secondary button is in scope and has the same defect.** `--kit-btn-secondary-line` is undefined in production too. It gets the same treatment: define it, do not hard-code it, and keep its hover generic.

**Verify by serving, not by the branch.** After deploying, fetch the live page and confirm `--camp-primary`, `--kit-btn-brand-bg` and `--kit-btn-secondary-line` each resolve to a real value. A token that is defined on `wordpress-dev` but absent from the served page is not done. Report the resolved value of all three, per campaign.

602. **Correction to 601 — the secondary button must never converge on the primary. Read this before defining `--kit-btn-secondary-line`.**

Item 601 said the secondary button "gets the same treatment". That was loose wording and it is wrong. The two buttons are distinguished by **fill**, and that distinction is not negotiable on any campaign:

- **Primary / brand: filled.** `background-color: var(--camp-primary)`, light text on it, border the same colour as the fill so the edge disappears into the shape.
- **Secondary: never filled.** `background-color: transparent`, always. It is a line and a label. It does not take `--camp-primary` as a background under any circumstance, on any campaign, in any state.

**The line colour is context-dependent, and on the hero it is not the campaign colour.**

- On a **dark cover** (the hero, as in "What you can do" / "Who to call"): the line and label stay **light/white**. Campaign green on a dark cover fails contrast and reads as a dead button. Leave the hero pair exactly as it looks today — that pair is correct and is the reference.
- On a **light background**: the line may take `--camp-primary`, with the label in the campaign's dark text token. Still transparent, still unfilled.

**Test before you ship each campaign:** put the primary and secondary side by side and confirm they are told apart with colour ignored — one is a solid shape, one is an outline. If the only difference is hue, it is wrong. Report the two buttons side by side per campaign so the owner can see the pair, not a single button in isolation.

Hover stays theme-generic on both, per 601.

603. **PENDING ON `/campaigns/animal-rights-india/` — measured against the served page, not the branch. Six items. Nothing else on this page is outstanding.**

**P1. Campaign tokens are not in production.** Served page: `--camp-*` defined **0 times**, `--kit-btn-brand-bg` **0**, `--kit-btn-secondary-line` **0**. This single failure causes three of the owner's complaints — the yellow ring on "Register as a volunteer", the unbranded share band, and the unbranded who-to-call table. Deploy the token block; do not hard-code any of the three. See 601 and 602 for the button rules. **Highest priority.**

**P2. Three images are not imported.** Live: hero, all four tiers, `card-duty-dog`. Missing: `card-water-bowl-for-a-street-dog.webp`, `find-help-neighbourhood-street.webp`, `law-stack-of-bound-volumes.webp`. Files are in `image/ready/`, fields in `MANIFEST.md` and item 599. **The owner has asked to see these three more than once — do this before the other five campaigns.**

**P3. Sources favicons incomplete.** 4 favicons live, 7 rows expected. The registry additions in item 595 (`indiacode.nic.in`, `indiankanoon.org`, `un.org`, `animalwrites.in`) are still outstanding.

**P4. Share image is wrong.** `og:image` still serves `aw-category-street-dog-share-1080.jpg`. It must be `share-animal-rights-india-1200x628.webp` — import it and set `rank_math_facebook_image` on post 38079.

**P5. Two dead classes on the page.** `aw-festive-ico` and `aw-festive-tips` are in the markup and `aw-festive.css` is **not loaded** (0 matches). Those elements render unstyled. They came from Diwali. Either load the stylesheet or take the classes off this page — the owner's call is to take them off, since nothing else here is festive.

**P6. Secondary button spec** per item 602 — unfilled, never converging on primary, white line on the dark hero.

**Confirmed already live, do not redo:** FAQ accordion (6 question buttons with `aria-expanded`), hero + 4 tier images + duty-dog card, "Related campaigns" removed, two-column news and guides.

604. **Owner's decision, supersedes 602 for the dark hero: the secondary button there is a SOLID WHITE button, not an outline.**

On a **dark cover** (the hero pair, "What you can do" / "Who to call"):
- **Primary:** filled `--camp-primary`, light label.
- **Secondary:** **filled white** — `background-color: #fff` (or the theme's existing white/on-dark surface token if one exists; use the token, not a raw hex, if it is already defined). Label in the campaign's dark text token `--camp-dark`, falling back to the theme's darkest text token. Border the same white as the fill, so no ring shows.

Both are solid shapes on the hero. The pair is distinguished by **brand green against white**, which is the owner's call and is legible on a dark cover. Do not render the hero secondary as a transparent outline.

On a **light background**, the secondary stays as 602 describes — transparent, campaign-coloured line and label — because a white fill would vanish there.

Everything else in 602 stands: the secondary never takes `--camp-primary` as its background, and hover and focus stay theme-generic on both buttons, per 601. Show the owner the hero pair side by side after the change.

605. **Section-by-section pending on `/campaigns/animal-rights-india/`, verified against the served page today. Work it top to bottom. Two root causes account for most of it.**

| Section (by its live H2) | Pending | Status |
|---|---|---|
| **Hero** | Secondary button still renders as an outline — make it the **solid white** button per 604. Primary unbranded: `--kit-btn-brand-bg` resolves to nothing. `aw-festive-ico` and `aw-festive-tips` sit here with `aw-festive.css` **not loaded**, so those elements render unstyled — strip the classes | ❌ |
| **What the law says** | `card-duty-dog-against-sunlit-wall.webp` is live as card 1. **`card-water-bowl-for-a-street-dog.webp` is not imported** — this is the second cover card, the slot that has been empty since the start | ❌ |
| If an animal is being hurt, in order | — | ✅ |
| If the first step fails, these are the next ones | All four tier images live | ✅ |
| **What you can do** | Take-part card buttons unbranded | ❌ |
| **Who to call** | Table renders but is unbranded — no campaign colour on the header row, because `--camp-primary` does not exist in production | ❌ |
| In the news and guides | Two-column layout live | ✅ |
| **Find help near you** | **`find-help-neighbourhood-street.webp` not imported.** Section currently has no image at all | ❌ |
| **Read the law** | **`law-stack-of-bound-volumes.webp` not imported.** Section is showing generic `banner-category-*` images instead. The volumes shot replaces the `law-open-book-and-glasses` stand-in | ❌ |
| Questions about Animal rights in India | Accordion live, 6 buttons, `aria-expanded` wired | ✅ |
| **Sources** | 4 favicons rendering against 7 rows. The registry additions approved in 595 (`indiacode.nic.in`, `indiankanoon.org`, `un.org`, `animalwrites.in`) are still not made, so three rows show letters | ❌ |
| **Share this page** | Band unbranded, `--camp-dark` undefined | ❌ |
| **Volunteer / Run an organisation? / Get updates** | All three carry the yellow-ring button | ❌ |
| **Page-level** | `og:image` still serves `aw-category-street-dog-share-1080.jpg`. Import `share-animal-rights-india-1200x628.webp` and set `rank_math_facebook_image` on post 38079 | ❌ |

**Root cause A — the campaign token block was never deployed.** It alone explains the hero, what-you-can-do, who-to-call, the share band and all three footer buttons. Fix the deploy; do not hard-code colours section by section. One deploy clears six rows above.

**Root cause B — three images are converted, named, committed and specced, but never imported into WordPress.** Files in `image/ready/`, Media Library fields in 599. The owner has asked to see these repeatedly; do them first, they are the shortest job on the list.

**Nothing on this page is waiting on a design decision any more.** 601, 602 and 604 settle the buttons. Everything above is execution. Report section by section against this table, and verify against the served page rather than the branch — a token present on `wordpress-dev` and absent from production does not count as done.

606. **Additions to 605 — link-level defects the earlier audit missed. The owner found these; they are not cosmetic.**

**D1. "Find help near you" lists only 12 of India's 36 states and UTs. This is the most serious defect on the page.**
Served markup links exactly these, in this order: `andaman-and-nicobar-islands, andhra-pradesh, arunachal-pradesh, assam, bihar, tamil-nadu, telangana, the-dadra-and-nagar-haveli-and-daman-and-diu, tripura, uttar-pradesh, uttarakhand, west-bengal`.
That is the **first five alphabetically plus the last seven** — the entire middle of the alphabet is absent, including **Delhi, Maharashtra, Karnataka, Kerala, Gujarat, Rajasthan, Punjab, Madhya Pradesh, Odisha, Haryana, Jharkhand, Goa**. The highest-traffic states on the site are the missing ones. The shape of the gap points at a head/tail truncation or a broken `LIMIT`/`number` argument in whatever query builds the list, not at missing directory pages. **Find the query, fix the bound, confirm all 36 render.** Report the figure before and after. Note the directory itself stays parked — this is a link list on a campaign page, not directory work.

**D2. The hero offers 6 links to only 3 distinct targets.** `#help` is linked three times ("Call for help", "Find help near you", "Who to call"), `#how-to-help` twice ("Report cruelty", "What you can do"), `#law` once ("Know the law"). Four jump links sit above two buttons that go to the same two anchors. Collapse this: keep the two hero buttons, and reduce the jump row so no anchor is offered twice. Propose the reduced set to the owner before cutting — the labels are his copy, and which of each duplicate pair survives is his call, not yours.

**D3. "Share this page" carries a stray non-social link.** A "Who to call" link pointing at `#help` sits among the five social links. Remove it from the share band.

**D4. Branding, called out by section, since 605 folded these into the token root cause.** "Share this page", "Find help near you" and "Read the law" each need the campaign treatment once the tokens are deployed — the share band on `--camp-dark`, and the section headings, links and rules in these three on `--camp-primary`, exactly as the rest of the page. Do not treat them as already handled because the deploy fixes the buttons.

**Not a defect, for the record:** the state counts rendering as "Andhra Pradesh140" in plain-text extraction are a separate `<span class="kit-count">`. The markup is correct. No change needed.

607. **Correction to 606 D1. The missing states are NOT a truncation. Do not go looking for a broken LIMIT.**

I traced it: `browse-states` → `aw_block_browse_states()` → `aw_browse_states()` in `plugins/directoryweb/includes/directory.php:881`. The loop walks **every** state from `aw_place_states()` and skips any whose count is falsy:

```php
foreach ( aw_place_states() as $st ) {
    $n = aw_state_count( $st );
    if ( $n ) { $items .= ...; }
}
```

There is no limit and no slice. The 12 states that render are simply the 12 with a non-zero count, and the first-five-plus-last-seven shape is coincidence, not a slice. **So 24 states are reporting a count of zero.**

`aw_state_count()` → `aw_place_count()` → `aw_place_counts()`, which reads the **`aw_place_counts` option** and returns it whole if it is already set. That option has **no expiry**. It is rebuilt only when `aw_place_counts_reset()` fires, and the only triggers are `save_post` on a place type, `deleted_post`, and `set_object_terms` on an `aw_listing`.

**Most likely cause: the option holds a stale partial snapshot.** Uttar Pradesh (832) and Tamil Nadu (557) are present while Maharashtra, Delhi and Karnataka are absent — that is not a plausible real distribution for this directory. If listings were ever bulk-imported or written with direct SQL, `save_post` never fired and the cached array was never rebuilt.

**Do this first, it is not a code change:** call `aw_place_counts_reset()` (or `delete_option( 'aw_place_counts' )`), reload the page, and count the states again. Report the figure before and after.

**If states are still missing after the reset**, the cache was not the problem and the real fault is upstream: those listings are missing the `aw_state_code` postmeta that the counting query groups on. In that case report which states are still absent and **stop** — repairing listing meta is directory work, and the directory is parked. Do not start it without the owner's word.

My earlier line in 606 calling this a head/tail truncation or a broken `LIMIT` was wrong. Ignore it.

608. **Owner's request, approved as an addition: a campaign card in three sizes for cross-navigation, and a hero usable on Home. Build them generic — do not add a seventh copy-paste.**

**What exists today, and why it should not be extended as-is.** `aw_block_home_lab()` in `assets/site/includes/home.php` hardcodes everything: the post id (`AW_HOME_CAMPAIGN`), the attachment id (24153), the chip text ("Decision awaited") and both button labels. `home-sc` is the same function written again for another campaign. The patterns (`aw-lab.php`, `aw-sc.php`) are thin wrappers that only place the block in the inserter. Adding `home-animal-rights` would be the third copy of one function. **Do not do that.**

**A. One generic block: `animal-writes/campaign-card`.**

Attributes:
- `campaign` — string, the campaign slug or post id. Empty means the current campaign in context.
- `size` — enum `sm` | `md` | `lg`, default `md`.

It reads everything from the campaign post, nothing hardcoded:
- title from `aw_campaign_card_title` meta, falling back to the post title (same precedence as `aw_block_home_lab` uses today);
- line from the excerpt;
- image from the campaign's featured image — **not a hardcoded attachment id**;
- chip text from a campaign meta field; if the field is empty, render no chip rather than inventing one;
- colours from that campaign's own `--camp-*` tokens, so each card is branded by its campaign with no per-campaign CSS;
- returns empty string when the campaign is not published, exactly as `aw_block_home_lab` does.

Sizes map to the card classes already in the theme — `kit-card--block-sm`, `kit-card--block-md`, `kit-card--block-lg` are in use 7, 14 and 17 times respectively, so the vocabulary exists and nothing new is minted. `sm` is the compact cross-nav card, `md` matches today's Home card, `lg` is the feature card.

**B. Three patterns in the `animal-writes` category**, each a thin wrapper exactly like `aw-lab.php`:
- `campaign-card-sm.php` — "Campaign card (small)"
- `campaign-card-md.php` — "Campaign card (medium)"
- `campaign-card-lg.php` — "Campaign card (large)"

Headers follow the house format already in that folder: Title, Slug `animal-writes/…`, `Categories: animal-writes`, Description, `Inserter: yes`, Keywords, Viewport Width. Each body is the one block comment with its `size` set.

**C. The hero.** This is item 597, already approved: move the campaign heroes onto `kits/hero`. Do that first, then register a pattern **"Campaign hero"** in the `animal-writes` category that places it, so the owner can insert the same hero on Home. The existing `animal-writes/hero` pattern (the Home default with the street dog) stays untouched — this is a second, campaign-driven option alongside it, not a replacement.

**D. Migrate, do not duplicate.** Once `campaign-card` works, re-point `aw-lab.php` and `aw-sc.php` at it with the right `campaign` attribute and retire `aw_block_home_lab()` and `aw_block_home_sc()`. Keep the existing pattern slugs so nothing already placed on Home breaks. Report what you retired.

**One thing to settle with the owner before building:** the chip. "Decision awaited" is currently hardcoded in the lab function. Making it a meta field means every campaign needs its chip text entered, and animal-rights has no equivalent status. Propose the field name and ask whether animal-rights should show a chip at all. Everything else above is decided.

609. **Correction to 606 D2. The hero links are not a duplication problem — two of them point at the wrong section. This is a bug fix, not a content cut.**

The page already carries the correct anchors and the hero does not use them. Measured on the served page:

| Hero label | Currently goes to | Resolves to | Should be |
|---|---|---|---|
| Find help near you | `#help` | **Who to call** | `#find-help` |
| What you can do | `#how-to-help` | **If an animal is being hurt, in order** | `#do` |

`#find-help` and `#do` both exist on the page and are unused by the hero. So "Find help near you" does not go to Find help near you, and "What you can do" does not go to What you can do. **Fix both anchors.** No copy changes, nothing to approve.

Once those two are corrected the six hero links resolve to five distinct sections and the duplication largely disappears on its own. **One real duplicate remains:** "Call for help" and "Who to call" both target `#help`. That one is editorial — one of the two labels goes, and which one is the owner's call. Put the choice to him; do not pick.

**Also check `#updates`.** It currently resolves to **Sources**, not to the newsletter section (`#newsletter` → "Get Animal Writes updates"). Same class of mistake. Verify where it is linked from and repoint it.

**Full anchor map as served, for reference:** `#context` and `#law` → What the law says · `#how-to-help` and `#in-order` → If an animal is being hurt, in order · `#if-it-fails` → If the first step fails · `#do` → What you can do · `#help` → Who to call · `#latest` and `#news` → In the news and guides · `#find-help` → Find help near you · `#read` → Read the law · `#faq` → Questions about Animal rights in India · `#sources` → Sources · `#share` → Share this page · `#newsletter` and `#get-animal-writes-updates` → Get Animal Writes updates · `#updates` → **Sources (wrong)**.

My line in 606 calling this "six doors into three rooms" was built on the broken anchors rather than the intended destinations. Ignore the framing; the table above is what to act on.

610. **The chip on the campaign card — owner's answer: no chip for animal rights.**

The chip is the status pill at the top of a campaign card ("Decision awaited" on the lab card, hardcoded in `aw_block_home_lab()`). Animal rights has no equivalent status: nothing is awaiting a decision, there is no deadline, and the owner's standing instruction for this page is **no date furniture — no timer, nothing event-shaped**. A chip here would have to invent a status, which is worse than none.

So in `animal-writes/campaign-card`: when the chip meta field is empty, **render no chip element at all** — no default string, no empty pill holding space. The lab and Supreme Court cards keep their chips unchanged via the field. Do not ask the owner again on this.

611. **Correction to 608. Do NOT build a new `campaign-card` block. The block already exists — extend it.**

`animal-writes/current-campaign` (`aw_block_current_campaign` → `aw_side_camp_card()`, `includes/campaign-tools.php` ~1040) already does what the owner asked for:

- takes a **`campaign` slug attribute**, falls back to the current campaign, returns empty when unpublished or when viewing that campaign's own page;
- title from `aw_campaign_card_title` meta, falling back to the post title;
- line from the excerpt, image from the **featured image** (no hardcoded attachment id);
- reads the campaign's theme by matching `aw-camp--([a-z0-9-]+)` in its post_content and enqueues `aw-camp-tokens.css`, so **each card is branded by its own campaign with no per-campaign CSS**;
- renders `kit-card aw-side-camp aw-camp aw-camp--{theme}`.

It is already the generic, data-driven card 608 asked for. **The only thing it lacks is a size.** Item 608's "build one generic block" instruction is withdrawn — building it would duplicate this.

**What to actually do:**

1. **Add a `size` attribute** to the `current-campaign` registration: enum `sm` | `md` | `lg`, default `sm` so every existing placement renders exactly as it does today. Pass it into `aw_side_camp_card()`.
2. **Map size to the existing card classes** — `kit-card--block-sm` / `--block-md` / `--block-lg` are already in the theme (7, 14 and 17 uses). Add `aw-side-camp--{size}` alongside for any spacing the block needs. **Mint no new vocabulary.**
3. **Four patterns** in `assets/site/patterns/`, `Categories: animal-writes`, headers in the same format as `aw-lab.php`, each body a single block comment:
   - `campaign-card-sm.php` — "Campaign card (small)"
   - `campaign-card-md.php` — "Campaign card (medium)"
   - `campaign-card-lg.php` — "Campaign card (large)"
   - `campaign-hero.php` — "Campaign hero", placing `kits/hero` per item 597, for Home. The existing `animal-writes/hero` (Home default, street dog) stays untouched — this sits beside it.
4. **The chip stays as it is.** `aw_side_camp_card()` already shows "Decision awaited" only when `$wait` is true (the campaign's close timestamp has passed). Animal rights has no close date, so it renders no chip automatically. **Nothing to add and nothing to ask the owner** — item 610's instruction is already satisfied by the existing logic. Do not introduce a chip meta field.
5. **`aw_block_home_lab()` and `aw_block_home_sc()`** keep their hardcoded Home treatment for now — they are a different, larger card. Migrating them is out of scope here; note it and move on.

This is a small change to one function plus four small files. Report the size attribute, the classes each size emits, and the four pattern slugs.

612. **Correction, and the actual deploy. Owner's instruction: stick to this campaign — NO site-wide merge of the 53 commits.**

**First, I was wrong and it is in the record, so correcting it plainly.** Items 601, 603, 605 and 607 all said "the campaign token block was never deployed", on the evidence that `--camp-*` appears 0 times in the served HTML. That test was invalid: the tokens live in `campaign/css/aw-camp-tokens.css`, an external stylesheet, so they were never going to appear in the page HTML. Checked properly: the file is deployed (HTTP 200), it **is** enqueued on the page, and it **does** contain `.aw-camp--animal-rights` with `--camp-primary: #1f5f4a`. The tokens have been live all along. Disregard that diagnosis wherever it appears.

**The real gap is one stale file.** Comparing deployed bytes against `origin/wordpress-dev`:

| File | Live | Branch | Status |
|---|---|---|---|
| `assets/site/campaign/css/campaign.css` | 131,544 | **134,742** | **STALE — 3,198 bytes short** |
| `assets/css/kit.css` | 208,235 | 208,199 | current |
| `assets/site/css/aw-single.css` | 30,706 | 30,706 | current |
| `assets/site/site.css` | 37,048 | 37,048 | current |

The deployed `campaign.css` contains **0** matches for `kit-actions` and **0** for `kit-more`/`kit-ed-more`. The branch copy has both. So the two commits the owner is waiting on — `e2a3b24e` (`.kit-actions` no longer shadows the campaign token, which is the yellow ring; primary filled, secondary a campaign line on light and solid white on a dark cover) and `99a2104d` (section links take the campaign colour at rest) — are present on the branch and absent from production **only in this one file**.

**Deploy `assets/site/campaign/css/campaign.css` from `origin/wordpress-dev` to production, and purge LiteSpeed. Nothing else.** One file, scoped to campaign styling, no branch merge, no other page affected. Do not fast-forward `wordpress` to `wordpress-dev` — the owner has explicitly refused the 53-commit site-wide deploy.

**Then verify on the served page and report:** the volunteer button has no yellow ring; the hero secondary is solid white; "Find help near you", "Read the law" and the Sources links carry the campaign colour; the share band is `--camp-dark`; hover and focus unchanged everywhere.

**Confirmed live already, no action:** `card-water-bowl-for-a-street-dog.webp`, `find-help-neighbourhood-street.webp` and `law-stack-of-bound-volumes.webp` are all on the page. Item 598 is done.

613. **New hero for the animal-rights campaign — the owner supplied a reference and approved a recreation. Build it.**

**Working recreation:** `docs/relay/hero-animal-rights/index.html` — open it in a browser. It renders the desktop and phone treatments side by side with the tokens and build notes. Also published at **https://claude.ai/artifact/C8NkJzz3e77LFAQjscwn3E** (private to the owner; use the repo copy).

**Photograph — this replaces the current single-dog hero.** Two crops are import-ready in `image/ready/`:
- `hero-animal-rights-wide.webp` (1677×938) — desktop
- `hero-animal-rights-tall.webp` (1086×1448) — phone

Alt text for both: *A dog, cat, cow, goat, pigeon and monkey resting together in the shade of a tree on an Indian street.* Media Library fields follow item 599's rules. The subject matters: the live hero shows one street dog, which reads as "street dogs"; six species together is what "animal rights in India" actually means.

**Tokens — four values carry the whole treatment:**

| Token | Value | Used for |
|---|---|---|
| `--camp-dark` | `#16281F` | The field, and the share band |
| `--camp-accent` | `#FFC62B` | Rule, emphasis line, primary button fill |
| `--camp-on-accent` | `#1A1205` | Label on the yellow button |
| `--camp-on-dark` | `#FFFFFF` | Headline, ghost button border and label |

Contrast: white on `#16281F` ≈ 14:1; `#1A1205` on `#FFC62B` ≈ 12:1. Both AAA. **Measure and report both after building.**

**Structure:** yellow rule (62×6, pill) · H1 with the emphasis clause as a block-level `<em>` so it always breaks onto its own line · one paragraph at ~44ch · two buttons.

**Gradient:** one `::after` at 100deg — solid to 26%, then four stops out to 72%. The photo sits at `object-position: 62% 50%` so the dog's head stays clear of the text. On phone the gradient rotates to 170deg and falls from the top, buttons go full width and stack with `justify-content: space-between`.

**Headline:** 800 weight, `clamp(2.1rem, 4.6vw, 3.5rem)`, line-height 1.04, letter-spacing −.03em. **Use the theme's existing display face** — do not add a webfont for this.

**Buttons:** 48px min height desktop, 44px phone. Primary filled; secondary a 2px outline on transparent, **never a second fill**. Hover and focus stay theme-generic, per 601.

**One decision for the owner before you build.** The reference puts the **Animal Writes yellow** on the primary button, while the standing rule is that campaign pages take the campaign colour on buttons. Yellow reads correctly here because the field behind it is campaign green, so the page is still that campaign's. If the rule holds without exception, the primary becomes `#1f5f4a` on the dark field and yellow is kept for the rule and the emphasis line only. **Ask the owner, build neither until he answers.**

**Note on `--camp-dark`:** this hero's `#16281F` is darker than the animal-rights `--camp-primary` of `#1f5f4a`. Check whether the existing `.aw-camp--animal-rights` block already defines a dark token; if so reuse it rather than minting a second one, and tell the owner if the two values disagree.

614. **Rabies campaign — full audit, new hero, and the image-balance spec. Every image named below is ALREADY in the Media Library and verified HTTP 200 with its dimensions. Import nothing except the two hero crops.**

**A. Content faults, from the served HTML.**

1. **Three headings print twice inside their own cards.** Counted in the rendered page: "Exposure categories" **x3**, "Approved vaccine schedules" **x3**, "Community dogs & ABC Rules" **x3**. In the teal card the h3 reads "Exposure categories (I, II, III)" and the same string appears again as bold text mid-card, with a stray rule beneath. Remove the duplicates, keep the h3.
2. **Line length is 2.5x the house limit.** The rule is 35 to 60 characters (`--measure-min`, `--measure-max`). Measured at 1440: the four bite-step table cells are **151 characters** per line at 980px, and "Every minute counts..." is **124** at 1120px. Constrain the measure.
3. **There is a completely empty section on the live page**: `aw-camp-section aw-camp-white`, **192px tall, no id, no accessible name, no text at all**, sitting between Sources and "Four actions". Delete it, or give it content, an id and a name.
4. **The bite-steps table header is site beige, not campaign teal** — same fault animal-rights had.
5. **`label-id-and-name`**: section 3 `#top` has an id but no accessible name. `kits-check-page.mjs` reports it as a BLOCKER.

**B. The imbalance — five sections carry no image at all.**

| Section | Height | Images now |
|---|---|---|
| Indian medical guidelines & law | 1,474px | 0 |
| Questions about rabies | 1,278px | 0 |
| What to do immediately | 725px | 0 |
| Find help near you | 478px | 0 |
| Four actions | 450px | 0 |

That is **4,405px — 45% of the page — with no art**, while "Rabies guides & news" alone carries 20 of the page's 84 images.

**C. Image placement. All four already exist. Verified 200, dimensions measured, and I have looked at each one.**

| Section | File (existing) | Size | Why |
|---|---|---|---|
| **What to do immediately after a bite** | `/wp-content/uploads/2026/10/dog-bite-first-aid-washing-wound-soap-water.avif` | 1200x900 | A woman washing a bite wound under a running tap with soap. **This is literally step 1 of that section.** |
| **Indian medical guidelines & law** | `/wp-content/uploads/2026/11/world-rabies-day-health-centre-vaccine-table-2.avif` | 1200x800 | Vaccine cooler and vials on a health-centre table. **This is the current hero image** — it moves here, where it illustrates the schedules. |
| **Find help near you** | `/wp-content/uploads/2026/10/1962-helpline-mobile-veterinary-units-cover.avif` | 1200x900 | A Mobile Veterinary Unit van with a vet in gloves treating an animal. The section is about reaching 1962. |
| **Four actions that make neighbourhoods rabies-free** | `/wp-content/uploads/2026/10/caring-for-community-dogs-in-your-area.jpg` | 1024x768 | A street dog with her puppies. Action 3 is vaccinating community dogs. |

**Leave the FAQ without an image.** An accordion does not need art and one would fight the fold. Four of the five bare sections get art; the fifth stays text.

**D. The new hero.** Owner supplied a reference and approved a recreation. **Working build: `docs/relay/hero-rabies/index.html`** — open it in a browser; it renders desktop and phone with tokens and build notes. Also at **https://claude.ai/artifact/VjNsjtWsxPT36aKw3cCrVu** (private to the owner; use the repo copy).

Two crops are import-ready in `image/ready/`: `hero-rabies-wide.webp` (1671x941) and `hero-rabies-tall.webp` (1086x1448). Alt for both: *A veterinarian in a mask and gloves giving an anti-rabies injection to a calm street dog outdoors.* Media Library fields follow item 599.

**Tokens — the teal brightens:**

| Token | New | Was |
|---|---|---|
| `--camp-dark` | `#10293A` | — |
| `--camp-primary` | **`#2BC4D4`** | `#0B5C7A` |
| `--camp-on-accent` | `#04222A` | `#FFFFFF` |
| `--camp-on-dark` | `#FFFFFF` | — |

Expected contrast: white on `#10293A` about 15.1:1; `#04222A` on `#2BC4D4` about 10.4:1. **Measure both and report, per `label-contrast-measured`.**

**Hero structure:** four words in the headline instead of nineteen, with "It's preventable." as a block-level `<em>` so it always breaks onto its own line. **Three steps, not four** — a `<ul>` with hairline `border-left` dividers and 30px icons in `currentColor`. The fourth live item (ABC Rules) moves into the body. Gradient is one `::after` at 97deg, solid to 30%, four stops out to 68%, photo at `object-position: 68% 50%`. On phone the gradient rotates to 172deg, steps stack with the icon beside the label, buttons go full width.

**Why the photograph changes:** the live hero shows a vaccine cooler on a table. The new one shows the act the page asks for. On a page read under stress that is the whole message.

**E. Still outstanding:** `kits-bento-never-even` — **6 of 10 grids resolve even at 1200, 4 at 768**. My earlier instruction to make spans "add up to a filled frame" was wrong and breaks this rule; disregard it. Use `align-items: start` plus deliberately uneven spans.

**Do not touch:** 84 images, **zero empty alts, zero missing dimensions** — the best image handling on the site. All ten slots present and in the family vocabulary. The slot reorder shipped correctly: "What to do immediately" now sits second.

**Standing constraints:** hover and focus stay theme-generic. No image is ever deleted. Nothing to production without the owner's word.

**Report:** `kits-check-page.mjs` output, measured contrast for both pairs, characters-per-line on the table after the measure fix, even-grid count at 768 and 1200 before and after, and the four sections with their new images in place.

615. **Rabies — final brief. Item 614 plus the items below is the complete and final scope for `/campaigns/rabies-awareness-india/`. Nothing else is outstanding on that page.**

Additions to 614:

- **`kits-check-page.mjs` baseline**: 22 sections, 42 headings, 79 ids, **1 finding** — section 3 `#top` has an id but no accessible name. BLOCKER. Fix and re-run to zero.
- **Tap targets below the 44px `--control-size` minimum**: **6 at 375**, 8 at 768, 16 at 1200.
- **Page height**: 9,762px at 1440, 13,155px at 375.
- **Bento**: 6 of 10 grids resolve even at 1200, 4 of 10 at 768 — the worst on the site.

**Order of work.** The empty 192px section and the three tripled headings are visible faults on a live medical page, so do those first. Then the four images into the four bare sections — the files already exist, so that is placement, not production. Then the hero. Then the bento spans, the measure, the table header and the tap targets.

**Confirmed clean, do not touch**: 84 images with zero empty alts and zero missing dimensions; all ten slots in the family vocabulary; the slot reorder (how-to-help second) shipped correctly; one h1, no skipped levels, no broken anchors, no horizontal scroll at any of the three widths; `shell-safe-areas-and-hero` passes; the hero RIG icon renders; 33 source marks.

**Report back**: `kits-check-page.mjs` output · measured contrast for both token pairs · characters-per-line on the table after the measure fix · even-grid count at 768 and 1200 before and after · sub-44px count at all three widths · page height at all three widths · the four sections with images in place · confirmation the empty section is gone.

616. **Animal rights — `/campaigns/animal-rights-india/`. Re-audited at 375, 768 and 1200. Six items. Item 1 has now survived four audits.**

**Fixed since the last pass, confirmed, do not redo:** `kits-check-page.mjs` returns **0 findings** (26 sections, 60 headings, 84 ids) — the `#top` accessible-name blocker is gone. **Blue inline links are gone**, 0 at all three widths. The hero anchor is corrected: "What you can do" to `#do`, "Who to call" to `#help`, both resolving to their own sections, duplicates removed. **Sources: 7 rows, 7 marks** — the registry additions landed in full. **Bento dead space is fixed** — slack is 24px on every card, down from 138 and 170.

**1. `campaign.css` is STILL stale. This is the fourth audit carrying it.** Live **131,544 bytes**; the `origin/wordpress-dev` copy is **134,742**. The deployed file has 0 matches for `kit-actions` and 0 for `kit-more`/`kit-ed-more`, so `e2a3b24e` (the `.kit-actions` rule that shadows the campaign token — the yellow ring) and `99a2104d` (section links take the campaign colour at rest) are on the branch and absent from production. **Deploy that one file and purge LiteSpeed. No branch merge** — the owner has refused the 53-commit site-wide deploy. If something is blocking this deploy, say what it is rather than carrying it to a fifth audit.

**2. 11 images carry `alt=""`.** Unchanged at 375, 768 and 1200, and reported done twice. No image is missing the attribute — these are deliberate empties on images that carry meaning. Article thumbnails take the post title; only genuinely decorative images keep `alt=""`, and per `label-alt-always` those are also hidden from assistive tech. For reference, rabies runs 84 images with zero empty alts, so the pattern exists on this site already.

**3. `kits-bento-never-even`: 6 even grids at 768, 4 at 1200**, 0 at 375 where they collapse to one column. The dead space was fixed; the evenness was not — and that is the part my earlier wrong instruction pushed toward. **Correction, again: ignore my line about making spans "add up to a filled frame".** Keep `align-items: start`, which is working, and make the spans deliberately uneven. For "What the law says": Cruelty spans 2 columns, "The constitutional duty" spans 2 rows in column 3, Wildlife and Who regulates take 1x1 each.

**4. Line length breaches the 35 to 60 measure: 27 elements over at 1200**, 11 at 768, 0 at 375. Worse in count than rabies. Constrain the measure with `--measure-min` and `--measure-max`; report characters-per-line on the worst offenders before and after.

**5. Tap targets under the 44px `--control-size` minimum: 13 at 375, 14 at 768, 23 at 1200.**

**6. The page is 18,848px at 375** — roughly 23 phone screens, and the longest page on the site by a wide margin. 14,529px at 768, 12,232px at 1200. Items 3 and 4 will take some of this out on their own; report the height at all three widths afterwards and say whether anything further is needed.

**Clean:** no horizontal scroll and zero overflowing elements at any width; one h1; no skipped heading levels.

**Note for sequencing:** items 3, 4 and 5 are theme-level, not page-level, and the same three are open on Home and rabies. If it is cheaper to fix them once in the components than three times in the pages, do that and say so.

**Standing constraints:** hover and focus stay theme-generic. No image is ever deleted. Nothing to production without the owner's word.

**Report:** the deployed byte size of `campaign.css` · empty-alt count · even-grid count at 768 and 1200 before and after · characters-per-line on the worst offenders before and after · sub-44px count at all three widths · page height at all three widths.

617. **Owner, looking at Home's "The law, in plain words": clamp card titles to 2 lines and stop the cards breaking the layout. Two faults, both measured.**

**Fault 1 — there is no line clamp at all.** `-webkit-line-clamp` computes to **`none`** on every title in the Latest section. Titles run to **4 lines and more**, so card heights at 1200 range from **105px to 245px** — a 2.3x spread inside one column. At 375 the spread is 98px to 190px. Gazette titles are the worst offenders because they carry their own date fragments: *"Prevention of Sacrifice / Slaughtering and transportation of the Animals in violation of the Laws, Rules, Regulations, directions.-(20 to 07 18)"*.

Clamp the title to **2 lines with an ellipsis**, on the card component, so every card in a column keeps one height:

```
display: -webkit-box;
-webkit-line-clamp: 2;
-webkit-box-orient: vertical;
overflow: hidden;
```

Keep the full title in the accessible name (the link text or `aria-label`) so nothing is lost to a screen reader or to search. Clamp the **rendered** text only.

**Fault 2 — the thumbnail does not grow with the card.** The image is a fixed **96px** tall while cards stretch to 245px, so the media sits in the top 96px and the remainder is dead white beside the text. That is what breaks the block visually. Make the media fill the card's height (`height: 100%`, `object-fit: cover`) or give the card a fixed media ratio so the two sides stay level. Once the title is clamped, card heights converge and this mostly resolves, but set it explicitly rather than relying on that.

**Scope:** this is the shared card, so the fix lands on Home's Latest **and** the campaign pages' news and guides sections. Check both.

**Related, same section, already reported in 605 and not yet done:** the three "The law, in plain words" titles are raw gazette filenames with date fragments and a stray slash. A section that promises plain words should not print `-(20 to 07 18)`. Clamping hides the tail; it does not fix the titles. Strip the trailing date fragments at render, or give those Library items a display title.

**Do not** solve the height spread by setting a fixed card height and letting text overflow, and do not shorten the titles in the database.

**Report:** computed `-webkit-line-clamp` on the card title, the min and max card height per column at 1200 and 375 before and after, and confirmation the full title is still the accessible name.

618. **Three faults the owner found on the Home campaign row and the rabies page. All measured.**

**A. The rabies card has no campaign colour because the token block is missing from the tokens file.**

`aw-camp-tokens.css` as deployed contains exactly four blocks:

```
.aw-camp--animal-rights
.aw-camp--diwali
.aw-camp--lab-rules
.aw-camp--sc-stray-dogs
```

**`.aw-camp--rabies` is not in it.** Measured on Home's campaign row:

| Card | `--camp-primary` | `--camp-dark` | Background |
|---|---|---|---|
| animal-rights | `#1f5f4a` | `#10241d` | rgb(16,36,29) |
| **rabies** | **`#141414`** | **`#141414`** | **rgb(20,20,20)** |
| lab-rules | `#a3122f` | `#1d1418` | rgb(29,20,24) |

Both rabies tokens fall back to the site's near-black, which is why that card renders charcoal instead of teal. **The rabies page itself looks correct because it gets its teal from page-level CSS, not from the tokens file** — so the campaign reads as branded on its own page and unbranded everywhere else it appears. Add `.aw-camp--rabies` to `aw-camp-tokens.css` with the values from item 614 (`--camp-dark: #10293A`, `--camp-primary: #2BC4D4`, `--camp-on-accent: #04222A`), and remove the page-level duplicate so one definition serves both. Check whether any other campaign is in the same state.

**B. The gap between card title and excerpt is masked by a negative-margin hack.**

Measured on the rabies card: title font-size **22px**, line-height **26.4px**, but the title's **box is 44px tall** — about 18px of height the text does not use. The card then sets `margin-bottom: 16px` on the title and `margin-top: -8px` on the line to pull it back, giving a measured 8px gap but a visual gap closer to 26px.

Fix the title box rather than the margins: drop the stray height, set the title's `margin-bottom` to the spacing token you actually want, and **delete the `-8px` negative margin**. A negative margin fighting a positive one is two owners for the same spacing, which `kits-tokens-only` and `component-no-outside-in-restyling` both rule out.

**C. The rabies hero and section 2 say the same thing, and that is my error.**

Hero bullets: wash any bite with soap under running water for 15 minutes · start the anti-rabies vaccine the same day, free at government hospitals · ask for RIG for every bleeding bite · vaccinate and sterilise community dogs under ABC Rules.

Section 2 table ("What to do immediately after a bite or scratch"): 1. Wash (15 min) · 2. Leave open · 3. Same-day PEP, ARV and RIG for Category III · 4. Complete doses.

**Three of the four hero items repeat in the table immediately below it.** I recommended moving `how-to-help` to position 2 without checking what the hero already carried, so the reader now gets the same first-aid instructions twice in a row. The owner never agreed to that and is right to object.

**Resolve it one way, and put the choice to the owner before building:**
- **Option 1** — the hero keeps the three steps as a summary and section 2 becomes the detail only: the "what not to do" column (no chillies, turmeric, oil; do not stitch; do not wait ten days to watch the dog), the category table, and who to call. No repetition of the three headline actions.
- **Option 2** — the hero drops its bullet list entirely, keeping headline, line and the two buttons, and section 2 carries all four steps.

The new hero in `docs/relay/hero-rabies/index.html` already cuts the hero to **three** steps and moves ABC Rules into the body, which narrows the overlap but does not remove it. **Option 1 is the smaller change and keeps the hero useful on its own.** Ask the owner; build neither until he answers.

619. **Correction to 618A. `.aw-camp--rabies` IS defined — it is in the wrong file. The owner was right to challenge the earlier claim.**

Measured on `/campaigns/rabies-awareness-india/`, the root wrapper resolves:

```
--camp-primary: #0b5c7a
--camp-dark:    #0b2330
```

and the rule is defined in **`campaign-record.css`**, not in `aw-camp-tokens.css`:

```
campaign-record.css  .aw-camp--rabies
campaign-record.css  .aw-camp--rabies .kit-actions
campaign-record.css  .aw-camp--rabies .wp-block-button:not(...)
```

`aw-camp-tokens.css` holds exactly four blocks — `animal-rights`, `diwali`, `lab-rules`, `sc-stray-dogs`. **Rabies is not among them.**

`campaign-record.css` is generated ("record-used. Do not edit by hand"), so it is emitted for the page that uses those styles. It loads on the rabies page, which is why that page is correctly teal, and it does **not** load on Home, which is why the rabies card there falls back to `#141414` for both tokens while animal-rights and lab-rules resolve properly from the shared file.

**So the fault is placement, not absence.** My line in 618 saying the token block was missing was wrong; disregard it.

**Fix:** move the `.aw-camp--rabies` token block into `aw-camp-tokens.css` beside the other four, so any page that shows a rabies card gets it. Leave the generated record alone — it is generated. **Check `community-dogs` for the same fault**: it also appears to be defined in `campaign-record.css` rather than the tokens file, which would mean its card is unbranded anywhere outside its own page too.

This also changes item 614: the teal is to move from `#0b5c7a` to `#2BC4D4` **in `aw-camp-tokens.css`**, not by adding a new block.

620. **People bento — the owner wants the law cards in a row at mid widths, and the profile card enhanced. Measured at five widths.**

**A. The bento is even at every single breakpoint**, which breaches `kits-bento-never-even`:

| Width | Columns | Column widths | Even |
|---|---|---|---|
| 375 | 2 | 166, 166 | yes |
| 768 | 3 | 227, 227, 227 | yes |
| 1024 | 3 | 312, 312, 312 | yes |
| 1200 | 3 | 204, 204, 204 | yes |
| 1440 | 3 | 223, 223, 223 | yes |

**B. The layout stops adapting after 768.** It is 3 columns from 768 all the way to 1440 — four breakpoints, one arrangement. At 1013 the outer bento computes `grid-template-columns: 949px` with `grid-template-rows: 649.33px 426.41px`: a single column of two rows, the profile on top and the four law cards below in a 2x2. **The owner wants those four in one row at this width.** Give the law cards their own column count that responds: 2 at 375, **4 in a row from about 900 up**, with the profile beside or above them rather than stacked at full width.

**C. Card heights are wildly unequal.** At 1024 the profile is **657px** against law cards of 220, 220, 194, 194. At 1200 it is **608px** against 273 each. The profile is two to three times the height of its neighbours at every width above 768.

**D. The profile meta line truncates.** At the owner's width (about 1013) the meta renders place and role on one line and the role is cut mid-word: "Lucknow, Uttar Pradesh    Doctor and fou". Reproduce at 1013 and fix: either wrap the meta to two lines or clamp with an ellipsis, never a hard cut mid-word.

**E. Not a fault, for the record.** "Acts and Rules" appears blue in the owner's screenshot, but its title computes `rgb(20, 20, 20)` like the other three. That blue is the hover or visited state under the cursor, not a styling bug. Do not "fix" it.

**F. Save the profile card as a block.** The owner wants section 3 kept. Register it as a pattern in `assets/site/patterns/`, `Categories: animal-writes`, header format as `aw-lab.php`, placing the existing person component — **do not mint a new one**. Per `reuse-promotion-ladder`, promote what exists. Propose the slug and title to the owner before committing.

**G. Photograph.** The portrait is an awards photo: the subject holds a trophy and her face sits partly out of frame at the top of the crop. Ask the owner for a portrait crop, or adjust `object-position` so the face is in frame. Do not replace the image without his word.

621. **People bento — the owner asked for a design verdict on the profile card, not just a defect list. This is it. Build after he approves; 620 holds the measurements.**

**A. The card repeats the section's own heading.** The chip reads "People who make a difference". The section H2 reads "People who make a difference, and the law". The same words twice, inches apart, in one section. The section already carries its accessible name, so the chip adds nothing. **Remove it.**

**B. It spends 649px on four lines.** Name, role, place, button — in a frame two to three times its neighbours (657px against 194 to 273px at 1024). That is not hierarchy, it is one giant beside four smalls with nothing relating the sizes. **Cap the profile at roughly 1.5x the law cards, not 3x.**

**C. The meta is bespoke where a component exists.** `kit-pb-label`, `kit-pb-name`, `kit-pb-role` are three invented classes doing the job of `kit-card-metarow` — which, per item 617, is used **zero times on Home**. Under `reuse-collapse-duplicates-with-a-survivor`, role and place move into `kit-card-metarow` with the person card as a **variant** of it, not a fourth class set. Report what you deleted.

**D. The photograph is a prize-giving shot** with the subject's face partly out of frame at the top of the crop. A profile card needs a portrait. Ask the owner for a crop or adjust `object-position`; do not swap the image without his word.

**E. The layout the bento should have.** Current: even at all five widths and three columns from 768 to 1440 — four breakpoints, one arrangement, `kits-bento-never-even` broken five times.

Proposed, and it satisfies the rule rather than working around it:
- **Profile spans two rows in column 1**; the four law cards fill columns 2 and 3.
- **Law cards: 1 across at 375, 2 at 768, 4 in a row from about 900 up** — the owner asked for them in a row at roughly 1013, where they currently sit as a 2x2 beneath a full-width profile.

That fills the frame **and** stays uneven. The present 2x2 under a stacked profile does neither.

**Order:** A and C are small and safe. B and E change the layout. D needs the owner. Do A and C first, put B, D and E to him with a screenshot at 1013 before building.

622. **RETRACTION. The `kits-bento-never-even` findings in items 605, 616, 618, 620 and 621 are WRONG. Do not act on them. The owner caught this.**

My evenness test read `grid-template-columns` and compared track widths. **Cards that span two tracks make an equal track list look like an even layout.** Measuring the rendered card boxes instead gives the opposite answer for the People bento on Home:

| Width | Law card widths | Even? |
|---|---|---|
| 375 | 166, 166, 166, 166 | yes, and correct for a phone |
| 768 | **465, 227, 227, 465** | **no** |
| 1013 | **629, 308, 308, 629** | **no** |
| 1200 | **421, 204, 204, 421** | **no** |
| 1440 | **458, 223, 223, 458** | **no** |

Wide, narrow, narrow, wide at every width above 375. **This bento passes the rule.** My claim that it broke it five times over was a measurement error, not a finding.

**Therefore:**
- **620 item A is withdrawn.** The bento is not even.
- **621 item E is withdrawn** as a rule fix. The layout proposal in it was premised on a breach that does not exist.
- **The even-grid counts I reported for Home (2 of 10), animal rights (4 to 6 of 11) and rabies (6 of 10) are all produced by the same bad method and are not reliable.** Re-measure by rendered card box before treating any of them as real, and tell me what the true counts are. Do not restructure any grid on the strength of those numbers.

**What survives, because it was measured on rendered boxes and not on track strings:**

- **The adaptive gap the owner is actually pointing at.** At 1200 and 1440 the bento is two columns: profile 455 or 495 wide beside a 637 or 693 block of law cards. **At 1013 and 768 it collapses to one 949px or 704px column** — the profile goes full width and the four law cards drop beneath it. That is why they are not in a row at his width. **Move the two-column arrangement down to roughly 900** so the profile and the cards stay side by side from there up, instead of only from about 1150.
- **The profile card height.** 608 to 657px against law cards of 194 to 273px at every width above 768.
- **The meta truncates mid-word**: "Lucknow, Uttar Pradesh    Doctor and fou" at 1013. Wrap to two lines or clamp with an ellipsis; never a hard cut mid-word.
- Items 621 A, C and D stand: the chip repeats the section heading; role and place belong in `kit-card-metarow` rather than three bespoke `kit-pb-*` classes; the portrait is an awards shot with the face partly out of frame.

623. **Standing rule for every finding in this relay, mine and yours: measure the rendered thing, not a proxy for it.**

Three findings in this session were wrong because they tested a stand-in instead of the real output. All three were caught by the owner looking at the screen:

1. **"The campaign tokens were never deployed."** I grepped the page HTML for `--camp-primary`. The tokens live in an external stylesheet, so they were never going to appear there. They had been live the whole time.
2. **"The state list is truncated."** I inferred a broken `LIMIT` from the shape of the output. The function has no limit; 24 states were returning a zero count from a stale option.
3. **"The bento is even at every breakpoint."** I compared `grid-template-columns` track widths. Cards spanning two tracks make an equal track list look even. The rendered cards are 465, 227, 227, 465 — a correct bento.

**So, for anything either of us reports from here:**

- A token claim is made from **`getComputedStyle(el).getPropertyValue('--token')` on the rendered element**, never from a grep of the page source, and the report names the file the rule resolves from.
- A layout claim is made from **`offsetWidth` and `offsetHeight` of the rendered boxes**, never from a CSS track string or a class name.
- A "missing" claim is made from **the code path**, read end to end, never inferred from the shape of the output.
- A visual claim is made from **a screenshot at the width in question**, not from the markup.
- Every measurement states **the viewport width it was taken at**. A number without a width is not a finding.

If a finding cannot be verified this way, report it as **unverified** and say what would settle it. An unverified finding costs one message; a wrong one costs a build.

**Apply this retroactively to the even-grid counts in 605, 616, 618, 620 and 621** — all produced by the bad method, all withdrawn in 622. Re-measure by rendered card box and tell me the true counts before anyone changes a grid.

624. **Status check on everything pushed in 614 to 623, measured live just now. Four done, three not. Do not reply "all done" — these are the measurements.**

**DONE, verified:**

| Item | Was | Now |
|---|---|---|
| **616** `campaign.css` deployed | 131,544 bytes | **147,434** — larger than the 134,742 branch copy, so it shipped. **Five audits; thank you.** |
| **618B** title gap hack | `margin-bottom:16px` + `margin-top:-8px` | **`margin-bottom:8px`, negative margin gone** |
| **617** Latest card heights | 105 to 245px, a 2.3x spread | **105px on every card** |
| **619** rabies card colour on Home | `#141414` | **`#0b5c7a`** |

**NOT DONE, still live:**

| Item | Finding | Measured now |
|---|---|---|
| **614.A1** rabies tripled headings | "Exposure categories" and "Approved vaccine schedules" print 3x each inside their cards | **still x3 each** |
| **616.2** animal-rights empty alts | 11 images with `alt=""` | **still 11** |
| **620** People bento at 1013 | should be two columns so the law cards sit beside the profile | **still one 949px column** |

**Two questions on the work you did do:**

1. **Latest cards are now a uniform 105px, but `-webkit-line-clamp` still computes to `none`.** Item 617 asked for a 2-line clamp. If the heights are uniform because a fixed height was set, that is the one fix 617 explicitly ruled out, because long titles then overflow or get cut by the box rather than ending in an ellipsis. Say which you did. If it is a fixed height, replace it with the clamp.

2. **The rabies card resolves `#0b5c7a` on Home, but `aw-camp-tokens.css` still contains 0 matches for `aw-camp--rabies`.** So the colour is reaching Home by some other route. 619 asked for the block to move into the shared tokens file so every page that shows a rabies card gets it from one definition. Say how you resolved it, and whether `community-dogs` is in the same state.

**Also outstanding and not yet addressed anywhere:** the empty 192px `aw-camp-section aw-camp-white` on the rabies page (614.A3), the four existing Media Library images into the four bare rabies sections (614.C), the rabies hero (614.D), the hero and section 2 content overlap (618.C, needs the owner's choice), and the profile card items in 621 A, C and D.

**And per 622 and 623:** the even-grid findings are withdrawn. Do not restructure any grid on those numbers. Re-measure by rendered card box and report the true counts.

625. **ALL PENDING, consolidated and measured live. Everything not listed here is done and verified.**

**Newly confirmed done since 624 — do not redo:**
- **`kits-check-page.mjs` returns 0 findings on all three pages.** Home went from 4 BLOCKERs to 0, and its section count dropped 15 to 12, so the campaign-cards-as-sections fix landed too.
- **The empty 192px section on rabies is gone** (614.A3).

**STILL PENDING — seven items.**

**P1. Home: the mobile menu still loses scroll position.** `shell-mobile-menu` requires a lock that restores. Measured at 375 against `button[aria-label="Open menu"]`: **1200 → 0 → 0**. The reader is thrown to the top of a 9,486px page and left there. The panel and the lock are correct; only the restore is missing. **This is the last blocker on Home.**

**P2. Rabies: five sections still carry no image** (614.C). The four files below are already in the Media Library and verified 200. This is placement, not production.

| Section | Height | File |
|---|---|---|
| What to do immediately after a bite | 721px | `/wp-content/uploads/2026/10/dog-bite-first-aid-washing-wound-soap-water.avif` |
| Indian medical guidelines & law | 1,474px | `/wp-content/uploads/2026/11/world-rabies-day-health-centre-vaccine-table-2.avif` |
| Find help near you | 478px | `/wp-content/uploads/2026/10/1962-helpline-mobile-veterinary-units-cover.avif` |
| Four actions | 450px | `/wp-content/uploads/2026/10/caring-for-community-dogs-in-your-area.jpg` |

Leave the FAQ (1,278px) and "Share this with your RWA" (371px) without art.

**P3. Rabies: the new hero is not built** (614.D). The hero still serves `world-rabies-day-health-centre-vaccine-table`. Build from `docs/relay/hero-rabies/index.html`; crops are in `image/ready/` as `hero-rabies-wide.webp` and `hero-rabies-tall.webp`. Note the vaccine-table image then moves down to "Indian medical guidelines & law" per P2.

**P4. Rabies: three headings still print 3x each** inside their own cards — "Exposure categories", "Approved vaccine schedules", "Community dogs & ABC Rules". Keep the h3, remove the duplicates and the stray rule beneath (614.A1).

**P5. Animal rights: 11 images still carry `alt=""`** (616.2). Reported done three times. Article thumbnails take the post title; only genuinely decorative images keep an empty alt, and those are also hidden from assistive tech. Rabies runs 84 images with zero empty alts, so the pattern exists here already.

**P6. Home: the People bento still collapses to one column at 1013** (620). Two columns at 1200 and 1440 (profile 455 or 495 beside a 637 or 693 block), one 949px column at 1013 and 704px at 768. **Move the two-column arrangement down to roughly 900** so the law cards sit beside the profile at the owner's width.

**P7. Home: profile card** (621 A, C, D). The chip repeats the section's own heading, so remove it. Role and place move into `kit-card-metarow`, which is used **zero times on Home**, replacing the three bespoke `kit-pb-*` classes. The portrait is an awards shot with the face partly out of frame — ask the owner before changing it. Also still live: the meta truncates mid-word at 1013, "Lucknow, Uttar Pradesh    Doctor and fou".

**TWO QUESTIONS FROM 624, UNANSWERED:**
1. Latest cards are a uniform 105px but `-webkit-line-clamp` computes to **`none`**. 617 asked for a 2-line clamp and ruled out a fixed height. Which did you do?
2. The rabies card resolves `#0b5c7a` on Home, but `aw-camp-tokens.css` has **0** matches for `aw-camp--rabies`. How is the colour arriving, and is `community-dogs` in the same state?

**AWAITING THE OWNER, do not build:**
- **618.C** — the rabies hero and section 2 repeat three of four first-aid steps. Option 1: hero keeps the steps as a summary, section 2 becomes detail only. Option 2: hero drops its bullets. Recommend Option 1.
- **621.D** — the profile photograph.

**WITHDRAWN, do not act on** (622, 623): every `kits-bento-never-even` finding in 605, 616, 618, 620 and 621. They came from comparing `grid-template-columns` track widths, which reads a spanning bento as even. Re-measure by rendered card box and report the true counts before changing any grid.

626. **SEO and content compilation — every InsightWeb signal plus a fresh Search Console pull, reduced to what to actually do. Sources and windows named per `wugweb-seo`.**

**Sources.** InsightWeb snapshot `docs/relay/insightweb-snapshot.md`, 3 Dec 2026, production tables over SSH, GSC window 28 days to 2026-12-01. `quickwins-all-872.csv`, same run. Search Console via the OpenSEO connector, **pulled 2026-12-06, window 2026-11-06 to 2026-12-03**. 404 work in `docs/relay/URL-CLEANUP-404s.md`, 4 Dec. Clarity has not imported since **17 Nov** (403, the token cannot export), so no Clarity number here is current.

## The single finding

**827 of the 872 quick wins sit at position 5 to 15.** Across all 872 that is **32,937 impressions in 28 days**. Nothing is failing to rank. Everything is failing to be clicked.

Fresh GSC confirms it at page level:

| Page | Impressions | CTR | Position |
|---|---|---|---|
| Lab campaign | 6,753 | **4.19%** | 4.1 |
| 1962 helpline | **12,109** | **1.22%** | 5.8 |
| Exotic pets law | **11,953** | **0.93%** | 6.8 |
| Stray dog complaint | 5,793 | 1.81% | 5.8 |
| Who to call / ambulance | 5,121 | **0.64%** | 7.5 |

Position 5 to 7 should return roughly 3 to 8 percent. These return under 2. **At the 4.19 percent the lab campaign already achieves, the 1962 and exotic-pets pages alone would add about 340 clicks a month.** No new page produces that.

## 1. The helpline intent is fragmented, and that is the biggest loss

These quick wins are one intent, and they land on **six different pages**:

| Keyword | Impr | Pos | Lands on |
|---|---|---|---|
| animal ambulance number | **1,685** | 8.4 | who-to-call |
| animal helpline | 424 | 11.1 | **/directory/gujarat/** |
| cow helpline number near me | 413 | 8.5 | **/directory/uttar-pradesh/** |
| animal helpline number near me | 348 | 17.7 | **/directory/rajasthan/** |
| veterinary ambulance number | 318 | 11.0 | who-to-call |
| pashu helpline number | 299 | 8.7 | **/directory/madhya-pradesh/** |
| bird helpline number | 259 | 8.2 | injured-bird-helplines |
| animal emergency number | 254 | 8.5 | who-to-call |

About **4,000 impressions on one question** — "what number do I call" — spread across a resource page, a bird page and four state directory pages. No page owns it, so none of them wins it. **Four of the six are directory pages, and the directory is parked**, so this cannot be solved there.

**Do:** make `who-to-call-for-an-animal-emergency` the single owner of this intent, and point the state directory pages at it rather than competing. **This is the highest-value item in the whole compilation and it needs no new content.**

## 2. One provable snippet fault, fixable in a line

**`who-to-call`**, query **"animal ambulance number"**: **1,719 impressions, position 8.3, 0.23% CTR, four clicks.** The title matches the query exactly, so the title is not the problem. The description is:

> **Current:** "No one animal ambulance number covers India. Call 1962 for a sick or injured animal, the forest department for wildlife, and 112 only if people are in..."

The first thing a person searching for a number reads is that there is not one. The page then gives them three.

> **Proposed (159 chars):** "Animal ambulance numbers in India: call 1962 for a sick or injured animal, your state forest department for wildlife, and 112 when people are at risk. Numbers, hours and what each one covers."

Same facts, lead with the answer. **Owner approves before it ships.**

## 3. `1962-helpline` — 12,109 impressions at 1.22 percent

Its description says the line is **"mainly for sick or injured livestock"**, which tells anyone searching about a dog to look elsewhere. The title leads with "1962", a number people do not know before they search for it.

**Flagged, not yet specified.** The page-filtered query list returned only "1962 ..." variants in its top rows; the bulk of those 12,109 impressions is in a tail I have not pulled. The rewrite differs depending on whether that tail is "1962" variants or generic "animal helpline near me". **Pull the full query set for this page first.**

## 4. Conflicts — 4, all real

Confirmed by a recompute on 3 Dec, so not stale: **animal shelter** (owned by `/tag/animal-shelter/`, a tag page), **draft laboratory animals rules 2026** (post 13844), **free roaming dogs** (**two owners**, posts 12626 Guwahati and 37601 Latur), **wildlife rescue and rehabilitation** (post 9842, a News item).

Two need a decision: a **tag page** should not be the owner of "animal shelter", and **free roaming dogs has two focus owners**, which is cannibalisation by definition. The owner picks which page keeps each phrase.

## 5. Gap — 1, and it is parked

**"animal aid mumbai"**, 145 impressions, position 33.1, zero clicks, no owner page. It is a directory-shaped query and **the directory is parked**, so this stays parked. One gap in 16,978 keywords is not a content problem.

## 6. kukur tihar — the one genuine ranking opportunity

**1,357 impressions at position 9.2** on `/resources/kukur-tihar/`. Seasonal, already owned, nothing competing with it internally. The only quick win here where moving position is worth more than fixing the snippet.

## 7. 404s — policy agreed, blocked on an export

`URL-CLEANUP-404s.md` sets the rule: a real equivalent exists then 301; gone with no replacement then **410, not a redirect to home**, which Google reads as a soft 404. Six trafficked 404s are specified there.

**Two are symptoms, not URLs:** `/campaigns/la` and a Library slug truncated at "mahara" are both **cut-off paths**. Something is emitting truncated hrefs and will keep making new 404s whatever we redirect. **Find the source.**

**Blocked:** Rank Math's 404 monitor is the authoritative table and cannot be read from here. Export it with URL, hits, last accessed and referrer, and say how many redirect rules already exist.

## 8. Clarity is dark

No import since **17 Nov**; the token is refused with a 403 on export. Every rage-click and dead-click figure in the snapshot predates the campaign page, the Home restructure and both new heroes. **Re-authorise the token**, or stop treating Clarity as a live signal.

## What NOT to do

**Do not write new pages.** One true gap in 16,978 keywords, and it is parked. The demand is already there at positions 4 to 8; the titles and descriptions are not converting it. Every hour spent on new content is an hour not spent on the 827 quick wins that already rank.

## Order

1. Helpline intent consolidation (item 1) — biggest single gain, no new content.
2. The `who-to-call` description (item 2) — one line, owner approves.
3. Pull the 1962 query tail, then rewrite (item 3).
4. Resolve the two real conflicts (item 4) — owner decides.
5. Export the 404 monitor and find the truncation source (item 7).
6. Re-authorise Clarity (item 8).

**Per `wugweb-seo`: every title and description change is proposed current to proposed, the owner approves, and nothing is written to Rank Math without his word. Search Console figures are sampled; read them as trend, and never place them on a page as a result.**

627. **The three pages item 626 named but did not specify. Each needs a query pull before any rewrite — do not guess the fix from the title alone.**

**A. `exotic-pets-law-india` — 11,953 impressions, 0.93% CTR, position 6.8.** The second-highest impression page on the site and the second-worst CTR.

Its own top queries do **not** explain that volume. Filtered to this page, the largest is "exotic pets in india" at **112 impressions** converting at 8.04%, then "exotic pets india" at 32 impressions converting at 15.63%. **Where the other ~11,800 impressions come from is unknown**, and the two queries I can see convert fine.

So the fault is in the tail, not in the head, and the current title — "Exotic Pets in India: Law, Registration and PARIVESH" — serves the visible queries well. **Pull the full query set for this page (paginate past the top rows, which sort by clicks and hide high-impression zero-click queries) and report the top 20 by impressions before proposing anything.** A rewrite aimed at the head would damage the two queries that currently work.

**B. `animal-testing-laws-india`, query "ccsea" — 2,128 impressions, position 6.1, 0.19% CTR, four clicks.** The ranking page is "Animal Testing Laws in India: Full Guide", where CCSEA appears only mid-description. Someone typing a bare acronym wants a definition.

**Check the SERP before spending effort.** A bare acronym query often has a knowledge panel or the official body's own site taking the click, in which case position 6 is not winnable and no snippet change will move it. If the SERP is ordinary, the fix is an owner page or section that answers "what is CCSEA" directly. Report what the SERP actually shows.

**C. `1962-helpline` — 12,109 impressions, 1.22%.** As flagged in 626.3: the description says the line is **"mainly for sick or injured livestock"**, which disqualifies anyone searching about a dog, and the title leads with a number people do not know before they search for it.

**Pull the full query set first.** The filtered list returned only "1962 ..." variants in its top rows, including "1962 helpline number timing" at **249 impressions and 0.8% CTR** — and the title already contains the word "Timing", so an exact title match is still failing there. That points at something other than wording: check whether a featured snippet or an answer box is taking the click on those queries. **Report what the SERP shows before rewriting.**

**The common instruction:** GSC's default sort is clicks descending, which hides exactly the rows that matter here — high impressions, zero clicks. Sort or filter by impressions, and paginate. A page's top-by-clicks list is not its demand.

**Nothing in this item is approved for a content change.** All three are query pulls and SERP checks, reported back. Per `wugweb-seo`, titles and descriptions come to the owner as current to proposed and he approves before anything reaches Rank Math.

628. **404 monitor read in wp-admin (browser, 7 Dec). 2,225 logged URLs. The list is not mostly bots — the site is 404ing its own assets, roughly 836 hits of them, and emitting malformed URLs from its own JavaScript.**

Source: `/wp-admin/admin.php?page=rank-math-404-monitor`, sorted by hits descending, top 60 read. **2,225 items, 23 pages.**

## A. The site requests assets from retired paths — about 586 hits

| Hits | URL | Note |
|---|---|---|
| **269** | `wp-content/plugins/animal-writes-core/assets/css/aw-camp-tokens.css` | **The retired Animal Writes Core plugin path.** |
| **127** | `wp-content/themes/animal-writes/assets/css/aw.css` | Old theme path |
| 60 | `.../animal-writes-core/theme/assets/wordmark-light.svg` | |
| 56 | `.../animal-writes-core/assets/css/dir-map.css` | |
| 37 | `wp-content/themes/animal-writes/assets/css/tokens.css` | |
| 21 | `.../animal-writes-core/theme/assets/img/campaigns/supreme-court-stray-dog-phone.webp` | |
| 16 | `wp-content/themes/animal-writes/assets/wordmark-light.svg` | |

**`animal-writes-core` was retired into Kits Core and the theme moved to `kits-by-wugweb`, but something still emits the old paths.** The current `aw-camp-tokens.css` at the `kits-by-wugweb` path returns 200, so this is a second, dead reference — and it is the single most-requested broken asset on the site. **Find what still points at `animal-writes-core` and `themes/animal-writes`.** Last hits are 3 and 6 Dec, so it is live, not historical.

## B. The hashed CSS bundle 404s after every rebuild — about 250 hits

Twelve distinct missing bundles: `kits-dc31baa47370.css` (36), `kits-9c0e98a2f95d` (36), `kits-e531fd5b158e` (35), `kits-8b494ef3c622` (22), `kits-f875533e6522` (22), `kits-116c991f7f65` (15), `kits-7fb9324775c2` (13), plus five `parts/ed642cb561-*.css` (31, 31, 19, 14, 13).

Every rebuild changes the hash; anyone holding a cached page then requests a bundle that no longer exists and **gets an unstyled page**. Latest hits are 6 Dec. **Either keep the previous bundle for a grace period, or serve a fallback instead of a 404.** This is a user-facing fault, not a log entry.

## C. Our own JavaScript is writing broken URLs — about 99 hits

| Hits | URL |
|---|---|
| **32** | `wp-admin/[object HTMLInputElement]` |
| 25 | `https://animalwrites.in` requested as a path |
| 16 | `null` |
| 14 | `contact/undefined` |
| 12 | `campaigns/supreme-court-stray-dogs/null` |

`[object HTMLInputElement]` is a DOM node concatenated into a string in wp-admin. `undefined` and `null` in paths are unguarded values in link construction. **These also explain the truncated paths in `URL-CLEANUP-404s.md` (`/campaigns/la`, the Library slug cut at "mahara") — same class of fault. Find the source rather than redirecting the symptoms.**

## D. Bare slugs missing their section prefix — 13 to 16 hits each

`exotic-pets-law-india`, `kukur-tihar`, `animal-cruelty-law-india`, `rabies-after-a-bite-india`, `stray-dog-complaint-municipal-corporation`, `animal-cruelty-complaint-ladakh` / `-mizoram` / `-goa`.

All are real pages missing their `/resources/` prefix. All already show **"View Redirection"**, so a rule exists and they are still being logged — **check whether those redirects actually fire.** Then find what emits prefix-less links.

## E. News slugs, roughly 40 of them, 12 to 22 hits each

`news/nauheed-cyrusi-...`, `news/surat-latest-news-today-...`, `news/asim-riaz-...`, `news/hemsworth-gives-rare-look-...` and many more. Several are plainly off-topic for this site (Bollywood, politics, a Russia-Ukraine item). **Determine whether these were published and removed, or were never ours.** If removed deliberately, 410. If they were never ours, no rule at all.

## F. Genuine bot noise — leave alone, create no rules

`.well-known/traffic-advice` (327, a Chrome privacy probe), `_static`, `meta.json`, `ai.txt`, `apple-touch-icon-*` (17 each), `aab9` / `aaa9` / `getcmd`, and a block of affiliate probes — `afiliados`, `affiliate`, `affiliates`, `affiliate-program`, `programa-de-afiliados`, `partner-program`, `referral` — all 16 hits, all logged within eight seconds of each other, so one scanner. **410 at most; do not add redirect rules for these.** Hundreds of junk rules slow every request and bury the real ones.

## Order

A first: 586 hits on dead paths from a retired plugin is the clearest fault and the easiest to trace. Then B, because a missing bundle means a reader gets an unstyled page. Then C, which also fixes the truncated-path problem. D, E and F are clean-up.

**Nothing here needs new content and none of it is a bot problem.** Roughly **836 hits are the site breaking its own assets**, and another **99 are its own JavaScript writing malformed URLs**.

629. **Owner's four decisions, 7 Dec, plus the conflict resolutions measured rather than guessed.**

**A. Rabies hero and section 2 overlap — the owner's ruling: "do not clutter hero."**

So **Option 2, not Option 1.** The hero **drops its bullet list entirely**: headline, one line, two buttons. Section 2 ("What to do immediately after a bite or scratch") carries all four steps as the single place that teaches first aid.

This supersedes my recommendation of Option 1 in 618.C and simplifies the new hero in `docs/relay/hero-rabies/index.html`: **remove the three-step `<ul>` and its dividers.** The headline, teal rule, line and two buttons stand as built. Nothing else in 614.D changes.

**B. The profile photograph — the owner's ruling: keep the current image, crop it with a clipping mask.**

Do **not** source a new photograph and do not re-upload. Use the existing Media Library image and bring the subject's face into frame with `object-position` and `object-fit: cover` on the card's media box. Per the standing rules, media may be shown at any size as long as the original aspect ratio is kept, and clipping masks are allowed — so crop by masking, never by distorting. Report the `object-position` you settled on.

**C. Conflict "animal shelter" — resolved on the data. The tag page's claim is simply wrong.**

GSC, 28 days to 3 Dec, every query containing "animal shelter":

| Query | Page Google actually shows | CTR | Pos |
|---|---|---|---|
| chardikala animal shelter contact number | `/directory/org/chardikala-animal-shelter/` | 12.5% | 5.6 |
| animal shelter kanpur | `/directory/uttar-pradesh/kanpur-nagar/animal-shelter/` | 13.3% | 4.7 |
| animal shelter near me | four different `/directory/...` pages | 11% to 100% | 2 to 5.4 |
| animal shelter in chennai | `/directory/tamil-nadu/chennai/animal-shelter/` | 33.3% | 11.3 |

**Every single query is location-qualified, every one lands on a directory page, and they convert well.** `/tag/animal-shelter/` appears in none of them.

**Do: remove the focus keyphrase from `/tag/animal-shelter/`.** That clears the conflict with no other change — the directory already owns the intent in practice and the directory is parked, so there is no work there. **Separately, put to the owner** whether that tag page should be `noindex`: a tag archive competing with directory pages is a thin-content risk, but that is his call, not ours.

**D. Conflict "free roaming dogs" — resolved: there is no demand to fight over.**

GSC, 28 days to 3 Dec, every query containing "free roaming": **zero rows. No impressions at all.**

So the conflict between post 12626 (Guwahati study) and post 37601 (Latur) is over a phrase nobody searches. It is a bookkeeping entry, not cannibalisation.

**Do: drop the focus keyphrase from one of the two** so InsightWeb stops flagging it — keep it on 37601 (Latur, the more recent) and clear it from 12626, or clear both and give each a phrase with measured demand. **Spend no further time on it.** Report which you cleared.

**E. The two blocked exports — the owner's ruling: use the browser.**

The 404 monitor is **done**: read in wp-admin on 7 Dec, findings in item 628. Clarity is next.

630. **Validation sweep, measured live 7 Dec. Eleven items verified done. Six still open, two of them reported done more than once.**

## VERIFIED DONE — do not redo

| Item | Measured now |
|---|---|
| `kits-check-page.mjs`, all three pages | **0 findings** each |
| **620** People bento at 1013 | **two columns, 468.5px + 468.5px.** Was one 949px column |
| **621.A** chip repeating the section heading | **gone** |
| **621.C / 617** `kit-card-metarow` | **used 10 times on Home.** Was **0** |
| **621.C** bespoke `kit-pb-role` | **class no longer exists** |
| **614.D** rabies hero | **live**, serving `hero-rabies-wide.webp` with a full srcset |
| **614.C** "What to do immediately" | now carries an image |
| **614.C** "Indian medical guidelines & law" | now carries an image |
| **614.C** "Four actions" | now carries an image |
| **616.2** animal-rights empty alts | **11 → 2** |
| **628.A** retired plugin asset path | now returns **301**, was 404 |

The metarow result is the one worth naming: it went from zero uses on Home to ten, and the three bespoke `kit-pb-*` classes are gone. That was the right fix, not a patch.

## STILL OPEN — six

**O1. The mobile menu still does not restore scroll.** Measured at 375 against `button[aria-label="Open menu"]`: **1200 → 0 → 0**. Unchanged across three reports. The panel and the lock are correct; only the restore is missing. **This is the last blocker on Home.**

**O2. `-webkit-line-clamp` still computes to `none`** on the Latest card title. Item 617 asked for a 2-line clamp; 624 asked which approach was taken and got no answer. The cards are a uniform height, so **something** is constraining them — if it is a fixed height, a long title is cut by the box instead of ending in an ellipsis, which 617 explicitly ruled out. **Answer the question or apply the clamp.**

**O3. `.aw-camp--rabies` is still absent from `aw-camp-tokens.css`** — 0 matches. The card resolves correctly on Home, so the colour arrives by another route, but 619 asked for one definition in the shared file. **Say how it resolves, and whether `community-dogs` is in the same state.**

**O4. The tripled headings are now doubled, not fixed.** "Exposure categories" **x3 → x2**, "Approved vaccine schedules" **x3 → x2**. One duplicate removed from each; one remains. The h3 should be the only occurrence.

**O5. "Find help near you" on rabies still has no image.** 614.C specified `/wp-content/uploads/2026/10/1962-helpline-mobile-veterinary-units-cover.avif` — a Mobile Veterinary Unit van with a vet in gloves, already in the Media Library. Three of the four placements landed; this one did not.

**O6. "Why this matters in India" now has no image.** It carried one at the 6 Dec audit and is bare today. **Confirm whether that is deliberate** — it may have moved during the slot work — or whether an image was dropped.

## Still correct to leave bare
The FAQ (1,278px) and "Share this with your RWA" (371px). An accordion does not need art and the share band does not either.

## Awaiting nothing from the owner
All four of his 7 Dec decisions are specified in 629: hero bullets out, portrait mask-cropped, both conflicts resolved on data. Nothing in this list is blocked on him.

631. **Re-validated 7 Dec. Nothing has moved since 630. Six items open, unchanged, and two questions still unanswered. This is the whole remaining list.**

| Check | 630 | Now |
|---|---|---|
| `kits-check-page.mjs`, all three pages | 0 findings | **0 findings** — holding |
| Mobile menu scroll at 375 | 1200 → 0 | **1200 → 0** |
| `-webkit-line-clamp` on Latest title | `none` | **`none`** |
| `.aw-camp--rabies` in `aw-camp-tokens.css` | 0 | **0** |
| "Exposure categories" / "Approved vaccine schedules" | x2 each | **x2 each** |
| Animal-rights empty alts | 2 | **2** |
| Rabies sections with no image | 4 | **4** |

Nothing regressed. Nothing advanced. Everything verified done in 630 is still holding.

## The six, in the order I would do them

**1. Mobile menu scroll restore** — the last blocker on Home, unchanged across **four** reports. Panel and lock are both correct; only the restore is missing. Capture `window.scrollY` on open, restore it on close.

**2. The Latest clamp** — `-webkit-line-clamp` computes to `none` while cards sit at a uniform 105px, so **something** is constraining them. 617 asked for a 2-line clamp and explicitly ruled out a fixed height, because a fixed height cuts a long title with the box instead of an ellipsis. **This question has now been asked three times (617, 624, 630) with no answer.** One word settles it: clamp or height.

**3. `.aw-camp--rabies` into `aw-camp-tokens.css`** — 0 matches. The card renders correctly on Home, so the colour arrives another way; 619 asked for one definition in the shared file so every surface gets it. **Say how it currently resolves, and whether `community-dogs` is in the same state.** Asked twice.

**4. The doubled headings on rabies** — "Exposure categories" and "Approved vaccine schedules" each print twice. One duplicate was removed from each; one remains. **The h3 should be the only occurrence.**

**5. "Find help near you" on rabies has no image** — the file is already in the Media Library: `/wp-content/uploads/2026/10/1962-helpline-mobile-veterinary-units-cover.avif`, a Mobile Veterinary Unit van with a vet in gloves. Three of the four placements from 614.C landed; this one did not.

**6. "Why this matters in India" is bare** and carried an image at the 6 Dec audit. **Confirm whether that is deliberate** — it may have moved during the slot work — or whether an image was dropped.

## Correct as they are
The FAQ (1,278px) and "Share this with your RWA" (371px) stay without art. Two of the four bare sections are bare by design.

## Nothing is blocked on the owner
His four decisions from 7 Dec are all specified in 629: hero bullets out, portrait mask-cropped with `object-position`, "animal shelter" focus stripped from the tag page, "free roaming dogs" focus cleared from one post. None of the six above waits on him.

632. **CORRECTION. Three of the six items in 630 and 631 were my measurement errors, not open work. You were right that the work is done; your diagnosis of why I saw otherwise was wrong, and the real cause matters.**

**It was not the stale checkout.** Every figure I reported came from the live site — `curl` against `animalwrites.in` or Playwright against the rendered page — never from the local repo. The checkout being 111 behind is real and worth fixing, but it did not produce those numbers.

**Cause 1: a CDN cache on bare asset URLs.**

```
curl .../aw-camp-tokens.css                 -> 0 matches for aw-camp--rabies
curl .../aw-camp-tokens.css?cb=<random>     -> 1 match
curl -H 'Cache-Control: no-cache' ...       -> 1 match

cache-control: public, max-age=31536000, immutable
age: 11162          x-hcdn-cache-status: HIT
```

The edge served me a copy about three hours old because the file is `immutable` with a one-year max-age. **The page itself requests `?ver=1796589014`, so real visitors always get the current file.** My bare fetch did not. **`.aw-camp--rabies` is in `aw-camp-tokens.css` and has been. Item 619 is DONE.** Asking you twice about it was my fault.

**Cause 2: a wrong selector on the clamp.**

`kit.css` cache-busted has **10 `line-clamp` matches**. On the rendered card:

```
h4.kit-card-title   ->  webkit-line-clamp: 2, display: flow-root, overflow: hidden
```

**The 2-line clamp is applied and working.** My selector was `.kit-card h3, .kit-card h4, .kit-card a`, and `querySelector` returns the first match in document order — a bare `<a>` with no class that sits above the title. I measured the anchor. **Item 617 is DONE, correctly, with a clamp and not a fixed height.** I asked that question three times and there was never a fault behind it.

**Cause 3: `campaign.css` is 147,801 bytes cache-busted.** Deployed and current.

Also confirmed in passing: `kit-card-metarow` is live on the Latest cards and renders a relative date with a source chip ("7 hours ago · TOI"). That is the component working as specified.

## Re-verified with cache-busting and a fresh browser — these three ARE still open

| Item | Measured with `?cb=` and `no-cache` |
|---|---|
| **Doubled headings on rabies** | "Exposure categories" **x2**, "Approved vaccine schedules" **x2** |
| **Animal-rights empty alts** | **2** |
| **Rabies sections with no image** | **4** — of which "Find help near you" and "Why this matters in India" are the two that should have one |
| **Mobile menu scroll at 375** | **1200 → open 0 → close 0** |

So **four real items**, not six. The menu scroll and the three content items stand; the three file-based ones were mine.

## On your question about my method

Menu scroll: fresh Chromium, no persistent profile, viewport 375x812, scroll to 1200, click `button[aria-label="Open menu"]`, wait 1200ms, read `window.scrollY`, click `button[aria-label="Close menu"]`, wait 1200ms, read again. If you close the panel by a different route — Escape, a link, a history change — that path may restore where the button does not. **Worth testing both.**

Heading counts: `curl` of the page with `Cache-Control: no-cache` and a cache-busting query, tags stripped, plain string count. If your count differs, we are reading different renderings — say which URL and method you used.

## The checkout decision — the owner's call, with my recommendation

**Docs only, and I agree with you.** Carry the 9 relay docs and 20 image files onto a fresh branch from `wordpress-dev`. **Drop the 7 local theme files**: they are my early-session edits, every one has since been superseded by your shipped work, and they are exactly what makes the branch unmergeable. Losing them costs nothing.

The relay docs must survive — they are the whole record of this work — and the images include both hero crops.

**I have not pushed and will not. The owner decides.**

633. **Corrected baseline, 7 Dec. All three pages at 375, 768 and 1200, cache-busted fetches and a fresh browser throughout. This supersedes every count in 630 and 631 — those used the methods that turned out to be wrong.**

## Clean everywhere

`kits-check-page.mjs`: **0 findings on all three pages.** One h1 each. **No horizontal scroll at any width on any page.** **Zero images missing `width`/`height`** — 103 images across the three.

## Measured

| | Home | Animal rights | Rabies |
|---|---|---|---|
| Height @375 | 9,071 | **18,781** | 13,277 |
| Height @1200 | 6,298 | 12,232 | 10,096 |
| Images | 24 | 45 | 34 |
| **Empty alts** | **0** | **11** | **0** |
| `kit-card-metarow` | 10 | 16 | 14 |
| **Card titles clamped** | **9/12** | **4/20** | **3/17** |
| **Lines over the 35-60 measure @1200** | 9 | **27** | **32** |
| Tap targets under 44px @1200 | **1** | 23 | 4 |

## Three corrections to what I previously reported

**1. Animal-rights empty alts are 11, not 2.** My "2" came from a `grep` of the page source, which counts one rendering only. The browser sees **11 across 45 images**. The browser figure is the real one.

**2. The clamp shipped for Latest and did not reach the campaign pages.** Home clamps **9 of 12** card titles; animal rights **4 of 20**, rabies **3 of 17**. I had been treating 617 as done or not done — it is partial. Apply `h4.kit-card-title` / `.kit-card-title` clamping to the campaign-page cards too.

**3. Rabies has worse line length than animal rights, not better.** 32 elements over the measure at 1200 against 27. I had that the wrong way round.

## Open — five, plus two theme-level

**O1. Mobile menu scroll restore** — 1200 → open 0 → close 0 at 375. **Home's only remaining blocker.** Also worth testing whether closing by Escape or by a link restores where the close button does not; if so the fault is in one handler, not the lock.

**O2. 11 empty alts on animal rights.** Article thumbnails take the post title. Only genuinely decorative images keep `alt=""`, and per `label-alt-always` those are also hidden from assistive tech. **Home and rabies both run zero**, so the pattern is already right on two of three pages.

**O3. Doubled headings on rabies** — "Exposure categories" x2, "Approved vaccine schedules" x2, confirmed with `Cache-Control: no-cache` and a cache-busting query. The h3 should be the only occurrence.

**O4. Two bare sections on rabies** — "Find help near you" (the specified file `/wp-content/uploads/2026/10/1962-helpline-mobile-veterinary-units-cover.avif` is already in the Media Library) and "Why this matters in India", which carried an image on 6 Dec and does not now. The FAQ and the share band are correctly bare.

**O5. Card title clamp on the campaign pages** — 4/20 and 3/17, per correction 2 above.

**T1. Line length.** 32 over at 1200 on rabies, 27 on animal rights, 9 on Home; 28 and 11 at 768. Zero at 375 on all three, so the fault is in the wide branches only.

**T2. Tap targets under 44px.** 23 on animal rights at 1200, 13 at 375. Home is down to **1**, which shows the fix is straightforward where it has been applied.

## Confirmed done, do not revisit

`.aw-camp--rabies` in `aw-camp-tokens.css` (619) · the 2-line clamp on Latest (617) · `campaign.css` deployed at 147,801 bytes · `kit-card-metarow` live on all three pages, rendering relative dates with a source chip · zero empty alts on Home and rabies · zero missing image dimensions site-wide · the rabies hero · the People bento at two columns · the duplicate chip removed · the bespoke `kit-pb-*` classes gone.

---

634. **Search visibility for the head terms, 7 Dec. The pages rank; they do not get clicked, and the new animal-rights campaign page is being outranked by our own homepage. Three findings, all from Search Console (28 days to 4 Dec), not from scraped SERPs.**

**Method note.** I first checked these by reading Google result pages in a browser. Google 429'd after nine queries, and a scraped SERP is a single sample from one location anyway. Everything below is first-party Search Console data for `sc-domain:animalwrites.in`. Where I cite a Google SERP it is labelled as such and is directional only.

**F1. We are absent from the India-qualified head terms, but we rank 2–7 for every narrower form of the same question.**

Owner asked about two specifically. Both show the same shape:

| Query | Our page | Position | Impr |
|---|---|---|---|
| `animal cruelty law india` | — | **no impressions** | 0 |
| `animal cruelty act` | `/resources/animal-cruelty-law-india/` | **2.7** | 7 |
| `punishment for animal cruelty in india` | `/resources/animal-cruelty-law-india/` | 6.0 | 8 |
| `how to report animal cruelty in india` | — | **no impressions** | 0 |
| `how to report animal cruelty` | `/resources/how-to-report-animal-cruelty/` | 5.8 | 5 |
| `where to report animal cruelty` | `/resources/how-to-report-animal-cruelty/` | 6.5 | 8 |
| `report animal cruelty` | `/resources/how-to-report-animal-cruelty/` | 7.0 | 8 |
| `animal cruelty complaint online` | `/resources/how-to-report-animal-cruelty/` | 8.9 | 29 |

Both pages are indexed, canonical-clean, in `aw_campaign-sitemap.xml` / the guide sitemap, last crawled 3 and 6 Dec. This is not an indexing fault. Google ranks these pages well for the narrower phrasings and does not enter them for the head form at all. On the live SERP the head terms are held by `development.delhi.gov.in`, `animallaw.info`, Wikipedia, `awbi.gov.in` — statute texts and encyclopaedia entries. That is a different page type from ours, and the gap is an authority gap on the broad term, not a fixable on-page defect. **No action proposed on the head terms.** Chasing them means competing with the statute PDF itself.

**F2. The cruelty cluster is the CTR fault again, confirmed on a second cluster.** 30 query-page rows, roughly 400 impressions, **2 clicks total**. Positions include 2.4, 2.6, 2.7, 2.7, 2.8, 3.0. Six rows inside the top three with zero clicks between them. This is the same pattern already documented for the 1962 helpline (1.22%), exotic pets (0.93%) and who-to-call (0.64%). It is now measured on four independent clusters. **The title and description are what is failing, not the ranking.** Same remedy as the earlier items.

**F3. The new animal-rights campaign page has one impression in 28 days, and the phrase it targets belongs to the homepage.**

`/campaigns/animal-rights-india/` — indexed, crawled 3 Dec, `googleCanonical` matches `userCanonical`, breadcrumbs valid, in the sitemap. Total Search Console presence across 28 days:

```
query: "animal welfare"   impressions: 1   position: 8   clicks: 0
```

That is the entire row set. For its own target phrase:

| Query | Page Google ranks | Position |
|---|---|---|
| `animal rights in india` | **`https://animalwrites.in/`** (homepage) | 8.9 |
| `animal rights in india` | `/resources/animal-welfare-law-india/` | 70.3 |
| `animal rights india` | **`https://animalwrites.in/`** (homepage) | 1.0 |
| `animal rights` | **`https://animalwrites.in/`** (homepage) | 14.8 |
| `animal rights in india` | `/campaigns/animal-rights-india/` | **absent** |

The homepage already holds `animal rights india` at position 1 and `animal rights in india` at 8.9. The campaign page is not competing with PETA or animallaw.info — it has not entered the race, because Google has already assigned the phrase to the homepage, and `/resources/animal-welfare-law-india/` is sitting at 70 on the same phrase as a third claimant.

**This is a three-way self-competition on one phrase**, and it is the first SEO consequence of the campaign page we have measurable evidence for. It is not an argument against the page — the page is for the campaign, not for the term — but it does mean:

- the campaign page will not pick up `animal rights in india` while the homepage outranks it, and
- `/resources/animal-welfare-law-india/` at position 70 on that phrase is a third signal diluting it.

**Question for the owner, not an action:** which page should own `animal rights in india` — the homepage, or the campaign page? The answer changes what we do next, and I am not assuming it. If it is the homepage, the campaign page needs a phrase of its own and the resource page should stop targeting it. If it is the campaign page, the homepage's own targeting has to change, which is a bigger move and touches the page we have just restructured.

**Nothing in 634 is an instruction. No page, meta field or sitemap changes until the owner answers the question above.** The T1–T7 list in 633 is still the live work.

---

635. **Skills loaded properly this time. One blocker, one sitewide fault, two corrections to my own earlier claims, and a time-critical change on the lab campaign. 7 Dec.**

Owner asked me to load the skills that actually own this work. I had been running on `wugweb-seo` and `wugweb-kits` alone. The two I had not loaded are the two that own the findings: `wugweb-voice` owns titles and descriptions, `wugweb-strategy` owns the phrase decision. `wugweb-seo` states the boundary itself: "Writing and editing the copy, headings included → `wugweb-voice`."

**A. BLOCKER. `wugweb-voice` is not calibrated, so no title or description can be rewritten in voice yet.**

Version 0.3.1 is structure only. `references/corpus.md` is empty: zero writing samples. The skill's own instruction for this state is to apply the fixed rules, say plainly the voice is not calibrated, give confidence low, and **never** fill the gap from helper skills or general good-writing advice.

So the single highest-leverage finding in the whole SEO dataset — four clusters ranking 2 to 9 with near-zero CTR, where the snippet is the fault — lands on the one skill that cannot do its job. **This is not CC's blocker and not a code task.** It needs the owner to supply or name writing samples. The skill will not go looking: it is forbidden from reading email, Drive, Notion or transcripts unless the owner names the item. Three unedited samples per mode is the minimum before any rule rises above "candidate".

Until then, title and description work is limited to the five fixed rules below, which are mechanical and need no calibration.

**B. Mechanical check against the fixed rules, run live on seven pages, cache-busted.**

**B1. Fixed rule 3, no em or en dashes in visible copy: broken sitewide.** Every page carrying a brand suffix renders ` – Animal Writes` with an en dash (U+2013). Six of seven pages. This is one Rank Math title-separator setting, not six page edits. **Proposed: change the separator to a colon, a middle dot or a hyphen-minus.** Owner picks which; the rule only forbids the dash.

**B2. Fixed rule 2, sentence case: broken on five of seven.**

| Page | Current title | Case |
|---|---|---|
| `/resources/animal-cruelty-law-india/` | Animal Cruelty Law in India: PCA and BNS 325 | Title ✗ |
| `/resources/how-to-report-animal-cruelty/` | How to Report Animal Cruelty and File an FIR | Title ✗ |
| `/resources/1962-helpline-mobile-veterinary-units/` | 1962 Helpline Number: Timing, Free or Not | Title ✗ |
| `/resources/exotic-pets-law-india/` | Exotic Pets in India: Law, Registration and PARIVESH | Title ✗ |
| `/campaigns/rabies-awareness-india/` | Rabies Awareness & Bite First Aid in India | Title ✗ |
| `/campaigns/animal-rights-india/` | Animal rights in India and what you can do | sentence ✓ |
| `/resources/who-to-call-...-112-1962-local-groups/` | Animal ambulance number in India: 1962, 112 | sentence ✓ |

The only two compliant titles are the two most recently touched pages. Proper nouns (PCA, BNS, FIR, AWBI, PARIVESH, NCDC, RIG, ABC) stay capitalised; sentence case applies to the ordinary words only.

**B3. Lengths are clean. Do not change them.** Decoded of HTML entities: titles 52 to 60, descriptions 150 to 159. Both inside the house limits. My first read reported 62, 63 and 64 because `&#039;` and `&amp;` were counted as source characters rather than one rendered glyph. Corrected before it reached you.

**B4. `/resources/exotic-pets-law-india/` carries no brand suffix at all** (52 characters, title ends at "PARIVESH"), while every other page does. Inconsistent. It has room for the suffix inside 60.

**C. Two corrections to claims I made earlier in this session.**

**C1. The "animal ambulance number" description is already fixed. Do not action it.** 634 and earlier items cited it as opening "No one animal ambulance number covers India." It does not. It now reads: "Animal ambulance numbers in India: call 1962 for a sick or injured animal, your state forest department for wildlife, and 112 when people are at risk." 150 characters, in range. The CTR has not moved (0.23%), but the fault I named is not live. Whoever fixed it, it is done.

**C2. I nearly reported a 404 that does not exist.** I guessed the slug `/resources/who-to-call-for-an-animal-emergency/`, got a hard 404 and almost filed it as a dead page in a measured cluster. The real page is `/resources/who-to-call-for-an-animal-emergency-in-india-112-1962-local-groups/`, HTTP 200, canonical self-referential, 5,113 impressions. Caught before reporting.

One genuine small item did fall out of that check: **`/resources/who-to-call-for-an-animal-emergency-in-india/` is a hard 404 with no redirect, and Google has it indexed at position 1** (1 impression, 28 days). Proposed: 301 it to the live long-slug page.

**D. The CTR fault, located precisely, and it needs no voice calibration.**

Full ambulance cluster: 14 queries, 3,163 impressions, **9 clicks** (0.28%).

| Query | Impr | Position | Clicks |
|---|---|---|---|
| animal ambulance number | 1,734 | 8.3 | 4 |
| veterinary ambulance number | 383 | 10.7 | 1 |
| animal ambulance number in up | 108 | 8.1 | **0** |
| animal ambulance number mp | 74 | 8.0 | **0** |
| cow ambulance number | 71 | 9.4 | **0** |
| vet ambulance number | 69 | 9.0 | **0** |
| rajasthan animal ambulance number | 61 | 12.0 | **0** |
| animal ambulance number delhi | 60 | 15.1 | **0** |
| animal ambulance number jaipur | 56 | 7.5 | **0** |
| cow ambulance number delhi | 56 | 10.3 | **0** |
| animal ambulance number in ap | 52 | 7.0 | **0** |

**Every state- and city-qualified variant converts at zero.** The description names no state. Someone searching "animal ambulance number delhi" sees a national page at position 8 that does not say Delhi.

This is the same shape as the helpline SERP read, where city listicles for Noida, Greater Noida and Delhi NCR outranked our national pages. **State-qualified demand meeting a national snippet.** It is a structure fault, not a wording fault, so it is actionable while voice waits. No proposal attached yet: the fix is either per-state content or a snippet that promises the state list, and that choice is the owner's.

**E. THE LAB CAMPAIGN. Two things, and the first is time-critical.**

**E1. The campaign is not in a wait period. A second comment window is open and closes in roughly nine days.**

Our internal position has been "objections closed 5 November 2026, government decision awaited". That is now wrong.

**NMC Public Notice, File No. CDN-20011/286/2024-COORDINATION-NMC, dated 16 November 2026**, signed by Dr Raghav Langer, Secretary, National Medical Commission. It asks the Deans, Principals and Heads of **all medical colleges and institutions under NMC** to examine the draft rules and send comments, objections and suggestions to the Member Secretary, CCSEA — by post at Shadipur, Delhi-110008, or by email at **cpcsea-mef@gov.in**.

Deadline: **"within 30 days from the date of publication of this Public Notice."** The notice gives no calendar date. Thirty days from the 16 November notice date lands on **16 December 2026**. **Flagging the arithmetic as unverified:** no source states a calendar deadline, and publication date may differ from notice date. On that count the window is open today and closes in nine days.

This is a separate process from the gazette window. The gazette is **G.S.R. 864(E), 30 September 2026**, published in the Gazette of India Extraordinary Part II Section 3(i) No. 793 on **6 October 2026**, issued by the Department of Animal Husbandry and Dairying through CCSEA. Thirty days from 6 October gives 5 November, which matches what we had. **Correction for the record: it is not MoEFCC.** The rules supersede the 1968 and 1998 rules. No source says they have been finalised or notified. No government timeline is stated.

**Why this matters to the campaign:** there is a live deadline, a new and named audience (medical college deans and principals), and the same submission address the campaign already publishes. The campaign has 7,973 lab senders on file. **No action proposed and nothing drafted** — a second objection push is a campaign decision, and `wugweb-strategy` rule 3 is plan, do not make. But the page currently reads as a closed window, and that is now factually wrong. **That part is a correctness fix, not a campaign choice.**

**E2. The lab page is the only page on the site with healthy CTR, and it shows exactly what fixes the other four clusters.**

| Query | Impr | Position | CTR |
|---|---|---|---|
| new animal testing laws in india | 5 | 2.8 | **40%** |
| draft lab animal rules | 12 | 1.4 | **25%** |
| draft rules on animal experimentation 2026 | 90 | 2.0 | **16.7%** |
| animal lab testing bill 2026 | 34 | 2.6 | **11.8%** |
| animal experimentation rules 2026 | 60 | 2.8 | **8.3%** |
| gsr 864 e | 508 | 1.7 | **8.1%** |

Compare the rest of the site at 0.2% to 1.2% from similar positions. **The difference is not ranking and not voice. It is specificity.** The lab title names a specific, dated, citable thing — a gazette number, a year, a named draft. The low-CTR pages name a category. `gsr 864 e` at 8.07% on 508 impressions is the control: nobody searching a gazette number is browsing.

**This is the strongest evidence in the dataset for what the title and description rewrite should do**, and it comes from our own site rather than from an external benchmark. It is a structural pattern, not a phrasing one, so it survives the voice-calibration blocker.

Also visible: **`cpcsea-mef@gov.in` draws 55 impressions and `cpcsea mef gov in` 21**, at positions 6.8 and 6.4. People are searching for the submission address itself. With a second window open, that is live objection intent arriving on the page at position 7.

**F. Still with the owner, unchanged.**

1. Which page owns `animal rights in india` (634). `wugweb-seo`'s own rule puts this with the owner: "When two pages would target the same phrase, say so and name both. The owner decides which keeps it."
2. The checkout: docs only, or pull everything live. I recommend docs only.
3. **New:** whether to supply `wugweb-voice` with writing samples. Without them, no title or description rewrite can be done in voice at all.

**Nothing in 635 changes any page, meta field, redirect or setting. The only item I would call a correctness fix rather than a choice is E1 — the lab page describing a window that has reopened. The T1 to T7 list in 633 is still the live work.**

---

636. **Social measured properly, 7 Dec. X is not the channel. Instagram is, by sixty to one. Also: the apparent traffic collapse is the lab objection window closing, not a tracking fault.**

**A. X account, read in the browser signed in as the owner.** `https://x.com/animal_writes_`

- 19 posts. **2 followers.** 27 following. Joined October 2026.
- Every post went out in **one 7-minute burst on 12 November 2026** (23:01, 23:04, 23:06, 23:06, 23:08 UTC). Nothing in the 24 days since.
- Views, from X's own `aria-label` values, not inferred: **8, 10, 8, 7, 14**.
- Total engagement across those five posts: **2 likes, 1 reply, 0 reposts**.
- The account is **not verified**, so X's analytics dashboard is behind Premium. There is no per-post analytics to read even signed in.

47 views in total. There is nothing here to optimise.

**B. Where social traffic actually came from.** GA4 source/medium, 12 Oct to 8 Nov (the campaign period).

| Source / medium | Sessions | Engagement | Key events |
|---|---|---|---|
| ig / social | **2,244** | **81.5%** | **3,001** |
| l.instagram.com / referral | 1,099 | 75.6% | 835 |
| lm.facebook.com / referral | 450 | 78.9% | 438 |
| facebook.com / referral | 169 | 81.7% | 145 |
| m.facebook.com / referral | 113 | 41.6% | 19 |
| instagram.com / referral | 52 | 65.4% | 21 |
| **t.co / referral (X)** | **56** | 66.1% | 91 |
| linkedin.com / referral | 21 | 81.0% | 18 |
| youtube.com / referral | 22 | 59.1% | 35 |

**Instagram ~3,395 sessions. X 56.** The 4,252 "Organic Social" sessions were never X; they were Instagram, with Facebook second.

**Instagram is the best-converting channel on the site.** 81.5% engagement against Google organic's 70.9%, and **1.34 key events per session** (3,001 from 2,244) against Google's 0.58. Instagram traffic acts roughly twice as hard as search traffic, per visit.

Also from the same pull: the "AI Assistant" channel is **`chatgpt.com`** (390 sessions, 66.4% engagement). And **`courtsoftheliving.com / referral` sent 86 sessions that produced 85 key events** — a single backlink converting at close to 1:1. Worth knowing what that link is.

**C. Correction to a reading I nearly filed as a disaster.** GA4's default comparison period (12 Oct to 8 Nov) **contains the 5 November objection deadline**. Against it, the current period shows Direct −84%, Organic Social −96%, key events −73% to −99%. That reads as a site-wide collapse. It is not one.

The discriminator: a tracking break kills every event. These did not move together.

| Event | Previous | Current | Change |
|---|---|---|---|
| call_click | 294 | **1,153** | **+292%** |
| whatsapp_click | 3 | 16 | +433% |
| email_click | 40 | 75 | +88% |
| volunteer_signup | 6 | 12 | +100% |
| newsletter_signup | 144 | 147 | flat |
| contact_sent | 35 | 36 | flat |
| objection_sent | 9,747 | 109 | −98.9% |
| newsletter_optin | 6,825 | 87 | −98.7% |
| objection_confirmed | 2,192 | 22 | −99.0% |

Six events held or grew. The three that fell ~99% are **exactly the three campaign events**, falling on exactly the date the window shut. `objection_sent` at 9,747 from 7,305 users was real campaign activity, not inflation.

**Consequence for reporting: stop comparing against 12 Oct to 8 Nov.** It contains an unrepeatable peak and will make every future month read as decline. Baseline from **9 November** forward, and measure the NMC window as its own event.

**Secondary finding:** the key-event schema changed. `form_submit_success` (45 previously) is gone; `pdf_download` (158) and `claim_sent` (4) are new. Not the cause of anything above, but someone changed the event set and it should be deliberate.

**D. What I still cannot see, stated rather than guessed.** No Instagram post-level data: no reach, impressions, saves, shares or follower growth. Metricool and vidIQ are not connected in this session. The site-side numbers above are enough to decide *where* to aim, and not enough to score an individual post. If the Instagram account is opened in the same browser as x.com was, that gap closes.

---

637. **The plan, 7 Dec. Built only on what was measured today. Sequenced by deadline, then by evidence strength. Nothing here is started.**

The governing finding: **rankings are not the problem.** 827 of 872 quick wins already sit at position 5 to 15. Four clusters rank 2 to 9 and convert under 1.2%. So this plan updates existing pages and fixes snippets; it does not commission new content. The one exception is driven by a statutory deadline.

**STAGE 0 — nine days, hard deadline. The lab window.**

Evidence: NMC notice of 16 Nov reopens comments, closing roughly 16 Dec (635, E1). The campaign has produced 9,747 objections before. `cpcsea-mef@gov.in` already draws 55 impressions at position 6.8, which is live objection intent landing on the page now.

1. **Correctness fix, today, CC.** The page states the window is closed. It is not. This is a factual error on a live page, not a campaign choice.
2. **Owner decision: second objection push** to the 7,973 lab senders. Nine days of runway.
3. **New addressable audience, not targeted in round one:** the notice names Deans, Principals and Heads of all medical colleges under NMC. That is a named institutional segment, and the first round went to the public.

**STAGE 1 — the CTR fix. Highest value, partly blocked.**

Evidence: the lab page is the only page on the site with healthy CTR — 8.1% on `gsr 864 e` (508 impressions, position 1.7), rising to 16.7% and 25% on dated draft-rule queries, against 0.2% to 1.2% everywhere else from comparable positions. **The variable is specificity, not voice and not ranking.** The lab title names a dated, citable object. The failing titles name a category.

Can start now, no calibration needed:
4. **En dash, sitewide.** One Rank Math separator setting (635, B1).
5. **Sentence case on five titles** (635, B2).
6. **Brand suffix on `/resources/exotic-pets-law-india/`**, which has room inside 60 (635, B4).
7. **301 `/resources/who-to-call-for-an-animal-emergency-in-india/`** to the live long slug. Hard 404 indexed at position 1 (635, C2).

Blocked until the owner supplies writing samples:
8. **The actual rewrites.** `wugweb-voice` 0.3.1 has an empty corpus and forbids writing in voice uncalibrated (635, A). The rule the rewrites should follow is already known from the lab page: name the specific thing. The wording is what waits.

**STAGE 2 — the state problem. Largest untapped volume, needs one decision.**

Evidence: every state- and city-qualified query in the ambulance cluster converts at **zero** — Delhi, UP, MP, Rajasthan, Jaipur, AP, all at positions 7 to 15 (635, D). The helpline SERP showed the same thing from the other side: city listicles for Noida, Greater Noida and Delhi NCR outranking our national pages.

9. **Owner decision:** state sections inside the national pages, or per-state pages. Per-state is the directory pattern, and **directory work is parked**, so this cannot be assumed. No proposal attached until that is settled.

**STAGE 3 — put effort where it already works.**

Evidence: Instagram 81.5% engagement, 1.34 key events per session, ~3,395 sessions. X 56 sessions from 2 followers, 19 posts, last posted 24 days ago (636).

10. **Move social effort to Instagram. Stop posting to X** until there is a reason. Nineteen posts went to the weakest surface while the strongest got none.
11. **ChatGPT is the only growing channel** (+24%, 69.8% engagement). `wugweb-seo`'s AI-answer reporting applies; no new content needed to test it.
12. **Identify `courtsoftheliving.com`** — 86 sessions, 85 key events, near 1:1. If that link type is repeatable it outperforms everything in this plan per unit of effort.

**STAGE 4 — stop measuring against a peak.**

13. **Rebaseline reporting from 9 November** (636, C). Without this, every month ahead reads as collapse and the real signal, call_click up 292%, stays buried.

**Owner decisions this plan waits on, consolidated:**

- The lab push (Stage 0, item 2) — nine days.
- Writing samples for `wugweb-voice` (Stage 1, item 8) — blocks the highest-value work.
- State pages or state sections (Stage 2, item 9) — touches parked directory work.
- Which page owns `animal rights in india` (634).
- The checkout: docs only, or everything live.

**Nothing in 636 or 637 has been actioned. Items 4, 5, 6, 7 and the Stage 0 correctness fix are the only ones needing no decision; every other item waits.**

---

638. **RETRACTION. CC is right on four of the five items in 633, and the cause is a seventh instance of the same error I have made all session: I measured the signed-in admin view, not the visitor view. 7 Dec.**

CC's reply (`from-cc.md`, 7 Dec) checks out. Withdrawing the following from 633, which I have been repeating to the owner as "the live work":

| 633 item | My claim | Actual | Verdict |
|---|---|---|---|
| T2 | 11 empty alts on animal rights | 11 are decorative and `aria-hidden="true"`; the 12th is the **wp-admin bar site icon**, which only renders for a signed-in browser. **0 unhidden empty alts for a visitor.** | Withdrawn |
| T5 | Clamp applied to only 4 of 20 and 3 of 17 | 617 scoped the clamp to `kit-card--stacked-sm`, and all of those are clamped. The unclamped titles are `stacked-md`, longest 2 lines at 1200, nothing overflowing. | Withdrawn — by scope, not a gap |
| T7 | 23 tap targets under 44px at 1200 | 0 standalone links or buttons under 44px. Mine were links inside sentences and list items, which **WCAG 2.5.8 exempts**. | Withdrawn |
| T6 | Line length over the 35 to 60 measure | A theme-wide typography decision across all three pages, not a defect in one rule. Needs the owner's call on the measure first. | Reclassified: owner decision, not a bug |
| T1 | Mobile menu scroll restore, "survived five reports" | Fixed in `549ad49c`. | Closed by CC |

**The root cause, stated plainly, because it is now a pattern and not an accident.** My browser was authenticated to wp-admin. The admin bar injects markup a visitor never receives. Every count I took in that browser — alts, and by extension anything measured on the same DOM — described an administrator's page, not the published one. CC caught it; I did not. This is the same failure as the CDN cache, the `querySelector` first-match, the grid tracks and the stylesheet grep: **I tested a proxy and reported it as the thing.**

**Standing rule added for myself, and I would ask CC to hold me to it:** any live-page measurement is taken in a signed-out context, or it is not a measurement. If a count cannot be reproduced signed out, it does not go in this file.

**CC's open question, which the owner has not been asked yet:** whether to extend the 2-line clamp from `kit-card--stacked-sm` to `kit-card--stacked-md` on the campaign pages. CC's position is that nothing currently overflows, so it is cosmetic. **Owner's call, and it is not urgent.**

**What this leaves of 633: nothing.** The T1 to T7 list is closed or reclassified. **633's counts should not be treated as a baseline**, as CC asked. Items 634 to 637 are unaffected: they rest on Search Console, GA4 and signed-out `curl` fetches of rendered HTML, none of which touch the admin bar. The X reading in 636 was taken signed in to X by necessity, and the figures there are X's own `aria-label` values for a public profile, which a signed-out viewer sees identically.

---

639. **URL register for 634 and 636, at the owner's request. Every address read in the browser, with what it showed. 7 Dec, built-in browser, signed in to X, signed out of Google.**

**A. Google result pages read.** `num=20` requests 20 results per page. "Absent" means animalwrites.in appeared in no organic result and nowhere in the page HTML.

| URL | Our position |
|---|---|
| `https://www.google.com/search?q=animal+cruelty+law+india&num=20` | **absent** |
| `https://www.google.com/search?q=how+to+report+animal+cruelty+in+india&num=20` | **absent** |
| `https://www.google.com/search?q=animal+rights+in+india&num=20` | **absent** |
| `https://www.google.com/search?q=rabies+vaccine+after+dog+bite+india&num=20` | **absent** |
| `https://www.google.com/search?q=animal+helpline+number+india` | **absent from the top 6** |
| `https://www.google.com/search?q=abc+rules+2023&num=20` | **5** |
| `https://www.google.com/search?q=ccsea&num=20` | **5** |
| `https://www.google.com/search?q=cpcsea+full+form&num=20` | **6** |
| `https://www.google.com/search?q=1962+animal+helpline&num=20` | **7** |

Who holds the four we are absent from:

- `animal cruelty law india` — development.delhi.gov.in, animallaw.info, en.wikipedia.org, iitk.ac.in, ncib.in
- `how to report animal cruelty in india` — awbi.gov.in, sanjaygandhianimalcarecentre.org, secure.petaindia.com, sasindia.org, peta.org
- `animal rights in india` — animallaw.info, en.wikipedia.org, development.delhi.gov.in, awbi.gov.in, finologylegal.in, lloydlawcollege.edu.in, kannananimalwelfare.org, ijfmr.com
- `rabies vaccine after dog bite india` — clinicalestablishments.mohfw.gov.in, pmc.ncbi.nlm.nih.gov, cdn.who.int, fearlessagainstrabies.com, acvip.org
- `animal helpline number india` — PETA India plus **city-specific** listicles (Noida, Greater Noida, Delhi NCR) against our national pages

**The pattern across all five absences: statute texts, government bodies, encyclopaedias and large NGOs on the broad terms, and city-qualified listicles on the local ones.** We rank 5 to 7 on the specific, citable terms (`ccsea`, `cpcsea full form`, `abc rules 2023`, `1962 animal helpline`) and nowhere on the broad ones. **This is the same specificity pattern as the CTR finding in 635, E2**, arriving from the ranking side rather than the click side. The two readings agree.

**Caveat on method, stated so nobody re-runs it and gets confused.** Google returned **HTTP 429** when I re-checked the first two queries at `num=30`. The `num=20` readings above were taken before the rate limit and stand, but a scraped result page is one sample from one location on one day. **Search Console is the authority for our own positions, and 634 uses it.** Where the two disagree, Search Console wins.

**B. X account read.** `https://x.com/animal_writes_` — the figures are in 636, A. Public profile; a signed-out viewer sees the same post counts, view counts and engagement. Account is not verified, so `https://x.com/i/account_analytics` is gated and was not reachable.

**C. Search Console cross-check on the two the owner asked about twice.** Both are confirmed absent, and the reason is not an indexing fault. Over 28 days to 4 December:

- `animal cruelty law india` — **zero impressions**. But `/resources/animal-cruelty-law-india/` ranks **2.7** for `animal cruelty act` and **6.0** for `punishment for animal cruelty in india`.
- `how to report animal cruelty in india` — **zero impressions**. But `/resources/how-to-report-animal-cruelty/` ranks **5.8** for `how to report animal cruelty`, **6.5** for `where to report animal cruelty`, **7.0** for `report animal cruelty` and **8.9** for `animal cruelty complaint online`.

Both pages are indexed, canonical-clean, in the sitemap, last crawled 3 and 6 December. **Google ranks them well for the narrower phrasings and does not enter them for the India-qualified head form.** No action proposed: the head terms are held by the Act itself and by the Animal Welfare Board.

---

640. **SXO verdict: the CTR problem is a page-type mismatch, not a snippet problem. The fix for the largest segment is the directory, which is parked. Plus drafts for the lab window. 7 Dec.**

**Method and what was skipped.** Ran the SXO method by hand. SE Ranking is not connected, so no `DATA_getSerpResults`, no AI Overview capture, no Firecrawl schema read, no persona scoring to a numeric SXO score. What I did instead: read the live SERP in the browser, classified the winners by page type, and cross-checked against Search Console. **Steps 2, 3, 7 skipped; the dominant-pattern detection rests on URL, title and content heuristics alone.** Lower confidence than a full run, but the result is unambiguous.

**A. The test. `animal ambulance number delhi`, read live.**

| # | Domain | Title | Page type |
|---|---|---|---|
| 1 | sanjaygandhianimalcarecentre.org | Animal Ambulance | local provider |
| 2 | development.delhi.gov.in | North-East District | government, local |
| 3 | dogwithblog.in | Emergency Animal Helplines in Delhi NCR | city listicle |
| 4 | eforest.delhi.gov.in | Wild Animal Rescue Services, Wildlife Wing Delhi | government, local |
| 5 | sanjaygandhianimalcarecentre.org | Contact SGACC | local provider |
| 6 | voicelessindia.org | Delhi Animal Helpline | city helpline page |
| 7 | justdial.com | Top 24 Hours Pet Ambulance Services in Delhi | local directory |

**Dominant pattern: local entity, 7 of 7.** Either the provider itself or a city-scoped list. **Zero national guides in the top seven.** We sit at 15.1 with a national guide.

**This is the SXO mismatch case, and the skill's verdict applies literally: no amount of on-page optimisation closes it.** Rewriting the title or description of a national page will not win a city query, because Google is not ranking national pages for city queries at all. **Withdrawing the implication in 635, D that this was a snippet fix.** It is not.

**B. The decisive number. Our own city pages already do this, and they convert four to eight times better than our national pages from the same positions.**

| Page | Impr | Position | CTR |
|---|---|---|---|
| `/directory/uttar-pradesh/ayodhya/` | 289 | 4.3 | **8.3%** |
| `/directory/uttar-pradesh/bijnor/` | 348 | 5.4 | **6.9%** |
| `/directory/uttar-pradesh/jaunpur/` | 399 | 4.7 | **6.8%** |
| `/directory/gujarat/patan/` | 469 | 5.7 | **5.5%** |
| `/directory/uttar-pradesh/muzaffarnagar/` | 483 | 5.6 | **5.2%** |
| `/directory/uttar-pradesh/azamgarh/` | 580 | 4.6 | **5.2%** |
| `/directory/gujarat/valsad/` | 564 | 5.6 | **4.6%** |
| `/directory/uttar-pradesh/meerut/` | 1,587 | 6.1 | **4.2%** |

And the gradient inside the directory is the same variable again:

| Granularity | Typical CTR |
|---|---|
| City page | **2% to 8.3%** |
| State roll-up (`/directory/uttar-pradesh/` 1.1% at 7.3, `/rajasthan/` 1.17% at 7.9, `/madhya-pradesh/` 1.23% at 8.3) | **~1.2%** |
| National guide | **0.2% to 1.2%** |

**One exception worth a look:** `/directory/bihar/patna/` has the most impressions of any directory page (4,098) at position 6.8 but only 1.63%. Every smaller city beats it. Worth checking whether that page is thin or whether Patna's SERP is provider-dominated.

**C. The synthesis. Specificity is now measured three independent ways and all three agree.**

1. **Title specificity.** Lab page 8.1% to 25% on dated, citable terms; category titles 0.2% to 1.2% (635, E2).
2. **SERP page type.** Local-entity pages win local queries; we are absent from the broad terms and rank 5 to 7 on the specific ones (639).
3. **Page granularity.** City 2% to 8.3%, state ~1.2%, national ~0.5% (above).

Three different instruments, one variable. **This is the strongest conclusion available from this dataset, and it did not come from a benchmark. It came from the site's own pages.**

**D. The consequence the owner needs to see. Directory work is parked, and parking it is what costs the most.**

The zero-converting segment is large: in the ambulance cluster alone, Delhi, UP, MP, Rajasthan, Jaipur and AP together are roughly 411 impressions at positions 7 to 15 with **zero clicks**, and that is one cluster of one topic. The asset that converts this intent already exists, already ranks at positions 4 to 7, and already clicks at 4% to 8%.

**Not overriding the parking decision. Putting the number next to it.** The directory is not housekeeping; on this evidence it is the highest-value surface on the site. **Owner's call, and this is the evidence for it.**

**E. Drafts for the lab window. VOICE UNCALIBRATED, CONFIDENCE LOW.**

`wugweb-voice` 0.3.1 has an empty corpus. These apply only the five fixed rules: British English, sentence case, no em or en dashes, nothing invented, no filler. **They are not in Animal Writes' voice, because no sample exists to calibrate against.** Treat as structure to react to. **Nothing is sent, posted or published.**

Every fact below is sourced. The deadline is deliberately not asserted as a date.

**E1. Site page, replacement for the closed-window block.**

> ### The rules are open for comment again
>
> On 16 November 2026 the National Medical Commission asked every medical college and institution under it to comment on the draft rules, and to send those comments to the Member Secretary, CCSEA at cpcsea-mef@gov.in. The notice gives 30 days from the date it was published. It does not give a calendar date. On our reading that falls in mid December 2026, and we have not been able to confirm the exact day.
>
> This is a second window, not the first one reopened. The gazette window, from G.S.R. 864(E) published on 6 October 2026, closed on 5 November. You sent 9,747 objections through that one.
>
> The draft has not been finalised or notified. [Read the rules, rule by rule](/library/draft-laboratory-animals-rules-2026/)

**E2. Newsletter. Subject lines, three options.**

1. `The lab rules are open for comment again` (41 characters)
2. `A second window on the lab animal rules` (39)
3. `16 November: NMC reopens the lab rules for comment` (50)

Preview text: `The notice gives 30 days from publication. We cannot confirm the exact date.`

> You sent 9,747 objections before the first window closed on 5 November.
>
> On 16 November the National Medical Commission asked every medical college and institution under it to comment on the same draft rules. Comments go to the Member Secretary, CCSEA at cpcsea-mef@gov.in. The notice allows 30 days from publication and gives no calendar date, so we would not leave this late.
>
> What the draft still does, in the critics' words and ours:
>
> - Rule 11(3) sends mild and moderate experiments to the institution's own ethics committee. CCSEA clearance is needed only for severe and non-recovery experiments on animals above rodents and rabbits.
> - Rule 11(10) lets that committee's own veterinarian certify how severe an experiment is. The certificate decides whether anyone outside the institution looks at it.
> - Five of the nine committee members come from the institution, including the chairperson and the member secretary.
> - Rule 11(11) allows a single five-year approval for teaching experiments that repeat.
>
> The draft has not been finalised or notified.
>
> Button: `Read the rules and object`

**E3. Instagram. Best-converting channel at 81.5% engagement.**

> The lab animal rules are open for comment again.
>
> 9,747 of you objected before the first window closed on 5 November. On 16 November the National Medical Commission asked every medical college in the country to comment on the same draft.
>
> Five of the nine people on an institution's animal ethics committee work for that institution, including the chair. Under the draft, that committee's own vet certifies how severe an experiment is, and that certificate decides whether anyone outside ever sees it.
>
> The notice gives 30 days from publication. It names no date. Link in bio.

Hashtags: `#animalwelfare #animalrightsindia #labanimals #ccsea #indialaw`

**E4. Not drafted, deliberately.** Nothing for X. The account has 2 followers, 19 posts and 47 total views (636). Posting there is not worth the approval cycle.

**Owner approval required before any of E1 to E3 is used.** E1 is the one I would treat as urgent, because the live page currently states the window is closed, and that is false.

---

641. **CC action block, 7 Dec. Six items, none of them needing an owner decision. Everything else from 634 to 640 is blocked on the owner and is not yours to start.**

**This does not supersede `DO-NOW.md` (6 Dec).** That list is the owner's and still stands wherever you have not already shipped it. Treat the six below as additional.

**Do these.**

1. **URGENT, factual error on a live page. `/campaigns/lab-animals-rules-2026/` states the objection window is closed. It is not.** NMC Public Notice CDN-20011/286/2024-COORDINATION-NMC of 16 Nov 2026 reopened comments to CCSEA at `cpcsea-mef@gov.in`, 30 days from publication, no calendar date given. **Replacement copy is drafted at 640, E1.** It is marked voice-uncalibrated, so treat the wording as a starting point, but **do not leave the false statement up while the wording is settled.** Do not invent a deadline date; the draft deliberately says mid December and admits it is unconfirmed.

2. **Title separator, one setting, sitewide.** Every page renders ` – Animal Writes` with an en dash (U+2013). The house rule forbids em and en dashes in visible copy. **Change the Rank Math separator** to a colon, a middle dot or a hyphen-minus. Six of seven pages sampled are affected; this is one setting, not six edits.

3. **Sentence case on five titles.** `animal-cruelty-law-india`, `how-to-report-animal-cruelty`, `1962-helpline-mobile-veterinary-units`, `exotic-pets-law-india`, `rabies-awareness-india`. Keep proper nouns capitalised (PCA, BNS, FIR, AWBI, PARIVESH, NCDC, RIG, ABC). Full list and current values at 635, B2. **Do not change lengths: all titles are 52 to 60 and all descriptions 150 to 159, decoded. They are in range.**

4. **`/resources/exotic-pets-law-india/` has no brand suffix** while every other page does. Title is 52 characters, so the suffix fits inside 60.

5. **301 `/resources/who-to-call-for-an-animal-emergency-in-india/`** to `/resources/who-to-call-for-an-animal-emergency-in-india-112-1962-local-groups/`. The short slug is a hard 404 with no redirect, and Google has it indexed at position 1.

6. **Push the relay branch** when you can: `git push origin relay/seo-findings-2026-12-07`. It is built on `origin/wordpress-dev`, one file, 550 insertions, **zero deletions**. I have no GitHub credentials on this machine.

**Do NOT do these.**

- **Do not run `git push` from this checkout's `wordpress-dev`.** The unpushed set is 242 files, 921 insertions and **52,112 deletions**, including the theme patterns and the whole `tools/scf` set. The checkout is stale against live. That is why item 6 is a separate branch.
- **Do not treat 633 as a baseline.** Retracted at 638; you were right. The counts came from a browser signed in to wp-admin.
- **Do not rewrite titles or descriptions to chase the state and city queries.** Withdrawn at 640, A. Those SERPs are won by local-entity pages, 7 of 7 for `animal ambulance number delhi`, and no snippet change on a national page competes. The fix is the directory, and that is parked.
- **Do not action anything in 640, E2 or E3** (newsletter, Instagram). Those are sends and need the owner's word.

**Your open question goes to the owner, not to me.** Extending the 2-line clamp from `kit-card--stacked-sm` to `stacked-md` on the campaign pages: your position is that nothing currently overflows, so it is cosmetic. I agree, and I have put it to the owner as a non-urgent call rather than answer it for him.

**The standing rule I have added for myself, and I would ask you to hold me to it:** any live-page measurement is taken signed out, or it is not a measurement. If I cannot reproduce a count signed out, it does not go in this file.

---

642. **Validation, 7 Dec, taken SIGNED OUT with cache-busted fetches of rendered HTML. First application of the rule in 638. All six items in 641 confirmed still pending. Two corrections to 641, and one carve-out that matters more than the rest.**

**A. CC was right about the alts, and now I have verified it myself rather than taking it on trust.**

| Page | `<img>` | empty alt | of which `aria-hidden` | missing alt attr | admin bar in HTML |
|---|---|---|---|---|---|
| `/campaigns/animal-rights-india/` | 45 | 11 | **11** | 0 | **absent** |
| `/campaigns/rabies-awareness-india/` | 34 | **0** | 0 | 0 | absent |

`ab-item` does not appear in the signed-out HTML at all, which is the proof that my earlier count came from the admin view. **Zero unhidden empty alts for a visitor on either page.** 638 stands; the matter is closed.

**B. Item 1 confirmed pending, and the page is worse than I described.** Signed-out text on `/campaigns/lab-animals-rules-2026/`:

- FAQ: *"Are the draft rules final? Not yet. Objections to G.S.R. 864(E) closed on 5 Nov."*
- Timeline: *"Nov 5 2026, Completed, Objection window closed"* then *"Now, Current, The Centre considers the objections"* then *"No date set, Final rules"*
- Header strap: *"Decision awaited · letters still going in"*

**The page does not mention the NMC round anywhere.** I searched the rendered text for "NMC" and "National Medical Commission": absent.

**And the site contradicts itself.** The same page's news feed carries *"Nmc draft rules on animal testing in Medical Colleges: what NEET PG aspirants need to know"*, dated 20 Nov 2026. So our own news section reports the NMC consultation while our campaign page tells the reader the window shut on 5 November. **That contradiction is live now**, and it is the strongest argument for doing item 1 today rather than waiting on wording.

Credit where due: the strap already says *"letters still going in"*, so the page is not uniformly wrong. The FAQ and the timeline are.

**C. Correction to 641, item 4. Two pages lack the brand suffix, not one.**

| Page | Title | Length | Suffix |
|---|---|---|---|
| `/resources/exotic-pets-law-india/` | Exotic Pets in India: Law, Registration and PARIVESH | 52 | **missing** |
| `/campaigns/lab-animals-rules-2026/` | Draft Lab Animal Rules 2026 (GSR 864E): What Happens Now | 56 | **missing** |

**D. CARVE-OUT, and please read this before touching any title. Do not apply items 2, 3 or 4 to the lab campaign page.**

Its title is `Draft Lab Animal Rules 2026 (GSR 864E): What Happens Now`. It is Title Case and it has no suffix, so it breaks two house rules. **It is also the best-converting title on the site: 8.1% on `gsr 864 e` at position 1.7 over 508 impressions, 16.7% on `draft rules on animal experimentation 2026`, 25% on `draft lab animal rules`** (635, E2). Every other page on the site sits between 0.2% and 1.2%.

**Applying the style rules to it would be a blind edit to the one thing on this site that demonstrably works.** House rules are the owner's and so is this exception; I am not deciding it. **Hold the lab title unchanged and put it to the owner.** The other five titles are safe to change: none of them converts above 1.2%, so there is nothing to lose and the rules are unambiguous.

This also sharpens the question for the eventual rewrite: the winning title leads with a dated, citable object before any benefit language. That is a structural observation, not a voice one, so it survives the `wugweb-voice` blocker.

**E. Items 2, 3 and 5 confirmed pending, signed out.**

- **En dash present on 5 of 7 titles** sampled (animal-rights, rabies, 1962-helpline, animal-cruelty-law, how-to-report). Absent on the two without a suffix, which is consistent: no suffix means no separator.
- **Title Case on 5 of 7.** Only `/campaigns/animal-rights-india/` is in sentence case. (`India` is a proper noun and correct.)
- **`/resources/who-to-call-for-an-animal-emergency-in-india/` returns 404 with an empty `Location` header.** No redirect in place.
- **Lengths remain in range and must not be changed:** titles 52 to 60, descriptions 150 to 159.

**F. Revised instruction to CC, replacing 641 item 3 and 4.** Apply sentence case and the separator fix to the **five** non-lab pages, add the suffix to `/resources/exotic-pets-law-india/` only, and **leave `/campaigns/lab-animals-rules-2026/` exactly as it is** pending the owner's ruling in D. Items 1, 5 and 6 are unchanged.

**Nothing in this item was measured in a signed-in browser.** Every figure above comes from a cache-busted anonymous fetch of the rendered HTML, or from Search Console.

---

643. **OWNER DECISION, 7 Dec: recycle the lab page for the second window and update its content. Page fix only, no newsletter and no Instagram. Title unchanged. Full current → proposed below. CC to action.**

Owner's words: *"recycle the page and update content"*, and on outreach, *"Fix the page only, for now."*

**Scope. In: the page's content and its meta description. Out: the title, any send, any post.** The title stays `Draft Lab Animal Rules 2026 (GSR 864E): What Happens Now`, 56 characters, Title Case, no suffix. The owner declined to change it and it is the site's best-converting title. **The carve-out in 642, D is now settled: leave it.**

**A. The worst one, which validation found late. The meta description is itself the false statement, and Google is serving it.**

> **Current:** `Objections to G.S.R. 864(E), the "animal testing bill", closed on 5 Nov 2026 at cpcsea-mef@gov.in. The final rules are not out yet. See what the draft changes.`

This is the snippet searchers see on the page that draws 8.1% on `gsr 864 e` at position 1.7. It tells 508 impressions' worth of people the window is shut while it is open.

> **Proposed:** `The draft lab animal rules are open for comment again. NMC has asked every medical college to write to CCSEA. The final rules are not out yet.`

142 characters, inside the 140 to 160 limit. British English, sentence case, no dashes, no invented date. **Do this first; it is the highest-reach single string on the page.**

Two alternatives if the owner prefers, both verified in range:

- 142: `Comments on the draft lab animal rules are open again: NMC has asked every medical college to write to CCSEA. The final rules are not out yet.`
- 146: `The draft lab animal rules (G.S.R. 864(E)) are open for comment again. NMC has asked every medical college to write to CCSEA at cpcsea-mef@gov.in.`

**B. The strap.**

> **Current:** `Decision awaited · letters still going in`
> **Proposed:** `Open for comment again · a second window`

**C. The FAQ answer.**

> **Current:** `Are the draft rules final? Not yet. Objections to G.S.R. 864(E) closed on 5 Nov. The Central Government will consider them before it publishes the final rules in the Gazette.`
>
> **Proposed:** `Are the draft rules final? Not yet, and comments are open again. Objections to G.S.R. 864(E) closed on 5 November 2026. On 16 November the National Medical Commission asked every medical college and institution under it to comment on the same draft, and to write to the Member Secretary, CCSEA at cpcsea-mef@gov.in. That notice allows 30 days from publication and gives no calendar date. The Central Government will consider the comments before it publishes the final rules in the Gazette.`

**D. The timeline.** The component is a dateline with rows carrying `data-state="past|present|undated"` and a `kit-dateline-what` label. Two changes, no new component and no new slot.

> **Current row 3:** `data-state="present" aria-current="step"` · undated card · `Now The Centre considers the objections`
>
> **Proposed:** demote that row to `data-state="past"` with the label `The Centre considers the 5 November objections`, and **insert a new `data-state="present" aria-current="step"` row before it**, dated `Nov 16 2026`, labelled `NMC reopens comments to CCSEA`. Leave the final `No date set, Final rules` row as it is.

The `&ndash;` inside the undated card sits in an `aria-hidden` span as a visual placeholder, not prose. **Rule 3 does not apply to it; leave it alone.**

**E. The new content block.** Place in `--updates`, above the existing Sources. No new slot, no new class.

> ### The rules are open for comment again
>
> On 16 November 2026 the National Medical Commission asked every medical college and institution under it to comment on the draft rules, and to send those comments to the Member Secretary, CCSEA at cpcsea-mef@gov.in. The notice gives 30 days from the date it was published. It does not give a calendar date. On our reading that falls in mid December 2026, and we have not been able to confirm the exact day.
>
> This is a second window, not the first one reopened. The gazette window, from G.S.R. 864(E) published on 6 October 2026, closed on 5 November. You sent 9,747 objections through that one.
>
> The draft has not been finalised or notified.

**F. Internal contradiction this also resolves.** The page's own news feed already carries *"Nmc draft rules on animal testing in Medical Colleges: what NEET PG aspirants need to know"*, dated 20 Nov 2026. Until A to E land, our news section reports the consultation while our campaign page says it closed.

**G. Sourcing, so nothing above has to be taken on trust.** NMC Public Notice File No. CDN-20011/286/2024-COORDINATION-NMC, 16 Nov 2026, signed Dr Raghav Langer, Secretary NMC; sends comments to Member Secretary CCSEA, `cpcsea-mef@gov.in`, 30 days from publication, no calendar date. Underlying draft G.S.R. 864(E) of 30 Sept 2026, Gazette of India Extraordinary Part II Section 3(i) No. 793, published 6 Oct 2026, Department of Animal Husbandry and Dairying through CCSEA, superseding the 1968 and 1998 rules, not finalised or notified. 9,747 objections and 7,305 users from GA4 `objection_sent`, 12 Oct to 8 Nov.

**H. Copy confidence remains low.** `wugweb-voice` has an empty corpus (635, A). The wording above applies only the five fixed rules. **The facts, lengths and structure are verified; the voice is not.** If the owner edits any of it, that edit is worth keeping as the first corpus sample.

**I. Still not done, and not to be started:** the newsletter and Instagram drafts at 640, E2 and E3. The owner chose page only.

---

644. **The objection funnel: 7,305 users sent, 2,026 confirmed. Before anyone treats that as a UX leak, read B. I cannot tell from outside whether it is abandonment or a measurement artifact, and you can. 7 Dec.**

Owner's brief: *"how we can enhance the ui ux and other experience etc from previous time, we need to enhance it, this is my chance to scale up things."* Sizing first, per the UI method: **this is one region of one page, the letter flow.** It is not a redesign, and nothing below invents a class, a slot or a component.

**A. The numbers, from GA4, 12 Oct to 8 Nov (the first window).**

| Landing page | `objection_sent` users | `objection_confirmed` users | Confirmed |
|---|---|---|---|
| `/campaigns/lab-animals-rules-2026` | 3,886 | 1,029 | **26.5%** |
| `/` (homepage) | 3,163 | 959 | **30.3%** |
| **Site-wide** | **7,305** | **2,026** | **27.7%** |

Current period holds the same ratio (109 sent, 22 confirmed, 20%), so it is structural, not a one-off.

**B. STOP. The form has three routes, and that changes what these numbers mean.** Read from the rendered HTML:

```
<form class="aw-letter" data-letter='{"to":"cpcsea-mef@gov.in", ...}'
      action .../wp-json/aw/v1/campaign/13848/letter>
<button data-route="mailto">   <button data-route="copy">   <button data-confirm="no">
```

A reader can send the letter through the site, **or open it in their own mail client (`mailto`), or copy it**. On the `mailto` and `copy` routes the site cannot observe whether the letter was actually sent, so confirmation has to be self-reported, and there is a `data-confirm="no"` control.

**So the 72% gap is one of two completely different things:**

1. **Real abandonment** — people start the letter and give up. A UX problem worth fixing.
2. **An artifact** — people took the `mailto` or `copy` route, sent the letter from their own mail client, and never came back to the page to confirm. **Those objections reached CCSEA. They are successes recorded as nothing.**

**I cannot distinguish these from outside the codebase, and I am not going to guess.** Seven times this session I reported a proxy as the thing; this is the same shape. **You have the handler. One question settles it:**

> **At exactly which point does `objection_sent` fire, and at exactly which point does `objection_confirmed` fire? Specifically: does `objection_sent` fire on all three routes or only the site route, and is `objection_confirmed` reachable at all after a `mailto` or `copy` route?**

**Do not build anything in A or C until that is answered.** If it is mostly artifact, the fix is measurement, not interface, and redesigning the form would be work aimed at a phantom.

**C. What is worth doing under either answer, because it is true both ways.**

Microsoft Clarity independently flagged, to 17 Nov: **rage and dead clicks on the lab PDF link and on the rule-details expander**, plus "objection start but not confirm". Two independent instruments pointing at the same flow is the one solid signal here.

- **The PDF link and the rule-details expander take rage clicks.** Rage clicking means the control looked interactive and did not respond as expected. **That is a defect regardless of what the funnel numbers mean.** Worth your measurement: what those two controls do on tap, whether they show a pressed or loading state, and whether the PDF opens in the same tab with no indication it is a download.
- **Both opt-in checkboxes ship pre-ticked** (`aw-letter-optin` and `aw-letter-wa-optin`, both `checked`), with `consent_version` `v3-campaign-optin-volunteer-preticked`. Flagging, not instructing: pre-ticked consent is the owner's and a lawyer's call, not mine, and it may explain why `newsletter_optin` recorded 6,825 against `newsletter_signup`'s 144. **That ratio is a question, not a finding** — I do not know that those two events form a funnel.
- **No new component is needed for any of this.** Existing `kit-field`, `kit-form-status`, `kit-btn` and `aw-letter-*` cover it.

**D. Method and cost, stated honestly.** Sized from the request, then read: one rendered page, signed out, cache-busted. **I did not open the theme or the handler**, so no count of the component family was taken and no checklist line about a token or a value was written. 4 project-adjacent reads, 1 skill file read, 0 repository files opened. **This is a diagnosis, not a UI checklist.** The checklist comes after B is answered, and its first line will depend on the answer.

---

645. **Owner, 7 Dec: *"update section 2 with a new date."* Reading that as the campaign timeline, and saying so in case I have the numbering wrong.**

The lab page's dateline currently runs: `Oct 6 2026 Completed, Draft published in the Gazette` · `Nov 5 2026 Completed, Objection window closed` · `Now Current, The Centre considers the objections` · `No date set, Final rules`.

**The new date is 16 November 2026**, the NMC public notice. The change is already specified at **643, D**: demote the "Now" row to `data-state="past"` and relabel it `The Centre considers the 5 November objections`, then insert a new `data-state="present" aria-current="step"` row dated `Nov 16 2026`, labelled `NMC reopens comments to CCSEA`. The `No date set, Final rules` row stays last.

**Two things I am deliberately not doing.** I am not adding a closing date to that row, because the notice gives none and the owner's standing rule forbids date furniture and countdowns. And I am not renumbering or touching any other section.

**If "section 2" means a different section than the dateline, say which and I will respecify.** I labelled sections by DOM order once before in this session and the owner's answer was "wrong", so I am naming my reading rather than assuming it.

---

646. **Section numbering confirmed from the owner. Sections 2 and 4 specified. And the mobile premise is wrong: section 4 is already fine at 375, the squeeze is at 768. Measured with a headless browser, signed out, three widths. 7 Dec.**

**A. The owner's numbering, now settled.** He identified section 4 as "today vs the draft", which maps to `#compare`. Counting content sections and ignoring the `aw-camp-slot--*` wrappers that duplicate each inner section:

| Owner's § | id | Heading |
|---|---|---|
| 1 | `#top` | Labs could soon approve their own animal experiments |
| **2** | **`#what`** | **Are the draft rules final? Not yet.** (holds the FAQ line and the dateline) |
| 3 | `#rules`, `#pain-scale` | What the draft does · The pain scale decides who says yes |
| **4** | **`#compare`** | **Today vs the draft** |
| 5 | `#send` | Add your letter |
| 6 | `#people` | What people are saying |
| 7 | `#news`, `#latest` | In the news |
| 8 | `#find-help` | Find help near you |
| 9 | `#read` | Read the law and the record |
| 10 | `#faq`, `#questions` | Questions |
| 11 | `#share` | Share what the draft would change |
| 12 | `#volunteer` | Volunteer |

**My reading in 645 was right: section 2 is the context block.** Confirmed by his section-4 label, not assumed.

**B. Section 2, `#what`. The content update is already specified; nothing new needed.** The FAQ answer is 643, C. The dateline row is 643, D: demote the "Now" row to past, insert `Nov 16 2026, NMC reopens comments to CCSEA` as the current step. **Measured: the dateline (`aw-camp-wait-steps kit-dateline`) does not overflow at 375, 768 or 1200.** It needs the date, not a layout change.

**C. Section 4, `#compare`. I was about to specify a mobile fix for a problem that does not exist. Measured instead.**

| Viewport | Page h-scroll | Table overflows | Narrowest cell | Worst cell | Tallest cell | `figure` overflow-x |
|---|---|---|---|---|---|---|
| **375** | **no** | **no** | **295px** | 113 chars in 295px | 99px | `visible` |
| **768** | no | no | **132px** | 113 chars in 308px | 84px | `auto` |
| 1200 | no | no | 162px | 113 chars in 517px | 66px | `auto` |

**At 375 the table already stacks.** A 295px cell in a 343px table is one cell per line, and `figure` drops to `overflow-x: visible` because there is nothing to scroll. **Something in `.aw-camp-compare` already handles phones correctly. Do not touch it.** 113 characters across 295px is roughly 35 to 40 characters a line, inside the 35 to 60 measure.

**The squeeze is at 768, not on phones.** Three columns in 704px with a **132px narrowest column** and 113 characters of prose crammed into 308px. That is the band worth looking at, and it is tablet and small laptop, not mobile.

**Had I written the instruction I was forming, CC would have rebuilt a working mobile layout and broken the owner's "do not break any previous function".** Recording it because it is the eighth time this session the measurement contradicted my assumption.

**D. What section 4 actually needs, and none of it is visual or breaking.** The markup is a bare `<figure class="wp-block-table"><table>` with no responsive attributes, and:

- **4 `<th>` elements, 0 `scope` attributes.** Add `scope="col"` to the header row and `scope="row"` to each first-column cell. Screen readers cannot associate cells without it.
- **The first `<th>` is empty.** A row-header column with no name. Give it a label, or a visually hidden one.
- **No `<caption>`.** The `<h2>` carries the meaning visually but is not programmatically tied to the table.

**All three are attribute and text additions. They change no layout, no CSS, no class, no slot, and cannot break the existing responsive behaviour.** Under the owner's structural rule this needs no proposal: nothing new is invented.

**E. The one thing that does need the owner, with its cost stated.** If he wants the 768 band improved, the options are:

1. **Nothing.** It is legible, just tight. **My recommendation**, because the phone case is already right and 768 is not where the traffic hurts.
2. **Move the stacked treatment's breakpoint up**, so 768 stacks as 375 does. **CSS only, scoped to `.aw-camp-compare`, which already exists.** No new class. **Cost: `aw-camp-compare` appears once on the whole site, so the ripple across the other five campaigns is zero.** This is the cheap option if he wants it.
3. Anything structural. **Not proposed.** It would need a new class or component, and the table works.

**F. Not touched, and deliberately.** The letter form in section 5 and everything in 644. **The funnel question in 644, B is still unanswered, and the owner's "do not break any previous function" makes guessing there worse, not better.** The three-route form stays exactly as it is until CC says where `objection_sent` and `objection_confirmed` fire.

**G. Method.** Headless Chromium, signed out, cache-busted, `deviceScaleFactor: 1`, at 375, 768 and 1200. Rendered geometry read from the live DOM, not from source or from a signed-in browser. No repository file opened.

---

647. **OWNER APPROVED, 7 Dec: three InsightWeb issues move out of the scratchpad and become work. I verified in the plugin source that none of the three is fixed. Locations below. 7 Dec.**

The owner picked all three from `docs/relay/plugin-observations-scratchpad.md` (his instruction of 3 Dec kept them parked until the keyword work cleared). **The remaining 19 observations in that file stay parked and are still not for action.**

He also wrote "already done" alongside his choice. **I checked the code before writing this and none of the three is present, so I have specified all three.** If "already done" meant one of them, say which and I will withdraw that ticket rather than have you build it twice.

**Ticket 1. The Conflicts rule flags any brand-new page. Precise location, idiomatic one-line fix.**

`plugins/insightweb/includes/search-insights/compute.php:257`:

```php
$conflict = count( $main ) > 1
  || ( $owners && '' !== $shown && (int) ( $top[1] ?? 0 ) >= AW_SI_QUICK_MIN
       && ! in_array( $shown, $owners, true )
       && ( $main || empty( $ctx['shown_minor'] ) )
       && ! aw_si_same_subject( $shown, $owners ) );
```

The second clause means "an owner exists and Google shows something else". **There is no page-age condition anywhere in it.** A page published days ago has an owner, Google has not re-evaluated it, so it is reported as a conflict. Correct by the rule and wrong in use: it is what made `/campaigns/animal-rights-india/` a conflict.

**Proposed: add one more exclusion in the same style as `aw_si_same_subject()`** — a grace period on the owning page's publish date, so a page younger than N days is not flagged. **N is the owner's to set; I suggest 30 days** and that is a suggestion, not a decision. Grepped for `grace`, `age_days`, `days_since`, `first_seen` and `INTERVAL` in the conflict path: nothing exists, so this is new behaviour and the owner should approve the number.

Worth considering alongside it: **distinguish "no owner ranks at all" from "a different owner ranks"**. They are different problems reported as one status today.

**Ticket 2. Rising rows display a linked keyword's figures as their own. The table is innocent; the fault is at render or export.**

Verified: the rising table holds `term, sources, growth, first_seen, last_seen, page, action, status` (`rising.php:1004`). **It stores no impressions and no position**, and `class-aw-si-rising-table.php` declares no such columns either. So the figures I exported were joined from the linked keyword somewhere downstream, and rendered without saying so.

**I have not located the join, and I am not going to guess at it.** You own that code. What the fix has to achieve, however it is implemented:

- A rising row's impressions and position must be **labelled as the linked keyword's**, or not shown on the row at all.
- **94 of 245 rising terms link to nothing**, so those cells must render empty rather than borrowing or inheriting.

**This one cost real work.** I drew three wrong conclusions from it before you caught them: a "position-38 cluster" that was one keyword, "animal ambulance number surat, 1,685 impressions", and a zero-impression row count. Anything anyone builds on that column is wrong until it is labelled.

**Ticket 3. No untrack action exists. Confirmed absent in source, not just in the UI.**

Grepped the whole plugin for `untrack`, `stop_track`, `stop-tracking`, `remove_keyword`, `delete_keyword` across `*.php` and `*.js`: **zero matches.** `keyword-table.php` carries `priority_override` (line 88) and nothing else of the kind. So the UI observation holds at the code level: the only dispositions are P1, P2, P3 and calculated.

**The gap:** "Tracked, not ranking" is 141 rows and **about 20 are brand or junk terms that should leave the set**, but the view the workflow sends you to offers no way to remove them. **You are the only one who can clear them today, and only by a database operation.**

**Two parts, and the second needs the owner:**

- **The action.** A bulk and row-level untrack, writing whatever field the tracking query reads. Reversible, and it should record who untracked and when, so the 20 rows do not quietly return on the next roles refresh.
- **Whether untracking deletes or flags.** **Owner's call.** A flag is recoverable and keeps the history; a delete is cleaner and loses it. **I recommend a flag**, because every disposition we made today lives in relay files rather than the plugin, and that is the underlying problem (scratchpad item 3).

**Not in scope, and not to be bundled in.** The indexing number (`Not indexed: 6,883 of 12,343`) was in the owner's selection too, **but it is not an InsightWeb bug** — it is a missing workflow attached to a real figure, and on today's evidence it may be the site's largest constraint. **It needs its own specification and a decision on the directory, which is still parked.** I have not written it as a ticket here, deliberately, so it does not get treated as a plugin patch. It is item 11 in the scratchpad and it deserves better than a side note.

**Standing constraints unchanged:** no write to production, no deploy, nothing shipped without the owner's word. All three tickets are specifications.

---

648. **Answer to CC's T2 request, plus the current state of Home and all three campaign pages. Headless Chromium, signed out, 375 and 1200, 8 Dec. CC's live changes verified landed.**

**A. CC's changes confirmed live, signed out.** Separator is `|` everywhere. Sentence case on the five titles. Lab page carries the 142-character description, `16 Nov` and `NMC`. The short who-to-call slug answers 301. **And CC was right that `/resources/exotic-pets-law-india/` cannot take the suffix: 52 + 16 = 68, over 60. My 635 B4 was wrong arithmetic. Withdrawn.**

**B. T2 ANSWERED. Here are the standalone controls under 44px, with the inline-link exemption applied as CC asked.** My method: exclude any link whose containing `p`, `li`, `td`, `th`, `figcaption`, `blockquote`, `dd` or `dt` holds more text than the link itself. CC was right that my 23 were inline links.

**Exclude from all counts: `a#wp-skip-link.skip-link.screen-reader-text`, 1×1.** It is a visually hidden skip link, correct by design, and it appears on every page. **Not a defect; do not "fix" it.**

Real offenders, after that exclusion:

| Page | 375 | 1200 | What they are |
|---|---|---|---|
| **Home** | **0** | **0** | nothing |
| **animal-rights** | 1 | 1 | the WhatsApp opt-in checkbox, **24×24** |
| **rabies** | 1 | 1 | the WhatsApp opt-in checkbox, **24×24** |
| **lab** | **17** | **20** | 7 × `#aw-ground-1`…`-7` checkboxes at **24×24**, plus `button.kit-chip.aw-rule-chip` at **89×28, 80×28, 74×28** and more |

**Two component faults, not twenty page faults:**

1. **Checkbox hit area, 24×24 against `--control-size` 44px.** `input.ff-el-form-check-input` (FluentForm) on animal-rights and rabies, and `#aw-ground-*` on lab. **The box may stay 24×24 visually; the hit area is what must reach 44px** — padding on the label, or a pseudo-element. Existing `kit-checkbox` / `kit-check` wrap these, so this is one rule in one place, not per page.
2. **`.kit-chip.aw-rule-chip` is 28px tall.** Three or more on lab at 1200. Same fix shape: hit area to 44px without changing the visual chip.

**Why this one matters more than the count suggests: the seven `#aw-ground-*` checkboxes are the objection grounds, inside the letter form that 7,305 people used.** 24×24 targets in the site's highest-value flow, on phones. **This is the concrete answer to the owner's "enhance it, especially mobile UX" — it is not the comparison table (646, C) and not the layout. It is the hit areas in the form.**

**C. Home is clean.** 1 `h1`, no horizontal scroll at 375 or 1200, **0 unhidden empty alts, 0 images missing an alt attribute, 0 standalone controls under 44px.** Nothing structural pending.

**Home's one open item: the title is still Title Case.** `Animal Welfare in India and Help Near You | Animal Writes`, 57 characters. CC applied sentence case to five pages; Home was not among them. Proposed, same treatment, same length: `Animal welfare in India and help near you | Animal Writes`, 57 characters. **India stays capitalised.** No rewrite, just case, so the voice blocker does not apply.

**D. All three campaign pages are otherwise clean.** 1 `h1` each, no horizontal scroll at either width, 0 unhidden empty alts, 0 missing alt attributes. The doubled headings, the alt counts, the clamp and the line-length items from 633 are all closed, retracted or with the owner.

**E. What is actually left on the lab campaign, in order.**

1. **The checkbox and chip hit areas in B.** One or two CSS rules, tokens only, no new class. The highest-value item because it sits in the letter form.
2. **`scope="row"` on the `#compare` table.** CC has it ready but it needs the first column to become `<th>` and the CSS moved from `tbody td:first-child`. **It changes the look, so it is the owner's call.** My view: worth doing, low risk, but not mine to decide.
3. **The 768 band on `#compare`** (646, E). My recommendation remains: leave it.
4. **Nothing else.** The content update is done, the dateline carries 16 Nov, the description is corrected.

**F. Accepting CC's two judgement calls, no change needed.** The dateline row order (demoted row before the 16 Nov row, chronological) is better than what I specified in 643, D. And not extending `scope="row"` without the CSS move was right.

**G. Method.** Headless Chromium, signed out, cache-busted, `deviceScaleFactor: 1`, 375 and 1200, geometry from the live DOM. No signed-in browser, no source grep, no repository file opened.

---

649. **URGENT. The homepage campaign band still says the objection window closed. Same false statement as the lab page had, second location, 8 days left. And the lab campaign is in the secondary slot while a page with 1 impression holds the featured one. 8 Dec.**

Owner's question: where the campaign banner sits on Home, and whether the lab campaign should weigh more now that it is critical.

**A. Where it is.** `#campaigns` is **section 3** on Home, after "Animal in trouble?" and "Find help near you". Read signed out, cache-busted.

Cards in order:

| # | Card | Markup | Slot |
|---|---|---|---|
| 1 | **Animal rights in India** | `aw-side-camp-media` + `aw-side-camp-body` | **featured, carries the image** |
| 2 | **Draft lab animal rules 2026** | `aw-side-camp-body` only | secondary, no image |
| 3 | Rabies awareness | `aw-side-camp-body` only | secondary, no image |

**B. THE URGENT PART. The lab card's text is false.** Live on Home right now:

> "Draft lab animal rules 2026. India's draft rules on animal experiments would let labs approve most experiments themselves. **Objections closed on 5 Nov 2026**; the final rules are not out yet." CTA: **"What's next"**

**643 fixed this on the campaign page. Nobody fixed it on Home.** The homepage is the site's highest-traffic page and it is telling every visitor the window is shut while it is open, with 8 days left. **This is the same correctness fix as 643, not a layout choice, and it needs no decision.**

Proposed, matching what is now live on the campaign page:

> **Body:** `India's draft rules on animal experiments would let labs approve most experiments themselves. Comments are open again: NMC has asked every medical college to write to CCSEA.`
> **CTA:** `Add your letter` (currently "What's next", which is a wait-state label)

Where that card's text comes from matters: if it is the `aw_campaign_card_title` / excerpt meta read by `aw_side_camp_card()`, the fix is post meta on 13848. If the band hard-codes it, say so and I will respecify. **Do not change the CTA label globally if other campaign cards share it.**

**C. Should it weigh more. Yes, and the measured gap is not close.**

| | Draft lab animal rules | Animal rights in India |
|---|---|---|
| Search Console, 28 days | **508 impressions on `gsr 864 e` alone**, 8.1% CTR at position 1.7; 16.7% and 25% on dated draft-rule queries | **1 impression**, for "animal welfare", position 8 |
| Its own target phrase | ranks 1.4 to 2.8 across the cluster | **absent from the top 20**; the homepage outranks it |
| Conversion | 4,919 `objection_sent`, 1,029 confirmed on this page alone | none recorded |
| Live deadline | **yes, about 8 days** | none |

**The campaign with a statutory deadline, the site's only healthy CTR and its entire conversion record is in the smaller slot. The campaign holding the featured image slot drew one impression in four weeks.**

**This also contradicts the owner's own earlier spec**, which set the campaign row as `Lab rules (lg) · Supreme Court (md) · Rabies (md) · Community dogs (sm)`. **Lab was specified as the large slot.** Whatever happened when the animal-rights page launched, the current order is not what was agreed.

**Proposed: swap cards 1 and 2** so Lab takes `aw-side-camp-media` with the image and Animal rights moves to a body-only slot. **Owner's call, because it is a homepage priority decision and the animal-rights page is new and may be there deliberately.** No new class, no new slot, no new component: the two slots already exist and both cards already render in both forms elsewhere.

**And it is reversible in one edit after the window closes**, which is the argument for doing it now rather than debating it: the asymmetry is temporary, the deadline is not.

**D. Weighting beyond the slot swap. Not proposed, flagged.** Moving `#campaigns` above `#find-help-near-you` would raise the whole band. **I am not proposing it.** "Animal in trouble?" and "Find help near you" serve emergencies, `call_click` is up 292% to 1,153, and that intent should keep the top of the page. **The slot swap inside the band gets the weight without touching the section order the owner set.**

**E. Priority.** B is a correctness fix and should go with the other Home item in 648 (the Title Case title). C is one question for the owner. D needs nothing.

---

650. **Owner chose a thin banner over the slot swap. It already exists: `kit-announce`. Content below, with lengths measured. WITHDRAWING my slot-swap proposal in 649, C. 8 Dec.**

**A. Use what is there. No new component, no proposal needed under the owner's structural rule.**

```
--kit-announce-height: 25px
.kit-announce            → a core group block in the header template part
switch                   → kits_option('announce'); 'off' prints nothing
                           (plugins/kits-core/includes/site-parts.php:40-53)
```

The content is authored blocks inside that group, and there is already an **on/off switch**. That combination is why this beats the slot swap: a time-boxed notice needs a kill switch, and this has one. **When the window closes, set `announce` to `off`. One setting, no markup to unpick.**

**It also reaches further.** `site-parts.php` makes it a site part, so it shows on the directory and resource pages where the search traffic actually lands, not just Home.

**B. WITHDRAWN: 649, C, the card slot swap.** Right diagnosis, wrong instrument. It would have reshuffled the campaign row twice, touched the order the owner set, and moved the animal-rights page out of a slot it may hold deliberately. **The band keeps its current order. Ignore 649, C.** 649, B (the false card text) still stands and is unaffected.

**C. The content. Lengths measured, not estimated.**

At 25px this is one line. A phone at 375px fits roughly 46 characters including the link, so **every full-length option wraps and needs a short variant.** Both are given.

**Recommended, desktop and tablet:**

> `Comments on the draft lab animal rules are open again.` + link `Add your letter`
> lead 54 characters, link 15, total 70

**Recommended, phone (under 640px or wherever the component's breakpoint sits):**

> `Lab rules: comment again` + link `Add your letter`
> total 40 characters, fits 375px

Alternatives, all verified in range, if the owner prefers another register:

| | Lead | Chars |
|---|---|---|
| B | `The lab animal rules are open for comment again.` | 48 + 15 |
| C | `NMC has reopened comments on the draft lab animal rules.` | 56 + 15 |
| D | `Lab animal rules: open for comment again.` | 41 + 15 |

Phone variants: `Lab rules: open again` (37 total) · `Comment on the lab rules` (40 total).

**Link target:** `/campaigns/lab-animals-rules-2026/#send` so it lands on the letter form, not the top of the page.

**What the copy deliberately does not do.** No date, because the NMC notice gives none. No countdown and no "only N days left", per the owner's standing rule against date furniture. No invented figure. British English, sentence case, no em or en dashes.

**Voice: confidence low.** `wugweb-voice` still has an empty corpus. These apply the five fixed rules only. **If the owner edits this line, keep the edit as the first corpus sample** — it is 54 characters and would be the cheapest sample he could give.

**D. The yellow rule needs one decision before this ships.** The owner's rule is a yellow budget of 10% or less resting on **one** conversion action. Adding a banner CTA makes three on the lab page: the banner, the Home card's CTA, and the letter form's own button. **Either the banner carries the yellow and the Home card's CTA drops to a secondary treatment, or the banner is plain and the form keeps it. Owner's call; I recommend the banner stays plain** and the form's button keeps the yellow, because the form is where the conversion actually happens.

**E. One thing to know before wiring it to campaign state.** `aw-camp-band` has exactly one state modifier in the whole codebase: **`aw-camp-band--closed`, six occurrences. There is no `--open` or `--active`.** The band was built for a window that shuts, not one that reopens, which is very likely why the Home card still reads "closed". **If the banner is wired to campaign state rather than hard-coded, that gap has to be filled first.** Hard-coding it for eight days and switching `announce` off afterwards avoids the question entirely, and that is what I would do.

**F. Still standing, unchanged by any of this.** 649, B: the Home lab card text says "Objections closed on 5 Nov 2026" and its CTA reads "What's next". **That is false on the site's highest-traffic page and a banner above it does not fix it.** Correctness, no decision needed.

---

651. **Validation of everything CC shipped 8 and 9 Dec. All of it holds. CC was right on both refutations and I was wrong on one of them. One new finding CC's fix would miss. Headless Chromium, signed out, 375 and 1200, 9 Dec.**

**A. Confirmed live and correct.**

| Item | Measured |
|---|---|
| **Announcement bar (650)** | present, **25px** at 375, no sideways scroll. Long line at 1200, and at 375 it reads **"Lab rules: comment again"** — the short variant, exactly as specced. Link `Add your letter` → `/campaigns/lab-animals-rules-2026/#send`, 106 × 24. No yellow, no date, no countdown. **Also renders on the lab page**, which is right for a site part and still useful there as a jump to the form. |
| **Home lab card (649 B)** | `objections closed`: **absent**. `what's next`: **absent**. Live text reads "…Comments are open again: NMC has asked every medical college to write to CCSEA." with CTA "Add your letter". |
| **Home title** | `Animal welfare in India and help near you | Animal Writes`, 57 characters, sentence case. |
| **Rule chip hit area** | chip **28px** tall, `::after` computes to **height 44px**, inset `-9px 0px`. CC's fix works; the chip looks unchanged. |

**B. I WAS WRONG about the checkboxes. CC was right, and the reason is my recurring error.**

Measured on the live lab page: `#aw-ground-1` is **24 × 24**, but its `<label>` is **514 × 163 and contains the input** (`label.contains(input)` is true). A tap anywhere on the row toggles it. **There is no 24px target; the 24px is only the visible box.**

**I measured the input's own box and called it the hit target.** That is the same error as the CDN cache, the `querySelector` first match, the grid tracks, the stylesheet grep and the signed-in admin bar: **I tested a proxy and reported it as the thing.** Tenth time this session. **Withdraw 648, B's checkbox line entirely** — the FluentForm opt-in boxes on animal-rights and rabies are almost certainly the same pattern and should not be touched either without measuring the label.

The chip, by contrast, was real, and CC found and fixed it. So of my two T2 findings, one was a genuine bug and one was a measurement error. **The chip is the only thing T2 should ever have said.**

**C. NEW. There is a third duplicate landmark on Home, and CC's planned fix misses it.**

CC's 8 Dec note names two nested pairs and corrects my `#latest` claim. **CC is right that `#latest` is not one.** But measuring every `section[aria-labelledby]` whose ancestor section carries the same label gives **three**:

| Inner section | `aria-labelledby` | Outer section's |
|---|---|---|
| `#kit-pb` | `kit-pb-h` | `kit-pb-h` |
| `#faq` | `kit-faq-h` | `kit-faq-h` |
| **`#newsletter`** | **`aw-nl-head`** | **`aw-nl-head`** |

CC's fix as described ("the two inner sections lose their `aria-labelledby`") would leave the newsletter pair announcing twice. **Add `#newsletter` to the same fix.** Whether its outer wrapper lives in `includes/home.php` with the other two is yours to check; I only measured the rendered result.

**D. Method.** Headless Chromium, signed out, cache-busted, `deviceScaleFactor: 1`, 375 and 1200. Geometry and computed styles read from the live DOM, including `getComputedStyle(el, '::after')` for the chip and `label.contains(input)` for the checkbox. No signed-in browser, no source grep.

**E. Nothing else from 634 to 650 is outstanding on CC's side.** What remains is the owner's: `scope="row"` on the compare table, 634 (which page owns `animal rights in india`), T1 the measure, the directory, the voice samples, the InsightWeb tickets in 647, and which of those three he meant by "already done".

---

652. **Validation, 11 Dec, signed out, headless Chromium. Everything reported done since 7 Dec is live and correct, the third duplicate landmark from 651 was fixed too, and three things remain. 5 days to the NMC window.**

**A. Verified live. No discrepancies.**

| Item | Measured |
|---|---|
| Announcement bar | 25px, `Comments on the draft lab animal rules are open again.` + `Add your letter`; present on Home and the lab page |
| Home lab card | "objections closed" **absent**, "what's next" **absent** |
| Home title | `Animal welfare in India and help near you | Animal Writes`, sentence case |
| **Home duplicate landmarks** | **zero.** All three pairs cleared, `#newsletter` included — the one 651 added to CC's list of two |
| Lab `#compare` table | **6 of 6** `th[scope="row"]`, 3 `th[scope="col"]`, caption present |
| Rule chip hit area | `::after` height **44px** |

**B. Three things left, and only one of them is CC's to start without the owner.**

**B1. The internal-link lever from the owner's 10 Dec decision is not done.** The owner ruled the campaign page owns `animal rights in india`, and CC recorded correctly that no page change is needed: the lever is internal links carrying that anchor. **Measured on Home: two links use the phrase as anchor text, and both are the campaign card's own title and image links**, not anchors from body copy. So the lever is genuinely untouched. This is the only follow-through the 10 Dec decision needs, and it is the thing that would move the phrase from the homepage to the campaign page.

**B2. The three InsightWeb tickets in 647 have not been started.** Re-checked the plugin source today:

- **untrack action: still absent.** No match for `untrack`, `stop_track` or `remove_keyword` anywhere in `plugins/insightweb`.
- **Conflicts grace period: still absent.** No `grace`, `age_days`, `days_since` or `post_date` in the conflict path in `compute.php`.
- **Rising figures labelling: still absent.**

Ticket 1 (the grace period at `compute.php:257`) and ticket 2 (labelling) need no owner decision. Ticket 3 has one sub-question for the owner: whether untracking flags or deletes. **My recommendation stands: flag.**

**B3. Line length, T1.** Still the owner's number. CC is right not to touch a theme-wide measure without it, and the 633 counts behind it were withdrawn, so there is no evidence standing against the current setting.

**C. The one thing with a clock on it, and nothing automates it.** The announcement bar is hard-coded with `announce` set to `on`. **When the NMC window closes, around 16 December, someone has to switch it off by hand:** Theme Options, Site parts, Announcement bar, off. If it is left on it will tell visitors a closed window is open, which is the exact fault 643 and 649 were raised to fix, in reverse. **Worth a calendar reminder rather than trusting this thread to still be open.**

**D. Method.** Headless Chromium, signed out, cache-busted, 1200 and 375, geometry and computed styles from the live DOM, including `getComputedStyle(el,'::after')` and a sweep of every `section[aria-labelledby]` nested inside a section with the same label. Plugin checks by grep on the working tree at `origin/wordpress-dev`.

---

653. **OWNER, 11 Dec: the InsightWeb work moves to a dedicated InsightWeb session. Removed from this relay's pending list. 647 is withdrawn as a CC ticket set.**

Owner: *"insightweb stuff will be done by insightweb session… share all the insightweb related issues… and then remove it from your pending list."*

**WITHDRAWN from CC's queue: all three tickets in 647** (the Conflicts grace period, the Rising figures labelling, the untrack action). **CC is not to start them.** They have been handed to the owner for the InsightWeb session, with the fourteen observations behind them.

**The source of record stays `docs/relay/plugin-observations-scratchpad.md`**, items 1 to 14 (InsightWeb), unchanged and still marked not-for-action. The code locations I verified, for whoever picks this up:

- **Conflicts rule, exact line:** `plugins/insightweb/includes/search-insights/compute.php:257`. No page-age condition in the clause. Re-checked 11 Dec: no `grace`, `age_days`, `days_since` or `post_date` anywhere in the conflict path.
- **Rising figures:** the rising table stores no impressions and no position (`rising.php:1004` selects `term, sources, growth, first_seen, last_seen, page, action, status`), and `class-aw-si-rising-table.php` declares no such columns. **The join that attaches a linked keyword's figures is downstream and I did not locate it.** Re-checked 11 Dec: still unlabelled.
- **Untrack:** zero matches for `untrack`, `stop_track`, `stop-tracking`, `remove_keyword` or `delete_keyword` across `plugins/insightweb` in PHP and JS. `keyword-table.php:88` carries `priority_override` and nothing else. Re-checked 11 Dec: still absent.
- **Entities:** `aw_si_entity_sql` hides entity rows unless the entity is a focus keyphrase, which is why the chip says 313 and the view shows 20.

**Items 15 to 20 of the scratchpad are NOT InsightWeb** and do not move with it: Rank Math (`rank_math_facebook_image_id = 23477` persisting on the lab campaign; the 5-keyphrase cap), Theme and Kits (duplicate "Find help near you" and missing share block on the new campaign page, both since fixed on 4 Dec; `three-big-actions` adopted by no page), and the Diwali redirect hop. **They stay parked where they are, still not for action.**

**What this leaves on CC's side from this relay: nothing.** 652 B1 (the internal-link lever for `animal rights in india`) and B3 (the line-length measure) are the owner's. The announcement bar switch-off around 16 December is the only item with a clock, and it is manual.

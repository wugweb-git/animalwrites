# Overall check — beyond keywords (Cowork, 3 Dec 2026)
Owner asked for a whole-picture look: Clarity, page content, SEO. Read the site audit (free, never read before today) and four CC files already on disk that I had not opened.

## 1. TECHNICAL SEO — clean, but weakly evidenced
**Zero critical issues. Zero warnings except the crawl limit itself.** No broken internal links, no missing titles or H1s, no duplicate titles or descriptions, no redirect chains or loops, no canonical conflicts, no thin-content flags, no orphan pages, no slow responses — **in the pages it looked at.**
**The caveat that matters: the crawl stopped at 50 pages and left 1,244 uncrawled.** So "clean" rests on a 4% sample of a 12,343-page site. **It is evidence of nothing being obviously broken, not evidence that nothing is broken.**
**Fix, from the audit's own advice:** add a robots.txt group for the `OpenSEO-Audit` user agent disallowing directory and tag archives, so the 50-page budget goes to pages that matter rather than listing pages. **Then re-run.** That is a robots.txt change — config, not code — and it would make every future audit worth reading.

## 2. FIVE LIBRARY TITLES STILL TOO LONG — and one is absurd
| Length | Title |
|---|---|
| **137** | From Zoo to Public Health One Health Surveillance Workshop for Workers of Rajiv Gandhi Zoological Pa… |
| **100** | The Central Government Hereby Further Extends the Term of the Existing Animal Welfare Board of India |
| 74 | Advisory on Rescue and Rehabilitation of Animals Affected by Cyclone Arnab |
| 62 | Supreme Court Order on Stray Dogs in Schools 2025 Official PDF |
| 61 | Advisory on Humane and Compassionate Treatment of All Animals |
**These are NOT the five Cowork checked earlier** — those were already inside the cap. These are different documents and still outstanding. **And they come from the 50-page sample, so there are very likely more among the 1,244 uncrawled.**
The 137 and 100 character ones are raw document names used as titles. **Shorten to 50-60, front-loading what the document is.**

## 3. RANK MATH UNDER 50 — CC already resolved this and I had not read the file
`rankmath-under-50-2026-12-03.md`. The honest finding, which is better than a fix:
**22 of the 26 are News or Library items whose `post_content` is empty** — their text lives in the post excerpt, which is what renders. **Rank Math scores `post_content`, so the content checks cannot pass however the meta is written.** The frontend text is fine (120-280 words rendering from the excerpt).
**So the scores are structurally unreachable for excerpt-rendered post types.** Not neglect, not fixable by meta. CC applied 14 safe meta fixes (descriptions 141-160, keyphrase present, backed up) and correctly refused to rewrite long guides to chase a number.
**Also: stored scores only recompute on an editor save**, so several are stale — 29333, 29392, 31896, 13854 have had keyphrases changed by meta since their last save. **Treat the under-50 count as unreliable until those are saved.** **Closed. No further work.**

## 4. CLARITY — stale, and the friction it found is out of scope
**Last imported 17 Nov; the export has returned 403 since.** Two and a half weeks blind.
What it found while it worked, on the money pages: **rage and dead clicks on the lab PDF download link and the rule-details expander**, and **visitors starting the objection and never confirming the send**. That last one bleeds the lab campaign's conversions directly.
**All three are UX or code fixes, which the owner has put out of scope.** The actionable part is the **403 on the import** — a data pipeline that has been down for 17 days on a tool we are quoting in decisions. **Flag, do not fix.**

## 5. AI VISIBILITY — not configured at all
`configured = false`. **No topics, no prompts.** So the site's presence in ChatGPT, Gemini, Google AI Overviews, Google AI Mode, Claude and Perplexity is **completely unmeasured.**
Meanwhile the Pages tab shows **257 AI referrals** already arriving — 29 from ChatGPT to the lab campaign, 17 to the library draft rules, 8 each to ngo-darpan and the Patna directory. **Real traffic from a channel with zero instrumentation.**
**Owner decision: configuring the tracker costs credits. Worth raising because the traffic already exists.**

## 6. BACKLINKS — one clear gap, and it is thematic rather than volumetric
Domain Authority **17** · **215 backlinks** · **147 referring domains** · dofollow 210 / nofollow 5 · **.gov or .edu referring domains: ZERO**.
**A site built almost entirely on Indian statute, government rules, AWBI circulars, CCSEA notifications and Supreme Court orders has no government or academic links at all.** That is the obvious gap — not the link count, which is thin but clean.
**Not an SEO task so much as an outreach one, and it belongs to the owner.**

## 7. OPENSEO PROJECT CONTEXT IS EMPTY — it degrades everything the tool suggests
`business_overview`, `current_goal`, `positioning`, `writing_preferences` all **missing**. `competitors[]`, `keyPages[]`, `researchLog[]` all **empty**.
Every recommendation OpenSEO makes is generated without knowing what the site is for, who it competes with, or which pages matter. **Filling this in is free and would improve every future pull.** Ten minutes of the owner's input.

## WHAT I WOULD ACTUALLY DO, IN ORDER
1. **Scope the audit crawler in robots.txt and re-run** — the cheapest way to turn a 4% sample into real coverage.
2. **Fix the five long Library titles**, starting with the 137-character one.
3. **Fill in the OpenSEO project context** — free, ten minutes, improves everything downstream.
4. **Raise the Clarity 403** — 17 days of no data on a tool we cite.
5. **Decide on AI visibility tracking** — 257 referrals already arriving, unmeasured.
6. **Government and academic links** — the one real backlink gap, and outreach not SEO.
**Everything else technical is genuinely in good shape.**

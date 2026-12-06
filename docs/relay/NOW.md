# NOW — the open list. Rewritten 4 Dec 2026 after a live clean-up audit. Replaces every earlier version of this file.
Everything in the previous NOW.md (blocks 0-8) is **done or closed** and was deleted with the files that carried it. The keyword and directory workstreams are closed: their records are `KEYWORDS-WRAPPED.md`, `KEYWORDS-TO-CONTENT.md`, `DIRECTORY-FINAL.md`, `ENTITIES-AND-BING-CLOSED.md` plus the CSVs. **Do not reopen them.**

Each item below was checked against the live site on 4 Dec 2026 unless marked otherwise.

## 1. The lab campaign's objection block — CLOSED by the owner, not a defect
`/campaigns/lab-animals-rules-2026/` still renders the full send-an-objection block (`cpcsea-mef@gov.in`, the G.S.R. 864(E) subject line, the "Did you send it?" confirm) although the window closed 5 Nov. I raised this on 3 Dec as a dead CTA. **It is not open:** the owner answered in chat — *"3 no (letter builder left alone)"* (`from-cc.md`, 3 Dec ~11:55 IST) — and `docs/pending.md` records *"the letter builder is closed by the owner's instruction — do not change it."* The homepage hero's "letters still going in" is consistent with that. **Do not raise it again.** `URGENT-lab-campaign-dead-cta.md` was deleted with this correction.

## 2. Owner's own jobs (not ours)
- **Homepage hero swap** — lab campaign out of the top slot, the approved homepage line visible. Theme code plus a deploy; owner said "tonight", 4 Dec.
- **Search Console indexation** — 6,883 of 12,343 not indexed. Established as the directory's single priority. Owner's Search Console job.
- **OpenSEO project context** — empty (`business_overview`, `current_goal`, `positioning`, `writing_preferences`, `competitors[]`, `keyPages[]` all unset). Ten minutes of the owner's time; nothing else can fill it. Source: `openseo-pull-2026-12-03.md`.
- **AI visibility tracker** — `configured=false`, no topics, no prompts, while **257 AI referrals already arrive**. Unmeasured.
- **Zero `.gov` / `.edu` backlinks** on a site built on Indian statute. Outreach is an owner decision.

## 3. Three live-site corrections found today
- **`/contact-2/` — the lorem ipsum is gone, but the page is a live, indexable duplicate of `/contact/`.** Both return 200, both titled "Contact", `/contact-2/` carries `robots: follow, index`. It needs a 301 to `/contact/` or a noindex. The pending record still describes it as a lorem-ipsum page; that part is settled, this part is not.
- **`/blog/` returns 404.** `docs/pending.md` records it as "returned 200 on 28 Nov … nothing to fix". Still 404 on 4 Dec. Deliberate removal or regression — nobody has said which. 2 impressions, so the stakes are the record, not the traffic.
- **`/lab/` is a 302, not a 200.** It redirects to `/campaigns/lab-animals-rules-2026/`. Correct behaviour; the pending entry's wording ("returns 200") is wrong.

## 4. The 1962 page — three gaps left (1,838 impressions behind them)
`/resources/1962-helpline-mobile-veterinary-units/`. District-first routing, toll-free and government ownership are done. Still missing:
- **Which states run 24 hours** — only four are sourced. This is the single largest unanswered query cluster on the site (`EMERGENCY-NUMBER-CLUSTER.md`, `1962-PAGE-GAP.md`). The new title now promises "Timing", so the body has to deliver it.
- **`1062`** — no government source found. **Do not publish it without one.**
- **One use of "pashu"** — 587 impressions of Hinglish/Devanagari demand, currently unserved.

## 5. Small, mechanical, no owner decision needed
- **Google Trends RSS on the tracked keywords** — specified in `GOOGLE-TRENDS-SETUP.md`, **never acted on**; nothing in `from-cc.md` mentions it. InsightWeb already runs `trends_rss` / `trends_related` / `trends_interest`; the open part is pointing them at the tracked list.
- **46 Library documents with no SEO title** (CC, 4 Dec; not previously asked for).
- **Pages at the 5-keyphrase Rank Math cap** — listed in `from-cc.md`. Nothing can be added to them until something comes off.
- **Site audit scope** — the clean result is a **4% sample**: 50 of 1,294 pages crawled. Re-run at full scope before anyone calls the site clean.

## 6. Parked, on the owner's word
- **Directory work** — parked. Linking *into* the directory is content and in scope.
- **Thin-listing enrichment** — second, after indexation.
- **Plugin and code observations** — `plugin-observations-scratchpad.md`, 22 items, for a separate discussion. Not for action.

## CLOSED — do not raise again
The lab campaign objection block (owner: leave the letter builder alone). Kukur Tihar / observance and acronym CTR work (Google answers them in the result; zero clicks from positions 3 and 4). Rank Math scores under 50 (22 of 26 have empty `post_content`). The Diwali page and its 301. The keyword conflicts (now 3, the third is the recurring news-item regrowth). The helpline keyphrase question (settled by data: district-first routing). The seed lists (retired). SourceWeb push minimum (owner set 60, 4 Dec). The P1/P2/P3 promote-demote pass.

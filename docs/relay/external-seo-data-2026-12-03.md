# External SEO data pull — 3 Dec 2026 (FOR INGESTION INTO INSIGHTWEB)
Sources: Ubersuggest (worked). OpenSEO = 1 credit left, nothing paid runnable. OpenRush = 402 insufficient credits on backlinks, AI visibility and competitors; not retried.
Ubersuggest daily "reports" allowance is 3; two were spent here (competitors, domain_overview). Backlinks overview and limits were free.

## 1. BACKLINKS (Ubersuggest) — InsightWeb holds none of this
- Domain Authority: **17**
- Backlinks: **215** | Referring domains: **147**
- Referring domains that are .gov/.edu: **0**
- Dofollow: 210 | Nofollow: 5
- Anchor-text report returned EMPTY (no anchor data available on this plan).
Read: a thin but clean profile. Zero gov/edu links despite the site being built almost entirely on Indian statute, government rules and official bodies — that is the obvious gap, not link volume.

## 2. DOMAIN OVERVIEW (Ubersuggest, India)
- Organic keywords: **594** | Est. monthly organic traffic: **803** | Paid: 0
- Position tiers, Nov 2026: topTier **1**, secondTier **19**, thirdTier **358**, fourthTier **216**
- Monthly keyword count history: Oct 2026 = **5** keywords -> Nov 2026 = **594** keywords.
Read: the footprint EXPLODED in November (5 -> 594 keywords) and is **wide but shallow** — 574 of 594 keywords sit in the third/fourth tier, only 1 in the top tier. This is the same story InsightWeb tells with "ranks 6-11, no clicks", now confirmed from outside: the site has mass but almost no depth yet.

## 3. COMPETITORS (Ubersuggest, India) — InsightWeb holds none; OpenSEO project context has competitors[] EMPTY
| Domain | DA | Common kw | Gap kw | Est. traffic | Backlinks |
|---|---|---|---|---|---|
| justdial.com | 61 | 94 | 2,022,605 | 132,411,205 | 13,509,396 |
| wheree.com | 46 | 33 | 132,244 | 230,013 | 291,013 |
| jipmer.edu.in | 40 | 2 | 3,432 | 133,689 | 188,245 |
| ccsea.gov.in | 26 | 3 | 134 | 3,708 | 228 |
| raptorrescue.org | 29 | 4 | 42 | 3,974 | 181 |
Read: for local/helpline/directory intent the real rivals are the **aggregators JustDial and Wheree** — not animal charities. For the lab cluster it is **ccsea.gov.in (the government body itself, DA 26)** and jipmer.edu.in. That is a far more useful competitive frame than "other animal NGOs".

## 4. SEARCH VOLUME per keyword — THE BIGGEST GAP IN INSIGHTWEB
InsightWeb stores impressions, clicks and position but **no search volume**. Ubersuggest supplies it. Notable rows (volume / Ubersuggest position / page):
- **dogs bite injection — 14,800 / pos 30** -> /resources/dog-bite-rabies-vaccine/
- animal welfare association — 8,100 / 15 -> /directory/maharashtra/mumbai/animal-shelter/ (directory, parked)
- dog helpline number — 8,100 / 19 -> /directory/uttar-pradesh/ (parked)
- **animal welfare board of india — 6,600 / 37** -> /resources/animal-welfare-board-of-india-awbi-explained/ (NOT directory)
- **cpcsea full form — 5,400 / 8** -> /resources/cpcsea-full-form-ccsea/ (title fix already approved; well aimed)
- animal ambulance number — 4,400 / 31 ; animal help — 4,400 / 31 ; friendicoes seca — 4,400 / 22
- india for animals — 3,600 / 16 -> homepage
- 1962 helpline number — 2,900 / 21 ; animal welfare institute — 2,900 / 21
- kukur tihar — 1,900 / 13 ; bird helpline number — 1,600 / 9 ; iaec full form — 1,300 / 9
**Caveat on positions:** Ubersuggest's positions disagree with Search Console (it says animal ambulance number 31, GSC says 8.4; 1962 helpline 21 vs GSC 5.8). Different sampling. **Trust GSC for position, Ubersuggest for volume.** Do not overwrite InsightWeb positions with these.

## 5. NEW DEFECT FOUND — /claim/ form URLs are indexed and ranking
Two claim-form endpoints are ranking in organic search for organisation names, instead of the organisation pages:
- **/claim/?listing=18010** — ranks position 7 for "syeraa animal rescue centre" (volume 2,400)
- **/claim/?listing=18171** — ranks position 16 for "go nirvana foundation" (volume 880)
These are FORM endpoints, not content. They should be noindex, and the org page should take the ranking. This is an indexation defect, not directory content work — worth fixing even while directory is parked. Check whether other /claim/ URLs are indexed too.

## 6. REVISES "THE LIST" item 11 — PUT IT ON HOLD
Item 11 told CC to re-aim /resources/dog-bite-rabies-vaccine/ at DOG/pet vaccination, on the GSC evidence that Google matches it to "rabies vaccine for dogs" at positions 29-98.
This new volume data complicates it: **"dogs bite injection" has 14,800 monthly volume and that page sits at position 30 for it** — a HUMAN post-bite term with more volume than anything else on the site.
So the page is weak at BOTH intents, and re-aiming it at dogs would abandon the single biggest-volume term in the set. This is now a consolidation decision, not a quick re-aim.
**ACTION: hold item 11. CC to report, for /resources/dog-bite-rabies-vaccine/ and /resources/rabies-after-a-bite-india/: word count, what each actually covers, and their GSC clicks/impressions/position for human post-bite terms. Then Cowork decides consolidate-vs-split.** Do not change either page's keyphrases until that report lands.

## 7. FOR CC — WHAT TO INGEST INTO INSIGHTWEB
a) **Search volume** per keyword from section 4 (and the full 594-keyword set if you can re-pull it) as a NEW field alongside impressions/clicks/position. This is the single most useful addition — it lets quick-wins be ranked by opportunity (volume x position) instead of impressions alone.
b) **Backlink profile** from section 1 as a site-level record (DA 17, 215 backlinks, 147 ref domains, 0 gov/edu, 210 follow / 5 nofollow), dated.
c) **Competitors** from section 3 (domain, DA, common keywords, gap keywords, traffic, backlinks) — InsightWeb has no competitor table and OpenSEO's project context has competitors[] empty.
d) **Position tiers + the Oct->Nov keyword jump** from section 2 as a trend record.
e) The page-level Search Opportunities table from docs/relay/openseo-pull-2026-12-03.md (GSC+GA4 joined, scored).
DO NOT ingest Ubersuggest positions over GSC positions (see the caveat in section 4).

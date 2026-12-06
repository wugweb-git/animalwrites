# OpenSEO full pull — 3 Dec 2026 (for ingestion into InsightWeb)

## WHAT COULD NOT BE FETCHED — account has 1 credit remaining
These all consume credits and were NOT run: find_serp_competitors (competitors), get_ranked_keywords, get_backlinks_overview (~50 credits), get_domain_overview, research_ai_visibility_prompts, SERP results, keyword metrics.
AI VISIBILITY: the tracker is **not configured** (configured=false) - no topics and no prompts exist, so there are no prompts to fetch. Available engines if it is ever set up: ChatGPT, Gemini, Google AI Overviews, Google AI Mode, Claude, Perplexity.
PROJECT CONTEXT: brandName "Animal Writes"; only one custom section (social handles). MISSING: business_overview, current_goal, positioning, writing_preferences. competitors[] empty, keyPages[] empty, researchLog[] empty.
SITE AUDITS: two completed crawls exist, both 12 Nov 2026, 50 pages each (one with Lighthouse + rendered JS). IDs d4c70bd4-5f08-4696-9758-d30523ec6817 and ace6c251-ee8a-49e4-8271-fde3848e3b5b. Reading their issues is free - worth doing.

## WHAT WAS FETCHED FREE — Search Opportunities (GSC positions 4-20 joined to GA4 outcomes, scored)
964 candidate pages; top 40 returned. Scoring = 0.5*demand + 0.3*businessValue + 0.2*reachability.

| Score | Page | Clicks | Impr | CTR | Pos | Key events | KeyEvent rate |
|---|---|---|---|---|---|---|---|
| 99 | / (homepage) | 1289 | 3308 | 39.0% | 4.0 | 2949 | 76.0% |
| 93 | /campaigns/lab-animals-rules-2026/ | 1031 | 18011 | 5.7% | 4.4 | 1229 | 27.6% |
| 91 | /resources/how-to-object-to-a-draft-rule-india/ | 85 | 1013 | 8.4% | 4.1 | 67 | 28.1% |
| 88 | /library/animal-birth-control-rules-2023/ | 23 | 736 | 3.1% | 5.9 | 11 | 35.3% |
| 86 | /library/draft-laboratory-animals-rules-2026/ | 143 | 2073 | 6.9% | 4.5 | 39 | 13.5% |
| 83 | /resources/animal-testing-laws-india/ | 58 | 3984 | 1.46% | 5.3 | 8 | 5.3% |
| 83 | /resources/found-an-injured-animal-what-to-do/ | 26 | 2773 | 0.94% | 5.2 | 8 | 3.1% |
| 83 | /resources/draft-lab-animal-rules-2026-rule-by-rule/ | 31 | 1668 | 1.86% | 5.0 | 12 | 3.7% |
| 82 | /resources/1962-helpline-mobile-veterinary-units/ | 137 | 10753 | 1.27% | 5.8 | 17 | 4.7% |
| 82 | /resources/cpcsea-full-form-ccsea/ | 52 | 9226 | 0.56% | 6.1 | 16 | 14.0% |
| 82 | /resources/rwa-or-society-stopping-you-from-feeding-dogs-what-to-do/ | 27 | 1634 | 1.65% | 5.4 | 2 | 6.1% |
| 81 | /resources/stray-dog-complaint-municipal-corporation/ | 92 | 4551 | 2.02% | 5.9 | 1 | 1.0% |
| 80 | /resources/how-to-report-animal-cruelty/ | 49 | 3108 | 1.58% | 5.9 | 1 | 1.8% |
| 80 | /resources/supreme-court-stray-dog-orders-explained/ | 12 | 539 | 2.23% | 4.9 | 2 | 7.1% |
| 80 | /library/supreme-court-judgment-of-19-may-2026-on-stray-dogs-2026-insc-506/ | 15 | 401 | 3.74% | 5.3 | 10 | 20.8% |
The remaining high scorers (80-88) are all DIRECTORY district/org pages - PARKED.

## WHAT THIS CHANGES — a better, evidence-based CTR target list
My earlier CTR batch was guesswork off the quick-wins list. This data is better: it ranks by impressions AND measured CTR AND conversion. The real non-directory CTR opportunities, biggest first:
1. **/resources/1962-helpline-mobile-veterinary-units/ - 10,753 impressions at 1.27% CTR, position 5.8.** The single biggest untouched CTR gap on the site, and its key-event rate is only 4.7% despite being a helpline page that should drive call_click.
2. **/resources/cpcsea-full-form-ccsea/ - 9,226 impressions at 0.56% CTR.** Already covered by the approved title change. This data confirms that decision was right.
3. **/resources/stray-dog-complaint-municipal-corporation/ - 4,551 impressions, 2.02% CTR, key-event rate 1.0%.**
4. **/resources/animal-testing-laws-india/ - 3,984 impressions, 1.46% CTR.**
5. **/resources/found-an-injured-animal-what-to-do/ - 2,773 impressions, 0.94% CTR** (the worst CTR of any high-impression page).
6. /resources/how-to-report-animal-cruelty/ - 3,108 impressions, 1.58% CTR (its description fix is already queued).

## FOR INSIGHTWEB INGESTION (CC)
Ingest the Search Opportunities table above into InsightWeb as a scored page-level view (page, clicks, impressions, CTR, position, key events, key-event rate, score). It is the GSC+GA4 join InsightWeb does not currently hold - InsightWeb has keyword-level buckets but no page-level conversion score. This is the most useful thing OpenSEO can give it for free.
Do NOT attempt the credit-consuming pulls (competitors, ranked keywords, backlinks, AI prompts) - the account has 1 credit.

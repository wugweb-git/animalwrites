# Google Trends on keywords we track — already built, three ways (Cowork, 3 Dec 2026)
Owner asked whether Trends RSS can be set up on the keywords we want to track, and whether in InsightWeb or SourceWeb. **It is in InsightWeb, it already exists, and there are three separate Trends sources running.**

## WHAT IS ALREADY WIRED — `plugins/insightweb/includes/search-insights/rising.php`
| Source key | Label | Runs | What it pulls |
|---|---|---|---|
| `trends_rss` | Trends: trending now | **daily** | India's general trending list — **not per-keyword** |
| `trends_related` | Trends: rising related searches | **weekly** | Rising related searches **for a seed list of 5 terms** |
| `trends_interest` | Trends interest (animal welfare = 100) | **monthly** | **Interest over time for up to 40 of our own tracked keywords**, anchored to "animal welfare = 100" |
**`trends_interest` is the per-keyword tracking the owner is asking for, and it is already running.**

## AND HERE IS THE PART THAT MATTERS — you already control it
`trends_interest` does not read a hardcoded list. It selects:
> tracked keywords, English, non-entity, **effective priority P1 or P2**, ordered by priority then impressions, **limit 40**
**So the keywords Trends tracks are whichever 40 sit at the top of P1/P2 with the Tracked role.**
**Today's cleanup changed exactly that.** We removed 85 dead keywords from P1 — `kukur tihar 2026`, the observance terms, the organisation names, the gaushala family. **Next month's Trends interest pull will track the emergency, lab and definition clusters instead of dead weight.** Nobody planned that; it is a side effect of the demotions, and a good one.
**So the way to "track a keyword in Trends" is: give it the Tracked role and keep it in P1/P2.** No new plumbing.

## THE ONE THING THAT IS ACTUALLY STALE — the `trends_related` seeds
Hardcoded to five terms:
`stray dogs` · `animal welfare` · `rabies` · `animal cruelty` · **`gaushala`**
**`gaushala` should come out.** We proved today it is 1,689 impressions and **1 click** site-wide, lost to Google Business Profiles — so weekly rising-related searches around it feed a dead branch.
**Candidates to put in, grounded in today's data:** `animal ambulance` (the emergency cluster, 4,684 impressions) · `animal helpline` (same cluster) · `animal rights` (now a live campaign page and the brand term).
**These lists are filterable** — `apply_filters( 'aw_si_rising_lists', $lists )` — so a change needs **no plugin edit**, only a small filter in the site layer. **Owner's call on the seed terms; CC should propose the exact filter and not apply it unasked.**

## WHAT DOES **NOT** EXIST, AND CANNOT
**There is no per-keyword Google Trends RSS feed.** Trends' RSS endpoint only serves the general trending-now list (`trends/rss?geo=IN`), which is exactly what `trends_rss` already consumes. Interest-over-time for a specific term is not available as RSS at all — `trends_interest` gets it another way, monthly.
**And Trends is already known to be flaky here.** The code records (2 Nov 2026) that **Google Trends and GDELT return HTTP 429 to the workers' and the site's addresses alike.** GDELT was switched off by default for that reason. **So do not expect Trends to be a reliable daily signal; it is a monthly directional one.**

## IF THE OWNER WANTS PER-KEYWORD RSS ALERTING, THE TOOL IS GOOGLE ALERTS, NOT TRENDS
Google Alerts gives **one RSS feed per query** — which is genuinely per-keyword, unlike Trends.
**And SourceWeb can already consume arbitrary RSS.** It stores sources as `{ kind: 'rss', url: … }` and already auto-builds one Google News RSS feed per Include keyword (`news.google.com/rss/search?q="<keyword>" India`). **Adding a Google Alerts feed is the same shape — configuration, not code.**
**But note the overlap:** SourceWeb already runs a Google News RSS search per Include keyword. Google Alerts would largely duplicate that. **Worth doing only for terms we deliberately do not want as Include sourcing words** — the brand typo variants are the obvious case, since brand terms are excluded from suggestions by design.

## WHAT CC SHOULD DO
1. **Confirm the three Trends sources are actually running** — Rising → the source rows show each one's last run. **If `trends_related` or `trends_interest` has not run recently, say when it last did and whether it 429'd.** That is the real question behind "does it work".
2. **Report the current 40 keywords `trends_interest` is tracking** (tracked, English, non-entity, effective P1/P2, top 40 by impressions). **After today's demotions this list should look very different from last month's — confirm it does.**
3. **Propose, do not apply,** a `aw_si_rising_lists` filter that drops `gaushala` from `trends_related` and adds `animal ambulance`, `animal helpline` and `animal rights`. **Owner approves the terms.**
4. **Do not build anything new.** The per-keyword Trends tracking the owner asked for already exists and is controlled by the P1/P2 + Tracked flags we spent today fixing.

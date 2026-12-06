# Plugin observations — SCRATCHPAD, NOT FOR ACTION
Owner, 3 Dec 2026: *"while working you may have noticed issues and glitches with insightweb and any other plugin … keep in ur scratchpad and we will discuss later once all keywords are attended and other remarks are managed."*
**CC: do not act on anything in this file. It is parked for a discussion with the owner after the keyword work and the open register are cleared.** Every line is something Cowork observed directly while working today, not a theory.

## InsightWeb — keywords
1. **No untrack action exists in the UI.** Verified today: with the list filtered to "Tracked, not ranking" (141), both the bulk-actions menu and a row's ⋮ menu offer only **Set priority P1 / P2 / P3 / Use the calculated priority**. Nothing to untrack, remove or stop tracking. Nothing on the SourceWeb tab either. Yet "Tracked, not ranking" is a bucket the workflow expects you to act on, and 20 of its rows are brand or junk terms that should leave the set. **The view surfaces a problem it gives you no way to fix.**
2. **`view=` URL parameters do not filter.** `?tab=keywords&view=conflicts` and `&view=tracked_not_ranking` both rendered the unfiltered All list. Clicking the chip worked and rewrote the URL to `&view=conflict` and `&view=notranked` — singular and abbreviated. So the canonical values are undocumented and deep-linking to a view is unreliable.
3. **Row STATUS / RECOMMENDED USE / SUGGESTED ACTION go stale and cannot be answered.** Rows still read "Add as secondary keyphrase" for terms already decided, and there is no way to record "decided, no action" with a reason. Every disposition we made today lives in relay files instead of the plugin.
4. **The Conflicts rule flags any brand-new page.** `/campaigns/animal-rights-india/` owns `animal rights in india`, ranks 24.6 because Google has not re-evaluated a days-old page, and is reported as a Conflict under the "the page shown is not an owner" clause. **Correct by the rule, misleading in practice.** Worth considering an age grace period, or distinguishing "no owner ranks" from "a different owner ranks".
5. **Trends column reads "source failed" on nearly every row** seen today.
6. **Bing impressions are sparse** — mostly "–".

## InsightWeb — Rising
7. **A Rising term carries no figures of its own.** The impressions and position columns belong to the keyword each term is *linked* to, but they render in the Rising row as if they were its own. This is a reading trap, not a cosmetic one: Cowork drew three wrong conclusions from it before CC caught it (a "position-38 cluster" that was one keyword; "animal ambulance number surat, 1,685 impressions"; a zero-impression row count).
8. **94 of 245 Rising terms link to nothing at all**, so their figures are empty or borrowed.

## InsightWeb — Entities
9. **The count chip and the view disagree: 313 in the chip, 20 rows visible.** `aw_si_entity_sql` hides entity rows unless the entity is a focus keyphrase. Defensible as a filter, but the chip advertises a backlog that the view will not show.

## InsightWeb — Quick wins
10. **The bucket's premise does not fit this site.** 678 of 872 rows are directory, and of the 194 non-directory rows only 5 carry a volume figure. "Quick win" implies actionability that mostly is not there — the rows sit at position 8-13 on queries Google answers in the result.

## InsightWeb — Pages
11. **"Not indexed (URL Inspection): 6,883 of 12,343."** The single biggest number in the plugin and there is no workflow attached to it — no queue, no submit, no grouping. (Separately: this is probably the site's real SEO constraint.)
12. **Google Index column reads "Not checked yet" for most directory pages** — URL Inspection coverage is partial, so the 6,883 figure may itself be incomplete.
13. **`/directory/agra/` shows 1,051 impressions and 29 clicks but "–" for GA4 organic sessions**, while comparable district pages show both. Possible join gap between the GSC and GA4 sides.
14. **Clarity data last imported 17 Nov (403)** — about two weeks stale, and "With Clarity notes 3" on a 12,343-page site.

## Rank Math
15. **`rank_math_facebook_image_id = 23477` persisted** on the lab campaign after the share image was corrected; og:image and twitter:image serve the right square while this stale field remains. Nothing clears it.
16. **The 5-keyphrase cap is a real planning constraint**, not a glitch — but worth noting that 16 emergency-number variants legitimately point at two pages, and the cap makes that unrepresentable.

## Theme / Kits
17. **The new campaign page renders `Find help near you` twice** and the updates/subscribe furniture appears duplicated. Possibly template or pattern duplication rather than an authoring mistake — worth checking whether the campaign template emits it alongside a pattern that also does.
18. **The new campaign page has no share block**, though `docs/component-map.md` line 140 states the share section is "one version on **every campaign** and Home". **Nothing enforces it** — it is left to whoever builds the page to remember.
19. **`three-big-actions` (added 29 Nov) is used by no campaign page**, and `kit-faq` is not used on the new page or on Diwali. New patterns are landing faster than pages adopt them.

## Redirects / indexing
20. **`/campaigns/diwali-firecrackers-animals-2026/` 301s to `/campaigns/diwali/`**, which is correct — but **GA4 recorded 20 organic sessions on the old dated path**, so Google still has it indexed and users take a redirect hop.

## Not a plugin issue, recorded so it is not re-investigated
21. **GA4 "(not set)" landing page: 223 sessions, 4.0% engaged, 8 key events.** A measurement artifact (first hit not a page_view), not lost traffic. Closed.
22. **GA4 enhanced measurement has `scrollsEnabled`, `outboundClicksEnabled` and `fileDownloadsEnabled` all off.** Outbound clicks from the directory to organisations' own sites are not measured at all. Owner's toggle, not a plugin fault.

# Reading all 1,934 landing pages, not 85 — the plan (Cowork, 3 Dec 2026)
Owner's instruction, 3 Dec: find a way to read all ~2,000 landing pages at once rather than 25 at a time.

## Why I could not just do it
The OpenSEO GA4 connector reads are **free** (no credits) and accept `limit` up to 1,000 with an `offset`, so **two calls would return all 1,934 rows.** The blocker is not access, it is volume: ~1,934 rows of JSON is roughly half a megabyte landing in my context in one go, which crowds out everything else in the session. So the pull is cheap; it just needs to land in a **file**, not in a conversation.

## THE PLAN — same architecture that already worked for the 872 and the 310
CC has produced quickwins-all-872.csv and entities.csv this way already. Do the same here.
**CC: pull the full organic landing-page set to a CSV in docs/relay/, then I read only the rows that matter.**
- Source: GA4 property **513619811** (Animal Writes), stream G-4P5YMJ04RL. Channel: **organic search**. Window: last 28 complete property days (property time zone Asia/Calcutta), so it matches everything else we have cited.
- Dimensions: `hostName`, `landingPage`. Metrics: `sessions`, `activeUsers`, `engagedSessions`, `engagementRate`, `keyEvents`, `sessionKeyEventRate`.
- Paginate to exhaustion (1,000 per page, two pages) and write **docs/relay/ga4-landing-pages-full.csv**, sorted by sessions descending.
- **Add two derived columns** so the file answers the question directly without anyone re-deriving it: `is_directory` (path starts /directory/) and `events_per_converting_session` = keyEvents ÷ (sessions × sessionKeyEventRate), which exposes the single-visitor distortion in item 71.
- **If GA4 is not reachable from your side**, say so and I will do the two paginated calls myself and hand you the raw rows to write out — the calls are free, it is only my context that cannot hold them.

## Worth doing properly if this becomes routine
**GA4 → BigQuery export** (free tier, daily). Once set up, any question like this is one SQL query over complete unsampled event data, with no row caps, no pagination and no 28-day window limit. It also makes the `keyEvents` vs session-rate confusion impossible, because you count sessions directly. **This is a setup task on the owner's GA4, not content and not code — flagging for the owner, not acting.**

## Where this stops being worth it — read before spending time on the tail
The rows come back **sorted by sessions descending**, and I have read the top 85. At row 85 a page has **15 sessions**. The tail is ~1,850 pages with roughly 1 to 14 sessions each, and the great majority are directory pages, which are parked.
**A page with 5 sessions and 0 key events tells us nothing** — at that volume zero is the expected result even for a page that converts at 20%. The session-rate metric needs ~20+ sessions before it means anything, and below ~10 it is noise. So the full pull is worth having as a file, and its honest yield is probably **a handful of additional non-directory pages in the 10-25 session band**, not a second trove.
**Do it — it is cheap, it closes the question, and I would rather know than assume. But item 50's existing ~600 sessions are where the gain is, and the full pull should not delay them.** If anything has to wait, this does.

# SourceWeb: Pending & Roadmap

## Active Scope & Responsibilities
The content ingestion and syndication plugin owns:
- Feed ingestion (RSS, Atom, JSON feeds).
- External news scrapers and content reprint engine.
- Duplicate detection and content fingerprinting.
- Ingestion review queue and source rejection logic.

---

## Built & Operational (22 Nov 2026)

1. **Reprint Engine Controls**:
   - ✅ Canonical URL enforcement linking back to original sources (`attribution.php`).
   - ✅ Author attribution cards and syndication notices (`attribution.php`).
   - ✅ Automated keyword tagging based on incoming content analysis (`relevance.php`, `keywords-model.php`).

2. **Ingestion Queue & Source Rules**:
   - ✅ Rule engine for auto-discarding rejected or already applied rows (`rules-model.php`, `auto-review.php`).
   - ✅ Domain whitelisting and blacklisting (`source-sites.php`, `sources-model.php`).
   - ✅ Rate limiting external fetches with `wp_safe_remote_get` (`ingest.php`).

---

## Open Tasks & Enhancements

1. **AI Model Router Parity**:
   - Free/open model integration when gated by owner consent.
   - Ongoing evaluation of feed sources against quality thresholds.

2. **Keyword push thresholds (6 Dec 2026, Cowork hand-off):**
   - The InsightWeb → SourceWeb push minimum `AW_SI_SOURCING_PUSH_MIN` was lowered from 70 to **60** on 4 Dec (score ceiling ~66); 17 keywords now reach the suggestions queue, so the feed is firing.
   - **Still open:** auto-approve-by-score is **80**, above the push minimum of 60, so auto-approve can never fire — set it **below** the push threshold. Context: `docs/relay/for-cc.md` items 288–291.

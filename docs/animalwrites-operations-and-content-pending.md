# Animal Writes: Tenant Operations, Content, Campaigns & Data Pending

> **Context**: This document tracks the active roadmap and pending tasks that are **strictly site-specific to Animal Writes** (`animalwrites.in`), cleanly decoupled from the upstream **Kits Suite** theme and companion plugins.

---

## 1. Campaigns & Advocacy Pages

### A. Diwali Pet Safety & Animal Welfare (`/campaigns/diwali/`)
**Slug noted 4 Dec 2026:** `/diwali/` is a 302 to `/campaigns/diwali/`; the campaign slug is the canonical one.
- **Status**: Live campaign page active; periodic seasonal review.
- **Pending Tasks**:
  - Verify emergency clinic hotline widgets in top metro cities (Delhi NCR, Mumbai, Bengaluru, Pune, Kolkata).
  - Update downloadable community awareness posters (PDF/SVG).
  - Confirm noise-safety guidelines match current Animal Welfare Board of India (AWBI) advisories.

### B. Supreme Court Animal Law & Community Dogs PIL (`/campaigns/supreme-court-stray-dogs/`)
**Slug corrected 4 Dec 2026:** `/sc/` is a **404**, not a live path. The page is `/campaigns/supreme-court-stray-dogs/`.
- **Status**: Landmark orders tracked; case hearing summaries active.
- **Pending Tasks**:
  - Update case tracker for upcoming Supreme Court hearings on Animal Birth Control (ABC) Rules 2023.
  - Cross-link related judgments from the Library (`/library/`) to directory listings in affected municipal corporations.
  - Maintain FAQ schema nodes for legal rights of community animal caretakers.

### C. Laboratory Animals Rules 2026 (`/campaigns/lab-animals-rules-2026/`)
**Slug noted 4 Dec 2026:** `/lab/` is a 302 to the campaign page.
- **Status**: Draft rules analysis published in Library; consultation closed 5 Nov 2026 (`tools/content/lab-animals-campaign-page.php`, renamed from `campaign2-page.php`).
- **Pending Tasks**:
  - ~~Update `rank_math_title` / `rank_math_description` to post-consultation wording and ship pending Share/Date-card edits.~~ **DONE — verified live 4 Dec 2026.** The description reads "Objections to G.S.R. 864(E) ... closed on 5 Nov 2026 ... The final rules are not out yet"; the title is "Draft Lab Animal Rules 2026 (GSR 864E): What Happens Now"; both the share block (`aw-camp-share`) and the date card (`kit-dateline`) render.
  - Expand alternative non-animal testing models directory. **Still open, and genuinely net-new (4 Dec):** the campaign page already *mentions* non-animal methods and the draft's validated-methods list, but there is no directory of them. This is the one item in section 1 that needs building rather than finishing.

### D. Community Dogs Rights & ABC Rules (`/campaigns/india-writes-for-its-community-dogs/`)
**Slug corrected 4 Dec 2026:** `/community-dogs/` is a **404**. The page is `/campaigns/india-writes-for-its-community-dogs/`.
- **Status**: RWA guidelines and feeding rights live.
- **Pending Tasks**:
  - Standardized legal notices template for feeders facing RWA harassment. **Partly built (verified 4 Dec):** `/resources/rwa-or-society-stopping-you-from-feeding-dogs-what-to-do/` is live and covers the situation. What is missing is the **template itself** — a copy-paste notice the feeder can send. That is the engagement step, and it is the kind of asset `objection_sent` already proves people will use.
  - Municipal corporation complaint escalation numbers. **Partly built (verified 4 Dec):** `/resources/stray-dog-complaint-municipal-corporation/` is live. The escalation *numbers* are the gap, and per 3 Dec's finding, local numbers on the page are what converts (district pages carrying 9-10 local numbers convert 19-37%, against 2.9% for the generic resources).

### E. Rabies Awareness & Prevention (`/campaigns/rabies-awareness-india/`)
- **Status**: Standalone campaign builder added 26 Nov 2026 (`tools/content/rabies-campaign-page.php`, no petition/letter tool).
- **Pending Tasks**:
  - ~~Run `wp eval-file tools/content/rabies-campaign-page.php`, review draft, and publish in `wp-admin`.~~ **DONE — verified live 3 and 4 Dec 2026:** `/campaigns/rabies-awareness-india/` returns 200, "Rabies Awareness & Bite First Aid in India".
  - Update `tenant/assets/site/patterns/rabies-card.php` on Home to link to `/campaigns/rabies-awareness-india/`. **The "once published" condition is met** (page live), so this is now simply open — but it is theme code, and the homepage hero swap is queued for the same deploy. Do both together.

---

## 2. Directory Data, Verification & Claim Flow (7,738 Listings)

### A. Listing Claim Flow (B5 / B6 implementation from `docs/cc-master-plan-19-nov.md` (deleted 4 Dec 2026))
- **Status**: ⏸️ **Placed on HOLD pending upstream Kits platform maturation** (owner decision, 24 Nov 2026). B4, C1, C2, C3 completed live.
- **Held Tasks**:
  - B5 (3-step claim form & Indian address/initials schema tolerance): Held until upstream Kits Core form engine and theme components mature.
  - B6 (Post-approval profile completion portal): Held until B5 is live and measured.
  - Duplicate clean-up (Option C): Comprehensive live DB audit completed 24 Nov 2026 (see `docs/directory-duplicates-audit.md` (deleted 4 Dec 2026)). 58 government listings protected; 20 top NGO duplicate clusters mapped with canonical IDs and draft/redirect targets. Ready for owner approval.

### B. India Local Government Directory (LGD) Normalization
- **Status**: State and district taxonomy mapped via `tools/lgd/`.
- **Pending Tasks**:
  - Verify district reorganization in newly partitioned districts (e.g. Madhya Pradesh, Chhattisgarh).
  - Geocoding verification for rural animal health centers.

---

## 3. Content, SEO & Help-Now Guides

### A. Help-Now Rescue Action & Regulatory Guides
- **Status**: ✅ **12 core evergreen guides confirmed live (24 Nov 2026)**. Validated directly on `https://animalwrites.in` (all return HTTP 200) and in git:
  1. **1962 Veterinary Helpline & MVUs**: `/resources/1962-helpline-mobile-veterinary-units/` (200 OK)
  2. **Emergency Who to Call**: `/resources/who-to-call-for-an-animal-emergency-in-india-112-1962-local-groups/` (200 OK)
  3. **Cruelty Law (PCA §11 & BNS §325)**: `/resources/animal-cruelty-law-india/` (200 OK)
  4. **How to Report Animal Cruelty**: `/resources/how-to-report-animal-cruelty/` (200 OK)
  5. **Community Dogs & Feeding (ABC Rule 20)**: `/resources/caring-for-community-dogs-in-your-area/` (200 OK)
  6. **Injured Animal Protocol**: `/resources/found-an-injured-animal-what-to-do/` (200 OK)
  7. **Avian / Bird Helplines by City**: `/resources/injured-bird-helpline-numbers-by-city/` (200 OK)
  8. **Animal Birth Control Explained**: `/resources/animal-birth-control-abc-explained/` (200 OK)
  9. **AWBI Role & Contact**: `/resources/animal-welfare-board-of-india-awbi-explained/` (200 OK)
  10. **Rabies PEP & Dog Bite Vaccine Schedule**: `/resources/dog-bite-rabies-vaccine/` (200 OK)
  11. **NGO Darpan Registration & Search**: `/resources/ngo-darpan-registration/` (200 OK)
  12. **World Animal Day**: `/resources/world-animal-day-4-october/` (200 OK)
- **Reference Notes**: Preserved in `research_notes/` (`helpline_1962.md`, `cruelty_law.md`, `feeding_law.md`, `rabies_pep.md`, etc.) as background research and audit trail.
- **Pending Tasks**:
  - Emergency protocols: Canine Distemper isolation, Parvovirus care, snakebite rescue, abandoned newborn pup feeding. **CONFIRMED OPEN 4 Dec 2026 — searched the page and post sitemaps, no page exists for any of the four.** Genuinely net-new, and health content, so every claim needs a WHO / government / veterinary source before it is written.
  - State FIR filing guides: Step-by-step FIR procedures under PCA Act 1960 and BNS provisions. **HALF BUILT — counted live 4 Dec 2026: 13 of ~36 states and UTs exist** as `/resources/animal-cruelty-complaint-<state>/` (Assam, Bihar, Chandigarh, Goa, Jharkhand, Kerala, Ladakh, Maharashtra, Mizoram, Nagaland, Puducherry, Tamil Nadu, Telangana). They are **not thin** — the Kerala page is 3,416 words with 3 `tel:` links and is indexed. **Missing the largest states: Uttar Pradesh, Delhi, Karnataka, Gujarat, Rajasthan, Madhya Pradesh, West Bengal, Punjab, Haryana, Odisha, Andhra Pradesh, Chhattisgarh**, plus the smaller north-eastern states and UTs. This is the highest-value content work on either pending list: it is locality content, the one thing 3 Dec proved converts, and the template is already written and working.

### B. Search Insights & Keyword Action Plan (17 Nov 2026 Plan, Steps 0–9)
- **Status**: Steps 0–4 active; keyword tracking monitored via `InsightWeb`.
- **Pending Tasks**:
  - **Step 5–7: Internal link cross-pollination between news articles and city directory archives. VALIDATED 3 Dec 2026 and it is the site's highest-value content work — but aim it at the RESOURCE pages first, not news.** District directory pages convert at **19–37%** (Patna 31.7%, Madurai 35.7%, Tirupati 37.5%, Pune 36.8%), while the resource pages that should feed them convert at 0–6.5%. Six of them take ~600 sessions and produce **7 key events**. The cause is **locality, not tappability** — `who-to-call` already carries **23 `tel:` links** and converts 2.9%, because it offers three national numbers while district pages carry 9–10 local ones. **Fix: "find the number for your district" first on the emergency pages. Live on 13798 as of 3 Dec; the rest tracked in `docs/relay/NOW.md` Block 3.**
  - **Step 8–9: "24x7 animal ambulance [city]" — CONFIRMED by data, and it is the single biggest unanswered question on the site.** 15 terms, **1,838 impressions**, nearly all zero-click: `animal helpline 24 hours near me` 751/7, `animal helpline number mp 24 hours` 133/**0**, `haryana animal helpline number 24 hours` 125/1, `veterinary helpline number assam 24 hours` 81/**0**, `animal helpline number bangalore 24x7` 79/**0**. **The 1962 page says "hours change from state to state" and never says WHICH states run 24 hours** — and its new title now promises "Timing", so the click arrives and finds nothing. **The answer is a verified per-state list, not more long-tail pages.** "free veterinary hospital near me" is the same shape: `1962 helpline number is free or not` (73 impr, position 5.8) is now answered on the page ("India's toll-free animal helpline").
  - **Caution added 3 Dec: do NOT expand into new long-tail pages for these.** Today's analysis found the opposite problem — the site already ranks for far more than it converts, and **date, observance and acronym queries cannot be won at all** (`kukur tihar 2026` 16,902 impressions / 7 clicks; `cpcsea full form` 3,399 / 1; zero clicks from positions 3 and 4). **Answer the existing demand on the existing pages.**

---

## 4. Martech Automation & External Workers

### A. Workers Registry (`docs/workers.json`)
- **Status**: Verified in CI (matches `animal-writes-workers`).
- **Pending Tasks**:
  - Monitor Cloudflare Worker background jobs for scrapers and automated syndication.
  - Refresh social broadcasting hooks for `@animal_writes_` (Twitter/X, Instagram, LinkedIn).

### B. Discover & News Feed Ingestion
- **Status**: Google Discover and News sitemaps active via `RankWeb`.
- **Pending Tasks**:
  - **Expand RSS sourcing feeds in `SourceWeb` for animal court orders and municipal notices. **UNBLOCKED 4 Dec 2026:** the owner set the SourceWeb push minimum to 60 (was 70, against a score ceiling of 66) and 17 keywords now reach the queue. The reason this was blocked is gone; adding feeds will now actually land.** SourceWeb already auto-builds a Google News RSS per Include keyword and its chain to InsightWeb is wired end to end, **but `AW_SI_SOURCING_PUSH_MIN` is 70 while the highest keyword score observed is 66**, so the push may never have emitted a single candidate and the suggestions queue stays empty. **Confirm with `SELECT MAX(score) FROM wp_aw_si_scores` before adding feeds** — more sources into a queue nothing reaches changes nothing. Detail in `docs/relay/SOURCEWEB-UPDATE-INSTRUCTIONS.md`.
  - Maintain automated UTM parameters on outbound newsletter links.

---

## 5. Hostinger VPS Production Operations

- **Deployment Script**: Maintain safety gates in `tools/kits-ship.sh`.
- **CI Guardrails**: 46 checks in `tools/ci/` (WCAG AAA contrast, zero duplicate photos, FluentCRM send guard).
- **Cache Invalidation**: LiteSpeed cache purge nudge loop after Hostinger git pull.

---

## Validation pass, 4 Dec 2026 (Cowork; read-only on the site, nothing published)
Every bullet in this file was checked against the live site and the sitemaps. This file had never been validated since 17 Nov, and it was wrong in both directions — it listed finished work as pending, and it listed as a single line the biggest piece of content work the site has.

**Closed as done:** the rabies campaign build and publish; the lab page's post-consultation title, description, share block and date card.
**Slugs corrected:** `/sc/` and `/community-dogs/` are **404s** — this file had been pointing at dead paths for seventeen days. The live pages are `/campaigns/supreme-court-stray-dogs/` and `/campaigns/india-writes-for-its-community-dogs/`. `/diwali/` and `/lab/` are 302s to their campaign slugs.
**Unblocked:** the SourceWeb RSS feed expansion — the owner set the push minimum to 60 on 4 Dec, so the queue now receives.
**Found half-built:** the state complaint and FIR guides — **13 of ~36 live**, substantive (3,416 words on Kerala), missing Uttar Pradesh, Delhi, Karnataka, Gujarat, Rajasthan, Madhya Pradesh, West Bengal, Punjab, Haryana, Odisha, Andhra Pradesh and Chhattisgarh. The template exists and works. **Specced 4 Dec on the owner's go: `docs/relay/STATE-COMPLAINT-GUIDES-SPEC.md`** (template, build order, sources, two-states-at-a-time cadence). **This is the clearest piece of high-value work on either pending list**, because it is locality content and 3 Dec established that locality is what converts on this site.
**Found partly built:** the feeder legal-notice resource exists but not the template a feeder can send (note: a **police** complaint template does exist, `/library/animal-cruelty-police-complaint-template/` — the feeder/RWA notice is a different document); the municipal complaint resource exists but not the escalation numbers.
**Confirmed genuinely open and net-new:** the four emergency protocols (distemper, parvovirus, snakebite, newborn pups) — no page exists for any; and the non-animal testing methods directory.
**One condition has come true:** `rabies-card.php` on the homepage was waiting on "once published", and the page is published. It is theme code, so it belongs in the same deploy as the homepage hero swap — do not touch the homepage twice.

**What this changes about priorities.** The 3 Dec session concluded the site's failure is conversion, not acquisition, and that the cause is locality. This file, written a fortnight earlier, already contained the answer: per-state complaint guides with local numbers, a sendable notice template, municipal escalation numbers. **The work was specified before the data proved it was right. It just was not being read.**

# Spec: the 12 missing state complaint guides (Cowork, 4 Dec 2026)
**Owner's go, 4 Dec, in chat.** Content and data only; nothing publishes without the owner's yes on the copy.

## Why this work, and not something else
13 of ~36 states and UTs already have a guide at `/resources/animal-cruelty-complaint-<state>/`. They are substantive — Kerala is **3,416 words, 3 `tel:` links, indexed** — so **the template is proven and this is sourcing, not design.** And it is locality content: 3 Dec established that locality, not tappability, is this site's conversion problem (district pages carrying 9-10 local numbers convert **19-37%**, against **2.9%** on the generic resources). These pages are the resource-page equivalent of a district page.

**Demand already visible on the existing pages:** `animal welfare board kerala` takes 34 impressions at position 9.4 **on the Kerala guide** — the pages pull State Animal Welfare Board queries. `dog complaint number lucknow` takes 34 impressions with **no UP guide to land on**.

## The template, read off the live Kerala page
Six content sections, in this order, then the standard furniture:
1. **How to report animal cruelty in `<State>`** — the lede and the one-line answer.
2. **Report it to the police in `<State>`** — the state police route: online complaint / e-FIR portal, the control-room number, and what to ask for (FIR under PCA Act 1960 s.11 and BNS s.325).
3. **`<State>` State Animal Welfare Board** — whether one is constituted, and its contact.
4. **`<State>` laws on animals** — state acts and rules that actually bite: cattle preservation, ABC implementation, municipal by-laws, any state cruelty rules.
5. **1962 and mobile veterinary units in `<State>`** — whether 1962 works there, how many MVUs, and **whether it runs 24 hours** (this is the 1,838-impression question; answer it per state here and the 1962 page can cite these).
6. **Other help in `<State>`** — SPCA, state helpline, the district pages we already have.
Then: Related on Animal Writes · Questions about reporting animal cruelty in `<State>` (visible Q&A, so FAQPage is legitimate) · **Sources**.

**House rules:** rendered title ≤60 including " – Animal Writes" (so source title ≤44); description 140-160; one H1; headings are claims; FAQPage only where the Q&A is visibly shown; no HowTo, no review stars.
**Keyphrases (Rank Math cap is 5):** focus `animal cruelty complaint <state>`; secondaries `<state> state animal welfare board`, `fir for animal cruelty <state>`, `1962 <state>`, `animal helpline <state>`.

## Build order, and the reasoning
Ranked on population reach plus the demand already in our own data:
| # | State | Why here |
|---|---|---|
| 1 | **Uttar Pradesh** | Largest population; `dog complaint number lucknow` already takes 34 impressions with nowhere to land |
| 2 | **Delhi** | Highest per-capita search intensity; dense NGO and police infrastructure to cite |
| 3 | **Karnataka** | 76 directory rows; Bengaluru demand |
| 4 | **Gujarat** | 106 directory rows — the most of any missing state |
| 5 | **Rajasthan** | 85 rows; strong gaushala and cattle-law angle |
| 6 | **Madhya Pradesh** | Large population, only 2 rows — under-served rather than low-demand |
| 7 | **West Bengal** | Large population, 5 rows — same reading |
| 8 | **Punjab** | 32 rows |
| 9 | **Haryana** | 66 rows |
| 10 | **Odisha** | Already has the "Call 1962" state page, so section 5 is half written |
| 11 | **Andhra Pradesh** | 0 rows; include for coverage, lowest confidence |
| 12 | **Chhattisgarh** | 26 rows; pair with the LGD district-reorganisation item in the ops pending file |

## Sourcing — what each page needs, and the honest state of it
Per state, five source families. **Every URL must be opened and confirmed before it is cited.** I could reach only `uppolice.gov.in` and `delhipolice.gov.in` from this container (HTTP 200); **the other ten state police domains returned no response from here, which is this container's egress, not evidence the sites are gone.** Do not treat my guesses at domains as verified.
1. **State police** — the online-complaint or e-FIR page and the control-room number. Verified reachable: `uppolice.gov.in`, `delhipolice.gov.in`. For the rest, find the portal from the state's own `.gov.in` home rather than guessing a hostname.
2. **State Animal Welfare Board** — the AWBI SAWB contact list already cited on the Kerala page (`awbi.gov.in/uploads/documents/...State Animal Welfare Board...`). One national source covers all twelve; check it is still current.
3. **State animal husbandry department** — the MVU / 1962 page, as Kerala cites `ahd.kerala.gov.in/en/mobile-veterinary-unit/`. Each state's AHD has an equivalent; **this is where the 24-hour answer comes from.**
4. **State acts and rules** — the state's own gazette or law-department site. No secondary summaries.
5. **PIB** for the national 1962 scheme figures, as Kerala already does.

**Hard rule:** if a number or a 24-hour claim has no government source, **it does not go on the page.** We held `1062` back for exactly this reason. A missing section is acceptable; an unsourced number is not.

## What already exists and must not be duplicated
- `/library/animal-cruelty-police-complaint-template/` — **a complaint template already exists** and takes `animal cruelty complaint` (45 impressions, position 16.8). Each state page **links to it**; none restates it.
- `/resources/how-to-report-animal-cruelty/`, `/resources/animal-cruelty-law-india/`, `/resources/stray-dog-complaint-municipal-corporation/`, `/resources/1962-helpline-mobile-veterinary-units/`, `/resources/who-to-call-for-an-animal-emergency/` — the national layer. State pages link **up** to these and **down** to our district pages for that state.
- The 13 live guides — read one before writing, and keep the section order identical.

## Suggested cadence
Two states at a time: I draft the copy with every source named and the gaps marked, the owner approves, CC applies. **Do not batch all twelve** — the first pair will show whether the AHD sources answer the 24-hour question, and that determines whether section 5 is worth its space.

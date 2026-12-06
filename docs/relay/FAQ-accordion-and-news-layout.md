# FAQ → the theme's accordion, and the two-column news layout (Cowork, 6 Dec 2026)
Owner, 6 Dec: *"we have accordion layout in the theme? use it to convert into accordion"* and the two-column layout is **approved**.

## 1. Yes — and it is more than a layout. The system already exists, and this page is the one bypassing it.
**RankWeb owns the FAQ accordion:** `plugins/rankweb/includes/faq.php`.
- `aw_faq_html()` renders `<section class="kit-faq" data-faq="…">`, each question an `h3.kit-faq-q > button.kit-faq-btn[aria-expanded="true"][aria-controls]`, each answer a `div.kit-faq-a[role="region"]`.
- Its own comment states the behaviour: *"kit.js closes them after load; without JavaScript every answer shows"* — **the no-JS requirement is already met by design.**
- `aw_faq_parse()` reads the questions and answers **back out of the rendered HTML**, and the schema is built from that. **The structured data is therefore exactly what the page displays** — one source of truth, not two.
- `AW_FAQ_SUBJECT_TYPES` is `array( 'page', 'post', 'aw_campaign' )`: **campaigns are already in scope for the system.**

**This page is the exception, not the rule.** It renders Rank Math's `rank-math/faq-block` — plain divs, no button, nothing collapsible — while `/campaigns/supreme-court-stray-dogs/` renders `kit-faq` with **zero** Rank Math markup. And the code records the owner's own decision on this: *"owner, 25 Oct 2026: one FAQ system, ours."*

## 2. There is already a converter. It should not be written again.
`aw_faq_convert_rank_math( $post_id, $dry = false )` does the whole job:
- moves every visible question into the page's own `aw_faq` store **word for word**, marked `approved` (they were already published);
- removes the block **and the heading immediately before it** from the content;
- writes a backup to `_aw_faq_rm_block` so **Undo is built in**;
- sets `$GLOBALS['aw_keep_modified']` so **the modified date does not move**;
- and `--dry-run` reports three numbers: questions found, answers **over 50 words** (`AW_FAQ_WORDS`), answers with **more than one link**.

It is exposed as WP-CLI: `wp aw-faq convert-guides [--dry-run]`, with `wp aw-faq undo-guide <id>`.

**Why it never touched this page:** the function returns early on `'post' !== $post->post_type`, and its auto-hook is `save_post_post`. **Both are posts-only, while the page is an `aw_campaign`** — even though the rest of the FAQ system already lists `aw_campaign` in `AW_FAQ_SUBJECT_TYPES`. So the guard is narrower than the system around it.

## 3. What to do, in order
1. **Dry run first**, on the campaign post id: expect **6 questions**, and read the two warning counts. Our answers are long — the first runs to about 60 words — so expect the over-50 count to be non-zero. **Keep them word for word anyway;** they are published, owner-approved copy, and shortening them is a separate content decision.
2. **Widen the guard** from `'post'` to `AW_FAQ_SUBJECT_TYPES`, the constant the rest of the file already uses. This is aligning one guard with its own system, **not a new mechanism**. If you would rather not touch the hook, call the conversion once for this id and leave the `save_post_post` hook as it is.
3. **Run it.**
4. **Verify:** 6 × `kit-faq-btn` present; **exactly one `FAQPage` with 6 `Question` entries** (it is now parsed from the rendered HTML, so it should match the visible text); zero `rank-math-block` left; the H2 above the FAQ not duplicated; and the answers readable **with JavaScript disabled**.
5. **If anything looks wrong:** `wp aw-faq undo-guide <id>` puts the block and the previous FAQ back.

**Do not hand-write `kit-faq` markup into the page content.** That would create a third source of truth and break `aw_faq_parse()`, which expects to own the section.

## 4. The news and guides layout — approved, final CSS
Two columns from 768px, one below, category chips hidden so nothing clips. Scope it to the campaign slot.
```css
.aw-camp-slot--news .wp-block-post-template{
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:var(--kit-space-4) var(--kit-space-grid);
}
.aw-camp-slot--news .wp-block-post-template > li{margin:0;max-width:none;}
.aw-camp-slot--news .kit-tag--category{display:none;}
@media (max-width:767px){
  .aw-camp-slot--news .wp-block-post-template{grid-template-columns:minmax(0,1fr);}
}
```
**Tested live at 917px:** two 446.5px tracks, 16 items in 8 rows, **zero clipped chips** once the category tag is hidden. Without hiding it, seven tags clip ("Campaigns and Civi…", "13 Nov 202"); letting them wrap instead clears the clipping but gives two-line chips and ragged card heights, which is worse.
**This must go in after the thumbnail fix**, not before — the layout cannot be judged while every image is a grey box.

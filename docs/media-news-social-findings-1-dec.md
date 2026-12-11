# Media & PR page, News page, social cards: what they query and link today (read only, 1 Dec 2026)

## Item 3: `/media/` and the News hub
- `/media/` returns 301 to `/press-coverage/` (since 18 Oct 2026); `/press-coverage/` and `/news/` return 200 on live.
- **Media & PR** (`/press-coverage/`): the pattern `animal-writes/hub-press` is one Query Loop, `postType: aw_press`, 100 per page, newest first (`themes/kits-by-wugweb/assets/site/patterns/hub-press.php`; hub map `content/hubs.php:31`). It queries `aw_press` only.
- **News** (`/news/`): hub map `content/hubs.php:25` gives `aw_news`, 13 per page. It queries `aw_news` only.
- Neither page mixes types today. `aw_social` (32 posts) is not listed on either hub; it appears only inside the social block on item pages.
- `aw_press` on live: 69 published items, by format: article 36, instagram-reel 23, facebook-post 6, facebook-video 4, youtube-video 2, instagram-post 1, podcast 1, x-post 1. So the curated collection already holds platform posts (33 of 69), staff-added.
- Nothing was migrated.

**Recommendation: widen `aw_press` with formats (News, Event, Citation), not a "Mentions us" flag on every type.** Reasons: (1) the page stays one Query Loop on one type, staff-chosen item by item, which is what "curated" means; (2) a flag on every type means a meta query across `aw_news` (2,318), `aw_legal`, `aw_opportunity` and `aw_social`, slower, and each flag is a place for the list to drift from the News page; (3) no migration: the 69 items stay as they are; (4) News stays `aw_news` only, as the owner wants. Cost: an item that is both a News story and a mention is entered twice (a press item linking to the story), which is deliberate curation.

## Item 4: social cards link out
Code: `includes/social-posts.php` (`aw_social_card`, about line 1161).
- A social post has no page of its own; the card's one link (the name with the arrow) goes to the post on its platform (`aw_social_url`), `target="_blank"`, with the hidden text " (opens in a new tab)". The picture link on a reel is a duplicate of that link, hidden from assistive tech (`aria-hidden`, `tabindex="-1"`), so it adds no extra stop.
- On live all 32 published social posts have an `https://` URL (checked read only); none would render without a link. If a URL were ever empty, the card shows the name as plain text, not a dead link.
- **Difference from the stated rule:** `rel` is `nofollow ugc noopener`, not `noopener noreferrer`. `noopener` is there; `noreferrer` is not, so the platform receives the referrer. `social-posts.php` is left unchanged (owner rule); say if `noreferrer` should be added.
- A News card opens its own News page (query of `aw_news`, `isLink` on the title); not changed.

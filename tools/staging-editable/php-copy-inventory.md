# PHP-printed visible copy in includes/*.php and site.php (staging, 9 Dec 2026)

Scan of the current staging files, read by a script: string literals on lines that print HTML or call a translation function, that read as prose (capitals or punctuation, several words, no class names, no paths). Each row is a candidate; check it in the file before moving it. Items are handled one at a time as batch 3 entries.

Candidates: 140 lines in 12 files.

## includes/campaign-record.php (5)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 172 | </ul></div><details open class="wp-block-details aw-more aw-camp-record-more"><summary><span class="aw-more-show">Show more</span><span class="aw-more |
| 222 | <details open class="wp-block-details aw-more aw-camp-record-more aw-camp-timeline-more"><summary><span class="aw-more-show">Show more</span><span cla |
| 342 | <p><label for="aw-camp-impact">Real-world impact</label><br><select id="aw-camp-impact" name="aw_campaign_impact_state" style="width:100%"><option val |
| 347 | <p><label for="aw-camp-evidence">Impact evidence (item ID)</label><br><input type="number" id="aw-camp-evidence" name="aw_campaign_impact_evidence" va |
| 348 | <p class="description">Verified change only with evidence that the intended change happened (policy, a court decision, practice or conditions); No cha |

## includes/campaign-tools.php (51)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 278 | : what it says</strong></p> |
| 281 | <p class="aw-rule-chip-head"><strong>What it allows</strong></p><p> |
| 283 | Read the full text of  |
| 284 | <button type="button" class="aw-rule-chip-close" data-close>Close</button></dialog> |
| 352 | Add your name to send your objection. |
| 355 | Add your city to send your objection. |
| 358 | Add a working email to send your objection. |
| 361 | Add a line in your own words |
| 368 | Your letter |
| 407 | Add your name to send your objection. |
| 409 | Add your city to send your objection. |
| 411 | Add a working email to send your objection. |
| 415 | Your letter |
| 576 | Last day today |
| 600 | <p class="aw-camp-band-kicker">Latest campaign</p> |
| 602 | Objections closed on  |
| 603 | ">What happens next</a></p> |
| 619 | </ol><p class="aw-camp-band-range kit-meta-row"><span class="kit-meta-item">Opened  |
| 628 | <source media="(max-width: 767px)" srcset=" |
| 715 | " as="font" type="font/woff2" crossorigin media="(max-width: 1199px)"> |
| 719 | " as="font" type="font/woff2" crossorigin media="(max-width: 1199px)"> |
| 841 | <p><label for="aw-camp-open"><strong>Opens on</strong> (first day)</label><br><input type="date" id="aw-camp-open" name="aw_campaign_open" value=" |
| 843 | <p><label for="aw-camp-close"><strong>Closes on</strong> (last day)</label><br><input type="date" id="aw-camp-close" name="aw_campaign_close" value=" |
| 844 | <p><label for="aw-camp-override"><strong>State</strong></label><br><select id="aw-camp-override" name="aw_campaign_state_override"> |
| 854 | <p><label for="aw-camp-doc"><strong>Campaign document</strong> (Library item ID)</label><br><input type="number" id="aw-camp-doc" name="aw_campaign_do |
| 861 | <p><label for="aw-camp-partners"><strong>Partners</strong> (Directory listing IDs, comma-separated)</label><br><input type="text" id="aw-camp-partners |
| 862 | <p><label for="aw-camp-supporters"><strong>Supporters</strong> (Directory listing IDs, comma-separated; "Supported by" on the page)</label><br><input  |
| 868 | <p><label for="aw-camp-outcome"><strong>Outcome</strong> (after closing)</label><br><select id="aw-camp-outcome" name="aw_campaign_outcome"> |
| 872 | </select> <label class="screen-reader-text" for="aw-camp-asof">As of</label><input type="date" id="aw-camp-asof" name="aw_campaign_outcome_asof" value |
| 880 | <p><label for="aw-camp-min"><strong>Show the count from</strong></label> <input type="number" min="0" id="aw-camp-min" name="aw_campaign_metric_min" v |
| 881 | <p><label for="aw-camp-share-text"><strong>Share line</strong> (sent with the link)</label><input type="text" id="aw-camp-share-text" name="aw_campaig |
| 883 | <p><label for="aw-camp-short"><strong>Short link</strong></label><br><code> |
| 884 | <p><label for="aw-camp-card-title"><strong>Side card title</strong></label><input type="text" id="aw-camp-card-title" name="aw_campaign_card_title" va |
| 885 | <p><strong>Letters sent:</strong>  |
| 886 | <details><summary>How this campaign works</summary><ul style="list-style:disc;margin-left:1.2em"> |
| 890 | <li>Sections follow the Campaign Content Standard v1.0 (Notion): each is a group whose anchor is its slug (hero, context, why-it-matters, how-to-help, |
| 892 | <li>Blocks with class <code>aw-camp-open</code> show while the state is Active; <code>aw-camp-closed</code> when you set Post; <code>aw-camp-pre</code |
| 893 | <li>Preview the other state (logged in): add <code>?aw_camp_preview=closed</code> or <code>=open</code> to the page URL.</li> |
| 980 | Current campaign (shows while a campaign is open) |
| 997 | Last day |
| 999 | Current campaign |
| 1000 | What happens next |
| 1001 | Get the decision first |
| 1003 | Current campaign |
| 1004 | Take part |
| 1026 | Help for India’s animals, in one place. |
| 1027 | Helplines, vets and rescue groups near you, and the law in plain words. |
| 1028 | Find help |
| 1281 | #<span class="aw-camp-dates-when">(.*?)</span>\s*(?=<span class="aw-camp-dates-what")#s |
| 1282 | #<span class="aw-camp-dates-when">.*?</span>\s*(?=<span class="aw-camp-dates-what")#s |
| 1423 | Share this page |

## includes/campaigns.php (2)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 38 | <span class="aw-cd-num">Today</span> |
| 42 | <span class="aw-cd-unit">Took place on</span> |

## includes/home.php (19)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 109 | <source media="(max-width: 767px)" srcset=" |
| 120 | <p class="aw-camp-band-pill aw-ed-hero-chip">Decision awaited · letters still going in</p> |
| 121 | <h1 id="aw-hero-t" class="aw-camp-band-title">Labs could soon approve their own animal experiments.</h1> |
| 122 | <p class="aw-ed-hero-keyline">Draft lab animal rules 2026, G.S.R. 864(E), often called the animal testing bill</p> |
| 132 | <p class="aw-camp-band-pill">Draft rules G.S.R. 864(E) · objections closed 5 Nov 2026</p> |
| 133 | <h1 id="aw-hero-t" class="aw-camp-band-title">Object to the draft lab animal rules</h1> |
| 134 | <p>Labs could approve most animal experiments themselves. Objections closed on 5 Nov; the final rules are not out yet.</p> |
| 137 | <p class="aw-camp-band-range kit-meta-row"><span class="kit-meta-item">Opened  |
| 141 | See what happens next |
| 142 | <p class="aw-ed-hero-help">Need help for an animal now? <a href="#need-help">Find help near you</a></p> |
| 174 | <p class="aw-lab-card-chip">Decision awaited</p> |
| 177 | ">What happens next</a><a class="kit-btn kit-btn--secondary" href=" |
| 209 | <h2 id="aw-content-t">Animal welfare information and help across India</h2> |
| 210 | Directory of organisations &amp; vets |
| 211 | <p class="aw-content-actions"><a class="kit-btn kit-btn--brand kit-btn--ico-map-pin" href="#">Find help near you</a><a class="kit-btn kit-btn--seconda |
| 212 | Free to search and claim · Source-linked</p> |
| 257 | Supreme Court stray dogs case: where it stands |
| 258 | <p class="aw-sc-line">Every High Court must tell the Supreme Court what its state has done about stray dogs.</p> |
| 260 | ">Check your state</a></p> |

## includes/item-head.php (19)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 177 | Needs re-check |
| 299 | Editorial policy |
| 306 | Last updated: |
| 312 | Read the original |
| 315 | Summary written by Animal Writes. Read the original before relying on it. |
| 329 | Created by Animal Writes |
| 332 | Study: <study title> by <authors> in <journal> · Read the original ↗ |
| 359 | By Animal Writes |
| 366 | Suggest an update |
| 442 | More news |
| 443 | From the Library |
| 444 | Guides on this |
| 447 | More from the Library |
| 448 | News about this |
| 450 | Guides on this |
| 454 | More research |
| 457 | From the Library |
| 458 | Guides on this |
| 462 | More opportunities |

## includes/library-documents.php (6)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 51 | Your browser cannot show this PDF here. Use the download link below. |
| 78 | t shown here. |
| 79 | Read it on  |
| 91 | <p class="kit-print"><button type="button" class="wp-element-button" onclick="window.print()"> |
| 92 | Print this letter |
| 93 | Sign it, then post it by Speed Post. |

## includes/mobile-shell.php (1)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 23 | <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" /> |

## includes/press.php (4)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 159 | <p>The headline is the title above. Empty fields are filled from the article\ |
| 183 | </table><p><label><input type="checkbox" name="aw_press_refresh" value="1"> Refresh preview (fetch the article\ |
| 184 | <p class="description">Last fetch:  |
| 492 | " target="_blank" rel="noopener noreferrer">Open</a> |

## includes/profile.php (18)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 297 | Where they work |
| 347 | Directory listing |
| 353 | Rescue and care near you |
| 357 | Part of this campaign |
| 363 | More on their work |
| 423 | Read it |
| 424 | Archive copy |
| 436 | Checked with them. |
| 438 | Checked with them on |
| 441 | Based on public reporting. |
| 651 | Read the story |
| 652 | People who make a difference, and the law |
| 654 | People who make a difference |
| 659 | Acts and Rules |
| 660 | Court orders and judgments |
| 661 | Circulars and notices |
| 662 | Letters and templates |
| 737 | Read the story |

## includes/social-posts.php (10)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 97 | Other people\ |
| 126 | Sorry, you are not allowed to access this page. |
| 671 | " target="_blank" rel="noopener noreferrer">Open<span class="screen-reader-text"> (opens in a new tab)</span></a> |
| 690 | Social post added as pending:  |
| 692 | That post is already saved:  |
| 697 | Add a social post from its link |
| 700 | Post link |
| 702 | X, YouTube and Bluesky links fill the person, handle and date from the platform (no key). Other links are saved as they are. It is added as pending; n |
| 704 | Linked campaign |
| 1130 | What people are saying |

## includes/sponsored-blocks.php (3)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 23 | Sponsored by  |
| 40 | <aside class="aw-sponsored-item" aria-label="Sponsored" data-sponsored-type="resource" data-sponsor=" |
| 58 | <aside class="aw-sponsored-banner" aria-label="Sponsored" data-sponsored-type="banner" data-sponsor=" |

## site.php (2)

| Line | Printed text (first prose literal on the line) |
|---|---|
| 251 | Starter pages |
| 254 | Animal Writes |

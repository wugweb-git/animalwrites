## Tables: classes, counts and red flags

Counts for class a only. conflict = both sides changed, or no change marker and the rows differ. "missing, no date" = prod row absent on staging in a table with no created date: never added automatically, owner decides. Class b, c and d are not synced.

| table | class | group | prod rows | staging rows | schema | add | update | conflict | remap | skip | unchanged | staging only | post-FK remap | missing, no date | note |
|---|---|---|---:|---:|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---|
| wp_accessibility_checker | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_actionscheduler_actions | d | Action Scheduler | 10762 | 3246 | same |  |  |  |  |  |  |  |  |  | scheduled jobs would run on staging |
| wp_actionscheduler_claims | d | Action Scheduler | 88 | 72 | same |  |  |  |  |  |  |  |  |  | scheduled jobs would run on staging |
| wp_actionscheduler_groups | d | Action Scheduler | 8 | 8 | same |  |  |  |  |  |  |  |  |  | scheduled jobs would run on staging |
| wp_actionscheduler_logs | b | Action Scheduler | 29934 | 10543 | same |  |  |  |  |  |  |  |  |  | log |
| wp_aica_costs | b | AI content (aica) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | log or empty |
| wp_aica_internal_links | b | AI content (aica) | 229 | 229 | same |  |  |  |  |  |  |  |  |  | derived internal link suggestions |
| wp_aica_log | b | AI content (aica) | 1 | 1 | same |  |  |  |  |  |  |  |  |  | log or empty |
| wp_aica_seen_articles | b | AI content (aica) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | log or empty |
| wp_automatorwp_actions | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty |
| wp_automatorwp_actions_meta | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_automations | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_automations_meta | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_logs | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_logs_meta | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_triggers | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_automatorwp_triggers_meta | d | AutomatorWP | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automations can act on events; all empty today |
| wp_av_petitioner_submissions | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_aw_camp_letters | a | kits/aw_* | 8588 | 8577 | same | 11 | 0 | 0 | 0 | 0 | 8577 | 0 | 0 | 0 | personal |
| wp_aw_enrich | a | sourceweb (enrich queue) | 38345 | 37121 | same | 1224 | 1 | 0 | 0 | 519 | 36601 | 0 | 0 | 0 |  |
| wp_aw_form_raw | a | kits/aw_* | 8769 | 8686 | same | 83 | 0 | 14 | 0 | 0 | 8672 | 0 | 0 | 0 | personal |
| wp_aw_link_audit | b | kits/aw_* (link audit) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | derived: re-checked by the site |
| wp_aw_link_keywords | b | kits/aw_* | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty on both |
| wp_aw_links | b | kits/aw_* | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty on both |
| wp_aw_si_keywords | a | insightweb (keywords) | 19896 | 15686 | same | 0 | 0 | 8018 | 0 | 0 | 7668 | 0 | 0 | 4210 |  |
| wp_aw_si_kw_map | b | insightweb (derived) | 194 | 178 | same |  |  |  |  |  |  |  |  |  | derived from keywords and pages |
| wp_aw_si_kw_pages | b | insightweb (derived) | 3605 | 3268 | same |  |  |  |  |  |  |  |  |  | derived from keyword pages |
| wp_aw_si_links | a | insightweb (links) | 88 | 88 | same | 0 | 0 | 0 | 0 | 0 | 88 | 0 | 0 | 0 |  |
| wp_aw_si_obs | b | insightweb (fetched) | 385202 | 294656 | same |  |  |  |  |  |  |  |  |  | time series from API pulls |
| wp_aw_si_rising | b | insightweb (derived) | 272 | 220 | same |  |  |  |  |  |  |  |  |  | derived trend |
| wp_aw_si_scores | b | insightweb (derived) | 19896 | 15686 | same |  |  |  |  |  |  |  |  |  | derived score |
| wp_aw_si_visits | b | insightweb (fetched) | 192039 | 144023 | same |  |  |  |  |  |  |  |  |  | time series from analytics pulls |
| wp_aw_silo_items | b | kits/aw_* | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty on both |
| wp_aw_silos | b | kits/aw_* | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty on both |
| wp_aw_subscribers | a | kits/aw_* | 408 | 408 | same | 0 | 0 | 0 | 0 | 0 | 408 | 0 | 0 | 0 | personal |
| wp_aw_volunteers | a | kits/aw_* | 386 | 386 | same | 0 | 0 | 0 | 0 | 0 | 386 | 0 | 0 | 0 | personal |
| wp_cwvpb_critical_urls | b | CWV (cwvpb) | 163 | 163 | same |  |  |  |  |  |  |  |  |  | cache, regenerated |
| wp_desktop_mode_file_placements | c | desktop mode (staging only) | 3 | 3 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_desktop_mode_file_tombstones | c | desktop mode (staging only) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_desktop_mode_folder_shares | c | desktop mode (staging only) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_desktop_mode_folders | c | desktop mode (staging only) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_desktop_mode_share_user_decisions | c | desktop mode (staging only) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_desktop_mode_stored_files | c | desktop mode (staging only) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | staging-only plugin tables |
| wp_fc_campaign_emails | d | FluentCRM | 159 | 159 | same |  |  |  |  |  |  |  |  |  | outgoing email queue and history |
| wp_fc_campaign_url_metrics | d | FluentCRM | 5 | 5 | same |  |  |  |  |  |  |  |  |  | click tracking from sent mail |
| wp_fc_campaigns | d | FluentCRM | 3 | 3 | same |  |  |  |  |  |  |  |  |  | campaigns send email |
| wp_fc_funnel_metrics | d | FluentCRM | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automated email funnels |
| wp_fc_funnel_sequences | d | FluentCRM | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automated email funnels |
| wp_fc_funnel_subscribers | d | FluentCRM | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automated email funnels |
| wp_fc_funnels | d | FluentCRM | 0 | 0 | same |  |  |  |  |  |  |  |  |  | automated email funnels |
| wp_fc_lists | a | FluentCRM | 1 | 1 | same | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 |  |
| wp_fc_meta | a | FluentCRM | 22 | 22 | same | 0 | 0 | 2 | 0 | 0 | 20 | 0 | 0 | 0 |  |
| wp_fc_subscribers | a | FluentCRM | 8305 | 8257 | same | 48 | 1 | 0 | 0 | 0 | 8256 | 0 | 0 | 0 | personal; FluentCRM sending must be off on staging first |
| wp_fc_tags | a | FluentCRM | 22 | 22 | same | 0 | 0 | 0 | 0 | 0 | 22 | 0 | 0 | 0 |  |
| wp_fc_term_relations | a | FluentCRM | 3 | 3 | same | 0 | 0 | 0 | 0 | 0 | 3 | 0 | 0 | 0 |  |
| wp_fc_terms | b | FluentCRM | 1 | 1 | same |  |  |  |  |  |  |  |  |  | empty |
| wp_fc_url_stores | a | FluentCRM | 3 | 3 | same | 0 | 0 | 0 | 0 | 0 | 3 | 0 | 0 | 0 |  |
| wp_ff_scheduled_actions | d | forms (FluentForms) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | scheduled form actions (notifications, feeds) |
| wp_fluentform_form_analytics | b | forms (FluentForms) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | analytics, empty |
| wp_fluentform_forms | a | forms (FluentForms) | 8 | 8 | same | 0 | 0 | 0 | 0 | 2 | 6 | 0 | 0 | 0 |  |
| wp_fluentform_logs | b | forms (FluentForms) | 8606 | 8528 | same |  |  |  |  |  |  |  |  |  | log |
| wp_fluentform_submissions | a | forms (FluentForms) | 8475 | 8407 | same | 68 | 0 | 0 | 0 | 8 | 8399 | 0 | 0 | 0 | personal |
| wp_fsmpt_email_logs | b | mail logs | 1 | 1 | same |  |  |  |  |  |  |  |  |  | mail log, empty or old |
| wp_fwcsm_uploads | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_ilj_linkindex | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_jetpack_sync_queue | b | Jetpack | 0 | - | only on prod |  |  |  |  |  |  |  |  |  | sync queue, prod only |
| wp_litespeed_crawler | b | LiteSpeed | 11117 | 11117 | same |  |  |  |  |  |  |  |  |  | cache and crawl state |
| wp_litespeed_crawler_blacklist | b | LiteSpeed | 121 | 11 | same |  |  |  |  |  |  |  |  |  | cache and crawl state |
| wp_litespeed_url | b | LiteSpeed | 0 | 0 | same |  |  |  |  |  |  |  |  |  | cache and crawl state |
| wp_litespeed_url_file | b | LiteSpeed | 0 | 0 | same |  |  |  |  |  |  |  |  |  | cache and crawl state |
| wp_mailweb_queue | d | mailweb | 74 | 171 | same |  |  |  |  |  |  |  |  |  | outgoing mail queue |
| wp_openstation_presence | b | live presence | 1 | 1 | same |  |  |  |  |  |  |  |  |  | session presence |
| wp_pc_commentmeta | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_comments | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_links | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_mailweb_queue | d | staging: pc_* copy | 0 | 0 | same |  |  |  |  |  |  |  |  |  | outgoing mail queue copy |
| wp_pc_options | c | staging: pc_* (copy of core tables) | 108 | 108 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_postmeta | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_posts | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_term_relationships | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_term_taxonomy | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_termmeta | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_terms | c | staging: pc_* (copy of core tables) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_usermeta | c | staging: pc_* (copy of core tables) | 16 | 16 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_pc_users | c | staging: pc_* (copy of core tables) | 1 | 1 | same |  |  |  |  |  |  |  |  |  | a second set of WordPress core tables; unknown purpose |
| wp_rank_math_404_logs | b | rankweb / Rank Math | 2387 | 1405 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_analytics_gsc | b | rankweb / Rank Math | 26548 | 16778 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_analytics_inspections | b | rankweb / Rank Math | 823 | 793 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_analytics_objects | b | rankweb / Rank Math | 6584 | 6583 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_internal_links | b | rankweb / Rank Math | 1445 | 1379 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_internal_meta | b | rankweb / Rank Math | 9081 | 8438 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_rank_math_redirections | a | rankweb / Rank Math | 5533 | 5453 | same | 80 | 0 | 0 | 0 | 293 | 5160 | 0 | 0 | 0 |  |
| wp_rank_math_redirections_cache | b | rankweb / Rank Math | 6209 | 5301 | same |  |  |  |  |  |  |  |  |  | log or fetched from Google / derived |
| wp_simple_history | b | Simple History | 13032 | 35527 | same |  |  |  |  |  |  |  |  |  | activity log |
| wp_simple_history_contexts | b | Simple History | 473090 | 1370387 | same |  |  |  |  |  |  |  |  |  | activity log |
| wp_wpbdp_form_fields | b | directoryweb (legacy wpbdp) | 10 | 10 | same |  |  |  |  |  |  |  |  |  | legacy directory plugin; config only |
| wp_wpbdp_listings | b | directoryweb (legacy wpbdp) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | legacy directory plugin; config only |
| wp_wpbdp_logs | b | directoryweb (legacy wpbdp) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | legacy directory plugin; config only |
| wp_wpbdp_payments | b | directoryweb (legacy wpbdp) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | legacy directory plugin; config only |
| wp_wpbdp_plans | b | directoryweb (legacy wpbdp) | 2 | 2 | same |  |  |  |  |  |  |  |  |  | legacy directory plugin; config only |
| wp_wpdm_social_shares | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_wpdm_visitors | b | misc plugins | 0 | 0 | same |  |  |  |  |  |  |  |  |  | empty or cache |
| wp_wpil_ai_batch_log | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_completed_batch_log | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_embedding_calculation_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_embedding_calculation_data_v2 | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_embedding_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_embedding_phrase_calculation_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_embedding_phrase_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_error_log | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_keyword_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_linking | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_post_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_processed_sentences | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_product_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_suggested_anchors | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_system_error_log | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_ai_token_use_data | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_broken_links | b | Link Whisper (wpil) | 1 | 1 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_click_data | b | Link Whisper (wpil) | 2878 | 2878 | same |  |  |  |  |  |  |  |  |  | click log and derived keyword and link reports |
| wp_wpil_ignore_links | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_link_mapping | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_relation_mapping | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_report_links | b | Link Whisper (wpil) | 879 | 879 | same |  |  |  |  |  |  |  |  |  | click log and derived keyword and link reports |
| wp_wpil_sitemaps | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_snoozed_links | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_target_keyword_data | b | Link Whisper (wpil) | 6665 | 6665 | same |  |  |  |  |  |  |  |  |  | click log and derived keyword and link reports |
| wp_wpil_telemetry_log | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpil_tracked_link_ids | b | Link Whisper (wpil) | 0 | 0 | same |  |  |  |  |  |  |  |  |  | AI and link cache, mostly empty |
| wp_wpmailsmtp_debug_events | b | mail logs | 0 | 0 | same |  |  |  |  |  |  |  |  |  | mail log, empty or old |
| wp_wpmailsmtp_tasks_meta | b | mail logs | 0 | 0 | same |  |  |  |  |  |  |  |  |  | mail log, empty or old |
| wp_bit_social_accounts | d | Bit Social (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | publishes to social networks; holds account tokens |
| wp_bit_social_custom_apps | d | Bit Social (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | publishes to social networks; holds account tokens |
| wp_bit_social_logs | b | Bit Social (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | log |
| wp_bit_social_schedules | d | Bit Social (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | publishes to social networks; holds account tokens |
| wp_hostinger_reach_carts | d | Hostinger Reach (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | email marketing contacts and forms |
| wp_hostinger_reach_contact_lists | d | Hostinger Reach (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | email marketing contacts and forms |
| wp_hostinger_reach_forms | d | Hostinger Reach (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | email marketing contacts and forms |
| wp_insightweb_keywords | c | insightweb (staging only) | - | 16836 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_kw_map | c | insightweb (staging only) | - | 178 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_kw_pages | c | insightweb (staging only) | - | 3351 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_links | c | insightweb (staging only) | - | 88 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_obs | c | insightweb (staging only) | - | 317048 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rec_attempts | c | insightweb (staging only) | - | 1 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rec_history | c | insightweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rec_issues | c | insightweb (staging only) | - | 200 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rec_links | c | insightweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rec_observations | c | insightweb (staging only) | - | 200 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_rising | c | insightweb (staging only) | - | 244 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_scores | c | insightweb (staging only) | - | 16836 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_insightweb_visits | c | insightweb (staging only) | - | 170554 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* |
| wp_pc_aw_camp_letters | c | staging only: pc_* | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copies of aw_* tables |
| wp_pc_aw_form_raw | c | staging only: pc_* | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copies of aw_* tables |
| wp_presence | b | live presence | - | 2 | only on staging |  |  |  |  |  |  |  |  |  | session presence |
| wp_prodsync_keywords | c | prodsync (staging only) | - | 16836 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_kw_map | c | prodsync (staging only) | - | 178 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_kw_pages | c | prodsync (staging only) | - | 3351 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_links | c | prodsync (staging only) | - | 88 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_obs | c | prodsync (staging only) | - | 317048 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_rising | c | prodsync (staging only) | - | 244 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_scores | c | prodsync (staging only) | - | 16836 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_prodsync_visits | c | prodsync (staging only) | - | 170518 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_si_* (a third name) |
| wp_rankweb_404_log | c | rankweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_link_audit | c | rankweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_link_keywords | c | rankweb (staging only) | - | 8 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_links | c | rankweb (staging only) | - | 349 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_redirects | c | rankweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_silo_items | c | rankweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_rankweb_silos | c | rankweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows |
| wp_sourceweb_enrich | c | sourceweb (staging only) | - | 37121 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_enrich |
| wp_sourceweb_keywords | c | sourceweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_enrich |
| wp_sourceweb_kw_map | c | sourceweb (staging only) | - | 0 | only on staging |  |  |  |  |  |  |  |  |  | staging-only renamed copy of aw_enrich |
| wp_fc_subscriber_meta | a | FluentCRM | 118581 | 118337 | same | 244 | 0 | 5 | 0 | 0 | 118332 | 0 | 0 | 0 | personal |
| wp_fc_subscriber_notes | a | FluentCRM | 161 | 142 | same | 18 | 0 | 0 | 0 | 1 | 142 | 0 | 0 | 0 | personal |
| wp_fc_subscriber_pivot | a | FluentCRM | 36578 | 36447 | same | 131 | 0 | 0 | 0 | 0 | 36447 | 0 | 0 | 0 | personal |
| wp_fluentform_entry_details | a | forms (FluentForms) | 229891 | 228516 | same | 1375 | 0 | 0 | 0 | 0 | 228516 | 0 | 0 | 0 | personal |
| wp_fluentform_form_meta | a | forms (FluentForms) | 60 | 60 | same | 0 | 0 | 0 | 0 | 0 | 60 | 0 | 0 | 0 |  |
| wp_fluentform_submission_meta | a | forms (FluentForms) | 16955 | 16821 | same | 134 | 0 | 2 | 0 | 0 | 16819 | 0 | 0 | 0 | personal |

## Red flags (tables)

- wp_actionscheduler_actions (Action Scheduler): scheduled jobs would run on staging - OUTBOUND, staging must stay silent; not synced
- wp_actionscheduler_claims (Action Scheduler): scheduled jobs would run on staging - OUTBOUND, staging must stay silent; not synced
- wp_actionscheduler_groups (Action Scheduler): scheduled jobs would run on staging - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_actions_meta (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_automations (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_automations_meta (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_logs (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_logs_meta (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_triggers (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_automatorwp_triggers_meta (AutomatorWP): automations can act on events; all empty today - OUTBOUND, staging must stay silent; not synced
- wp_desktop_mode_file_placements (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_desktop_mode_file_tombstones (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_desktop_mode_folder_shares (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_desktop_mode_folders (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_desktop_mode_share_user_decisions (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_desktop_mode_stored_files (desktop mode (staging only)): staging-only plugin tables - not synced
- wp_fc_campaign_emails (FluentCRM): outgoing email queue and history - OUTBOUND, staging must stay silent; not synced
- wp_fc_campaign_url_metrics (FluentCRM): click tracking from sent mail - OUTBOUND, staging must stay silent; not synced
- wp_fc_campaigns (FluentCRM): campaigns send email - OUTBOUND, staging must stay silent; not synced
- wp_fc_funnel_metrics (FluentCRM): automated email funnels - OUTBOUND, staging must stay silent; not synced
- wp_fc_funnel_sequences (FluentCRM): automated email funnels - OUTBOUND, staging must stay silent; not synced
- wp_fc_funnel_subscribers (FluentCRM): automated email funnels - OUTBOUND, staging must stay silent; not synced
- wp_fc_funnels (FluentCRM): automated email funnels - OUTBOUND, staging must stay silent; not synced
- wp_ff_scheduled_actions (forms (FluentForms)): scheduled form actions (notifications, feeds) - OUTBOUND, staging must stay silent; not synced
- wp_mailweb_queue (mailweb): outgoing mail queue - OUTBOUND, staging must stay silent; not synced
- wp_pc_commentmeta (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_comments (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_links (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_mailweb_queue (staging: pc_* copy): outgoing mail queue copy - OUTBOUND, staging must stay silent; not synced
- wp_pc_options (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_postmeta (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_posts (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_term_relationships (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_term_taxonomy (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_termmeta (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_terms (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_usermeta (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_pc_users (staging: pc_* (copy of core tables)): a second set of WordPress core tables; unknown purpose - not synced
- wp_bit_social_accounts (Bit Social (staging only)): publishes to social networks; holds account tokens - OUTBOUND, staging must stay silent; not synced
- wp_bit_social_custom_apps (Bit Social (staging only)): publishes to social networks; holds account tokens - OUTBOUND, staging must stay silent; not synced
- wp_bit_social_schedules (Bit Social (staging only)): publishes to social networks; holds account tokens - OUTBOUND, staging must stay silent; not synced
- wp_hostinger_reach_carts (Hostinger Reach (staging only)): email marketing contacts and forms - OUTBOUND, staging must stay silent; not synced
- wp_hostinger_reach_contact_lists (Hostinger Reach (staging only)): email marketing contacts and forms - OUTBOUND, staging must stay silent; not synced
- wp_hostinger_reach_forms (Hostinger Reach (staging only)): email marketing contacts and forms - OUTBOUND, staging must stay silent; not synced
- wp_insightweb_keywords (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_kw_map (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_kw_pages (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_links (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_obs (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rec_attempts (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rec_history (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rec_issues (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rec_links (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rec_observations (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_rising (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_scores (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_insightweb_visits (insightweb (staging only)): staging-only renamed copy of aw_si_* - not synced
- wp_pc_aw_camp_letters (staging only: pc_*): staging-only copies of aw_* tables - not synced
- wp_pc_aw_form_raw (staging only: pc_*): staging-only copies of aw_* tables - not synced
- wp_prodsync_keywords (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_kw_map (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_kw_pages (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_links (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_obs (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_rising (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_scores (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_prodsync_visits (prodsync (staging only)): staging-only renamed copy of aw_si_* (a third name) - not synced
- wp_rankweb_404_log (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_link_audit (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_link_keywords (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_links (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_redirects (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_silo_items (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_rankweb_silos (rankweb (staging only)): staging-only copy; prod keeps rank_math_redirections; rankweb_redirects has 0 rows - not synced
- wp_sourceweb_enrich (sourceweb (staging only)): staging-only renamed copy of aw_enrich - not synced
- wp_sourceweb_keywords (sourceweb (staging only)): staging-only renamed copy of aw_enrich - not synced
- wp_sourceweb_kw_map (sourceweb (staging only)): staging-only renamed copy of aw_enrich - not synced
- Options: 7 secret-looking keys only on prod, 5 differ, 3 only on staging: never synced, names listed separately (values never printed).

## Personal data counts (prod / staging rows)

- wp_aw_camp_letters: prod 8588, staging 8577
- wp_aw_form_raw: prod 8769, staging 8686
- wp_aw_subscribers: prod 408, staging 408
- wp_aw_volunteers: prod 386, staging 386
- wp_fc_subscribers: prod 8305, staging 8257
- wp_fluentform_submissions: prod 8475, staging 8407
- wp_fc_subscriber_meta: prod 118581, staging 118337
- wp_fc_subscriber_notes: prod 161, staging 142
- wp_fc_subscriber_pivot: prod 36578, staging 36447
- wp_fluentform_entry_details: prod 229891, staging 228516
- wp_fluentform_submission_meta: prod 16955, staging 16821

## Options (wp_options, non-transient; names only, values never printed)

- Identical on both: 1005. Never synced by rule (siteurl, home, cron, rewrite, roles, mail and guard settings, transients, sessions, and similar): 37.
- Proposed for sync, only on prod (add): 2 — fluentform_transactions_indexes_added, aw_sourcing_push_autoapprove
- Proposed for sync, only on staging (kept): 15 — kits_tidy_menus, kits_daily_event, kits_form_raw_capture, sourceweb_relevance, sourceweb_enrich_hosts, insightweb_rising_since, directoryweb_fields, directoryweb_listing_types, directoryweb_form_mappings, directoryweb_ff_forms, rankweb_seo_settings, insightweb_gsc_coverage, sourceweb_enrich_live_cap, sourceweb_source_site_meta, rank_math_console_connection_error
- Config candidates, differs (conflict: options have no change marker): 9 — rank_math_known_post_types, rank_math_analytics_all_services, kits_spot_map, aw_cl_ref, aw_source_site_meta, aw_deployed_head, aw_seo_settings, kits_by_wugweb, rank_math_notifications
- Operational state (logs, queues, watchdogs, caches, counters, sync markers): NOT synced, listed for the owner: 465 names, litespeed.conf._version, litespeed.conf.cache, litespeed.conf.cache-priv, litespeed.conf.cache-commenter, litespeed.conf.cache-rest, litespeed.conf.cache-page_login, litespeed.conf.cache-mobile, litespeed.conf.cache-mobile_rules, litespeed.conf.cache-browser, litespeed.conf.cache-exc_useragents, litespeed.conf.cache-exc_cookies, litespeed.conf.cache-exc_qs, litespeed.conf.cache-exc_cat, litespeed.conf.cache-exc_tag, litespeed.conf.cache-force_uri, litespeed.conf.cache-force_pub_uri, litespeed.conf.cache-priv_uri, litespeed.conf.cache-exc, litespeed.conf.cache-exc_roles, litespeed.conf.cache-drop_qs, litespeed.conf.cache-ttl_pub, litespeed.conf.cache-ttl_priv, litespeed.conf.cache-ttl_frontpage, litespeed.conf.cache-ttl_feed, litespeed.conf.cache-ttl_rest, litespeed.conf.cache-ttl_browser, litespeed.conf.cache-ttl_status, litespeed.conf.cache-login_cookie, litespeed.conf.cache-ajax_ttl, litespeed.conf.cache-vary_cookies, litespeed.conf.cache-vary_group, litespeed.conf.esi-cache_admbar, litespeed.conf.esi-cache_commform, litespeed.conf.object-db_id, litespeed.conf.discuss-avatar_cache, litespeed.conf.discuss-avatar_cache_ttl, litespeed.conf.crawler, litespeed.conf.crawler-crawl_interval, litespeed.conf.crawler-load_limit, litespeed.conf.crawler-sitemap, litespeed.conf.crawler-roles, litespeed.conf.crawler-cookies, litespeed.conf.misc-heartbeat_front, litespeed.conf.misc-heartbeat_front_ttl, litespeed.conf.misc-heartbeat_back, litespeed.conf.misc-heartbeat_back_ttl, litespeed.conf.misc-heartbeat_editor, litespeed.conf.misc-heartbeat_editor_ttl, litespeed.cloud._summary, litespeed.optimize.timestamp_purge_css, aw_source_type_children, aw_opportunity_type_children, aw_city_children, aw_htaccess_version, aw_media_restore_version, aw_home_backup, aw_publishers, aw_slugs_clean_log, litespeed.gui._summary, aw_volunteers_db, ...

## Secret-looking option names (NEVER synced; for the owner; values redacted)

- Only on prod: rankmath_google_api_failed_attempts_data, jetpack_secrets, jetpack_private_options, jetpack_boost_cloud_css_plan_baseline, jetpack_sync_settings_wpcom_rest_api_enabled, jetpack_plugin_api_action_links, rankmath_google_api_reconnect
- Differ between sites: recovery_keys, rank_math_connect_data, aw_si_live_token, insightweb_keys, rank_math_google_oauth_tokens
- Only on staging: bit_social_secret_key, insightweb_live_token, sourceweb_ai_keys

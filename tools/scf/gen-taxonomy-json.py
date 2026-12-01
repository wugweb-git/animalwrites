#!/usr/bin/env python3
"""Write the SCF Local JSON (taxonomy_<key>.json) for each taxonomy, copying the register_taxonomy() arguments.
Run from the repo root: python3 tools/scf/gen-taxonomy-json.py
Every SCF setting is written (General, Labels, Visibility, URLs, Permissions, REST API, advanced), not only the ones
the code sets; unset ones carry WordPress's own default so the registered taxonomy does not change."""
import json, os

NEWS = ['aw_news', 'aw_legal', 'aw_opportunity', 'aw_press', 'post']
STD_CAPS = {'manage_terms': 'manage_categories', 'edit_terms': 'manage_categories',
            'delete_terms': 'manage_categories', 'assign_terms': 'edit_posts'}

def labels(sing, plur, hier, **given):
    s, p, ls, lp = sing, plur, sing.lower(), plur.lower()
    out = {
        'name': p, 'singular_name': s, 'menu_name': p,
        'all_items': 'All ' + lp, 'edit_item': 'Edit ' + ls, 'view_item': 'View ' + ls,
        'update_item': 'Update ' + ls, 'add_new_item': 'Add ' + ls, 'new_item_name': 'New ' + ls + ' name',
        'parent_item': 'Parent ' + ls if hier else '', 'parent_item_colon': 'Parent ' + ls + ':' if hier else '',
        'search_items': 'Search ' + lp, 'most_used': 'Most used', 'not_found': 'No ' + lp,
        'no_terms': 'No ' + lp, 'filter_by_item': 'Filter by ' + ls,
        'items_list_navigation': p + ' list navigation', 'items_list': p + ' list',
        'back_to_items': '← Go to ' + lp, 'item_link': s + ' link', 'item_link_description': 'A link to ' + ('an ' if ls[0] in 'aeiou' else 'a ') + ls + '.',
        'name_field_description': 'The name is how it appears on your site.',
        'slug_field_description': 'The slug is the URL-friendly version of the name.',
        'parent_field_description': 'Assign a parent term to create a hierarchy.' if hier else '',
        'desc_field_description': 'The description is not prominent by default; some themes may show it.',
        'separate_items_with_commas': '', 'add_or_remove_items': '', 'choose_from_most_used': '',
    }
    out.update(given)
    return out

def tax(key, sing, plur, types, hier, desc, public=False, ui=True, rest=True, rest_base=None, caps=None, given=None, menu=None):
    return {
        'key': 'taxonomy_' + key, 'title': plur, 'menu_order': 0, 'active': True, 'taxonomy': key,
        'object_type': types, 'advanced_configuration': True,
        'import_date': '2026-12-01 00:00:00',
        'labels': labels(sing, plur, hier, **(given or {})),
        'description': desc,
        'capabilities': caps or STD_CAPS,
        'public': public, 'publicly_queryable': public, 'hierarchical': hier,
        'show_ui': ui, 'show_in_menu': ui if menu is None else menu, 'show_in_nav_menus': False, 'show_in_rest': rest,
        'rest_base': rest_base or key, 'rest_namespace': 'wp/v2', 'rest_controller_class': 'WP_REST_Terms_Controller',
        'show_tagcloud': False, 'show_in_quick_edit': ui, 'show_admin_column': ui,
        'rewrite': {'permalink_rewrite': 'no_permalink', 'with_front': '1', 'rewrite_hierarchical': '0'},
        'query_var': 'none', 'query_var_name': '',
        'default_term': {'default_term_enabled': '0', 'default_term_name': '', 'default_term_slug': '', 'default_term_description': ''},
        'sort': '0', 'meta_box': 'default', 'meta_box_cb': '', 'meta_box_sanitize_cb': '',
        'modified': 1796083200,
    }

ADMIN_CAPS = {'manage_terms': 'manage_options', 'edit_terms': 'manage_options', 'delete_terms': 'manage_options', 'assign_terms': 'upload_files'}
PW_CAPS = {'manage_terms': 'manage_options', 'edit_terms': 'manage_options', 'delete_terms': 'manage_options', 'assign_terms': 'edit_planweb_entries'}
FILES = {
 'plugins/kits-core/acf-json': [
  tax('kits_media_type', 'Media type', 'Media types', ['attachment'], False, 'The kind of file, from its extension: image, vector, icon, video, audio, document, archive. Admin only: never shown on the site.', rest=False, caps=ADMIN_CAPS, menu=False),
  tax('kits_media_group', 'Media usage', 'Media usage', ['attachment'], False, 'What a file is used for: a page, a resource, an opportunity, a profile, a share image, a document or a logo.', rest_base='media-groups'),
  tax('kits_campaign_link', 'Linked campaign', 'Linked campaigns', ['aw_news', 'aw_legal', 'post', 'aw_press', 'aw_opportunity', 'aw_campaign', 'aw_social'], False, 'Which campaign an item belongs to. Not a tag: no public page.'),
  tax('kits_content_type', 'Content type', 'Content types', NEWS + ['page'], True, 'What kind of item it is: news, press, legal order, guide, job. Not a tag.'),
  tax('kits_source', 'Source', 'Sources', NEWS, False, 'The publisher or organisation an item came from.'),
  tax('kits_animal', 'Animal', 'Animals', ['aw_listing', 'directoryweb_listing'] + NEWS, False, 'Which animals an item is about. One list for the Directory and content.'),
 ],
 'plugins/directoryweb/acf-json': [
  tax('kits_place', 'Place', 'Places', NEWS, True, 'The state or district an item is about.'),
 ],
 'plugins/planweb/acf-json': [
  tax('kits_plan_type', 'Type', 'Types', ['planweb_entry'], False, 'What kind of calendar entry it is. Fixed values.', ui=False, caps=PW_CAPS, rest_base='planweb_type'),
  tax('kits_plan_channel', 'Channel', 'Channels', ['planweb_entry'], False, 'Where a calendar entry goes. Fixed values.', ui=False, caps=PW_CAPS, rest_base='planweb_channel'),
  tax('kits_plan_owner', 'Owner', 'Owners', ['planweb_entry'], False, 'Who looks after a calendar entry. Fixed values.', ui=False, caps=PW_CAPS, rest_base='planweb_owner'),
 ],
}
for d, items in FILES.items():
    os.makedirs(d, exist_ok=True)
    for t in items:
        with open(os.path.join(d, 'taxonomy_%s.json' % t['taxonomy']), 'w') as f:
            json.dump(t, f, indent=4, ensure_ascii=False)
            f.write('\n')
        print(d, t['taxonomy'])

# ---- post types (Stage 2, private types first): aw_press and aw_social, owned by the theme's site layer ----
def ptlabels(s, p, **given):
    ls, lp = s.lower(), p.lower()
    out = {'name': p, 'singular_name': s, 'menu_name': p, 'all_items': 'All ' + lp, 'add_new': 'Add ' + ls, 'add_new_item': 'Add ' + ls,
           'edit_item': 'Edit ' + ls, 'new_item': 'New ' + ls, 'view_item': 'View ' + ls, 'view_items': 'View ' + lp,
           'search_items': 'Search ' + lp, 'not_found': 'No ' + lp + ' found.', 'not_found_in_trash': 'No ' + lp + ' in Trash.',
           'parent_item_colon': '', 'archives': s + ' archives', 'attributes': s + ' attributes',
           'featured_image': 'Featured image', 'set_featured_image': 'Set featured image', 'remove_featured_image': 'Remove featured image',
           'use_featured_image': 'Use as featured image', 'insert_into_item': 'Insert into ' + ls, 'uploaded_to_this_item': 'Uploaded to this ' + ls,
           'filter_items_list': 'Filter ' + lp + ' list', 'filter_by_date': 'Filter ' + lp + ' by date',
           'items_list_navigation': p + ' list navigation', 'items_list': p + ' list',
           'item_published': s + ' published.', 'item_published_privately': s + ' published privately.',
           'item_reverted_to_draft': s + ' reverted to draft.', 'item_scheduled': s + ' scheduled.', 'item_updated': s + ' updated.',
           'item_link': s + ' link', 'item_link_description': 'A link to a ' + ls + '.'}
    out.update(given)
    return out

def posttype(key, s, p, desc, supports, taxes, menu, rest, given=None, active=True, icon=None, public=False, queryable=False):
    return {
        'key': 'post_type_' + key, 'title': p, 'menu_order': 0, 'active': active, 'post_type': key, 'advanced_configuration': True,
        'import_date': '2026-12-01 00:00:00', 'labels': ptlabels(s, p, **(given or {})), 'description': desc,
        'public': public, 'hierarchical': False, 'exclude_from_search': not public, 'publicly_queryable': queryable,
        'show_ui': True, 'show_in_menu': True if menu is True else True, 'admin_menu_parent': '' if menu is True else menu,
        'show_in_admin_bar': True if key == 'aw_press' else False, 'show_in_nav_menus': False,
        'show_in_rest': rest, 'rest_base': '', 'rest_namespace': 'wp/v2', 'rest_controller_class': 'WP_REST_Posts_Controller',
        'menu_position': '', 'menu_icon': {'type': 'dashicons', 'value': icon} if icon else '',
        'rename_capabilities': False, 'singular_capability_name': 'post', 'plural_capability_name': 'posts',
        'supports': supports, 'taxonomies': taxes, 'has_archive': False, 'has_archive_slug': '',
        'rewrite': {'permalink_rewrite': 'no_permalink' if key == 'aw_social' else 'post_type_key', 'with_front': '1', 'feeds': '0', 'pages': '1'},
        'query_var': 'none' if key == 'aw_social' else 'post_type_key', 'query_var_name': '',
        'can_export': True, 'delete_with_user': False, 'register_meta_box_cb': '', 'enter_title_here': '', 'modified': 1796083200,
    }

PT = [
 posttype('aw_press', 'Press item', 'Press coverage', '', ['title', 'thumbnail'], ['post_tag'], True, False,
          given={'all_items': 'All coverage', 'add_new': 'Add coverage', 'add_new_item': 'Add coverage', 'edit_item': 'Edit press item'}, icon='dashicons-megaphone'),
 # aw_social is registered by the theme only while the Social posts module is on (aw_social_on()); active false keeps the
 # definition in git without registering the type when the module is off. Switch it on in SCF when the module is retired.
 posttype('aw_social', 'Social post', 'Social posts', "Other people's public posts about a campaign or an item. Shown only inside linked pages.", ['title'], ['kits_campaign_link'],
          'edit.php?post_type=aw_news', False, active=False,
          given={'all_items': 'Social posts', 'add_new': 'Add social post', 'add_new_item': 'Add social post', 'not_found': 'No social posts found.'}),
]
d = 'themes/kits-by-wugweb/assets/site/acf-json'
os.makedirs(d, exist_ok=True)
for t in PT:
    with open(os.path.join(d, 'post_type_%s.json' % t['post_type']), 'w') as f:
        json.dump(t, f, indent=4, ensure_ascii=False); f.write('\n')
    print(d, t['post_type'])

# ---- the seven Kits preset types: named, empty (no taxonomies, no fields), INACTIVE, so SCF registers nothing ----
def preset(key, s, p, slug, icon, desc, archive=True, card=False):
    ls, lp = s.lower(), p.lower()
    t = posttype(key, s, p, desc, ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'], [], True, True,
                 given={'add_new': 'Add ' + ls, 'add_new_item': 'Add ' + ls, 'not_found': 'No %s found.' % lp,
                        'not_found_in_trash': 'No %s found in the Trash.' % lp}, active=False, icon=icon, public=True, queryable=True)
    t.update({'show_in_admin_bar': True, 'show_in_nav_menus': not card, 'exclude_from_search': card, 'has_archive': archive,
              'menu_icon': {'type': 'dashicons', 'value': icon},
              'rewrite': {'permalink_rewrite': 'custom_permalink', 'slug': slug, 'with_front': '0', 'feeds': '0', 'pages': '1'},
              'query_var': 'post_type_key'})
    t['labels'].pop('template_name', None)
    return t

PRESETS = [
 preset('kits_case_study', 'Case study', 'Case studies', 'case-studies', 'dashicons-analytics', 'Case studies: the problem, the approach, the outcome and the figures.'),
 preset('kits_event', 'Event', 'Events', 'events', 'dashicons-calendar-alt', 'Events: start, end, place and an online address.'),
 preset('kits_infographic', 'Infographic', 'Infographics', 'infographics', 'dashicons-chart-pie', 'Infographics, each with a long text description for people who cannot see the picture, its source and a link to the data.'),
 preset('kits_person', 'Person', 'People', 'people', 'dashicons-groups', 'Team members and contributors: role, photo and public profile links. No private details.'),
 preset('kits_portfolio', 'Portfolio item', 'Portfolio', 'portfolio', 'dashicons-portfolio', 'Work the site shows: client, year, role and a link.'),
 preset('kits_testimonial', 'Testimonial', 'Testimonials', 'testimonials', 'dashicons-format-quote', 'Quotes from people, each shown only after the date of their consent is filled in.'),
]
for t in PRESETS:
    with open(os.path.join('plugins/kits-core/acf-json', 'post_type_%s.json' % t['post_type']), 'w') as f:
        json.dump(t, f, indent=4, ensure_ascii=False); f.write('\n')
    print('plugins/kits-core/acf-json', t['post_type'], 'inactive')

# ---- the content post types, written from the live register_post_type() arguments (aw_content_type_args() and
# aw_content_type_labels() in the theme's content/content-types.php), not exported from a build. Labels the code does not set are
# left empty so WordPress keeps its own default, as it does now. has_archive is the code's value; the hubs filter (priority 20)
# still turns it off, exactly as it does for a type registered in code. ----
def live_type(key, s, p, slug, supports, icon, rewrite_slug=None):
    ls, lp = s.lower(), p.lower()
    t = posttype(key, s, p, '', supports, ['category', 'post_tag'], True, True, icon=icon, public=True, queryable=True)
    keep = {'name': p, 'singular_name': s, 'menu_name': p, 'name_admin_bar': s, 'all_items': 'All ' + p, 'add_new': 'Add New',
            'add_new_item': 'Add ' + s, 'edit_item': 'Edit ' + s, 'new_item': 'New ' + s, 'view_item': 'View ' + s, 'view_items': 'View ' + p,
            'search_items': 'Search ' + p, 'not_found': 'No %s found.' % lp, 'not_found_in_trash': 'No %s found in Trash.' % lp,
            'archives': s + ' archives', 'attributes': s + ' attributes', 'insert_into_item': 'Insert into ' + ls,
            'uploaded_to_this_item': 'Uploaded to this ' + ls, 'filter_items_list': 'Filter %s list' % lp,
            'items_list_navigation': p + ' list navigation', 'items_list': p + ' list', 'item_published': s + ' published.', 'item_updated': s + ' updated.'}
    t['labels'] = {k: keep.get(k, '') for k in t['labels']}
    t['labels'].update(keep)
    t.update({'show_in_admin_bar': True, 'show_in_nav_menus': True, 'show_in_rest': True, 'has_archive': True, 'has_archive_slug': slug,
              'rewrite': {'permalink_rewrite': 'custom_permalink', 'slug': rewrite_slug or slug, 'with_front': '0', 'feeds': '1', 'pages': '1'},
              'query_var': 'post_type_key', 'menu_icon': {'type': 'dashicons', 'value': icon}, 'modified': 1796084100})
    return t

LIVE = [
 ('themes/kits-by-wugweb/assets/site/acf-json', live_type('aw_news', 'News item', 'News', 'news', ['title', 'excerpt', 'thumbnail', 'custom-fields', 'revisions'], 'dashicons-media-text')),
 ('themes/kits-by-wugweb/assets/site/acf-json', live_type('aw_legal', 'Library item', 'Library', 'library', ['title', 'editor', 'excerpt', 'custom-fields', 'revisions'], 'dashicons-bank')),
 ('themes/kits-by-wugweb/assets/site/acf-json', live_type('aw_campaign', 'Campaign', 'Campaign Hub', 'campaigns', ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions'], 'dashicons-flag')),
 ('themes/kits-by-wugweb/assets/site/acf-json', live_type('aw_opportunity', 'Opportunity', 'Opportunities', 'opportunities', ['title', 'editor', 'excerpt', 'custom-fields', 'revisions'], 'dashicons-businessperson')),
 ('plugins/directoryweb/acf-json', live_type('aw_listing', 'Listing', 'Directory', 'directory', ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions'], 'dashicons-location', rewrite_slug='directory/org')),
]
for d, t in LIVE:
    with open(os.path.join(d, 'post_type_%s.json' % t['post_type']), 'w') as f:
        json.dump(t, f, indent=4, ensure_ascii=False); f.write('\n')
    print(d, t['post_type'], 'live args')

# ---- types already live in code: only the labels the code sets are written, so the registered type is the same ----
def only_labels(path, keep):
    t = json.load(open(path))
    t['labels'] = {k: (t['labels'].get(k, '') if k in keep else '') for k in t['labels']}
    json.dump(t, open(path, 'w'), indent=4, ensure_ascii=False); open(path, 'a').write('\n')

only_labels('themes/kits-by-wugweb/assets/site/acf-json/post_type_aw_press.json',
            {'name', 'singular_name', 'all_items', 'add_new', 'add_new_item', 'edit_item', 'menu_name'})
only_labels('plugins/planweb/acf-json/post_type_planweb_entry.json', {'name', 'singular_name'})

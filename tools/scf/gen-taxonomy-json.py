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

def tax(key, sing, plur, types, hier, desc, public=False, ui=True, rest=True, rest_base=None, caps=None, given=None):
    return {
        'key': 'taxonomy_' + key, 'title': plur, 'menu_order': 0, 'active': True, 'taxonomy': key,
        'object_type': types, 'advanced_configuration': True,
        'import_date': '2026-12-01 00:00:00',
        'labels': labels(sing, plur, hier, **(given or {})),
        'description': desc,
        'capabilities': caps or STD_CAPS,
        'public': public, 'publicly_queryable': public, 'hierarchical': hier,
        'show_ui': ui, 'show_in_menu': ui, 'show_in_nav_menus': False, 'show_in_rest': rest,
        'rest_base': rest_base or key, 'rest_namespace': 'wp/v2', 'rest_controller_class': 'WP_REST_Terms_Controller',
        'show_tagcloud': False, 'show_in_quick_edit': ui, 'show_admin_column': ui,
        'rewrite': {'permalink_rewrite': 'no_permalink', 'with_front': '1', 'rewrite_hierarchical': '0'},
        'query_var': 'none', 'query_var_name': '',
        'default_term': {'default_term_enabled': '0', 'default_term_name': '', 'default_term_slug': '', 'default_term_description': ''},
        'sort': '0', 'meta_box': 'default', 'meta_box_cb': '', 'meta_box_sanitize_cb': '',
        'modified': 1796083200,
    }

PW_CAPS = {'manage_terms': 'manage_options', 'edit_terms': 'manage_options', 'delete_terms': 'manage_options', 'assign_terms': 'edit_planweb_entries'}
FILES = {
 'plugins/kits-core/acf-json': [
  tax('kits_media_group', 'Media group', 'Media groups', ['attachment'], False, 'Which group a file belongs to (set from its name and where it is used).', rest_base='media-groups'),
  tax('kits_campaign_link', 'Linked campaign', 'Linked campaigns', ['aw_news', 'aw_legal', 'post', 'aw_press', 'aw_opportunity', 'aw_campaign', 'aw_social'], False, 'Which campaign an item belongs to. Not a tag: no public page.'),
  tax('kits_content_type', 'Content type', 'Content types', NEWS, True, 'What kind of item it is: news, press, legal order, guide, job. Not a tag.'),
  tax('kits_source', 'Source', 'Sources', NEWS, False, 'The publisher or organisation an item came from.'),
  tax('kits_animal', 'Animal', 'Animals', ['aw_listing', 'directoryweb_listing'] + NEWS, False, 'Which animals an item is about. One list for the Directory and content.'),
 ],
 'plugins/directoryweb/acf-json': [
  tax('kits_place', 'Place', 'Places', NEWS, True, 'The state or district an item is about.'),
 ],
 'plugins/planweb/acf-json': [
  tax('planweb_type', 'Type', 'Types', ['planweb_entry'], False, 'What kind of calendar entry it is. Fixed values.', ui=False, caps=PW_CAPS),
  tax('planweb_channel', 'Channel', 'Channels', ['planweb_entry'], False, 'Where a calendar entry goes. Fixed values.', ui=False, caps=PW_CAPS),
  tax('planweb_owner', 'Owner', 'Owners', ['planweb_entry'], False, 'Who looks after a calendar entry. Fixed values.', ui=False, caps=PW_CAPS),
 ],
}
for d, items in FILES.items():
    os.makedirs(d, exist_ok=True)
    for t in items:
        with open(os.path.join(d, 'taxonomy_%s.json' % t['taxonomy']), 'w') as f:
            json.dump(t, f, indent=4, ensure_ascii=False)
            f.write('\n')
        print(d, t['taxonomy'])

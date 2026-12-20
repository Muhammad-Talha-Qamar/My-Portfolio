<?php
/**
 * Seed default projects and migrate homepage content onto the Front Page.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'talbyte_seed_content' );
add_action( 'init', 'talbyte_ensure_front_page', 5 );
add_action( 'init', 'talbyte_migrate_acf_to_metabox', 22 );
add_action( 'init', 'talbyte_reorder_projects_v2', 19 );
add_action( 'init', 'talbyte_upgrade_design_v2', 20 );
add_action( 'init', 'talbyte_upgrade_fullstack_copy', 21 );
add_action( 'init', 'talbyte_upgrade_review_polish_v1', 23 );
add_action( 'admin_notices', 'talbyte_admin_edit_guide' );

/**
 * Keys stored as homepage Meta Box / Front Page meta.
 *
 * @return array<int,string>
 */
function talbyte_home_meta_keys() {
	return array(
		'seo_title',
		'seo_description',
		'brand_first',
		'brand_last',
		'display_name',
		'email',
		'github_url',
		'linkedin_url',
		'gravatar_url',
		'intro_text',
		'hero_role',
		'hero_name_line1',
		'hero_name_line2',
		'hero_subtitle',
		'hero_cta_label',
		'hero_cta_href',
		'hero_talk_label',
		'hero_talk_href',
		'about_tag',
		'about_headline',
		'about_slot_words',
		'about_para_1',
		'about_para_1_hl',
		'about_para_2',
		'about_para_2_hl',
		'projects_title',
		'projects_lead',
		'projects_lead_highlight',
		'skills_title',
		'skills_tagline',
		'services_title',
		'contact_title',
		'contact_lead',
		'contact_aside',
		'form_name_label',
		'form_email_label',
		'form_message_label',
		'form_submit',
	);
}

/**
 * Ensure a published Front Page exists for Meta Box homepage fields.
 *
 * @return int Front page ID (0 on failure).
 */
function talbyte_ensure_front_page() {
	$front_id = talbyte_front_page_id();
	if ( $front_id > 0 && get_post_status( $front_id ) ) {
		return $front_id;
	}

	$existing = get_posts(
		array(
			'name'                   => 'home',
			'post_type'              => 'page',
			'post_status'            => array( 'publish', 'draft' ),
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	if ( ! empty( $existing ) ) {
		$front_id = (int) $existing[0];
	} else {
		$front_id = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Home',
				'post_name'    => 'home',
				'post_status'  => 'publish',
				'post_content' => '',
			),
			true
		);
		if ( is_wp_error( $front_id ) || $front_id <= 0 ) {
			return 0;
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $front_id );
	return $front_id;
}

/**
 * Convert defaults / ACF-shaped arrays into Meta Box storage shapes.
 *
 * @param string $key   Field key.
 * @param mixed  $value Raw value.
 * @return mixed
 */
function talbyte_prepare_home_meta_for_storage( $key, $value ) {
	if ( $key === 'hero_stats' && is_array( $value ) ) {
		$rows = array();
		foreach ( $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( isset( $row['key'] ) || isset( $row['value'] ) ) {
				$rows[] = array(
					'key'   => isset( $row['key'] ) ? (string) $row['key'] : '',
					'value' => isset( $row['value'] ) ? (string) $row['value'] : '',
				);
				continue;
			}
			$rows[] = array(
				'key'   => isset( $row['num'] ) ? (string) $row['num'] : '',
				'value' => isset( $row['label'] ) ? (string) $row['label'] : '',
			);
		}
		return $rows;
	}

	if ( $key === 'about_facts' && is_array( $value ) ) {
		$rows = array();
		foreach ( $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( isset( $row['key'] ) || isset( $row['value'] ) ) {
				$rows[] = array(
					'key'   => isset( $row['key'] ) ? (string) $row['key'] : ( isset( $row['label'] ) ? (string) $row['label'] : '' ),
					'value' => isset( $row['value'] ) ? (string) $row['value'] : '',
				);
				continue;
			}
			$rows[] = array(
				'key'   => isset( $row['label'] ) ? (string) $row['label'] : '',
				'value' => isset( $row['value'] ) ? (string) $row['value'] : '',
			);
		}
		return $rows;
	}

	if ( $key === 'skills_groups' && is_array( $value ) ) {
		if ( isset( $value[0] ) && is_string( $value[0] ) ) {
			return $value;
		}
		$blocks = array();
		foreach ( $value as $group ) {
			if ( ! is_array( $group ) ) {
				continue;
			}
			$items = isset( $group['items'] ) ? $group['items'] : array();
			if ( is_string( $items ) ) {
				$items = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|,/', $items ) ) ) );
			}
			$lines = array(
				( isset( $group['num'] ) ? $group['num'] : '' ) . '|' . ( isset( $group['title'] ) ? $group['title'] : '' ),
			);
			foreach ( (array) $items as $item ) {
				$lines[] = (string) $item;
			}
			$blocks[] = implode( "\n", $lines );
		}
		return $blocks;
	}

	if ( $key === 'services' && is_array( $value ) ) {
		if ( isset( $value[0] ) && is_string( $value[0] ) ) {
			return $value;
		}
		$blocks = array();
		foreach ( $value as $service ) {
			if ( ! is_array( $service ) ) {
				continue;
			}
			$blocks[] = ( isset( $service['num'] ) ? $service['num'] : '' ) . '|' .
				( isset( $service['title'] ) ? $service['title'] : '' ) . '|' .
				( isset( $service['note'] ) ? $service['note'] : '' );
		}
		return $blocks;
	}

	return $value;
}

/**
 * Read a legacy ACF option / options_* value if present.
 *
 * @param string $key Field key.
 * @return mixed|null
 */
function talbyte_read_legacy_option( $key ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, 'option' );
		if ( talbyte_has_value( $value ) ) {
			return $value;
		}
	}
	$legacy = get_option( 'options_' . $key, null );
	if ( talbyte_has_value( $legacy ) ) {
		return $legacy;
	}
	return null;
}

/**
 * Write project meta without ACF.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $value   Value.
 */
function talbyte_set_project_meta( $post_id, $key, $value ) {
	if ( function_exists( 'rwmb_set_meta' ) ) {
		rwmb_set_meta( $post_id, $key, $value );
		return;
	}
	update_post_meta( $post_id, $key, $value );
}

/**
 * Create default project posts once and seed Front Page defaults.
 */
function talbyte_seed_content() {
	$front_id = talbyte_ensure_front_page();
	$d        = talbyte_defaults();

	if ( $front_id > 0 ) {
		foreach ( talbyte_home_meta_keys() as $key ) {
			if ( ! isset( $d[ $key ] ) ) {
				continue;
			}
			$existing = get_post_meta( $front_id, $key, true );
			if ( talbyte_has_value( $existing ) ) {
				continue;
			}
			talbyte_set_home_meta( $key, talbyte_prepare_home_meta_for_storage( $key, $d[ $key ] ), $front_id );
		}
		foreach ( array( 'hero_stats', 'about_facts', 'skills_groups', 'services' ) as $key ) {
			$existing = get_post_meta( $front_id, $key, true );
			if ( talbyte_has_value( $existing ) ) {
				continue;
			}
			talbyte_set_home_meta( $key, talbyte_prepare_home_meta_for_storage( $key, $d[ $key ] ), $front_id );
		}
	}

	if ( get_option( 'talbyte_seeded_v1' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'portfolio_project',
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		update_option( 'talbyte_seeded_v1', 1 );
		return;
	}

	$order = 0;
	foreach ( talbyte_default_projects() as $project ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'portfolio_project',
				'post_title'  => $project['title'],
				'post_status' => 'publish',
				'menu_order'  => $order++,
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		talbyte_set_project_meta( $post_id, 'project_tag', $project['tag'] );
		talbyte_set_project_meta( $post_id, 'project_description', $project['description'] );
		talbyte_set_project_meta( $post_id, 'project_url', $project['url'] );
		talbyte_set_project_meta( $post_id, 'project_repo', isset( $project['repo'] ) ? $project['repo'] : '' );
		talbyte_set_project_meta( $post_id, 'project_alt', $project['alt'] );
		talbyte_set_project_meta( $post_id, 'project_tech', $project['tech'] );
		talbyte_set_project_meta( $post_id, 'project_cta', $project['cta'] );
		update_post_meta( $post_id, '_talbyte_thumb', $project['thumb'] );
	}

	update_option( 'talbyte_seeded_v1', 1 );
}

/**
 * One-time: copy legacy ACF / options_* values onto the Front Page.
 */
function talbyte_migrate_acf_to_metabox() {
	if ( get_option( 'talbyte_metabox_migrated_v1' ) ) {
		return;
	}

	$front_id = talbyte_ensure_front_page();
	if ( $front_id <= 0 ) {
		return;
	}

	$d    = talbyte_defaults();
	$keys = array_merge(
		talbyte_home_meta_keys(),
		array( 'hero_stats', 'about_facts', 'skills_groups', 'services', 'logo', 'hero_photo' )
	);

	foreach ( $keys as $key ) {
		$existing = get_post_meta( $front_id, $key, true );
		if ( talbyte_has_value( $existing ) ) {
			continue;
		}

		$legacy = talbyte_read_legacy_option( $key );
		if ( ! talbyte_has_value( $legacy ) && isset( $d[ $key ] ) ) {
			$legacy = $d[ $key ];
		}
		if ( ! talbyte_has_value( $legacy ) ) {
			continue;
		}

		// ACF image arrays → attachment ID for Meta Box single_image.
		if ( in_array( $key, array( 'logo', 'hero_photo' ), true ) && is_array( $legacy ) && ! empty( $legacy['ID'] ) ) {
			$legacy = (int) $legacy['ID'];
		}

		talbyte_set_home_meta( $key, talbyte_prepare_home_meta_for_storage( $key, $legacy ), $front_id );
	}

	// Project tech / CTA from defaults when missing.
	foreach ( talbyte_default_projects() as $project ) {
		$posts = get_posts(
			array(
				'post_type'              => 'portfolio_project',
				'post_status'            => 'any',
				'title'                  => $project['title'],
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		if ( empty( $posts ) ) {
			continue;
		}
		$pid = (int) $posts[0];
		if ( ! talbyte_has_value( get_post_meta( $pid, 'project_tech', true ) ) ) {
			talbyte_set_project_meta( $pid, 'project_tech', $project['tech'] );
		}
		if ( ! talbyte_has_value( get_post_meta( $pid, 'project_cta', true ) ) ) {
			talbyte_set_project_meta( $pid, 'project_cta', $project['cta'] );
		}
	}

	update_option( 'talbyte_metabox_migrated_v1', 1 );
}

/**
 * Sync portfolio_project menu_order to the current default project list.
 */
function talbyte_reorder_projects_v2() {
	if ( get_option( 'talbyte_projects_order_v2' ) ) {
		return;
	}

	$defaults = talbyte_default_projects();
	$order    = 0;
	$matched  = array();

	foreach ( $defaults as $project ) {
		$title = isset( $project['title'] ) ? $project['title'] : '';
		if ( $title === '' ) {
			continue;
		}

		$posts = get_posts(
			array(
				'post_type'              => 'portfolio_project',
				'post_status'            => 'any',
				'title'                  => $title,
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		if ( empty( $posts ) ) {
			$all = get_posts(
				array(
					'post_type'              => 'portfolio_project',
					'post_status'            => 'any',
					'posts_per_page'         => -1,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			foreach ( $all as $pid ) {
				if ( strcasecmp( get_the_title( $pid ), $title ) === 0 ) {
					$posts = array( $pid );
					break;
				}
			}
		}

		if ( empty( $posts ) ) {
			continue;
		}

		$post_id = (int) $posts[0];
		wp_update_post(
			array(
				'ID'         => $post_id,
				'menu_order' => $order,
			)
		);
		$matched[ $post_id ] = true;
		$order++;
	}

	$leftovers = get_posts(
		array(
			'post_type'              => 'portfolio_project',
			'post_status'            => 'any',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	foreach ( $leftovers as $pid ) {
		if ( isset( $matched[ (int) $pid ] ) ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'         => (int) $pid,
				'menu_order' => $order++,
			)
		);
	}

	update_option( 'talbyte_projects_order_v2', 1 );
}

/**
 * One-time refresh of copy for the ashithmk-inspired redesign (Front Page meta).
 */
function talbyte_upgrade_design_v2() {
	if ( get_option( 'talbyte_design_v2' ) ) {
		return;
	}

	$front_id = talbyte_ensure_front_page();
	$d        = talbyte_defaults();

	foreach ( talbyte_home_meta_keys() as $key ) {
		if ( ! isset( $d[ $key ] ) ) {
			continue;
		}
		talbyte_set_home_meta( $key, talbyte_prepare_home_meta_for_storage( $key, $d[ $key ] ), $front_id );
	}

	foreach ( array( 'hero_stats', 'about_facts', 'skills_groups', 'services' ) as $key ) {
		talbyte_set_home_meta( $key, talbyte_prepare_home_meta_for_storage( $key, $d[ $key ] ), $front_id );
	}

	update_option( 'talbyte_design_v2', 1 );
}

/**
 * One-time copy update: Frontend Developer → Full Stack Developer.
 */
function talbyte_upgrade_fullstack_copy() {
	if ( get_option( 'talbyte_fullstack_copy_v1' ) ) {
		return;
	}

	$front_id = talbyte_ensure_front_page();
	$d        = talbyte_defaults();
	$keys     = array(
		'seo_description',
		'hero_subtitle',
		'about_para_1',
		'about_para_1_hl',
	);

	foreach ( $keys as $key ) {
		if ( ! isset( $d[ $key ] ) ) {
			continue;
		}
		talbyte_set_home_meta( $key, $d[ $key ], $front_id );
	}

	talbyte_set_home_meta( 'about_facts', talbyte_prepare_home_meta_for_storage( 'about_facts', $d['about_facts'] ), $front_id );
	talbyte_set_home_meta( 'services', talbyte_prepare_home_meta_for_storage( 'services', $d['services'] ), $front_id );

	update_option( 'talbyte_fullstack_copy_v1', 1 );
}

/**
 * Find a portfolio project ID by title (case-insensitive).
 *
 * @param string $title Project title.
 * @return int
 */
function talbyte_find_project_id_by_title( $title ) {
	$title = (string) $title;
	if ( $title === '' ) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'              => 'portfolio_project',
			'post_status'            => 'any',
			'title'                  => $title,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	if ( empty( $posts ) ) {
		$all = get_posts(
			array(
				'post_type'              => 'portfolio_project',
				'post_status'            => 'any',
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		foreach ( $all as $pid ) {
			if ( strcasecmp( get_the_title( $pid ), $title ) === 0 ) {
				return (int) $pid;
			}
		}
		return 0;
	}

	return (int) $posts[0];
}

/**
 * One-time reviewer polish: stack copy, repo links, and original-first project order.
 */
function talbyte_upgrade_review_polish_v1() {
	if ( get_option( 'talbyte_review_polish_v1' ) ) {
		return;
	}

	$front_id = talbyte_ensure_front_page();
	$d        = talbyte_defaults();
	$keys     = array(
		'seo_description',
		'about_para_1',
		'about_para_1_hl',
	);

	if ( $front_id > 0 ) {
		foreach ( $keys as $key ) {
			if ( ! isset( $d[ $key ] ) ) {
				continue;
			}
			talbyte_set_home_meta( $key, $d[ $key ], $front_id );
		}
		talbyte_set_home_meta( 'about_facts', talbyte_prepare_home_meta_for_storage( 'about_facts', $d['about_facts'] ), $front_id );
		talbyte_set_home_meta( 'skills_groups', talbyte_prepare_home_meta_for_storage( 'skills_groups', $d['skills_groups'] ), $front_id );
		talbyte_set_home_meta( 'services', talbyte_prepare_home_meta_for_storage( 'services', $d['services'] ), $front_id );
	}

	$order = 0;
	foreach ( talbyte_default_projects() as $project ) {
		$post_id = talbyte_find_project_id_by_title( isset( $project['title'] ) ? $project['title'] : '' );
		if ( $post_id <= 0 ) {
			continue;
		}

		wp_update_post(
			array(
				'ID'         => $post_id,
				'menu_order' => $order++,
			)
		);

		if ( ! empty( $project['repo'] ) ) {
			talbyte_set_project_meta( $post_id, 'project_repo', $project['repo'] );
		}
		if ( ! empty( $project['tech'] ) ) {
			talbyte_set_project_meta( $post_id, 'project_tech', $project['tech'] );
		}
		if ( ! empty( $project['tag'] ) ) {
			talbyte_set_project_meta( $post_id, 'project_tag', $project['tag'] );
		}
	}

	update_option( 'talbyte_review_polish_v1', 1 );
}

/**
 * Show a short edit guide once on the dashboard.
 */
function talbyte_admin_edit_guide() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( get_user_meta( get_current_user_id(), 'talbyte_guide_dismissed', true ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || $screen->base !== 'dashboard' ) {
		return;
	}

	$front_id = talbyte_front_page_id();
	$home_url = $front_id > 0
		? get_edit_post_link( $front_id, 'raw' )
		: admin_url( 'options-reading.php' );

	$plugin_note = function_exists( 'rwmb_meta' )
		? ''
		: ' Install and activate <strong>Meta Box</strong> (or Meta Box Lite) so the homepage fields appear.';

	echo '<div class="notice notice-info is-dismissible"><p><strong>Talbyte Portfolio:</strong> Edit homepage copy on the <a href="' . esc_url( $home_url ) . '">Front Page</a>. Manage carousel items under <a href="' . esc_url( admin_url( 'edit.php?post_type=portfolio_project' ) ) . '">Projects</a>.' . $plugin_note . '</p></div>';
}

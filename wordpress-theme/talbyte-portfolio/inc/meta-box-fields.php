<?php
/**
 * Meta Box field groups — Front Page homepage content + Projects CPT.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'rwmb_meta_boxes', 'talbyte_register_meta_boxes' );
add_action( 'add_meta_boxes', 'talbyte_limit_home_meta_boxes', 99 );

/**
 * Homepage Meta Box group IDs (shown only on the Front Page).
 *
 * @return array<int,string>
 */
function talbyte_home_meta_box_ids() {
	return array(
		'talbyte_site_brand',
		'talbyte_hero',
		'talbyte_about',
		'talbyte_skills',
		'talbyte_services',
		'talbyte_projects_section',
		'talbyte_contact',
	);
}

/**
 * Remove homepage field groups unless editing the static Front Page.
 *
 * Free Meta Box has no post_ids location rule, so register on all pages
 * then hide elsewhere at add_meta_boxes time.
 */
function talbyte_limit_home_meta_boxes() {
	$front_id = talbyte_front_page_id();
	$post_id  = 0;
	if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$post_id = (int) $_GET['post']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_id = (int) $_POST['post_ID']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}

	if ( $front_id > 0 && $post_id === $front_id ) {
		return;
	}

	foreach ( talbyte_home_meta_box_ids() as $box_id ) {
		remove_meta_box( $box_id, 'page', 'normal' );
		remove_meta_box( $box_id, 'page', 'side' );
		remove_meta_box( $box_id, 'page', 'advanced' );
	}
}

/**
 * Register Meta Box field groups when the plugin is active.
 *
 * @param array $meta_boxes Existing boxes.
 * @return array
 */
function talbyte_register_meta_boxes( $meta_boxes ) {
	$d = talbyte_defaults();

	// Homepage / site fields: registered on pages; limited to Front Page in talbyte_limit_home_meta_boxes().
	$page_args = array(
		'post_types' => array( 'page' ),
		'context'    => 'normal',
		'priority'   => 'high',
	);

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_site_brand',
			'title'  => __( 'Site & Brand', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name'    => __( 'SEO Title', 'talbyte-portfolio' ),
					'id'      => 'seo_title',
					'type'    => 'text',
					'std'     => $d['seo_title'],
				),
				array(
					'name' => __( 'SEO Description', 'talbyte-portfolio' ),
					'id'   => 'seo_description',
					'type' => 'textarea',
					'rows' => 2,
					'std'  => $d['seo_description'],
				),
				array(
					'name' => __( 'Brand first name', 'talbyte-portfolio' ),
					'id'   => 'brand_first',
					'type' => 'text',
					'std'  => $d['brand_first'],
				),
				array(
					'name' => __( 'Brand last name', 'talbyte-portfolio' ),
					'id'   => 'brand_last',
					'type' => 'text',
					'std'  => $d['brand_last'],
				),
				array(
					'name' => __( 'Display / copyright name', 'talbyte-portfolio' ),
					'id'   => 'display_name',
					'type' => 'text',
					'std'  => $d['display_name'],
				),
				array(
					'name'             => __( 'Logo / portrait', 'talbyte-portfolio' ),
					'id'               => 'logo',
					'type'             => 'single_image',
					'force_delete'     => false,
					'max_file_uploads' => 1,
				),
				array(
					'name' => __( 'Contact email', 'talbyte-portfolio' ),
					'id'   => 'email',
					'type' => 'email',
					'std'  => $d['email'],
				),
				array(
					'name' => __( 'GitHub URL', 'talbyte-portfolio' ),
					'id'   => 'github_url',
					'type' => 'url',
					'std'  => $d['github_url'],
				),
				array(
					'name' => __( 'LinkedIn URL', 'talbyte-portfolio' ),
					'id'   => 'linkedin_url',
					'type' => 'url',
					'std'  => $d['linkedin_url'],
				),
				array(
					'name' => __( 'Gravatar URL', 'talbyte-portfolio' ),
					'id'   => 'gravatar_url',
					'type' => 'url',
					'std'  => $d['gravatar_url'],
				),
				array(
					'name' => __( 'Intro loader text', 'talbyte-portfolio' ),
					'id'   => 'intro_text',
					'type' => 'text',
					'std'  => $d['intro_text'],
					'desc' => __( 'Split-flap intro text shown before the homepage.', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_hero',
			'title'  => __( 'Hero', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Role badge', 'talbyte-portfolio' ),
					'id'   => 'hero_role',
					'type' => 'text',
					'std'  => $d['hero_role'],
				),
				array(
					'name' => __( 'Name line 1', 'talbyte-portfolio' ),
					'id'   => 'hero_name_line1',
					'type' => 'text',
					'std'  => $d['hero_name_line1'],
				),
				array(
					'name' => __( 'Name line 2', 'talbyte-portfolio' ),
					'id'   => 'hero_name_line2',
					'type' => 'text',
					'std'  => $d['hero_name_line2'],
				),
				array(
					'name' => __( 'Subtitle', 'talbyte-portfolio' ),
					'id'   => 'hero_subtitle',
					'type' => 'text',
					'std'  => $d['hero_subtitle'],
				),
				array(
					'name'             => __( 'Hero photo', 'talbyte-portfolio' ),
					'id'               => 'hero_photo',
					'type'             => 'single_image',
					'force_delete'     => false,
					'max_file_uploads' => 1,
				),
				array(
					'name' => __( 'Primary CTA label', 'talbyte-portfolio' ),
					'id'   => 'hero_cta_label',
					'type' => 'text',
					'std'  => $d['hero_cta_label'],
				),
				array(
					'name' => __( 'Primary CTA link', 'talbyte-portfolio' ),
					'id'   => 'hero_cta_href',
					'type' => 'text',
					'std'  => $d['hero_cta_href'],
				),
				array(
					'name' => __( 'Secondary CTA label', 'talbyte-portfolio' ),
					'id'   => 'hero_talk_label',
					'type' => 'text',
					'std'  => $d['hero_talk_label'],
				),
				array(
					'name' => __( 'Secondary CTA link', 'talbyte-portfolio' ),
					'id'   => 'hero_talk_href',
					'type' => 'text',
					'std'  => $d['hero_talk_href'],
				),
				array(
					'name' => __( 'Stats', 'talbyte-portfolio' ),
					'id'   => 'hero_stats',
					'type' => 'key_value',
					'desc' => __( 'Key = number (e.g. 10+), Value = label (e.g. PROJECTS BUILT).', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_about',
			'title'  => __( 'About', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Section tag', 'talbyte-portfolio' ),
					'id'   => 'about_tag',
					'type' => 'text',
					'std'  => $d['about_tag'],
				),
				array(
					'name' => __( 'Headline', 'talbyte-portfolio' ),
					'id'   => 'about_headline',
					'type' => 'text',
					'std'  => $d['about_headline'],
				),
				array(
					'name' => __( 'Rotating slot words', 'talbyte-portfolio' ),
					'id'   => 'about_slot_words',
					'type' => 'text',
					'std'  => $d['about_slot_words'],
					'desc' => __( 'Comma-separated words that rotate after the headline.', 'talbyte-portfolio' ),
				),
				array(
					'name' => __( 'Paragraph 1', 'talbyte-portfolio' ),
					'id'   => 'about_para_1',
					'type' => 'textarea',
					'rows' => 4,
					'std'  => $d['about_para_1'],
				),
				array(
					'name' => __( 'Paragraph 1 highlights', 'talbyte-portfolio' ),
					'id'   => 'about_para_1_hl',
					'type' => 'text',
					'std'  => $d['about_para_1_hl'],
					'desc' => __( 'Comma-separated phrases to highlight.', 'talbyte-portfolio' ),
				),
				array(
					'name' => __( 'Paragraph 2', 'talbyte-portfolio' ),
					'id'   => 'about_para_2',
					'type' => 'textarea',
					'rows' => 4,
					'std'  => $d['about_para_2'],
				),
				array(
					'name' => __( 'Paragraph 2 highlights', 'talbyte-portfolio' ),
					'id'   => 'about_para_2_hl',
					'type' => 'text',
					'std'  => $d['about_para_2_hl'],
					'desc' => __( 'Comma-separated phrases to highlight.', 'talbyte-portfolio' ),
				),
				array(
					'name' => __( 'Facts', 'talbyte-portfolio' ),
					'id'   => 'about_facts',
					'type' => 'key_value',
					'desc' => __( 'Key = label (e.g. Role), Value = text (e.g. Full Stack Developer).', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$skills_std = array();
	foreach ( $d['skills_groups'] as $group ) {
		$lines   = array( $group['num'] . '|' . $group['title'] );
		$lines   = array_merge( $lines, $group['items'] );
		$skills_std[] = implode( "\n", $lines );
	}

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_skills',
			'title'  => __( 'Skills', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Section title', 'talbyte-portfolio' ),
					'id'   => 'skills_title',
					'type' => 'text',
					'std'  => $d['skills_title'],
				),
				array(
					'name' => __( 'Footer tagline', 'talbyte-portfolio' ),
					'id'   => 'skills_tagline',
					'type' => 'text',
					'std'  => $d['skills_tagline'],
				),
				array(
					'name'        => __( 'Skill groups', 'talbyte-portfolio' ),
					'id'          => 'skills_groups',
					'type'        => 'textarea',
					'rows'        => 5,
					'clone'       => true,
					'sort_clone'  => true,
					'add_button'  => __( '+ Add group', 'talbyte-portfolio' ),
					'std'         => $skills_std,
					'desc'        => __( 'Each clone is one group. Line 1: num|TITLE. Following lines: one skill per line.', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$services_std = array();
	foreach ( $d['services'] as $service ) {
		$services_std[] = $service['num'] . '|' . $service['title'] . '|' . $service['note'];
	}

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_services',
			'title'  => __( 'Services', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Section title', 'talbyte-portfolio' ),
					'id'   => 'services_title',
					'type' => 'text',
					'std'  => $d['services_title'],
				),
				array(
					'name'       => __( 'Service cards', 'talbyte-portfolio' ),
					'id'         => 'services',
					'type'       => 'textarea',
					'rows'       => 2,
					'clone'      => true,
					'sort_clone' => true,
					'add_button' => __( '+ Add service', 'talbyte-portfolio' ),
					'std'        => $services_std,
					'desc'       => __( 'Each clone: num|TITLE|Short note.', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_projects_section',
			'title'  => __( 'Projects section', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Section title', 'talbyte-portfolio' ),
					'id'   => 'projects_title',
					'type' => 'text',
					'std'  => $d['projects_title'],
				),
				array(
					'name' => __( 'Lead text', 'talbyte-portfolio' ),
					'id'   => 'projects_lead',
					'type' => 'textarea',
					'rows' => 2,
					'std'  => $d['projects_lead'],
				),
				array(
					'name' => __( 'Lead highlight words', 'talbyte-portfolio' ),
					'id'   => 'projects_lead_highlight',
					'type' => 'text',
					'std'  => $d['projects_lead_highlight'],
					'desc' => __( 'Comma-separated phrases to highlight in the lead.', 'talbyte-portfolio' ),
				),
			),
		)
	);

	$meta_boxes[] = array_merge(
		$page_args,
		array(
			'id'     => 'talbyte_contact',
			'title'  => __( 'Contact', 'talbyte-portfolio' ),
			'fields' => array(
				array(
					'name' => __( 'Section title', 'talbyte-portfolio' ),
					'id'   => 'contact_title',
					'type' => 'text',
					'std'  => $d['contact_title'],
				),
				array(
					'name' => __( 'Lead', 'talbyte-portfolio' ),
					'id'   => 'contact_lead',
					'type' => 'textarea',
					'rows' => 3,
					'std'  => $d['contact_lead'],
				),
				array(
					'name' => __( 'Aside title', 'talbyte-portfolio' ),
					'id'   => 'contact_aside',
					'type' => 'text',
					'std'  => $d['contact_aside'],
				),
				array(
					'name' => __( 'Name label', 'talbyte-portfolio' ),
					'id'   => 'form_name_label',
					'type' => 'text',
					'std'  => $d['form_name_label'],
				),
				array(
					'name' => __( 'Email label', 'talbyte-portfolio' ),
					'id'   => 'form_email_label',
					'type' => 'text',
					'std'  => $d['form_email_label'],
				),
				array(
					'name' => __( 'Message label', 'talbyte-portfolio' ),
					'id'   => 'form_message_label',
					'type' => 'text',
					'std'  => $d['form_message_label'],
				),
				array(
					'name' => __( 'Submit button', 'talbyte-portfolio' ),
					'id'   => 'form_submit',
					'type' => 'text',
					'std'  => $d['form_submit'],
				),
			),
		)
	);

	$meta_boxes[] = array(
		'id'         => 'talbyte_project',
		'title'      => __( 'Project details', 'talbyte-portfolio' ),
		'post_types' => array( 'portfolio_project' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'name' => __( 'Tag', 'talbyte-portfolio' ),
				'id'   => 'project_tag',
				'type' => 'text',
			),
			array(
				'name' => __( 'Description', 'talbyte-portfolio' ),
				'id'   => 'project_description',
				'type' => 'textarea',
				'rows' => 3,
			),
			array(
				'name' => __( 'Project URL', 'talbyte-portfolio' ),
				'id'   => 'project_url',
				'type' => 'url',
			),
			array(
				'name' => __( 'GitHub repo URL', 'talbyte-portfolio' ),
				'id'   => 'project_repo',
				'type' => 'url',
				'desc' => __( 'Shown as SOURCE CODE next to the live demo.', 'talbyte-portfolio' ),
			),
			array(
				'name' => __( 'Thumbnail alt text', 'talbyte-portfolio' ),
				'id'   => 'project_alt',
				'type' => 'text',
			),
			array(
				'name' => __( 'Tech pills', 'talbyte-portfolio' ),
				'id'   => 'project_tech',
				'type' => 'textarea',
				'rows' => 2,
				'desc' => __( 'Comma or newline separated (e.g. HTML, CSS, JavaScript).', 'talbyte-portfolio' ),
			),
			array(
				'name' => __( 'CTA label', 'talbyte-portfolio' ),
				'id'   => 'project_cta',
				'type' => 'text',
				'std'  => 'VIEW',
			),
		),
	);

	return $meta_boxes;
}

<?php
/**
 * Theme helpers — Meta Box-aware getters with static defaults.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

/**
 * ID of the static Front Page used for homepage Meta Box fields.
 *
 * @return int
 */
function talbyte_front_page_id() {
	if ( get_option( 'show_on_front' ) !== 'page' ) {
		return 0;
	}
	return (int) get_option( 'page_on_front' );
}

/**
 * Whether a raw meta value counts as "set".
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function talbyte_has_value( $value ) {
	if ( $value === null || $value === false || $value === '' ) {
		return false;
	}
	if ( is_array( $value ) && empty( $value ) ) {
		return false;
	}
	return true;
}

/**
 * Normalize Meta Box key_value rows into labelled arrays.
 *
 * @param mixed  $value Raw key_value / array value.
 * @param string $mode  'stats' (num/label) or 'facts' (label/value).
 * @return array<int,array<string,string>>
 */
function talbyte_normalize_key_value( $value, $mode = 'facts' ) {
	if ( ! is_array( $value ) || empty( $value ) ) {
		return array();
	}

	$rows = array();
	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$key = isset( $row['key'] ) ? trim( (string) $row['key'] ) : '';
		$val = isset( $row['value'] ) ? trim( (string) $row['value'] ) : '';
		if ( $key === '' && $val === '' ) {
			continue;
		}
		if ( $mode === 'stats' ) {
			$rows[] = array(
				'num'   => $key,
				'label' => $val,
			);
		} else {
			$rows[] = array(
				'label' => $key,
				'value' => $val,
			);
		}
	}
	return $rows;
}

/**
 * Normalize cloneable skills_groups textareas into group arrays.
 *
 * @param mixed $value Raw meta (string, list of strings, or already-normalized arrays).
 * @return array<int,array<string,mixed>>
 */
function talbyte_normalize_skills_groups( $value ) {
	if ( ! is_array( $value ) || empty( $value ) ) {
		if ( is_string( $value ) && trim( $value ) !== '' ) {
			$value = array( $value );
		} else {
			return array();
		}
	}

	// Already in template shape.
	if ( isset( $value[0] ) && is_array( $value[0] ) && ( isset( $value[0]['title'] ) || isset( $value[0]['items'] ) ) ) {
		$out = array();
		foreach ( $value as $group ) {
			if ( ! is_array( $group ) ) {
				continue;
			}
			$items = isset( $group['items'] ) ? $group['items'] : array();
			if ( is_string( $items ) ) {
				$items = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n|,/', $items ) ) ) );
			}
			$out[] = array(
				'num'   => isset( $group['num'] ) ? (string) $group['num'] : '',
				'title' => isset( $group['title'] ) ? (string) $group['title'] : '',
				'items' => array_values( (array) $items ),
			);
		}
		return $out;
	}

	$out = array();
	foreach ( $value as $i => $block ) {
		if ( ! is_string( $block ) ) {
			continue;
		}
		$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $block ) ) ) );
		if ( empty( $lines ) ) {
			continue;
		}
		$head  = array_shift( $lines );
		$num   = '';
		$title = $head;
		if ( strpos( $head, '|' ) !== false ) {
			$parts = array_map( 'trim', explode( '|', $head, 2 ) );
			$num   = isset( $parts[0] ) ? $parts[0] : '';
			$title = isset( $parts[1] ) ? $parts[1] : '';
		}
		if ( $num === '' ) {
			$num = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
		}
		$out[] = array(
			'num'   => $num,
			'title' => $title,
			'items' => $lines,
		);
	}
	return $out;
}

/**
 * Normalize cloneable services textareas into service arrays.
 *
 * @param mixed $value Raw meta.
 * @return array<int,array<string,string>>
 */
function talbyte_normalize_services( $value ) {
	if ( ! is_array( $value ) || empty( $value ) ) {
		if ( is_string( $value ) && trim( $value ) !== '' ) {
			$value = array( $value );
		} else {
			return array();
		}
	}

	if ( isset( $value[0] ) && is_array( $value[0] ) && ( isset( $value[0]['title'] ) || isset( $value[0]['note'] ) ) ) {
		return $value;
	}

	$out = array();
	foreach ( $value as $i => $block ) {
		if ( ! is_string( $block ) ) {
			continue;
		}
		$block = trim( $block );
		if ( $block === '' ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $block, 3 ) );
		$num   = isset( $parts[0] ) ? $parts[0] : str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
		$title = isset( $parts[1] ) ? $parts[1] : '';
		$note  = isset( $parts[2] ) ? $parts[2] : '';
		if ( count( $parts ) === 1 ) {
			$title = $parts[0];
			$num   = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
			$note  = '';
		} elseif ( count( $parts ) === 2 ) {
			$num   = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
			$title = $parts[0];
			$note  = $parts[1];
		}
		$out[] = array(
			'num'   => $num,
			'title' => $title,
			'note'  => $note,
		);
	}
	return $out;
}

/**
 * Apply shape normalizers for complex homepage fields.
 *
 * @param string $key   Field name.
 * @param mixed  $value Raw value.
 * @return mixed
 */
function talbyte_normalize_option_value( $key, $value ) {
	if ( $key === 'hero_stats' ) {
		$norm = talbyte_normalize_key_value( $value, 'stats' );
		return ! empty( $norm ) ? $norm : $value;
	}
	if ( $key === 'about_facts' ) {
		$norm = talbyte_normalize_key_value( $value, 'facts' );
		return ! empty( $norm ) ? $norm : $value;
	}
	if ( $key === 'skills_groups' ) {
		$norm = talbyte_normalize_skills_groups( $value );
		return ! empty( $norm ) ? $norm : $value;
	}
	if ( $key === 'services' ) {
		$norm = talbyte_normalize_services( $value );
		return ! empty( $norm ) ? $norm : $value;
	}
	return $value;
}

/**
 * Read a homepage / site field from the Front Page (Meta Box) with fallbacks.
 *
 * @param string $key     Field name.
 * @param mixed  $default Default value.
 * @return mixed
 */
function talbyte_option( $key, $default = '' ) {
	$front_id = talbyte_front_page_id();

	if ( $front_id > 0 ) {
		if ( function_exists( 'rwmb_meta' ) ) {
			$value = rwmb_meta( $key, array(), $front_id );
			if ( talbyte_has_value( $value ) ) {
				return talbyte_normalize_option_value( $key, $value );
			}
		}
		$meta = get_post_meta( $front_id, $key, true );
		if ( talbyte_has_value( $meta ) ) {
			return talbyte_normalize_option_value( $key, $meta );
		}
	}

	// Legacy ACF options (one-release migration fallback).
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, 'option' );
		if ( talbyte_has_value( $value ) ) {
			return talbyte_normalize_option_value( $key, $value );
		}
	}

	$legacy = get_option( 'options_' . $key, null );
	if ( talbyte_has_value( $legacy ) ) {
		return talbyte_normalize_option_value( $key, $legacy );
	}

	return $default;
}

/**
 * Read a post field (Meta Box) with fallback.
 *
 * @param string   $key     Field name.
 * @param int|null $post_id Post ID.
 * @param mixed    $default Default value.
 * @return mixed
 */
function talbyte_field( $key, $post_id = null, $default = '' ) {
	if ( $post_id === null ) {
		$post_id = get_the_ID();
	}
	$post_id = (int) $post_id;

	if ( $post_id > 0 && function_exists( 'rwmb_meta' ) ) {
		$value = rwmb_meta( $key, array(), $post_id );
		if ( talbyte_has_value( $value ) ) {
			return $value;
		}
	}

	if ( $post_id > 0 ) {
		$meta = get_post_meta( $post_id, $key, true );
		if ( talbyte_has_value( $meta ) ) {
			return $meta;
		}
	}

	// Legacy ACF post fields.
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, $post_id );
		if ( talbyte_has_value( $value ) ) {
			return $value;
		}
	}

	return $default;
}

/**
 * Write a homepage field onto the Front Page (Meta Box or post meta).
 *
 * @param string $key   Field name.
 * @param mixed  $value Value to store.
 * @param int    $post_id Front page ID (0 = resolve).
 * @return bool
 */
function talbyte_set_home_meta( $key, $value, $post_id = 0 ) {
	$post_id = $post_id > 0 ? (int) $post_id : talbyte_front_page_id();
	if ( $post_id <= 0 ) {
		return false;
	}
	if ( function_exists( 'rwmb_set_meta' ) ) {
		rwmb_set_meta( $post_id, $key, $value );
		return true;
	}
	return (bool) update_post_meta( $post_id, $key, $value );
}

/**
 * Inline SVG icon (replaces Boxicons CDN).
 *
 * @param string $name Icon key.
 * @return string Safe SVG markup.
 */
function talbyte_icon( $name ) {
	$icons = array(
		'github'    => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.71.5.1.68-.22.68-.48 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.31.1-2.73 0 0 .84-.27 2.75 1.05A9.3 9.3 0 0 1 12 6.84c.85.004 1.71.12 2.51.35 1.9-1.32 2.74-1.05 2.74-1.05.55 1.42.2 2.47.1 2.73.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.49A10.03 10.03 0 0 0 22 12.26C22 6.58 17.52 2 12 2z"/></svg>',
		'linkedin'  => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4.98 3.5C4.98 4.88 3.86 6 2.5 6S.02 4.88.02 3.5 1.14 1 2.5 1s2.48 1.12 2.48 2.5zM.22 8.5h4.56V23H.22V8.5zM8.34 8.5h4.37v1.98h.06c.61-1.16 2.1-2.38 4.32-2.38 4.62 0 5.47 3.04 5.47 7V23h-4.56v-6.7c0-1.6-.03-3.66-2.23-3.66-2.23 0-2.57 1.74-2.57 3.54V23H8.34V8.5z"/></svg>',
		'gravatar'  => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 1.8a8.2 8.2 0 1 1 0 16.4 8.2 8.2 0 0 1 0-16.4zm0 2.4a5.8 5.8 0 1 0 0 11.6 5.8 5.8 0 0 0 0-11.6zm0 2a3.8 3.8 0 1 1 0 7.6 3.8 3.8 0 0 1 0-7.6z"/></svg>',
		'envelope'  => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>',
		'mail-send' => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M2.01 21 23 12 2.01 3 2 10l15 2-15 2z"/></svg>',
		'code'      => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M8.7 15.9 4.8 12l3.9-3.9L7.3 6.7 1.9 12l5.4 5.3 1.4-1.4zm6.6 0 1.4 1.4 5.4-5.3-5.4-5.3-1.4 1.4 3.9 3.9-3.9 3.9zM14.6 4.1l-1.2.4-4 15.2 1.2.3 4-15.9z"/></svg>',
		'layout'    => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3 3h8v8H3V3zm10 0h8v5h-8V3zM3 13h5v8H3v-8zm7 0h11v8H10v-8z"/></svg>',
		'joystick'  => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a4 4 0 0 0-4 4v2H6a4 4 0 0 0-4 4v2a6 6 0 0 0 6 6h8a6 6 0 0 0 6-6v-2a4 4 0 0 0-4-4h-2V6a4 4 0 0 0-4-4zm-1 9h2v2h2v2h-2v2h-2v-2H9v-2h2v-2z"/></svg>',
		'palette'   => '<svg class="tb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.49 2 2 6.49 2 12s4.49 10 10 10c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 8 6.5 8s1.5.67 1.5 1.5S7.33 11 6.5 11zm3-4C8.67 7 8 6.33 8 5.5S8.67 4 9.5 4s1.5.67 1.5 1.5S10.33 7 9.5 7zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 4 14.5 4s1.5.67 1.5 1.5S15.33 7 14.5 7zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 8 17.5 8s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Theme asset URL.
 *
 * @param string $path Relative path under assets/.
 * @return string
 */
function talbyte_asset( $path ) {
	$path = ltrim( $path, '/' );
	$base = get_template_directory() . '/assets/';
	$uri  = get_template_directory_uri() . '/assets/';
	$webp = preg_replace( '/\.(png|jpe?g)$/i', '.webp', $path );
	$file = $base . $path;
	if ( $webp && $webp !== $path ) {
		$webp_file = $base . $webp;
		if ( file_exists( $webp_file ) ) {
			$path = $webp;
			$file = $webp_file;
		}
	}
	$url = $uri . $path;
	if ( file_exists( $file ) ) {
		$url = add_query_arg( 'v', (string) filemtime( $file ), $url );
	}
	return $url;
}

/**
 * Resolve image URL from Meta Box / attachment ID / array / URL or default path.
 *
 * @param mixed  $image    Image value (ID, array with url, or URL string).
 * @param string $fallback Relative assets path.
 * @return string
 */
function talbyte_image_url( $image, $fallback ) {
	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return $image['url'];
	}
	if ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	if ( is_string( $image ) && $image !== '' && filter_var( $image, FILTER_VALIDATE_URL ) ) {
		return $image;
	}
	return talbyte_asset( $fallback );
}

/**
 * Wrap highlight words in a title with <span class="gradient"> or <span class="hl">.
 *
 * @param string $title     Plain title.
 * @param string $highlight Comma-separated words/phrases to highlight.
 * @param string $class     CSS class for highlights.
 * @return string Safe HTML.
 */
function talbyte_title_html( $title, $highlight = '', $class = 'gradient' ) {
	$title = (string) $title;
	if ( $highlight === '' ) {
		return esc_html( $title );
	}
	$parts  = array_filter( array_map( 'trim', explode( ',', $highlight ) ) );
	$result = esc_html( $title );
	$class  = sanitize_html_class( $class );
	foreach ( $parts as $part ) {
		$safe = esc_html( $part );
		if ( $safe === '' ) {
			continue;
		}
		$result = preg_replace(
			'/' . preg_quote( $safe, '/' ) . '/u',
			'<span class="' . $class . '">' . $safe . '</span>',
			$result,
			1
		);
	}
	return $result;
}

/**
 * Highlight comma-separated phrases inside a paragraph.
 *
 * @param string $text      Plain text.
 * @param string $highlight Comma-separated phrases.
 * @return string Safe HTML.
 */
function talbyte_highlight_html( $text, $highlight = '' ) {
	return talbyte_title_html( $text, $highlight, 'hl' );
}

/**
 * Default portfolio content — ashithmk.dev structure, Talha data.
 *
 * @return array<string,mixed>
 */
function talbyte_defaults() {
	return array(
		'seo_title'       => 'Muhammad Talha Qamar — Developer',
		'seo_description' => 'Muhammad Talha Qamar — Full Stack Developer building web apps with TypeScript, Next.js, WordPress, and Supabase, plus product landings and interactive sites.',
		'brand_first'     => 'TALHA',
		'brand_last'      => 'Q.',
		'display_name'    => 'Muhammad Talha Qamar',
		'email'           => 'qamitalha42@gmail.com',
		'github_url'      => 'https://github.com/Muhammad-Talha-Qamar',
		'github_label'    => 'Muhammad-Talha-Qamar',
		'linkedin_url'    => 'https://www.linkedin.com/in/m-talha-qamar-96765b435/',
		'linkedin_label'  => 'Talha Qamar',
		'gravatar_url'    => 'https://gravatar.com/cheerfulee407b233a',
		'gravatar_label'  => 'Gravatar',
		'logo_fallback'   => 'images/tq-mark.png',
		'bg_video'        => '',

		'intro_text'      => 'TALHA Q.',
		'hero_role'       => 'DEVELOPER',
		'hero_name_line1' => 'TALHA',
		'hero_name_line2' => 'Q.',
		'hero_subtitle'   => 'FULL STACK DEVELOPER',
		'hero_bio'        => "I'm Muhammad Talha Qamar — a Full Stack Developer building web apps with TypeScript, Next.js, WordPress, and Supabase, plus polished, responsive sites.",
		'hero_cta_label'  => 'EXPLORE MY WORK',
		'hero_cta_href'   => '#projects',
		'hero_talk_label' => "LET'S TALK",
		'hero_talk_href'  => '#contact',
		'hero_photo'      => 'images/main.jpg',
		'hero_stats'      => array(
			array( 'num' => '10+', 'label' => 'PROJECTS BUILT' ),
			array( 'num' => '13', 'label' => 'GITHUB REPOS' ),
			array( 'num' => '10+', 'label' => 'LIVE SITES' ),
			array( 'num' => '∞', 'label' => 'IDEAS' ),
		),

		'about_tag'       => 'ABOUT',
		'about_headline'  => 'I turn ideas into',
		'about_slot_words'=> 'products,websites,interfaces,experiences,games',
		'about_para_1'    => "Hi, I'm Muhammad Talha Qamar, a Full Stack Developer shipping polished web products. I turn ideas into working websites and interactive apps using TypeScript, Next.js, WordPress, PHP, and Supabase.",
		'about_para_1_hl' => 'Full Stack Developer,working websites and interactive apps,TypeScript, Next.js, WordPress, PHP, and Supabase',
		'about_para_2'    => 'From EV product landings and brand clones to recipe sites, ordering flows, and a split-screen driving game, I focus on clean layouts, fast performance, and interfaces that feel simple to use. Have a project in mind? Let’s talk and build it.',
		'about_para_2_hl' => 'clean layouts,fast performance,talk and build it',
		'about_facts'     => array(
			array( 'label' => 'Role', 'value' => 'Full Stack Developer' ),
			array( 'label' => 'Focus', 'value' => 'Web & Interfaces' ),
			array( 'label' => 'Main stack', 'value' => 'TS · Next.js · WP · Supabase' ),
			array( 'label' => 'Profiles', 'value' => 'GitHub · LinkedIn · Gravatar' ),
		),

		'projects_title'  => 'THE BUILD LOG',
		'projects_lead'   => 'Open a project to explore the live build — clones, product sites, apps, and games on talbyte.com.',
		'projects_lead_highlight' => 'talbyte.com',

		'skills_title'    => 'TECH ARSENAL',
		'skills_groups'   => array(
			array(
				'num'   => '01',
				'title' => 'LANGUAGES',
				'items' => array( 'HTML5', 'CSS', 'JavaScript', 'TypeScript', 'PHP', 'Node.js' ),
			),
			array(
				'num'   => '02',
				'title' => 'PLATFORM',
				'items' => array( 'Next.js', 'React', 'WordPress', 'Supabase', 'PostgreSQL', 'REST APIs' ),
			),
			array(
				'num'   => '03',
				'title' => 'TOOLS',
				'items' => array( 'Git', 'GitHub', 'VS Code', 'Hostinger' ),
			),
		),
		'skills_tagline'  => 'IDEA → BUILD → SHIP.',

		'services_title'  => 'WHAT I BUILD',
		'services'        => array(
			array(
				'num'   => '01',
				'title' => 'FULL STACK DEVELOPMENT',
				'note'  => 'TypeScript, Next.js, WordPress, and database-backed apps.',
			),
			array(
				'num'   => '02',
				'title' => 'LANDING PAGES & CLONES',
				'note'  => 'High-fidelity marketing sites and brand recreations that convert.',
			),
			array(
				'num'   => '03',
				'title' => 'INTERACTIVE WEB APPS',
				'note'  => 'Games, dashboards, and product UIs with real interaction.',
			),
			array(
				'num'   => '04',
				'title' => 'INTERFACE DESIGN',
				'note'  => 'Simple, user-friendly layouts that look sharp on every screen.',
			),
		),

		'contact_title'   => "LET'S BUILD SOMETHING",
		'contact_lead'    => 'Have a project in mind, a question, or just want to connect? Feel free to drop a message!',
		'contact_aside'   => 'SEND MESSAGE',
		'form_name_label' => 'Your Name',
		'form_email_label'=> 'Your Email',
		'form_message_label' => 'Your Message',
		'form_submit'     => 'SEND MESSAGE',
	);
}

/**
 * Default projects for seeding / fallback carousel.
 *
 * @return array<int,array<string,string>>
 */
function talbyte_default_projects() {
	return array(
		array(
			'title'       => 'LIFEPILOT',
			'highlight'   => '',
			'tag'         => 'App',
			'description' => 'Private tasks and checklists app with account-based sign-in — a personal productivity companion.',
			'url'         => 'https://lifepilot.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/LifePilot-Manager',
			'thumb'       => 'images/thumbs/lifepilot.jpg',
			'alt'         => 'LifePilot homepage',
			'tech'        => 'TypeScript,Next.js,Supabase',
			'cta'         => 'LIVE DEMO',
		),
		array(
			'title'       => 'DUAL COP',
			'highlight'   => '',
			'tag'         => 'Web Game',
			'description' => 'Getaway driving game with nitro, heat meters, and split-screen play — built as a full browser experience.',
			'url'         => 'https://dual-cop.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/BLACKTOP_DUAL_Game',
			'thumb'       => 'images/thumbs/dual-cop.jpg',
			'alt'         => 'Dual Cop Game homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE DEMO',
		),
		array(
			'title'       => 'SAFFRON KITCHEN',
			'highlight'   => '',
			'tag'         => 'Recipes',
			'description' => 'Recipe website for appetizers, mains, drinks, and desserts with a warm, food-first UI.',
			'url'         => 'https://saffron-kitchen.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/Saffron-Kitchen',
			'thumb'       => 'images/thumbs/saffron-kitchen.jpg',
			'alt'         => 'Saffron Kitchen homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE SITE',
		),
		array(
			'title'       => 'BYD DOLPHIN SURF',
			'highlight'   => '',
			'tag'         => 'Product',
			'description' => 'Ocean Series EV landing with hero storytelling, model pages, and product-focused motion.',
			'url'         => 'https://byd.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/BYD-Dolphin-Surf-website',
			'thumb'       => 'images/thumbs/byd.jpg',
			'alt'         => 'BYD Dolphin Surf homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE SITE',
		),
		array(
			'title'       => 'SMIT PORTAL',
			'highlight'   => '',
			'tag'         => 'Education',
			'description' => 'Saylani Mass IT Training site with courses, enrollment flow, and a clean institutional layout.',
			'url'         => 'https://smit.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/SMIT-Clone-Website',
			'thumb'       => 'images/thumbs/smit.jpg',
			'alt'         => 'SMIT homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE SITE',
		),
		array(
			'title'       => 'MIRAGE WORKS',
			'highlight'   => '',
			'tag'         => 'Business',
			'description' => 'Accounting and outsourcing brand site with solutions, insight pages, and corporate polish.',
			'url'         => 'https://mirage-works.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/MirageWorks-Clone-Landing-page',
			'thumb'       => 'images/thumbs/mirage-works.jpg',
			'alt'         => 'Mirage Works homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE SITE',
		),
		array(
			'title'       => 'SYSTEMS LIMITED',
			'highlight'   => '',
			'tag'         => 'Corporate',
			'description' => 'IT consulting and AI transformation corporate landing experience with enterprise tone.',
			'url'         => 'https://systems-website.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/Systems-Website',
			'thumb'       => 'images/thumbs/systems-website.jpg',
			'alt'         => 'Systems Limited homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE SITE',
		),
		array(
			'title'       => 'FOODPANDA',
			'highlight'   => '',
			'tag'         => 'Clone',
			'description' => 'Food delivery UI with address search, categories, and partner flows rebuilt from scratch.',
			'url'         => 'https://foodpanda.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/Foodpanda-Landing-Page',
			'thumb'       => 'images/thumbs/foodpanda.jpg',
			'alt'         => 'foodpanda homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE DEMO',
		),
		array(
			'title'       => 'KFC ORDERING',
			'highlight'   => '',
			'tag'         => 'Clone',
			'description' => 'Menu browsing, buckets, merch, and reorder-style checkout UI for a fast-food experience.',
			'url'         => 'https://kfc.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/KFC-Clone',
			'thumb'       => 'images/thumbs/kfc.jpg',
			'alt'         => 'KFC web app homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE DEMO',
		),
		array(
			'title'       => 'OLX CLONE',
			'highlight'   => '',
			'tag'         => 'Clone',
			'description' => 'Buy and sell classifieds — categories, search, and listing flows for a marketplace UI.',
			'url'         => 'https://olx.talbyte.com/',
			'repo'        => 'https://github.com/Muhammad-Talha-Qamar/olx-website-assignment',
			'thumb'       => 'images/thumbs/olx.jpg',
			'alt'         => 'OLX homepage',
			'tech'        => 'HTML,CSS,JavaScript',
			'cta'         => 'LIVE DEMO',
		),
	);
}

/**
 * Look up a default project row by title.
 *
 * @param string $title Project title.
 * @return array<string,string>|null
 */
function talbyte_default_project_by_title( $title ) {
	foreach ( talbyte_default_projects() as $project ) {
		if ( isset( $project['title'] ) && strcasecmp( (string) $project['title'], (string) $title ) === 0 ) {
			return $project;
		}
	}
	return null;
}

/**
 * Map a tech label to a skills-bench icon id.
 *
 * @param string $label Tech pill text.
 * @return string
 */
function talbyte_bench_skill_id( $label ) {
	$key = strtolower( trim( (string) $label ) );
	$key = str_replace( array( '.', ' ' ), '', $key );
	$map = array(
		'html'        => 'html',
		'html5'       => 'html',
		'css'         => 'css',
		'javascript'  => 'js',
		'js'          => 'js',
		'typescript'  => 'ts',
		'ts'          => 'ts',
		'php'         => 'php',
		'nodejs'      => 'node',
		'node'        => 'node',
		'nextjs'      => 'next',
		'next'        => 'next',
		'react'       => 'react',
		'wordpress'   => 'wordpress',
		'supabase'    => 'supabase',
		'postgresql'  => 'postgres',
		'postgres'    => 'postgres',
		'restapis'    => 'api',
		'restapi'     => 'api',
		'api'         => 'api',
		'git'         => 'git',
		'github'      => 'github',
		'vscode'      => 'vscode',
		'cursor'      => 'cursor',
		'hostinger'   => 'hostinger',
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : '';
}

/**
 * Skill ids shown when a project is selected on the build bench.
 *
 * @param string $title Project title.
 * @param string $tech  Comma-separated tech pills.
 * @return array<int,string>
 */
function talbyte_bench_skills_for_project( $title, $tech ) {
	$tools = array( 'git', 'github', 'vscode', 'cursor', 'hostinger' );
	$front = array_merge( array( 'html', 'css', 'js' ), $tools );
	$hay   = strtolower( (string) $title );

	if ( false !== strpos( $hay, 'lifepilot' ) ) {
		return array_merge( array( 'ts', 'next', 'react', 'node', 'supabase', 'postgres', 'api' ), $tools );
	}
	if ( false !== strpos( $hay, 'talbyte' ) ) {
		return array_merge( array( 'html', 'css', 'js', 'php', 'wordpress' ), $tools );
	}

	$ids = array();
	foreach ( preg_split( '/\s*,\s*/', (string) $tech ) as $label ) {
		$id = talbyte_bench_skill_id( $label );
		if ( $id && ! in_array( $id, $ids, true ) ) {
			$ids[] = $id;
		}
	}
	if ( empty( $ids ) || $ids === array( 'html', 'css', 'js' ) ) {
		return $front;
	}
	foreach ( $tools as $tool ) {
		if ( ! in_array( $tool, $ids, true ) ) {
			$ids[] = $tool;
		}
	}
	return $ids;
}

/**
 * Projects rendered by the skills build bench.
 *
 * @return array<int,array<string,mixed>>
 */
function talbyte_bench_projects() {
	$query = new WP_Query(
		array(
			'post_type'      => 'portfolio_project',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);

	$rows = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid   = get_the_ID();
			$thumb = '';
			if ( has_post_thumbnail( $pid ) ) {
				$thumb = get_the_post_thumbnail_url( $pid, 'large' );
			}
			if ( ! $thumb ) {
				$fallback = get_post_meta( $pid, '_talbyte_thumb', true );
				$thumb    = $fallback ? talbyte_asset( $fallback ) : '';
			}
			$tech        = talbyte_project_meta( $pid, 'project_tech', '' );
			$default_row = talbyte_default_project_by_title( get_the_title() );
			if ( ! $tech && is_array( $default_row ) && ! empty( $default_row['tech'] ) ) {
				$tech = $default_row['tech'];
			}
			if ( ! $thumb && is_array( $default_row ) && ! empty( $default_row['thumb'] ) ) {
				$thumb = talbyte_asset( $default_row['thumb'] );
			}
			$rows[] = array(
				'title'       => get_the_title(),
				'tag'         => talbyte_project_meta( $pid, 'project_tag', '' ),
				'description' => talbyte_project_meta( $pid, 'project_description', '' ),
				'url'         => talbyte_project_meta( $pid, 'project_url', '#' ),
				'thumb'       => $thumb,
				'tech'        => $tech,
			);
		}
		wp_reset_postdata();
	}

	if ( empty( $rows ) ) {
		foreach ( talbyte_default_projects() as $project ) {
			$rows[] = array(
				'title'       => $project['title'],
				'tag'         => $project['tag'],
				'description' => $project['description'],
				'url'         => $project['url'],
				'thumb'       => talbyte_asset( $project['thumb'] ),
				'tech'        => isset( $project['tech'] ) ? $project['tech'] : '',
			);
		}
	}

	$bench = array();
	foreach ( $rows as $row ) {
		$title = (string) $row['title'];
		$url   = (string) $row['url'];
		$item  = array(
			'id'     => sanitize_title( $title ),
			'name'   => strtoupper( $title ),
			'tag'    => strtoupper( (string) $row['tag'] ),
			'blurb'  => (string) $row['description'],
			'url'    => $url ? $url : '#',
			'image'  => (string) $row['thumb'],
			'skills' => talbyte_bench_skills_for_project( $title, (string) $row['tech'] ),
		);
		if ( false !== stripos( $title, 'lifepilot' ) || false !== stripos( $url, 'lifepilot' ) ) {
			$item['logo'] = talbyte_asset( 'images/skills/lifepilot-icon.svg' );
			$item['aura'] = talbyte_asset( 'images/skills/lifepilot-aura.webp' );
		}
		$bench[] = $item;
	}

	$bench[] = array(
		'id'     => 'talbyte',
		'name'   => 'TALBYTE.COM',
		'tag'    => 'WORDPRESS',
		'blurb'  => 'This portfolio, running as a WordPress theme.',
		'url'    => home_url( '/' ),
		'image'  => talbyte_asset( 'images/main.jpg' ),
		'skills' => talbyte_bench_skills_for_project( 'talbyte', '' ),
	);

	return $bench;
}

/**
 * Unique image URLs used by project cards and the skills bench.
 *
 * @return string[]
 */
function talbyte_portfolio_image_urls() {
	$urls = array();
	foreach ( talbyte_bench_projects() as $project ) {
		foreach ( array( 'image', 'logo', 'aura' ) as $key ) {
			if ( ! empty( $project[ $key ] ) ) {
				$urls[] = (string) $project[ $key ];
			}
		}
	}
	return array_values( array_unique( $urls ) );
}

/**
 * MIME type for a theme image URL.
 *
 * @param string $url Image URL.
 * @return string
 */
function talbyte_image_mime( $url ) {
	$path = strtolower( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	if ( str_ends_with( $path, '.webp' ) ) {
		return 'image/webp';
	}
	if ( str_ends_with( $path, '.svg' ) ) {
		return 'image/svg+xml';
	}
	if ( str_ends_with( $path, '.png' ) ) {
		return 'image/png';
	}
	return 'image/jpeg';
}

<?php
/**
 * Talbyte Portfolio theme bootstrap.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

define( 'TALBYTE_THEME_VERSION', '2.5.5' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/cpt-project.php';
require_once get_template_directory() . '/inc/meta-box-fields.php';
require_once get_template_directory() . '/inc/seed.php';

add_action( 'after_setup_theme', 'talbyte_theme_setup' );
add_action( 'wp_enqueue_scripts', 'talbyte_enqueue_assets' );
add_action( 'wp_enqueue_scripts', 'talbyte_dequeue_bloat', 100 );
add_action( 'wp_footer', 'talbyte_dequeue_bloat', 1 );
add_filter( 'document_title_parts', 'talbyte_document_title' );
add_action( 'wp_head', 'talbyte_meta_description', 1 );
add_filter( 'emoji_svg_url', '__return_false' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

/**
 * Theme supports.
 */
function talbyte_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}

/**
 * Prefer minified dist assets from `npm run build` when present.
 *
 * @param string $source Relative path under assets/ (e.g. style.css).
 * @param string $built  Relative path under assets/dist/ (e.g. style.min.css).
 * @return string Relative assets path to enqueue.
 */
function talbyte_asset_file( $source, $built ) {
	$built_path = get_template_directory() . '/assets/' . ltrim( $built, '/' );
	if ( file_exists( $built_path ) ) {
		return ltrim( $built, '/' );
	}
	return ltrim( $source, '/' );
}

/**
 * Enqueue design CSS/JS + CDN libs.
 */
function talbyte_enqueue_assets() {
	$uri = get_template_directory_uri() . '/assets';
	$ver = TALBYTE_THEME_VERSION;

	$css      = talbyte_asset_file( 'style.css', 'dist/style.min.css' );
	$js_main  = talbyte_asset_file( 'main.js', 'dist/main.min.js' );
	$js_intro = talbyte_asset_file( 'intro-loader.js', 'dist/intro-loader.min.js' );
	$js_leaves = talbyte_asset_file( 'falling-leaves.js', 'dist/falling-leaves.min.js' );
	$js_grid   = talbyte_asset_file( 'interactive-grid.js', 'dist/interactive-grid.min.js' );
	$js_water  = talbyte_asset_file( 'hero-water-type.js', 'dist/hero-water-type.min.js' );
	$js_touch_type = talbyte_asset_file( 'hero-touch-type.js', 'dist/hero-touch-type.min.js' );
	$js_touch  = talbyte_asset_file( 'touch-motion.js', 'dist/touch-motion.min.js' );
	$js_fx     = talbyte_asset_file( 'scroll-fx.js', 'dist/scroll-fx.min.js' );
	$js_dial   = talbyte_asset_file( 'scroll-dial.js', 'dist/scroll-dial.min.js' );
	$js_bench  = talbyte_asset_file( 'skills-bench.js', 'dist/skills-bench.min.js' );
	$js_heads  = talbyte_asset_file( 'heading-type.js', 'dist/heading-type.min.js' );

	// Bust browser/CDN CSS cache whenever the built file changes.
	$css_path = get_template_directory() . '/assets/' . $css;
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : $ver;

	// Subset to weights actually used by the theme CSS (no italic / unused 500s).
	wp_enqueue_style(
		'talbyte-fonts',
		'https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=Caveat:wght@600&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'talbyte-portfolio', $uri . '/' . $css, array( 'talbyte-fonts' ), $css_ver );

	$js_ver = static function ( $relative ) use ( $ver ) {
		$path = get_template_directory() . '/assets/' . ltrim( $relative, '/' );
		return file_exists( $path ) ? (string) filemtime( $path ) : $ver;
	};

	wp_enqueue_script( 'talbyte-intro', $uri . '/' . $js_intro, array(), $js_ver( $js_intro ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	if ( ! wp_is_mobile() ) {
		wp_enqueue_script( 'talbyte-grid', $uri . '/' . $js_grid, array(), $js_ver( $js_grid ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_enqueue_script( 'talbyte-water-type', $uri . '/' . $js_water, array(), $js_ver( $js_water ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	wp_enqueue_script( 'talbyte-touch-type', $uri . '/' . $js_touch_type, array(), $js_ver( $js_touch_type ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-touch-motion', $uri . '/' . $js_touch, array(), $js_ver( $js_touch ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-main', $uri . '/' . $js_main, array(), $js_ver( $js_main ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-leaves', $uri . '/' . $js_leaves, array(), $js_ver( $js_leaves ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-scroll-fx', $uri . '/' . $js_fx, array(), $js_ver( $js_fx ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-scroll-dial', $uri . '/' . $js_dial, array(), $js_ver( $js_dial ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-skills-bench', $uri . '/' . $js_bench, array(), $js_ver( $js_bench ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_enqueue_script( 'talbyte-heading-type', $uri . '/' . $js_heads, array(), $js_ver( $js_heads ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	$d     = talbyte_defaults();
	$email = talbyte_option( 'email', $d['email'] );
	$intro = talbyte_option( 'intro_text', $d['intro_text'] );

	wp_localize_script(
		'talbyte-intro',
		'talbyteIntro',
		array(
			'text' => (string) $intro,
		)
	);

	wp_localize_script(
		'talbyte-main',
		'talbytePortfolio',
		array(
			'contactEmail' => $email,
		)
	);

	wp_localize_script(
		'talbyte-skills-bench',
		'talbyteSkillsBench',
		array(
			'projects' => talbyte_bench_projects(),
		)
	);
}

/**
 * Faster first connection to CDN + preload theme CSS.
 */
add_action( 'wp_head', 'talbyte_resource_hints', 1 );

/**
 * Print preconnect / preload hints.
 */
function talbyte_resource_hints() {
	$css      = talbyte_asset_file( 'style.css', 'dist/style.min.css' );
	$css_path = get_template_directory() . '/assets/' . $css;
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : TALBYTE_THEME_VERSION;
	$href     = get_template_directory_uri() . '/assets/' . $css . '?ver=' . rawurlencode( $css_ver );
	$hero = talbyte_image_url( talbyte_option( 'hero_photo', null ), talbyte_defaults()['hero_photo'] );
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
	echo '<link rel="preload" href="' . esc_url( $href ) . '" as="style" />' . "\n";
	if ( $hero ) {
		$type = str_ends_with( strtolower( wp_parse_url( $hero, PHP_URL_PATH ) ?: '' ), '.webp' ) ? 'image/webp' : 'image/jpeg';
		echo '<link rel="preload" href="' . esc_url( $hero ) . '" as="image" type="' . esc_attr( $type ) . '" fetchpriority="high" />' . "\n";
	}

	if ( ! is_front_page() ) {
		return;
	}

	foreach ( talbyte_portfolio_image_urls() as $url ) {
		if ( $hero && $url === $hero ) {
			continue;
		}
		echo '<link rel="preload" href="' . esc_url( $url ) . '" as="image" type="' . esc_attr( talbyte_image_mime( $url ) ) . '" />' . "\n";
	}
}

/**
 * Strip WordPress / Hostinger front-end bloat that causes jank.
 */
function talbyte_dequeue_bloat() {
	if ( is_admin() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'wc-blocks-style' );

	wp_dequeue_script( 'wp-embed' );
	wp_deregister_script( 'wp-embed' );

	// Hostinger Reach chat embed — heavy and unrelated to the portfolio UI.
	wp_dequeue_script( 'hostinger-reach-tracking' );
	wp_dequeue_script( 'hostinger-reach' );
	wp_dequeue_script( 'hostinger-reach-frontend' );
	wp_dequeue_style( 'hostinger-reach' );

	wp_dequeue_script( 'hostinger-frontend' );
	wp_dequeue_style( 'hostinger-frontend' );
}

/**
 * SEO title from options.
 *
 * @param array $parts Title parts.
 * @return array
 */
function talbyte_document_title( $parts ) {
	if ( is_front_page() ) {
		$d = talbyte_defaults();
		$parts['title'] = talbyte_option( 'seo_title', $d['seo_title'] );
		unset( $parts['tagline'], $parts['site'] );
	}
	return $parts;
}

/**
 * Meta description.
 */
function talbyte_meta_description() {
	if ( ! is_front_page() ) {
		return;
	}
	$d = talbyte_defaults();
	$desc = talbyte_option( 'seo_description', $d['seo_description'] );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
	echo '<meta name="theme-color" content="#050816" id="theme-color" />' . "\n";
}

/**
 * Project meta with Meta Box or post_meta fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @param mixed  $default Default.
 * @return mixed
 */
function talbyte_project_meta( $post_id, $key, $default = '' ) {
	$value = talbyte_field( $key, $post_id, null );
	if ( $value !== null && $value !== false && $value !== '' ) {
		return $value;
	}
	$meta = get_post_meta( $post_id, $key, true );
	return $meta !== '' && $meta !== null ? $meta : $default;
}

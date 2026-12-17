<?php
/**
 * Verto Core – child theme of Hello Elementor.
 *
 * One repo serves all four sites (Verto Group, Edison Lux, Vertek, ModulR).
 * Each site declares which brand it is via the `verto_brand` option
 * (Settings → General → Verto Brand, added below) or a VERTO_BRAND
 * constant in wp-config.php. The brand determines which token stylesheet
 * and font set load – everything else is shared.
 */

defined( 'ABSPATH' ) || exit;

const VERTO_BRANDS = [ 'verto', 'edison-lux', 'vertek', 'modulr' ];

function verto_current_brand(): string {
	if ( defined( 'VERTO_BRAND' ) && in_array( VERTO_BRAND, VERTO_BRANDS, true ) ) {
		return VERTO_BRAND;
	}
	$opt = get_option( 'verto_brand', 'verto' );
	return in_array( $opt, VERTO_BRANDS, true ) ? $opt : 'verto';
}

/**
 * Favicons (Dec 2026): per-brand icon set shipped with the theme - the gold
 * V on navy for the group, the brand avatar marks for the three brand sites.
 * A Site Icon set in the customiser takes precedence (WP prints its own
 * tags, so we stand down).
 */
function verto_favicon_tags(): void {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$base = get_stylesheet_directory_uri() . '/assets/img/favicons/' . verto_current_brand();
	$v    = rawurlencode( (string) wp_get_theme()->get( 'Version' ) );
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . '-favicon-32.png?v=' . $v ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $base . '-favicon-16.png?v=' . $v ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $base . '-favicon-192.png?v=' . $v ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $base . '-apple-touch-icon.png?v=' . $v ) . '">' . "\n";
	echo '<link rel="shortcut icon" href="' . esc_url( $base . '.ico?v=' . $v ) . '">' . "\n";
}
// Front end, wp-admin and the login screen all carry the brand favicon
// (wp_head alone left admin tabs on the browser's letter fallback).
add_action( 'wp_head', 'verto_favicon_tags', 5 );
add_action( 'admin_head', 'verto_favicon_tags', 5 );
add_action( 'login_head', 'verto_favicon_tags', 5 );

/** Google Fonts per brand (guideline typography). */
function verto_font_url(): string {
	$sets = [
		'verto'      => 'family=Sora:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700',
		'edison-lux' => 'family=Jost:wght@300;400;500;600&family=Inter:wght@300;400;500;600',
		'vertek'     => 'family=Saira:wght@400;500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500',
		'modulr'     => 'family=Montserrat:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600',
	];
	return 'https://fonts.googleapis.com/css2?' . $sets[ verto_current_brand() ] . '&display=swap';
}

add_action( 'wp_enqueue_scripts', function () {
	$brand = verto_current_brand();
	$dir   = get_stylesheet_directory_uri();
	$ver   = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'verto-fonts', verto_font_url(), [], null );
	wp_enqueue_style( 'verto-tokens', "$dir/assets/css/tokens-$brand.css", [], $ver );
	wp_enqueue_style( 'verto-ui', "$dir/assets/css/verto-ui.css", [ 'verto-tokens' ], $ver );
	wp_enqueue_script( 'verto-effects', "$dir/assets/js/verto-effects.js", [], $ver, [ 'strategy' => 'defer' ] );
}, 20 );

/** Brand attribute on <body> so shared CSS can brand-scope if needed. */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'verto-brand-' . verto_current_brand();
	return $classes;
} );

/** Settings → General → Verto Brand selector. */
add_action( 'admin_init', function () {
	register_setting( 'general', 'verto_brand', [
		'type'              => 'string',
		'default'           => 'verto',
		'sanitize_callback' => fn( $v ) => in_array( $v, VERTO_BRANDS, true ) ? $v : 'verto',
	] );
	add_settings_field( 'verto_brand', 'Verto Brand', function () {
		$current = verto_current_brand();
		echo '<select name="verto_brand" ' . ( defined( 'VERTO_BRAND' ) ? 'disabled' : '' ) . '>';
		foreach ( VERTO_BRANDS as $b ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $b ), selected( $current, $b, false ), esc_html( $b ) );
		}
		echo '</select>';
		if ( defined( 'VERTO_BRAND' ) ) {
			echo '<p class="description">Locked by VERTO_BRAND constant in wp-config.php</p>';
		}
	}, 'general' );
} );

/** Menu location used by the coded header/footer. */
add_action( 'after_setup_theme', function () {
	register_nav_menus( [ 'verto-primary' => 'Verto Primary' ] );
} );

/**
 * Cross-site brand URLs. Staging defaults below; when the production domains
 * go live, set the 'verto_brand_urls' option (or use the filter) – one place.
 */
function verto_brand_url( string $brand ): string {
	$defaults = [
		// Go-live (Nov 2026): production domains, non-www. The group link
		// points at vertopeople.com – the live group presence, and the
		// domain the new group site takes over at its own cutover.
		'verto'      => 'https://vertopeople.com',
		'edison-lux' => 'https://edison-lux.com',
		'modulr'     => 'https://modulrglobal.com',
		'vertek'     => 'https://vertekglobal.com',
	];
	$urls = wp_parse_args( (array) get_option( 'verto_brand_urls', [] ), $defaults );
	$urls = apply_filters( 'verto/brand_urls', $urls );
	return $urls[ $brand ] ?? '#';
}

/**
 * Dec 2026 (Simon): the group site has no client-jobs board, so /jobs
 * redirects to /careers/ (301). Brand sites keep their real /jobs pages.
 */
add_action( 'template_redirect', function () {
	if ( 'verto' !== verto_current_brand() ) return;
	$path = untrailingslashit( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
	if ( '/jobs' === $path ) {
		wp_safe_redirect( home_url( '/careers/' ), 301 );
		exit;
	}
} );

/**
 * Dec 2026 (Alex): unlisted pages (Terms of Business, interview guides)
 * carry a _verto_noindex meta; keep them out of search engines and the
 * WP sitemap. They stay reachable only by direct link.
 */
add_action( 'wp_head', function () {
	if ( is_singular() && get_post_meta( get_queried_object_id(), '_verto_noindex', true ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}, 1 );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args ) {
	$args['meta_query'] = array_merge( $args['meta_query'] ?? [], [ [ 'key' => '_verto_noindex', 'compare' => 'NOT EXISTS' ] ] );
	return $args;
} );

/**
 * Dec 2026 (Alex): "how do we get the adverts looking consistent?" Vincere
 * descriptions arrive with whatever markup each consultant pasted in, so
 * job adverts render through this normaliser: inline styling and stray
 * wrappers go, headings flatten to h3, and the page typography does the
 * rest. True consistency of wording still needs a shared advert template
 * in Vincere; this fixes the visual side.
 */
function verto_job_clean_html( string $html ): string {
	// strip presentational attributes
	$html = preg_replace( '/\s(?:style|class|id|dir|lang|align|face|color|size)="[^"]*"/i', '', $html );
	// unwrap span/font/div wrappers but keep their text
	$html = preg_replace( '/<\/?(?:span|font)[^>]*>/i', '', $html );
	// legacy tags to semantic ones
	$html = preg_replace( '/<(\/?)b>/i', '<$1strong>', $html );
	$html = preg_replace( '/<(\/?)i>/i', '<$1em>', $html );
	// all heading levels flatten to h3 so no advert shouts louder than another
	$html = preg_replace( '/<(\/?)h[1-6]>/i', '<$1h3>', $html );
	// collapse runs of breaks and empty paragraphs
	$html = preg_replace( '/(?:<br[^>]*>\s*){2,}/i', '<br />', $html );
	$html = preg_replace( '/<p>(?:\s|&nbsp;|<br[^>]*>)*<\/p>/i', '', $html );
	return $html;
}

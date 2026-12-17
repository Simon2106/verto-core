<?php
/**
 * Plugin Name: Verto Widgets
 * Plugin URI: https://github.com/Simon2106/verto-core
 * Description: Custom Elementor widgets for the Verto site family – V-mask media hero, line-by-line title reveal, and the Vincere jobs-board wrapper.
 * Version: 0.22.118
 * Requires Plugins: elementor
 * Author: ICE
 */

defined( 'ABSPATH' ) || exit;

define( 'VERTO_WIDGETS_VERSION', '0.22.118' );

/**
 * Compact services band for the brand sites: the FOUR Verto engagement
 * models (Engage / Exclusive / Contingent / Contract), linking through
 * to /clients. Shared by the installer (Home / About / Candidates pages,
 * via the HTML widget) and the theme's brand Insights template (home.php).
 * The Clients page IS the services page, so the band is skipped there.
 * No fees or percentages on the site (see CLIENT-NEEDS.md).
 */
function verto_services_band_html(): string {
	// Round 17 (Nov 2026, Alex/Dan): Engage summarises the new USP breakdown,
	// Contract carries the new contractor copy, Contingent drops "The classic
	// model" and moves to the end (Engage / Exclusive / Contract / Contingent).
	$models = [
		[ 'Verto Engage', 'A true partnership',           'Our flagship model with a 100% success rate: a performance guarantee, a 6-month replacement guarantee, dedicated resources with priority delivery, and co-branded adverts promoted to our 35,000 LinkedIn followers.', 'Our flagship' ],
		[ 'Exclusive',    'One search, one trusted partner', 'We commit senior resource to an exclusive brief and you get a faster, deeper shortlist without managing multiple agencies.', '' ],
		[ 'Contract',     'Interim & project specialists','Skilled contractors and interim professionals supporting business-critical operations, project delivery and changing workforce demands – compliantly engaged and ready fast.', '' ],
		[ 'Contingent',   'No hire, no fee',              'We search, you interview, and a fee applies only when you hire. Backed by a free-replacement guarantee.', '' ],
	];
	$cards = '';
	foreach ( $models as $i => [ $title, $kicker, $body, $badge ] ) {
		$cards .= '<a class="verto-services__card' . ( $badge ? ' verto-services__card--lead' : '' ) . '" href="/clients">'
			. '<span class="verto-services__bar" style="background:var(--brand);"></span>'
			. ( $badge ? '<span class="verto-services__badge">' . esc_html( $badge ) . '</span>' : '' )
			. '<span class="verto-services__kicker">' . esc_html( $kicker ) . '</span>'
			. '<span class="verto-services__title">' . esc_html( $title ) . '</span>'
			. '<span class="verto-services__body">' . esc_html( $body ) . '</span>'
			. '</a>';
	}
	return '<div class="verto-services">'
		. '<div class="container-wide">'
		. '<div class="verto-services__head">'
		. '<div class="vbs-asplit__kick"><span class="vbs-dash" style="background:var(--brand);"></span><span class="vbs-kicker" style="color:var(--brand);">Our solutions</span></div>'
		. '<a class="verto-services__link" style="color:var(--brand);" href="/clients">How we work &rarr;</a>'
		. '</div>'
		. '<div class="verto-services__grid">' . $cards . '</div>'
		. '</div></div>';
}

require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/installer.php';
require_once __DIR__ . '/includes/vincere.php';
require_once __DIR__ . '/includes/applications.php';
require_once __DIR__ . '/includes/linkedin.php';

add_action( 'elementor/widgets/register', function ( $widgets_manager ) {
	require_once __DIR__ . '/widgets/title-reveal.php';
	require_once __DIR__ . '/widgets/v-mask-media.php';
	require_once __DIR__ . '/widgets/jobs-board.php';
	require_once __DIR__ . '/widgets/hero.php';
	require_once __DIR__ . '/widgets/brand-tiles.php';
	require_once __DIR__ . '/widgets/values.php';
	require_once __DIR__ . '/widgets/quotes.php';
	require_once __DIR__ . '/widgets/section-intro.php';
	require_once __DIR__ . '/widgets/awards-strip.php';
	require_once __DIR__ . '/widgets/posts-grid.php';
	require_once __DIR__ . '/widgets/timeline.php';
	require_once __DIR__ . '/widgets/principles.php';
	require_once __DIR__ . '/widgets/footprint.php';
	require_once __DIR__ . '/widgets/team-grid.php';
	require_once __DIR__ . '/widgets/socials-embed.php';
	require_once __DIR__ . '/widgets/perks.php';
	require_once __DIR__ . '/widgets/brand-hero.php';
	require_once __DIR__ . '/widgets/feature-row.php';
	require_once __DIR__ . '/widgets/about-split.php';
	require_once __DIR__ . '/widgets/specialisms.php';
	require_once __DIR__ . '/widgets/sector-coverage.php';
	require_once __DIR__ . '/widgets/logo-marquee.php';
	require_once __DIR__ . '/widgets/audience-cards.php';
	require_once __DIR__ . '/widgets/process-rail.php';
	require_once __DIR__ . '/widgets/chip-grid.php';
	require_once __DIR__ . '/widgets/quote-band.php';
	require_once __DIR__ . '/widgets/proof-list.php';
	require_once __DIR__ . '/widgets/cta-band.php';
	require_once __DIR__ . '/widgets/collage.php';
	require_once __DIR__ . '/widgets/values-accordion.php';
	require_once __DIR__ . '/widgets/salesdays-mosaic.php';
	require_once __DIR__ . '/widgets/specialist-band.php';
	require_once __DIR__ . '/widgets/tob-viewer.php';
	require_once __DIR__ . '/widgets/guides-viewer.php';

	$widgets_manager->register( new \Verto_Widget_Tob_Viewer() );
	$widgets_manager->register( new \Verto_Widget_Guides_Viewer() );
	$widgets_manager->register( new \Verto_Widget_Title_Reveal() );
	$widgets_manager->register( new \Verto_Widget_V_Mask_Media() );
	$widgets_manager->register( new \Verto_Widget_Jobs_Board() );
	$widgets_manager->register( new \Verto_Widget_Hero() );
	$widgets_manager->register( new \Verto_Widget_Brand_Tiles() );
	$widgets_manager->register( new \Verto_Widget_Values() );
	$widgets_manager->register( new \Verto_Widget_Quotes() );
	$widgets_manager->register( new \Verto_Widget_Section_Intro() );
	$widgets_manager->register( new \Verto_Widget_Awards_Strip() );
	$widgets_manager->register( new \Verto_Widget_Posts_Grid() );
	$widgets_manager->register( new \Verto_Widget_Timeline() );
	$widgets_manager->register( new \Verto_Widget_Principles() );
	$widgets_manager->register( new \Verto_Widget_Footprint() );
	$widgets_manager->register( new \Verto_Widget_Team_Grid() );
	$widgets_manager->register( new \Verto_Widget_Socials() );
	$widgets_manager->register( new \Verto_Widget_Perks() );
	$widgets_manager->register( new \Verto_Widget_Brand_Hero() );
	$widgets_manager->register( new \Verto_Widget_Feature_Row() );
	$widgets_manager->register( new \Verto_Widget_About_Split() );
	$widgets_manager->register( new \Verto_Widget_Specialisms() );
	$widgets_manager->register( new \Verto_Widget_Sector_Coverage() );
	$widgets_manager->register( new \Verto_Widget_Logo_Marquee() );
	$widgets_manager->register( new \Verto_Widget_Audience_Cards() );
	$widgets_manager->register( new \Verto_Widget_Process_Rail() );
	$widgets_manager->register( new \Verto_Widget_Chip_Grid() );
	$widgets_manager->register( new \Verto_Widget_Quote_Band() );
	$widgets_manager->register( new \Verto_Widget_Proof_List() );
	$widgets_manager->register( new \Verto_Widget_Cta_Band() );
	$widgets_manager->register( new \Verto_Widget_Collage() );
	$widgets_manager->register( new \Verto_Widget_Values_Accordion() );
	$widgets_manager->register( new \Verto_Widget_Salesdays_Mosaic() );
	$widgets_manager->register( new \Verto_Widget_Specialist_Band() );
} );

/** Widget category so they group together in the Elementor panel. */
add_action( 'elementor/elements/categories_registered', function ( $elements_manager ) {
	$elements_manager->add_category( 'verto', [ 'title' => 'Verto', 'icon' => 'fa fa-bolt' ] );
} );

/** Round 50: no public comments anywhere on the Verto sites – the reply
 *  form on article pages confused the client ("what would this be?"). */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_template', function () { return __DIR__ . '/includes/blank-comments.php'; }, 20 );

/** Allow SVG upload for admins (needed for the ModulR logo import). */
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );

/** Team custom post type – client-editable people (photo = featured image,
 *  role + leader flag in the Team Details box). */
add_action( 'init', function () {
	register_post_type( 'verto_team', [
		'labels'   => [ 'name' => 'Team', 'singular_name' => 'Team member' ],
		'public'   => false,
		'show_ui'  => true,
		'menu_icon'=> 'dashicons-groups',
		'supports' => [ 'title', 'thumbnail', 'page-attributes' ],
	] );
} );
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'verto_team_details', 'Team Details', function ( $post ) {
		wp_nonce_field( 'verto_team_details', 'verto_team_nonce' );
		$role   = get_post_meta( $post->ID, '_verto_role', true );
		$leader = get_post_meta( $post->ID, '_verto_leader', true );
		$email  = get_post_meta( $post->ID, '_verto_email', true );
		$li     = get_post_meta( $post->ID, '_verto_linkedin', true );
		printf( '<p><label>Role<br/><input type="text" name="verto_role" value="%s" class="widefat"/></label></p>', esc_attr( $role ) );
		// Nov 2026 (round 19): cards show the email and click through to LinkedIn.
		printf( '<p><label>Email (blank = firstname@vertopeople.com)<br/><input type="email" name="verto_email" value="%s" class="widefat"/></label></p>', esc_attr( $email ) );
		printf( '<p><label>LinkedIn URL<br/><input type="url" name="verto_linkedin" value="%s" class="widefat"/></label></p>', esc_attr( $li ) );
		printf( '<p><label><input type="checkbox" name="verto_leader" value="1" %s/> Show in Leadership</label></p>', checked( $leader, '1', false ) );
	}, 'verto_team', 'side' );
} );
add_action( 'save_post_verto_team', function ( $post_id ) {
	if ( ! isset( $_POST['verto_team_nonce'] ) || ! wp_verify_nonce( $_POST['verto_team_nonce'], 'verto_team_details' ) ) return;
	update_post_meta( $post_id, '_verto_role', sanitize_text_field( $_POST['verto_role'] ?? '' ) );
	update_post_meta( $post_id, '_verto_email', sanitize_email( $_POST['verto_email'] ?? '' ) );
	update_post_meta( $post_id, '_verto_linkedin', esc_url_raw( $_POST['verto_linkedin'] ?? '' ) );
	update_post_meta( $post_id, '_verto_leader', isset( $_POST['verto_leader'] ) ? '1' : '' );
} );

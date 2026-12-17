<?php
defined( 'ABSPATH' ) || exit;

/**
 * Verto Quote Band – the prototype's dark parallax bands: a full-bleed
 * parallax image behind an ink gradient wash, with eyebrow + headline
 * (+ optional accent span), body, CTAs, floating stat card, staggered
 * label/body columns (Mission/Vision/Purpose) or pull quotes.
 */
class Verto_Widget_Quote_Band extends \Elementor\Widget_Base {

	public function get_name() { return 'verto-quote-band'; }
	public function get_title() { return 'Verto Quote Band'; }
	public function get_icon() { return 'eicon-blockquote'; }
	public function get_categories() { return [ 'verto' ]; }

	protected function register_controls() {
		$this->start_controls_section( 'content', [ 'label' => 'Band' ] );
		$this->add_control( 'image', [ 'label' => 'Background image', 'type' => \Elementor\Controls_Manager::MEDIA ] );
		$this->add_control( 'image_alt', [ 'label' => 'Image alt', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'overlay', [
			'label' => 'Gradient wash', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [
				'hero-left'   => 'Hero – ink from left (100deg)',
				'hero-right'  => 'Hero – ink from right (260deg)',
				'mission'     => 'Mission band (135deg, heavy)',
				'testimonial' => 'Testimonial band (135deg)',
				'case'        => 'Case study band (115deg)',
			],
			'default' => 'hero-left',
		] );
		$this->add_control( 'pad', [
			'label' => 'Vertical rhythm', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [ 'hero' => 'Hero (pt-24/32 pb-24/32)', 'band' => 'Band (py-28)' ], 'default' => 'hero',
		] );
		$this->add_control( 'align', [
			'label' => 'Copy alignment', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [ 'left' => 'Left', 'right' => 'Right' ], 'default' => 'left',
		] );
		$this->add_control( 'parallax_speed', [ 'label' => 'Parallax speed', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0.3, 'step' => 0.01 ] );
		$this->add_control( 'eyebrow', [ 'label' => 'Eyebrow', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'About Modulr' ] );
		$this->add_control( 'eyebrow_style', [
			'label' => 'Eyebrow colour', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [ 'brand' => 'Brand', 'dim' => 'Dimmed foreground' ], 'default' => 'brand',
		] );
		$this->add_control( 'heading_pre', [ 'label' => 'Heading', 'type' => \Elementor\Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => 'The projects that define' ] );
		$this->add_control( 'heading_accent', [ 'label' => 'Heading accent (brand colour)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'a generation.' ] );
		$this->add_control( 'heading_post', [ 'label' => 'Heading line after accent', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Built by the right people.' ] );
		$this->add_control( 'heading_size', [
			'label' => 'Heading size', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [ 'display-2' => 'Display 2', 'display-3' => 'Display 3' ], 'default' => 'display-2',
		] );
		$this->add_control( 'body', [ 'label' => 'Body', 'type' => \Elementor\Controls_Manager::TEXTAREA,
			'default' => "Considered introductions, not CVs into the void. – and it's how we've built Modulr into the firm clients and candidates in architecture & data centres reach out to first." ] );
		$this->add_control( 'cta1_text', [ 'label' => 'CTA 1 (solid)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'cta1_link', [ 'label' => 'CTA 1 link', 'type' => \Elementor\Controls_Manager::URL ] );
		$this->add_control( 'cta2_text', [ 'label' => 'CTA 2 (outline)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'cta2_link', [ 'label' => 'CTA 2 link', 'type' => \Elementor\Controls_Manager::URL ] );
		$this->add_control( 'stat_value', [ 'label' => 'Floating stat – value', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '3 regions' ] );
		$this->add_control( 'stat_label', [ 'label' => 'Floating stat – label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'US & EU coverage' ] );
		// Edison copy doc (Oct 2026), page 7: optional gradient CTA inside an
		// enlarged stat card (the 100% box linking through to the services).
		$this->add_control( 'stat_cta_text', [ 'label' => 'Floating stat – CTA text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'stat_cta_link', [ 'label' => 'Floating stat – CTA link', 'type' => \Elementor\Controls_Manager::URL ] );

		$cols = new \Elementor\Repeater();
		$cols->add_control( 'label', [ 'label' => 'Label', 'type' => \Elementor\Controls_Manager::TEXT ] );
		$cols->add_control( 'body', [ 'label' => 'Body', 'type' => \Elementor\Controls_Manager::TEXTAREA ] );
		$this->add_control( 'columns', [
			'label' => 'Staggered columns (Mission / Vision / Purpose)', 'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $cols->get_controls(), 'title_field' => '{{{ label }}}', 'default' => [],
		] );

		$quotes = new \Elementor\Repeater();
		$quotes->add_control( 'quote', [ 'label' => 'Quote', 'type' => \Elementor\Controls_Manager::TEXTAREA ] );
		$quotes->add_control( 'attribution', [ 'label' => 'Attribution', 'type' => \Elementor\Controls_Manager::TEXT ] );
		// Round 6: optional Client / Candidate badge on each quote.
		$quotes->add_control( 'tag', [
			'label' => 'Tag', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [ '' => 'None', 'client' => 'Client', 'candidate' => 'Candidate' ],
			'default' => '',
		] );
		// Round 10: optional consultant avatar row per quote. 'consultant' is
		// the consultant's FULL roster name – the headshot resolves at render
		// time from the matching verto_team post's featured image (so treated
		// photo updates flow through automatically); 'photo' is a manual
		// override for people outside the roster. No photo → initials pill.
		$quotes->add_control( 'consultant', [ 'label' => 'Consultant (full name – resolves the team headshot)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$quotes->add_control( 'photo', [ 'label' => 'Consultant photo (override)', 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => [] ] );
		$this->add_control( 'quotes', [
			'label' => 'Quotes', 'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $quotes->get_controls(), 'title_field' => '{{{ consultant }}} {{{ attribution }}}', 'default' => [],
		] );
		// Round 10: brand label for the avatar caption ("Consultant, {Brand}").
		$this->add_control( 'consultant_brand', [ 'label' => 'Consultant caption – brand name', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'quotes_style', [
			'label' => 'Section style', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [
				'band'  => 'Dark parallax band (default)',
				'light' => 'Light testimonials – page background, brand-rule quotes',
			],
			'default' => 'band',
		] );
		// Round 6: the brand-home testimonials band runs as a carousel –
		// one quote per view (two side-by-side on wide screens), auto-advance,
		// chevrons + dots injected by verto-effects.js §11.
		$this->add_control( 'quotes_layout', [
			'label' => 'Quotes layout', 'type' => \Elementor\Controls_Manager::SELECT,
			'options' => [
				'grid'     => 'Static grid (default)',
				'carousel' => 'Carousel – auto-advance, chevrons + dots',
			],
			'default' => 'grid',
		] );
		// Case study mode (prototype clients page): when a client name is set,
		// the columns render as the Client/Sector meta + Challenge/Solution/
		// Result grid instead of the staggered Mission/Vision/Purpose layout.
		$this->add_control( 'case_client', [ 'label' => 'Case study – client (enables case layout)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'case_sector', [ 'label' => 'Case study – sector', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ] );
		$this->end_controls_section();
	}

	/** Per-request cache: consultant name → team headshot URL ('' = none). */
	private static $team_photo_cache = [];

	/**
	 * Round 10: the consultant avatar row on a quote card – 38px circular
	 * headshot (or initials pill when no photo exists, e.g. Saman Akbari by
	 * client instruction) + name + "Consultant, {Brand}" caption. The photo
	 * resolves from the verto_team post whose title matches the consultant
	 * name, so headshot migrations (v2/v3 treated versions) flow through
	 * without touching the quote data; the repeater 'photo' media control
	 * overrides for anyone outside the roster.
	 */
	private function consultant_avatar( array $q, string $brand_label ): string {
		$name = trim( (string) ( $q['consultant'] ?? '' ) );
		if ( '' === $name ) return '';
		$src = '';
		if ( ! empty( $q['photo']['id'] ) ) {
			$src = wp_get_attachment_image_url( $q['photo']['id'], 'thumbnail' );
		}
		if ( ! $src && ! empty( $q['photo']['url'] ) ) {
			$src = $q['photo']['url'];
		}
		if ( ! $src ) {
			if ( ! array_key_exists( $name, self::$team_photo_cache ) ) {
				$posts = get_posts( [
					'post_type'      => 'verto_team',
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'title'          => $name,
				] );
				self::$team_photo_cache[ $name ] = $posts
					? (string) get_the_post_thumbnail_url( $posts[0]->ID, 'thumbnail' )
					: '';
			}
			$src = self::$team_photo_cache[ $name ];
		}
		if ( $src ) {
			$img = sprintf(
				'<img class="vbs-quote-ava__img" src="%s" alt="%s" width="38" height="38" loading="lazy" />',
				esc_url( $src ),
				esc_attr( $name )
			);
		} else {
			$initials = '';
			foreach ( preg_split( '/\s+/', $name ) as $word ) {
				$initials .= function_exists( 'mb_substr' ) ? mb_substr( $word, 0, 1 ) : substr( $word, 0, 1 );
				if ( 2 <= ( function_exists( 'mb_strlen' ) ? mb_strlen( $initials ) : strlen( $initials ) ) ) break;
			}
			$img = sprintf(
				'<span class="vbs-quote-ava__img vbs-quote-ava__init" style="color:var(--brand);">%s</span>',
				esc_html( function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $initials ) : strtoupper( $initials ) )
			);
		}
		$caption = '' !== $brand_label ? 'Consultant, ' . $brand_label : 'Consultant';
		return sprintf(
			'<div class="vbs-quote-ava">%s<div class="vbs-quote-ava__meta"><span class="vbs-quote-ava__name">%s</span><span class="vbs-quote-ava__cap">%s</span></div></div>',
			$img,
			esc_html( $name ),
			esc_html( $caption )
		);
	}

	private function overlay_css( string $key ): string {
		$map = [
			'hero-left'   => 'linear-gradient(100deg, var(--ink) 0%, color-mix(in oklab, var(--ink) 88%, transparent) 45%, color-mix(in oklab, var(--ink) 40%, transparent) 78%, transparent 100%)',
			'hero-right'  => 'linear-gradient(260deg, var(--ink) 0%, color-mix(in oklab, var(--ink) 88%, transparent) 45%, color-mix(in oklab, var(--ink) 40%, transparent) 78%, transparent 100%)',
			'mission'     => 'linear-gradient(135deg, var(--ink) 0%, color-mix(in oklab, var(--ink) 90%, transparent) 55%, color-mix(in oklab, var(--ink) 75%, transparent) 100%)',
			'testimonial' => 'linear-gradient(135deg, var(--ink) 0%, color-mix(in oklab, var(--ink) 92%, transparent) 55%, color-mix(in oklab, var(--ink) 70%, transparent) 100%)',
			'case'        => 'linear-gradient(115deg, var(--ink) 0%, color-mix(in oklab, var(--ink) 92%, transparent) 60%, color-mix(in oklab, var(--ink) 65%, transparent) 100%)',
		];
		return $map[ $key ] ?? $map['hero-left'];
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$light = 'light' === ( $s['quotes_style'] ?? 'band' );
		$fg    = $light ? 'var(--foreground)' : 'var(--ink-foreground)';
		$eyebrow_style = 'dim' === $s['eyebrow_style']
			? sprintf( 'color:color-mix(in oklab, %s 65%%, transparent);', $fg )
			: 'color:var(--brand);';
		?>
		<div class="vbs-band<?php echo $light ? ' vbs-band--light' : ''; ?>" style="<?php echo $light ? 'color:var(--foreground);' : 'color:var(--ink-foreground);background:var(--ink);'; ?>">
			<?php if ( ! $light && ! empty( $s['image']['url'] ) ) : ?>
				<div class="verto-parallax" data-parallax-speed="<?php echo esc_attr( $s['parallax_speed'] !== '' ? $s['parallax_speed'] : 0.3 ); ?>">
					<img src="<?php echo esc_url( $s['image']['url'] ); ?>" alt="<?php echo esc_attr( $s['image_alt'] ); ?>" loading="lazy" />
				</div>
			<?php endif; ?>
			<?php if ( ! $light ) : ?>
				<div class="vbs-band__wash" style="background:<?php echo esc_attr( $this->overlay_css( $s['overlay'] ) ); ?>;"></div>
			<?php endif; ?>
			<div class="container-wide vbs-band__inner vbs-band__inner--<?php echo esc_attr( $s['pad'] ?: 'hero' ); ?>">
				<div class="vbs-band__copy<?php echo 'right' === $s['align'] ? ' vbs-band__copy--right' : ''; ?>">
					<?php if ( $s['eyebrow'] ) : ?>
						<span class="eyebrow" style="<?php echo esc_attr( $eyebrow_style ); ?>"><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="<?php echo esc_attr( $s['heading_size'] ?: 'display-2' ); ?> vbs-band__heading" style="color:<?php echo esc_attr( $fg ); ?>;">
						<?php
						// Dec 2026 (Alfie): .vbs-band__heading is white-space:pre-line,
						// so nl2br doubled every line break (br + kept newline).
						echo esc_html( $s['heading_pre'] );
						if ( $s['heading_accent'] ) {
							printf( ' <span style="color:var(--brand);">%s</span>', esc_html( $s['heading_accent'] ) );
						}
						if ( $s['heading_post'] ) {
							printf( '<br />%s', esc_html( $s['heading_post'] ) );
						}
						?>
					</h2>
					<?php if ( $s['body'] ) : ?>
						<?php // Blank-line-separated paragraphs (Edison copy doc
						// uses two-paragraph hero bodies on Clients/Candidates). ?>
						<?php foreach ( preg_split( '/\n\s*\n/', $s['body'] ) as $para ) : ?>
							<p class="vbs-band__body" style="color:<?php echo esc_attr( $fg ); ?>;"><?php echo esc_html( $para ); ?></p>
						<?php endforeach; ?>
					<?php endif; ?>
					<?php if ( $s['cta1_text'] || $s['cta2_text'] ) : ?>
						<div class="vbs-band__ctas">
							<?php if ( $s['cta1_text'] ) : ?>
								<a class="btn-base btn-primary" href="<?php echo esc_url( $s['cta1_link']['url'] ?? '#' ); ?>"><?php echo esc_html( $s['cta1_text'] ); ?></a>
							<?php endif; ?>
							<?php if ( $s['cta2_text'] ) : ?>
								<a class="btn-base btn-ghost-outline" style="color:var(--ink-foreground);border-color:color-mix(in oklab, var(--ink-foreground) 30%, transparent);" href="<?php echo esc_url( $s['cta2_link']['url'] ?? '#' ); ?>"><?php echo esc_html( $s['cta2_text'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $s['stat_value'] ) : ?>
					<?php // Optional gradient CTA inside the stat card (Edison
					// about hero: enlarged 100% card linking to the services). ?>
					<div class="vbs-band__stat<?php echo ! empty( $s['stat_cta_text'] ) ? ' vbs-band__stat--lg' : ''; ?>" style="background:var(--ink);color:var(--ink-foreground);border-radius:4px;box-shadow:0 30px 80px -30px rgba(0,0,0,0.6);border:1px solid color-mix(in oklab, var(--brand) 30%, transparent);">
						<span class="vbs-statcard__dash" style="background:var(--brand);"></span>
						<div class="vbs-band__statvalue" style="color:var(--brand);"><?php echo esc_html( $s['stat_value'] ); ?></div>
						<div class="vbs-band__statlabel"><?php echo esc_html( $s['stat_label'] ); ?></div>
						<?php if ( ! empty( $s['stat_cta_text'] ) ) : ?>
							<a class="vbs-band__statcta" href="<?php echo esc_url( $s['stat_cta_link']['url'] ?? '#' ); ?>"><?php echo esc_html( $s['stat_cta_text'] ); ?> &rarr;</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $s['columns'] && ! empty( $s['case_client'] ) ) : // case-study layout (client/sector meta + 3-col grid, no stagger) ?>
					<div class="vbs-band__case">
						<div class="vbs-band__casemeta" style="border-color:color-mix(in oklab, <?php echo esc_attr( $fg ); ?> 20%, transparent);">
							<div class="vbs-band__caselabel">Client</div>
							<div class="vbs-band__caseclient"><?php echo esc_html( $s['case_client'] ); ?></div>
							<div class="vbs-band__caselabel vbs-band__caselabel--sp">Sector</div>
							<div class="vbs-band__casesector"><?php echo esc_html( $s['case_sector'] ); ?></div>
						</div>
						<div class="vbs-band__casecols">
							<?php foreach ( $s['columns'] as $col ) : ?>
								<div>
									<div class="vbs-band__collabel" style="color:var(--brand);"><?php echo esc_html( $col['label'] ); ?></div>
									<p class="vbs-band__colbody"><?php echo esc_html( $col['body'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php elseif ( $s['columns'] ) : ?>
					<div class="vbs-band__cols">
						<?php foreach ( $s['columns'] as $i => $col ) :
							// Oct 2026 (client, Edison + ModulR rounds): the staggered
							// drop is gone – Mission/Vision/Purpose sit in line.
							$shift = '';
							?>
							<div class="vbs-band__col" style="border-color:color-mix(in oklab, var(--brand) 60%, transparent);<?php echo esc_attr( $shift ); ?>">
								<div class="vbs-band__collabel" style="color:var(--brand);"><?php echo esc_html( $col['label'] ); ?></div>
								<p class="vbs-band__colbody"><?php echo esc_html( $col['body'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $s['quotes'] ) :
					// Round 6: shared figure builder for both styles; the carousel
					// layout wraps each figure in a slide (chevrons/dots injected
					// by verto-effects.js §11), the grid keeps the alternating drop.
					$carousel = 'carousel' === ( $s['quotes_layout'] ?? 'grid' );
					$tags     = [ 'client' => 'Client', 'candidate' => 'Candidate' ];
					$figures  = [];
					foreach ( $s['quotes'] as $i => $q ) {
						$tag = ( ! empty( $q['tag'] ) && isset( $tags[ $q['tag'] ] ) )
							? sprintf(
								'<span class="vbs-quote-tag" style="color:var(--brand);border-color:color-mix(in oklab, var(--brand) 45%%, transparent);">%s</span>',
								esc_html( $tags[ $q['tag'] ] )
							)
							: '';
						$drop = ! $carousel && 1 === $i % 2;
						// Round 10: attribution is optional (curated real quotes
						// run anonymous – consultant avatar carries the identity);
						// avatar row renders after the caption when set.
						$caption = '' !== trim( (string) ( $q['attribution'] ?? '' ) )
							? sprintf( '<figcaption>– %s</figcaption>', esc_html( $q['attribution'] ) )
							: '';
						$avatar  = $this->consultant_avatar( $q, trim( (string) ( $s['consultant_brand'] ?? '' ) ) );
						if ( $light ) {
							$figures[] = sprintf(
								'<figure class="vbs-quote-l%s" style="border-left:2px solid var(--brand);"><div class="vbs-quote-l__mark" style="color:var(--brand);background:var(--background);">&quot;</div>%s<blockquote>%s</blockquote>%s%s</figure>',
								$drop ? ' vbs-quote-l--drop' : '',
								$tag,
								esc_html( $q['quote'] ),
								$caption,
								$avatar
							);
						} else {
							$figures[] = sprintf(
								'<figure class="vbs-band__quote%s"><div class="vbs-band__mark" style="color:var(--brand);">&quot;</div>%s<blockquote>%s</blockquote>%s%s</figure>',
								$drop ? ' vbs-band__quote--drop' : '',
								$tag,
								esc_html( $q['quote'] ),
								$caption,
								$avatar
							);
						}
					}
					?>
					<?php if ( $carousel ) : ?>
						<div class="vbs-qcar<?php echo $light ? ' vbs-qcar--light' : ''; ?>" data-verto-quotes-carousel aria-roledescription="carousel" aria-label="Testimonials">
							<div class="vbs-qcar__track">
								<?php foreach ( $figures as $fig ) : ?>
									<div class="vbs-qcar__slide"><?php echo $fig; // phpcs:ignore -- escaped above ?></div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php else : ?>
						<div class="vbs-band__quotes<?php echo $light ? ' vbs-band__quotes--light' : ''; ?>">
							<?php echo implode( '', $figures ); // phpcs:ignore -- escaped above ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

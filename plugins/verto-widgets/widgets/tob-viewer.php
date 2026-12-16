<?php
defined( 'ABSPATH' ) || exit;

/**
 * Verto Terms of Business viewer (Dec 2026, Alex).
 *
 * One hidden page on the group site holds all the Terms of Business
 * sets inline (no downloads, nothing to click through to another file,
 * per the brief), with a region filter and a Free Replacement / Rebate
 * toggle. The legal text lives verbatim in assets/legal/tob/{key}.html,
 * converted from the client's Word documents; updating terms means
 * replacing a file and rebuilding, not editing code.
 */
class Verto_Widget_Tob_Viewer extends \Elementor\Widget_Base {

	public function get_name() { return 'verto-tob-viewer'; }
	public function get_title() { return 'Verto Terms of Business'; }
	public function get_icon() { return 'eicon-document-file'; }
	public function get_categories() { return [ 'verto' ]; }

	/** region key => [ label, standard file, rebate file ] */
	private const SETS = [
		'uk'        => [ 'UK to UK',   'uk.html',        'uk-rebate.html' ],
		'inc'       => [ 'Inc (USA)',  'inc.html',       'inc-rebate.html' ],
		'eu'        => [ 'European',   'eu.html',        'eu-rebate.html' ],
		'uk-to-inc' => [ 'UK to Inc',  'uk-to-inc.html', 'uk-to-inc-rebate.html' ],
	];

	protected function render() {
		$dir = dirname( __DIR__ ) . '/assets/legal/tob/';
		$id  = 'vtob-' . substr( md5( uniqid( '', true ) ), 0, 6 );
		?>
		<div class="verto-tob" id="<?php echo esc_attr( $id ); ?>">
			<aside class="verto-tob__side">
				<p class="verto-tob__label">Region</p>
				<div class="verto-tob__filters" data-group="region">
					<?php $first = true; foreach ( self::SETS as $key => $set ) : ?>
					<button type="button" class="verto-chip<?php echo $first ? ' is-active' : ''; ?>" data-region="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $set[0] ); ?></button>
					<?php $first = false; endforeach; ?>
				</div>
				<p class="verto-tob__label">Terms</p>
				<div class="verto-tob__filters" data-group="variant">
					<button type="button" class="verto-chip is-active" data-variant="standard">Free Replacement</button>
					<button type="button" class="verto-chip" data-variant="rebate">Rebate</button>
				</div>
			</aside>
			<div class="verto-tob__body">
				<?php foreach ( self::SETS as $key => $set ) :
					foreach ( [ 'standard' => $set[1], 'rebate' => $set[2] ] as $variant => $file ) :
						$html = file_exists( $dir . $file ) ? file_get_contents( $dir . $file ) : '';
						if ( '' === trim( (string) $html ) ) continue;
						$shown = ( 'uk' === $key && 'standard' === $variant ); ?>
				<article class="verto-tob__doc verto-prose" data-region="<?php echo esc_attr( $key ); ?>" data-variant="<?php echo esc_attr( $variant ); ?>"<?php echo $shown ? '' : ' hidden'; ?>>
					<?php echo wp_kses_post( $html ); ?>
				</article>
				<?php endforeach; endforeach; ?>
			</div>
		</div>
		<script>
		(function(){
			var root=document.getElementById('<?php echo esc_js( $id ); ?>');
			if(!root)return;
			var state={region:'uk',variant:'standard'};
			function apply(){
				root.querySelectorAll('.verto-tob__doc').forEach(function(d){
					d.hidden=!(d.dataset.region===state.region&&d.dataset.variant===state.variant);
				});
			}
			root.querySelectorAll('.verto-tob__filters .verto-chip').forEach(function(b){
				b.addEventListener('click',function(){
					var g=b.closest('.verto-tob__filters');
					g.querySelectorAll('.verto-chip').forEach(function(x){x.classList.remove('is-active');});
					b.classList.add('is-active');
					if(b.dataset.region)state.region=b.dataset.region;
					if(b.dataset.variant)state.variant=b.dataset.variant;
					apply();
				});
			});
		})();
		</script>
		<?php
	}
}

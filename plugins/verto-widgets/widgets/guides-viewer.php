<?php
defined( 'ABSPATH' ) || exit;

/**
 * Verto Interview Guides viewer (Dec 2026, Alex: "set up this page with a
 * filter like the terms page"). Same chip-filter pattern and CSS as the
 * Terms of Business viewer; one guide shown at a time. Guide text lives
 * verbatim in assets/legal/guides/{key}.html.
 */
class Verto_Widget_Guides_Viewer extends \Elementor\Widget_Base {

	public function get_name() { return 'verto-guides-viewer'; }
	public function get_title() { return 'Verto Interview Guides'; }
	public function get_icon() { return 'eicon-document-file'; }
	public function get_categories() { return [ 'verto' ]; }

	/** key => [ chip label, file, heading ] */
	private const GUIDES = [
		'face-to-face' => [ 'Face-to-Face', 'face-to-face-interview.html', 'How to have a successful face-to-face interview.' ],
		'telephone'    => [ 'Telephone',    'telephone-interview.html',    'Telephone interviews.' ],
		'video'        => [ 'Video',        'video-interview.html',        'Video interviews.' ],
	];

	protected function render() {
		$dir = dirname( __DIR__ ) . '/assets/legal/guides/';
		$id  = 'vgui-' . substr( md5( uniqid( '', true ) ), 0, 6 );
		?>
		<div class="verto-tob" id="<?php echo esc_attr( $id ); ?>">
			<aside class="verto-tob__side">
				<p class="verto-tob__label">Interview type</p>
				<div class="verto-tob__filters" data-group="guide">
					<?php $first = true; foreach ( self::GUIDES as $key => $g ) : ?>
					<button type="button" class="verto-chip<?php echo $first ? ' is-active' : ''; ?>" data-guide="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $g[0] ); ?></button>
					<?php $first = false; endforeach; ?>
				</div>
			</aside>
			<div class="verto-tob__body">
				<?php $first = true; foreach ( self::GUIDES as $key => $g ) :
					$html = file_exists( $dir . $g[1] ) ? file_get_contents( $dir . $g[1] ) : '';
					if ( '' === trim( (string) $html ) ) continue; ?>
				<article class="verto-tob__doc verto-prose" data-guide="<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<h2><?php echo esc_html( $g[2] ); ?></h2>
					<?php echo wp_kses_post( $html ); ?>
				</article>
				<?php $first = false; endforeach; ?>
			</div>
		</div>
		<script>
		(function(){
			var root=document.getElementById('<?php echo esc_js( $id ); ?>');
			if(!root)return;
			root.querySelectorAll('.verto-tob__filters .verto-chip').forEach(function(b){
				b.addEventListener('click',function(){
					root.querySelectorAll('.verto-tob__filters .verto-chip').forEach(function(x){x.classList.remove('is-active');});
					b.classList.add('is-active');
					root.querySelectorAll('.verto-tob__doc').forEach(function(d){
						d.hidden=d.dataset.guide!==b.dataset.guide;
					});
				});
			});
		})();
		</script>
		<?php
	}
}

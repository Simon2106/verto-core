<?php
defined( 'ABSPATH' ) || exit;

/**
 * Verto Values – the five values as hover-fill cards on ink.
 * Prefilled with the client's real values (vertopeople.com wording).
 */
class Verto_Widget_Values extends \Elementor\Widget_Base {

	public function get_name() { return 'verto-values'; }
	public function get_title() { return 'Verto Values'; }
	public function get_icon() { return 'eicon-columns'; }
	public function get_categories() { return [ 'verto' ]; }

	protected function register_controls() {
		$this->start_controls_section( 'content', [ 'label' => 'Values' ] );
		$rep = new \Elementor\Repeater();
		$rep->add_control( 'title', [ 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT ] );
		$rep->add_control( 'body', [ 'label' => 'Body', 'type' => \Elementor\Controls_Manager::TEXTAREA ] );
		$this->add_control( 'items', [
			'label' => 'Values', 'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $rep->get_controls(), 'title_field' => '{{{ title }}}',
			'default' => [
				[ 'title' => 'Committed', 'body' => 'We work hard, take ownership and do what we say we\'re going to do. We\'re ambitious about what we want to achieve, both individually and as a business, and understand that success doesn\'t come without effort. We take pride in delivering for our clients, our candidates and each other. We don\'t make excuses; we find ways to make things happen.' ],
				[ 'title' => 'Competitive', 'body' => 'We love to win. We want to be the best at what we do, but we also recognise that there\'s always room to be better. We challenge ourselves, raise our standards and refuse to become comfortable with previous success. We\'re competitive with ourselves, our competitors and what we believe we\'re capable of achieving.' ],
				[ 'title' => 'Curious', 'body' => 'We never want to stop learning. We ask questions, challenge what we know and take a genuine interest in the people and markets we work with. We don\'t pretend to have all the answers, and we\'re not afraid to ask for help. The more curious we are, the better recruiters, colleagues and leaders we become.' ],
				[ 'title' => 'A Team', 'body' => 'We want everyone around us to succeed. We celebrate each other\'s wins, support each other through the difficult days and recognise that individual success should never come at the expense of the team. We bring energy, positivity and a willingness to help. We\'re building something together that is bigger than any one of us.' ],
				[ 'title' => 'Love Our Processes', 'body' => 'Our processes are built on years of success, mistakes and lessons learned. We believe in doing the basics brilliantly, picking up the phone and being consistent in how we work. We understand that great results aren\'t achieved by chance. We trust our processes, challenge them when we can make them better and take pride in doing things properly.' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="verto-values">';
		foreach ( $s['items'] as $i => $v ) {
			printf(
				'<div class="verto-value"><span class="verto-value__accent" aria-hidden="true"></span><div class="verto-value__num">0%d</div><h3 class="verto-value__title">%s</h3><p class="verto-value__body">%s</p></div>',
				(int) $i + 1,
				esc_html( $v['title'] ),
				esc_html( $v['body'] )
			);
		}
		echo '</div>';
	}
}

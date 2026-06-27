<?php
/**
 * Plugin Name: Simple Simple Rotating Hero for Elementor
 * Description: Adds a responsive rotating video hero widget for Elementor.
 * Version: 1.0.0
 * Author: Simple Simple
 * Text Domain: simple-simple-rotating-hero
 */

if (!defined('ABSPATH')) {
	exit;
}

final class Simple_Simple_Rotating_Hero_Plugin {
	const VERSION = '1.0.0';
	const STYLE_HANDLE = 'simple-simple-rotating-hero';
	const SCRIPT_HANDLE = 'simple-simple-rotating-hero';

	public function __construct() {
		add_action('plugins_loaded', [$this, 'init']);
	}

	public function init() {
		if (!did_action('elementor/loaded')) {
			add_action('admin_notices', [$this, 'missing_elementor_notice']);
			return;
		}

		add_action('elementor/frontend/after_register_styles', [$this, 'register_styles']);
		add_action('elementor/frontend/after_register_scripts', [$this, 'register_scripts']);
		add_action('elementor/widgets/register', [$this, 'register_widgets']);
	}

	public function missing_elementor_notice() {
		if (!current_user_can('activate_plugins')) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__('Simple Simple Rotating Hero requires Elementor to be installed and active.', 'simple-simple-rotating-hero');
		echo '</p></div>';
	}

	public function register_styles() {
		wp_register_style(self::STYLE_HANDLE, false, [], self::VERSION);
		wp_add_inline_style(self::STYLE_HANDLE, $this->css());
	}

	public function register_scripts() {
		wp_register_script(self::SCRIPT_HANDLE, false, [], self::VERSION, true);
		wp_add_inline_script(self::SCRIPT_HANDLE, $this->js());
	}

	public function register_widgets($widgets_manager) {
		if (!class_exists('Simple_Simple_Rotating_Hero_Widget')) {
			$this->load_widget_class();
		}

		$widgets_manager->register(new \Simple_Simple_Rotating_Hero_Widget());
	}

	private function load_widget_class() {
		class Simple_Simple_Rotating_Hero_Widget extends \Elementor\Widget_Base {
			public function get_name() {
				return 'simple_simple_rotating_hero';
			}

			public function get_title() {
				return esc_html__('Rotating Video Hero', 'simple-simple-rotating-hero');
			}

			public function get_icon() {
				return 'eicon-video-camera';
			}

			public function get_categories() {
				return ['general'];
			}

			public function get_keywords() {
				return ['hero', 'video', 'rotating', 'banner', 'simple simple'];
			}

			public function get_style_depends() {
				return [Simple_Simple_Rotating_Hero_Plugin::STYLE_HANDLE];
			}

			public function get_script_depends() {
				return [Simple_Simple_Rotating_Hero_Plugin::SCRIPT_HANDLE];
			}

			protected function register_controls() {
				$this->start_controls_section(
					'section_slides',
					[
						'label' => esc_html__('Slides', 'simple-simple-rotating-hero'),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);

				$repeater = new \Elementor\Repeater();

				$repeater->add_control(
					'top_text',
					[
						'label' => esc_html__('Top Text', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__('Featured Project', 'simple-simple-rotating-hero'),
						'label_block' => true,
					]
				);

				$repeater->add_control(
					'title',
					[
						'label' => esc_html__('Title / Client Name', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__('Client Name', 'simple-simple-rotating-hero'),
						'label_block' => true,
					]
				);

				$repeater->add_control(
					'bottom_text',
					[
						'label' => esc_html__('Bottom Text', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::TEXTAREA,
						'default' => esc_html__('Short project description or support copy goes here.', 'simple-simple-rotating-hero'),
						'rows' => 3,
					]
				);

				$repeater->add_control(
					'button_text',
					[
						'label' => esc_html__('Button Text', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__('See Project', 'simple-simple-rotating-hero'),
					]
				);

				$repeater->add_control(
					'button_url',
					[
						'label' => esc_html__('Button Link', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::URL,
						'placeholder' => esc_url('https://example.com'),
						'dynamic' => [
							'active' => true,
						],
					]
				);

				$repeater->add_control(
					'video',
					[
						'label' => esc_html__('Background Video', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::MEDIA,
						'media_types' => ['video'],
					]
				);

				$repeater->add_control(
					'poster',
					[
						'label' => esc_html__('Poster / Mobile Fallback Image', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::MEDIA,
						'media_types' => ['image'],
					]
				);

				$this->add_control(
					'slides',
					[
						'label' => esc_html__('Hero Slides', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::REPEATER,
						'fields' => $repeater->get_controls(),
						'default' => [
							[
								'top_text' => esc_html__('Welcome To', 'simple-simple-rotating-hero'),
								'title' => esc_html__('Simple Simple', 'simple-simple-rotating-hero'),
								'bottom_text' => esc_html__('Where data meets art.', 'simple-simple-rotating-hero'),
								'button_text' => esc_html__('See Projects', 'simple-simple-rotating-hero'),
							],
							[
								'top_text' => esc_html__('Featured Project', 'simple-simple-rotating-hero'),
								'title' => esc_html__('Hoverlink', 'simple-simple-rotating-hero'),
								'bottom_text' => esc_html__('Digital experiences built with clarity and movement.', 'simple-simple-rotating-hero'),
								'button_text' => esc_html__('See Project', 'simple-simple-rotating-hero'),
							],
						],
						'title_field' => '{{{ title }}}',
					]
				);

				$this->end_controls_section();

				$this->start_controls_section(
					'section_layout',
					[
						'label' => esc_html__('Layout', 'simple-simple-rotating-hero'),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);

				$this->add_responsive_control(
					'hero_height',
					[
						'label' => esc_html__('Hero Height', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::SLIDER,
						'size_units' => ['px', 'vh'],
						'range' => [
							'px' => [
								'min' => 360,
								'max' => 1200,
							],
							'vh' => [
								'min' => 40,
								'max' => 100,
							],
						],
						'default' => [
							'unit' => 'vh',
							'size' => 88,
						],
						'tablet_default' => [
							'unit' => 'vh',
							'size' => 76,
						],
						'mobile_default' => [
							'unit' => 'px',
							'size' => 620,
						],
						'selectors' => [
							'{{WRAPPER}} .ssrh-hero' => 'min-height: {{SIZE}}{{UNIT}};',
						],
					]
				);

				$this->add_responsive_control(
					'content_width',
					[
						'label' => esc_html__('Content Width', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::SLIDER,
						'size_units' => ['px', '%'],
						'range' => [
							'px' => [
								'min' => 320,
								'max' => 1400,
							],
							'%' => [
								'min' => 40,
								'max' => 100,
							],
						],
						'default' => [
							'unit' => 'px',
							'size' => 1180,
						],
						'selectors' => [
							'{{WRAPPER}} .ssrh-content' => 'max-width: {{SIZE}}{{UNIT}};',
						],
					]
				);

				$this->add_responsive_control(
					'content_padding',
					[
						'label' => esc_html__('Content Padding', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::DIMENSIONS,
						'size_units' => ['px', '%'],
						'default' => [
							'top' => 72,
							'right' => 48,
							'bottom' => 72,
							'left' => 48,
							'unit' => 'px',
						],
						'mobile_default' => [
							'top' => 56,
							'right' => 22,
							'bottom' => 56,
							'left' => 22,
							'unit' => 'px',
						],
						'selectors' => [
							'{{WRAPPER}} .ssrh-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);

				$this->add_responsive_control(
					'vertical_align',
					[
						'label' => esc_html__('Vertical Position', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::CHOOSE,
						'options' => [
							'flex-start' => [
								'title' => esc_html__('Top', 'simple-simple-rotating-hero'),
								'icon' => 'eicon-v-align-top',
							],
							'center' => [
								'title' => esc_html__('Middle', 'simple-simple-rotating-hero'),
								'icon' => 'eicon-v-align-middle',
							],
							'flex-end' => [
								'title' => esc_html__('Bottom', 'simple-simple-rotating-hero'),
								'icon' => 'eicon-v-align-bottom',
							],
						],
						'default' => 'center',
						'selectors' => [
							'{{WRAPPER}} .ssrh-content' => 'justify-content: {{VALUE}};',
						],
					]
				);

				$this->add_control(
					'autoplay_interval',
					[
						'label' => esc_html__('Autoplay Interval', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::NUMBER,
						'min' => 1500,
						'max' => 20000,
						'step' => 250,
						'default' => 6500,
						'description' => esc_html__('Milliseconds before moving to the next slide.', 'simple-simple-rotating-hero'),
					]
				);

				$this->add_control(
					'transition_speed',
					[
						'label' => esc_html__('Transition Speed', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::NUMBER,
						'min' => 300,
						'max' => 3000,
						'step' => 50,
						'default' => 950,
					]
				);

				$this->add_control(
					'show_navigation',
					[
						'label' => esc_html__('Show Slide Dots', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::SWITCHER,
						'label_on' => esc_html__('Show', 'simple-simple-rotating-hero'),
						'label_off' => esc_html__('Hide', 'simple-simple-rotating-hero'),
						'return_value' => 'yes',
						'default' => 'yes',
					]
				);

				$this->end_controls_section();

				$this->start_controls_section(
					'section_style',
					[
						'label' => esc_html__('Style', 'simple-simple-rotating-hero'),
						'tab' => \Elementor\Controls_Manager::TAB_STYLE,
					]
				);

				$this->add_control(
					'overlay_color',
					[
						'label' => esc_html__('Overlay Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#050505',
						'selectors' => [
							'{{WRAPPER}} .ssrh-overlay' => 'background-color: {{VALUE}};',
						],
					]
				);

				$this->add_control(
					'overlay_opacity',
					[
						'label' => esc_html__('Overlay Opacity', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::SLIDER,
						'range' => [
							'px' => [
								'min' => 0,
								'max' => 1,
								'step' => 0.01,
							],
						],
						'default' => [
							'size' => 0.38,
						],
						'selectors' => [
							'{{WRAPPER}} .ssrh-overlay' => 'opacity: {{SIZE}};',
						],
					]
				);

				$this->add_control(
					'top_text_color',
					[
						'label' => esc_html__('Top Text Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#ffffff',
						'selectors' => [
							'{{WRAPPER}} .ssrh-eyebrow' => 'color: {{VALUE}};',
						],
					]
				);

				$this->add_group_control(
					\Elementor\Group_Control_Typography::get_type(),
					[
						'name' => 'top_text_typography',
						'selector' => '{{WRAPPER}} .ssrh-eyebrow',
					]
				);

				$this->add_control(
					'title_color',
					[
						'label' => esc_html__('Title Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#ffffff',
						'selectors' => [
							'{{WRAPPER}} .ssrh-title' => 'color: {{VALUE}};',
						],
					]
				);

				$this->add_group_control(
					\Elementor\Group_Control_Typography::get_type(),
					[
						'name' => 'title_typography',
						'selector' => '{{WRAPPER}} .ssrh-title',
					]
				);

				$this->add_control(
					'bottom_text_color',
					[
						'label' => esc_html__('Bottom Text Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#ffffff',
						'selectors' => [
							'{{WRAPPER}} .ssrh-copy' => 'color: {{VALUE}};',
						],
					]
				);

				$this->add_group_control(
					\Elementor\Group_Control_Typography::get_type(),
					[
						'name' => 'bottom_text_typography',
						'selector' => '{{WRAPPER}} .ssrh-copy',
					]
				);

				$this->add_control(
					'button_color',
					[
						'label' => esc_html__('Button Text Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#ffffff',
						'selectors' => [
							'{{WRAPPER}} .ssrh-button' => 'color: {{VALUE}};',
						],
					]
				);

				$this->add_control(
					'button_border_color',
					[
						'label' => esc_html__('Button Border Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => 'rgba(255,255,255,0.72)',
						'selectors' => [
							'{{WRAPPER}} .ssrh-button' => 'border-color: {{VALUE}};',
						],
					]
				);

				$this->add_control(
					'button_hover_color',
					[
						'label' => esc_html__('Button Hover Text Color', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#050505',
						'selectors' => [
							'{{WRAPPER}} .ssrh-button:hover, {{WRAPPER}} .ssrh-button:focus' => 'color: {{VALUE}};',
						],
					]
				);

				$this->add_control(
					'button_hover_background',
					[
						'label' => esc_html__('Button Hover Background', 'simple-simple-rotating-hero'),
						'type' => \Elementor\Controls_Manager::COLOR,
						'default' => '#ffffff',
						'selectors' => [
							'{{WRAPPER}} .ssrh-button:hover, {{WRAPPER}} .ssrh-button:focus' => 'background-color: {{VALUE}};',
						],
					]
				);

				$this->end_controls_section();
			}

			protected function render() {
				$settings = $this->get_settings_for_display();
				$slides = !empty($settings['slides']) && is_array($settings['slides']) ? $settings['slides'] : [];

				if (empty($slides)) {
					return;
				}

				wp_enqueue_style(Simple_Simple_Rotating_Hero_Plugin::STYLE_HANDLE);
				wp_enqueue_script(Simple_Simple_Rotating_Hero_Plugin::SCRIPT_HANDLE);

				$interval = !empty($settings['autoplay_interval']) ? absint($settings['autoplay_interval']) : 6500;
				$transition = !empty($settings['transition_speed']) ? absint($settings['transition_speed']) : 950;
				$show_navigation = !empty($settings['show_navigation']) && 'yes' === $settings['show_navigation'];
				?>
				<section class="ssrh-hero" data-interval="<?php echo esc_attr($interval); ?>" data-transition="<?php echo esc_attr($transition); ?>" style="--ssrh-transition: <?php echo esc_attr($transition); ?>ms;">
					<div class="ssrh-media" aria-hidden="true">
						<?php foreach ($slides as $index => $slide) : ?>
							<?php
							$video_url = !empty($slide['video']['url']) ? $slide['video']['url'] : '';
							$poster_url = !empty($slide['poster']['url']) ? $slide['poster']['url'] : '';
							$is_active = 0 === $index;
							?>
							<div class="ssrh-media-slide<?php echo $is_active ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>">
								<?php if ($video_url) : ?>
									<video class="ssrh-video" muted playsinline preload="<?php echo $is_active ? 'auto' : 'metadata'; ?>" <?php echo $poster_url ? 'poster="' . esc_url($poster_url) . '"' : ''; ?>>
										<source src="<?php echo esc_url($video_url); ?>">
									</video>
								<?php elseif ($poster_url) : ?>
									<img class="ssrh-poster" src="<?php echo esc_url($poster_url); ?>" alt="">
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="ssrh-overlay"></div>
					<div class="ssrh-content">
						<?php foreach ($slides as $index => $slide) : ?>
							<?php
							$is_active = 0 === $index;
							$button_url = !empty($slide['button_url']['url']) ? $slide['button_url']['url'] : '';
							$button_target = !empty($slide['button_url']['is_external']) ? ' target="_blank"' : '';
							$button_nofollow = !empty($slide['button_url']['nofollow']) ? ' rel="nofollow"' : '';
							?>
							<article class="ssrh-copy-slide<?php echo $is_active ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>" <?php echo $is_active ? '' : 'aria-hidden="true"'; ?>>
								<?php if (!empty($slide['top_text'])) : ?>
									<div class="ssrh-eyebrow"><?php echo esc_html($slide['top_text']); ?></div>
								<?php endif; ?>
								<?php if (!empty($slide['title'])) : ?>
									<h1 class="ssrh-title"><?php echo esc_html($slide['title']); ?></h1>
								<?php endif; ?>
								<?php if (!empty($slide['bottom_text'])) : ?>
									<p class="ssrh-copy"><?php echo esc_html($slide['bottom_text']); ?></p>
								<?php endif; ?>
								<?php if (!empty($slide['button_text']) && $button_url) : ?>
									<a class="ssrh-button" href="<?php echo esc_url($button_url); ?>"<?php echo $button_target . $button_nofollow; ?>>
										<span><?php echo esc_html($slide['button_text']); ?></span>
									</a>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>

						<?php if ($show_navigation && count($slides) > 1) : ?>
							<div class="ssrh-nav" aria-label="<?php echo esc_attr__('Hero slides', 'simple-simple-rotating-hero'); ?>">
								<?php foreach ($slides as $index => $slide) : ?>
									<button class="ssrh-dot<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-slide="<?php echo esc_attr($index); ?>" aria-label="<?php echo esc_attr(sprintf(__('Show slide %d', 'simple-simple-rotating-hero'), $index + 1)); ?>"></button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</section>
				<?php
			}
		}
	}

	private function css() {
		return <<<'CSS'
.ssrh-hero {
	position: relative;
	display: flex;
	width: 100%;
	min-height: 88vh;
	overflow: hidden;
	isolation: isolate;
	background: #050505;
}

.ssrh-media,
.ssrh-media-slide,
.ssrh-overlay {
	position: absolute;
	inset: 0;
}

.ssrh-media {
	z-index: 0;
}

.ssrh-media-slide {
	opacity: 0;
	transform: scale(1.035);
	transition: opacity var(--ssrh-transition, 950ms) ease, transform calc(var(--ssrh-transition, 950ms) * 1.45) ease;
}

.ssrh-media-slide.is-active {
	opacity: 1;
	transform: scale(1);
	z-index: 1;
}

.ssrh-video,
.ssrh-poster {
	display: block;
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.ssrh-overlay {
	z-index: 1;
	background: #050505;
	opacity: .38;
	pointer-events: none;
}

.ssrh-content {
	position: relative;
	z-index: 2;
	display: flex;
	flex-direction: column;
	justify-content: center;
	width: 100%;
	max-width: 1180px;
	min-height: inherit;
	margin: 0 auto;
	padding: 72px 48px;
}

.ssrh-copy-slide {
	display: flex;
	flex-direction: column;
	align-items: flex-start;
	max-width: min(880px, 100%);
	opacity: 0;
	pointer-events: none;
	position: absolute;
	left: 48px;
	right: 48px;
	top: 50%;
	transform: translateY(-50%);
}

.ssrh-copy-slide.is-active {
	position: relative;
	left: auto;
	right: auto;
	top: auto;
	transform: none;
	opacity: 1;
	pointer-events: auto;
}

.ssrh-eyebrow,
.ssrh-title,
.ssrh-copy,
.ssrh-button {
	opacity: 0;
	transition:
		opacity 620ms ease,
		transform 760ms cubic-bezier(.22, 1, .36, 1);
}

.ssrh-eyebrow {
	margin: 0 0 12px;
	color: #fff;
	font-size: clamp(14px, 1.1vw, 17px);
	font-weight: 500;
	line-height: 1.25;
	transform: translate3d(0, -28px, 0);
}

.ssrh-title {
	margin: 0;
	color: #fff;
	font-size: clamp(58px, 10vw, 156px);
	font-weight: 700;
	line-height: .88;
	letter-spacing: 0;
	transform: translate3d(-54px, 0, 0);
}

.ssrh-copy {
	max-width: 720px;
	margin: 24px 0 0;
	color: #fff;
	font-size: clamp(18px, 1.8vw, 28px);
	font-weight: 400;
	line-height: 1.25;
	transform: translate3d(0, 34px, 0);
}

.ssrh-button {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-height: 46px;
	margin-top: 30px;
	padding: 12px 22px;
	border: 1px solid rgba(255,255,255,.72);
	border-radius: 999px;
	color: #fff;
	font-size: 15px;
	font-weight: 600;
	line-height: 1;
	text-decoration: none;
	transform: translate3d(0, 34px, 0);
	transition:
		color 240ms ease,
		background-color 240ms ease,
		border-color 240ms ease,
		opacity 620ms ease,
		transform 760ms cubic-bezier(.22, 1, .36, 1);
}

.ssrh-button:hover,
.ssrh-button:focus {
	background: #fff;
	color: #050505;
	text-decoration: none;
}

.ssrh-copy-slide.is-active .ssrh-eyebrow,
.ssrh-copy-slide.is-active .ssrh-title,
.ssrh-copy-slide.is-active .ssrh-copy,
.ssrh-copy-slide.is-active .ssrh-button {
	opacity: 1;
	transform: translate3d(0, 0, 0);
}

.ssrh-copy-slide.is-active .ssrh-eyebrow {
	transition-delay: 110ms;
}

.ssrh-copy-slide.is-active .ssrh-title {
	transition-delay: 210ms;
}

.ssrh-copy-slide.is-active .ssrh-copy {
	transition-delay: 340ms;
}

.ssrh-copy-slide.is-active .ssrh-button {
	transition-delay: 430ms;
}

.ssrh-nav {
	position: absolute;
	left: 48px;
	bottom: 36px;
	display: flex;
	gap: 10px;
	align-items: center;
}

.ssrh-dot {
	width: 34px;
	height: 3px;
	padding: 0;
	border: 0;
	border-radius: 999px;
	background: rgba(255,255,255,.38);
	cursor: pointer;
	transition: background-color 220ms ease, transform 220ms ease;
}

.ssrh-dot:hover,
.ssrh-dot:focus {
	background: rgba(255,255,255,.72);
	outline: 0;
}

.ssrh-dot.is-active {
	background: #fff;
	transform: scaleX(1.18);
}

@media (max-width: 767px) {
	.ssrh-content {
		padding: 56px 22px;
	}

	.ssrh-copy-slide {
		left: 22px;
		right: 22px;
	}

	.ssrh-title {
		font-size: clamp(48px, 17vw, 84px);
		line-height: .92;
	}

	.ssrh-copy {
		font-size: 18px;
	}

	.ssrh-nav {
		left: 22px;
		bottom: 24px;
	}

	.ssrh-dot {
		width: 28px;
	}
}

@media (prefers-reduced-motion: reduce) {
	.ssrh-media-slide,
	.ssrh-eyebrow,
	.ssrh-title,
	.ssrh-copy,
	.ssrh-button,
	.ssrh-dot {
		transition: none !important;
	}
}
CSS;
	}

	private function js() {
		return <<<'JS'
(function () {
	function initHero(root) {
		if (!root || root.dataset.ssrhReady === '1') {
			return;
		}

		root.dataset.ssrhReady = '1';

		var mediaSlides = Array.prototype.slice.call(root.querySelectorAll('.ssrh-media-slide'));
		var copySlides = Array.prototype.slice.call(root.querySelectorAll('.ssrh-copy-slide'));
		var dots = Array.prototype.slice.call(root.querySelectorAll('.ssrh-dot'));
		var interval = parseInt(root.dataset.interval || '6500', 10);
		var current = 0;
		var timer = null;
		var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		if (!mediaSlides.length || !copySlides.length) {
			return;
		}

		function videoFor(index) {
			return mediaSlides[index] ? mediaSlides[index].querySelector('video') : null;
		}

		function playVideo(index) {
			var video = videoFor(index);

			if (!video) {
				return;
			}

			video.currentTime = 0;
			var playPromise = video.play();

			if (playPromise && typeof playPromise.catch === 'function') {
				playPromise.catch(function () {});
			}
		}

		function pauseVideo(index) {
			var video = videoFor(index);

			if (video) {
				video.pause();
			}
		}

		function setActive(next) {
			if (next === current || !copySlides[next]) {
				return;
			}

			mediaSlides[current] && mediaSlides[current].classList.remove('is-active');
			copySlides[current] && copySlides[current].classList.remove('is-active');
			copySlides[current] && copySlides[current].setAttribute('aria-hidden', 'true');
			dots[current] && dots[current].classList.remove('is-active');
			pauseVideo(current);

			current = next;

			mediaSlides[current] && mediaSlides[current].classList.add('is-active');
			copySlides[current] && copySlides[current].classList.add('is-active');
			copySlides[current] && copySlides[current].removeAttribute('aria-hidden');
			dots[current] && dots[current].classList.add('is-active');
			playVideo(current);
		}

		function nextSlide() {
			setActive((current + 1) % copySlides.length);
		}

		function start() {
			if (prefersReducedMotion || copySlides.length < 2) {
				return;
			}

			stop();
			timer = window.setInterval(nextSlide, interval);
		}

		function stop() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				var next = parseInt(dot.dataset.slide || '0', 10);
				setActive(next);
				start();
			});
		});

		root.addEventListener('mouseenter', stop);
		root.addEventListener('mouseleave', start);
		root.addEventListener('focusin', stop);
		root.addEventListener('focusout', start);

		playVideo(0);
		start();
	}

	function initAll(scope) {
		var base = scope && scope.querySelectorAll ? scope : document;
		Array.prototype.slice.call(base.querySelectorAll('.ssrh-hero')).forEach(initHero);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	window.addEventListener('elementor/frontend/init', function () {
		if (!window.elementorFrontend || !window.elementorFrontend.hooks) {
			return;
		}

		window.elementorFrontend.hooks.addAction('frontend/element_ready/simple_simple_rotating_hero.default', function ($scope) {
			var node = $scope && $scope[0] ? $scope[0] : document;
			initAll(node);
		});
	});
})();
JS;
	}
}

new Simple_Simple_Rotating_Hero_Plugin();

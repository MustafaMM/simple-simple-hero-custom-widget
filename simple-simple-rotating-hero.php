<?php
/**
 * Plugin Name: Simple Simple Rotating Hero for Elementor
 * Description: Adds a responsive rotating video hero widget for Elementor.
 * Version: 1.0.2
 * Author: Simple Simple
 * Text Domain: simple-simple-rotating-hero
 */

if (!defined('ABSPATH')) {
	exit;
}

add_action('elementor/widgets/register', function ($widgets_manager) {
	if (!class_exists('\Elementor\Widget_Base') || class_exists('SSRH_Compact_Elementor_Widget')) {
		return;
	}

	class SSRH_Compact_Elementor_Widget extends \Elementor\Widget_Base {
		public function get_name() {
			return 'ssrh_compact_rotating_hero';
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

		protected function register_controls() {
			$this->start_controls_section(
				'slides_section',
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
					'default' => esc_html__('Agency of Record', 'simple-simple-rotating-hero'),
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'title',
				[
					'label' => esc_html__('Title / Client Name', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__('Psyc IME', 'simple-simple-rotating-hero'),
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'title_size',
				[
					'label' => esc_html__('Title Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'standard',
					'options' => [
						'standard' => esc_html__('Standard', 'simple-simple-rotating-hero'),
						'large' => esc_html__('Large', 'simple-simple-rotating-hero'),
					],
				]
			);

			$repeater->add_control(
				'description',
				[
					'label' => esc_html__('Description', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => '',
					'rows' => 4,
				]
			);

			$repeater->add_control(
				'bottom_text',
				[
					'label' => esc_html__('Bottom Text', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::TEXTAREA,
					'default' => '',
					'rows' => 4,
					'condition' => [
						'description' => '',
					],
				]
			);

			$repeater->add_control(
				'button_text',
				[
					'label' => esc_html__('Button Text', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__('SEE PROJECT', 'simple-simple-rotating-hero'),
				]
			);

			$repeater->add_control(
				'button_style',
				[
					'label' => esc_html__('Button Style', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'outline',
					'options' => [
						'outline' => esc_html__('Outline', 'simple-simple-rotating-hero'),
						'solid' => esc_html__('Solid', 'simple-simple-rotating-hero'),
					],
				]
			);

			$repeater->add_control(
				'button_url',
				[
					'label' => esc_html__('Button Link', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::URL,
					'placeholder' => 'https://example.com',
					'dynamic' => [
						'active' => true,
					],
				]
			);

			$repeater->add_control(
				'video',
				[
					'label' => esc_html__('Desktop Background Video', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'media_types' => ['video'],
				]
			);

			$repeater->add_control(
				'mobile_video',
				[
					'label' => esc_html__('Mobile Background Video', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'media_types' => ['video'],
					'description' => esc_html__('Optional. Used on screens 767px wide and below. If empty, the desktop video is used.', 'simple-simple-rotating-hero'),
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
							'top_text' => esc_html__('Agency of Record', 'simple-simple-rotating-hero'),
							'title' => esc_html__('Psyc IME', 'simple-simple-rotating-hero'),
							'description' => esc_html__('Simple Simple established PsycIME as Canada\'s trusted medico-legal psychiatric IME leader through cohesive branding, data-driven strategy, and a communications ecosystem that inspires professional credibility.', 'simple-simple-rotating-hero'),
							'button_text' => esc_html__('SEE PROJECT', 'simple-simple-rotating-hero'),
						],
					],
					'title_field' => '{{{ title }}}',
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

			$this->end_controls_section();

			$this->start_controls_section(
				'layout_section',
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
						'size' => 78,
					],
					'mobile_default' => [
						'unit' => 'px',
						'size' => 620,
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => 'min-height: {{SIZE}}{{UNIT}};',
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

			$this->end_controls_section();

			$this->start_controls_section(
				'style_overlay_section',
				[
					'label' => esc_html__('Overlay', 'simple-simple-rotating-hero'),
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
						'size' => 0.45,
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-overlay' => 'opacity: {{SIZE}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'style_top_text_section',
				[
					'label' => esc_html__('Top Text', 'simple-simple-rotating-hero'),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'top_text_color',
				[
					'label' => esc_html__('Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'top_text_font_family',
				[
					'label' => esc_html__('Font Family', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::FONT,
					'default' => '',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-font-family: "{{VALUE}}";',
					],
				]
			);

			$this->add_responsive_control(
				'top_text_size',
				[
					'label' => esc_html__('Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'rem'],
					'range' => [
						'px' => [
							'min' => 10,
							'max' => 64,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-size: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'top_text_weight',
				[
					'label' => esc_html__('Weight', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => '700',
					'options' => [
						'400' => '400',
						'500' => '500',
						'600' => '600',
						'700' => '700',
						'800' => '800',
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-weight: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'top_text_style',
				[
					'label' => esc_html__('Style', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'normal',
					'options' => [
						'normal' => esc_html__('Normal', 'simple-simple-rotating-hero'),
						'italic' => esc_html__('Italic', 'simple-simple-rotating-hero'),
						'oblique' => esc_html__('Oblique', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-style: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'top_text_transform',
				[
					'label' => esc_html__('Transform', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('Default', 'simple-simple-rotating-hero'),
						'uppercase' => esc_html__('Uppercase', 'simple-simple-rotating-hero'),
						'lowercase' => esc_html__('Lowercase', 'simple-simple-rotating-hero'),
						'capitalize' => esc_html__('Capitalize', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-transform: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'top_text_decoration',
				[
					'label' => esc_html__('Decoration', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('None', 'simple-simple-rotating-hero'),
						'underline' => esc_html__('Underline', 'simple-simple-rotating-hero'),
						'overline' => esc_html__('Overline', 'simple-simple-rotating-hero'),
						'line-through' => esc_html__('Line Through', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-decoration: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'top_text_letter_spacing',
				[
					'label' => esc_html__('Letter Spacing', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'em'],
					'range' => [
						'px' => [
							'min' => -2,
							'max' => 12,
							'step' => 0.1,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-eyebrow-letter-spacing: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'style_title_section',
				[
					'label' => esc_html__('Main Title', 'simple-simple-rotating-hero'),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'title_color',
				[
					'label' => esc_html__('Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'title_font_family',
				[
					'label' => esc_html__('Font Family', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::FONT,
					'default' => '',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-font-family: "{{VALUE}}";',
					],
				]
			);

			$this->add_responsive_control(
				'title_size_standard',
				[
					'label' => esc_html__('Standard Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'rem'],
					'range' => [
						'px' => [
							'min' => 24,
							'max' => 160,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-size: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'title_size_large',
				[
					'label' => esc_html__('Large Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'rem'],
					'range' => [
						'px' => [
							'min' => 48,
							'max' => 240,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-large-size: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'title_weight',
				[
					'label' => esc_html__('Weight', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => '600',
					'options' => [
						'400' => '400',
						'500' => '500',
						'600' => '600',
						'700' => '700',
						'800' => '800',
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-weight: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'title_line_height',
				[
					'label' => esc_html__('Line Height', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'range' => [
						'px' => [
							'min' => 0.75,
							'max' => 1.4,
							'step' => 0.01,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-line-height: {{SIZE}};',
					],
				]
			);

			$this->add_control(
				'title_style',
				[
					'label' => esc_html__('Style', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'normal',
					'options' => [
						'normal' => esc_html__('Normal', 'simple-simple-rotating-hero'),
						'italic' => esc_html__('Italic', 'simple-simple-rotating-hero'),
						'oblique' => esc_html__('Oblique', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-style: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'title_transform',
				[
					'label' => esc_html__('Transform', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('Default', 'simple-simple-rotating-hero'),
						'uppercase' => esc_html__('Uppercase', 'simple-simple-rotating-hero'),
						'lowercase' => esc_html__('Lowercase', 'simple-simple-rotating-hero'),
						'capitalize' => esc_html__('Capitalize', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-transform: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'title_decoration',
				[
					'label' => esc_html__('Decoration', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('None', 'simple-simple-rotating-hero'),
						'underline' => esc_html__('Underline', 'simple-simple-rotating-hero'),
						'overline' => esc_html__('Overline', 'simple-simple-rotating-hero'),
						'line-through' => esc_html__('Line Through', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-decoration: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'title_letter_spacing',
				[
					'label' => esc_html__('Letter Spacing', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'em'],
					'range' => [
						'px' => [
							'min' => -5,
							'max' => 16,
							'step' => 0.1,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-title-letter-spacing: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'style_description_section',
				[
					'label' => esc_html__('Paragraph', 'simple-simple-rotating-hero'),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'description_color',
				[
					'label' => esc_html__('Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'description_font_family',
				[
					'label' => esc_html__('Font Family', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::FONT,
					'default' => '',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-font-family: "{{VALUE}}";',
					],
				]
			);

			$this->add_responsive_control(
				'description_size',
				[
					'label' => esc_html__('Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'rem'],
					'range' => [
						'px' => [
							'min' => 12,
							'max' => 48,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-size: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'description_weight',
				[
					'label' => esc_html__('Weight', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => '700',
					'options' => [
						'400' => '400',
						'500' => '500',
						'600' => '600',
						'700' => '700',
						'800' => '800',
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-weight: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'description_line_height',
				[
					'label' => esc_html__('Line Height', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'range' => [
						'px' => [
							'min' => 1,
							'max' => 2,
							'step' => 0.01,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-line-height: {{SIZE}};',
					],
				]
			);

			$this->add_responsive_control(
				'description_width',
				[
					'label' => esc_html__('Max Width', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', '%'],
					'range' => [
						'px' => [
							'min' => 220,
							'max' => 1200,
						],
						'%' => [
							'min' => 30,
							'max' => 100,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-width: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'description_style',
				[
					'label' => esc_html__('Style', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'normal',
					'options' => [
						'normal' => esc_html__('Normal', 'simple-simple-rotating-hero'),
						'italic' => esc_html__('Italic', 'simple-simple-rotating-hero'),
						'oblique' => esc_html__('Oblique', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-style: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'description_transform',
				[
					'label' => esc_html__('Transform', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('Default', 'simple-simple-rotating-hero'),
						'uppercase' => esc_html__('Uppercase', 'simple-simple-rotating-hero'),
						'lowercase' => esc_html__('Lowercase', 'simple-simple-rotating-hero'),
						'capitalize' => esc_html__('Capitalize', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-transform: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'description_decoration',
				[
					'label' => esc_html__('Decoration', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('None', 'simple-simple-rotating-hero'),
						'underline' => esc_html__('Underline', 'simple-simple-rotating-hero'),
						'overline' => esc_html__('Overline', 'simple-simple-rotating-hero'),
						'line-through' => esc_html__('Line Through', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-decoration: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'description_letter_spacing',
				[
					'label' => esc_html__('Letter Spacing', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'em'],
					'range' => [
						'px' => [
							'min' => -2,
							'max' => 12,
							'step' => 0.1,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-body-letter-spacing: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			$this->start_controls_section(
				'style_button_section',
				[
					'label' => esc_html__('Button', 'simple-simple-rotating-hero'),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'button_text_color',
				[
					'label' => esc_html__('Text Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-text: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_background_color',
				[
					'label' => esc_html__('Background', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => 'rgba(255,255,255,0)',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-bg: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_border_color',
				[
					'label' => esc_html__('Border Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => 'rgba(255,255,255,0.82)',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-border: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_hover_heading',
				[
					'label' => esc_html__('Hover', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);

			$this->add_control(
				'button_hover_text_color',
				[
					'label' => esc_html__('Hover Text Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#222222',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-hover-text: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_hover_background_color',
				[
					'label' => esc_html__('Hover Background', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-hover-bg: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_hover_border_color',
				[
					'label' => esc_html__('Hover Border Color', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-hover-border: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_typography_heading',
				[
					'label' => esc_html__('Typography', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				]
			);

			$this->add_control(
				'button_font_family',
				[
					'label' => esc_html__('Font Family', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::FONT,
					'default' => '',
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-font-family: "{{VALUE}}";',
					],
				]
			);

			$this->add_responsive_control(
				'button_text_size',
				[
					'label' => esc_html__('Text Size', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'rem'],
					'range' => [
						'px' => [
							'min' => 10,
							'max' => 40,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-size: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'button_text_weight',
				[
					'label' => esc_html__('Weight', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => '800',
					'options' => [
						'400' => '400',
						'500' => '500',
						'600' => '600',
						'700' => '700',
						'800' => '800',
						'900' => '900',
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-weight: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_text_style',
				[
					'label' => esc_html__('Style', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'normal',
					'options' => [
						'normal' => esc_html__('Normal', 'simple-simple-rotating-hero'),
						'italic' => esc_html__('Italic', 'simple-simple-rotating-hero'),
						'oblique' => esc_html__('Oblique', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-style: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_text_transform',
				[
					'label' => esc_html__('Transform', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'uppercase',
					'options' => [
						'none' => esc_html__('Default', 'simple-simple-rotating-hero'),
						'uppercase' => esc_html__('Uppercase', 'simple-simple-rotating-hero'),
						'lowercase' => esc_html__('Lowercase', 'simple-simple-rotating-hero'),
						'capitalize' => esc_html__('Capitalize', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-transform: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'button_text_decoration',
				[
					'label' => esc_html__('Decoration', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'options' => [
						'none' => esc_html__('None', 'simple-simple-rotating-hero'),
						'underline' => esc_html__('Underline', 'simple-simple-rotating-hero'),
						'overline' => esc_html__('Overline', 'simple-simple-rotating-hero'),
						'line-through' => esc_html__('Line Through', 'simple-simple-rotating-hero'),
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-decoration: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'button_letter_spacing',
				[
					'label' => esc_html__('Letter Spacing', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'em'],
					'range' => [
						'px' => [
							'min' => -2,
							'max' => 12,
							'step' => 0.1,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-letter-spacing: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'button_padding',
				[
					'label' => esc_html__('Padding', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => ['px', 'em'],
					'default' => [
						'top' => 16,
						'right' => 22,
						'bottom' => 16,
						'left' => 22,
						'unit' => 'px',
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'button_radius',
				[
					'label' => esc_html__('Border Radius', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', '%'],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 80,
						],
						'%' => [
							'min' => 0,
							'max' => 50,
						],
					],
					'default' => [
						'unit' => 'px',
						'size' => 0,
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-radius: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'button_min_width',
				[
					'label' => esc_html__('Min Width', 'simple-simple-rotating-hero'),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => ['px', 'em'],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 360,
						],
					],
					'default' => [
						'unit' => 'px',
						'size' => 164,
					],
					'selectors' => [
						'{{WRAPPER}} .ssrh-widget' => '--ssrh-button-min-width: {{SIZE}}{{UNIT}};',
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

			$interval = !empty($settings['autoplay_interval']) ? absint($settings['autoplay_interval']) : 6500;
			$transition = !empty($settings['transition_speed']) ? absint($settings['transition_speed']) : 950;
			$widget_id = 'ssrh-' . esc_attr($this->get_id());
			?>
			<section id="<?php echo esc_attr($widget_id); ?>" class="ssrh-widget" data-interval="<?php echo esc_attr($interval); ?>" data-transition="<?php echo esc_attr($transition); ?>" style="--ssrh-transition: <?php echo esc_attr($transition); ?>ms;">
				<div class="ssrh-media" aria-hidden="true">
					<?php foreach ($slides as $index => $slide) : ?>
						<?php
						$video_url = !empty($slide['video']['url']) ? $slide['video']['url'] : '';
						$mobile_video_url = !empty($slide['mobile_video']['url']) ? $slide['mobile_video']['url'] : '';
						$poster_url = !empty($slide['poster']['url']) ? $slide['poster']['url'] : '';
						$is_active = 0 === $index;
						?>
						<div class="ssrh-media-slide<?php echo $is_active ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>">
							<?php if ($video_url || $mobile_video_url) : ?>
								<video class="ssrh-video" muted playsinline loop preload="<?php echo $is_active ? 'metadata' : 'none'; ?>" data-desktop-src="<?php echo esc_url($video_url); ?>" data-mobile-src="<?php echo esc_url($mobile_video_url); ?>" <?php echo $poster_url ? 'poster="' . esc_url($poster_url) . '"' : ''; ?>></video>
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
						$description = !empty($slide['description']) ? $slide['description'] : (!empty($slide['bottom_text']) ? $slide['bottom_text'] : '');
						$title_size = !empty($slide['title_size']) && 'large' === $slide['title_size'] ? ' title-large' : '';
						$button_style = !empty($slide['button_style']) && 'solid' === $slide['button_style'] ? ' btn-solid' : ' btn-outline';
						?>
						<article class="ssrh-copy-slide<?php echo $is_active ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>" <?php echo $is_active ? '' : 'aria-hidden="true"'; ?>>
							<?php if (!empty($slide['top_text'])) : ?>
								<div class="ssrh-eyebrow"><?php echo esc_html($slide['top_text']); ?></div>
							<?php endif; ?>

							<?php if (!empty($slide['title'])) : ?>
								<h1 class="ssrh-title<?php echo esc_attr($title_size); ?>"><?php echo esc_html($slide['title']); ?></h1>
							<?php endif; ?>

							<?php if ($description) : ?>
								<p class="ssrh-copy"><?php echo esc_html($description); ?></p>
							<?php endif; ?>

							<?php if (!empty($slide['button_text']) && $button_url) : ?>
								<a class="ssrh-button<?php echo esc_attr($button_style); ?>" href="<?php echo esc_url($button_url); ?>"<?php echo $button_target . $button_nofollow; ?>>
									<span><?php echo esc_html($slide['button_text']); ?></span>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>

					<?php if (count($slides) > 1) : ?>
						<div class="ssrh-nav" aria-label="<?php echo esc_attr__('Hero slides', 'simple-simple-rotating-hero'); ?>">
							<?php foreach ($slides as $index => $slide) : ?>
								<button class="ssrh-dot<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-slide="<?php echo esc_attr($index); ?>" aria-label="<?php echo esc_attr(sprintf(__('Show slide %d', 'simple-simple-rotating-hero'), $index + 1)); ?>"></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<style>
				.ssrh-widget {
					position: relative;
					display: flex;
					width: 100%;
					min-height: 88vh;
					overflow: hidden;
					isolation: isolate;
					background: #050505;
					font-family: inherit;
				}

				.ssrh-widget .ssrh-media,
				.ssrh-widget .ssrh-media-slide,
				.ssrh-widget .ssrh-overlay {
					position: absolute;
					inset: 0;
				}

				.ssrh-widget .ssrh-media {
					z-index: 0;
				}

				.ssrh-widget .ssrh-media-slide {
					opacity: 0;
					transform: scale(1.035);
					transition: opacity var(--ssrh-transition, 950ms) ease, transform calc(var(--ssrh-transition, 950ms) * 1.45) ease;
				}

				.ssrh-widget .ssrh-media-slide.is-active {
					opacity: 1;
					transform: scale(1);
					z-index: 1;
				}

				.ssrh-widget .ssrh-video,
				.ssrh-widget .ssrh-poster {
					display: block;
					width: 100%;
					height: 100%;
					object-fit: cover;
				}

				.ssrh-widget .ssrh-overlay {
					z-index: 1;
					background: #050505;
					opacity: .45;
					pointer-events: none;
				}

				.ssrh-widget .ssrh-content {
					position: relative;
					z-index: 2;
					display: flex;
					flex-direction: column;
					justify-content: center;
					width: 100%;
					max-width: 1280px;
					min-height: inherit;
					margin: 0 auto;
					padding: 72px 48px;
				}

				.ssrh-widget .ssrh-copy-slide {
					display: flex;
					flex-direction: column;
					align-items: flex-start;
					max-width: min(900px, 100%);
					opacity: 0;
					pointer-events: none;
					position: absolute;
					left: 48px;
					right: 48px;
					top: 50%;
					transform: translateY(-50%);
				}

				.ssrh-widget .ssrh-copy-slide.is-active {
					position: relative;
					left: auto;
					right: auto;
					top: auto;
					transform: none;
					opacity: 1;
					pointer-events: auto;
				}

				.ssrh-widget .ssrh-eyebrow,
				.ssrh-widget .ssrh-title,
				.ssrh-widget .ssrh-copy,
				.ssrh-widget .ssrh-button {
					opacity: 0;
					transition:
						opacity 620ms ease,
						transform 760ms cubic-bezier(.22, 1, .36, 1);
				}

				.ssrh-widget .ssrh-eyebrow {
					margin: 0 0 12px;
					color: var(--ssrh-eyebrow-color, #fff);
					font-family: var(--ssrh-eyebrow-font-family, inherit);
					font-size: var(--ssrh-eyebrow-size, clamp(14px, 1vw, 17px));
					font-weight: var(--ssrh-eyebrow-weight, 700);
					font-style: var(--ssrh-eyebrow-style, normal);
					line-height: 1.25;
					letter-spacing: var(--ssrh-eyebrow-letter-spacing, 0);
					text-decoration: var(--ssrh-eyebrow-decoration, none);
					text-transform: var(--ssrh-eyebrow-transform, none);
					transform: translate3d(0, -28px, 0);
				}

				.ssrh-widget .ssrh-title {
					margin: 0;
					color: var(--ssrh-title-color, #fff);
					font-family: var(--ssrh-title-font-family, inherit);
					font-size: var(--ssrh-title-size, clamp(44px, 4.6vw, 72px));
					font-weight: var(--ssrh-title-weight, 600);
					font-style: var(--ssrh-title-style, normal);
					line-height: var(--ssrh-title-line-height, 1.05);
					letter-spacing: var(--ssrh-title-letter-spacing, 0);
					text-decoration: var(--ssrh-title-decoration, none);
					text-transform: var(--ssrh-title-transform, none);
					transform: translate3d(-54px, 0, 0);
				}

				.ssrh-widget .ssrh-title.title-large {
					font-size: var(--ssrh-title-large-size, clamp(72px, 9vw, 150px));
					line-height: var(--ssrh-title-line-height, .92);
				}

				.ssrh-widget .ssrh-copy {
					max-width: var(--ssrh-body-width, 810px);
					margin: 14px 0 0;
					color: var(--ssrh-body-color, #fff);
					font-family: var(--ssrh-body-font-family, inherit);
					font-size: var(--ssrh-body-size, clamp(16px, 1.35vw, 20px));
					font-weight: var(--ssrh-body-weight, 700);
					font-style: var(--ssrh-body-style, normal);
					line-height: var(--ssrh-body-line-height, 1.55);
					letter-spacing: var(--ssrh-body-letter-spacing, 0);
					text-decoration: var(--ssrh-body-decoration, none);
					text-transform: var(--ssrh-body-transform, none);
					transform: translate3d(0, 34px, 0);
				}

				.ssrh-widget .ssrh-button {
					display: inline-flex;
					align-items: center;
					justify-content: center;
					min-width: var(--ssrh-button-min-width, 164px);
					min-height: 51px;
					margin-top: 34px;
					padding: var(--ssrh-button-padding, 16px 22px);
					border: 1px solid var(--ssrh-button-border, rgba(255,255,255,.82));
					border-radius: var(--ssrh-button-radius, 0);
					background: var(--ssrh-button-bg, transparent);
					color: var(--ssrh-button-text, #fff);
					font-family: var(--ssrh-button-font-family, inherit);
					font-size: var(--ssrh-button-size, 16px);
					font-weight: var(--ssrh-button-weight, 800);
					font-style: var(--ssrh-button-style, normal);
					line-height: 1;
					letter-spacing: var(--ssrh-button-letter-spacing, 0);
					text-decoration: var(--ssrh-button-decoration, none);
					text-transform: var(--ssrh-button-transform, uppercase);
					transform: translate3d(0, 34px, 0);
					transition:
						color 240ms ease,
						background-color 240ms ease,
						border-color 240ms ease,
						opacity 620ms ease,
						transform 760ms cubic-bezier(.22, 1, .36, 1);
				}

				.ssrh-widget .ssrh-button.btn-solid,
				.ssrh-widget .ssrh-button:hover,
				.ssrh-widget .ssrh-button:focus {
					background: var(--ssrh-button-hover-bg, #fff);
					border-color: var(--ssrh-button-hover-border, #fff);
					color: var(--ssrh-button-hover-text, #222);
					text-decoration: none;
				}

				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-eyebrow,
				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-title,
				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-copy,
				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-button {
					opacity: 1;
					transform: translate3d(0, 0, 0);
				}

				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-eyebrow {
					transition-delay: 110ms;
				}

				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-title {
					transition-delay: 210ms;
				}

				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-copy {
					transition-delay: 340ms;
				}

				.ssrh-widget .ssrh-copy-slide.is-active .ssrh-button {
					transition-delay: 430ms;
				}

				.ssrh-widget .ssrh-nav {
					position: absolute;
					left: 48px;
					bottom: 36px;
					display: flex;
					gap: 10px;
					align-items: center;
				}

				.ssrh-widget .ssrh-dot {
					width: 34px;
					height: 3px;
					padding: 0;
					border: 0;
					border-radius: 999px;
					background: rgba(255,255,255,.38);
					cursor: pointer;
					transition: background-color 220ms ease, transform 220ms ease;
				}

				.ssrh-widget .ssrh-dot:hover,
				.ssrh-widget .ssrh-dot:focus {
					background: rgba(255,255,255,.72);
					outline: 0;
				}

				.ssrh-widget .ssrh-dot.is-active {
					background: #fff;
					transform: scaleX(1.18);
				}

				@media (max-width: 767px) {
					.ssrh-widget .ssrh-content {
						padding: 56px 22px;
					}

					.ssrh-widget .ssrh-copy-slide {
						left: 22px;
						right: 22px;
					}

					.ssrh-widget .ssrh-title {
						font-size: var(--ssrh-title-size, clamp(38px, 12vw, 64px));
					}

					.ssrh-widget .ssrh-title.title-large {
						font-size: var(--ssrh-title-large-size, clamp(54px, 17vw, 92px));
					}

					.ssrh-widget .ssrh-copy {
						font-size: var(--ssrh-body-size, 17px);
					}

					.ssrh-widget .ssrh-nav {
						left: 22px;
						bottom: 24px;
					}

					.ssrh-widget .ssrh-dot {
						width: 28px;
					}
				}

				@media (prefers-reduced-motion: reduce) {
					.ssrh-widget .ssrh-media-slide,
					.ssrh-widget .ssrh-eyebrow,
					.ssrh-widget .ssrh-title,
					.ssrh-widget .ssrh-copy,
					.ssrh-widget .ssrh-button,
					.ssrh-widget .ssrh-dot {
						transition: none !important;
					}
				}
			</style>

			<script>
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
						var mobileQuery = window.matchMedia ? window.matchMedia('(max-width: 767px)') : null;
						var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

						if (!mediaSlides.length || !copySlides.length) {
							return;
						}

						function videoFor(index) {
							return mediaSlides[index] ? mediaSlides[index].querySelector('video') : null;
						}

						function isMobileVideoViewport() {
							return !!(mobileQuery && mobileQuery.matches);
						}

						function preferredVideoSrc(video) {
							var desktopSrc = video.dataset.desktopSrc || '';
							var mobileSrc = video.dataset.mobileSrc || '';

							if (isMobileVideoViewport() && mobileSrc) {
								return mobileSrc;
							}

							return desktopSrc || mobileSrc;
						}

						function ensureVideoSource(video) {
							var src = preferredVideoSrc(video);

							if (!src) {
								return false;
							}

							if (video.dataset.currentSrc === src && video.getAttribute('src') === src) {
								return true;
							}

							video.pause();
							video.setAttribute('src', src);
							video.dataset.currentSrc = src;
							video.load();

							return true;
						}

						function playVideo(index) {
							var video = videoFor(index);

							if (!video) {
								return;
							}

							if (!ensureVideoSource(video)) {
								return;
							}

							try {
								video.currentTime = 0;
							} catch (error) {}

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

							if (mediaSlides[current]) {
								mediaSlides[current].classList.remove('is-active');
							}
							if (copySlides[current]) {
								copySlides[current].classList.remove('is-active');
								copySlides[current].setAttribute('aria-hidden', 'true');
							}
							if (dots[current]) {
								dots[current].classList.remove('is-active');
							}
							pauseVideo(current);

							current = next;

							if (mediaSlides[current]) {
								mediaSlides[current].classList.add('is-active');
							}
							if (copySlides[current]) {
								copySlides[current].classList.add('is-active');
								copySlides[current].removeAttribute('aria-hidden');
							}
							if (dots[current]) {
								dots[current].classList.add('is-active');
							}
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

						function refreshActiveVideoSource() {
							var activeVideo = videoFor(current);

							if (!activeVideo) {
								return;
							}

							ensureVideoSource(activeVideo);
							playVideo(current);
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

						if (mobileQuery) {
							if (typeof mobileQuery.addEventListener === 'function') {
								mobileQuery.addEventListener('change', refreshActiveVideoSource);
							} else if (typeof mobileQuery.addListener === 'function') {
								mobileQuery.addListener(refreshActiveVideoSource);
							}
						}

						playVideo(0);
						start();
					}

					function initAll(scope) {
						var base = scope && scope.querySelectorAll ? scope : document;
						Array.prototype.slice.call(base.querySelectorAll('.ssrh-widget')).forEach(initHero);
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

						window.elementorFrontend.hooks.addAction('frontend/element_ready/ssrh_compact_rotating_hero.default', function ($scope) {
							var node = $scope && $scope[0] ? $scope[0] : document;
							initAll(node);
						});
					});
				})();
			</script>
			<?php
		}
	}

	$widgets_manager->register(new SSRH_Compact_Elementor_Widget());
});

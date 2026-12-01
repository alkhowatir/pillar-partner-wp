<?php
/**
 * Market Entry Assessment Wizard Elementor Free Widget.
 *
 * Renders the 4-step interactive assessment wizard matching the Pillar Partners
 * static HTML DOM structure, CSS classes, and WhatsApp handoff behavior 1:1.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

final class PP_Assessment_Widget extends Widget_Base {

	public function get_name(): string {
		return 'pp_market_assessment';
	}

	public function get_title(): string {
		return esc_html__( 'Market Entry Assessment', 'pillar-partners-core' );
	}

	public function get_icon(): string {
		return 'eicon-form-horizontal';
	}

	public function get_categories(): array {
		return [ 'pillar-partners' ];
	}

	public function get_script_depends(): array {
		return [ 'pp-assessment' ];
	}

	protected function register_controls(): void {
		// Step 1: Corporate Structure & Expansion Status
		$this->start_controls_section(
			'section_step1',
			[
				'label' => esc_html__( 'Step 1: Entity Structure', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'step1_title',
			[
				'label'       => esc_html__( 'Step 1 Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '1. Corporate Structure & Expansion Status', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'step1_desc',
			[
				'label'   => esc_html__( 'Step 1 Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Select the legal entity profile that matches your organization:', 'pillar-partners-core' ),
			]
		);

		$entity_repeater = new Repeater();
		$entity_repeater->add_control(
			'opt_key',
			[
				'label' => esc_html__( 'Option Key', 'pillar-partners-core' ),
				'type'  => Controls_Manager::TEXT,
			]
		);
		$entity_repeater->add_control(
			'opt_title',
			[
				'label'       => esc_html__( 'Option Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		$entity_repeater->add_control(
			'opt_desc',
			[
				'label' => esc_html__( 'Option Description', 'pillar-partners-core' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 2,
			]
		);
		$entity_repeater->add_control(
			'route_result',
			[
				'label'       => esc_html__( 'Recommended Route Result', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		$entity_repeater->add_control(
			'timeline_result',
			[
				'label'       => esc_html__( 'Estimated Timeline Result', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$this->add_control(
			'entity_options',
			[
				'label'       => esc_html__( 'Entity Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $entity_repeater->get_controls(),
				'title_field' => '{{{ opt_title }}}',
				'default'     => [
					[
						'opt_key'         => 'foreign_misa',
						'opt_title'       => esc_html__( 'Foreign Multinational (MISA / RHQ)', 'pillar-partners-core' ),
						'opt_desc'        => esc_html__( 'Establishing a new branch, subsidiary, or Regional Headquarters in Riyadh.', 'pillar-partners-core' ),
						'route_result'    => esc_html__( '100% Foreign-Owned LLC via Ministry of Investment (MISA)', 'pillar-partners-core' ),
						'timeline_result' => esc_html__( '10–14 business days', 'pillar-partners-core' ),
					],
					[
						'opt_key'         => 'foreign_branch',
						'opt_title'       => esc_html__( 'Expanding Foreign Branch', 'pillar-partners-core' ),
						'opt_desc'        => esc_html__( 'Existing foreign commercial entity scaling operations and headcount.', 'pillar-partners-core' ),
						'route_result'    => esc_html__( 'Foreign Commercial Branch Registration & Unified Number', 'pillar-partners-core' ),
						'timeline_result' => esc_html__( '7–10 business days', 'pillar-partners-core' ),
					],
					[
						'opt_key'         => 'saudi_midmarket',
						'opt_title'       => esc_html__( 'Saudi Mid-Market Enterprise', 'pillar-partners-core' ),
						'opt_desc'        => esc_html__( 'Locally registered company scaling from 50 to 500+ employees.', 'pillar-partners-core' ),
						'route_result'    => esc_html__( 'Enterprise HR Structuring & Turnkey WPS/Qiwa Retainer', 'pillar-partners-core' ),
						'timeline_result' => esc_html__( 'Immediate / 5 business days', 'pillar-partners-core' ),
					],
					[
						'opt_key'         => 'tech_startup',
						'opt_title'       => esc_html__( 'High-Growth Tech Startup', 'pillar-partners-core' ),
						'opt_desc'        => esc_html__( 'Fast-moving scale-up requiring lean setup, visas, and agile HR.', 'pillar-partners-core' ),
						'route_result'    => esc_html__( 'Entrepreneurial MISA License & Fast-Track Tech Work Permits', 'pillar-partners-core' ),
						'timeline_result' => esc_html__( '5–7 business days', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->end_controls_section();

		// Step 2: Projected Headcount Scale
		$this->start_controls_section(
			'section_step2',
			[
				'label' => esc_html__( 'Step 2: Headcount Scale', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'step2_title',
			[
				'label'       => esc_html__( 'Step 2 Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '2. Projected Headcount Scale (Year 1)', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'step2_desc',
			[
				'label'   => esc_html__( 'Step 2 Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Select your expected team size within the next 12 months:', 'pillar-partners-core' ),
			]
		);

		$team_repeater = new Repeater();
		$team_repeater->add_control(
			'opt_key',
			[
				'label' => esc_html__( 'Option Key', 'pillar-partners-core' ),
				'type'  => Controls_Manager::TEXT,
			]
		);
		$team_repeater->add_control(
			'opt_title',
			[
				'label'       => esc_html__( 'Option Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		$team_repeater->add_control(
			'opt_desc',
			[
				'label' => esc_html__( 'Option Description', 'pillar-partners-core' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 2,
			]
		);

		$this->add_control(
			'team_options',
			[
				'label'       => esc_html__( 'Team Size Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $team_repeater->get_controls(),
				'title_field' => '{{{ opt_title }}}',
				'default'     => [
					[
						'opt_key'   => '1_10',
						'opt_title' => esc_html__( '1 – 10 Employees', 'pillar-partners-core' ),
						'opt_desc'  => esc_html__( 'Initial executive presence and market entry team.', 'pillar-partners-core' ),
					],
					[
						'opt_key'   => '11_50',
						'opt_title' => esc_html__( '11 – 50 Employees', 'pillar-partners-core' ),
						'opt_desc'  => esc_html__( 'Active operational team requiring structured HR & payroll.', 'pillar-partners-core' ),
					],
					[
						'opt_key'   => '51_200',
						'opt_title' => esc_html__( '51 – 200 Employees', 'pillar-partners-core' ),
						'opt_desc'  => esc_html__( 'Mid-scale enterprise requiring dedicated GRO & platform management.', 'pillar-partners-core' ),
					],
					[
						'opt_key'   => '200_plus',
						'opt_title' => esc_html__( '200+ Enterprise', 'pillar-partners-core' ),
						'opt_desc'  => esc_html__( 'Large-scale organization needing comprehensive HR transformation.', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->end_controls_section();

		// Step 3: Operational Scope Required
		$this->start_controls_section(
			'section_step3',
			[
				'label' => esc_html__( 'Step 3: Operational Scope', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'step3_title',
			[
				'label'       => esc_html__( 'Step 3 Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '3. Operational Scope Required', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'step3_desc',
			[
				'label'   => esc_html__( 'Step 3 Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Select all relevant capability areas needed (multi-select):', 'pillar-partners-core' ),
			]
		);

		$scope_repeater = new Repeater();
		$scope_repeater->add_control(
			'opt_label',
			[
				'label'       => esc_html__( 'Scope Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		$scope_repeater->add_control(
			'default_checked',
			[
				'label'        => esc_html__( 'Checked by Default', 'pillar-partners-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'pillar-partners-core' ),
				'label_off'    => esc_html__( 'No', 'pillar-partners-core' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'scope_options',
			[
				'label'       => esc_html__( 'Scope Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $scope_repeater->get_controls(),
				'title_field' => '{{{ opt_label }}}',
				'default'     => [
					[
						'opt_label'       => esc_html__( 'MISA Foreign Investment License & CR Issuance', 'pillar-partners-core' ),
						'default_checked' => 'yes',
					],
					[
						'opt_label'       => esc_html__( 'Full Employee Lifecycle & Bilingual Contracts', 'pillar-partners-core' ),
						'default_checked' => '',
					],
					[
						'opt_label'       => esc_html__( 'Executive Search & Saudization Planning', 'pillar-partners-core' ),
						'default_checked' => '',
					],
					[
						'opt_label'       => esc_html__( 'Payroll Processing & WPS Mudad Compliance', 'pillar-partners-core' ),
						'default_checked' => 'yes',
					],
					[
						'opt_label'       => esc_html__( 'Qiwa, Muqeem, GOSI & Balady Management', 'pillar-partners-core' ),
						'default_checked' => 'yes',
					],
					[
						'opt_label'       => esc_html__( 'HRMS / HRIS Implementation & Analytics', 'pillar-partners-core' ),
						'default_checked' => '',
					],
				],
			]
		);

		$this->end_controls_section();

		// Step 4: Contact Details
		$this->start_controls_section(
			'section_step4',
			[
				'label' => esc_html__( 'Step 4: Contact Fields', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'step4_title',
			[
				'label'       => esc_html__( 'Step 4 Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '4. Executive Briefing Delivery', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'step4_desc',
			[
				'label'   => esc_html__( 'Step 4 Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Enter your contact details to receive your customized Saudi Establishment Roadmap:', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_name',
			[
				'label'   => esc_html__( 'Full Name Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Full Name', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_email',
			[
				'label'   => esc_html__( 'Email Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Corporate Work Email', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_phone',
			[
				'label'   => esc_html__( 'Phone Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( "Mobile Phone (+966 / Int'l)", 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_company',
			[
				'label'   => esc_html__( 'Company Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Organization Name', 'pillar-partners-core' ),
			]
		);

		$this->end_controls_section();

		// Buttons & Summary Labels
		$this->start_controls_section(
			'section_buttons_summary',
			[
				'label' => esc_html__( 'Buttons & Summary Labels', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'btn_prev',
			[
				'label'   => esc_html__( 'Previous Button Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Previous', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'btn_next',
			[
				'label'   => esc_html__( 'Next Button Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Next Step', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'btn_finish',
			[
				'label'       => esc_html__( 'Finish Button Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Generate My Action Plan', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'summary_title',
			[
				'label'       => esc_html__( 'Summary Heading', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Your Tailored Establishment Roadmap', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'prepared_text',
			[
				'label'   => esc_html__( 'Prepared Text', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Your summary is ready. Share it with our team to discuss the next steps.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_route',
			[
				'label'   => esc_html__( 'Route Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Recommended Entity Route', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_timeline',
			[
				'label'   => esc_html__( 'Timeline Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Estimated Regulatory SLA', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_team',
			[
				'label'   => esc_html__( 'Team Size Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Team size', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_scope',
			[
				'label'   => esc_html__( 'Scope Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Key Scope & Capabilities', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'edit_btn',
			[
				'label'       => esc_html__( 'Edit Answers Button Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Edit Assessment Answers', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		// WhatsApp Handoff Settings
		$this->start_controls_section(
			'section_whatsapp',
			[
				'label' => esc_html__( 'WhatsApp Handoff', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'whatsapp_number',
			[
				'label'   => esc_html__( 'WhatsApp Number (digits only)', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '966552896133',
			]
		);

		$this->add_control(
			'whatsapp_btn',
			[
				'label'       => esc_html__( 'WhatsApp Button Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Send Summary to Senior Advisor via WhatsApp', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'whatsapp_template_intro',
			[
				'label'   => esc_html__( 'WhatsApp Message Intro', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Hello Pillar Partners, I completed the Saudi market entry assessment.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_name_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Name Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Name', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_company_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Company Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Company', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_email_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Email Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Email', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_phone_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Phone Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Phone', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_route_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Route Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Suggested route', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_timeline_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Timeline Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Estimated timeline', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_team_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Team Size Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Team size', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'whatsapp_scope_lbl',
			[
				'label'   => esc_html__( 'WhatsApp Scope Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Services', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'scope_fallback',
			[
				'label'       => esc_html__( 'Empty Scope Fallback Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'To discuss with our advisor', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		// Disclaimer & No-JS Fallback
		$this->start_controls_section(
			'section_disclaimer_fallback',
			[
				'label' => esc_html__( 'Disclaimer & Fallback', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'disclaimer',
			[
				'label'   => esc_html__( 'Disclaimer Text', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'This is a starting point for discussion, not legal advice. We confirm the right route with you.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'nojs_text',
			[
				'label'   => esc_html__( 'No-JS Fallback Text', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Contact our team directly by email, phone or WhatsApp for your assessment.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'fallback_cta_text',
			[
				'label'       => esc_html__( 'Fallback CTA Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Request Assessment Directly', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'fallback_cta_url',
			[
				'label'   => esc_html__( 'Fallback CTA URL', 'pillar-partners-core' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => '/#contact',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->end_controls_section();
	}

	private function build_client_config( array $settings ): array {
		$routes = [];
		$entity_options = is_array( $settings['entity_options'] ?? null ) ? $settings['entity_options'] : [];
		foreach ( $entity_options as $index => $opt ) {
			$key = trim( (string) ( $opt['opt_key'] ?? '' ) );
			if ( '' === $key ) {
				$key = 'entity_' . $index;
			}
			$routes[ $key ] = [
				'route'    => (string) ( $opt['route_result'] ?? '' ),
				'timeline' => (string) ( $opt['timeline_result'] ?? '' ),
			];
		}

		$wa_number = preg_replace( '/\D+/', '', (string) ( $settings['whatsapp_number'] ?? '966552896133' ) );
		if ( '' === $wa_number ) {
			$wa_number = '966552896133';
		}

		return [
			'routes'   => $routes,
			'whatsapp' => [
				'number'        => $wa_number,
				'intro'         => (string) ( $settings['whatsapp_template_intro'] ?? '' ),
				'nameLbl'       => (string) ( $settings['whatsapp_name_lbl'] ?? 'Name' ),
				'companyLbl'    => (string) ( $settings['whatsapp_company_lbl'] ?? 'Company' ),
				'emailLbl'      => (string) ( $settings['whatsapp_email_lbl'] ?? 'Email' ),
				'phoneLbl'      => (string) ( $settings['whatsapp_phone_lbl'] ?? 'Phone' ),
				'routeLbl'      => (string) ( $settings['whatsapp_route_lbl'] ?? 'Suggested route' ),
				'timelineLbl'   => (string) ( $settings['whatsapp_timeline_lbl'] ?? 'Estimated timeline' ),
				'teamLbl'       => (string) ( $settings['whatsapp_team_lbl'] ?? 'Team size' ),
				'scopeLbl'      => (string) ( $settings['whatsapp_scope_lbl'] ?? 'Services' ),
				'scopeFallback' => (string) ( $settings['scope_fallback'] ?? '' ),
				'scopeJoiner'   => is_rtl() ? '، ' : ', ',
			],
		];
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$is_edit_mode   = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$config         = $this->build_client_config( $settings );
		$entity_options = is_array( $settings['entity_options'] ?? null ) ? $settings['entity_options'] : [];
		$team_options   = is_array( $settings['team_options'] ?? null ) ? $settings['team_options'] : [];
		$scope_options  = is_array( $settings['scope_options'] ?? null ) ? $settings['scope_options'] : [];

		$has_fallback_url = ! empty( $settings['fallback_cta_url']['url'] );
		if ( $has_fallback_url ) {
			$this->add_link_attributes( 'fallback_cta_url', $settings['fallback_cta_url'], true );
			$this->add_render_attribute( 'fallback_cta_url', 'class', 'text-link', true );
		}
		?>
		<div class="assessment-shell"<?php echo $is_edit_mode ? '' : ' hidden'; ?> data-pp-assessment="<?php echo esc_attr( (string) wp_json_encode( $config ) ); ?>">
			<p class="assessment-progress" aria-live="polite"><span id="assessment-current">1</span> / 4</p>
			<form id="market-assessment">
				<fieldset class="assessment-step" data-step="1">
					<legend><?php echo esc_html( (string) ( $settings['step1_title'] ?? '' ) ); ?></legend>
					<p><?php echo esc_html( (string) ( $settings['step1_desc'] ?? '' ) ); ?></p>
					<div class="assessment-options">
						<?php foreach ( $entity_options as $index => $opt ) : ?>
							<?php
							$key = trim( (string) ( $opt['opt_key'] ?? '' ) );
							if ( '' === $key ) {
								$key = 'entity_' . $index;
							}
							?>
							<label class="assessment-option">
								<input type="radio" name="entity" value="<?php echo esc_attr( $key ); ?>"<?php checked( 0 === $index ); ?>>
								<span>
									<strong><?php echo esc_html( (string) ( $opt['opt_title'] ?? '' ) ); ?></strong>
									<span><?php echo esc_html( (string) ( $opt['opt_desc'] ?? '' ) ); ?></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="2">
					<legend><?php echo esc_html( (string) ( $settings['step2_title'] ?? '' ) ); ?></legend>
					<p><?php echo esc_html( (string) ( $settings['step2_desc'] ?? '' ) ); ?></p>
					<div class="assessment-options">
						<?php foreach ( $team_options as $index => $opt ) : ?>
							<?php
							$key = trim( (string) ( $opt['opt_key'] ?? '' ) );
							if ( '' === $key ) {
								$key = 'team_' . $index;
							}
							?>
							<label class="assessment-option">
								<input type="radio" name="team" value="<?php echo esc_attr( $key ); ?>"<?php checked( 0 === $index ); ?>>
								<span>
									<strong><?php echo esc_html( (string) ( $opt['opt_title'] ?? '' ) ); ?></strong>
									<span><?php echo esc_html( (string) ( $opt['opt_desc'] ?? '' ) ); ?></span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="3">
					<legend><?php echo esc_html( (string) ( $settings['step3_title'] ?? '' ) ); ?></legend>
					<p><?php echo esc_html( (string) ( $settings['step3_desc'] ?? '' ) ); ?></p>
					<div class="assessment-options">
						<?php foreach ( $scope_options as $index => $opt ) : ?>
							<label class="assessment-option">
								<input type="checkbox" name="scope" value="<?php echo esc_attr( (string) $index ); ?>"<?php checked( 'yes' === ( $opt['default_checked'] ?? '' ) ); ?>>
								<span>
									<strong><?php echo esc_html( (string) ( $opt['opt_label'] ?? '' ) ); ?></strong>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="4">
					<legend><?php echo esc_html( (string) ( $settings['step4_title'] ?? '' ) ); ?></legend>
					<p><?php echo esc_html( (string) ( $settings['step4_desc'] ?? '' ) ); ?></p>
					<div class="assessment-fields">
						<label for="assessment-name">
							<?php echo esc_html( (string) ( $settings['label_name'] ?? '' ) ); ?>
							<input id="assessment-name" name="name" type="text" autocomplete="name" maxlength="160" required>
						</label>
						<label for="assessment-email">
							<?php echo esc_html( (string) ( $settings['label_email'] ?? '' ) ); ?>
							<input id="assessment-email" name="email" type="email" autocomplete="email" maxlength="254" required dir="ltr">
						</label>
						<label for="assessment-phone">
							<?php echo esc_html( (string) ( $settings['label_phone'] ?? '' ) ); ?>
							<input id="assessment-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" required dir="ltr">
						</label>
						<label for="assessment-company">
							<?php echo esc_html( (string) ( $settings['label_company'] ?? '' ) ); ?>
							<input id="assessment-company" name="company" type="text" autocomplete="organization" maxlength="160">
						</label>
					</div>
				</fieldset>

				<div class="assessment-actions">
					<button id="assessment-prev" class="button button-outline" type="button" hidden><?php echo esc_html( (string) ( $settings['btn_prev'] ?? '' ) ); ?></button>
					<button id="assessment-next" class="button" type="button"><?php echo esc_html( (string) ( $settings['btn_next'] ?? '' ) ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></button>
					<button id="assessment-finish" class="button" type="submit" hidden><?php echo esc_html( (string) ( $settings['btn_finish'] ?? '' ) ); ?></button>
				</div>
			</form>

			<section id="assessment-result" tabindex="-1" aria-labelledby="assessment-result-title" hidden>
				<h3 id="assessment-result-title"><?php echo esc_html( (string) ( $settings['summary_title'] ?? '' ) ); ?></h3>
				<p><?php echo esc_html( (string) ( $settings['prepared_text'] ?? '' ) ); ?></p>
				<dl>
					<dt><?php echo esc_html( (string) ( $settings['label_route'] ?? '' ) ); ?></dt>
					<dd id="roadmap-route"></dd>
					<dt><?php echo esc_html( (string) ( $settings['label_timeline'] ?? '' ) ); ?></dt>
					<dd id="roadmap-timeline"></dd>
					<dt><?php echo esc_html( (string) ( $settings['label_team'] ?? '' ) ); ?></dt>
					<dd id="roadmap-team"></dd>
					<dt><?php echo esc_html( (string) ( $settings['label_scope'] ?? '' ) ); ?></dt>
					<dd id="roadmap-scope"></dd>
				</dl>
				<div class="assessment-actions">
					<a id="assessment-whatsapp" class="button" target="_blank" rel="noopener noreferrer"><?php echo esc_html( (string) ( $settings['whatsapp_btn'] ?? '' ) ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
					<button id="assessment-edit" class="button button-outline" type="button"><?php echo esc_html( (string) ( $settings['edit_btn'] ?? '' ) ); ?></button>
				</div>
			</section>

			<p class="assessment-disclaimer"><?php echo esc_html( (string) ( $settings['disclaimer'] ?? '' ) ); ?></p>
		</div>
		<noscript>
			<p class="assessment-fallback">
				<?php echo esc_html( (string) ( $settings['nojs_text'] ?? '' ) ); ?>
				<?php if ( $has_fallback_url && ! empty( $settings['fallback_cta_text'] ) ) : ?>
					<a <?php $this->print_render_attribute_string( 'fallback_cta_url' ); ?>><?php echo esc_html( (string) $settings['fallback_cta_text'] ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
				<?php endif; ?>
			</p>
		</noscript>
		<?php
	}

	protected function content_template(): void {
		?>
		<#
		var routes = {};
		_.each( settings.entity_options || [], function( opt, index ) {
			var key = ( opt.opt_key || '' ).trim() || ( 'entity_' + index );
			routes[ key ] = {
				route: opt.route_result || '',
				timeline: opt.timeline_result || ''
			};
		} );
		var waNumber = ( settings.whatsapp_number || '966552896133' ).replace( /\D+/g, '' ) || '966552896133';
		var configJson = JSON.stringify( {
			routes: routes,
			whatsapp: {
				number: waNumber,
				intro: settings.whatsapp_template_intro || '',
				nameLbl: settings.whatsapp_name_lbl || 'Name',
				companyLbl: settings.whatsapp_company_lbl || 'Company',
				emailLbl: settings.whatsapp_email_lbl || 'Email',
				phoneLbl: settings.whatsapp_phone_lbl || 'Phone',
				routeLbl: settings.whatsapp_route_lbl || 'Suggested route',
				timelineLbl: settings.whatsapp_timeline_lbl || 'Estimated timeline',
				teamLbl: settings.whatsapp_team_lbl || 'Team size',
				scopeLbl: settings.whatsapp_scope_lbl || 'Services',
				scopeFallback: settings.scope_fallback || '',
				scopeJoiner: document.documentElement.dir === 'rtl' ? '، ' : ', '
			}
		} );
		#>
		<div class="assessment-shell" data-pp-assessment="{{ configJson }}">
			<p class="assessment-progress" aria-live="polite"><span id="assessment-current">1</span> / 4</p>
			<form id="market-assessment">
				<fieldset class="assessment-step" data-step="1">
					<legend>{{ settings.step1_title }}</legend>
					<p>{{ settings.step1_desc }}</p>
					<div class="assessment-options">
						<# _.each( settings.entity_options || [], function( opt, index ) {
							var key = ( opt.opt_key || '' ).trim() || ( 'entity_' + index );
						#>
							<label class="assessment-option">
								<input type="radio" name="entity" value="{{ key }}"<# if ( index === 0 ) { #> checked<# } #>>
								<span>
									<strong>{{ opt.opt_title }}</strong>
									<span>{{ opt.opt_desc }}</span>
								</span>
							</label>
						<# } ); #>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="2">
					<legend>{{ settings.step2_title }}</legend>
					<p>{{ settings.step2_desc }}</p>
					<div class="assessment-options">
						<# _.each( settings.team_options || [], function( opt, index ) {
							var key = ( opt.opt_key || '' ).trim() || ( 'team_' + index );
						#>
							<label class="assessment-option">
								<input type="radio" name="team" value="{{ key }}"<# if ( index === 0 ) { #> checked<# } #>>
								<span>
									<strong>{{ opt.opt_title }}</strong>
									<span>{{ opt.opt_desc }}</span>
								</span>
							</label>
						<# } ); #>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="3">
					<legend>{{ settings.step3_title }}</legend>
					<p>{{ settings.step3_desc }}</p>
					<div class="assessment-options">
						<# _.each( settings.scope_options || [], function( opt, index ) { #>
							<label class="assessment-option">
								<input type="checkbox" name="scope" value="{{ index }}"<# if ( opt.default_checked === 'yes' ) { #> checked<# } #>>
								<span>
									<strong>{{ opt.opt_label }}</strong>
								</span>
							</label>
						<# } ); #>
					</div>
				</fieldset>

				<fieldset class="assessment-step" data-step="4">
					<legend>{{ settings.step4_title }}</legend>
					<p>{{ settings.step4_desc }}</p>
					<div class="assessment-fields">
						<label for="assessment-name">
							{{ settings.label_name }}
							<input id="assessment-name" name="name" type="text" autocomplete="name" maxlength="160" required>
						</label>
						<label for="assessment-email">
							{{ settings.label_email }}
							<input id="assessment-email" name="email" type="email" autocomplete="email" maxlength="254" required dir="ltr">
						</label>
						<label for="assessment-phone">
							{{ settings.label_phone }}
							<input id="assessment-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" required dir="ltr">
						</label>
						<label for="assessment-company">
							{{ settings.label_company }}
							<input id="assessment-company" name="company" type="text" autocomplete="organization" maxlength="160">
						</label>
					</div>
				</fieldset>

				<div class="assessment-actions">
					<button id="assessment-prev" class="button button-outline" type="button" hidden>{{ settings.btn_prev }}</button>
					<button id="assessment-next" class="button" type="button">{{ settings.btn_next }} <span class="icon icon-arrow-up-right" aria-hidden="true"></span></button>
					<button id="assessment-finish" class="button" type="submit" hidden>{{ settings.btn_finish }}</button>
				</div>
			</form>

			<section id="assessment-result" tabindex="-1" aria-labelledby="assessment-result-title" hidden>
				<h3 id="assessment-result-title">{{ settings.summary_title }}</h3>
				<p>{{ settings.prepared_text }}</p>
				<dl>
					<dt>{{ settings.label_route }}</dt>
					<dd id="roadmap-route"></dd>
					<dt>{{ settings.label_timeline }}</dt>
					<dd id="roadmap-timeline"></dd>
					<dt>{{ settings.label_team }}</dt>
					<dd id="roadmap-team"></dd>
					<dt>{{ settings.label_scope }}</dt>
					<dd id="roadmap-scope"></dd>
				</dl>
				<div class="assessment-actions">
					<a id="assessment-whatsapp" class="button" target="_blank" rel="noopener noreferrer">{{ settings.whatsapp_btn }} <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
					<button id="assessment-edit" class="button button-outline" type="button">{{ settings.edit_btn }}</button>
				</div>
			</section>

			<p class="assessment-disclaimer">{{ settings.disclaimer }}</p>
		</div>
		<?php
	}
}

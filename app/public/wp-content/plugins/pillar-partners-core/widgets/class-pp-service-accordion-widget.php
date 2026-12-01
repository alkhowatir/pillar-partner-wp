<?php
/**
 * Service Accordion Elementor Free Widget.
 *
 * Renders <details class="service-detail" id="..."> matching the Pillar Partners
 * static HTML DOM structure and CSS classes 1:1.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

final class PP_Service_Accordion_Widget extends Widget_Base {

	private const ALLOWED_ICONS = [
		'buildings',
		'users',
		'recruitment',
		'calculator',
		'bank',
		'chart',
		'megaphone',
		'pen-nib',
		'swatches',
		'book-open',
		'pencil-line',
	];

	public function get_name(): string {
		return 'pp_service_accordion';
	}

	public function get_title(): string {
		return esc_html__( 'Service Accordion', 'pillar-partners-core' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	public function get_categories(): array {
		return [ 'pillar-partners' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_summary',
			[
				'label' => esc_html__( 'Summary Header', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'anchor_id',
			[
				'label'       => esc_html__( 'Anchor ID', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'company-formation',
				'description' => esc_html__( 'HTML id attribute used for deep links (e.g. company-formation).', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'icon',
			[
				'label'   => esc_html__( 'Icon', 'pillar-partners-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'buildings',
				'options' => [
					'buildings'   => esc_html__( 'Buildings', 'pillar-partners-core' ),
					'users'       => esc_html__( 'Users', 'pillar-partners-core' ),
					'recruitment' => esc_html__( 'Recruitment', 'pillar-partners-core' ),
					'calculator'  => esc_html__( 'Calculator', 'pillar-partners-core' ),
					'bank'        => esc_html__( 'Bank', 'pillar-partners-core' ),
					'chart'       => esc_html__( 'Chart', 'pillar-partners-core' ),
					'megaphone'   => esc_html__( 'Megaphone', 'pillar-partners-core' ),
					'pen-nib'     => esc_html__( 'Pen Nib', 'pillar-partners-core' ),
					'swatches'    => esc_html__( 'Swatches', 'pillar-partners-core' ),
					'book-open'   => esc_html__( 'Book Open', 'pillar-partners-core' ),
					'pencil-line' => esc_html__( 'Pencil Line', 'pillar-partners-core' ),
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Service Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Company Formation', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'summary_desc',
			[
				'label'   => esc_html__( 'Summary Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Set up a company in Saudi Arabia with Riyadh-based support for entity selection, MISA licensing, commercial registration and operational permits.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'simple_mode',
			[
				'label'        => esc_html__( 'Simple Mode (Description + Link Only)', 'pillar-partners-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'pillar-partners-core' ),
				'label_off'    => esc_html__( 'No', 'pillar-partners-core' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Enable for compact entries such as Business & Management Consultancy.', 'pillar-partners-core' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_overview',
			[
				'label' => esc_html__( 'Service Overview', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'code',
			[
				'label'     => esc_html__( 'Service Code', 'pillar-partners-core' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'PP-SRV-01',
				'condition' => [
					'simple_mode!' => 'yes',
				],
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'End-to-End Legal Establishment & Market Entry Advisory', 'pillar-partners-core' ),
				'label_block' => true,
				'condition'   => [
					'simple_mode!' => 'yes',
				],
			]
		);

		$this->add_control(
			'description',
			[
				'label'   => esc_html__( 'Detailed Description', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => esc_html__( "We provide end-to-end legal setup and practical advisory for local and foreign investors, from selecting the right legal structure to completing licences and registrations. Every step is tailored to the venture's structure, ambitions and plans for entering the Saudi market. Our goal is to launch your business on a sound legal foundation, in the shortest possible time.", 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'image',
			[
				'label'     => esc_html__( 'Service Image', 'pillar-partners-core' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => [
					'url' => '',
				],
				'condition' => [
					'simple_mode!' => 'yes',
				],
			]
		);

		$this->add_control(
			'simple_link_text',
			[
				'label'       => esc_html__( 'Simple Mode Link Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Request Business & Management Advisory', 'pillar-partners-core' ),
				'label_block' => true,
				'condition'   => [
					'simple_mode' => 'yes',
				],
			]
		);

		$this->add_control(
			'simple_link_url',
			[
				'label'     => esc_html__( 'Simple Mode Link URL', 'pillar-partners-core' ),
				'type'      => Controls_Manager::URL,
				'default'   => [
					'url'         => '/consultation/',
					'is_external' => false,
					'nofollow'    => false,
				],
				'condition' => [
					'simple_mode' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_scope_deliverables',
			[
				'label'     => esc_html__( 'Scope & Deliverables', 'pillar-partners-core' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'simple_mode!' => 'yes',
				],
			]
		);

		$this->add_control(
			'scope_heading',
			[
				'label'       => esc_html__( 'Scope Heading', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Key Scope & Capabilities', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$scope_repeater = new Repeater();
		$scope_repeater->add_control(
			'item_text',
			[
				'label'       => esc_html__( 'Item Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'label_block' => true,
			]
		);

		$this->add_control(
			'scope_items',
			[
				'label'       => esc_html__( 'Scope Items', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $scope_repeater->get_controls(),
				'title_field' => '{{{ item_text }}}',
				'default'     => [
					[ 'item_text' => esc_html__( 'Ministry of Investment (MISA) Foreign Investment License issuance', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Articles of Association (AoA) drafting, notarization, and Ministry of Commerce CR', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Municipal Licensing (Balady) and Civil Defense site safety certifications', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Chamber of Commerce registration and 700-series corporate numbering', 'pillar-partners-core' ) ],
				],
			]
		);

		$this->add_control(
			'deliverables_heading',
			[
				'label'       => esc_html__( 'Deliverables Heading', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Official Deliverables', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$deliverables_repeater = new Repeater();
		$deliverables_repeater->add_control(
			'item_text',
			[
				'label'       => esc_html__( 'Item Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'label_block' => true,
			]
		);

		$this->add_control(
			'deliverables_items',
			[
				'label'       => esc_html__( 'Deliverables Items', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $deliverables_repeater->get_controls(),
				'title_field' => '{{{ item_text }}}',
				'default'     => [
					[ 'item_text' => esc_html__( 'Active Ministry of Commerce Commercial Registration', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Certified MISA Foreign Investment License', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Unified Municipal Operational License (Balady)', 'pillar-partners-core' ) ],
					[ 'item_text' => esc_html__( 'Fully activated government portal credentials ready for immediate operations', 'pillar-partners-core' ) ],
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_start_cta',
			[
				'label'     => esc_html__( 'Engagement Start, SLA & Related', 'pillar-partners-core' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'simple_mode!' => 'yes',
				],
			]
		);

		$this->add_control(
			'start_heading',
			[
				'label'       => esc_html__( 'Engagement Start Heading', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'How an engagement starts', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'start_text',
			[
				'label'   => esc_html__( 'Engagement Start Text', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'We start with your proposed activities, ownership and launch plans. We then map the registrations and approvals to your business, put the steps in order and agree what documents and decisions we need from your team.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'sla_label',
			[
				'label'   => esc_html__( 'SLA Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Target SLA:', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'sla_value',
			[
				'label'       => esc_html__( 'SLA Value', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Turnkey operational setup within 10–14 business days', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'cta_text',
			[
				'label'       => esc_html__( 'CTA Button Text', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Request Company Formation Proposal', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'cta_link',
			[
				'label'   => esc_html__( 'CTA Button Link', 'pillar-partners-core' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => '/#contact',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'related_heading',
			[
				'label'       => esc_html__( 'Related Services Heading', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Related services', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$related_repeater = new Repeater();
		$related_repeater->add_control(
			'link_label',
			[
				'label'       => esc_html__( 'Link Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		$related_repeater->add_control(
			'link_url',
			[
				'label'   => esc_html__( 'Link URL', 'pillar-partners-core' ),
				'type'    => Controls_Manager::URL,
				'default' => [
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'related_links',
			[
				'label'       => esc_html__( 'Related Links', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $related_repeater->get_controls(),
				'title_field' => '{{{ link_label }}}',
				'default'     => [
					[
						'link_label' => esc_html__( 'Government Relations & Platform Management', 'pillar-partners-core' ),
						'link_url'   => [ 'url' => '#government-platforms' ],
					],
					[
						'link_label' => esc_html__( 'Employee Affairs Management', 'pillar-partners-core' ),
						'link_url'   => [ 'url' => '#employee-affairs' ],
					],
				],
			]
		);

		$this->end_controls_section();
	}

	private function render_check_list( array $items ): void {
		if ( empty( $items ) ) {
			return;
		}
		?>
		<ul class="check-list">
			<?php foreach ( $items as $item ) : ?>
				<?php $text = isset( $item['item_text'] ) ? trim( (string) $item['item_text'] ) : ''; ?>
				<?php if ( '' !== $text ) : ?>
					<li><span class="icon icon-check" aria-hidden="true"></span><?php echo esc_html( $text ); ?></li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
		<?php
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$anchor_id   = sanitize_html_class( trim( (string) ( $settings['anchor_id'] ?? '' ) ) );
		$icon        = in_array( $settings['icon'] ?? '', self::ALLOWED_ICONS, true ) ? (string) $settings['icon'] : 'buildings';
		$simple_mode = ( 'yes' === ( $settings['simple_mode'] ?? '' ) );
		?>
		<details class="service-detail"<?php echo '' !== $anchor_id ? ' id="' . esc_attr( $anchor_id ) . '"' : ''; ?>>
			<summary>
				<span class="icon icon-<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span>
				<span>
					<strong><?php echo esc_html( (string) ( $settings['title'] ?? '' ) ); ?></strong>
					<?php if ( ! empty( $settings['summary_desc'] ) ) : ?>
						<span><?php echo esc_html( (string) $settings['summary_desc'] ); ?></span>
					<?php endif; ?>
				</span>
				<span class="expand-icon" aria-hidden="true"></span>
			</summary>
			<div class="service-detail-body">
				<?php if ( $simple_mode ) : ?>
					<?php if ( ! empty( $settings['description'] ) ) : ?>
						<p><?php echo esc_html( (string) $settings['description'] ); ?></p>
					<?php endif; ?>
					<?php
					$has_simple_link = ! empty( $settings['simple_link_url']['url'] );
					if ( $has_simple_link && ! empty( $settings['simple_link_text'] ) ) :
						$this->add_link_attributes( 'simple_link_url', $settings['simple_link_url'], true );
						$this->add_render_attribute( 'simple_link_url', 'class', 'text-link', true );
						?>
						<a <?php $this->print_render_attribute_string( 'simple_link_url' ); ?>><?php echo esc_html( (string) $settings['simple_link_text'] ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
					<?php endif; ?>
				<?php else : ?>
					<div class="page-split service-intro">
						<div>
							<?php if ( ! empty( $settings['code'] ) ) : ?>
								<p class="eyebrow"><?php echo esc_html( (string) $settings['code'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $settings['subtitle'] ) ) : ?>
								<h3><?php echo esc_html( (string) $settings['subtitle'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $settings['description'] ) ) : ?>
								<p><?php echo esc_html( (string) $settings['description'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php
						$image_id  = ! empty( $settings['image']['id'] ) ? absint( $settings['image']['id'] ) : 0;
						$image_url = ! empty( $settings['image']['url'] ) ? (string) $settings['image']['url'] : '';
						if ( $image_id ) :
							?>
							<div class="page-media service-page-photo">
								<?php echo wp_get_attachment_image( $image_id, 'large', false, [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
							</div>
						<?php elseif ( '' !== $image_url ) : ?>
							<div class="page-media service-page-photo">
								<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" decoding="async">
							</div>
						<?php endif; ?>
					</div>

					<?php
					$scope_items        = is_array( $settings['scope_items'] ?? null ) ? $settings['scope_items'] : [];
					$deliverables_items = is_array( $settings['deliverables_items'] ?? null ) ? $settings['deliverables_items'] : [];
					if ( ! empty( $scope_items ) || ! empty( $deliverables_items ) ) :
						?>
						<div class="page-split service-scope">
							<section>
								<?php if ( ! empty( $settings['scope_heading'] ) ) : ?>
									<h4><?php echo esc_html( (string) $settings['scope_heading'] ); ?></h4>
								<?php endif; ?>
								<?php $this->render_check_list( $scope_items ); ?>
							</section>
							<section>
								<?php if ( ! empty( $settings['deliverables_heading'] ) ) : ?>
									<h4><?php echo esc_html( (string) $settings['deliverables_heading'] ); ?></h4>
								<?php endif; ?>
								<?php $this->render_check_list( $deliverables_items ); ?>
							</section>
						</div>
					<?php endif; ?>

					<div class="service-start">
						<?php if ( ! empty( $settings['start_heading'] ) ) : ?>
							<h4><?php echo esc_html( (string) $settings['start_heading'] ); ?></h4>
						<?php endif; ?>
						<?php if ( ! empty( $settings['start_text'] ) ) : ?>
							<p><?php echo esc_html( (string) $settings['start_text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $settings['sla_label'] ) || ! empty( $settings['sla_value'] ) ) : ?>
							<p class="service-sla">
								<?php if ( ! empty( $settings['sla_label'] ) ) : ?>
									<strong><?php echo esc_html( (string) $settings['sla_label'] ); ?></strong>
								<?php endif; ?>
								<?php echo ! empty( $settings['sla_value'] ) ? ' ' . esc_html( (string) $settings['sla_value'] ) : ''; ?>
							</p>
						<?php endif; ?>
						<?php
						$has_cta_link = ! empty( $settings['cta_link']['url'] );
						if ( $has_cta_link && ! empty( $settings['cta_text'] ) ) :
							$this->add_link_attributes( 'cta_link', $settings['cta_link'], true );
							$this->add_render_attribute( 'cta_link', 'class', 'button', true );
							?>
							<a <?php $this->print_render_attribute_string( 'cta_link' ); ?>><?php echo esc_html( (string) $settings['cta_text'] ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
						<?php endif; ?>
					</div>

					<?php
					$related_links = is_array( $settings['related_links'] ?? null ) ? $settings['related_links'] : [];
					if ( ! empty( $related_links ) ) :
						?>
						<p class="service-related">
							<?php if ( ! empty( $settings['related_heading'] ) ) : ?>
								<strong><?php echo esc_html( (string) $settings['related_heading'] ); ?></strong>
							<?php endif; ?>
							<?php
							foreach ( $related_links as $index => $related ) :
								$label = isset( $related['link_label'] ) ? trim( (string) $related['link_label'] ) : '';
								$url   = isset( $related['link_url']['url'] ) ? trim( (string) $related['link_url']['url'] ) : '';
								if ( '' === $label || '' === $url ) {
									continue;
								}
								$attr_key = 'related_link_' . $index;
								$this->add_link_attributes( $attr_key, $related['link_url'], true );
								?>
								<a <?php $this->print_render_attribute_string( $attr_key ); ?>><?php echo esc_html( $label ); ?></a>
							<?php endforeach; ?>
						</p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</details>
		<?php
	}

	protected function content_template(): void {
		?>
		<#
		var allowedIcons = [
			'buildings', 'users', 'recruitment', 'calculator', 'bank',
			'chart', 'megaphone', 'pen-nib', 'swatches', 'book-open', 'pencil-line'
		];
		var iconName = allowedIcons.indexOf( settings.icon ) !== -1 ? settings.icon : 'buildings';
		var anchorId = ( settings.anchor_id || '' ).replace( /[^A-Za-z0-9_-]/g, '' );
		var isSimple = settings.simple_mode === 'yes';
		#>
		<details class="service-detail"<# if ( anchorId ) { #> id="{{ anchorId }}"<# } #>>
			<summary>
				<span class="icon icon-{{ iconName }}" aria-hidden="true"></span>
				<span>
					<strong>{{ settings.title }}</strong>
					<# if ( settings.summary_desc ) { #>
						<span>{{ settings.summary_desc }}</span>
					<# } #>
				</span>
				<span class="expand-icon" aria-hidden="true"></span>
			</summary>
			<div class="service-detail-body">
				<# if ( isSimple ) { #>
					<# if ( settings.description ) { #>
						<p>{{ settings.description }}</p>
					<# } #>
					<# if ( settings.simple_link_url && settings.simple_link_url.url && settings.simple_link_text ) { #>
						<a class="text-link" href="{{ settings.simple_link_url.url }}">{{ settings.simple_link_text }} <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
					<# } #>
				<# } else { #>
					<div class="page-split service-intro">
						<div>
							<# if ( settings.code ) { #>
								<p class="eyebrow">{{ settings.code }}</p>
							<# } #>
							<# if ( settings.subtitle ) { #>
								<h3>{{ settings.subtitle }}</h3>
							<# } #>
							<# if ( settings.description ) { #>
								<p>{{ settings.description }}</p>
							<# } #>
						</div>
						<# if ( settings.image && settings.image.url ) { #>
							<div class="page-media service-page-photo">
								<img src="{{ settings.image.url }}" alt="">
							</div>
						<# } #>
					</div>

					<# if ( ( settings.scope_items && settings.scope_items.length ) || ( settings.deliverables_items && settings.deliverables_items.length ) ) { #>
						<div class="page-split service-scope">
							<section>
								<# if ( settings.scope_heading ) { #>
									<h4>{{ settings.scope_heading }}</h4>
								<# } #>
								<# if ( settings.scope_items && settings.scope_items.length ) { #>
									<ul class="check-list">
										<# _.each( settings.scope_items, function( item ) { #>
											<# if ( item.item_text ) { #>
												<li><span class="icon icon-check" aria-hidden="true"></span>{{ item.item_text }}</li>
											<# } #>
										<# } ); #>
									</ul>
								<# } #>
							</section>
							<section>
								<# if ( settings.deliverables_heading ) { #>
									<h4>{{ settings.deliverables_heading }}</h4>
								<# } #>
								<# if ( settings.deliverables_items && settings.deliverables_items.length ) { #>
									<ul class="check-list">
										<# _.each( settings.deliverables_items, function( item ) { #>
											<# if ( item.item_text ) { #>
												<li><span class="icon icon-check" aria-hidden="true"></span>{{ item.item_text }}</li>
											<# } #>
										<# } ); #>
									</ul>
								<# } #>
							</section>
						</div>
					<# } #>

					<div class="service-start">
						<# if ( settings.start_heading ) { #>
							<h4>{{ settings.start_heading }}</h4>
						<# } #>
						<# if ( settings.start_text ) { #>
							<p>{{ settings.start_text }}</p>
						<# } #>
						<# if ( settings.sla_label || settings.sla_value ) { #>
							<p class="service-sla">
								<# if ( settings.sla_label ) { #><strong>{{ settings.sla_label }}</strong><# } #>
								<# if ( settings.sla_value ) { #> {{ settings.sla_value }}<# } #>
							</p>
						<# } #>
						<# if ( settings.cta_link && settings.cta_link.url && settings.cta_text ) { #>
							<a class="button" href="{{ settings.cta_link.url }}">{{ settings.cta_text }} <span class="icon icon-arrow-up-right" aria-hidden="true"></span></a>
						<# } #>
					</div>

					<# if ( settings.related_links && settings.related_links.length ) { #>
						<p class="service-related">
							<# if ( settings.related_heading ) { #>
								<strong>{{ settings.related_heading }}</strong>
							<# } #>
							<# _.each( settings.related_links, function( related ) { #>
								<# if ( related.link_label && related.link_url && related.link_url.url ) { #>
									<a href="{{ related.link_url.url }}">{{ related.link_label }}</a>
								<# } #>
							<# } ); #>
						</p>
					<# } #>
				<# } #>
			</div>
		</details>
		<?php
	}
}

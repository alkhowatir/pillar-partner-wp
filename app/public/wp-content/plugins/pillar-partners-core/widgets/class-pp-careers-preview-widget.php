<?php
/**
 * Careers Preview Form Elementor Free Widget.
 *
 * Renders the preview-only general application form matching the Pillar Partners
 * static HTML DOM structure, CSS classes, radio-pill toggle-to-clear, and local
 * CV validation without any backend submission or email notification.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

final class PP_Careers_Preview_Widget extends Widget_Base {

	public function get_name(): string {
		return 'pp_careers_preview';
	}

	public function get_title(): string {
		return esc_html__( 'Careers Preview Form', 'pillar-partners-core' );
	}

	public function get_icon(): string {
		return 'eicon-form-vertical';
	}

	public function get_categories(): array {
		return [ 'pillar-partners' ];
	}

	public function get_script_depends(): array {
		return [ 'pp-careers-preview' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_general',
			[
				'label' => esc_html__( 'Preview Notices & Actions', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'form_title',
			[
				'label'       => esc_html__( 'Form Accessible Title', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'General application', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'preview_banner',
			[
				'label'   => esc_html__( 'Preview Banner Notice', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Applications are currently in preview. You can check the form here. Your details and files stay in this browser.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'checked_status',
			[
				'label'   => esc_html__( 'Checked Status Message', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'The form is ready. This preview did not send an application.', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'file_error',
			[
				'label'       => esc_html__( 'File Validation Error Message', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Choose a PDF, DOC or DOCX file up to 5 MB.', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'required_note',
			[
				'label'       => esc_html__( 'Required Fields Note', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Fields marked * are required.', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'clear_choice_hint',
			[
				'label'       => esc_html__( 'Clear Choice Hint', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Choose the selected option again to clear it.', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'submit_label',
			[
				'label'       => esc_html__( 'Submit Button Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Check application', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_text_fields',
			[
				'label' => esc_html__( 'Input Field Labels', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'label_name',
			[
				'label'   => esc_html__( 'Full Name Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Full name', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_email',
			[
				'label'   => esc_html__( 'Email Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Email', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_mobile',
			[
				'label'   => esc_html__( 'Mobile Number Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Mobile number', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_qualification',
			[
				'label'   => esc_html__( 'Qualification Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Qualification', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_role',
			[
				'label'   => esc_html__( 'Position of Interest Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Position of interest', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_portfolio',
			[
				'label'   => esc_html__( 'Portfolio Link Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Portfolio link', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'placeholder_portfolio',
			[
				'label'   => esc_html__( 'Portfolio Placeholder', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'https://',
			]
		);

		$this->add_control(
			'label_message',
			[
				'label'   => esc_html__( 'Message Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Message', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'label_cv',
			[
				'label'       => esc_html__( 'CV Upload Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'CV or portfolio (PDF, DOC or DOCX, up to 5 MB)', 'pillar-partners-core' ),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_radio_groups',
			[
				'label' => esc_html__( 'Radio Choice Groups', 'pillar-partners-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$option_repeater = new Repeater();
		$option_repeater->add_control(
			'opt_value',
			[
				'label' => esc_html__( 'Option Value', 'pillar-partners-core' ),
				'type'  => Controls_Manager::TEXT,
			]
		);
		$option_repeater->add_control(
			'opt_label',
			[
				'label'       => esc_html__( 'Option Label', 'pillar-partners-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$this->add_control(
			'gender_label',
			[
				'label'   => esc_html__( 'Gender Group Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Gender', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'gender_options',
			[
				'label'       => esc_html__( 'Gender Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $option_repeater->get_controls(),
				'title_field' => '{{{ opt_label }}}',
				'default'     => [
					[
						'opt_value' => 'female',
						'opt_label' => esc_html__( 'Female', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'male',
						'opt_label' => esc_html__( 'Male', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->add_control(
			'nationality_label',
			[
				'label'   => esc_html__( 'Nationality Group Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Nationality', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'nationality_options',
			[
				'label'       => esc_html__( 'Nationality Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $option_repeater->get_controls(),
				'title_field' => '{{{ opt_label }}}',
				'default'     => [
					[
						'opt_value' => 'saudi',
						'opt_label' => esc_html__( 'Saudi Arabian', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'non-saudi',
						'opt_label' => esc_html__( 'Non-Saudi', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->add_control(
			'education_label',
			[
				'label'   => esc_html__( 'Education Group Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Education', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'education_options',
			[
				'label'       => esc_html__( 'Education Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $option_repeater->get_controls(),
				'title_field' => '{{{ opt_label }}}',
				'default'     => [
					[
						'opt_value' => 'bachelor',
						'opt_label' => esc_html__( 'Bachelor’s degree', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'undergraduate',
						'opt_label' => esc_html__( 'Undergraduate', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'postgraduate',
						'opt_label' => esc_html__( 'Postgraduate', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->add_control(
			'job_type_label',
			[
				'label'   => esc_html__( 'Opportunity Type Group Label', 'pillar-partners-core' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Type of opportunity', 'pillar-partners-core' ),
			]
		);

		$this->add_control(
			'job_type_options',
			[
				'label'       => esc_html__( 'Opportunity Type Options', 'pillar-partners-core' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $option_repeater->get_controls(),
				'title_field' => '{{{ opt_label }}}',
				'default'     => [
					[
						'opt_value' => 'full-time',
						'opt_label' => esc_html__( 'Full time', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'part-time',
						'opt_label' => esc_html__( 'Part time', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'internship',
						'opt_label' => esc_html__( 'Internship', 'pillar-partners-core' ),
					],
					[
						'opt_value' => 'volunteering',
						'opt_label' => esc_html__( 'Volunteering', 'pillar-partners-core' ),
					],
				],
			]
		);

		$this->end_controls_section();
	}

	private function render_radio_group( string $name, string $legend, array $options, bool $wide = false ): void {
		$cls = 'career-choices' . ( $wide ? ' career-wide' : '' );
		?>
		<fieldset class="<?php echo esc_attr( $cls ); ?>" aria-describedby="career-choice-hint">
			<legend><?php echo esc_html( $legend ); ?> <span aria-hidden="true">*</span></legend>
			<div>
				<?php foreach ( $options as $index => $option ) : ?>
					<?php
					$label = isset( $option['opt_label'] ) ? trim( (string) $option['opt_label'] ) : '';
					if ( '' === $label ) {
						continue;
					}
					$raw_value = isset( $option['opt_value'] ) ? trim( (string) $option['opt_value'] ) : '';
					if ( '' !== $raw_value ) {
						$value = $raw_value;
					} else {
						$slug  = sanitize_title( $label );
						$value = '' !== $slug ? $slug : 'option_' . $index;
					}
					?>
					<label><input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" required><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<?php
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$is_edit_mode   = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$preview_banner = trim( (string) ( $settings['preview_banner'] ?? '' ) );
		?>
		<div class="career-panel">
			<h2 class="visually-hidden" id="career-title"><?php echo esc_html( (string) ( $settings['form_title'] ?? '' ) ); ?></h2>
			<?php if ( '' !== $preview_banner ) : ?>
				<p id="career-preview-panel" class="career-preview"><?php echo esc_html( $preview_banner ); ?></p>
			<?php endif; ?>
			<form id="career-form" method="post" enctype="multipart/form-data" aria-labelledby="career-title"<?php echo '' !== $preview_banner ? ' aria-describedby="career-preview-panel"' : ''; ?> data-file-error="<?php echo esc_attr( (string) ( $settings['file_error'] ?? '' ) ); ?>" data-checked="<?php echo esc_attr( (string) ( $settings['checked_status'] ?? '' ) ); ?>">
				<fieldset class="career-fields"<?php echo $is_edit_mode ? '' : ' disabled'; ?>>
					<label for="career-name">
						<?php echo esc_html( (string) ( $settings['label_name'] ?? '' ) ); ?> <span aria-hidden="true">*</span>
						<input id="career-name" name="name" type="text" autocomplete="name" maxlength="160" required>
					</label>
					<label for="career-email">
						<?php echo esc_html( (string) ( $settings['label_email'] ?? '' ) ); ?> <span aria-hidden="true">*</span>
						<input id="career-email" name="email" type="email" autocomplete="email" maxlength="254" dir="ltr" required>
					</label>
					<label for="career-mobile">
						<?php echo esc_html( (string) ( $settings['label_mobile'] ?? '' ) ); ?> <span aria-hidden="true">*</span>
						<input id="career-mobile" name="mobile" type="tel" autocomplete="tel" maxlength="40" dir="ltr" required>
					</label>
					<label for="career-qualification">
						<?php echo esc_html( (string) ( $settings['label_qualification'] ?? '' ) ); ?>
						<input id="career-qualification" name="qualification" type="text" maxlength="160">
					</label>

					<p class="career-wide career-choice-hint" id="career-choice-hint"><?php echo esc_html( (string) ( $settings['clear_choice_hint'] ?? '' ) ); ?></p>

					<?php
					$this->render_radio_group(
						'gender',
						(string) ( $settings['gender_label'] ?? '' ),
						is_array( $settings['gender_options'] ?? null ) ? $settings['gender_options'] : []
					);
					$this->render_radio_group(
						'nationality',
						(string) ( $settings['nationality_label'] ?? '' ),
						is_array( $settings['nationality_options'] ?? null ) ? $settings['nationality_options'] : []
					);
					$this->render_radio_group(
						'education',
						(string) ( $settings['education_label'] ?? '' ),
						is_array( $settings['education_options'] ?? null ) ? $settings['education_options'] : [],
						true
					);
					$this->render_radio_group(
						'jobType',
						(string) ( $settings['job_type_label'] ?? '' ),
						is_array( $settings['job_type_options'] ?? null ) ? $settings['job_type_options'] : [],
						true
					);
					?>

					<label for="career-role">
						<?php echo esc_html( (string) ( $settings['label_role'] ?? '' ) ); ?>
						<input id="career-role" name="role" type="text" maxlength="160">
					</label>
					<label for="career-portfolio">
						<?php echo esc_html( (string) ( $settings['label_portfolio'] ?? '' ) ); ?>
						<input id="career-portfolio" name="portfolio" type="url" maxlength="500" dir="ltr" placeholder="<?php echo esc_attr( (string) ( $settings['placeholder_portfolio'] ?? 'https://' ) ); ?>">
					</label>

					<label class="career-wide" for="career-message">
						<?php echo esc_html( (string) ( $settings['label_message'] ?? '' ) ); ?>
						<textarea id="career-message" name="message" rows="5" maxlength="2000"></textarea>
					</label>

					<div class="career-wide">
						<label for="career-cv">
							<?php echo esc_html( (string) ( $settings['label_cv'] ?? '' ) ); ?>
							<input id="career-cv" name="cv" type="file" accept=".pdf,.doc,.docx">
						</label>
					</div>

					<div class="career-wide career-actions">
						<button class="button" type="submit"><?php echo esc_html( (string) ( $settings['submit_label'] ?? '' ) ); ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span></button>
						<span><?php echo esc_html( (string) ( $settings['required_note'] ?? '' ) ); ?></span>
					</div>
				</fieldset>
				<p class="career-status" role="status"></p>
			</form>
		</div>
		<?php
	}

	protected function content_template(): void {
		?>
		<#
		var previewBanner = ( settings.preview_banner || '' ).trim();
		function renderRadioGroup( name, legend, options, wide ) {
			var cls = 'career-choices' + ( wide ? ' career-wide' : '' );
			var html = '<fieldset class="' + cls + '" aria-describedby="career-choice-hint">';
			html += '<legend>' + _.escape( legend ) + ' <span aria-hidden="true">*</span></legend><div>';
			_.each( options || [], function( opt, idx ) {
				var label = ( opt.opt_label || '' ).trim();
				if ( ! label ) return;
				var value = ( opt.opt_value || '' ).trim() || ( 'option_' + idx );
				html += '<label><input type="radio" name="' + _.escape( name ) + '" value="' + _.escape( value ) + '" required><span>' + _.escape( label ) + '</span></label>';
			} );
			html += '</div></fieldset>';
			return html;
		}
		#>
		<div class="career-panel">
			<h2 class="visually-hidden" id="career-title">{{ settings.form_title }}</h2>
			<# if ( previewBanner ) { #>
				<p id="career-preview-panel" class="career-preview">{{ previewBanner }}</p>
			<# } #>
			<form id="career-form" method="post" enctype="multipart/form-data" aria-labelledby="career-title"<# if ( previewBanner ) { #> aria-describedby="career-preview-panel"<# } #> data-file-error="{{ settings.file_error }}" data-checked="{{ settings.checked_status }}">
				<fieldset class="career-fields">
					<label for="career-name">
						{{ settings.label_name }} <span aria-hidden="true">*</span>
						<input id="career-name" name="name" type="text" autocomplete="name" maxlength="160" required>
					</label>
					<label for="career-email">
						{{ settings.label_email }} <span aria-hidden="true">*</span>
						<input id="career-email" name="email" type="email" autocomplete="email" maxlength="254" dir="ltr" required>
					</label>
					<label for="career-mobile">
						{{ settings.label_mobile }} <span aria-hidden="true">*</span>
						<input id="career-mobile" name="mobile" type="tel" autocomplete="tel" maxlength="40" dir="ltr" required>
					</label>
					<label for="career-qualification">
						{{ settings.label_qualification }}
						<input id="career-qualification" name="qualification" type="text" maxlength="160">
					</label>

					<p class="career-wide career-choice-hint" id="career-choice-hint">{{ settings.clear_choice_hint }}</p>

					{{{ renderRadioGroup( 'gender', settings.gender_label, settings.gender_options, false ) }}}
					{{{ renderRadioGroup( 'nationality', settings.nationality_label, settings.nationality_options, false ) }}}
					{{{ renderRadioGroup( 'education', settings.education_label, settings.education_options, true ) }}}
					{{{ renderRadioGroup( 'jobType', settings.job_type_label, settings.job_type_options, true ) }}}

					<label for="career-role">
						{{ settings.label_role }}
						<input id="career-role" name="role" type="text" maxlength="160">
					</label>
					<label for="career-portfolio">
						{{ settings.label_portfolio }}
						<input id="career-portfolio" name="portfolio" type="url" maxlength="500" dir="ltr" placeholder="{{ settings.placeholder_portfolio }}">
					</label>

					<label class="career-wide" for="career-message">
						{{ settings.label_message }}
						<textarea id="career-message" name="message" rows="5" maxlength="2000"></textarea>
					</label>

					<div class="career-wide">
						<label for="career-cv">
							{{ settings.label_cv }}
							<input id="career-cv" name="cv" type="file" accept=".pdf,.doc,.docx">
						</label>
					</div>

					<div class="career-wide career-actions">
						<button class="button" type="submit">{{ settings.submit_label }} <span class="icon icon-arrow-up-right" aria-hidden="true"></span></button>
						<span>{{ settings.required_note }}</span>
					</div>
				</fieldset>
				<p class="career-status" role="status"></p>
			</form>
		</div>
		<?php
	}
}

<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );
	// CSS File
	wp_enqueue_style(
		'astra-custom-css',
		get_stylesheet_directory_uri() . '/assets/css/custom.css',
		array( 'astra-theme-css' ),
		CHILD_THEME_ASTRA_CHILD_VERSION,
		'all'
	);

	// JS File
	wp_enqueue_script(
		'astra-custom-js',
		get_stylesheet_directory_uri() . '/assets/js/custom.js',
		array( 'jquery' ),
		CHILD_THEME_ASTRA_CHILD_VERSION,
		true
	);
}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

function my_custom_footer_script() {
    ?>
    <script type="text/javascript">
		
    </script>
    <?php
}
add_action('wp_footer', 'my_custom_footer_script');


function cc_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');


if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'elementor/widgets/register', 'cea_register_custom_widget' );

function cea_register_custom_widget( $widgets_manager ) {

    class CEA_Accordion_Widget extends \Elementor\Widget_Base {

        public function get_name() {
            return 'cea_accordion';
        }

        public function get_title() {
            return __( 'CEA Accordion', 'cea' );
        }

        public function get_icon() {
            return 'eicon-accordion';
        }

        public function get_categories() {
            return [ 'general' ];
        }

        protected function register_controls() {
            $this->start_controls_section( 'content_section', [
                'label' => __( 'Accordion Items', 'cea' ),
            ]);

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'acc_title', [
                'label' => __( 'Title', 'cea' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Accordion Title', 'cea' ),
            ]);

            $repeater->add_control( 'acc_desc', [
                'label' => __( 'Description', 'cea' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Accordion description text...', 'cea' ),
            ]);

            $repeater->add_control( 'acc_video', [
                'label' => __( 'Video URL', 'cea' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'https://youtube.com/...', 'cea' ),
            ]);

            $this->add_control( 'accordion_items', [
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ acc_title }}}',
            ]);

            $this->end_controls_section();

            // Styles ---------------
            $this->start_controls_section( 'style_section', [
                'label' => __( 'Style', 'cea' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]);

            $this->add_control( 'title_color', [
                'label' => __( 'Title Color', 'cea' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cea-accordion-title' => 'color: {{VALUE}}',
                ],
            ]);

            $this->add_control( 'desc_color', [
                'label' => __( 'Description Color', 'cea' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cea-accordion-desc' => 'color: {{VALUE}}',
                ],
            ]);

            $this->end_controls_section();
        }

        
		protected function render() {
			$settings = $this->get_settings_for_display();
			?>

			<div class="cea-accordion-wrapper">

				<!-- Left video -->
				<div class="cea-accordion-left">
					<?php
					if ( ! empty( $settings['accordion_items'][0]['acc_video'] ) ) {
						$video_url = esc_url( $settings['accordion_items'][0]['acc_video'] ); 
						?>

						<div id="graphic-container">
							<!-- device-frame -->
						  <div class="phone-box">
							<video width="500" autoplay="" muted="">
								<source src="<?php echo $video_url; ?>" type="video/mp4">
								<source src="<?php echo $video_url; ?>" type="video/ogg">
							</video>
						  </div>
						  <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/11/Dot-Container.svg" class="dots-pattern">
						  <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/11/Avatar-Video-1.svg" class="icon icon-top">
						  <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/11/Avatar-Video-2.svg" class="icon icon-bottom">
						</div>

						<?php
					}
					?>
				</div>

				<!-- Right Accordion -->
				<div class="cea-accordion-right">
					<h3 class="accodion_main_title">Best <span class="gradient-text">Suited</span> For Short Clips, Reaction-Style, and Quick Commentary Videos</h3>
					<?php 
					$i = 0;
					foreach ( $settings['accordion_items'] as $item ):
						$active = $i === 0 ? 'active' : '';
					?>
						<div class="cea-accordion-item <?php echo $active; ?>" data-video="<?php echo esc_url( $item['acc_video'] ); ?>">
							<h3 class="cea-accordion-title">
								<span class="cea-accordion-text"><?php echo esc_html( $item['acc_title'] ); ?></span>
        						<span class="cea-accordion-icon"></span>
							</h3>
							<div class="cea-accordion-desc" style="<?php echo $active ? '' : 'display:none;'; ?>">
								<?php echo esc_html( $item['acc_desc'] ); ?>
							</div>
						</div>
					<?php $i++; endforeach; ?>
				</div>

			</div>
			<?php
		}


    }

    $widgets_manager->register( new \CEA_Accordion_Widget() );
}

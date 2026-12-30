<?php
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

add_action('elementor/widgets/register', function($widgets_manager){

		$elementor = Elementor\Plugin::instance();
		if ( ! $elementor->editor->is_edit_mode() ) {
            return;
		}

		$selected_widgets = get_option( WDE_UNREGISTER_OPTION_KEY );
				
		if(!empty($selected_widgets)){			
			foreach ( $selected_widgets as $el_name => $val ) {
                if ( ! is_string( $el_name ) || ! preg_match( '/^[a-z0-9_-]+$/', $el_name ) ) {
                    continue;
                }
				//$elementor->widgets_manager->unregister( $el_name );
                $widgets_manager->unregister( $el_name );
			}
		}
},1000);


add_action( 'wp_enqueue_scripts', function(){
    wp_enqueue_style( 'widget-detector-elementor', WIDGET_DETECTOR_ELEMENTOR_URL . 'public/css/widget-detector-elementor-public.css', array(), 1, 'all' );

    $selected_widgets = get_option( WDE_HIDDER_OPTION_KEY );

    if(empty($selected_widgets)) return;
    $selected_widgets = array_keys($selected_widgets);

    $selectors = array();
    foreach ( $selected_widgets as $widget_name ) {
        // Skip malformed / injected names so they cannot break out of the CSS selector.
        if ( ! is_string( $widget_name ) || ! preg_match( '/^[a-z0-9_-]+$/', $widget_name ) ) {
            continue;
        }
        $selectors[] = '[data-widget_type="' . $widget_name . '.default"]';
    }

    if ( empty( $selectors ) ) {
        return;
    }

    $custom_css = join( ',', $selectors ) . '{display: none !important}';
    wp_add_inline_style( 'widget-detector-elementor', $custom_css );

} );
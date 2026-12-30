<?php

function wde_generate_fields($fields, $db_data)
{
    if(is_array($fields))
    foreach($fields as $field)
    {
        $field = (object) $field;

        $field_type = isset( $field->field_type ) ? (string) $field->field_type : '';
        $field_type = sanitize_file_name( $field_type );

        // Only allow known field partial basenames (no path traversal / unexpected includes).
        if ( ! preg_match( '/^[A-Z0-9_]+$/', $field_type ) ) {
            continue;
        }

        $field_view_path = WIDGET_DETECTOR_ELEMENTOR_PATH.'application/views/fields_edit/'.$field_type.'.php';

        if(file_exists($field_view_path))
        {
            include $field_view_path;
        }
        else
        {
            echo esc_html__( 'Missing VIEW file: ', 'w-d-e' ) . esc_html( $field_type ) . '.php';
        }
    }
}



?>
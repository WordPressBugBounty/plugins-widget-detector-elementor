<?php
/**
 * Shared security helpers for Widget Detector for Elementor.
 */

if ( ! function_exists( 'wde_is_safe_widget_name' ) ) {
	/**
	 * Whether a string is a safe Elementor widget / identifier name.
	 *
	 * @param mixed $name Candidate name.
	 * @return bool
	 */
	function wde_is_safe_widget_name( $name ) {
		return is_string( $name ) && $name !== '' && (bool) preg_match( '/^[a-z0-9_-]+$/', $name );
	}
}

if ( ! function_exists( 'wde_is_safe_css_class' ) ) {
	/**
	 * Sanitize a CSS class string from Elementor icon APIs.
	 *
	 * @param mixed $class Class attribute candidate.
	 * @return string
	 */
	function wde_is_safe_css_class( $class ) {
		if ( ! is_string( $class ) ) {
			return '';
		}
		return preg_replace( '/[^a-zA-Z0-9_\-\s]/', '', $class );
	}
}

if ( ! function_exists( 'wde_sanitize_post_type_list' ) ) {
	/**
	 * Sanitize a list of post type slugs.
	 *
	 * @param mixed $post_types Raw list.
	 * @return array
	 */
	function wde_sanitize_post_type_list( $post_types ) {
		if ( ! is_array( $post_types ) ) {
			return array();
		}
		$clean = array();
		foreach ( $post_types as $post_type ) {
			$post_type = sanitize_key( $post_type );
			if ( $post_type !== '' ) {
				$clean[] = $post_type;
			}
		}
		return array_values( array_unique( $clean ) );
	}
}

if ( ! function_exists( 'wde_sanitize_widget_name_list' ) ) {
	/**
	 * Sanitize a list of widget names / keys.
	 *
	 * @param mixed $names Raw list.
	 * @return array
	 */
	function wde_sanitize_widget_name_list( $names ) {
		if ( ! is_array( $names ) ) {
			return array();
		}
		$clean = array();
		foreach ( $names as $name ) {
			$name = is_string( $name ) ? trim( $name ) : '';
			if ( wde_is_safe_widget_name( $name ) ) {
				$clean[] = $name;
			}
		}
		return array_values( array_unique( $clean ) );
	}
}

if ( ! function_exists( 'wde_build_post_type_in_sql' ) ) {
	/**
	 * Build a parameterized AND post_type IN (...) fragment.
	 *
	 * @param wpdb  $wpdb       WordPress DB API.
	 * @param array $post_types Sanitized post type list.
	 * @return array{sql:string,args:array}
	 */
	function wde_build_post_type_in_sql( $wpdb, $post_types ) {
		$post_types = wde_sanitize_post_type_list( $post_types );
		if ( empty( $post_types ) ) {
			return array(
				'sql'  => '',
				'args' => array(),
			);
		}
		$placeholders = implode( ',', array_fill( 0, count( $post_types ), '%s' ) );
		return array(
			'sql'  => ' AND ' . $wpdb->posts . '.post_type IN (' . $placeholders . ') ',
			'args' => $post_types,
		);
	}
}

if ( ! function_exists( 'wde_build_widget_like_sql' ) ) {
	/**
	 * Build a parameterized AND (meta LIKE ... OR ...) fragment for widget keys.
	 *
	 * @param wpdb  $wpdb         WordPress DB API.
	 * @param array $widget_keys  Sanitized widget keys.
	 * @return array{sql:string,args:array}
	 */
	function wde_build_widget_like_sql( $wpdb, $widget_keys ) {
		$widget_keys = wde_sanitize_widget_name_list( $widget_keys );
		if ( empty( $widget_keys ) ) {
			return array(
				'sql'  => '',
				'args' => array(),
			);
		}
		$parts = array();
		$args  = array();
		foreach ( $widget_keys as $widget_key ) {
			$parts[] = $wpdb->postmeta . '.meta_value LIKE %s';
			$args[]  = '%' . $wpdb->esc_like( '"' . $widget_key ) . '%';
		}
		return array(
			'sql'  => ' AND ( ' . implode( ' OR ', $parts ) . ' ) ',
			'args' => $args,
		);
	}
}

if ( ! function_exists( 'wde_require_manage_options' ) ) {
	/**
	 * Require manage_options or die with HTTP 403.
	 */
	function wde_require_manage_options() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( '', 403 );
		}
	}
}

if ( ! function_exists( 'wde_verify_export_request' ) ) {
	/**
	 * Capability + nonce gate for CSV export endpoints.
	 */
	function wde_verify_export_request() {
		wde_require_manage_options();
		check_admin_referer( 'wde_export_csv' );
	}
}

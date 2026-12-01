<?php
/**
 * Plugin Name:       Conditional Maintenance Mode for WordPress
 * Plugin URI:        https://wordpress.org/plugins/maintenance-mode-based-on-user-roles/
 * Description:       Allows the administrator to enable or disable maintenance mode for selected user roles and customize the maintenance message.
 * Version:           2.1.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            Evolurise
 * Author URI:        https://www.evolurise.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       maintenance-mode-based-on-user-roles
 *
 * @package MaintenanceModeBasedOnUserRoles
 */

/*
	Copyright 2023 Evolurise (email : hello@evolurise.com)

	This program is free software; you can redistribute it and/or modify
	it under the terms of the GNU General Public License, version 2, as
	published by the Free Software Foundation.

	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.
*/

defined( 'ABSPATH' ) || exit;

/**
 * Settings page.
 */
function mm_add_settings_page() {
	add_options_page(
		esc_html__( 'Maintenance Mode', 'maintenance-mode-based-on-user-roles' ),
		esc_html__( 'Maintenance Mode', 'maintenance-mode-based-on-user-roles' ),
		'manage_options',
		'maintenance-mode',
		'mm_settings_page'
	);
}
add_action( 'admin_menu', 'mm_add_settings_page' );

/**
 * Admin stylesheet, only on the plugin's settings page.
 *
 * @param string $hook Current admin page hook.
 */
function mm_admin_styles( $hook ) {
	if ( 'settings_page_maintenance-mode' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'mm-admin-style', plugin_dir_url( __FILE__ ) . 'styles_admin.css', array(), '2.1.0' );
}
add_action( 'admin_enqueue_scripts', 'mm_admin_styles' );

/**
 * Display the settings page.
 */
function mm_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'maintenance-mode-based-on-user-roles' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Conditional Maintenance Mode based on WordPress User Roles', 'maintenance-mode-based-on-user-roles' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'mm_settings' );
			do_settings_sections( 'maintenance-mode' );
			submit_button();
			?>
		</form>
		<p><?php esc_html_e( 'Thank you for using our plugin, please rate it and visit our website', 'maintenance-mode-based-on-user-roles' ); ?> <a href="<?php echo esc_url( 'https://www.evolurise.com' ); ?>"><?php esc_html_e( 'evolurise.com', 'maintenance-mode-based-on-user-roles' ); ?></a></p>
	</div>
	<?php
}

/**
 * Register settings.
 */
function mm_register_settings() {
	register_setting(
		'mm_settings',
		'mm_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mm_sanitize_settings',
			'default'           => array(),
		)
	);
	add_settings_section( 'mm_maintenance_section', esc_html__( 'Conditional Maintenance Mode Settings Page', 'maintenance-mode-based-on-user-roles' ), 'mm_maintenance_section_callback', 'maintenance-mode' );
	add_settings_field( 'mm_status', esc_html__( 'Activate the maintenance mode?', 'maintenance-mode-based-on-user-roles' ), 'mm_status_callback', 'maintenance-mode', 'mm_maintenance_section' );
	add_settings_field( 'mm_roles', esc_html__( 'User Roles', 'maintenance-mode-based-on-user-roles' ), 'mm_roles_callback', 'maintenance-mode', 'mm_maintenance_section' );
	add_settings_field( 'mm_mode_type', esc_html__( 'Maintenance Mode Type', 'maintenance-mode-based-on-user-roles' ), 'mm_mode_type_callback', 'maintenance-mode', 'mm_maintenance_section' );
	add_settings_field( 'mm_message', esc_html__( 'Maintenance Message', 'maintenance-mode-based-on-user-roles' ), 'mm_message_callback', 'maintenance-mode', 'mm_maintenance_section' );
	add_settings_field( 'mm_page', esc_html__( 'Maintenance Page', 'maintenance-mode-based-on-user-roles' ), 'mm_page_callback', 'maintenance-mode', 'mm_maintenance_section' );
}
add_action( 'admin_init', 'mm_register_settings' );

/**
 * Sanitize the settings array.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function mm_sanitize_settings( $input ) {
	$input     = is_array( $input ) ? $input : array();
	$all_roles = array_keys( wp_roles()->roles );
	$all_roles[] = 'guest';
	$roles     = isset( $input['roles'] ) ? array_map( 'sanitize_key', (array) $input['roles'] ) : array();
	return array(
		'status'    => ( isset( $input['status'] ) && 'on' === $input['status'] ) ? 'on' : 'off',
		'roles'     => array_values( array_intersect( $roles, $all_roles ) ),
		'mode_type' => ( isset( $input['mode_type'] ) && 'page' === $input['mode_type'] ) ? 'page' : 'message',
		'message'   => isset( $input['message'] ) ? sanitize_textarea_field( $input['message'] ) : '',
		'page'      => isset( $input['page'] ) ? absint( $input['page'] ) : 0,
	);
}

/**
 * Section intro.
 */
function mm_maintenance_section_callback() {
	echo esc_html__( 'Welcome to this settings page of the conditional maintenance mode for WordPress. If you have any questions about the usage of our plugin, please feel free to contact us at hello@evolurise.com', 'maintenance-mode-based-on-user-roles' );
}

/**
 * Status field.
 */
function mm_status_callback() {
	$options = get_option( 'mm_settings' );
	$status  = isset( $options['status'] ) ? $options['status'] : 'off';
	?>
	<select name="mm_settings[status]">
		<option value="off" <?php selected( $status, 'off' ); ?>><?php esc_html_e( 'Off', 'maintenance-mode-based-on-user-roles' ); ?></option>
		<option value="on" <?php selected( $status, 'on' ); ?>><?php esc_html_e( 'On', 'maintenance-mode-based-on-user-roles' ); ?></option>
	</select>
	<?php
}

/**
 * Warning shown in the admin while maintenance mode is on.
 */
function show_maintenance_warning() {
	$options = get_option( 'mm_settings' );
	$status  = isset( $options['status'] ) ? $options['status'] : 'off';
	if ( 'on' === $status ) {
		echo '<div class="notice notice-error is-dismissible">';
		echo '<p>' . esc_html__( 'Maintenance mode is currently', 'maintenance-mode-based-on-user-roles' ) . '<span style="color:green;font-weight:800;"> ' . esc_html__( 'active', 'maintenance-mode-based-on-user-roles' ) . '</span>. ' . esc_html__( 'Only users with the appropriate roles will be able to access the site.', 'maintenance-mode-based-on-user-roles' ) . '</p>';
		echo '</div>';
	}
}
add_action( 'admin_notices', 'show_maintenance_warning' );

/**
 * Roles field.
 */
function mm_roles_callback() {
	$options = get_option( 'mm_settings' );
	$roles   = isset( $options['roles'] ) ? (array) $options['roles'] : array();
	?>
	<div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #f8815f;">
		<label style="margin: 0;">
			<input type="checkbox" name="mm_settings[roles][]" value="guest" <?php checked( in_array( 'guest', $roles, true ) ); ?>>
			<span style="font-weight: 500; color: #2d3748;"><?php esc_html_e( 'Guest user (Logged out user)', 'maintenance-mode-based-on-user-roles' ); ?></span>
		</label>
	</div>
	<?php
	foreach ( wp_roles()->roles as $role => $details ) {
		$name = translate_user_role( $details['name'] );
		?>
		<div style="padding: 12px 0; border-bottom: 1px solid #e9ecef;">
			<label style="margin: 0;">
				<input type="checkbox" name="mm_settings[roles][]" value="<?php echo esc_attr( $role ); ?>" <?php checked( in_array( $role, $roles, true ) ); ?>>
				<span style="font-weight: 500; color: #2d3748;"><?php echo esc_html( $name ); ?></span>
			</label>
		</div>
		<?php
	}
}

/**
 * Mode type field.
 */
function mm_mode_type_callback() {
	$options   = get_option( 'mm_settings' );
	$mode_type = isset( $options['mode_type'] ) ? $options['mode_type'] : 'message';
	?>
	<select name="mm_settings[mode_type]">
		<option value="message" <?php selected( $mode_type, 'message' ); ?>><?php esc_html_e( 'Error messages', 'maintenance-mode-based-on-user-roles' ); ?></option>
		<option value="page" <?php selected( $mode_type, 'page' ); ?>><?php esc_html_e( 'Maintenance page', 'maintenance-mode-based-on-user-roles' ); ?></option>
	</select>
	<?php
}

/**
 * Message field.
 */
function mm_message_callback() {
	$options = get_option( 'mm_settings' );
	$message = isset( $options['message'] ) ? $options['message'] : '';
	?>
	<textarea name="mm_settings[message]" rows="5" cols="50"><?php echo esc_textarea( $message ); ?></textarea>
	<p><?php esc_html_e( 'This message appears when “Error message” mode is selected.', 'maintenance-mode-based-on-user-roles' ); ?></p>
	<?php
}

/**
 * Page field.
 */
function mm_page_callback() {
	$options = get_option( 'mm_settings' );
	$page_id = isset( $options['page'] ) ? (int) $options['page'] : 0;
	$pages   = get_pages();
	?>
	<select name="mm_settings[page]">
		<option value=""><?php esc_html_e( '-- Select page --', 'maintenance-mode-based-on-user-roles' ); ?></option>
		<?php foreach ( $pages as $page ) : ?>
			<option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( $page_id, $page->ID ); ?>><?php echo esc_html( $page->post_title ); ?></option>
		<?php endforeach; ?>
	</select>
	<p><?php esc_html_e( 'This page is displayed when “Maintenance page” mode is selected.', 'maintenance-mode-based-on-user-roles' ); ?></p>
	<?php
}

/**
 * Whether the current visitor is in one of the selected roles.
 *
 * @param array $roles Selected roles (may include "guest").
 * @return bool
 */
function mm_visitor_is_targeted( array $roles ) {
	if ( ! is_user_logged_in() ) {
		return in_array( 'guest', $roles, true );
	}
	$user = wp_get_current_user();
	return (bool) array_intersect( (array) $user->roles, $roles );
}

/**
 * Show the maintenance message or page to the selected roles.
 */
function mm_maintenance_redirect() {
	$options   = get_option( 'mm_settings' );
	$status    = isset( $options['status'] ) ? $options['status'] : 'off';
	$roles     = isset( $options['roles'] ) ? (array) $options['roles'] : array();
	$mode_type = isset( $options['mode_type'] ) ? $options['mode_type'] : 'message';
	$message   = ! empty( $options['message'] ) ? $options['message'] : __( 'Sorry, we are currently undergoing maintenance. Please check back later.', 'maintenance-mode-based-on-user-roles' );
	$page_id   = isset( $options['page'] ) ? (int) $options['page'] : 0;

	if ( 'on' !== $status || empty( $roles ) || ! mm_visitor_is_targeted( $roles ) ) {
		return;
	}

	nocache_headers();

	if ( 'page' === $mode_type && $page_id > 0 ) {
		// Avoid a redirect loop on the maintenance page itself.
		if ( get_queried_object_id() !== $page_id ) {
			wp_safe_redirect( get_permalink( $page_id ), 302 );
			exit;
		}
		return;
	}

	// 503 + Retry-After tells search engines the outage is temporary.
	header( 'Retry-After: 3600' );
	wp_die(
		esc_html( $message ),
		esc_html__( 'Maintenance', 'maintenance-mode-based-on-user-roles' ),
		array( 'response' => 503 )
	);
}
add_action( 'template_redirect', 'mm_maintenance_redirect' );

/**
 * Toggle link in the admin bar.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar.
 */
function mm_add_admin_bar_menu( $wp_admin_bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$options = get_option( 'mm_settings' );
	$is_on   = isset( $options['status'] ) && 'on' === $options['status'];
	$badge   = $is_on
		? '<span style="background-color:green;color:white;border-radius:30%;padding:2px 5px;font-weight:600;">' . esc_html__( 'On', 'maintenance-mode-based-on-user-roles' ) . '</span>'
		: '<span style="background-color:gray;color:white;border-radius:30%;padding:2px 5px;font-weight:600;">' . esc_html__( 'Off', 'maintenance-mode-based-on-user-roles' ) . '</span>';

	$wp_admin_bar->add_node(
		array(
			'id'    => 'maintenance-mode',
			'title' => esc_html__( 'Maintenance Mode:', 'maintenance-mode-based-on-user-roles' ) . ' ' . $badge,
			'href'  => add_query_arg(
				array(
					'mm-status' => $is_on ? 'off' : 'on',
					'mm-nonce'  => wp_create_nonce( 'mm_toggle_nonce' ),
				)
			),
			'meta'  => array( 'class' => $is_on ? 'mm-on' : 'mm-off' ),
		)
	);
}
add_action( 'admin_bar_menu', 'mm_add_admin_bar_menu', 100 );

/**
 * Handle the admin bar toggle.
 */
function mm_handle_status_toggle() {
	if ( ! isset( $_GET['mm-status'] ) ) {
		return;
	}
	if ( ! isset( $_GET['mm-nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['mm-nonce'] ) ), 'mm_toggle_nonce' ) ) {
		wp_die( esc_html__( 'Security check failed. Nonce verification failed.', 'maintenance-mode-based-on-user-roles' ) );
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'maintenance-mode-based-on-user-roles' ) );
	}

	$options           = (array) get_option( 'mm_settings', array() );
	$options['status'] = ( 'on' === sanitize_key( wp_unslash( $_GET['mm-status'] ) ) ) ? 'on' : 'off';
	update_option( 'mm_settings', $options );

	wp_safe_redirect( remove_query_arg( array( 'mm-status', 'mm-nonce' ) ) );
	exit;
}
add_action( 'init', 'mm_handle_status_toggle' );

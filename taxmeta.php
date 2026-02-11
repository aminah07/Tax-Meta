<?php
/*
Plugin Name: Tax Meta
Plugin URI:
Description: Demonstration of creating taxonomy meta field
Version: 1.0
Author: Aminah
License: GPLv2 or later
Text Domain: tax-meta
Domain Path: /languages/
*/

defined( 'ABSPATH' ) || exit;

/**
 * Load plugin textdomain // Step - 1
 */
function taxm_load_textdomain() {
	load_plugin_textdomain(
		'tax-meta',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'taxm_load_textdomain' );

/**
 * Register term meta // Step - 2
 */
function taxm_register_term_meta() {
	register_meta(
		'term',
		'taxm_extra_info',
		array(
			'type'              => 'string',
			'single'            => true,
			'description'       => 'Extra information for taxonomy terms',
			'sanitize_callback' => 'sanitize_text_field',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'taxm_register_term_meta' );

/**
 * Add field on ADD term screen // Step - 3
 */
function taxm_add_term_field() {
	?>
	<div class="form-field term-extra-info-wrap">
		<label for="taxm-extra-info"><?php esc_html_e( 'Extra Info', 'tax-meta' ); ?></label>
		<input type="text" name="taxm_extra_info" id="taxm-extra-info" value="" />
		<p class="description"><?php esc_html_e( 'Some help text', 'tax-meta' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'taxm_add_term_field' );
add_action( 'post_tag_add_form_fields', 'taxm_add_term_field' );

/**
 * Add field on EDIT term screen // Step - 4
 */
function taxm_edit_term_field( $term ) {
	$value = get_term_meta( $term->term_id, 'taxm_extra_info', true );
	?>
	<tr class="form-field term-extra-info-wrap">
		<th scope="row">
			<label for="taxm-extra-info"><?php esc_html_e( 'Extra Info', 'tax-meta' ); ?></label>
		</th>
		<td>
			<input type="text"
			       name="taxm_extra_info"
			       id="taxm-extra-info"
			       value="<?php echo esc_attr( $value ); ?>" />
			<p class="description"><?php esc_html_e( 'Some help text', 'tax-meta' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'taxm_edit_term_field' );
add_action( 'post_tag_edit_form_fields', 'taxm_edit_term_field' );

/**
 * Save term meta on CREATE // Step - 5
 */
function taxm_save_term_meta( $term_id ) {

	if (
		! isset( $_POST['taxm_extra_info'], $_POST['_wpnonce_add-tag'] ) ||
		! wp_verify_nonce( $_POST['_wpnonce_add-tag'], 'add-tag' )
	) {
		return;
	}

	update_term_meta(
		$term_id,
		'taxm_extra_info',
		sanitize_text_field( $_POST['taxm_extra_info'] )
	);
}
add_action( 'create_category', 'taxm_save_term_meta' );
add_action( 'create_post_tag', 'taxm_save_term_meta' );

/**
 * Update term meta on EDIT // Step - 6
 */
function taxm_update_term_meta( $term_id ) {

	if (
		! isset( $_POST['taxm_extra_info'], $_POST['_wpnonce'] ) ||
		! wp_verify_nonce( $_POST['_wpnonce'], "update-tag_{$term_id}" )
	) {
		return;
	}

	update_term_meta(
		$term_id,
		'taxm_extra_info',
		sanitize_text_field( $_POST['taxm_extra_info'] )
	);
}
add_action( 'edited_category', 'taxm_update_term_meta' );
add_action( 'edited_post_tag', 'taxm_update_term_meta' );

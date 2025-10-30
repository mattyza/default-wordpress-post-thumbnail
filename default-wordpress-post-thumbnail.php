<?php
/*
Plugin Name: Default Post Thumbnail
Plugin URI: http://mattcohen.co/
Description: Select an image from your WordPress "Media Library", to be used as the default post thumbnail when no thumbnail has been set.
Version: 2.0.0
Author: Matt Cohen
Author URI: http://mattcohen.co/
License: GPL version 2 or later - http://www.gnu.org/licenses/old-licenses/gpl-2.0.html
*/
/*  Copyright 2012 onwards,  Matt Cohen

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

namespace Matty\Default_Post_Thumbnail;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Lets get things started
function init() {
	add_filter( 'post_thumbnail_html', __NAMESPACE__ . '\get_default_thumbnail', 1, 5 );
	add_action( 'admin_init', __NAMESPACE__ . '\register_selector' );
	add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\enqueue_scripts' );
}
add_action( 'plugins_loaded', __NAMESPACE__ . '\init' );

// Load in our optional Javascript for media uploader
function enqueue_scripts( $hook ) {
	if ( 'options-media.php' === $hook ) {
		wp_enqueue_media();
		wp_enqueue_script( 'matty-default-thumbnail-admin', plugin_dir_url( __FILE__ ) . 'assets/js/admin.js', array(), '1.0.0', true );
	}
}

// The main function that makes the magic
function get_default_thumbnail( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	if ( is_admin() ) return $html;

	static $default_id = null;
	static $cached_html = [];

	if ( $default_id === null ) {
		$default_id = get_option( 'matty_default_thumbnail_id', '0' );
	}

	if ( $html == '' && intval( $default_id ) > 0 ) {
		$key = md5( serialize( [ $size, $attr ] ) );
		if ( ! isset( $cached_html[ $key ] ) ) {
			$cached_html[ $key ] = wp_get_attachment_image( intval( $default_id ), $size, false, $attr );
		}
		$html = $cached_html[ $key ];
	}

	return $html;
}

// Register settings field and section
function register_selector() {
	add_settings_section( 'matty-default-thumbnail', __( 'Default Thumbnail', 'matty-default-post-thumbnail' ), __NAMESPACE__ . '\thumbnail_section', 'media' );
	add_settings_field( 'matty_default_thumbnail_id', __( 'Select the default thumbnail', 'matty-default-post-thumbnail' ), __NAMESPACE__ . '\select_image_button', 'media', 'matty-default-thumbnail', array( 'label_for' => 'matty_default_thumbnail_id' ) );
	register_setting( 'matty-default-thumbnail', 'matty_default_thumbnail_id', 'intval' );
}

// Section callback for the settings page
function thumbnail_section() {
	settings_fields( 'matty-default-thumbnail' );
}

// Settings field callback to display the select button and previews
function select_image_button( $args ) {
	$default = get_option( 'matty_default_thumbnail_id', '0' );
	$has_image = intval( $default ) > 0;

	$field = '<input type="hidden" name="matty_default_thumbnail_id" id="matty_default_thumbnail_id" value="' . esc_attr( $default ) . '" />';
	$field .= '<div id="matty_default_thumbnail_preview">';
	if ( $has_image ) {
		$field .= wp_get_attachment_image( intval( $default ), 'thumbnail' );
	}
	$field .= '</div><br />';

	$button_class = $has_image ? 'upload-button button-secondary button' : 'upload-button button-hero button';
	$button_text = $has_image ? __( 'Change Default Thumbnail Image', 'matty-default-post-thumbnail' ) : __( 'Choose a Default Thumbnail Image', 'matty-default-post-thumbnail' );
	$data_state = $has_image ? 'has-image' : '';

	$field .= '<button type="button" id="choose-from-library-button" class="' . esc_attr( $button_class ) . '" data-alt-classes="button" data-size="512" data-choose-text="' . __( 'Choose a Default Thumbnail Image', 'matty-default-post-thumbnail' ) . '" data-update-text="' . __( 'Change Default Thumbnail Image', 'matty-default-post-thumbnail' ) . '" data-update="' . __( 'Set as Default Thumbnail Image', 'matty-default-post-thumbnail' ) . '" data-state="' . esc_attr( $data_state ) . '">' . esc_html( $button_text ) . '</button>';
	$field .= '&nbsp;&nbsp;<button type="button" id="remove-default-thumbnail" class="button button-secondary"' . ( $has_image ? '' : ' style="display: none;"' ) . '>' . __( 'Remove Default Thumbnail', 'matty-default-post-thumbnail' ) . '</button>';

	echo $field;
}

<?php

add_filter( 'nav_menu_link_attributes', 'remove_aria_current_from_anchor_links', 10, 3 );

function remove_aria_current_from_anchor_links( $atts, $item, $args ) {
	if ( isset( $atts['href'] ) && strpos( $atts['href'], '#' ) !== false ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}

<?php
/**
 * Bootstrap markup for assigned WordPress menus.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

class Fresh_Consultant_Nav extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown-menu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item     = $data_object;
		$dropdown = 0 === $depth && $this->has_children;
		$classes  = array_merge( $item->classes, array( $depth ? 'dropdown-entry' : 'nav-item' ) );
		if ( $dropdown ) {
			$classes[] = 'dropdown';
		}
		$classes = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );
		$output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		$attrs = array(
			'class'        => ( $depth ? 'dropdown-item' : 'nav-link' ) . ( $item->current ? ' active' : '' ),
			'href'         => $item->url,
			'target'       => $item->target,
			'rel'          => $item->xfn ? $item->xfn : ( '_blank' === $item->target ? 'noopener' : '' ),
			'aria-current' => $item->current ? 'page' : '',
		);
		$attrs = apply_filters( 'nav_menu_link_attributes', $attrs, $item, $args, $depth );
		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$link  = '<a' . $this->build_atts( $attrs ) . '>' . esc_html( $title ) . '</a>';

		if ( $dropdown ) {
			/* translators: %s: menu item title. */
			$label = sprintf( __( 'Buka submenu %s', 'fresh-consultant' ), wp_strip_all_tags( $title ) );
			$link  = $link . '<button class="nav-dropdown dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="' . esc_attr( $label ) . '"><span aria-hidden="true"></span></button>';
		}

		$output .= apply_filters( 'walker_nav_menu_start_el', $link, $item, $depth, $args );
	}
}

<?php

namespace Airoom\Airoom\NavMenu;

class AiroomNavMenu extends \Walker_Nav_Menu {

	// Modify the start_lvl method to add custom classes to top-level <ul> element
	/*public function start_lvl(&$output, $depth = 0, $args = array()) {
		if ($depth === 0) {
			echo $output;
			$output .= '<ul class="ant-menu ant-menu-root ant-menu-horizontal ant-menu-dark airoom-header__desktop-menu scrolled">';
		} else {
			echo $output;
			$output .= '<ul class="sub-menu">';
		}
	}*/

	// Modify the start_el method to add custom classes to top-level <li> elements
	public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
		if ($depth === 0) {
			//$item->classes[] = 'ant-menu-overflow-item';
			$item->classes[] = 'ant-menu-item';
			//$item->classes[] = 'ant-menu-item-only-child';
			//$item->classes[] = 'navSubItem';
		}

		parent::start_el($output, $item, $depth, $args, $id);
	}

}

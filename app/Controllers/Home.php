<?php

namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;
use Airoom\Helpers\Util;

class Home extends Controller implements ControllerInterface{

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view(): string
	{
		global $blogpage;

		$this->overrides();

		return $this->render('home', [
			'title' => get_the_title($blogpage),
			'cat' => $this->getCategories()
		]);
	}

	/**
	 * Get the generic post categories
	 *
	 * This limits the number of categories to be display to 5 to avoid line break in the display
	 *
	 * @return array
	 */
	protected function getCategories(): array
	{
		$cats = get_categories();
		$cat_display[] = [
			'name' => 'All Categories',
			'link' => get_post_type_archive_link( 'post' ),
			'id' => 'default'
		];

		//Loop through found categories
		foreach ( $cats as $c ) {
			$cat_display[] = [
				'name' => $c->name,
				'link' => get_category_link( $c ),
				'id' => $c->term_id
			];
		}

		//If viewing the category page shift the categories around to show the select cat first
		if ( is_category() ) {
			$id = get_queried_object()->term_id;

			$key = array_search($id, array_column($cat_display, 'id'));
			$array = array_slice($cat_display, $key, 1);

			unset($cat_display[$key]);

			array_unshift($cat_display, $array[0]);
		}

		return $cat_display;
	}

	/**
	 * Handles overriding or adding items to this view
	 *
	 * @return void
	 */
	protected function overrides (): void
	{
		// Util::includeMaterialIcons();

		// Override the excerpt more
		add_filter('excerpt_more', function () {
			global $post;

			$read_more = '<div class="read-more"><a href="'. get_the_permalink($post->ID) .'"><span> Read More </span></a></div>';

			return ' ... ' . $read_more;
		}, 9999);
	}
}

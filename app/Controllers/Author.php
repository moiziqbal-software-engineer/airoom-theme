<?php

namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;
use Airoom\Helpers\Util;

class Author extends Controller implements ControllerInterface {

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view(): string
	{
		global $blogpage;

		$this->overrides();

		return $this->render('author', [
			'cat' => $this->getCategories(),
			'gravatar' => $this->getGravatar(),
			'job_title' => $this->getJobTitle()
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
	 * Gets the correct image for the users gravatar
	 *
	 * @return false|mixed|string|void
	 */
	private function getGravatar ()
	{
		$author_id = get_the_author_meta( 'ID' );
		$starbox = json_decode(get_option(ABH_OPTION), true);

		if (
			isset($starbox['abh_author' . $author_id]) &&
			isset($starbox['abh_author' . $author_id]['abh_gravatar']) &&
			$starbox['abh_author' . $author_id]['abh_gravatar'] <>
			'' && file_exists(_ABH_GRAVATAR_DIR_ . $starbox['abh_author' . $author_id]['abh_gravatar'])
		) {
			return '<img src="' . _ABH_GRAVATAR_URL_ . $starbox['abh_author' . $author_id]['abh_gravatar'] . '" />';
		} else {
			return get_avatar($author_id, ABH_IMAGESIZE);
		}
	}

	private  function getJobTitle()
	{
		$auther_id =  get_the_author_meta( 'ID' );
		//$job = json_decode(get_option(ABH_OPTION), true);

		$abh_option_json = get_option('abh_options');
		$job_title = null;
		if(!empty($abh_option_json)) {
			$abh_option = json_decode($abh_option_json,true);
			//echo "<pre>"; print_r($abh_option);echo "</pre>";
			if(is_array($abh_option) && !empty($abh_option)) {
				if(isset($abh_option['abh_author'.$auther_id])){
					$abh_user = $abh_option['abh_author'.$auther_id];
					if(isset($abh_user['abh_title']) && !empty($abh_user['abh_title'])){
						$job_title = $abh_user['abh_title'];
					}
				}
			}
		}

		return $job_title;
	}

	/**
	 * Handles overriding or adding items to this view
	 *
	 * @return void
	 */
	protected function overrides (): void
	{
		Util::includeMaterialIcons();

		// Override the excerpt more
		add_filter('excerpt_more', function () {
			global $post, $airoom_opt;

			$read_more = '<div class="read-more"><a href="'. get_the_permalink($post->ID) .'"><span>Read More</span></a></div>';

			return ' ... ' . $read_more;
		}, 9999);
	}
}

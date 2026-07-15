<?php


namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;

class SmallerBannerWithFullWidth extends Controller implements ControllerInterface {

	private $meta;

	/**
	 * Page constructor.
	 */
	public function __construct()
	{
		global $post;

		parent::__construct();

		$this->meta = get_post_meta($post->ID, 'airoom', true);

	}

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view ():string
	{
		return $this->renderTemplate('template-smaller-banner-with-full-width', [
			'banner' => $this->getBannerImages($this->meta['banner_images'] ?? null),
			'banner_info' => $this->getBannerInfo($this->meta),
		]);
	}


	/*
	 * Get banner images
	 */
	function getBannerImages($images){
		$return = [];
		if(isset($images)) {
			foreach ( $images as $k => $image ) {
				$return[$k]['thumbnail'] = wp_get_attachment_image_url( $image['banner_image'] );
				$return[$k]['medium'] = wp_get_attachment_image_url( $image['banner_image'], 'medium' );
				$return[$k]['medium_large'] = wp_get_attachment_image_url( $image['banner_image'], 'medium_large' );
				$return[$k]['large'] = wp_get_attachment_image_url( $image['banner_image'], 'large' );
				$return[$k]['full'] = wp_get_attachment_image_url( $image['banner_image'], 'full' );
			}
		}
		return $return;
	}

	/*
	 * Get Banner Info
	 * */
	function getBannerInfo($meta){
		$return = [];

		$return['banner_text_left'] = $return['banner_text_right'] = $return['banner_form'] =
		$return['banner_mobile_button'] =  $return['banner_dots'] = $return['load_mobile_form'] = '';

		if( !empty($meta['banner_text_left']) ){
			$return['banner_text_left'] = $meta['banner_text_left'];
		}

		if( !empty($meta['banner_text_right']) ){
			$return['banner_text_right'] = $meta['banner_text_right'];
		}

		if( !empty($meta['banner_form']) ){
			$return['banner_form'] = $meta['banner_form'];
		}

		if( !empty($meta['banner_mobile_button']) ){
			$return['banner_mobile_button'] = $meta['banner_mobile_button'];
		}

		if( !empty($meta['banner_dots']) ){
			$return['banner_dots'] = $meta['banner_dots'];
		}

		if( !empty($meta['load_mobile_form']) ){
			$return['load_mobile_form'] = $meta['load_mobile_form'];
		}

		return $return;
	}


}

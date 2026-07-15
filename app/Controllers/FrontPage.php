<?php

namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;

class FrontPage extends Controller implements ControllerInterface {

	public function __construct() {
		parent::__construct();

		global $asset_builder;
		$asset_builder->build('globe');

	}

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view(){
		global $post;

		$meta = get_post_meta($post->ID, 'airoom', true);

		return $this->render('front-page', [
			'meta' => $meta,
			'signature' => $this->getSignature($meta),
			'featured' => $this->getFeatured($meta),
			'start_project' => $this->getStartProject($meta),
			'luxury' => $this->getLuxury($meta),
			'work' => $this->getFieldOfWord($meta),
			'heritage' => $this->getHeritage($meta),
			'recently_sold' => $this->getRecentlySold($meta),
			'showroom' => $this->getShowroom($meta),
			'banner' => $this->getBannerImages($meta['banner_images'] ?? null),
			'banner_info' => $this->getBannerInfo($meta),
			'advantage' => $this->getAdvantage($meta),
			'custom_homes' => $this->getCustomHomes($meta)

		]);
	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	private function getSignature( $meta )
	{

		$return = [];
		$return['signature_text'] = $return['signature_image']  = $return['signature_name']  = $return['signature_title'] = '';
		if( !empty($meta['signature_text']) ){
			$return['signature_text'] = $meta['signature_text'];
		}

		if ( !empty($meta['signature_image']) ) {
			$return['signature_image'] = wp_get_attachment_url($meta['signature_image']);
		}

		if( !empty($meta['signature_name']) ){
			$return['signature_name'] = $meta['signature_name'];
		}

		if( !empty($meta['signature_title']) ){
			$return['signature_title'] = $meta['signature_title'];
		}

		return $return;

	}


	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	private function getFeatured( $meta )
	{

		$return = [];
		$return['featured_title'] = $return['featured_image_1']  = $return['featured_image_2']  = $return['featured_image_3'] =
			$return['featured_image_4'] = $return['featured_image_5'] = '';


		if( !empty($meta['featured_title']) ){
			$return['featured_title'] = $meta['featured_title'];
		}

		if ( !empty($meta['featured_image_1']) ) {
			$return['featured_image_1'] = $meta['featured_image_1'];
		}

		if( !empty($meta['featured_image_2']) ){
			$return['featured_image_2'] = $meta['featured_image_2'];
		}

		if( !empty($meta['featured_image_3']) ){
			$return['featured_image_3'] = $meta['featured_image_3'];
		}

		if ( !empty($meta['featured_image_4']) ) {
			$return['featured_image_4'] = $meta['featured_image_4'];
		}

		if( !empty($meta['featured_image_5']) ){
			$return['featured_image_5'] = $meta['featured_image_5'];
		}

		return $return;

	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	function getStartProject($meta){

		$return = [];
		$return['project_box_1_title'] = $return['project_box_1_description']  = $return['project_box_1_cta_text']  = $return['project_box_1_cta_url'] =
		$return['project_box_2_title'] = $return['project_box_2_image'] =
		$return['project_box_3_title'] = $return['project_box_3_image'] =
		$return['project_box_4_title'] = $return['project_box_4_description']  = $return['project_box_4_cta_text']  = $return['project_box_4_cta_url'] = '';

		if( !empty($meta['project_box_1_title']) ){
			$return['project_box_1_title'] = $meta['project_box_1_title'];
		}

		if( !empty($meta['project_box_1_description']) ){
			$return['project_box_1_description'] = $meta['project_box_1_description'];
		}

		if( !empty($meta['project_box_1_cta_text']) ){
			$return['project_box_1_cta_text'] = $meta['project_box_1_cta_text'];
		}

		if( !empty($meta['project_box_1_cta_url']) ){
			$return['project_box_1_cta_url'] = $meta['project_box_1_cta_url'];
		}

		if( !empty($meta['project_box_2_title']) ){
			$return['project_box_2_title'] = $meta['project_box_2_title'];
		}

		if( !empty($meta['project_box_2_image']) ){
			$return['project_box_2_image'] = $meta['project_box_2_image'];
		}

		if( !empty($meta['project_box_3_title']) ){
			$return['project_box_3_title'] = $meta['project_box_3_title'];
		}

		if( !empty($meta['project_box_3_image']) ){
			$return['project_box_3_image'] = $meta['project_box_3_image'];
		}

		if( !empty($meta['project_box_4_title']) ){
			$return['project_box_4_title'] = $meta['project_box_4_title'];
		}

		if( !empty($meta['project_box_4_description']) ){
			$return['project_box_4_description'] = $meta['project_box_4_description'];
		}

		if( !empty($meta['project_box_4_cta_text']) ){
			$return['project_box_4_cta_text'] = $meta['project_box_4_cta_text'];
		}

		if( !empty($meta['project_box_4_cta_url']) ){
			$return['project_box_4_cta_url'] = $meta['project_box_4_cta_url'];
		}



		return $return;
	}


	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	private function getLuxury( $meta )
	{

		$return = [];
		$return['luxury_heading_small'] = $return['luxury_heading_large']  =
		$return['luxury_description']  = $return['luxury_cta_text'] =
		$return['luxury_cta_url'] = $return['luxury_logo'] = $return['luxury_logo_url'] =
		$return['luxury_banner'] = $return['luxury_banner_url'] = '';
		if( !empty($meta['luxury_heading_small']) ){
			$return['luxury_heading_small'] = $meta['luxury_heading_small'];
		}

		if( !empty($meta['luxury_heading_large']) ){
			$return['luxury_heading_large'] = $meta['luxury_heading_large'];
		}

		if( !empty($meta['luxury_description']) ){
			$return['luxury_description'] = $meta['luxury_description'];
		}

		if( !empty($meta['luxury_cta_text']) ){
			$return['luxury_cta_text'] = $meta['luxury_cta_text'];
		}

		if( !empty($meta['luxury_cta_url']) ){
			$return['luxury_cta_url'] = $meta['luxury_cta_url'];
		}

		if ( !empty($meta['luxury_logo']) ) {
			$return['luxury_logo'] = wp_get_attachment_url($meta['luxury_logo']);
		}

		if( !empty($meta['luxury_logo_url']) ){
			$return['luxury_logo_url'] = $meta['luxury_logo_url'];
		}

		if ( !empty($meta['luxury_banner']) ) {
			$return['luxury_banner'] = $meta['luxury_banner'];
		}

		if( !empty($meta['luxury_banner_url']) ){
			$return['luxury_banner_url'] = $meta['luxury_banner_url'];
		}

		return $return;

	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	function getFieldOfWord( $meta ){

		$return = [];
		$return['work_heading_small'] = $return['work_heading_large']  =
		$return['work_slogan']  = $return['work_categories'] = '';

		if ( !empty($meta['work_heading_small']) ) {
			$return['work_heading_small'] = $meta['work_heading_small'];
		}

		if( !empty($meta['work_heading_large']) ){
			$return['work_heading_large'] = $meta['work_heading_large'];
		}

		if ( !empty($meta['work_slogan']) ) {
			$return['work_slogan'] = $meta['work_slogan'];
		}

		if( !empty($meta['work_categories']) ){


			$images = $meta['work_categories'];

			if(isset($images)) {
				foreach ( $images as $k => $image ) {
					$meta['work_categories'][$k]['url']['thumbnail'] = wp_get_attachment_image_url( $image['work_category_image'] );
					$meta['work_categories'][$k]['url']['medium'] = wp_get_attachment_image_url( $image['work_category_image'], 'medium' );
					$meta['work_categories'][$k]['url']['medium_large'] = wp_get_attachment_image_url( $image['work_category_image'], 'medium_large' );
					$meta['work_categories'][$k]['url']['large'] = wp_get_attachment_image_url( $image['work_category_image'], 'large' );
					$meta['work_categories'][$k]['url']['full'] = wp_get_attachment_image_url( $image['work_category_image'], 'full' );

					$image_markup = wp_get_attachment_image($image['work_category_image']);

					// Use regex to extract the alt text from the image markup
					$alt_text = '';
					if (preg_match('/alt=["\']([^"\']+)["\']/', $image_markup, $matches)) {
						$alt_text = $matches[1];
					}

					$meta['work_categories'][$k]['url']['alt'] = $alt_text;

				}
			}

			$return['work_categories'] = $meta['work_categories'];
		}



		return $return;

	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	function getHeritage($meta){
		$return = [];
		$return['heritage_image_1'] = $return['heritage_description_1']  =
		$return['heritage_image_2'] = $return['heritage_description_2']  =
		$return['heritage_image_3'] = $return['heritage_description_3']  = '';

		if ( !empty($meta['heritage_image_1']) ) {
			$return['heritage_image_1'] = $meta['heritage_image_1'];
		}

		if( !empty($meta['heritage_description_1']) ){
			$return['heritage_description_1'] = $meta['heritage_description_1'];
		}

		if ( !empty($meta['heritage_image_2']) ) {
			$return['heritage_image_2'] = $meta['heritage_image_2'];
		}

		if( !empty($meta['heritage_description_2']) ){
			$return['heritage_description_2'] = $meta['heritage_description_2'];
		}

		if( !empty($meta['heritage_image_3']) ){
			$return['heritage_image_3'] = $meta['heritage_image_3'];
		}

		if( !empty($meta['heritage_description_3']) ){
			$return['heritage_description_3'] = $meta['heritage_description_3'];
		}

		return $return;
	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	function getRecentlySold( $meta ){

		$return = [];
		$return['recent_intro'] =
		$return['recent_image_1']  = $return['recent_title_1']  = $return['recent_price_1'] =
		$return['recent_beds_1']  = $return['recent_baths_1']  = $return['recent_garage_1']  = $return['recent_size_1'] =
		$return['recent_lot_1']  = $return['recent_cta_text_1']  = $return['recent_cta_url_1'] =
		$return['recent_image_2']  = $return['recent_title_2']  = $return['recent_price_2'] =
		$return['recent_beds_2']  = $return['recent_baths_2']  = $return['recent_garage_2']  = $return['recent_size_2'] =
		$return['recent_lot_2']  = $return['recent_cta_text_2']  = $return['recent_cta_url_2'] = '';

		if( !empty($meta['recent_intro']) ){
			$return['recent_intro'] = $meta['recent_intro'];
		}

		if( !empty($meta['recent_image_1']) ){
			$return['recent_image_1'] = $meta['recent_image_1'];
		}

		if( !empty($meta['recent_title_1']) ){
			$return['recent_title_1'] = $meta['recent_title_1'];
		}

		if ( !empty($meta['recent_price_1']) ) {
			$return['recent_price_1'] = $meta['recent_price_1'];
		}

		if( !empty($meta['recent_beds_1']) ){
			$return['recent_beds_1'] = $meta['recent_beds_1'];
		}

		if( !empty($meta['recent_baths_1']) ){
			$return['recent_baths_1'] = $meta['recent_baths_1'];
		}

		if( !empty($meta['recent_garage_1']) ){
			$return['recent_garage_1'] = $meta['recent_garage_1'];
		}

		if( !empty($meta['recent_size_1']) ){
			$return['recent_size_1'] = $meta['recent_size_1'];
		}

		if ( !empty($meta['recent_lot_1']) ) {
			$return['recent_lot_1'] = $meta['recent_lot_1'];
		}

		if( !empty($meta['recent_cta_text_1']) ){
			$return['recent_cta_text_1'] = $meta['recent_cta_text_1'];
		}

		if( !empty($meta['recent_cta_url_1']) ){
			$return['recent_cta_url_1'] = $meta['recent_cta_url_1'];
		}

		if( !empty($meta['recent_image_2']) ){
			$return['recent_image_2'] = $meta['recent_image_2'];
		}

		if( !empty($meta['recent_title_2']) ){
			$return['recent_title_2'] = $meta['recent_title_2'];
		}

		if ( !empty($meta['recent_price_2']) ) {
			$return['recent_price_2'] = $meta['recent_price_2'];
		}

		if( !empty($meta['recent_beds_2']) ){
			$return['recent_beds_2'] = $meta['recent_beds_2'];
		}

		if( !empty($meta['recent_baths_2']) ){
			$return['recent_baths_2'] = $meta['recent_baths_2'];
		}

		if( !empty($meta['recent_garage_2']) ){
			$return['recent_garage_2'] = $meta['recent_garage_2'];
		}

		if( !empty($meta['recent_size_2']) ){
			$return['recent_size_2'] = $meta['recent_size_2'];
		}

		if ( !empty($meta['recent_lot_2']) ) {
			$return['recent_lot_2'] = $meta['recent_lot_2'];
		}

		if( !empty($meta['recent_cta_text_2']) ){
			$return['recent_cta_text_2'] = $meta['recent_cta_text_2'];
		}

		if( !empty($meta['recent_cta_url_2']) ){
			$return['recent_cta_url_2'] = $meta['recent_cta_url_2'];
		}

		return $return;
	}

	/**
	 * Get the selected event pages
	 *
	 * @param $meta
	 *
	 * @return mixed
	 */
	function getShowroom( $meta ){

		$return = [];
		$return['showroom_box_1_title'] = $return['showroom_box_1_description']  = $return['showroom_box_1_cta_text']  = $return['showroom_box_1_cta_url'] =
		$return['showroom_box_2_image_1'] = $return['showroom_box_2_image_2'] = $return['showroom_box_3_image']  =
		$return['showroom_box_4_address'] = $return['showroom_box_4_email']  = $return['showroom_box_4_phone']  = $return['showroom_box_4_hinsdale_address'] = '';

		if( !empty($meta['showroom_box_1_title']) ){
			$return['showroom_box_1_title'] = $meta['showroom_box_1_title'];
		}

		if ( !empty($meta['showroom_box_1_description']) ) {
			$return['showroom_box_1_description'] = $meta['showroom_box_1_description'];
		}

		if( !empty($meta['showroom_box_1_cta_text']) ){
			$return['showroom_box_1_cta_text'] = $meta['showroom_box_1_cta_text'];
		}

		if ( !empty($meta['showroom_box_1_cta_url']) ) {
			$return['showroom_box_1_cta_url'] = $meta['showroom_box_1_cta_url'];
		}

		if( !empty($meta['showroom_box_2_image_1']) ){
			$return['showroom_box_2_image_1'] = $meta['showroom_box_2_image_1'];
		}

		if( !empty($meta['showroom_box_2_image_2']) ){
			$return['showroom_box_2_image_2'] = $meta['showroom_box_2_image_2'];
		}

		if( !empty($meta['showroom_box_3_image']) ){
			$return['showroom_box_3_image'] = $meta['showroom_box_3_image'];
		}

		if( !empty($meta['showroom_box_4_address']) ){
			$return['showroom_box_4_address'] = $meta['showroom_box_4_address'];
		}

		if ( !empty($meta['showroom_box_4_email']) ) {
			$return['showroom_box_4_email'] = $meta['showroom_box_4_email'];
		}

		if( !empty($meta['showroom_box_4_phone']) ){
			$return['showroom_box_4_phone'] = $meta['showroom_box_4_phone'];
		}

		if( !empty($meta['showroom_box_4_hinsdale_address']) ){
			$return['showroom_box_4_hinsdale_address'] = $meta['showroom_box_4_hinsdale_address'];
		}

		return $return;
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

				$image_markup = wp_get_attachment_image($image['banner_image']);

				// Use regex to extract the alt text from the image markup
				$alt_text = '';
				if (preg_match('/alt=["\']([^"\']+)["\']/', $image_markup, $matches)) {
					$alt_text = $matches[1];
				}

				$return[$k]['alt'] = $alt_text;
			}
		}
		return $return;
	}

	/*
	 * Get Banner Info
	 * */
	function getBannerInfo($meta){
		$return = [];

		$return['banner_text_left'] = $return['banner_text_right'] = $return['banner_form']  =
		$return['banner_mobile_button'] = $return['load_mobile_form'] = '';

		if( !empty($meta['banner_text_left']) ){
			$return['banner_text_left'] = $meta['banner_text_left'];
		}

		if( !empty($meta['banner_text_right']) ){
			$return['banner_text_right'] = $meta['banner_text_right'];
		}

		if( !empty($meta['banner_form']) ){
			$return['banner_form'] = $meta['banner_form'];
		}

		if( !empty($meta['banner_mobile_button'])){
			$return['banner_mobile_button'] = $meta['banner_mobile_button'];
		}

		if( !empty($meta['load_mobile_form']) ){
			$return['load_mobile_form'] = $meta['load_mobile_form'];
		}

		if( !empty($meta['home_banner_effect'])){
			$return['home_banner_effect'] = 'scrollx';
		}else{
			$return['home_banner_effect'] = 'fade';
		}

		return $return;
	}

	/*
	 * Get Advantage section
	 */
	function getAdvantage($meta){
		$return = [];

		$return['advantage_title'] = $return['advantage_description']  =
		$return['advantage_image_1']  = $return['advantage_title_1'] = $return['advantage_subtitle_1'] = $return['advantage_description_1'] = $return['advantage_link_text_1'] = $return['advantage_link_url_1'] =
		$return['advantage_image_2']  = $return['advantage_title_2'] = $return['advantage_subtitle_2'] = $return['advantage_description_2'] = $return['advantage_link_text_2'] = $return['advantage_link_url_2'] =
		$return['advantage_image_3']  = $return['advantage_title_3'] = $return['advantage_subtitle_3'] = $return['advantage_description_3'] = $return['advantage_link_text_3'] = $return['advantage_link_url_3'] = "";

		if( !empty($meta['advantage_title']) ){
			$return['advantage_title'] = $meta['advantage_title'];
		}

		if( !empty($meta['advantage_description']) ){
			$return['advantage_description'] = $meta['advantage_description'];
		}

		if( !empty($meta['advantage_image_1']) ){
			$return['advantage_image_1'] = wp_get_attachment_image_url( $meta['advantage_image_1'], 'large');
		}

		if( !empty($meta['advantage_title_1']) ){
			$return['advantage_title_1'] = $meta['advantage_title_1'];
		}

		if( !empty($meta['advantage_subtitle_1']) ){
			$return['advantage_subtitle_1'] = $meta['advantage_subtitle_1'];
		}

		if( !empty($meta['advantage_description_1']) ){
			$return['advantage_description_1'] = $meta['advantage_description_1'];
		}

		if( !empty($meta['advantage_link_text_1']) ){
			$return['advantage_link_text_1'] = $meta['advantage_link_text_1'];
		}

		if( !empty($meta['advantage_link_url_1']) ){
			$return['advantage_link_url_1'] = $meta['advantage_link_url_1'];
		}

		if( !empty($meta['advantage_image_2']) ){
			$return['advantage_image_2'] = wp_get_attachment_image_url($meta['advantage_image_2'], 'large');
		}

		if( !empty($meta['advantage_title_2']) ){
			$return['advantage_title_2'] = $meta['advantage_title_2'];
		}

		if( !empty($meta['advantage_subtitle_2']) ){
			$return['advantage_subtitle_2'] = $meta['advantage_subtitle_2'];
		}

		if( !empty($meta['advantage_description_2']) ){
			$return['advantage_description_2'] = $meta['advantage_description_2'];
		}

		if( !empty($meta['advantage_link_text_2']) ){
			$return['advantage_link_text_2'] = $meta['advantage_link_text_2'];
		}

		if( !empty($meta['advantage_link_url_2']) ){
			$return['advantage_link_url_2'] = $meta['advantage_link_url_2'];
		}

		if( !empty($meta['advantage_image_3']) ){
			$return['advantage_image_3'] = wp_get_attachment_image_url($meta['advantage_image_3'], 'large');
		}

		if( !empty($meta['advantage_title_3']) ){
			$return['advantage_title_3'] = $meta['advantage_title_3'];
		}

		if( !empty($meta['advantage_subtitle_3']) ){
			$return['advantage_subtitle_3'] = $meta['advantage_subtitle_3'];
		}

		if( !empty($meta['advantage_description_3']) ){
			$return['advantage_description_3'] = $meta['advantage_description_3'];
		}

		if( !empty($meta['advantage_link_text_3']) ){
			$return['advantage_link_text_3'] = $meta['advantage_link_text_3'];
		}

		if( !empty($meta['advantage_link_url_3']) ){
			$return['advantage_link_url_3'] = $meta['advantage_link_url_3'];
		}

		return $return;
	}

	/*
	 * Get Custom Homes section
	 */
	function getCustomHomes($meta){
		$return = [];
		$return['custom_homes_box_1_title'] = $return['custom_homes_box_1_description']  = $return['custom_homes_box_1_cta_text']  = $return['custom_homes_box_1_cta_url'] =
		$return['custom_homes_box_2_image'] =
		$return['custom_homes_box_3_image'] =
		$return['custom_homes_box_4_title'] = $return['custom_homes_box_4_description']  = $return['custom_homes_box_4_cta_text']  = $return['custom_homes_box_4_cta_url'] =
		$return['custom_homes_box_5_title'] = $return['custom_homes_box_5_description']  = $return['custom_homes_box_5_cta_text']  = $return['custom_homes_box_5_cta_url'] =
		$return['custom_homes_box_6_image']  = '';

		if( !empty($meta['custom_homes_box_1_title']) ){
			$return['custom_homes_box_1_title'] = $meta['custom_homes_box_1_title'];
		}

		if( !empty($meta['custom_homes_box_1_description']) ){
			$return['custom_homes_box_1_description'] = $meta['custom_homes_box_1_description'];
		}

		if( !empty($meta['custom_homes_box_1_cta_text']) ){
			$return['custom_homes_box_1_cta_text'] = $meta['custom_homes_box_1_cta_text'];
		}

		if( !empty($meta['custom_homes_box_1_cta_url']) ){
			$return['custom_homes_box_1_cta_url'] = $meta['custom_homes_box_1_cta_url'];
		}

		if( !empty($meta['custom_homes_box_2_image']) ){
			$return['custom_homes_box_2_image'] = $meta['custom_homes_box_2_image'];
		}

		if( !empty($meta['custom_homes_box_3_image']) ){
			$return['custom_homes_box_3_image'] = $meta['custom_homes_box_3_image'];
		}


		if( !empty($meta['custom_homes_box_4_title']) ){
			$return['custom_homes_box_4_title'] = $meta['custom_homes_box_4_title'];
		}

		if( !empty($meta['custom_homes_box_4_description']) ){
			$return['custom_homes_box_4_description'] = $meta['custom_homes_box_4_description'];
		}

		if( !empty($meta['custom_homes_box_4_cta_text']) ){
			$return['custom_homes_box_4_cta_text'] = $meta['custom_homes_box_4_cta_text'];
		}

		if( !empty($meta['custom_homes_box_4_cta_url']) ){
			$return['custom_homes_box_4_cta_url'] = $meta['custom_homes_box_4_cta_url'];
		}

		if( !empty($meta['custom_homes_box_5_title']) ){
			$return['custom_homes_box_5_title'] = $meta['custom_homes_box_5_title'];
		}

		if( !empty($meta['custom_homes_box_5_description']) ){
			$return['custom_homes_box_5_description'] = $meta['custom_homes_box_5_description'];
		}

		if( !empty($meta['custom_homes_box_5_cta_text']) ){
			$return['custom_homes_box_5_cta_text'] = $meta['custom_homes_box_5_cta_text'];
		}

		if( !empty($meta['custom_homes_box_5_cta_url']) ){
			$return['custom_homes_box_5_cta_url'] = $meta['custom_homes_box_5_cta_url'];
		}

		if( !empty($meta['custom_homes_box_6_image']) ){
			$return['custom_homes_box_6_image'] = $meta['custom_homes_box_6_image'];
		}

		return $return;


	}

}

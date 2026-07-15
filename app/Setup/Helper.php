<?php

namespace Airoom\Setup;

use Airoom\Airoom\Traits\FileLocate;

// Exit is file is accessed directly
if (!defined('ABSPATH')) {
    exit();
}

class Helper
{

    use FileLocate;

    /**
     *
     * Holds the single instance of this class
     *
     * @var
     * @since 3.0.0
     */
    static public $_instance = null;

    /**
     * Array of saved theme data
     *
     * @var array
     */
    private $_saved = [];


    /**
     * Helper constructor.
     *
     * @param $saved
     */
    protected function __construct($saved)
    {

        $this->_saved = $saved;

        //Admin Scripts
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
        //add_action('admin_enqueue_scripts', [$this, 'enqueue_timing']);


        // Enable media loader
        if( is_admin() && ! empty ( $_SERVER['PHP_SELF'] ) && 'upload.php' !== basename( $_SERVER['PHP_SELF'] )){
            add_action('admin_enqueue_scripts', [$this, 'medialoader'] );
        }


        //Start Enqueue
        add_action('wp', [$this, 'enqueue']);

        //Injection points
	    add_action('airoom_before_head', [$this, 'gtm_header']);
		add_action('airoom_after_body', [$this, 'gtm_body']);

        //Adds admin styles to the header
        add_action('wp_head', [$this, 'wp_head_css_js']);

        //Adds admin js to the footer
        //add_action('wp_footer', [$this, 'wp_footer_js'], 30);

        //Body class page class additions
        add_filter('body_class', [$this, 'body_class']);


        //Theme Support
        add_theme_support('post-thumbnails');
        add_theme_support('automatic-feed-links');
        add_theme_support('html5', ['comment-list', 'comment-form', 'search-form', 'gallery', 'caption']);
        add_theme_support('title-tag');


	    // Register navigations
	    // Register Navigation Menus
	    add_action( 'init', [$this, 'register_navigations'] );


	    // Allow webp
	    add_filter( 'mime_types', [$this,'webp_upload_mimes' ]);
		// Allow svg
	    add_filter('mime_types', [$this,'svg_upload_mimes']);

	    add_filter('file_is_displayable_image', [$this,'webp_is_displayable'], 10, 2);

	    //Used to get utm codes for form
	    add_action( 'init', [$this, 'get_airoom_utm_values'] );

	    //Used to get utm_source_platform formly utm_chat for form
	    add_action( 'init', [$this, 'get_airoom_utm_source_platform'] );

	    // Hook into the 'wpforms_process_filter' action to process the dynamic field.
	    add_filter('wpforms_process_filter', [$this, 'process_utm_fields'], 10, 2);
    }

    /**
     * @param $saved
     *
     * @return null|Helper
     */
    static public function get_instance($saved): ?Helper
    {

        if (!self::$_instance instanceof self) {

            self::$_instance = new self($saved);

        }

        return self::$_instance;

    }

    /**
     *
     * Enqueue all of the admin scripts and styles for site control
     *
     */
    public function admin_assets()
    {
        global $asset_builder;

        wp_enqueue_style('admin-airoom-css', AIROOM_URI . '/dist/css/' . $this->file_locate('css', 'admin'), [], null, 'all');

        $asset_builder->build('admin');

        wp_add_inline_script('admin-airoom', "var adminjsvars = " . json_encode(array(
                    'path' => AIROOM_URI,
                    'ajax' => admin_url('admin-ajax.php')
                )
            ), 'before');
    }

    /**
     *
     * Enqueue all of the necessary scripts and stylesheets for the front facing site
     *
     */
    public function theme_assets()
    {
        global $asset_builder;

        wp_enqueue_style('main', AIROOM_URI . '/dist' . $this->file_locate_cache_buster_css('css', 'main'), [], null, 'all');

	    // Register the Google Maps script for later use
	    wp_register_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?key=AIzaSyClxFqG7T13A-ZyT49h_FxmeoikHBqOxjo', [] , '1.0.0', true );

        // Enqueue main script
        $asset_builder->build('main', true, false, false);

    }// End of coreJsfiles

    /**
     *
     * Enqueue FrontEnd styles
     *
     */
    public function enqueue()
    {
        global $post;

        //Theme front assets
        add_action('wp_enqueue_scripts', array($this, 'theme_assets'), 999);

        add_action('wp_enqueue_scripts', array($this, 'themeFont'));
    }

	/**
	 * medialoader - Initiates the media uploader if it hasn't been already.
	 *
	 *
	 * @since 1.0.0
	 *
	 */
	public function medialoader(){

		wp_enqueue_media();

	}

	/**
	 * GTM Head Script
	 *
	 *
	 * @since 1.5.0
	 *
	 */
	public function gtm_header(){

		if(!empty($this->_saved['ga_code'])){

			echo stripslashes($this->_saved['ga_code']);

		}

		if(!empty($this->_saved['ga_tag_head'])){

			echo stripslashes($this->_saved['ga_tag_head']);

		}
	}

	/**
	 * GTM Body Script
	 *
	 *
	 * @since 1.5.0
	 *
	 */
	public function gtm_body(){

		if(!empty($this->_saved['ga_tag_body'])){

			echo stripslashes($this->_saved['ga_tag_body']);

		}
	}


	/**
	 * themeFont - Enqueues the fonts for the theme
	 *
	 *
	 * @since 1.3.0
	 *
	 */
	public function themeFont(){

		if(!empty($this->_saved)){
			foreach($this->_saved as $key => $value){

				if( isset( $value['font'] ) ){

					$f = explode(':', $value['font']);
					if($f[0] == 'default'){
						continue;
					}

					$font = str_replace(' ', '+', $f[1]);

					if(isset($value['weight']) && !empty($value['weight'])){

						$font .= ':'.$value['weight'];

					}

					$find = ["/(?:^|\W)100(?:$|\W)/", "/(?:^|\W)100italic(?:$|\W)b/", "/(?:^|\W)200(?:$|\W)b/", "/(?:^|\W)200italic(?:$|\W)b/", "/(?:^|\W)300(?:$|\W)b/", "/(?:^|\W)300italic(?:$|\W)b/", "/(?:^|\W)regular(?:$|\W)b/", "/(?:^|\W)italic(?:$|\W)b/", "/(?:^|\W)500(?:$|\W)b/", "/(?:^|\W)500italic(?:$|\W)b/", "/(?:^|\W)600(?:$|\W)b/", "/(?:^|\W)600italic(?:$|\W)b/", "/(?:^|\W)700(?:$|\W)b/", "/(?:^|\W)700italic(?:$|\W)b/", "/(?:^|\W)800(?:$|\W)b/", "/(?:^|\W)800italic(?:$|\W)b/", "/(?:^|\W)900(?:$|\W)b/", "/(?:^|\W)900italic(?:$|\W)b/"];
					$replace = ['100', '100i', '200', '200i', '300', '300i', '400', '400i', '500', '500i', '600', '600i','700', '700i', '800', '800i', '900', '900i'];

					$font = preg_replace($find, $replace, $font);

					wp_enqueue_style(str_replace(' ', '_', stripslashes($f[1])), 'https://fonts.googleapis.com/css?family='.$font, false);

				}
			}
		}
	}

	/*Register navigations menues*/
	function register_navigations(){

		// Register Navigation Menus
		$locations = array(
			'top-header' => __( 'Top Header Menu', 'airoom' ),
            'top-header-right' => __( 'Top Header Right Menu', 'airoom' ),
            'mobile-navigation' => __( 'Mobile Navigation Menu', 'airoom' ),
			'footer-nav-left' => __( 'Footer Menu Left', 'airoom' ),
            'footer-nav-right' => __( 'Footer Menu Right', 'airoom' ),
			'bottom-nav-upper' => __( 'Bottom Menu 1', 'airoom' ),
            'bottom-nav' => __( 'Bottom Menu 2', 'airoom' ),
		);
		register_nav_menus( $locations );


	}

	//Add webp support
	function webp_upload_mimes( $existing_mimes ) {
		// add webp to the list of mime types
		$existing_mimes['webp'] = 'image/webp';
		// return the array back to the function with our added mime type
		return $existing_mimes;
	}

	//Add svg support
	function svg_upload_mimes( $existing_mimes ) {
		// add svg to the list of mime types
		$existing_mimes['svg'] = 'image/svg+xml';
		// return the array back to the function with our added mime type
		return $existing_mimes;
	}

	//** * Enable preview / thumbnail for webp image files.*/
	function webp_is_displayable($result, $path) {
		if ($result === false) {
			$displayable_image_types = array( IMAGETYPE_WEBP );
			$info = @getimagesize( $path );
			if (empty($info)) {
				$result = false;
			} elseif (!in_array($info[2], $displayable_image_types)) {
				$result = false;
			} else {
				$result = true;
			}
		}
		return $result;
	}


	/**
	 * Admin head inclusion
	 *
	 *
	 * @since 1.5.0
	 *
	 */

	public function wp_head_css_js(){
		echo airoom_print_css($this->_saved);

		if(!empty($this->_saved['head_script'])){

			echo stripslashes($this->_saved['head_script']);

		}
	}

	/**
	 * @param $classes
	 *
	 * @return array
	 */
	public function body_class( $classes ){
		global $post;

		if(isset($post) && !empty($post)){

			$classes[] = $post->post_name;

		}

		if(!empty($this->_saved['michael_bennett'])){

			$classes[] = 'michael_bennett';

		}

		return $classes;
	}


	// Session
	public function get_airoom_utm_values() {
		if(isset($_GET['utm_source']) ||
		   isset($_GET['utm_medium']) ||
		   isset($_GET['utm_campaign']) ||
		   isset($_GET['utm_content']) ||
		   isset($_GET['utm_id']) ||
		   isset($_GET['utm_term']) ||
		   isset($_GET['campid'])) {

			if (!session_id()) {
				session_start();
			}
			global $airoom_utms;

			if (!$airoom_utms) {

				$airoom_utms = json_encode((object) array(
					'utm_source' => ($_GET['utm_source'] ?? ''),
					"utm_medium" => ($_GET['utm_medium'] ?? ''),
					"utm_campaign" => ($_GET['utm_campaign'] ?? ''),
					"utm_content" => ($_GET['utm_content'] ?? ''),
					"utm_id" => ($_GET['utm_id'] ?? ''),
					"utm_term" => ($_GET['utm_term'] ?? '')
				));


			}

			// Enqueue the JavaScript file and pass the variable value as a localized parameter
			wp_enqueue_script('airoom-utm-sessions-script', get_template_directory_uri() . '/assets/js/main/globals/airoom-utm-sessions.js');
			wp_localize_script('airoom-utm-sessions-script', 'airoomUTM', array('airoom_utms' => $airoom_utms));

		}

	}

	// utm_source_platform session formly Utm chat session
	public function get_airoom_utm_source_platform() {
		if(isset($_GET['utm_source_platform'])){

			if (!session_id()) {
				session_start();
			}
			global $airoom_utm_source_platform;

			if (!$airoom_utm_source_platform) {

				$airoom_utm_source_platform = json_encode((object) array(
					'utm_source_platform' => ($_GET['utm_source_platform'] ?? '')
				));

			}

			// Enqueue the JavaScript file and pass the variable value as a localized parameter
			wp_enqueue_script('airoom-utm-source-platform-script', get_template_directory_uri() . '/assets/js/main/globals/airoom-utm-source-platform-session.js');
			wp_localize_script('airoom-utm-source-platform-script', 'airoomUTMSourcePlatform', array('airoom_utm_source_platform' => $airoom_utm_source_platform));

		}

	}



	function process_utm_fields($fields, $form_data) {

		$utmArray = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_id', 'utm_term', 'utm_source_platform'];

		for($i = 0; $i < sizeof($utmArray); $i++) {
			// Check if the dynamic field exists in the form submission.
			if ( isset( $_POST[$utmArray[$i]] ) ) {
				// Get the value of the dynamic field.
				$dynamic_value = sanitize_text_field( $_POST[$utmArray[$i]] );

				// You can now process or modify the $dynamic_value as needed.
				// For example, you can add it to the $fields array to include it in the form entry.

				// Example: Adding the dynamic field to $fields.
				$fields[$utmArray[$i]] = array(
					'id'    => $utmArray[$i],
					'name'  => $utmArray[$i],
					'type'  => 'hidden',
					'value' => $dynamic_value,
				);
			}
		}

		return $fields;
	}


}

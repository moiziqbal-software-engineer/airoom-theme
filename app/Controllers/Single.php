<?php


namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;
use Airoom\Helpers\Util;


class Single extends Controller implements ControllerInterface {

	/**
	 * Holds the post types that should be redirected back to their archive page
	 *
	 * @var string
	 */
	private $_redirect_posttypes = [
		'featured_experts',
		'leadership',
		'media_coverage'
	];

	/**
	 * Single construct method
	 */
	public function __construct()
	{
		parent::__construct();

		global $post;

		//Catch comment submissions
		$this->commentSubmission();

		//Check is the single page should be reached for this post type
		if(isset($post->post_type) && in_array($post->post_type, $this->_redirect_posttypes)){
			wp_redirect(home_url($post->post_type));
		}
	}

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view(): string
	{
		global $post;

		// Load material icons
		Util::includeMaterialIcons();

		//Get tags
		$tags = wp_get_post_tags( $post->ID );

		return $this->render( $this->determineView(), [
			'meta' => get_post_meta( $post->ID, 'airoom', true),
			'related' => $this->relatedPosts( $tags ),
			'tags' => $this->getTagsLinks( $tags ),
			'author' => $post->post_author
		]);
	}

	/**
	 * Checks for the submission of a new comment
	 *
	 * @return void
	 */
	private function commentSubmission (): void
	{
		//Exist method if not a post
		if ( $this->request->method() !== 'POST' ) return;

		// Get all posted data
		$data = $this->request->all();

		// Verify that the nonce is valid
		if ( ! wp_verify_nonce($data['nonce'], env('AIROOM_NONCE')) ) {
			Util::redirect( $_SERVER['HTTP_REFERER'], [
				'There was an issue saving the comment. Please try again!'
			]);

			return;
		}

		// Add additional data if necessary
		//$data = Comments::addDataBasedOnUser( $data );

		// Validates the comment
		/*if ( ( $result = $this->commentValidate( $data) ) === false || ! empty( $data['first_name']) || ! empty( $data['last_name'] || Util::checkIfUrlExists( $data['comment'])) ) {
			Util::redirect( $_SERVER['HTTP_REFERER'], ( $result ? [] : $result) );
			return;
		}*/

		// Check for recaptcha for if the post is valid or not
		/*if ( isset($data['g-recaptcha-response']) && ($result  = (new Recaptcha())->validateRecaptcha( $data['g-recaptcha-response'])) === false ) {
			Util::redirect( $_SERVER['HTTP_REFERER'], [ $result ] );
			return;
		}*/

		//Try saving the data
		/*try {
			$comment = Comments::saveComment( $data );

			// Set the cookie for remembering the users data
			$user = wp_get_current_user();
			$cookies_consent = ( isset( $_COOKIE['CookieLawInfoConsent'] ) && isset( $data['wp-comment-cookies-consent'] ) );
			do_action( 'set_comment_cookies', $comment, $user, $cookies_consent );

			Util::redirect( $_SERVER['HTTP_REFERER'] . '#comment-' . $comment->comment_ID );
		} catch ( \Exception $e) {
			Util::redirect( $_SERVER['HTTP_REFERER'], [ $e->getMessage() ] );
		}*/
	}

	/**
	 * Validates the users comment
	 *
	 * @param $data
	 *
	 * @return array|bool
	 */
	private function commentValidate ( $data )
	{
		// Validate values
		$validate = Util::validate(
			[
				'email' => 'email',
				'comment' => 'not_blank',
				'author' => 'not_blank'
			],
			[
				'email' => [
					'email' => 'You have provided an invalid email address',
					'empty' => 'Email is required'
				],
				'comment' => [
					'empty' => 'A comment is required.'
				],
				'author' => [
					'empty' => 'Please enter an author'
				]
			]
		);

		// Make sure that the values are valid
		if ( ! $validate->validate( $data) ) {
			return true;
		}

		return $validate->getErrors();
	}

	/**
	 * Returns the ids of all found tags for the post.
	 *
	 * @param $tags
	 *
	 * @return array
	 */
	private function getTagsIDs ( $tags ): array
	{
		return collect($tags)->map( function ( $t ) {
			return $t->term_id;
		})->all();
	}

	/**
	 * Gets the links for all the found terms.
	 *
	 * @param $tags
	 *
	 * @return array
	 */
	private function getTagsLinks ( $tags ): array
	{
		return collect($tags)->mapWithKeys( function ( $t ) {
			$link = get_term_link( $t->term_id );
			return [ $link => $t->name ];
		})->all();
	}

	/**
	 * Gets related posts
	 *
	 * @param $tags
	 *
	 * @return \WP_Query
	 */
	private function relatedPosts ( $tags ): \WP_Query
	{
		global $post;

		$args = [
			'tag__in' => $this->getTagsIDs( $tags ),
			'post__not_in' => [ $post->ID ],
			'posts_per_page' => 3,
			'caller_get_posts' => 1
		];

		return new \WP_Query( $args );
	}

	/**
	 * Gets the correct template to be used
	 *
	 * @return string
	 */
	private function determineView(): string
    {
        global $post;
    
        if ( get_post_type($post) === 'cities' OR get_post_type($post) === 'city' ) {
            return 'single-cities';
        }
    
        $meta = get_post_meta($post->ID, 'airoom', true);
    
        if (
            isset($meta['template']) &&
            ! empty($meta['template']) &&
            $meta['template'] !== 'default'
        ) {
            return $meta['template'];
        }
    
        return 'single';
    }
}

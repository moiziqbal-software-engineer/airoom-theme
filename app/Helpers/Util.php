<?php

namespace Airoom\Helpers;

use Symfony\Component\Validator\Validation;


/**
 * Contains methods that can be used through-out the theme
 *
 * These methods are generally needed as a utility to enhance the
 * functionality of the base theme.
 *
 * @author francis@cognistx.com
 */
class Util {

	/**
	 * Get the post templates available
	 *
	 * @return array
	 */
	public static function postTemplates (): array
	{
		$templates = glob(AIROOM_DIR . '/views/post-templates/*');

		return collect($templates)->mapWithKeys( function ( $file ) {
			$contents = file_get_contents($file);
			preg_match( '|Template Name:(.*)$|mi', $contents, $name );
			preg_match('/\/post-templates\/([-a-zA-Z0-9]+)/', $file, $match);

			return [ 'post-templates.' . $match[1] => trim($name[1])];
		})->all();
	}

	/**
	 * Includes the material icons for pages that have the share button
	 *
	 * @return void
	 */
	public static function includeMaterialIcons (): void
	{
		add_action( 'airoom_before_head', function () {
			echo '<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">';
		} );
	}


	/**
	 * Handle validation
	 *
	 * @param array $validations
	 * @param array $messages
	 *
	 * @return Validator
	 */
	public static function validate ( array $validations, array $messages ): Validator
	{
		$validator = new Validator();
		$validator->setMessages($messages);
		$validator->setRules($validations);
		return $validator;
	}

	/**
	 * Checks if a url exists in the string
	 *
	 * @param string $text
	 *
	 * @return false|int|null
	 */
	public static function checkIfUrlExists ( string $text )
	{
		return preg_match_all('/(?:(?:https?|ftp|file):\/\/|www\.|ftp\.)(?:\([-A-Z0-9+&@#\/%=~_|$?!:,.]*\)|[-A-Z0-9+&@#\/%=~_|$?!:,.])*(?:\([-A-Z0-9+&@#\/%=~_|$?!:,.]*\)|[A-Z0-9+&@#\/%=~_|$])/im', $text);
	}

	/**
	 * Redirects with values
	 *
	 * @param $location
	 * @param $data
	 *
	 * @return void
	 */
	public static function redirect ( $location, $data = [] ) : void
	{
		if ( $data ) {
			session_start();
			$_SESSION['airoom_errors'] = json_encode( $data );
		}

		header('Location: ' . $location);
	}
}

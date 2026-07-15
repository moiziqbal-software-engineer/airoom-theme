<?php
namespace Airoom\Airoom;

class Airoom{
	/**
	 * Holds single instance of Airoom class
	 *
	 * @var null
	 */
	private static $_instance = null;



	public function __construct() {

	}

	/**
	 * Initiate only one instance of class
	 *
	 * @return Airoom|null
	 */
	public static function init(){
		if( ! self::$_instance instanceof self){
			self::$_instance = new self();
		}

		return self::$_instance;
	}
}

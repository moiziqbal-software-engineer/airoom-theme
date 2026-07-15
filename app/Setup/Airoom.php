<?php

namespace Airoom\Setup;

use Airoom\Helpers\AssetBuilder;
use Illuminate\Database\Capsule\Manager as Capsule;

// Exit is file is accessed directly
if (!defined('ABSPATH')) {
    exit();
}

/**
 * Class Airoom
 * @package Airoom
 *
 * The core class that controls the overall functionality of the airoom framework.
 *
 */
class Airoom
{

    /**
     * Holds an instance of this class
     *
     * @var null
     */
    private static $_instance = null;

    /**
     * Holds the eloquent connection
     *
     * @var null
     */
    private $_connection = null;

    /**
     * Saved theme data
     *
     * @var array
     */
    private $_saved = [];

    /**
     * Airoom constructor.
     */
    protected function __construct()
    {

        $this->_saved = get_option($_ENV['THEME_VARIABLE']);

	    //Boot Eloquent
	    $this->startORM();

        //Load assets for queuing
        $GLOBALS['asset_builder'] = AssetBuilder::load();

        //Gather configuration files
        Config::init();

        //Start filtering for the theme
        Filtering::start();

        //Start Airoom
        \Airoom\Airoom\Airoom::init();

        //Start admin menu
        AdminDashboard::start( $this->_saved );

        //Start helper object for enqueuing files.
        Helper::get_instance($this->_saved);

        //Get instance of the ajax class
        Ajax::getInstance($this->_saved);


        //Start layout controls
        //new Layout( $this->_saved );

        //Start shortcodes
        //Shortcodes::start();

    }

    /**
     * Autoloads all files within listed directories
     */
    public function autoIncludeFile()
    {
        $includes = Config::get('autoloads');
        new Loader($includes);
    }

    /**
     * Set global variables need for the theme.
     */
    public function establishGlobals()
    {
        $homepage = get_option('page_on_front');
        $blogpage = get_option('page_for_posts');

	    $GLOBALS['airoom_opt'] = $this->_saved;
	    $GLOBALS['homepage'] = $homepage;
        $GLOBALS['blogpage'] = $blogpage;

        $GLOBALS['metabox'] = MetaBox::getInstance($homepage, $blogpage);

    }

    /**
     * Starts the necessary objects to run the theme
     *
     * @return Airoom|null
     */
    public static function startTheme()
    {
        //Check for required variables before starting the theme
        self::checkRequireGlobals();

        if (!self::$_instance instanceof self) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }


    /**
     * Checks for require environment variables.
     *
     * @throws \Exception
     */
    private static function checkRequireGlobals()
    {
        if (!isset($_ENV['AIROOM_NONCE'])) {
            throw new \Exception('You must have AIROOM_NONCE variable set in your .env file.');
        }
    }

	/**
	 * Initiates the Eloquent ORM
	 */
	private function startORM(){
		$capsule = new Capsule;

		$capsule->addConnection([
			'driver'    => 'mysql',
			'host'      => DB_HOST,
			'database'  => DB_NAME,
			'username'  => DB_USER,
			'password'  => DB_PASSWORD,
			'port' => '3306',
			'charset'   => 'utf8',
			'collation' => 'utf8_unicode_ci',
			'prefix'    => '',
		]);

		$capsule->setAsGlobal();
		$capsule->bootEloquent();

		$this->_connection = $capsule->getConnection();
	}

}

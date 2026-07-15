<?php
/**
 * Warning do not remove this line unless you know what you are doing.
 *
 * The below code initiates the theme and all its components
 */

use \Dotenv\Dotenv;

// Exit script if accessed directly:
if (!defined('ABSPATH')) {
    exit('Permission Denied');
}

//Establish theme constants:
define('AIROOM_URI', get_template_directory_uri());
define('AIROOM_DIR', get_template_directory());

//Bring in the vendor autoloader
require_once(__DIR__ . "/../vendor/autoload.php");

//Load environment file
$env = Dotenv::createImmutable(AIROOM_DIR . '/../');
$env->load();

$airoom = \Airoom\Setup\Airoom::startTheme();
$airoom->establishGlobals();

if (!defined('WP_CLI') || !WP_CLI) {
    $airoom->autoIncludeFile();
}

// register_sidebar( array(
// 	'name' => 'Mobile Navigation',
// 	'id' => 'mobile_navigation',
// 	'description' => 'Mobile Navigation',
// 	'before_widget' => '',
// 	'after_widget' => '',
// 	'before_title' => '',
// 	'after_title' => '',
// ));

// register_sidebar( array(
// 	'name' => 'Footer Navigation',
// 	'id' => 'footer_navigation',
// 	'description' => 'Footer Menu',
// 	'before_widget' => '',
// 	'after_widget' => '',
// 	'before_title' => '',
// 	'after_title' => '',
// ));

// register_sidebar( array(
// 	'name' => 'Bottom Navigation',
// 	'id' => 'bottom_navigation',
// 	'description' => 'Privacy & Terms Links',
// 	'before_widget' => '',
// 	'after_widget' => '',
// 	'before_title' => '',
// 	'after_title' => '',
// ));


<?php

namespace Airoom\Setup;


/**
 * Class Filtering
 *
 * Handles filtering the template request to funnel through the correct
 * controller. The controllers manage inserting the needed data into
 * each template file.
 *
 * @package Airoom\Setup
 */
class Filtering
{

    /**
     * Holds the types of posts to filter through.
     *
     * @var array|mixed|null
     */
    private $_types = [];

    /**
     * Holds custom post types if they were created through the admin page.
     *
     * @var array
     */
    private array $_custom = [];

    /**
     * Filtering constructor.
     */
    private function __construct()
    {
        $this->_types = Config::get('types');

        $this->getCustom();
        $this->prepare();
    }

    /**
     * Builds an array of custom post types
     */
    private function getCustom(): void
    {
        global $wpdb;

        //Check if custom post types are enabled
        $types = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}airoom_types");

        //Loop through results and set them to the custom array
        foreach ($types as $data) {
            $post_data = unserialize($data->type_data);
            array_push($this->_custom, $post_data['key']);
        }
    }

    /**
     * Starts the filtering process
     */
    public static function start(): void
    {
        new self();
    }

    /**
     * Create filters for each post type from the types configuration file.
     */
    private function prepare(): void
    {
        //$types = array_merge($this->_custom, $this->_types);
        $types = $this->_types;
        //$types = [];
        collect($types)->map(function ($type) {
            add_filter("{$type}_template", [$this, 'template_filtering'], 3, 10);
        });
    }

    /**
     * Determines if the template should be passed through a Controller or just passed the general template file.
     *
     * @param $template
     * @param $type
     *
     * @param $templates
     *
     * @return string
     * @todo Add functionality for a default Controller in order to add universal templating extend support
     *
     */
    public function template_filtering($template, $type, $templates): string
    {
        global $post;
        $include = '';

        // Add additional catch for templates assigned to the home page.
        if (is_front_page()) {
            $post_template = get_post_meta($post->ID, '_wp_page_template', true);
            if ($post_template) array_unshift($templates, $post_template);
        }

        //Loop through all of the template options
        foreach ($templates as $file) {

            //Determine if a template has been found already
            if (empty($include)) {

                //Remove items from the template file to locate class
                $temp = $this->classFormat($file);

                $class = '\\Airoom\\Controllers\\' . $temp;
                if (class_exists($class)) {

                    $control = new $class();
                    if (method_exists($control, 'view')) {
                        echo $control->view();

                        return get_stylesheet_directory() . '/index.php';
                    } else {
                        return $this->templates($template, $file);
                    }
                } else {
                    $include = $this->templates($template, $file);
                }
            } else {
                break;
            }
        }

        return $include;
    }

    /**
     * Returns the template file need for the page view
     *
     * @param $default
     * @param $template
     *
     * @return string
     */
    private function templates($default, $template): string
    {
        $file = AIROOM_DIR . '/views/' . $template;

        if (file_exists($file)) {
            return $file;
        }

        if (!strpos($default, 'view') && strpos($default, 'index')) {
            $path = substr($default, 0, strpos($default, 'index'));
            $default = $path . 'views/index.php';
        }

        return $default;
    }

    /**
     * Formats the classname to be properly found
     *
     * @param $file
     *
     * @return string
     */
    private function classFormat($file): string
    {
        $temp = $file;
        if (preg_match('/page-templates/', $temp)) {
            $temp = str_replace(['page-templates/', 'template-'], '', $temp);
        }

        $temp = str_replace(['.php', '_'], ['', '-'], $temp);
        $temp = explode('-', $temp);
        $temp = array_map(function ($i) {
            return ucfirst($i);
        }, $temp);

        return implode('', $temp);
    }
}

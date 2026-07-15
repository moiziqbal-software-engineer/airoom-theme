<?php

namespace Airoom\Setup;

if (!defined('ABSPATH')) {
    exit('Permission Denied');
};

if (!class_exists('MetaBox')) {

    /**
     * Class Metabox
     * @package Airoom
     */
    class MetaBox
    {
        /**
         * @var array
         */
        private $config = [];

        /**
         * @var null
         */
        private static $instance = null;

        /**
         * @var mixed|void
         */
        private $_front_page;

        /**
         * @var bool|mixed|void
         */
        private $_blog_page;

        /**
         * Metabox constructor.
         *
         * @param $homepage
         * @param $blogpage
         */
        private function __construct($homepage, $blogpage)
        {

            $this->_front_page = $homepage;
            $this->_blog_page = $blogpage;

            add_action('add_meta_boxes', array($this, 'create_meta_boxes'));
            add_action('save_post', array($this, 'save_meta_boxes'));
        }

        /**
         * @param $homepage
         * @param $blogpage
         *
         * @return object
         */
        public static function getInstance($homepage, $blogpage)
        {
            if (!static::$instance instanceof self) {
                static::$instance = new self($homepage, $blogpage);
            }

            return static::$instance;
        }


        /**
         * Loads autoload meta boxes
         */
        public function create_meta_boxes()
        {
            global $post;


            if (function_exists('add_meta_box')) {
                foreach ($this->config as $key => $value) {
                    if ($value['config']['autoload']) {

                        if (isset($value['config']['only'])) {
                            switch ($value['config']['only']) {
                                case 'front':

                                    if ($post->ID != $this->_front_page) {
                                        continue 2;
                                    }

                                    break;
                                case 'template':

                                    $template = get_post_meta($post->ID, '_wp_page_template', true);

                                    if ($template != 'page-templates/' . $value['config']['template'] . '.php') {
                                        continue 2;
                                    }

                                    break;
                            }
                        }

                        if (isset($value['config']['not'])) {
                            $ignore = is_array($value['config']['not']) ? $value['config']['not'] : [$value['config']['not']];
                            foreach ($ignore as $hide) {
                                switch ($hide) {
                                    case 'front':

                                        if ($post->ID == $this->_front_page) {
                                            continue 3;
                                        }

                                        break;
                                    case 'blog':

                                        if ($post->ID == $this->_blog_page) {
                                            continue 3;
                                        }

                                        break;
                                    case 'template':

                                        $template = get_post_meta($post->ID, '_wp_page_template', true);

                                        if (is_array($value['config']['template'])) {
                                            $ignore_templates = array_map(function ($e) {
                                                return 'page-templates/' . $e . '.php';
                                            }, $value['config']['template']);
                                        } else {
                                            $ignore_templates = ['page-templates/' . $value['config']['template'] . '.php'];
                                        }

                                        if (in_array($template, $ignore_templates)) {
                                            continue 3;
                                        }

                                        break;
                                }
                            }
                        }

                        add_meta_box($value['config']['id'], $value['config']['title'], [
                            $this,
                            'render_box'
                        ], $value['config']['pages'], $value['config']['context'], $value['config']['priority'], $key);
                    }
                }
            }
        }


        /**
         * Save meta box data
         *
         * @param $post_id
         *
         * @return mixed
         */
        function save_meta_boxes($post_id)
        {

            if (!isset($_POST['airoom_data_control'])) {
                return $post_id;
            }

            $control = $_POST['airoom_data_control'];

            foreach ($control as $c) {
                if (!isset($_POST[$this->config[$c]['config']['id'] . '_noncename'])) {
                    return $post_id;
                }

                if (!wp_verify_nonce($_POST[$this->config[$c]['config']['id'] . '_noncename'], env('AIROOM_NONCE'))) {
                    return $post_id;
                }
            }

            if ('page' == $_POST['post_type']) {
                if (!current_user_can('edit_post', $post_id)) {
                    return $post_id;
                }
            }

            if (wp_doing_ajax()) {
                return $post_id;
            }

            $data = [];
            foreach ($control as $c) {
                foreach ($this->config[$c]['options'] as $key) {
                    foreach ($key['options'] as $option) {
                        if (isset($option['id']) && !empty($option['id'])) {

                            $value = isset($_POST[$option['id']]) ? $_POST[$option['id']] : '';
                            $data[$option['id']] = $value;

                        }
                    }
                }
            }

            if (!empty($data)) {
                update_post_meta($post_id, 'airoom', $data);
            } else {
                delete_post_meta($post_id, 'airoom');
            }
        }

        /**
         *
         * Gernerates the metabox display
         *
         * @param $post
         * @param $key
         */
        function render_box($post, $meta)
        {

            $saved = get_post_meta($post->ID, 'airoom', true);

            echo '<div class="ant-row airoom-metabox">';

            if ($this->config[$meta['args']]['config']['context'] !== 'side') {
                echo '<div id="meta-nav" class="ant-col-md-4">';
                echo '<ul>';

                foreach ($this->config[$meta['args']]['options'] as $key => $option) {
                    $active_class = ($key === 0) ? 'class="airoomactive"' : '';

                    echo "<li><a href=\"#\" data-content=\"#" . str_replace(' ', '_', $option['name']) . "\" $active_class>" . ucwords($option['name']) . "</a></li>";

                }
                echo '</ul>';
                echo '</div>';
            }

            $class = $this->config[$meta['args']]['config']['context'] === 'side' ? 'meta-content-side col-12' : 'normal ant-col-md-20';

            echo "<div class=\"meta-content $class\">";

            foreach ($this->config[$meta['args']]['options'] as $k => $key) {
                echo "<div class=\"menu_section" . ($this->config[$meta['args']]['config']['context'] === 'side' ? ' side' : '') . ($k == 0 ? ' active' : '') . " \" id=\"" . str_replace(' ', '_', $key['name']) . "\">";

                foreach ($key['options'] as $option) {

                    $obj = '\\Airoom\\Setup\\Menu\\' . ucfirst($option['type']) . '\\' . ucfirst($option['type']);

                    if (class_exists($obj)) {
                        echo new $obj($option, $saved);
                    }
                }
                echo '</div>';
            }
            echo '</div>';
            echo '<input type="hidden" name="' . $this->config[$meta['args']]['config']['id'] . '_noncename" id="' . $this->config[$meta['args']]['config']['id'] . '_noncename" value="' . wp_create_nonce(env('AIROOM_NONCE')) . '" />';
            echo '<input type="hidden" name="airoom_data_control[]" value="' . $meta['args'] . '">';
            echo '</div>';
        }


        /**
         * Magic method to create metaboxes directly from custom post type scripts
         *
         * @param $name
         * @param null $argument
         */
        function __call($name, $argument = null)
        {
            if (function_exists('add_meta_box')) {
                add_meta_box(
                    $this->config[$name]['config']['id'],
                    $this->config[$name]['config']['title'],
                    [$this, 'render_box'],
                    [$name],
                    $this->config[$name]['config']['context'],
                    $this->config[$name]['config']['priority'],
                    $name
                );
            }
        }

        /**
         *
         * Checks to make sure that there is a meta box to be created
         *
         * @param $name
         *
         * @return bool
         */
        function __get($name)
        {
            if (isset($this->config[$name])) {
                return true;
            }

            return false;
        }

        /**
         * Set new meta box data
         *
         * @param $name
         * @param $value
         */
        function __set($name, $value)
        {
            if (!isset($this->config[$name])) {
                $this->config[$name] = $value;
            } else {
                throw new \Exception("Meta box type $name already exists.");
            }
        }
    }
}

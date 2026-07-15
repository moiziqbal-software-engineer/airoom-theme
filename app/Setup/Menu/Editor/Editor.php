<?php

namespace Airoom\Setup\Menu\Editor;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class editor
 * @package Airoom
 */
class Editor extends MenuAbstract
{

    /**
     * editor constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row">';

        $this->_display .= $this->build($options, $saved);

        $this->_display .= '</div>';


        return $this->_display;
    }

    /**
     * @param $options
     * @param $saved
     *
     * @return string
     */
    private function build($options, $saved)
    {

        //Build the information left column
        $html = '<div class="ant-col-md-10">';

        $html .= '<div class="title">' . $options['name'] . '</div>';
        $html .= '<div class="description">' . (isset($options['description']) ? $options['description'] : '') . '</div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        $default = isset($saved[$options['id']]) ? $saved[$options['id']] : '';

        ob_start();
        wp_editor(stripslashes($default), $options['id']);

        $html .= ob_get_clean();

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }

}

<?php

namespace Airoom\Setup\Menu\Html;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class html
 * @package Airoom
 */
class Html extends MenuAbstract
{

    /**
     * html constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row ace-editor-wrap">';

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
        $html .= '<div class="description">' . $options['description'] . '</div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        $html .= '<textarea data-editor="htmlmixed" name="' . $options['id'] . '">' . (isset($saved[$options['id']]) ? stripslashes($saved[$options['id']]) : '') . '</textarea>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }
}

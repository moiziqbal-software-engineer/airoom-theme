<?php

namespace Airoom\Setup\Menu\Color;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class color
 * @package Airoom
 */
class Color extends MenuAbstract
{

    /**
     * color constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row color-hold">';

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

        $html .= '<input type="hidden" name="' . $options['id'] . '" value="' . (isset($saved[$options['id']]) ? $saved[$options['id']] : '') . '" /><div class="color-picker"><p></p></div>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }

}

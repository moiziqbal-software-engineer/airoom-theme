<?php

namespace Airoom\Setup\Menu\Checkbox;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class checkbox
 * @package Airoom
 */
class Checkbox extends MenuAbstract
{


    /**
     * checkbox constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row checkbox">';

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

        $html .= '<input type="checkbox" name="' . $options['id'] . '" id="' . $options['id'] . '" value="1" ' . ((isset($saved[$options['id']]) && !empty($saved[$options['id']])) ? 'checked' : '') . '>';
        $html .= '<label for="' . $options['id'] . '"></label>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }

}

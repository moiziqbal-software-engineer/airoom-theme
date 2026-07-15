<?php

namespace Airoom\Setup\Menu\Text;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class text
 * @package Airoom
 */
class Text extends MenuAbstract
{

    /**
     * text constructor.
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
        $html .= '<div class="description">' . $options['description'] . '</div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        if (isset($options['explanation'])) {
            $html .= '<div class="explanation">' . $options['explanation'] . '</div>';
        }

        $html .= '<input type="text" class="form-control" name="' . $options['id'] . '" value="' . (isset($saved[$options['id']]) ? stripslashes(htmlentities($saved[$options['id']])) : '') . '">';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }
}

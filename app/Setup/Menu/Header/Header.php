<?php

namespace Airoom\Setup\Menu\Header;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class header
 * @package Airoom
 */
class Header extends MenuAbstract
{

    /**
     * header constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row header-hold">';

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
        $html = '<div class="ant-col-24">';

        $html .= '<div class="title"><h2>' . $options['name'] . '</h2></div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-24">';

        $html .= '<div class="description">' . $options['description'] . '</div>';

        $html .= '</div>';


        return $html;
    }
}

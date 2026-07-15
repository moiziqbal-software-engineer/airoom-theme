<?php

namespace Airoom\Setup\Menu\Toggle;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class toggle
 * @package Airoom
 */
class Toggle extends MenuAbstract
{

    /**
     * toggle constructor.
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
        $html = '<div class="ant-col-24">';

        $html .= '<div class="toggle-hold">';

        $html .= '<div class="toggle-title">' . $options['name'] . '</div>';

        $html .= '<div class="toggle-content">';

        foreach ($options['opt'] as $opt) {
            $obj = '\\Airoom\\Setup\\Menu\\' . ucfirst($opt['type']) . '\\' . ucfirst($opt['type']);

            if (class_exists($obj)) {
                $html .= new $obj($opt, $saved);
            }

        }

        $html .= '</div>';

        $html .= '</div>';

        $html .= '</div>';


        return $html;
    }
}

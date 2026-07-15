<?php

namespace Airoom\Setup\Menu\Opt;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class opt
 * @package Airoom
 */
class Opt extends MenuAbstract
{

    /**
     * @var string
     */
    private $_switches = '';

    /**
     * @var string
     */
    private $_content = '';

    /**
     * opt constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row switchtoggle">';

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

        $this->control($options['opt'], $saved, $options['id'], $options['default']);

        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        $html .= '<div class="switch-hold clearfix">';

        $html .= $this->_switches;

        $html .= '<input type="hidden" name="' . $options['id'] . '" value="' . (isset($saved[$options['id']]) ? $saved[$options['id']] : $options['default']) . '" class="switch-input" />';

        $html .= '</div>';

        $html .= '</div>';

        $html .= $this->_content;


        return $html;
    }

    /**
     * @param $options
     * @param $saved
     * @param $id
     * @param $default
     */
    private function control($options, $saved, $id, $default)
    {

        foreach ($options as $key => $value) {

            $this->_switches .= '<div class="switch ' . ((isset($saved[$id]) && $saved[$id] == $key) || (empty($saved[$id]) && $default == $key) ? 'active' : '') . '" data-value="' . $key . '" data-class="' . $id . '">' . ucfirst($key) . '</div>';

            $this->_content .= '<div data-option="' . $key . '" class="ant-col-24 airoom-switch-hold ' . $id . ' ' . ((isset($saved[$id]) && $saved[$id] == $key) || (empty($saved[$id]) && $default == $key) ? 'active' : '') . '">';

            foreach ($value as $k) {
                $obj = '\\Airoom\\Setup\\Menu\\' . ucfirst($k['type']) . '\\' . ucfirst($k['type']);

                if (class_exists($obj)) {
                    $this->_content .= new $obj($k, $saved);
                }
            }

            $this->_content .= '</div>';

        }

    }
}

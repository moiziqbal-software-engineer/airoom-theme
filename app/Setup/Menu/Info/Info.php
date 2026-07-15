<?php

namespace Airoom\Setup\Menu\Info;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class info
 * @package Airoom
 */
class Info extends MenuAbstract
{

    /**
     * info constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row info-wrap">';

        $this->_display .= $this->build($options);

        $this->_display .= '</div>';


        return $this->_display;
    }

    /**
     * @param $options
     *
     * @return string
     */
    private function build($options)
    {


        switch ($options['style']) {
            case 'warning':
                $class = 'alert-warning';
                break;
            case 'danger':
                $class = 'alert-danger';
                break;
            case 'success':
                $class = 'alert-success';
                break;
            default:
            case 'info':
                $class = 'alert-info';
                break;
        }


        //Build the data field
        $html = '<div class="ant-col-24">';

        $html .= '<div class="alert ' . $class . '">' . $options['name'] . '</div>';

        $html .= '</div>';


        return $html;
    }

}

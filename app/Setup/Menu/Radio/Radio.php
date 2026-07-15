<?php

namespace Airoom\Setup\Menu\Radio;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class Select
 * @package Airoom
 */
class Radio extends MenuAbstract
{

    /**
     * Select constructor.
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

        $html .= $this->options($options, $saved);

        $html .= '</div>';


        return $html;
    }

    /**
     * @param $options
     * @param $saved
     *
     * @return string
     */
    private function options($options, $saved)
    {
        $html = '';
        if (isset($options['opt'])) {

            foreach ($options['opt'] as $key => $info) {

                $html .= '<input type="radio" id="radio_' . $key . '" name="' . $options['id'] . '" value="' . $key . '"';

                if (isset($saved[$options['id']]) && $key == $saved[$options['id']]) {
                    $html .= 'checked';
                }

                $html .= '>';

                $html .= '<label for="radio_' . $key . '">';

                $html .= '<img style="width:2rem;height:2rem;" src="' . AIROOM_URI . '/dist/images/' . $info['image'] . '" alt="' . $info['image'] . '">';

                $html .= /* $info['label'] .  */
                    '</label>';

                $html .= '<br>';

            }

        }

        return $html;
    }

}

<?php

namespace Airoom\Setup\Menu\Slider;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class slider
 * @package Airoom
 */
class Slider extends MenuAbstract
{

    /**
     * slider constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row slider-option">';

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

        $html .= '<div class="ant-row"><div class="ant-col d-flex align-items-center">';
        $html .= '<div class="slider-enable ant-col-20" data-slider-min="' . $options['options']['min'] . '" data-slider-max="' . $options['options']['max'] . '" data-slider-value="' . (isset($saved[$options['id']]['count']) && !empty($saved[$options['id']]['count']) ? $saved[$options['id']]['count'] : $options['default']) . '" ></div>';
        $html .= '<input type="text" class="form-control slider-value" name="' . $options['id'] . '[count]" value="' . (isset($saved[$options['id']]['count']) ? $saved[$options['id']]['count'] : $options['default']) . '">';
        $html .= '</div></div>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        if (isset($options['options']['ext']) && $options['options']['ext'] == 'footer') {
            $html .= $this->footer($options, $saved);
        }

        $html .= '</div>';


        return $html;
    }

    /**
     * @param $options
     * @param $saved
     *
     * @return string
     */
    private function footer($options, $saved)
    {
        $html = '<div class="footer-layouts">';

        $html .= '<div class="title">Footer Layout Options</div>';

        $checked = isset($saved[$options['id']]['layout']) ? $saved[$options['id']]['layout'] : '';

        //Option 1 Column
        $html .= '<div class="option col1 ' . ((isset($saved[$options['id']]['count']) && $saved[$options['id']]['count'] == '1') || $options['default'] == '1' ? 'active' : '') . '">';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="even-1" id="even-1" ' . (($checked == 'even-1') ? 'checked' : '') . '><label for="even-1" data-toggle="tooltip" data-placement="top" title="Full width layout." ><span></span></label>';

        $html .= '</div>';

        //Option 2 Columns
        $html .= '<div class="option col2 ' . ((isset($saved[$options['id']]['count']) && $saved[$options['id']]['count'] == '2') || $options['default'] == '2' ? 'active' : '') . '">';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="even-2" id="even-2" ' . (($checked == 'even-2') ? 'checked' : '') . '><label for="even-2" data-toggle="tooltip" data-placement="top" title="Equal width layout."><span></span></label>';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="left-2" id="left-2" ' . (($checked == 'left-2') ? 'checked' : '') . '><label for="left-2" data-toggle="tooltip" data-placement="top" title="75% 25% layout."><span></span></label>';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="right-2" id="right-2" ' . (($checked == 'right-2') ? 'checked' : '') . '><label for="right-2" data-toggle="tooltip" data-placement="top" title="25% 75% layout."><span></span></label>';

        $html .= '</div>';


        //Option 3 Columns
        $html .= '<div class="option col3 ' . ((isset($saved[$options['id']]['count']) && $saved[$options['id']]['count'] == '3') || $options['default'] == '3' ? 'active' : '') . '">';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="even-3" id="even-3" ' . (($checked == 'even-3') ? 'checked' : '') . '><label for="even-3" data-toggle="tooltip" data-placement="top" title="Equal at 33% layout."><span><span></span></span></label>';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="middle-3" id="middle-3" ' . (($checked == 'middle-3') ? 'checked' : '') . '><label for="middle-3" data-toggle="tooltip" data-placement="top" title="25% 50% 25% layout."><span><span></span></span></label>';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="left-3" id="left-3" ' . (($checked == 'left-3') ? 'checked' : '') . '><label for="left-3" data-toggle="tooltip" data-placement="top" title="50% 25% 25% layout."><span><span></span></span></label>';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="right-3" id="right-3" ' . (($checked == 'right-3') ? 'checked' : '') . '><label for="right-3" data-toggle="tooltip" data-placement="top" title="25% 25% 50% layout."><span><span></span></span></label>';

        $html .= '</div>';


        //Option 4 Columns
        $html .= '<div class="option col4 ' . ((isset($saved[$options['id']]['count']) && $saved[$options['id']]['count'] == '4') || $options['default'] == '4' ? 'active' : '') . '">';

        $html .= '<input type="radio" name="' . $options['id'] . '[layout]" value="even-4" id="even-4" ' . (($checked == 'even-4') ? 'checked' : '') . '><label for="even-4" data-toggle="tooltip" data-placement="top" title="Equal at 25% width layout."><span><span></span><span></span></span></label>';

        $html .= '</div>';


        $html .= '</div>';

        return $html;
    }
}

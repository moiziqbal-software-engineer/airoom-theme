<?php

namespace Airoom\Setup\Menu\Type;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class type
 * @package Airoom
 */
class type extends MenuAbstract
{

    /**
     * type constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row typography">';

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
        $googledata = file_get_contents(AIROOM_DIR . '/assets/json/google_fonts.json');
        $googledata = json_decode($googledata, true);
        $iniFont = (isset($saved[$options['id']]['font']) && !empty($saved[$options['id']]['font'])) ? $saved[$options['id']]['font'] : $options['default'];

        //Build the information left column
        $html = '<div class="ant-col-md-10">';

        $html .= '<div class="title">' . $options['name'] . '</div>';
        $html .= '<div class="description">' . $options['description'] . '</div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        //Begin font family and weight row
        $html .= '<div class="ant-row">';

        //Begin font family column
        $html .= '<div class="ant-col-12">';

        $html .= '<label for="' . $options['id'] . '" class="fontfamily-label">Font Family</label>';
        $html .= '<select name="' . $options['id'] . '[font]" id="' . $options['id'] . '" style="width:100%;" class="select2 airoom-font_family" data-send="' . $options['id'] . '">';
        $html .= '<option value="default">Default</option>';

        foreach ($googledata['items'] as $key => $font) {

            $html .= '<option value="' . $key . ':' . $font['family'] . '"';
            $check = explode(':', $iniFont);
            if (isset($check[1]) && $font['family'] == $check[1]) {
                $html .= 'selected';
            }
            $html .= '>' . $font['family'] . '</option>';
        }

        $html .= '</select>';

        //End font family column
        $html .= '</div>';

        //Begin font weight column
        $html .= '<div class="ant-col-12">';
        $html .= '<label for="' . $options['id'] . '_weight" class="fontfamily-label">Font Weight</label>';
        $html .= '<select name="' . $options['id'] . '[weight]" id="' . $options['id'] . '_weight" style="width:100%;" class="select2" data-receive="' . $options['id'] . '" data-current="' . (isset($saved[$options['id']]['weight']) ? $saved[$options['id']]['weight'] : '') . '" multiple="multiple">';

        $html .= '</select>';

        //End font weight column
        $html .= '</div>';

        //End font family and weight row
        $html .= '</div>';

        //Begin font settings row
        $html .= '<div class="ant-row">';

        //Begin font size and line height
        $html .= '<div class="ant-col-12">';
        $html .= '<div class="ant-row">';

        //Start Font size
        $html .= '<div class="ant-col-24">';
        $html .= '<label for="' . $options['id'] . '_size" class="fontfamily-label">Font Size</label>';
        $html .= '<div class="airoom_font-size">';
        $html .= '<input type="text" name="' . $options['id'] . '[size]" id="' . $options['id'] . '_size" value="' . (!empty($saved[$options['id']]['size']) ? $saved[$options['id']]['size'] : '') . '" class="numberVerification"><span class="measurement">px</span>';
        $html .= '</div>';

        //End font size
        $html .= '</div>';

        //Start line height
        $html .= '<div class="ant-col-24">';
        $html .= '<label for="' . $options['id'] . '_line" class="fontfamily-label">Line Height</label>';
        $html .= '<div class="airoom_font-size">';
        $html .= '<input type="text" name="' . $options['id'] . '[line]" id="' . $options['id'] . '_line" value="' . (!empty($saved[$options['id']]['line']) ? $saved[$options['id']]['line'] : '') . '" class="numberVerification"><span class="measurement">px</span>';
        $html .= '</div>';

        //End line height
        $html .= '</div>';

        //End row
        $html .= '</div>';

        //End font size and line height column
        $html .= '</div>';

        //Font color
        $html .= '<div class="ant-col-12">';
        $html .= '<label for="' . $options['id'] . '[color]" class="fontfamily-label">Font Color</label>';
        $html .= '<input type="hidden" name="' . $options['id'] . '[color]" value="' . (isset($saved[$options['id']]['color']) ? $saved[$options['id']]['color'] : '') . '" /><div class="color-picker"><p></p></div>';
        $html .= '</div>';


        //End font settings row
        $html .= '</div>';

        //Close right column
        $html .= '</div>';


        return $html;
    }
}

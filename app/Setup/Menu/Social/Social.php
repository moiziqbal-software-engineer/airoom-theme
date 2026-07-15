<?php

namespace Airoom\Setup\Menu\Social;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class social
 * @package Airoom
 */
class social extends MenuAbstract
{

    /**
     * social constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row social-media-hold">';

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
        $social_icons = file_get_contents(AIROOM_DIR . '/assets/json/social_media.json');
        $social_icons = json_decode($social_icons, true);

        //Build the information left column
        $html = '<div class="ant-col-24">';

        $html .= '<div class="title">' . $options['name'] . '</div>';
        $html .= '<div class="description">' . $options['description'] . '</div>';

        $html .= '</div>';

        //Add social media icon toggle
        $html .= '<div class="ant-col-24"><div class="ant-row switchtoggle">';

        //Build the information left column
        $html .= '<div class="ant-col-md-10">';

        $html .= '<div class="title">Icon Toggle</div>';
        $html .= '<div class="description">Change the icon styles</div>';

        $html .= '</div>';


        //Build the data field
        $html .= '<div class="ant-col-md-14">';

        $html .= '<div class="switch-hold">';

        $icon_type = (isset($saved[$options['id']]['icon_type']) && !empty($saved[$options['id']]['icon_type'])) ? $saved[$options['id']]['icon_type'] : $options['default'];

        $html .= '<div class="switch socialMedia ' . (($icon_type == 'standard') ? 'active' : '') . '" data-value="standard" data-class="' . $options['id'] . '" ' . ((isset($saved[$options['id']]['urls']) && count($saved[$options['id']]['urls']) && $icon_type == 'boxed') ? 'data-toggle="tooltip" data-placement="top" title="Remove current selection to change icon type."' : '') . '>Standard</div>';
        $html .= '<div class="switch socialMedia ' . (($icon_type == 'boxed') ? 'active' : '') . '" data-value="boxed" data-class="' . $options['id'] . '" ' . ((isset($saved[$options['id']]['urls']) && count($saved[$options['id']]['urls']) && $icon_type == 'standard') ? 'data-toggle="tooltip" data-placement="top" title="Remove current selection to change icon type."' : '') . '>Boxed</div>';
        $html .= '<input type="hidden" name="' . $options['id'] . '[icon_type]" value="' . (isset($saved[$options['id']]['icon_type']) ? $saved[$options['id']]['icon_type'] : $options['default']) . '" >';

        $html .= '</div>';

        $html .= '</div>';

        $html .= '</div></div>';


        //Build the data field
        $html .= '<div class="ant-col-24">';

        $html .= '<div class="ant-row">';
        foreach ($social_icons as $k => $v) {

            $html .= '<div class="ant-col-24 social-icons airoom-switch-hold ' . $options['id'] . ' ' . $k . (($k == $options['default']) ? ' active' : '') . '" data-option="' . $k . '"><div class="ant-row">';

            foreach ($v as $i => $o) {

                if ($k == $icon_type) {
                    $class = ((isset($saved[$options['id']]['urls']) && array_key_exists($i, $saved[$options['id']]['urls'])) ? 'class="chosen"' : '');
                } else {
                    $class = '';
                }

                $html .= '<div class="ant-col-4"><a href="#" data-icon="' . $i . '" data-id="' . $options['id'] . '" data-type="' . $k . '" ' . $class . '><i class="fab ' . $o . ' fa-fw"></i></a></div>';

            }

            $html .= '</div></div>';

        }

        $html .= '</div>';

        $html .= '<div class="social-choices-wrap">';
        $html .= '<div class="title">Sort Icons and Enter URLs</div>';

        $html .= '<div class="social-choices sortable" id="social-sort">';

        if (isset($saved[$options['id']]['urls'])) {

            foreach ($saved[$options['id']]['urls'] as $k => $v) {

                $html .= '<div class="ant-row ' . $k . '">';
                $html .= '<div class="ant-col-2 d-flex align-items-center"><div class="sort"><i class="fas fa-bars"></i></div> <div class="media-icon"><i class="fab fa-fw ' . $social_icons[$icon_type][$k] . '"></i></div></div>';
                $html .= '<div class="ant-col-22"><label>' . $k . '</label><input name="' . $options['id'] . '[urls][' . $k . ']" class="form-control" type="text" value="' . $v . '"></div>';
                $html .= '</div>';

            }

        } else {

            $html .= '<div class="alert alert-info">Add some social media profiles for sorting and url options.</div>';

        }

        $html .= '</div>';

        $html .= '</div>';


        //Close the opening col-12
        $html .= '</div>';


        return $html;
    }

}

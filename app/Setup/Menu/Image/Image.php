<?php

namespace Airoom\Setup\Menu\Image;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class image
 * @package Airoom
 */
class Image extends MenuAbstract
{

    /**
     * image constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row image-upload">';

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

        $multi = isset($options['multi']) ? $options['multi'] : false;

        if ($multi) {

            $html = '<div class="ant-col-24 airoom-gallery-images">';
            $html .= '<div class="title"><label for="' . $options['id'] . '">' . $options['name'] . '</label></div>';

            if (isset($options['desc'])) {
                $html .= '<div class="description">' . $options['desc'] . '</div>';
            }
            $html .= '<div class="airoom-image-hold" data-receive="' . $options['id'] . '"><ul id="imageSortable">';

            if (!empty($saved[$options['id']])) {
                $values = [];

                if (is_array($saved[$options['id']])) {
                    $values = $saved[$options['id']];
                } else {
                    $values = explode(',', $saved[$options['id']]);
                }

                foreach ($values as $info) {
                    $image = wp_get_attachment_image_src($info, 'thumbnail');

                    $html .= '<li class="galleryIndImage ui-state-default">';
                    $html .= '<img src="' . $image[0] . '" width="' . $image[1] . 'px" height="' . $image[2] . 'px">';
                    $html .= '<input type="hidden" name="' . $options['id'] . '[]" value="' . $info . '" />';
                    $html .= '<i class="fa fa-times-circle" aria-hidden="true"></i>';
                    $html .= '</li>';
                };

            }


            $html .= '</ul></div>';
            $html .= '<a class="image-upload btn upload" data-image="' . $options['id'] . '" href="#" data-title="' . $options['name'] . '" data-multi="' . $multi . '">Choose Image</a><a class="image-upload reset btn multi" data-image="' . $options['id'] . '" href="#">Reset</a>';
            $html .= '</div>';

        } else {

            //Build the information left column
            $html = '<div class="ant-col-md-10">';

            $html .= '<div class="title">' . $options['name'] . '</div>';
            $html .= '<div class="description">' . (isset($options['description']) ? $options['description'] : '') . '</div>';

            $html .= '</div>';


            //Build the data field
            $html .= '<div class="ant-col-md-14">';

            $class_id = str_replace(['[', ']'], '', $options['id']);

            $html .= '<div class="image-previewer ' . ((isset($saved[$options['id']]) && !empty($saved[$options['id']]) && !is_array($saved[$options['id']])) ? $saved[$options['id']] : 'no-image') . ' ' . $class_id . '" >';

            $html .= '<div style="' . ((isset($saved[$options['id']]) && !empty($saved[$options['id']])) ? 'background-image:url(' . get_airoom_image_url($saved[$options['id']]) . ')' : '') . '"></div>';

            $html .= '</div>';

            $html .= '<input type="hidden" class="form_control" name="' . $options['id'] . '" id="' . $class_id . '" value="' . ((isset($saved[$options['id']]) && !empty($saved[$options['id']]) && !is_array($saved[$options['id']])) ? $saved[$options['id']] : '') . '">';

            if (isset($options['addDescription'])) {
                $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
            }

            $html .= '<a href="#" data-image="' . $class_id . '" data-title="' . $options['name'] . '" data-multi="' . $multi . '" class="image-upload btn upload">Upload</a> <a href="#" data-image="' . $class_id . '" class="image-upload btn reset">Reset</a>';

            $html .= '</div>';
        }


        return $html;
    }
}

<?php

namespace Airoom\Setup\Menu\File;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class file
 * @package Airoom
 */
class File extends MenuAbstract
{

    /**
     * file constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row file-upload">';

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

        $html .= '<input type="text" class="form-control" name="' . $options['id'] . '" id="' . $options['id'] . '" readonly>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '<a href="#" data-image="' . $options['id'] . '" data-file="true" data-title="' . $options['name'] . '" class="image-upload btn upload">Upload</a> <a href="#" data-image="' . $options['id'] . '" class="image-upload btn reset">Reset</a>';

        $html .= '</div>';


        return $html;
    }
}

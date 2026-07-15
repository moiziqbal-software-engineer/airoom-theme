<?php

namespace Airoom\Setup\Menu\Select;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class Select
 * @package Airoom
 */
class Select extends MenuAbstract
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

        $html .= '<select class="form_control select2" name="' . $options['id'] . (isset($options['multi']) ? '[]' : '') . '" style="width:100%"';

        if (isset($options['multi']) && $options['multi'] === true) {
            $html .= ' multiple="multiple"';
        }

        if (isset($options['max'])) {
            $html .= " data-maximum-selection-length='{$options['max']}'";
        }

        $html .= '>';

        $html .= $this->options($options, $saved);

        $html .= '</select>';

        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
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
    private function options($options, $saved)
    {
        $html = '<option value="">Please make a selection</option>';

        if (isset($options['pages'])) {

            if (sizeof($options['pages']) > 1) {
                $args = array(
                    'post_type' => $options['pages'],
                    'posts_per_page' => -1,
                    'suppress_filters' => 0
                );
            } else {
                $args = array(
                    'post_type' => implode(",", $options['pages']),
                    'posts_per_page' => -1,
                    'suppress_filters' => 0
                );
            }

            $customlist = get_posts($args);

            foreach ($customlist as $key => $info) {

                $html .= '<option value="' . $info->ID . '" ';
                if (isset($saved[$options['id']]) && (($info->ID == $saved[$options['id']]) || (is_array($saved[$options['id']]) && in_array($info->ID, $saved[$options['id']])))) {
                    $html .= 'selected';
                }


                $html .= '>' . $info->post_title . '</option>';
            }

        } elseif (isset($options['opt'])) {

            foreach ($options['opt'] as $key => $info) {

                $html .= '<option value="' . $key . '" ';

                if (isset($saved[$options['id']]) && $key == $saved[$options['id']]) {
                    $html .= 'selected';
                }

                $html .= '>' . $info . '</option>';

            }

        } elseif (isset($options['term'])) {
            $terms = get_terms([
                'taxonomy' => $options['term'],
                'hide_empty' => false
            ]);

            foreach ($terms as $term) {

                $html .= '<option value="' . $term->term_id . '" ';

                if (isset($saved[$options['id']]) && is_array($saved[$options['id']]) && in_array($term->term_id, $saved[$options['id']])) {
                    $html .= 'selected';
                }

                $html .= '>' . $term->name . '</option>';
            }
        }

        return $html;
    }

}

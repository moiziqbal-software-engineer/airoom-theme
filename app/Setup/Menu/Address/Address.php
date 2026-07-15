<?php

namespace Airoom\Setup\Menu\Address;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class address
 * @package Airoom
 */
class Address extends MenuAbstract
{

    /**
     * address constructor.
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
        $html .= '<div class="ant-col-md-10 airoom-address">';


        //Street
        $html .= '<div class="ant-row"><div class="ant-col-24">';
        $html .= '<label>Street</label>';
        $html .= '<input type="text" class="form-control" name="' . $options['id'] . '[street]" value="' . (isset($saved[$options['id']]['street']) ? stripslashes($saved[$options['id']]['street']) : '') . '">';
        $html .= '</div></div>';

        $html .= '<div class="ant-row">';

        //City
        $html .= '<div class="ant-col-md-10">';
        $html .= '<label>City</label>';
        $html .= '<input type="text" class="form-control" name="' . $options['id'] . '[city]" value="' . (isset($saved[$options['id']]['city']) ? stripslashes($saved[$options['id']]['city']) : '') . '">';
        $html .= '</div>';

        //State
        $html .= '<div class="ant-col-md-8">';
        $html .= '<label>State</label>';
        $html .= '<select name="' . $options['id'] . '[state]" style="width:100%" class="select2">';
        $html .= '<option value="">State</option>';

        foreach ($this->states() as $key => $state) {
            $html .= '<option value="' . $key . '"';

            if (isset($saved[$options['id']]['state']) && $saved[$options['id']]['state'] == $key) {
                $html .= ' selected="selected"';
            }

            $html .= '>' . $state . '</option>';
        }

        $html .= '</select>';
        $html .= '</div>';


        //Zip
        $html .= '<div class="ant-col-md-6">';
        $html .= '<label>Zip</label>';
        $html .= '<input type="text" class="form-control" name="' . $options['id'] . '[zip]" value="' . (isset($saved[$options['id']]['zip']) ? stripslashes($saved[$options['id']]['zip']) : '') . '">';
        $html .= '</div>';

        $html .= '</div>';


        if (isset($options['addDescription'])) {
            $html .= '<div class="additional-description">' . $options['addDescription'] . '</div>';
        }

        $html .= '</div>';


        return $html;
    }

    /**
     * @return array
     */
    private function states()
    {
        return array(
            'AL' => 'Alabama',
            'AK' => 'Alaska',
            'AZ' => 'Arizona',
            'AR' => 'Arkansas',
            'CA' => 'California',
            'CO' => 'Colorado',
            'CT' => 'Connecticut',
            'DE' => 'Delaware',
            'DC' => 'District Of Columbia',
            'FL' => 'Florida',
            'GA' => 'Georgia',
            'HI' => 'Hawaii',
            'ID' => 'Idaho',
            'IL' => 'Illinois',
            'IN' => 'Indiana',
            'IA' => 'Iowa',
            'KS' => 'Kansas',
            'KY' => 'Kentucky',
            'LA' => 'Louisiana',
            'ME' => 'Maine',
            'MD' => 'Maryland',
            'MA' => 'Massachusetts',
            'MI' => 'Michigan',
            'MN' => 'Minnesota',
            'MS' => 'Mississippi',
            'MO' => 'Missouri',
            'MT' => 'Montana',
            'NE' => 'Nebraska',
            'NV' => 'Nevada',
            'NH' => 'New Hampshire',
            'NJ' => 'New Jersey',
            'NM' => 'New Mexico',
            'NY' => 'New York',
            'NC' => 'North Carolina',
            'ND' => 'North Dakota',
            'OH' => 'Ohio',
            'OK' => 'Oklahoma',
            'OR' => 'Oregon',
            'PA' => 'Pennsylvania',
            'RI' => 'Rhode Island',
            'SC' => 'South Carolina',
            'SD' => 'South Dakota',
            'TN' => 'Tennessee',
            'TX' => 'Texas',
            'UT' => 'Utah',
            'VT' => 'Vermont',
            'VA' => 'Virginia',
            'WA' => 'Washington',
            'WV' => 'West Virginia',
            'WI' => 'Wisconsin',
            'WY' => 'Wyoming',
        );
    }

}

<?php

namespace Airoom\Setup\Menu\Repeat;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class toggle
 * @package Airoom
 */
class Repeat extends MenuAbstract
{

    /**
     * toggle constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row airoom-repeat-wrap">';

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

        ob_start();

        //Get the current saved data
        $current_data = $saved[$options['id']] ?? [];


        //Used as fallback for switching admin types
        if (!is_array($current_data) && !empty($current_data)) {
            if ($options['types'][0]['type'] === 'translations') {
                $current_data = [
                    [
                        'language' => 'en',
                        'translation' => $current_data
                    ]
                ];
            }
        }

        //Creates the add new option button
        echo $this->add_more_button(count($current_data), $options);


        if (is_array($current_data) && count($current_data)) :
            $count = 0;
            foreach ($current_data as $data) {
                $this->repeat_rows($options, $data, $count);
                $count++;
            }
        else :
            $this->repeat_rows($options, $saved, 0);
        endif;

        return ob_get_clean();
    }

    /**
     * Add the add more button to the repeat metabox
     *
     * @param $count
     * @param $options
     *
     * @return false|string
     */
    public function add_more_button($count, $options)
    {

        $data = json_encode($options);

        $count = $count === 0 ? 1 : $count;

        ob_start();
        ?>
        <div class="ant-col-24 ant-mb-5">
            <div class="ant-row">
                <div class="ant-col-12">
                    <h3 class="mb-1"><?= $options['name']; ?></h3>
                    <div class="description"><?= $options['description']; ?></div>
                </div>
                <div class="ant-col-12 text-right">
                    <a href="#" class="repeat-add-row button button-primary button-large" data-next="<?= $count; ?>"
                       data-fields='<?= $data; ?>'>Add Option</a>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Method for separating out the creating of the repeatable fields.
     *
     * @param $options
     * @param $saved
     * @param $count
     */
    private static function repeat_rows($options, $saved, $count)
    {
        ?>
        <div class="ant-col-24 repeat-row">
            <?php foreach ($options['types'] as $type) : ?>
                <?php
                $obj = '\\Airoom\\Setup\\Menu\\' . ucfirst($type['type']) . '\\' . ucfirst($type['type']);

                if (class_exists($obj)) {

                    //Get the saved value if it exists
                    $value = $saved[$type['id']] ?? '';

                    //Added as a fallback because of changing meta types
                    if (empty($value) && !empty($saved) && $type['type'] === 'image') {
                        $value = $saved;
                    }

                    //Create the correct id for the element
                    $type['id'] = sprintf('%s[%d][%s]', $options['id'], $count, $type['id']);

                    //Create a new array with the updated key
                    $d[$type['id']] = $value;

                    echo new $obj($type, $d);
                }
                ?>
            <?php endforeach; ?>
        </div>
        <?php
    }

    /**
     * Ajax method for creating a new row
     */
    public static function add_row()
    {
        $id = $_POST['next'];
        $data = json_decode(stripslashes($_POST['fields']), true);

        ob_start();
        self::repeat_rows($data, [], $id);

        echo ob_get_clean();
        exit;
    }
}

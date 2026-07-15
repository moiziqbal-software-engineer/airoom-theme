<?php

namespace Airoom\Setup\Menu\Quill;

use Airoom\Setup\Base\MenuAbstract;

/**
 * Class textarea
 * @package Airoom
 */
class Quill extends MenuAbstract
{

    /**
     * textarea constructor.
     *
     * @param $options
     * @param $saved
     */
    function __construct($options, $saved)
    {

        $this->_display .= '<div class="ant-row airoom-quill-wrapper">';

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
        $quill_id = str_replace(['[', ']'], '', $options['id']);

        ob_start()
        ?>
        <!-- Build the information left column -->
        <div class="ant-col-md-10">

            <div class="title"><?= $options['name']; ?></div>
            <div class="description"><?= $options['description']; ?></div>

        </div>


        <!-- Build the data field -->
        <div class="ant-col-md-14">

            <div id="<?= $quill_id; ?>"></div>
            <textarea name="<?= $options['id']; ?>"
                      class="airoom-quill-editor d-none"><?= (isset($saved[$options['id']]) ? stripslashes($saved[$options['id']]) : ''); ?></textarea>

            <?php if (isset($options['addDescription'])) : ?>
                <div class="additional-description"><?= $options['addDescription']; ?></div>
            <?php endif; ?>

        </div>

        <?php
        return ob_get_clean();
    }
}

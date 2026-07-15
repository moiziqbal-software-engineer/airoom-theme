<?php


namespace Airoom\Setup\Menu\Date;

use Airoom\Setup\Base\MenuAbstract;

class Date extends MenuAbstract
{

    /**
     * css constructor.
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

        ob_start();
        ?>

        <div class="ant-col-md-10">

            <div class="title"> <?= $options['name']; ?> </div>
            <div class="description"><?= $options['description']; ?></div>

        </div>

        <div class="ant-col-md-14">

            <input type="text" class="form-control air-datetime" name="<?= $options['id']; ?>"
                   data-date="<?= $saved[$options['id']] ?? ''; ?>" value="<?= $saved[$options['id']] ?? ''; ?>">

            <?php if (isset($options['addDescription'])) : ?>
                <div class="additional-description"><?= $options['addDescription']; ?></div>
            <?php endif; ?>
        </div>
        <?php

        return ob_get_clean();
    }
}

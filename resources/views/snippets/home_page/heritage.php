<?php

/**
 * Template: Home Page Start Project Section
 * Controller: FrontPage
 *
 * The template is used to display the Start Project section on the home page
 *
 *
 * @var array $heritage
 *
 * @author francis@cognistx.com
 */
?>
<div class="ant-row ant-row-start heritage">
    <div class="ant-col ant-col-24">
        <div class="ant-row">
            <div class="ant-col ant-col-lg-8">
                <div class="heritage-card ">
                    <div class="heritage-card__image"><img
                            src="<?= wp_get_attachment_image_url($heritage['heritage_image_1'], 'full'); ?>"
                            alt="heritage-image" style="width: 200px; height: 200px;"></div>
                    <div class="heritage-card__text"><?= $heritage['heritage_description_1']; ?></div>
                </div>
            </div>
            <div class="ant-col ant-col-lg-8">
                <div class="heritage-card central">
                    <div class="heritage-card__image"><img
                            src="<?= wp_get_attachment_image_url($heritage['heritage_image_2'], 'full'); ?>"
                            alt="heritage-image" style="width: 200px; height: 200px;"></div>
                    <div class="heritage-card__text"><?= $heritage['heritage_description_2']; ?></div>
                </div>
            </div>
            <div class="ant-col ant-col-lg-8">
                <div class="heritage-card ">
                    <div class="heritage-card__image"><img
                            src="<?= wp_get_attachment_image_url($heritage['heritage_image_3'], 'full'); ?>"
                            alt="heritage-image" style="width: 200px; height: 200px;"></div>
                    <div class="heritage-card__text"><?= $heritage['heritage_description_3']; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

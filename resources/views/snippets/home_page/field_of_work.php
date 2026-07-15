<?php

/**
 * Template: Home Page Field of Work Section
 * Controller: FrontPage
 *
 * The template is used to display the Field of Work section on the home page
 *
 *
 * @var array $work
 *
 * @author francis@cognistx.com
 */
?>

<script>
    let work= <?= json_encode($work); ?>
</script>

    <div class="ant-row ant-row-center">
        <div class="ant-col fields__heading ant-col-lg-24">
<!--            <div class="fields__heading--sub">--><?//= $work['work_heading_small']; ?><!--</div>-->
            <h2 class="ant-typography fields__heading--main" style="color: white;"><?= $work['work_heading_large']; ?></h2>
<!--            <h3 class="fields__heading--secondary">--><?//= $work['work_slogan']; ?><!--</h3>-->
        </div>
    </div>
    <div class="ant-row ant-row-center">
        <div class="ant-col fields__slider-wrapper ant-col-xs-0 ant-col-lg-22 ant-col-lg-offset-1">
            <div class="h-acc">
                <div class="h-acc__slides">
                <?php foreach ($work['work_categories'] as $category): ?>
                    <a class="h-acc__slide s-0 " href="<?= $category['work_category_url']; ?>">
                        <div class="h-acc__slide--overlay"></div>
                        <div class="acc__slide--image gatsby-image-wrapper"
                             style="position: relative; overflow: hidden;">
                            <div aria-hidden="true" style="width: 100%; padding-bottom: 66%;"></div>
                            <img aria-hidden="true"
                                 src="<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?>"
                                 alt=""
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: 50% 50%; opacity: 0; font-family: &quot;object-fit: cover; object-position: 50% 50%&quot;;">
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($category['work_category_image']); ?> 200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 2048w"
                                        sizes="(max-width: 800px) 100vw, 800px">
                                <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($category['work_category_image']); ?> 200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 2048w"
                                     src="<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?>"
                                     alt="field of work image" loading="lazy"
                                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: 50% 50%; opacity: 1; transition: none 0s ease 0s; font-family: &quot;object-fit: cover; object-position: 50% 50%&quot;;">
                            </picture>
                            <noscript>
                                <picture>
                                    <source srcset="<?= wp_get_attachment_image_url($category['work_category_image']); ?> 200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 2048w"
                                            sizes="(max-width: 800px) 100vw, 800px"/>
                                    <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px"
                                         srcset="<?= wp_get_attachment_image_url($category['work_category_image']); ?> 200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($category['work_category_image'], 'full'); ?> 2048w"
                                         src="<?= wp_get_attachment_image_url($category['work_category_image']); ?>"
                                         alt="field of work image"
                                         style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                                </picture>
                            </noscript>
                        </div>
                        <div class="acc__slide--labels">
                            <div class="acc__slide--labels-top"><?= $category['work_category_descriptor']; ?></div>
                            <div class="acc__slide--labels-bottom"><?= $category['work_category']; ?></div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                    </div>
            </div>
        </div>
    </div>
    <div id="work-carousel"></div>
    <script src="<?= AIROOM_URI ?>/dist/js/fields-of-work-carousel.js"></script>



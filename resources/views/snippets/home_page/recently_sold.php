<?php

/**
 * Template: Home Page Start Project Section
 * Controller: FrontPage
 *
 * The template is used to display the Recently Sold section on the home page
 *
 *
 * @var array $recently_sold
 *
 * @author francis@cognistx.com
 */
?>
<div class="ant-row ant-row-space-between" style="max-width: 95%; margin: auto auto 40px;"><h2
        class="mb-available-for-sale"><?= $recently_sold['recent_intro']; ?></h2>
    <div class="ant-col with-gutter-right ant-col-xs-24 ant-col-lg-12">
        <div class="is-section_header-ovelay"></div>
        <div class=" gatsby-image-wrapper"
             style="position: relative; overflow: hidden; height: 100%;">
            <div aria-hidden="true" style="width: 100%; padding-bottom: 60.5%;"></div>
            <img aria-hidden="true"
                 src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAAMABQDASIAAhEBAxEB/8QAGQAAAgMBAAAAAAAAAAAAAAAAAAUBAgQG/8QAFwEAAwEAAAAAAAAAAAAAAAAAAAECA//aAAwDAQACEAMQAAAB2SttmmhzpZ//xAAbEAACAgMBAAAAAAAAAAAAAAABAgADBBESFP/aAAgBAQABBQKzJAAyQU9CRTzCx01r7//EABQRAQAAAAAAAAAAAAAAAAAAABD/2gAIAQMBAT8BP//EABcRAAMBAAAAAAAAAAAAAAAAAAABAxH/2gAIAQIBAT8BVDWf/8QAHBAAAQMFAAAAAAAAAAAAAAAAAAESMRAhMkFR/9oACAEBAAY/AkZK9HNWTZamR//EABsQAQACAgMAAAAAAAAAAAAAAAEAETFxIUHw/9oACAEBAAE/IaCF2kphMEJ5EQdYcN5geDNT/9oADAMBAAIAAwAAABBsH//EABYRAQEBAAAAAAAAAAAAAAAAAAABEf/aAAgBAwEBPxCRj//EABYRAAMAAAAAAAAAAAAAAAAAABARIf/aAAgBAgEBPxBkD//EABwQAQACAwADAAAAAAAAAAAAAAEAESExQVGx8P/aAAgBAQABPxC9gENQd19mGyxaBrKWedQYFQoNcQYLErBAQFTdhzMrpdapXqf/2Q=="
                 alt=""
                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
            <picture>
                <source srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?> 948w"
                        sizes="(max-width: 800px) 100vw, 800px">
                <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?> 948w"
                     src="<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?>"
                     alt="image" loading="lazy"
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
            </picture>
            <noscript>
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?> 948w"
                            sizes="(max-width: 800px) 100vw, 800px"/>
                    <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?> 948w"
                         src="<?= wp_get_attachment_image_url($recently_sold['recent_image_1'],'large'); ?>"
                         alt="image"
                         style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                </picture>
            </noscript>
        </div>
        <h2 class="header-caption__section"><?= $recently_sold['recent_title_1']; ?></h2><a href="<?= $recently_sold['recent_cta_url_1']; ?>"
                                     class="ant-btn ant-btn-primary is-section_button"><span><?= $recently_sold['recent_cta_text_1']; ?></span></a>
        <div class="property-info is-section_property-info ">
            <div class="ant-row ant-row-middle" style="height: 100%; min-height: 80px;">
                <div class="ant-col ant-col-md-3">
                    <div class="ant-row ant-row-center ant-row-middle porperty-logo"
                         style="max-width: 100px; padding-left: 10px;">
                        <div class=" gatsby-image-wrapper"
                             style="position: relative; overflow: hidden; min-width: 60px;">
                            <div aria-hidden="true"
                                 style="width: 100%; padding-bottom: 100%;"></div>
                            <img aria-hidden="true"
                                 src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAIAAAAC64paAAAACXBIWXMAAAsTAAALEwEAmpwYAAACgElEQVQ4y7WU/U9SYRTH+S/6oX+irX+jrdXcWj+0VUC1NVtjMtOa5VzWgKyc+YaAlZPkJcEhoQUICAhd5E1exMt7EG8XVJDXC3bg3lVWm2vZs7uH5z7nfJ7zPec8F8rhPwzKf4dbMHC81WweA4MH+P3MNet1mMkjjvLHRCa8805nYHwiazQRx/0BbnV297a3McT2HYMRejNn77u/j6LOgUdpnaFtauC/wR21cZk8yJ+FBV6pwBx5txAYn2w1GrAuhSPAH7Z+RPoVRnn8vMNBvELwpGoF5fJSak1MIvWNPN8afrLn82WMRoKnkFWp1QnY0f/Aw2K31b5+a+/t878cDc8L02u6hPJDZt1YzWa9LI6N0VMMhY8WrKMEucvQnjsP8mLvFyFyxmhyDw5FJRK8WgVrweUO8gVpnT66ICZhaIaXzdnfQVPaNcOly5Bns5MkkRj8gHik+05CsZxcWY0vykqRSGBikoRzFquNwfQ8ZVlu3EosK6E8WZM5v2kHU313t+B0NQ7KBfeW6cpVYCCp8Nw8lIaEocJe9jMICCQ0c2eKqzxzVn+hC0xBwezW42HIIioSR8WScjKpv9hlod+EpEg4ufpReuo0Oj3zRaH4qtYAEJfLXYNDeKXqG3mR+qSGgHAiyhOAM+xvUOl4uUzCsDJfo9YwLKFSQUlBVTEYCkxNN4pFzG73j45BwduKuDPgnNJo4zIZ0cs2XMvnN6i0sFBo62E6Bx5ab3dDP8zXaf6xVxGRKCqRxpeWPGyOmUaPyWSbzF77vX6ikG24UTrAPiMZkzGHIDmrFYPZYsVstqzFAkIy+vW03gBr2MmYzWCCq05c3pP4ntuX8W+eE/gn+QY2nCkejWWZ5AAAAABJRU5ErkJggg=="
                                 alt=""
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                            <picture>
                                <source
                                    srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                    sizes="(max-width: 192px) 100vw, 192px">
                                <img sizes="(max-width: 192px) 100vw, 192px"
                                     srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                     src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                                     alt="image" loading="lazy"
                                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                            </picture>
                            <noscript>
                                <picture>
                                    <source
                                        srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                        sizes="(max-width: 192px) 100vw, 192px"/>
                                    <img loading="lazy" sizes="(max-width: 192px) 100vw, 192px"
                                         srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                         src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                                         alt="image"
                                         style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                                </picture>
                            </noscript>
                        </div>
                    </div>
                </div>
                <div class="ant-col ant-col-md-4"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;">Price
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        <?= $recently_sold['recent_price_1']; ?>
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_beds_1']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Beds
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_baths_1']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Baths
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_garage_1']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Garage
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_size_1']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">Sq.
                        Ft.
                    </div>
                </div>
                <div class="ant-col ant-col-md-4">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;">Lot
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content"><?= $recently_sold['recent_lot_1']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ant-col with-gutter-left ant-col-xs-24 ant-col-lg-12">
        <div class="is-section_header-ovelay twr"></div>
        <div class=" gatsby-image-wrapper"
             style="position: relative; overflow: hidden; height: 100%;">
            <div aria-hidden="true" style="width: 100%; padding-bottom: 66.5%;"></div>
            <img aria-hidden="true"
                src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                 alt=""
                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
            <picture>
                <source srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'full'); ?> 1500w"
                        sizes="(max-width: 800px) 100vw, 800px">
                <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'full'); ?> 1500w"
                     src="<?= wp_get_attachment_image_url($recently_sold['recent_image_2'],'large'); ?>"
                     alt="image" loading="lazy"
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
            </picture>
            <noscript>
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'full'); ?> 1500w"
                            sizes="(max-width: 800px) 100vw, 800px"/>
                    <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($recently_sold['recent_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($recently_sold['recent_image_2'], 'full'); ?> 1500w"
                         src="<?= wp_get_attachment_image_url($recently_sold['recent_image_2'],'large'); ?>"
                         alt="image"
                         style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                </picture>
            </noscript>
        </div>
        <h2 class="header-caption__section"><?= $recently_sold['recent_title_2']; ?></h2>
        <a href="<?= $recently_sold['recent_cta_url_2']; ?>"
           class="ant-btn ant-btn-primary is-section_button"><span><?= $recently_sold['recent_cta_text_2']; ?></span></a>
        <div class="property-info is-section_property-info ">
            <div class="ant-row ant-row-middle" style="height: 100%; min-height: 80px;">
                <div class="ant-col ant-col-md-3">
                    <div class="ant-row ant-row-center ant-row-middle porperty-logo"
                         style="max-width: 100px; padding-left: 10px;">
                        <div class=" gatsby-image-wrapper"
                             style="position: relative; overflow: hidden; min-width: 60px;">
                            <div aria-hidden="true"
                                 style="width: 100%; padding-bottom: 100%;"></div>
                            <img aria-hidden="true"
                                src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                                 alt=""
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                            <picture>
                                <source
                                    srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                    sizes="(max-width: 192px) 100vw, 192px">
                                <img sizes="(max-width: 192px) 100vw, 192px"
                                     srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                     src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                                     alt="image" loading="lazy"
                                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                            </picture>
                            <noscript>
                                <picture>
                                    <source
                                        srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                        sizes="(max-width: 192px) 100vw, 192px"/>
                                    <img loading="lazy" sizes="(max-width: 192px) 100vw, 192px"
                                         srcset="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?> 192w"
                                         src="<?=  AIROOM_URI . '/assets/images/home-page/House.png'; ?>"
                                         alt="image"
                                         style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                                </picture>
                            </noscript>
                        </div>
                    </div>
                </div>
                <div class="ant-col ant-col-md-4"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;">Price
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        <?= $recently_sold['recent_price_2']; ?>
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_beds_2']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Beds
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_baths_2']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Baths
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_garage_2']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">
                        Garage
                    </div>
                </div>
                <div class="ant-col ant-col-md-3"
                     style="border-right: 1px solid rgb(196, 196, 196);">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;"><?= $recently_sold['recent_size_2']; ?>
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content">Sq.
                        Ft.
                    </div>
                </div>
                <div class="ant-col ant-col-md-4">
                    <div class="ant-row ant-row-center ant-row-middle property-details-header"
                         style="width: 100%;">Lot
                    </div>
                    <div class="ant-row ant-row-center ant-row-middle property-details-content"><?= $recently_sold['recent_lot_2']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

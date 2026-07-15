<?php

/**
 * Template: Home Page Start custom_homes Section
 * Controller: FrontPage
 *
 * The template is used to display the Start custom_homes section on the home page
 *
 *
 * @var array $custom_homes
 *
 * @author francis@cognistx.com
 */
?>
<div style="margin-top:40px">
    <div class="ant-row">
        <div style="z-index:2" class="ant-col custom-homes-1 ant-col-lg-12"><h2 class="ant-typography" style="color:white">
                <?= $custom_homes['custom_homes_box_1_title']; ?></h2>
            <p style="text-align:start"><?= $custom_homes['custom_homes_box_1_description']; ?></p>
            <a href="<?= $custom_homes['custom_homes_box_1_cta_url']; ?>"><?= $custom_homes['custom_homes_box_1_cta_text']; ?></a>
        </div>
        <div style="overflow:hidden" class="ant-col custom-homes-2 ant-col-xs-24 ant-col-lg-12"><a
                    class="featured-section__link" href="<?= $custom_homes['custom_homes_box_1_cta_url']; ?>">
                <div class="custom-homes_image__wrapper">
                    <div class="image-wrapper gatsby-image-wrapper" style="position:relative;overflow:hidden">
                        <div aria-hidden="true" style="width:100%;"></div>
                        <img aria-hidden="true"
                             src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'large'); ?>"
                             alt="Airoom hinsdale"
                             style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0; transition-delay: 500ms;">
                        <picture>
                            <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'full');  ?> 1500w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'full');  ?> 1500w"
                                 src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?>"
                                 alt="Airoom hinsdale" loading="lazy"
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: opacity 500ms ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'full');  ?> 1500w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image'], 'full');  ?> 1500w"
                                     src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?>"
                                     alt="Airoom lincolnwood"
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="ant-row showroom__reverse-mobile">
        <div style="overflow:hidden" class="ant-col showroom-3 ant-col-xs-24 ant-col-lg-12"><a
                    class="featured-section__link" href="<?= $custom_homes['custom_homes_box_4_cta_url']; ?>">
                <div class="custom-homes_image__wrapper">
                    <div class="image-wrapper gatsby-image-wrapper" style="position:relative;overflow:hidden">
                        <div aria-hidden="true" style="width:100%;"></div>
                        <img aria-hidden="true"
                             src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAAMABQDASIAAhEBAxEB/8QAGQAAAgMBAAAAAAAAAAAAAAAAAAUBAgME/8QAFgEBAQEAAAAAAAAAAAAAAAAAAAEC/9oADAMBAAIQAxAAAAGm3FOTMVlf/8QAGxAAAQQDAAAAAAAAAAAAAAAAAQACAxIQESH/2gAIAQEAAQUCiOlW7oog9ox1f//EABURAQEAAAAAAAAAAAAAAAAAABAR/9oACAEDAQE/AYf/xAAWEQEBAQAAAAAAAAAAAAAAAAAAERL/2gAIAQIBAT8B0r//xAAdEAACAQQDAAAAAAAAAAAAAAABEQACEBIxIVGB/9oACAEBAAY/AtjnuGnJqNny+zP/xAAaEAEBAQADAQAAAAAAAAAAAAABEQAhMUGR/9oACAEBAAE/IZCGnKkEOtRxbEwY4VOF9NR19t//2gAMAwEAAgADAAAAEBgf/8QAFREBAQAAAAAAAAAAAAAAAAAAABH/2gAIAQMBAT8QhH//xAAVEQEBAAAAAAAAAAAAAAAAAAAREP/aAAgBAgEBPxBBP//EAB0QAQADAAEFAAAAAAAAAAAAAAEAESGRMVFxgfH/2gAIAQEAAT8QPXhb6U/JqTq37VaB65iK64FAkIMA8BLMXqMHmWkHt4yf/9k="
                             alt="page header image"
                             style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0; transition-delay: 500ms;">
                        <picture>
                            <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'full');  ?> 1500w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'full');  ?> 1500w"
                                 src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?>"
                                 alt="Airoom lincolnwood" loading="lazy"
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: opacity 500ms ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'full');  ?> 1500w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image'], 'full');  ?> 1500w"
                                     src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_3_image']); ?>"
                                     alt="Current Airoom remodel project in progress "
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                   </div>
            </a></div>
        <div style="z-index:2" class="ant-col custom-homes-4 ant-col-xs-24 ant-col-lg-12">
            <h2 class="ant-typography" style="color:black;font-weight:bold"><?= $custom_homes['custom_homes_box_4_title']; ?></h2>
            <p><?= $custom_homes['custom_homes_box_4_description']; ?></p>
            <a href="<?= $custom_homes['custom_homes_box_4_cta_url']; ?>"><?= $custom_homes['custom_homes_box_4_cta_text']; ?></a>
        </div>
    </div>
    <div class="ant-row">
        <div style="z-index:2" class="ant-col custom-homes-5 ant-col-lg-12"><h2 class="ant-typography" style="color:white">
			    <?= $custom_homes['custom_homes_box_5_title']; ?></h2>
            <p style="text-align:start"><?= $custom_homes['custom_homes_box_5_description']; ?></p>
            <a href="<?= $custom_homes['custom_homes_box_5_cta_url']; ?>"><?= $custom_homes['custom_homes_box_5_cta_text']; ?></a>
        </div>
        <div style="overflow:hidden" class="ant-col custom-homes-2 ant-col-xs-24 ant-col-lg-12"><a
                    class="featured-section__link" href="<?= $custom_homes['custom_homes_box_5_cta_url']; ?>">
                <div class="custom-homes_image__wrapper">
                    <div class="image-wrapper gatsby-image-wrapper" style="position:relative;overflow:hidden">
                        <div aria-hidden="true" style="width:100%;"></div>
                        <img aria-hidden="true"
                             src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'large'); ?>"
                             alt="Current Airoom remodel project in progress"
                             style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0; transition-delay: 500ms;">
                        <picture>
                            <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'full');  ?> 1500w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'full');  ?> 1500w"
                                 src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?>"
                                 alt="Residential Property Featuring Airoom Sign" loading="lazy"
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: opacity 500ms ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'full');  ?> 1500w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image'], 'full');  ?> 1500w"
                                     src="<?= wp_get_attachment_image_url($custom_homes['custom_homes_box_6_image']); ?>"
                                     alt="Residential Property Featuring Airoom Sign"
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

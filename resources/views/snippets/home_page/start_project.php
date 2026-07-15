<?php

/**
 * Template: Home Page Start Project Section
 * Controller: FrontPage
 *
 * The template is used to display the Start Project section on the home page
 *
 *
 * @var array $start_project
 *
 * @author francis@cognistx.com
 */
?>
<div style="margin-top:40px">
    <div class="ant-row">
        <div style="z-index:2" class="ant-col showroom-1 ant-col-lg-12"><h2 class="ant-typography" style="color:white">
                <?= $start_project['project_box_1_title']; ?></h2>
            <p style="text-align:start"><?= $start_project['project_box_1_description']; ?></h2></p>
            <button style="margin:auto" type="button" class="ant-btn ant-btn-primary"><span><?= $start_project['project_box_1_cta_text']; ?></h2></span>
            </button>
        </div>
        <div style="overflow:hidden" class="ant-col showroom-3 ant-col-xs-24 ant-col-lg-12"><a
                    class="featured-section__link" href="<?= $start_project['project_box_1_cta_url']; ?>">
                <div class="featured-section_image__wrapper">
                    <div class="image-wrapper gatsby-image-wrapper" style="position:relative;overflow:hidden">
                        <div aria-hidden="true" style="width:100%;padding-bottom:62.00000000000001%"></div>
                        <img aria-hidden="true"
                             src="<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'large'); ?>"
                             alt="page header image"
                             style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0; transition-delay: 500ms;">
                        <picture>
                            <source srcset="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'full');  ?> 1500w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'full');  ?> 1500w"
                                 src="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?>"
                                 alt="page header image" loading="lazy"
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: opacity 500ms ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'full');  ?> 1500w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_2_image'], 'full');  ?> 1500w"
                                     src="<?= wp_get_attachment_image_url($start_project['project_box_2_image']); ?>"
                                     alt="page header image"
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                    <h1 class="category-headline "><?= $start_project['project_box_2_title'] ?></h1></div>
            </a></div>
    </div>
    <div class="ant-row showroom__reverse-mobile">
        <div style="overflow:hidden" class="ant-col showroom-3 ant-col-xs-24 ant-col-lg-12"><a
                    class="featured-section__link" href="<?= $start_project['project_box_4_cta_url']; ?>">
                <div class="featured-section_image__wrapper">
                    <div class="image-wrapper gatsby-image-wrapper" style="position:relative;overflow:hidden">
                        <div aria-hidden="true" style="width:100%;padding-bottom:62.00000000000001%"></div>
                        <img aria-hidden="true"
                             src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAAMABQDASIAAhEBAxEB/8QAGQAAAgMBAAAAAAAAAAAAAAAAAAUBAgME/8QAFgEBAQEAAAAAAAAAAAAAAAAAAAEC/9oADAMBAAIQAxAAAAGm3FOTMVlf/8QAGxAAAQQDAAAAAAAAAAAAAAAAAQACAxIQESH/2gAIAQEAAQUCiOlW7oog9ox1f//EABURAQEAAAAAAAAAAAAAAAAAABAR/9oACAEDAQE/AYf/xAAWEQEBAQAAAAAAAAAAAAAAAAAAERL/2gAIAQIBAT8B0r//xAAdEAACAQQDAAAAAAAAAAAAAAABEQACEBIxIVGB/9oACAEBAAY/AtjnuGnJqNny+zP/xAAaEAEBAQADAQAAAAAAAAAAAAABEQAhMUGR/9oACAEBAAE/IZCGnKkEOtRxbEwY4VOF9NR19t//2gAMAwEAAgADAAAAEBgf/8QAFREBAQAAAAAAAAAAAAAAAAAAABH/2gAIAQMBAT8QhH//xAAVEQEBAAAAAAAAAAAAAAAAAAAREP/aAAgBAgEBPxBBP//EAB0QAQADAAEFAAAAAAAAAAAAAAEAESGRMVFxgfH/2gAIAQEAAT8QPXhb6U/JqTq37VaB65iK64FAkIMA8BLMXqMHmWkHt4yf/9k="
                             alt="page header image"
                             style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0; transition-delay: 500ms;">
                        <picture>
                            <source srcset="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'full');  ?> 1500w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'full');  ?> 1500w"
                                 src="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?>"
                                 alt="page header image" loading="lazy"
                                 style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: opacity 500ms ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source srcset="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'full');  ?> 1500w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'],  'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($start_project['project_box_3_image'], 'full');  ?> 1500w"
                                     src="<?= wp_get_attachment_image_url($start_project['project_box_3_image']); ?>"
                                     alt="page header image"
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                    <h1 class="category-headline is-custom-home">Custom Homes</h1></div>
            </a></div>
        <div style="z-index:2" class="ant-col slide-4 bg-white ant-col-xs-24 ant-col-lg-12"><img class="slide-4__dots"
                                                                                                 src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAK8AAACECAYAAADm+XuAAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAD+SURBVHgB7dkxEQIBEATBA/ug4GPQ9xIAB58yV92bjoOd1/E838fjnAs63b9195nPb7e5ptMVOgAAAAAAMjw1umrnYdMt6wAAAAAAyPDU6Kqdh023rAMAAAAAIMNTo6t2Hjbdsg4AAAAAgAxPja7aedh0yzoAAAAAADI8Nbpq52HTLesAAAAAAMjw1OiqnYdNt6wDAAAAACDDU6Ordh423bIOAAAAAIAMT42u2nnYdMs6AAAAAAAyPDW6audh0y3rAAAAAADI8NToqp2HTbesAwAAAAAgw1Ojq3YeNt2yDgAAAACADE+Nrtp52HTLOgAAAAAAMjw1umrnYdNluy/lE1PCRsAGLQAAAABJRU5ErkJggg=="
                                                                                                 alt="background">
            <h2 class="ant-typography" style="color:black;font-weight:bold">Design &amp; Build Approach</h2>
            <p>Airoom’s design-build philosophy encompasses every aspect of a home renovation project. We combine
                architecture, engineering, construction, interior design, purchasing, and financing into a coherent
                whole. All delivered at a fixed price. At Airoom, design - build means <b>we handle everything so you
                    don’t have to®</b>.</p>
            <button style="margin:auto" type="button" class="ant-btn ant-btn-primary"><span>Start your Project</span>
            </button>
        </div>
    </div>
</div>

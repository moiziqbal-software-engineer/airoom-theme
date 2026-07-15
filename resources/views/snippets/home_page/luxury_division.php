<?php

/**
 * Template: Home Page Start Project Section
 * Controller: FrontPage
 *
 * The template is used to display the Start Project section on the home page
 *
 *
 * @var array $luxury
 *
 * @author francis@cognistx.com
 */
?>
<div><img class="p-map__dots-top"
          src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAK8AAACECAYAAADm+XuAAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAD+SURBVHgB7dkxEQIBEATBA/ug4GPQ9xIAB58yV92bjoOd1/E838fjnAs63b9195nPb7e5ptMVOgAAAAAAMjw1umrnYdMt6wAAAAAAyPDU6Kqdh023rAMAAAAAIMNTo6t2Hjbdsg4AAAAAgAxPja7aedh0yzoAAAAAADI8Nbpq52HTLesAAAAAAMjw1OiqnYdNt6wDAAAAACDDU6Ordh423bIOAAAAAIAMT42u2nnYdMs6AAAAAAAyPDW6audh0y3rAAAAAADI8NToqp2HTbesAwAAAAAgw1Ojq3YeNt2yDgAAAACADE+Nrtp52HTLOgAAAAAAMjw1umrnYdNluy/lE1PCRsAGLQAAAABJRU5ErkJggg=="
          alt="dots"><img class="p-map__dots-bottom"
                          src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAK8AAACECAYAAADm+XuAAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAD+SURBVHgB7dkxEQIBEATBA/ug4GPQ9xIAB58yV92bjoOd1/E838fjnAs63b9195nPb7e5ptMVOgAAAAAAMjw1umrnYdMt6wAAAAAAyPDU6Kqdh023rAMAAAAAIMNTo6t2Hjbdsg4AAAAAgAxPja7aedh0yzoAAAAAADI8Nbpq52HTLesAAAAAAMjw1OiqnYdNt6wDAAAAACDDU6Ordh423bIOAAAAAIAMT42u2nnYdMs6AAAAAAAyPDW6audh0y3rAAAAAADI8NToqp2HTbesAwAAAAAgw1Ojq3YeNt2yDgAAAACADE+Nrtp52HTLOgAAAAAAMjw1umrnYdNluy/lE1PCRsAGLQAAAABJRU5ErkJggg=="
                          alt="dots">
    <div class="ant-row ant-row-center">
        <div class="ant-col p-map__heading-wrapper">
            <div class="ant-row">
                <div class="ant-col ant-col-offset-1 ant-col-lg-offset-3">
                    <div class="p-map__heading--sub" style="text-align: center;"><?= $luxury['luxury_heading_small']; ?>
                    </div>
                    <h2 class="ant-typography p-map__heading--main" style="text-align: center;">
	                    <?= $luxury['luxury_heading_large']; ?></h2></div>
            </div>
            <div class="ant-row p-map__heading--description-row">
                <div
                    class="ant-col p-map__heading--description ant-col-xs-24 ant-col-xs-offset-0 ant-col-lg-11 ant-col-lg-offset-3">
	                <?= $luxury['luxury_description']; ?>
                    <div class="ant-row mbsp-section__cta"><a href="<?= $luxury['luxury_cta_url']; ?>"
                                                              class="ant-btn ant-btn-primary"><span><?= $luxury['luxury_cta_text']; ?></span></a>
                    </div>
                </div>
                <div class="ant-col mbsp-section__cta-right " style="margin: auto;"><a href="/mbsp"
                                                                                       class="ant-btn ant-btn-primary"><span><?= $luxury['luxury_cta_text']; ?></span></a>
                </div>
                <div class="ant-col mbsp-section__logo" style="margin: auto; cursor: pointer;"><a
                        href="<?= $luxury['luxury_logo_url']; ?>"><img
                            src="<?= $luxury['luxury_logo']; ?>"
                            alt="logo" style="width: 280px; height: 90px;"></a></div>
            </div>
        </div>
    </div>
    <div class="ant-row ant-row-center pms__map-section">
        <div class="ant-col ant-col-xs-24 ant-col-lg-20">
            <div class="pms__map-placeholder"><a href="<?= $luxury['luxury_banner_url']; ?>">
                    <div class=" gatsby-image-wrapper"
                         style="position: relative; overflow: hidden; max-height: 500px;">
                        <div aria-hidden="true" style="width: 100%; padding-bottom: 55%;"></div>
                        <img aria-hidden="true"
                             src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAALABQDASIAAhEBAxEB/8QAFwABAQEBAAAAAAAAAAAAAAAAAAQDBf/EABUBAQEAAAAAAAAAAAAAAAAAAAIA/9oADAMBAAIQAxAAAAHKrnCbUCX/xAAaEAEAAQUAAAAAAAAAAAAAAAACAAEDEBET/9oACAEBAAEFAihKK1Fz3n//xAAXEQADAQAAAAAAAAAAAAAAAAAAAQIh/9oACAEDAQE/AVEow//EABgRAAIDAAAAAAAAAAAAAAAAAAABAgMT/9oACAECAQE/AXdJmrP/xAAXEAADAQAAAAAAAAAAAAAAAAAAICFB/9oACAEBAAY/AqaRP//EABwQAAICAgMAAAAAAAAAAAAAAAABEUEQIVGBkf/aAAgBAQABPyGpa6NJRB3A1jzFEvk//9oADAMBAAIAAwAAABCMP//EABYRAQEBAAAAAAAAAAAAAAAAAAARQf/aAAgBAwEBPxDIQ//EABYRAAMAAAAAAAAAAAAAAAAAAAEQMf/aAAgBAgEBPxCsV//EABwQAQABBQEBAAAAAAAAAAAAAAEAESExQXFRkf/aAAgBAQABPxAuD1lCrOLQBuaiagzqz5K2mVrlpQwvs//Z"
                             alt=""
                             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                        <picture>
                            <source type="image/webp" srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <source srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                    sizes="(max-width: 800px) 100vw, 800px">
                            <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                 src="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?>"
                                 alt="image" loading="lazy"
                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                        </picture>
                        <noscript>
                            <picture>
                                <source type='image/webp' srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <source srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                        sizes="(max-width: 800px) 100vw, 800px"/>
                                <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?> 200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($luxury['luxury_banner'], 'full'); ?> 6000w"
                                     src="<?= wp_get_attachment_image_url($luxury['luxury_banner']); ?>"
                                     alt="image"
                                     style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                            </picture>
                        </noscript>
                    </div>
                </a></div>
        </div>
    </div>
</div>

<?php

/**
 * Template: Home Page Start Project Section
 * Controller: FrontPage
 *
 * The template is used to display the Recently Sold section on the home page
 *
 *
 * @var array $showroom
 *
 * @author francis@cognistx.com
 */
?>
<div class="showroom" style="margin-top: 0px;">
    <div class="ant-row">
        <div class="ant-col showroom-1 ant-col-lg-12"><h2 class="ant-typography"
                                                          style="color: white;"><?= $showroom['showroom_box_1_title']; ?></h2>
            <p><?= $showroom['showroom_box_1_description']; ?></p><a href="<?= $showroom['showroom_box_1_cta_url']; ?>"
                                                                   class="ant-btn ant-btn-primary"
                                                                   style="width: 50%; margin: auto;"><span><?= $showroom['showroom_box_1_cta_text']; ?></span></a>
        </div>
        <div class="ant-col showroom-2 ant-col-xs-24 ant-col-lg-12">
            <div class="showroom__img gatsby-image-wrapper"
                 style="position: relative; overflow: hidden;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 106.5%;"></div>
                <img aria-hidden="true"
                    src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?> 698w"
                            sizes="(max-width: 698px) 100vw, 698px">
                    <img sizes="(max-width: 698px) 100vw, 698px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?> 698w"
                         src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?>"
                         alt="image" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?> 698w"
                                sizes="(max-width: 698px) 100vw, 698px"/>
                        <img loading="lazy" sizes="(max-width: 698px) 100vw, 698px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?> 698w"
                             src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_1'], 'medium_large'); ?>"
                             alt="image"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
            <div class="showroom__img gatsby-image-wrapper"
                 style="position: relative; overflow: hidden;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 88.5%;"></div>
                <img aria-hidden="true"
                    src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'full'); ?> 1451w"
                            sizes="(max-width: 800px) 100vw, 800px">
                    <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'full'); ?> 1451w"
                         src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?>"
                         alt="image" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'full'); ?> 1451w"
                                sizes="(max-width: 800px) 100vw, 800px"/>
                        <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'full'); ?> 1451w"
                             src="<?= wp_get_attachment_image_url($showroom['showroom_box_2_image_2'], 'large'); ?>"
                             alt="image"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
    </div>
    <div class="ant-row showroom__reverse-mobile">
        <div class="ant-col showroom-3 ant-col-lg-12">
            <div class=" gatsby-image-wrapper" style="position: relative; overflow: hidden;">
                <div aria-hidden="true" style="width: 100%; padding-bottom: 66.5%;"></div>
                <img aria-hidden="true"
                     src="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?>"
                     alt=""
                     style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 0;">
                <picture>
                    <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 2700w"
                            sizes="(max-width: 800px) 100vw, 800px">
                    <img sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 2700w"
                         src="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?>"
                         alt="image" loading="lazy"
                         style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; object-fit: cover; object-position: center center; opacity: 1; transition: none 0s ease 0s;">
                </picture>
                <noscript>
                    <picture>
                        <source srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 2700w"
                                sizes="(max-width: 800px) 100vw, 800px"/>
                        <img loading="lazy" sizes="(max-width: 800px) 100vw, 800px" srcset="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image']); ?> 200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'],'medium'); ?> 400w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'medium_large'); ?> 800w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?> 1200w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 1600w,
<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'full'); ?> 2700w"
                             src="<?= wp_get_attachment_image_url($showroom['showroom_box_3_image'], 'large'); ?>"
                             alt="image"
                             style="position:absolute;top:0;left:0;opacity:1;width:100%;height:100%;object-fit:cover;object-position:center"/>
                    </picture>
                </noscript>
            </div>
        </div>
        <div class="ant-col showroom-4 ant-col-lg-12"><img class="showroom-4__dots"
                                                           src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAK8AAACECAYAAADm+XuAAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAD+SURBVHgB7dkxEQIBEATBA/ug4GPQ9xIAB58yV92bjoOd1/E838fjnAs63b9195nPb7e5ptMVOgAAAAAAMjw1umrnYdMt6wAAAAAAyPDU6Kqdh023rAMAAAAAIMNTo6t2Hjbdsg4AAAAAgAxPja7aedh0yzoAAAAAADI8Nbpq52HTLesAAAAAAMjw1OiqnYdNt6wDAAAAACDDU6Ordh423bIOAAAAAIAMT42u2nnYdMs6AAAAAAAyPDW6audh0y3rAAAAAADI8NToqp2HTbesAwAAAAAgw1Ojq3YeNt2yDgAAAACADE+Nrtp52HTLOgAAAAAAMjw1umrnYdNluy/lE1PCRsAGLQAAAABJRU5ErkJggg=="
                                                           alt="background"><!--<a
                href="https://www.google.com/maps/place/6825+Lincoln+Ave,+Lincolnwood,+IL+60712/@42.005226,-87.7326997,17z/data=!3m1!4b1!4m5!3m4!1s0x880fce5a6a2965fb:0x6426f40bc28e5fe9!8m2!3d42.005226!4d-87.730511"
                target="blank" rel="noopener" style="color: white;">-->
                <a
                        href="https://www.google.com/maps/place/<?= $showroom['showroom_box_4_address']; ?>"
                        target="blank" rel="noopener" style="color: white;">
                <div class="showroom__contact">
                    <div class="showroom__contact--icon"><img
                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzEiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA3MSA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIzLjMgMzAuMzAwM0wxMS41IDM1LjUwMDNMMiA1Ni40MDAzTDE5IDQ4LjgwMDNMMzUuOCA1OC4zMDAzVjQ4LjIwMDMiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8cGF0aCBkPSJNMjMuNCAzNy4zOTk5TDE5IDQ4Ljc5OTkiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik00OC40MDA4IDMwLjIwMDJMNjAuMTAwOCAzNS41MDAyTDY5LjUwMDggNTYuNDAwMkw1Mi42MDA4IDQ4LjgwMDJMMzUuODAwOCA1OC4zMDAyIiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTQ4LjE5OTIgMzcuMzk5OUw1Mi41OTkyIDQ4Ljc5OTkiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik00OC44MDA4IDE0LjMwMDFDNDguODAwOCAyMS41MDAxIDM1LjgwMDggNDMuNDAwMSAzNS44MDA4IDQzLjQwMDFDMzUuODAwOCA0My40MDAxIDIyLjgwMDggMjEuNTAwMSAyMi44MDA4IDE0LjMwMDFDMjIuODAwOCA3LjEwMDA4IDI4LjYwMDggMS4zMDAwOCAzNS44MDA4IDEuMzAwMDhDNDMuMDAwOCAxLjIwMDA4IDQ4LjgwMDggNy4xMDAwOCA0OC44MDA4IDE0LjMwMDFaIiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTQyLjQ5OTYgMTQuM0M0Mi40OTk2IDE4IDM5LjQ5OTYgMjEgMzUuNzk5NiAyMUMzMi4wOTk2IDIxIDI5LjA5OTYgMTggMjkuMDk5NiAxNC4zQzI5LjA5OTYgMTAuNiAzMi4wOTk2IDcuNjAwMDEgMzUuNzk5NiA3LjYwMDAxQzM5LjQ5OTYgNy41MDAwMSA0Mi40OTk2IDEwLjYgNDIuNDk5NiAxNC4zWiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=">
                    </div>
                    <div class="showroom__contact--title">Address</div>
                    <div class="showroom__contact--description"><?= $showroom['showroom_box_4_address']; ?></div>
                </div>
            </a><a href="mailto:<?= $showroom['showroom_box_4_email']; ?>" class="showroom__contact">
                <div class="showroom__contact--icon"><img
                        src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTkiIGhlaWdodD0iNDQiIHZpZXdCb3g9IjAgMCA1OSA0NCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTU2LjkgMzkuMTAwMkM1Ni45IDQwLjcwMDIgNTUuNiA0Mi4xMDAyIDUzLjkgNDIuMTAwMkg1QzMuNCA0Mi4xMDAyIDIgNDAuNzAwMiAyIDM5LjEwMDJWNS4yMDAyQzIgMy41MDAyIDMuNCAyLjIwMDIgNSAyLjIwMDJINTMuOUM1NS42IDIuMjAwMiA1Ni45IDMuNTAwMiA1Ni45IDUuMjAwMlYzOS4xMDAyWiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik0xNi4yMDA4IDI1LjgwMDNMMy44MDA3OCA0MC42MDAzIiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8cGF0aCBkPSJNNDIuODAwOCAyNS44MDAzTDU1LjIwMDggNDAuNjAwMyIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTMuMDk5NjEgMy4zMDAyTDI5LjU5OTYgMjMuNzAwMkw1NS43OTk2IDMuMjAwMiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPC9zdmc+Cg==">
                </div>
                <div class="showroom__contact--title">Email</div>
                <div class="showroom__contact--description">
                    <div><?= $showroom['showroom_box_4_email']; ?></div>
                </div>
            </a><a href="tel:+1<?= str_replace(['(',')','-',' '], '',$showroom['showroom_box_4_phone']); ?>" class="showroom__contact" data-ctm-watch-id="13"
                   data-ctm-tracked="1" data-observe="1" data-ctm-remark="1">
                <div class="showroom__contact--icon"><img
                        src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTciIGhlaWdodD0iNTciIHZpZXdCb3g9IjAgMCA1NyA1NyIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTMxLjI1NzggMTIuMjAwMkMzNC40NTc4IDEyLjMwMDIgMzcuNjU3OCAxMy41MDAyIDQwLjA1NzggMTYuMDAwMkM0Mi41NTc4IDE4LjQwMDIgNDMuODU3OCAyMS42MDAyIDQzLjk1NzggMjQuOTAwMiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIi8+CjxwYXRoIGQ9Ik0zMS40NTcgNUMzNi40NTcgNS4xIDQxLjM1NyA3LjEgNDUuMTU3IDEwLjhDNDguOTU3IDE0LjYgNTAuOTU3IDE5LjQgNTEuMTU3IDI0LjQiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIvPgo8cGF0aCBkPSJNNTAuNjU2MiA1Mi4wMDAyTDM5LjY1NjIgNDQuNzAwMiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIi8+CjxwYXRoIGQ9Ik0xMi4yNTY4IDE3LjRMNC45NTY4IDYuNTAwMDVDNC40NTY4IDYuOTAwMDUgNC4xNTY4IDcuMjAwMDUgNC4xNTY4IDcuMjAwMDVDMS40NTY4IDkuNjAwMDUgMi4wNTY4IDExLjggMi4wNTY4IDExLjhDMy44NTY4IDI0LjggMTcuNTU2OCAzNy4zMDAxIDE4LjY1NjggMzguNDAwMUMyMC4wNTY4IDM5LjcwMDEgMzIuMjU2OCA1My4xIDQ1LjI1NjggNTVDNDUuMjU2OCA1NSA0Ny4zNTY4IDU1LjYwMDEgNDkuODU2OCA1Mi45MDAxTDUwLjY1NjggNTIuMUM1MS41NTY4IDUwLjkgNTQuNzU2OCA0Ni43IDU0Ljg1NjggNDZDNTQuODU2OCA0NiA1NS4xNTY4IDQ0LjYgNTMuNTU2OCA0My41TDQzLjk1NjggMzdDNDMuOTU2OCAzNyA0Mi4yNTY4IDM1LjUgMzkuOTU2OCAzNi44TDM0LjE1NjggNDBDMzQuMTU2OCA0MCAyOC4zNTY4IDM1LjQgMjUuMTU2OCAzMS45QzIxLjY1NjggMjguNyAxNy4wNTY4IDIyLjkgMTcuMDU2OCAyMi45TDIwLjI1NjggMTcuMUMyMS41NTY4IDE0LjcgMjAuMDU2OCAxMy4xIDIwLjA1NjggMTMuMUwxMy42NTY4IDMuNTAwMDVDMTIuNTU2OCAxLjkwMDA1IDExLjE1NjggMi4yMDAwNSAxMS4xNTY4IDIuMjAwMDVDMTAuNDU2OCAyLjIwMDA1IDkuMTU2OCAzLjAwMDA1IDcuOTU2OCA0LjAwMDA1IiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiLz4KPC9zdmc+Cg==">
                </div>
                <div class="showroom__contact--title">Phone</div>
                <div class="showroom__contact--description">
                    <div data-ctm-watch-id="11" data-ctm-tracked="1" data-observe="1"
                         data-observer-id="5"><?= $showroom['showroom_box_4_phone']; ?>
                    </div>
                </div>
            </a><!--<a
                href="https://www.google.com/maps/place/6825+Lincoln+Ave,+Lincolnwood,+IL+60712/@42.005226,-87.7326997,17z/data=!3m1!4b1!4m5!3m4!1s0x880fce5a6a2965fb:0x6426f40bc28e5fe9!8m2!3d42.005226!4d-87.730511"
                target="blank" rel="noopener" style="color: white;">-->
                <a
                        href="https://www.google.com/maps/place/<?= $showroom['showroom_box_4_hinsdale_address']; ?>"
                        target="blank" rel="noopener" style="color: white;">
                <div class="showroom__contact">
                    <div class="showroom__contact--icon"><img
                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzEiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA3MSA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIzLjMgMzAuMzAwM0wxMS41IDM1LjUwMDNMMiA1Ni40MDAzTDE5IDQ4LjgwMDNMMzUuOCA1OC4zMDAzVjQ4LjIwMDMiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgo8cGF0aCBkPSJNMjMuNCAzNy4zOTk5TDE5IDQ4Ljc5OTkiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik00OC40MDA4IDMwLjIwMDJMNjAuMTAwOCAzNS41MDAyTDY5LjUwMDggNTYuNDAwMkw1Mi42MDA4IDQ4LjgwMDJMMzUuODAwOCA1OC4zMDAyIiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTQ4LjE5OTIgMzcuMzk5OUw1Mi41OTkyIDQ4Ljc5OTkiIHN0cm9rZT0iI2IwMjAyMyIgc3Ryb2tlLXdpZHRoPSIyLjUiIHN0cm9rZS1taXRlcmxpbWl0PSIxMCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+CjxwYXRoIGQ9Ik00OC44MDA4IDE0LjMwMDFDNDguODAwOCAyMS41MDAxIDM1LjgwMDggNDMuNDAwMSAzNS44MDA4IDQzLjQwMDFDMzUuODAwOCA0My40MDAxIDIyLjgwMDggMjEuNTAwMSAyMi44MDA4IDE0LjMwMDFDMjIuODAwOCA3LjEwMDA4IDI4LjYwMDggMS4zMDAwOCAzNS44MDA4IDEuMzAwMDhDNDMuMDAwOCAxLjIwMDA4IDQ4LjgwMDggNy4xMDAwOCA0OC44MDA4IDE0LjMwMDFaIiBzdHJva2U9IiNiMDIwMjMiIHN0cm9rZS13aWR0aD0iMi41IiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTQyLjQ5OTYgMTQuM0M0Mi40OTk2IDE4IDM5LjQ5OTYgMjEgMzUuNzk5NiAyMUMzMi4wOTk2IDIxIDI5LjA5OTYgMTggMjkuMDk5NiAxNC4zQzI5LjA5OTYgMTAuNiAzMi4wOTk2IDcuNjAwMDEgMzUuNzk5NiA3LjYwMDAxQzM5LjQ5OTYgNy41MDAwMSA0Mi40OTk2IDEwLjYgNDIuNDk5NiAxNC4zWiIgc3Ryb2tlPSIjYjAyMDIzIiBzdHJva2Utd2lkdGg9IjIuNSIgc3Ryb2tlLW1pdGVybGltaXQ9IjEwIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo=">
                    </div>
                    <div class="showroom__contact--title">Hinsdale Showroom</div>
                    <div class="showroom__contact--description"><?= $showroom['showroom_box_4_hinsdale_address']; ?></div>
                </div>
            </a></div>
    </div>
</div>

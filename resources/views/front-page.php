<?php
/**
* Template Name: Front Page
* Controller:  FrontPage
*
* Variable in this template are made accessible from the providing controller.
* Look in listed controller to update variable that are not created directly in this file.
*
* @var array $meta
* @var array $signature
* @var array $featured
* @var array $start_project
* @var array $luxury
* @var array $work
* @var array $heritage
* @var array $recently_sold
* @var array $showroom
* @var array $banner
 * @var array $banner_info
* @var array $advantage
* @var array $custom_homes
*
* @author francis@cognistx.com
*/

airoom_template_part('includes.header'); ?>

<div style="outline:none" tabindex="-1" id="gatsby-focus-wrapper">
    <section class="ant-layout full-size">
        <!-- Header -->
        <?php airoom_template_part('snippets.globals.header', false); ?>

        <main class="ant-layout-content airoom-content" style="overflow: auto;" id="top">

            <!-- Banner section -->
            <?php airoom_template_part('snippets.home_page.banner', false, ['banner_images' => $banner, 'banner_info' => $banner_info]); ?>
            <section class="inner-content-wrapper">
                <!-- Signature section -->





                <!-- start project -->
<!--                --><?php //airoom_template_part('snippets.home_page.start_project', false, ['start_project' => $start_project]); ?>

                <section>

                    <!-- airoom advantage -->
                    <?php airoom_template_part('snippets.home_page.airoom_advantage', false, ['advantage' => $advantage]); ?>

                    <!-- luxury division -->
<!--                    --><?php //airoom_template_part('snippets.home_page.luxury_division', false, ['luxury' => $luxury]); ?>


                    <!-- Field of work -->
                    <?php airoom_template_part('snippets.home_page.field_of_work', false, ['work' => $work]); ?>

                    <!-- Custom Homes -->
                    <?php airoom_template_part('snippets.home_page.custom_homes', false, ['custom_homes' => $custom_homes]); ?>

                    <!-- featured section -->
	                <?php airoom_template_part('snippets.home_page.featured', false, ['featured' => $featured]); ?>

                    <!-- Heritage -->
<!--                    --><?php //airoom_template_part('snippets.home_page.heritage', false, ['heritage' => $heritage]); ?>

                    <!-- Recently Sold -->
<!--                    --><?php //airoom_template_part('snippets.home_page.recently_sold', false, ['recently_sold' => $recently_sold]); ?>

                    <!-- testimonials -->
<!--                    --><?php //airoom_template_part('snippets.home_page.testimonials', false); ?>

                    <!-- Map -->
<!--                    --><?php //airoom_template_part('snippets.home_page.map', false); ?>

                    <!-- showroom -->
<!--                    --><?php //airoom_template_part('snippets.home_page.showroom', false, ['showroom' => $showroom]); ?>

                    <!--<div class="test" data-form-block-id="aa8a0476-fb36-ee11-bdf4-6045bd0069ae"></div> <script src="https://mktdplp102cdn.azureedge.net/public/latest/js/form-loader.js?v=1.84.2007"></script> <div id="dZxMNxcVP1XHwbElPAmY_Yq4l7wf6uAJUo3YrW8GIH0w"></div><script src="https://mktdplp102cdn.azureedge.net/public/latest/js/ws-tracking.js?v=1.84.2007"></script><div class="d365-mkt-config" style="display:none" data-website-id="ZxMNxcVP1XHwbElPAmY_Yq4l7wf6uAJUo3YrW8GIH0w" data-hostname="a0f9a1b7d98a426788744d301fe7d101.svc.dynamics.com"></div>
                    <div data-form-block-id="8fad09a6-9837-ee11-bdf4-6045bd0069ae"></div> <script src="https://mktdplp102cdn.azureedge.net/public/latest/js/form-loader.js?v=1.84.2007"></script> <div id="drgfSYQiHIK9cX3uePGSX9Bex8PAjn38BLuJx8zRo2Os"></div><script src="https://mktdplp102cdn.azureedge.net/public/latest/js/ws-tracking.js?v=1.84.2007"></script><div class="d365-mkt-config" style="display:none" data-website-id="rgfSYQiHIK9cX3uePGSX9Bex8PAjn38BLuJx8zRo2Os" data-hostname="a0f9a1b7d98a426788744d301fe7d101.svc.dynamics.com"></div>
-->

                </section>
            </section>
            <div class="scroll-to-top"><a class="" href="#top"><img
                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CgogPGc+CiAgPHRpdGxlPmJhY2tncm91bmQ8L3RpdGxlPgogIDxyZWN0IGZpbGw9Im5vbmUiIGlkPSJjYW52YXNfYmFja2dyb3VuZCIgaGVpZ2h0PSI0MDIiIHdpZHRoPSI1ODIiIHk9Ii0xIiB4PSItMSIvPgogPC9nPgogPGc+CiAgPHRpdGxlPkxheWVyIDE8L3RpdGxlPgogIDxwYXRoIHRyYW5zZm9ybT0icm90YXRlKDkwIDE2LjM1MDAwMDM4MTQ2OTczLDE1Ljk3NTAwMDM4MTQ2OTcyOCkgIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZT0iI2ZmZmZmZiIgZmlsbD0ibm9uZSIgaWQ9InN2Z18yIiBkPSJtMTIuMywyNS42Yy0wLjQsMCAtMC44LC0wLjEgLTEuMSwtMC40Yy0wLjYsLTAuNiAtMC42LC0xLjUgMCwtMi4xbDcuMSwtNy4xbC03LjEsLTcuMWMtMC42LC0wLjYgLTAuNiwtMS41IDAsLTIuMWMwLjYsLTAuNiAxLjUsLTAuNiAyLjEsMGw4LjIsOC4yYzAuNiwwLjYgMC42LDEuNSAwLDIuMWwtOC4yLDguMmMtMC4zLDAuMSAtMC42LDAuMyAtMSwwLjN6IiBjbGFzcz0ic3QwIi8+CiA8L2c+Cjwvc3ZnPg=="></a>
            </div>
        </main>
        <!-- Footer -->
        <?php airoom_template_part('snippets.globals.footer', false); ?>
    </section>
</div>

<?php airoom_template_part('includes.footer'); ?>


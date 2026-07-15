<?php
/**
 * Template Name:  Page
 * Controller:  Page
 *
 * Variable in this template are made accessible from the providing controller.
 * Look in listed controller to update variable that are not created directly in this file.
 *
 * @var array $banner
 * @var array $banner_info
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
            <?php airoom_template_part('snippets.page.banner', false, ['banner_images' => $banner, 'banner_info' => $banner_info]); ?>
            <section class="inner-content-wrapper" id="page">
                <div class="ant-row">
                    <div class="ant-col-24 page">
                        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

                            <?php the_content(); ?>

                        <?php endwhile; endif; ?>
                    </div>
                </div>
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

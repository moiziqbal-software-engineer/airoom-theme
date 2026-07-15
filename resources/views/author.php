<?php

/**

 * Controller: Home

 *

 * Generic WP page template for displaying the blog page

 *

 * @var string $title

 * @var array $cat

 * @var string $gravatar

 * @var string $job_title

 *

 * @author erik@brightthought.co

 */

global $posts, $airoom_opt;



airoom_template_part('includes.header');

?>



<script>

    let loadMobileForm;

</script>



<?php airoom_template_part('snippets.globals.header', false); ?>

<main role="main" id="top">

    <div class="author-top" style="background-color: <?= !empty($airoom_opt['author_banner_color']) ? $airoom_opt['author_banner_color'] : '#191441'; ?>">

        <div class="wrap container-fluid inner-content-wrapper">

            <div class="ant-row">

                <div class="ant-col-md-6">

                    <div class="author-image">

                        <?= $gravatar; ?>

                    </div>

                </div>

                <div class="ant-col-md-18 author-meta">

                    <h3><?= get_the_author(); ?>

                    <?php if($job_title) {

                        echo " - ".$job_title;

                    }

                    ?>

                    </h3>

                    <div class="author-description">

                        <?= wpautop(get_the_author_meta('description')); ?>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <section class="inner-content-wrapper">



    <!-- Page Break -->

    <div class="container-fluid wrap page-break">

        <div class="ant-row">

            <div class="ant-col-24">

                <div class="recent-posts-text">

                    Recent Posts

                </div>

            </div>

            <div class="ant-col-24 categories" id="category-js-dropdown">

                <div class="category-links">

                    <?php if ( count($cat) )  : ?>

                        <ul>

                            <?php foreach ( $cat as $k => $c ) : ?>

                                <li>

                                    <?php if ( $k === 0 ) : ?>

                                        <span><?= $c['name']; ?></span>

                                    <?php else : ?>

                                        <a href="<?= $c['link']; ?>"><?= $c['name']; ?></a>

                                    <?php endif; ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>





    <div class="container-fluid wrap">

        <div class="ant-row">

            <div class="ant-col">

                <div class="blog-post-grid ant-row">

                    <?php foreach($posts as $k => $p) : $GLOBALS['post'] = $p; ?>

                        <?php airoom_template_part('snippets.blog.index', false, ['post' => $p]); ?>

                    <?php endforeach; ?>

                </div>



                <div id="pagination" class="pagination">

                    <?php the_posts_pagination([ 'mid_size' => 10, 'prev_text' => __('Previous', 'airoom'), 'next_text' => __('Next', 'airoom')]); ?>

                </div>

            </div>

        </div>

    </div>

    </section>

    <div class="scroll-to-top"><a class="" href="#top"><img

                    src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CgogPGc+CiAgPHRpdGxlPmJhY2tncm91bmQ8L3RpdGxlPgogIDxyZWN0IGZpbGw9Im5vbmUiIGlkPSJjYW52YXNfYmFja2dyb3VuZCIgaGVpZ2h0PSI0MDIiIHdpZHRoPSI1ODIiIHk9Ii0xIiB4PSItMSIvPgogPC9nPgogPGc+CiAgPHRpdGxlPkxheWVyIDE8L3RpdGxlPgogIDxwYXRoIHRyYW5zZm9ybT0icm90YXRlKDkwIDE2LjM1MDAwMDM4MTQ2OTczLDE1Ljk3NTAwMDM4MTQ2OTcyOCkgIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZT0iI2ZmZmZmZiIgZmlsbD0ibm9uZSIgaWQ9InN2Z18yIiBkPSJtMTIuMywyNS42Yy0wLjQsMCAtMC44LC0wLjEgLTEuMSwtMC40Yy0wLjYsLTAuNiAtMC42LC0xLjUgMCwtMi4xbDcuMSwtNy4xbC03LjEsLTcuMWMtMC42LC0wLjYgLTAuNiwtMS41IDAsLTIuMWMwLjYsLTAuNiAxLjUsLTAuNiAyLjEsMGw4LjIsOC4yYzAuNiwwLjYgMC42LDEuNSAwLDIuMWwtOC4yLDguMmMtMC4zLDAuMSAtMC42LDAuMyAtMSwwLjN6IiBjbGFzcz0ic3QwIi8+CiA8L2c+Cjwvc3ZnPg=="></a>

    </div>

</main>



<?php airoom_template_part('snippets.globals.footer', false); ?>

<?php airoom_template_part('includes.footer'); ?>


<?php

/**

 *

 * Template Name: Legacy Template

 *

 * @var string $display

 * @var array $meta

 *

 * @author erik@brightthought.co

 */

global $blogpage;



airoom_template_part('includes.header');

?>



<main role="main" class="single-post-template-legacy">

    <article class="airoom-blog-single wrap container-fluid">

        <div class="row">

            <div class="col-md-10 offset-md-1">

                <?php if(have_posts()) : the_post(); ?>

                    <div class="single-image" style="background-image:url(<?= get_the_post_thumbnail_url(); ?>)"></div>



                    <?php the_title('<h3>', '</h3>'); ?>



                    <div class="single-meta">

                        <div class="date"><?= get_the_date('F j, Y'); ?></div>

                        <div class="author"><?php the_author(); ?></div>

                        <?php if(!empty($meta['read_time'])) : ?>

                            <div class="read_time">Reading Time: <?= $meta['read_time']; ?> minute<?= (int) $meta['read_time'] > 1 ? 's' : ''; ?></div>

                        <?php endif; ?>

                    </div>



                    <?php the_content(); ?>



                    <div class="social-share">

                        <a href="<?= generate_share_link('facebook', get_the_permalink()); ?>" class="social-click"><i class="fab fa-facebook-square"></i></a>

                        <a href="<?= generate_share_link('twitter', get_the_permalink(), get_the_title()); ?>" class="social-click"><i class="fab fa-twitter-square"></i></a>

                        <a href="<?= generate_share_link('linkedin', get_the_permalink(), get_the_title()); ?>" class="social-click"><i class="fab fa-linkedin"></i></a>

                        <a href="<?= generate_share_link('email', get_the_permalink(), get_the_title()); ?>"><i class="fas fa-envelope-square"></i></a>

                    </div>



                    <div class="back-to-blog">

                        <a href="<?= get_the_permalink($blogpage); ?>">

                            <i class="fas fa-caret-left"></i> Back to Blog

                        </a>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </article>

</main>



<?php airoom_template_part('includes.footer'); ?>


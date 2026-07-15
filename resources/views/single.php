<?php
/**
 * Name: Blog Post Template
 * Controller: Home
 *
 * @var array $meta
 * @var array $tags
 * @var WP_Query $related
 * @var var $author
 */
global $airoom_opt;
airoom_template_part('includes.header');
?>

<script>
    let loadMobileForm;
</script>

<?php airoom_template_part('snippets.globals.header', false); ?>
<main role="main" class="single-post-template" id="top">
    <div class="post-header">
        <div class="post-header-image" style="background-image:url(<?= get_the_post_thumbnail_url(get_the_ID()); ?>)">
            <div class="wrap container-fluid">
                <div class="ant-row">
                    <div class="ant-col">
                        <div class="post-header-image-text">
                            <h1><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><?php the_title(); ?></a></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="inner-content-wrapper">
    <article class="airoom-blog-single wrap container-fluid">
        <div class="ant-row">
            <div class="ant-col-md-8 single-meta-column post">
                <!-- Post Meta Data -->
                <div class="ant-row meta-top-data">
                    <div class="ant-col">
                        <div class="column-left">
                            <div class="date"><?= get_the_date('M j Y', get_the_ID()); ?></div>
                            <div class="author"><?= get_the_author_meta('display_name', $author); ?></div>
                        </div>

                        <div class="column-right">
							<?php if(!empty($meta['read_time'])) : ?>
                                <div class="read_time"><i class="far fa-clock"></i> <?= $meta['read_time']; ?> MIN</div>
							<?php endif; ?>

							<?php airoom_template_part('snippets.blog.social-share'); ?>
                        </div>
                    </div>
                </div>

                <!-- Related Posts -->
                <div class="ant-row related-posts">
                    <div class="ant-col">
                        <span>Related Posts</span>

						<?php if ( $related->have_posts() ) : while ( $related->have_posts() ) : $related->the_post();
							$m = get_post_meta(get_the_ID(), 'airoom', true); ?>
                            <div class="related-post-item">
                                <div class="related-post-thumbnail"><?php the_post_thumbnail('post-thumbnail'); ?></div>
                                <a href="<?php the_permalink(); ?>"><?php the_title('<span>', '</span>'); ?></a>

                                <div class="related-post-item-meta">
                                    <div class="date"><?= get_the_date('M j, Y', get_the_ID()); ?></div>

									<?php if(!empty($m['read_time'])) : ?>
                                        <div class="read_time"><i class="far fa-clock"></i> <?= $m['read_time']; ?> MIN</div>
									<?php endif; ?>
                                </div>
                            </div>
						<?php endwhile; wp_reset_query(); endif; ?>
                    </div>
                </div>

                <!-- Post Tags -->
                <div class="post-tags">
                    <span>Tags</span>

                    <div class="tags-container">
						<?php foreach ( $tags as $l => $n ) : ?>
                            <a href="<?= $l; ?>"><?= $n; ?></a>
						<?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="ant-col-md-16 single-content-section post">
				<?php the_content(); ?>
            </div>

            <!-- Comment Section -->
            <div class="ant-col-24 single-comments-section post">
				<?php /*comments_template('/views/comments.php'); */?>

                <!-- Related Posts -->
                <div class="ant-row related-posts-mobile">
                    <div class="ant-col">
                        <h3>Related Posts</h3>

						<?php if ( $related->have_posts() ) : while ( $related->have_posts() ) : $related->the_post();
							$m = get_post_meta(get_the_ID(), 'airoom', true); ?>
                            <div class="related-post-item">
                                <a href="<?php the_permalink(); ?>"><?php the_title('<span>', '</span>'); ?></a>

                                <div class="related-post-item-meta">
                                    <div class="date"><?= get_the_date('M j, Y', get_the_ID()); ?></div>

									<?php if(!empty($m['read_time'])) : ?>
                                        <div class="read_time"><i class="far fa-clock"></i> <?= $m['read_time']; ?> MIN</div>
									<?php endif; ?>
                                </div>
                            </div>
						<?php endwhile; wp_reset_query(); endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </article>
    </section>
    <div class="scroll-to-top"><a class="" href="#top"><img
                    src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CgogPGc+CiAgPHRpdGxlPmJhY2tncm91bmQ8L3RpdGxlPgogIDxyZWN0IGZpbGw9Im5vbmUiIGlkPSJjYW52YXNfYmFja2dyb3VuZCIgaGVpZ2h0PSI0MDIiIHdpZHRoPSI1ODIiIHk9Ii0xIiB4PSItMSIvPgogPC9nPgogPGc+CiAgPHRpdGxlPkxheWVyIDE8L3RpdGxlPgogIDxwYXRoIHRyYW5zZm9ybT0icm90YXRlKDkwIDE2LjM1MDAwMDM4MTQ2OTczLDE1Ljk3NTAwMDM4MTQ2OTcyOCkgIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZT0iI2ZmZmZmZiIgZmlsbD0ibm9uZSIgaWQ9InN2Z18yIiBkPSJtMTIuMywyNS42Yy0wLjQsMCAtMC44LC0wLjEgLTEuMSwtMC40Yy0wLjYsLTAuNiAtMC42LC0xLjUgMCwtMi4xbDcuMSwtNy4xbC03LjEsLTcuMWMtMC42LC0wLjYgLTAuNiwtMS41IDAsLTIuMWMwLjYsLTAuNiAxLjUsLTAuNiAyLjEsMGw4LjIsOC4yYzAuNiwwLjYgMC42LDEuNSAwLDIuMWwtOC4yLDguMmMtMC4zLDAuMSAtMC42LDAuMyAtMSwwLjN6IiBjbGFzcz0ic3QwIi8+CiA8L2c+Cjwvc3ZnPg=="></a>
    </div>
</main>


<?php airoom_template_part('snippets.globals.footer', false); ?>
<?php airoom_template_part('includes.footer'); ?>

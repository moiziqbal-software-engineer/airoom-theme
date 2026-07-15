<?php
/**
 * Controller: Home
 *
 * Generic WP page template for displaying the blog page
 *
 * @var string $title
 * @var array $cat
 *
 * @author francis@cognistx.com
 */
global $posts;

airoom_template_part( 'includes.header' );
?>
<script>
    let loadMobileForm;
</script>

<?php airoom_template_part('snippets.globals.header', false); ?>
<main role="main" id="top">
    <!-- The top blog post -->
	<?php $count = 0;
	if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

		<?php
		$meta = get_post_meta( get_the_ID(), 'airoom', true );
		if ( $count === 0 ) : ?>

            <div class="blog-top-post">
                <div class="top-post-image"
                     style="background-image:url(<?= get_the_post_thumbnail_url( get_the_ID() ); ?>)">
                    <div class="wrap container-fluid">
                        <div class="ant-row">
                            <div class="ant-col">
                                <div class="top-post-image-text">
                                    <div class="top-post-image-tag">Featured</div>
                                    <h2><a href="<?php the_permalink(); ?>"
                                           title="<?php the_title(); ?>"><?php the_title(); ?></a></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

		<?php endif;
		break; endwhile; endif; ?>

    <!-- Page Break -->
    <section class="inner-content-wrapper">
        <div class="blog-top-post">
            <div class="top-post-text">
                <div class="container-fluid wrap">
                    <div class="ant-row">
                        <div class="ant-col-md-6">
                            <div class="column-left">
                                <div class="date"><?= get_the_date( 'M j Y' ); ?></div>
                                <div class="author"><?php the_author_meta( 'display_name' ); ?></div>
                            </div>

                            <div class="column-right">
								<?php if ( ! empty( $meta['read_time'] ) ) : ?>
                                    <div class="read_time"><i class="far fa-clock"></i> <?= $meta['read_time']; ?> MIN
                                    </div>
								<?php endif; ?>

								<?php airoom_template_part( 'snippets.blog.social-share' ); ?>
                            </div>
                        </div>
                        <div class="ant-col-md-16 offset-md-1">
                            <div class="excerpt">
								<?php the_excerpt(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid wrap page-break">
                <div class="ant-row">
                    <div class="ant-col-24 recent">
                        <div class="recent-posts-text">
                            Recent Posts
                        </div>
                    </div>
                    <div class="ant-col-24 categories" id="category-js-dropdown">
                        <div class="category-links">
							<?php if ( count( $cat ) )  : ?>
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
							<?php foreach ( $posts as $k => $p ) : if ( $k === 0 ) {
								continue;
							}
								$post            = $p;
								$GLOBALS['post'] = $post; ?>
								<?php airoom_template_part( 'snippets.blog.index', false, [ 'post' => $post ] ); ?>
							<?php endforeach; ?>
                        </div>

                        <div id="pagination" class="pagination">
							<?php the_posts_pagination( [
								'mid_size'  => 10,
								'prev_text' => __( 'Previous', 'airoom' ),
								'next_text' => __( 'Next', 'airoom' )
							] ); ?>
                        </div>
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

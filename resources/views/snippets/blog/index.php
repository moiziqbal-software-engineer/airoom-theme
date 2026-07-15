<?php
/**
 * Template: Blog Single Post Template
 * Controller: Home
 *
 * The template is used to display the about section of the blog page
 *
 * @var $post
 *
 * @author francis@cognist.com
 */

$meta = get_post_meta(get_the_ID(), 'airoom', true);
?>
<article class="blog-single-post ant-col-md-8">
    <div class="blog-image" style="background-image:url(<?= get_the_post_thumbnail_url($post->ID); ?>)"></div>

    <h3><a href="<?= get_the_permalink(get_the_ID()); ?>" title="<?= get_the_title(get_the_ID()); ?>"><?= get_the_title(get_the_ID()); ?></a></h3>

    <div class="post-data">
        <div class="date"><?= date('M j Y', strtotime(get_the_date('',get_the_ID()))); ?></div>
        <div class="author"><?= get_the_author_meta('display_name', get_the_author(get_the_ID())); ?></div>
    </div>

    <div class="post-read-share">
		<?php if(!empty($meta['read_time'])) : ?>
            <div class="read_time"><i class="far fa-clock"></i> <?= $meta['read_time']; ?> MIN</div>
		<?php endif; ?>

	    <?php airoom_template_part('snippets.blog.social-share'); ?>
    </div>


    <div class="excerpt">
		<?= get_the_excerpt(get_the_ID()); ?>
    </div>
</article>

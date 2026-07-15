<?php airoom_template_part('includes.header'); ?>
	<main id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<section class="wrap container-fluid">
			<div class="ant-row">
				<div class="ant-col-24">
					<?php if(have_posts() ) : while(have_posts() ) : the_post(); ?>

						<?php the_content(); ?>

					<?php endwhile; endif; ?>
				</div>
			</div>
		</section>
	</main>
<?php airoom_template_part('includes.footer'); ?>

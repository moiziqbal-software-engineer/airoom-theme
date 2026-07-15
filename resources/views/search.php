<?php
airoom_template_part('includes.header');

global $airoom_opt;
?>

<script>
    let loadMobileForm;
</script>

<?php airoom_template_part('snippets.globals.header-scrolled', false); ?>

<main id="top" <?php post_class(); ?>>
    <section class="inner-content-wrapper">
        <div class="ant-row mb-5">
            <div class="ant-col">
                <h1>Search Results For: <?= filter_var($_GET['s'] ?? '', FILTER_SANITIZE_STRING); ?></h1>
            </div>
        </div>

		<?php if(have_posts() ) : ?>
            <div class="ant-row results">
				<?php while(have_posts() ) : the_post(); ?>
                    <div class="ant-col-24">
                        <div class="results-wrapper">
							<?php the_title('<h3>', '</h3>'); ?>
							<?= wpautop(preg_replace('(<a[\s\S]*>[\s\S]*</a>)', '', get_the_excerpt())); ?>
                            <a href="<?php the_permalink(); ?>" class="btn blue">Read More</a>
                        </div>
                    </div>
				<?php endwhile; ?>
            </div>
			<?php the_posts_pagination(); ?>
		<?php else: ?>
            <div class="ant-row">
                <div class="ant-col text-center">There were no results for your query.</div>
            </div>
		<?php endif; ?>

    </section>
    <div class="scroll-to-top"><a class="" href="#top"><img
                    src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CgogPGc+CiAgPHRpdGxlPmJhY2tncm91bmQ8L3RpdGxlPgogIDxyZWN0IGZpbGw9Im5vbmUiIGlkPSJjYW52YXNfYmFja2dyb3VuZCIgaGVpZ2h0PSI0MDIiIHdpZHRoPSI1ODIiIHk9Ii0xIiB4PSItMSIvPgogPC9nPgogPGc+CiAgPHRpdGxlPkxheWVyIDE8L3RpdGxlPgogIDxwYXRoIHRyYW5zZm9ybT0icm90YXRlKDkwIDE2LjM1MDAwMDM4MTQ2OTczLDE1Ljk3NTAwMDM4MTQ2OTcyOCkgIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZT0iI2ZmZmZmZiIgZmlsbD0ibm9uZSIgaWQ9InN2Z18yIiBkPSJtMTIuMywyNS42Yy0wLjQsMCAtMC44LC0wLjEgLTEuMSwtMC40Yy0wLjYsLTAuNiAtMC42LC0xLjUgMCwtMi4xbDcuMSwtNy4xbC03LjEsLTcuMWMtMC42LC0wLjYgLTAuNiwtMS41IDAsLTIuMWMwLjYsLTAuNiAxLjUsLTAuNiAyLjEsMGw4LjIsOC4yYzAuNiwwLjYgMC42LDEuNSAwLDIuMWwtOC4yLDguMmMtMC4zLDAuMSAtMC42LDAuMyAtMSwwLjN6IiBjbGFzcz0ic3QwIi8+CiA8L2c+Cjwvc3ZnPg=="></a>
    </div>
</main>
<?php airoom_template_part('snippets.globals.footer', false); ?>
<?php airoom_template_part('includes.footer'); ?>

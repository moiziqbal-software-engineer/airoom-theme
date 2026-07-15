<div class="airoom-search-form"  id="airoom-search-form">
    <form method="get" id="searchform" action="<?php echo esc_url( home_url() ); ?>/">
		<div class="search-wrap">
			<input type="text" name="s" placeholder="Search by keyword" required>
			<button type="submit">
				<img src="<?= AIROOM_URI ?>/dist/images/transparent.png" alt="Search Submit">
			</button>
		</div>
	</form>
</div>

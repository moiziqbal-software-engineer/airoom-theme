<?php
/**
 * Template: Page Banner Section
 * Controller: Page
 *
 * The template is used to display the banner section on the home page
 *
 *
 * @var array $banner_images
 * @var array $banner_info
 *
 * @author francis@cognistx.com
 */


if(isset($_GET['h1'])){
    $headline = htmlspecialchars($_GET['h1'],ENT_QUOTES, 'UTF-8');

    if(strlen($headline) > 100) {
	    $headline = null;
    }
}
?>

<script>
    let data = <?= json_encode($banner_images); ?>;
    let dots = <?= json_encode($banner_info['banner_dots']); ?>;
    let loadMobileForm = <?= json_encode($banner_info['load_mobile_form']); ?>;
</script>

<div class="ant-row landing">
	<div class="ant-col ant-col-xs-24">
		<div class="header-ovelay"></div>
		<div class="header-ovelay__bottom"></div>
		<div id="full-width-carousel"></div>
		<script src="<?= AIROOM_URI ?>/dist/js/full-width-carousel.js"></script>
        <div class="header-content-wrapper">
            <div class="title-text">
				<?php if(!empty($banner_info['banner_text_left']) || isset($_GET['h1'])): ?>
                    <h1 class="ant-typography landing__main-title"><?= $headline ?? $banner_info['banner_text_left']; ?></h1>
				<?php endif; ?>
				<?php if(!empty($banner_info['banner_text_right'])): ?>
                    <h2 class="ant-typography landing__sub-title"><?= $banner_info['banner_text_right']; ?></h2>
				<?php endif; ?>
            </div>

			<?php if(!empty($banner_info['banner_form'])): ?>
                <div class="form">
	                <?= do_shortcode($banner_info['banner_form']); ?>
                </div>

                <div class="form-mobile">
                    <div class="mobile-form" >
                        <?= do_shortcode($banner_info['banner_form']); ?>
                    </div>
                    <?php if(!empty($banner_info['banner_mobile_button'])): ?>
                        <button type="button" class="ant-btn ant-btn-primary main-mobile-button" ant-click-animating-without-extra-node="false"><div><?= $banner_info['banner_mobile_button']; ?></div></button>
                    <?php endif; ?>
                </div>
			<?php endif; ?>
        </div>

        <div class="scroll-down"><a aria-current="page" class="" href="#page"><img
					   src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CgogPGc+CiAgPHRpdGxlPmJhY2tncm91bmQ8L3RpdGxlPgogIDxyZWN0IGZpbGw9Im5vbmUiIGlkPSJjYW52YXNfYmFja2dyb3VuZCIgaGVpZ2h0PSI0MDIiIHdpZHRoPSI1ODIiIHk9Ii0xIiB4PSItMSIvPgogPC9nPgogPGc+CiAgPHRpdGxlPkxheWVyIDE8L3RpdGxlPgogIDxwYXRoIHRyYW5zZm9ybT0icm90YXRlKDkwIDE2LjM1MDAwMDM4MTQ2OTczLDE1Ljk3NTAwMDM4MTQ2OTcyOCkgIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiIHN0cm9rZT0iI2ZmZmZmZiIgZmlsbD0ibm9uZSIgaWQ9InN2Z18yIiBkPSJtMTIuMywyNS42Yy0wLjQsMCAtMC44LC0wLjEgLTEuMSwtMC40Yy0wLjYsLTAuNiAtMC42LC0xLjUgMCwtMi4xbDcuMSwtNy4xbC03LjEsLTcuMWMtMC42LC0wLjYgLTAuNiwtMS41IDAsLTIuMWMwLjYsLTAuNiAxLjUsLTAuNiAyLjEsMGw4LjIsOC4yYzAuNiwwLjYgMC42LDEuNSAwLDIuMWwtOC4yLDguMmMtMC4zLDAuMSAtMC42LDAuMyAtMSwwLjN6IiBjbGFzcz0ic3QwIi8+CiA8L2c+Cjwvc3ZnPg=="></a>
	   </div>

	</div>
</div>


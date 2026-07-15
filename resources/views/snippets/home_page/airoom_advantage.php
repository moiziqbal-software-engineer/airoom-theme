<?php

/**
 * Template: Home Page Airoom Advantage Section
 * Controller: FrontPage
 *
 * The template is used to display the Start Project section on the home page
 *
 *
 * @var array $advantage
 *
 * @author francis@cognistx.com
 */
?>
<div class="ant-row ant-row-center">
    <div class="ant-col red-bg"></div>
    <div class="ant-col advantage_heading ant-col-lg-24">
        <h1 class="advantage_heading_main" style="color: white;"><?= $advantage['advantage_title']; ?></h1>
        <p class="advantage_description"><?= $advantage['advantage_description']; ?></p>
    </div>
<!--    <div data-form-block-id="aa8a0476-fb36-ee11-bdf4-6045bd0069ae"></div> <script src="https://mktdplp102cdn.azureedge.net/public/latest/js/form-loader.js?v=1.84.2007"></script> <div id="dZxMNxcVP1XHwbElPAmY_Yq4l7wf6uAJUo3YrW8GIH0w"></div><script src="https://mktdplp102cdn.azureedge.net/public/latest/js/ws-tracking.js?v=1.84.2007"></script><div class="d365-mkt-config" style="display:none" data-website-id="ZxMNxcVP1XHwbElPAmY_Yq4l7wf6uAJUo3YrW8GIH0w" data-hostname="a0f9a1b7d98a426788744d301fe7d101.svc.dynamics.com"></div>-->
</div>
<div class="ant-row ant-row-start advantage">
	<div class="ant-col ant-col-24">
		<div class="ant-row">
			<div class="ant-col ant-col-lg-8 advantage_col">
                <div class="advantage_box" style="background-image: url('<?= $advantage['advantage_image_1']; ?>')">
                    <div class="advantage_section">
                        <div class="advantage_content">
                            <h2><?= $advantage['advantage_title_1']; ?></h2>
                            <h3><?= $advantage['advantage_subtitle_1']; ?></h3>
                            <p><?= $advantage['advantage_description_1']; ?></p>
                            <a href="<?= $advantage['advantage_link_url_1']; ?>"><?= $advantage['advantage_link_text_1']; ?></a>
                        </div>
                    </div>
                </div>
			</div>
			<div class="ant-col ant-col-lg-8 advantage_col">
                <div class="advantage_box" style="background-image: url('<?= $advantage['advantage_image_2']; ?>')">
                    <div class="advantage_section">
                        <div class="advantage_content">
                            <h2><?= $advantage['advantage_title_2']; ?></h2>
                            <h3><?= $advantage['advantage_subtitle_2']; ?></h3>
                            <p><?= $advantage['advantage_description_2']; ?></p>
                            <a href="<?= $advantage['advantage_link_url_2']; ?>"><?= $advantage['advantage_link_text_2']; ?></a>
                        </div>
                    </div>
                </div>
			</div>
			<div class="ant-col ant-col-lg-8 advantage_col">
                <div class="advantage_box" style="background-image: url('<?= $advantage['advantage_image_3']; ?>')">
                    <div class="advantage_section">
                        <div class="advantage_content">
                            <h2><?= $advantage['advantage_title_3']; ?></h2>
                            <h3><?= $advantage['advantage_subtitle_3']; ?></h3>
                            <p><?= $advantage['advantage_description_3']; ?></p>
                            <a href="<?= $advantage['advantage_link_url_3']; ?>"><?= $advantage['advantage_link_text_3']; ?></a>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>
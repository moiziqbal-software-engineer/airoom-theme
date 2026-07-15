<?php
global $airoom_opt;

?>
<header class="ant-layout-header airoom-header search full-size scrolled" style="opacity: 1; visibility: visible; height:auto;">
    <div class="ant-row ant-row-space-between airoom-header__row">
        <div class="ant-col mobile-burger-menu ant-col-xs-6 ant-col-lg-0">
            <div class="mobile-btn">
                <div>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <!-- Logo -->
        <div
                class="ant-col ant-col-xs-0 ant-col-lg-3 ant-col-lg-offset-1 ant-col-xl-3 ant-col-xl-offset-1 ant-col-xxl-2 ant-col-xxl-offset-2 ">
            <a aria-current="page" class="" href="/"><img class="airoom-header__logo"
                                                              src="<?= isset($airoom_opt['logo_alt']) ? wp_get_attachment_image_url( $airoom_opt['logo_alt'], 'full' ) : '' ?>"
                                                              alt="logo" loading="lazy"></a>
        </div>
        <!-- Mobile logo -->
        <div class="ant-col ant-col-xs-10 ant-col-xs-offset-1 ant-col-sm-10 ant-col-sm-offset-2 ant-col-md-10 ant-col-md-offset-4 ant-col-lg-0 airoom-mobile">
            <a href="/"><img class="airoom-header__logo" src="<?= isset($airoom_opt['logo_alt']) ? wp_get_attachment_image_url( $airoom_opt['logo_alt'], 'full' ) : ''; ?>" alt="logo"></a>
        </div>
        <!-- Mobile Phone Icon -->
        <div
            class="ant-col ant-col-xs-4 ant-col-sm-3 ant-col-sm-offset-1 ant-col-md-2 ant-col-md-offset-2 ant-col-lg-0">
            <a href="<?= isset($airoom_opt['contact_header_link']) ? $airoom_opt['contact_header_link'] : ''; ?>"><img class="phone-icon"
                                            src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDEiIGhlaWdodD0iNDEiIHZpZXdCb3g9IjAgMCA0MSA0MSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQxIiBoZWlnaHQ9IjQxIiByeD0iNCIgZmlsbD0iI0IwMjAyMyIvPgo8cGF0aCBkPSJNMzIuMTQyOSAyOC44NTcxQzMyLjE0MjkgMjguNzMyMSAzMi4xNDI5IDI4LjYwNzEgMzIuMDg5MyAyOC40ODIxQzMxLjk2NDMgMjguMTA3MSAzMS4wODkzIDI3LjcxNDMgMzAuNzMyMSAyNy41MzU3QzI5LjcxNDMgMjYuOTY0MyAyOC42Nzg2IDI2LjQxMDcgMjcuNjc4NiAyNS44MjE0QzI3LjIxNDMgMjUuNTM1NyAyNi42NDI5IDI1IDI2LjA4OTMgMjVDMjUgMjUgMjMuNDEwNyAyOC4yMzIxIDIyLjQ0NjQgMjguMjMyMUMyMS45NjQzIDI4LjIzMjEgMjEuMzM5MyAyNy43ODU3IDIwLjkxMDcgMjcuNTM1N0MxNy42NjA3IDI1LjczMjEgMTUuNDEwNyAyMy40ODIxIDEzLjYwNzEgMjAuMjMyMUMxMy4zNTcxIDE5LjgwMzYgMTIuOTEwNyAxOS4xNzg2IDEyLjkxMDcgMTguNjk2NEMxMi45MTA3IDE3LjczMjEgMTYuMTQyOSAxNi4xNDI5IDE2LjE0MjkgMTUuMDUzNkMxNi4xNDI5IDE0LjUgMTUuNjA3MSAxMy45Mjg2IDE1LjMyMTQgMTMuNDY0M0MxNC43MzIxIDEyLjQ2NDMgMTQuMTc4NiAxMS40Mjg2IDEzLjYwNzEgMTAuNDEwN0MxMy40Mjg2IDEwLjA1MzYgMTMuMDM1NyA5LjE3ODU3IDEyLjY2MDcgOS4wNTM1N0MxMi41MzU3IDkgMTIuNDEwNyA5IDEyLjI4NTcgOUMxMS42NDI5IDkgMTAuMzkyOSA5LjI4NTcyIDkuODAzNTcgOS41NTM1N0M4LjkyODU3IDkuOTI4NTcgOC4zNTcxNCAxMC45Mjg2IDcuOTEwNzEgMTEuNzMyMUM3LjMzOTI5IDEyLjc4NTcgNyAxMy44NTcxIDcgMTUuMDUzNkM3IDE2LjcxNDMgNy42Nzg1NyAxOC4yMTQzIDguMjMyMTQgMTkuNzMyMUM4LjYyNSAyMC44MjE0IDkuMTA3MTQgMjEuODc1IDkuNzE0MjkgMjIuODU3MUMxMS41ODkzIDI1Ljg5MjkgMTUuMjUgMjkuNTUzNiAxOC4yODU3IDMxLjQyODZDMTkuMjY3OSAzMi4wMzU3IDIwLjMyMTQgMzIuNTE3OSAyMS40MTA3IDMyLjkxMDdDMjIuOTI4NiAzMy40NjQzIDI0LjQyODYgMzQuMTQyOSAyNi4wODkzIDM0LjE0MjlDMjcuMjg1NyAzNC4xNDI5IDI4LjM1NzEgMzMuODAzNiAyOS40MTA3IDMzLjIzMjFDMzAuMjE0MyAzMi43ODU3IDMxLjIxNDMgMzIuMjE0MyAzMS41ODkzIDMxLjMzOTNDMzEuODU3MSAzMC43NSAzMi4xNDI5IDI5LjUgMzIuMTQyOSAyOC44NTcxWiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg=="
                                            alt="phone icon"></a>
        </div>

        <!-- Desktop search, phone -->
        <div class="ant-col ant-col-xs-0 ant-col-lg-8 ant-col-lg-pull-1  ant-col-xl-19 ant-col-xl-pull-1 ant-col-xxl-19 ant-col-xxl-pull-2 top-right-nav">
            <div class="blog-nav-container">
			    <?php
			    wp_nav_menu([
				    'theme_location' => 'top-header-right',
				    'container' => false,
				    'container_class' => false,
				    'menu_class' => 'blog-nav',
				    'depth' => 2,
			    ]);
			    ?>
            </div>
            <div class="header-contact">
                <a href="<?= isset($airoom_opt['contact_header_link']) ? $airoom_opt['contact_header_link'] : ''; ?>">
				    <?= isset($airoom_opt['contact_header_text']) ? $airoom_opt['contact_header_text'] : ''; ?>
                </a>
            </div>

            <div class="primaryNavSearchToggle">
                <a href="#" class="search-toggle"><img src="<?= AIROOM_URI ?>/dist/images/search-icon-red.svg" alt="Site Search"></a>
            </div>

            <div class="ant-col ant-col-lg-22 col-search" style="text-align:right">
                <div class="primaryNavWrapper">
				    <?php airoom_template_part('snippets.globals.searchform', false); ?>
                </div>
            </div>

        </div>

        <!-- Desktop Menu -->
        <div class="ant-col ant-col-xs-0 ant-col-lg-23 ant-col-lg-pull-0 ant-col-xl-23 ant-col-xl-pull-0 ant-col-xxl-23 ant-col-xxl-pull-1 top-left-nav">
	        <?php
	        wp_nav_menu([
		        'theme_location' => 'top-header',
		        'container' => false,
		        'container_class' => false,
		        'menu_class' => 'ant-menu-overflow ant-menu ant-menu-root ant-menu-horizontal ant-menu-dark airoom-header__desktop-menu',
		        'depth' => 2,
		        'walker' => new \Airoom\Airoom\NavMenu\AiroomNavMenu()
	        ]);
	        ?>

            <div aria-hidden="true" style="display: none;"></div>
        </div>




    </div>



</header>

<header class="airoom-prime-header mobile">
    <div tabindex="-1" class="ant-drawer ant-drawer-left mobile-menu-drawer"> <!--id="mobile-nav-container"-->
        <div class="ant-drawer-mask"></div>
        <div class="ant-drawer-content-wrapper">
            <div class="ant-drawer-content">
                <div class="ant-drawer-wrapper-body">
                    <div class="ant-drawer-body">
                        <img class="stripes__background" src="data:image/png;base64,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" alt="stripes">
						<?php
						wp_nav_menu([
							'theme_location' => 'mobile-navigation',
							'container' => 'nav',
							'container_class' => 'primaryNavigationContainer',
							//'menu_class' => '',
							'depth' => 2,
							'walker' => new \Airoom\Airoom\NavMenu\AiroomMobileNav()
						]);
						?>

						<?php
						wp_nav_menu([
							'theme_location' => 'top-header-right',
							'container' => 'nav',
							'container_class' => 'primaryNavigationContainer',
							//'menu_class' => '',
							'depth' => 2,
							'walker' => new \Airoom\Airoom\NavMenu\AiroomMobileNav()
						]);
						?>
                        <div class="mobile-search">
							<?php  airoom_template_part('snippets.globals.searchform', false); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>



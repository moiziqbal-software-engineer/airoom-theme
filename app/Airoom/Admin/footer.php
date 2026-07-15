<?php global $airoom_opt; ?>

<footer class="ant-layout-footer footer">
    <div class="footer__filter-color"></div>

    <img class="footer__background-logo" alt="logo" src="data:image/svg+xml;base64,...">
    <img class="footer__background-stripes" src="data:image/png;base64,..." alt="background stripes">

    <div class="ant-row footer__mobile-heading">
        <div class="ant-col ant-col-xs-24 ant-col-md-0">
            <div class="footer__mobile-heading--ctas">
                <?php if (!empty($airoom_opt['form_footer_mobile'])): ?>
                    <button data-action="<?= esc_attr($airoom_opt['form_footer_mobile']); ?>" type="button" class="ant-btn ant-btn-primary start-project">
                        <span>Start Your Project</span>
                    </button>
                <?php endif; ?>

                <a class="phone-href" href="tel:+18473255447" data-ctm-watch-id="7" data-ctm-tracked="1" data-observe="1" data-observer-id="3" data-ctm-remark="2">
                    <img alt="phone" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjMiIGhlaWdodD0iMjMiIHZpZXdCb3g9IjAgMCAyMyAyMyIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICAgIDxwYXRoIGQ9Ik0yMC44ODgxIDE2LjkyMDFWMTkuOTIwMUMyMC44ODkyIDIwLjE5ODYgMjAuODMyMiAyMC40NzQzIDIwLjcyMDYgMjAuNzI5NEMyMC42MDkxIDIwLjkwODYgMjAuNDQ1NCAyMS4xMzc3IDIwLjI0MDIgMjEuMzI2QzIwLjAzNSAyMS41MTQyIDE5Ljc5MjcgMjEuNjQ4NiAxOS41Mjg5IDIxLjczNzhDMTkuMjY1IDIxLjgyNyAxOC45ODU1IDIxLjgyNjIgMTguNzA4MSAyMS43OTUxQzE1LjYzMSAyMS40NjA3IDEyLjY3NTEgMjAuNDAxMiAxMC4wNzgxIDE4LjcxODFDNy42NjE5NCAxNy4xODMxIDUuNjEzNDUgMTUuMTMyNiA0LjA3ODEyIDEyLjc0NjdDMi4zODgwOSAxMC4xMzgyIDEuMzM2MzYgNy4xNjc0MiAxLjAwODEyIDQuMDk3OUMwLjk4MzEyNyAzLjg0Mzk0IDEuMDE1OTkgMy41NzI1NCAxLjEwNDYyIDMuMzE3MjVDMS4xOTMyNCAzLjA2MTk2IDEuMzM1NjkgMi44MjY1NiAxLjUyMjg4IDIuNjE2MjhDMS43MTAwOCAyLjQwNjA3IDEuOTM3OTIgMi4yMjE1OCAyLjE5MTkxIDIuMTA5MzRDMi40NDU4OSAyLjAwMjU2IDIuNzIwNDYgMS45NjE4MiAyLjk5ODEyIDEuOTcwMUg1Ljk5ODEyQzYuNDgzNDIgMS45OTAzNiA2LjkyOTY2IDIuMTA3MzQgNy4yOTc2MyAyLjQyMzgzQzcuNjY1NiAyLDIuODQwMDkgNy45MDI4NyAzLjI3OTU1IDcuOTc0NTMgMy43MjAxQzguMTAxMTUgNC42ODAxNiA4LjMzNTk4IDUuNjIyODIgOC42NzA2IDYuNTMwMUM4LjgwNTE0IDYuODg4MDIgOC44MzQyNyA3LjI3NzAxIDguNzU0NTEgNy42NTA5OEM4LjY3NDc2IDguMDI0OTQgOC40ODkzNiA4LjM2ODIxIDguMjIwNTEgOC42NDAxTDYuOTUwNTEgOS45MTAxQzguMzU3MjcgMTIuNDEzNiAxMC4zNzU2IDE0LjQ4NjUgMTIuODM2NyAxNS45MTAxTDE0LjE1OTYgMTQuNjQwMUMxNC40Mzc1IDE0LjM2NTIgMTQuNzYyMiAxNC4xNjk5IDE1LjA5MzEgMTQuMTA2MkMxNSu0MjQgMTQuMDI2NCAxNS43NjA1IDE0LjA1NTYgMTYuMDcwOCAxNC4xOTAxQxNi45NjgzIDE0LjUzMTYgMTcuODUwMiAxNC43ODU4IDE4LjcwNDMgMTQuOTMzM0MxOS4xNTU3IDE0Ljk5ODggMTkuNTgxMSAxNS4xOTk1IDE5Ljg5MTggMTUuNTcwM0MyMC4yMDI2IDE1Ljk0MTEgMjAuNDEyNSAxNi40MDE3IDIwLjQwNiAxNi45MjA1WiIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KICAgIDxwYXRoIGQ9Ik0xMy45OTU0IDUuMDE0NDRDMTQuOTcyMSA1LjEzMjQyIDE1L45NDk4IDUuNjA4NzggMTYuODUxNyA2LjMyNzM1QzE3LjcyNzQgNi45OTQ2OCAxOC4yNzMzIDcuODI2OTUgMTguNDg3NSA4Ljg2NDYzTDE4LjUzOTUgOC43MDQ3N0MxNy44NjYzIDcuNTU1ODYgMTYuNzQ5NyA2LjYwNzQ2IDE1LjQzNjkgNi4wMjk0MUMxNC4xMjQxIDUuNDUxMzYgMTIuNjUxNyA1LjIyNDkgMTEuMjAyNiA1LjMyMjk4TDEwLjk5MjIgNi4yMzA0OEMxMi40MzU2IDUuODk4OTQgMTMuOTUzMiA2LjExOTcxIDE1LjEyNTcgNi42MTg2OUMxNi4yOTgyIDcuMTE2NzIgMTcuMzk5MyA3Ljk0OTQ2IDE3Ljk3MDcgOC45NDk2OEwxNy40NDkzIDguNzcwNThDMTEuOTczNCA3LjQ4MjkzIDcuODQyODcgMy42NTMxNyA3LjAzMjgxIDAuMzg2Nzg4TDEzLjkzNzUgMUMxNS45NjY4IDEuMjI1NDQgMTcuODk5NyAyLjE4MjU4IDE5LjM5MDEgMy42Nzg5QzIwLjg4MDYgNS4xNzUyMiAyMS43NzU1IDcuMDk0OTggMjEuOTkwNiA5LjEyNDkzTDIwLjE4NTIgOS4zMDkzOEMyMC4wMzQ3IDcuNjYzNiAxOS4zNDUzIDYuMTUxNjMgMTguMjU2NiA0LjgyODEzQzE3LjE2NzggMy41MDU3MyAxNSu3NDg2IDIuNDQ2MzUgMTQuMTQ1MiAxLjk4Nzg1TDEzLjkzNzUgMUMxMy45Mzc1IDguMDYyNzkgMTIuMzM2MSA0Ljc3MjA2IDE2LjA0MjQgMy4xNTIxOEwxMy45Mzc1IDFDMTEuOTY2OCAxLjIyNTQ0IDE3LjcyNzUgMi42OTk3NCAxOC45ODc1IDQuOTUwMUMyMC4yNDc1IDcuMjAwMzggMjAuNTI3NSAxMC4wNjYyIDIwLjQxMjUgMTIuODI5NUwxMy45Mzc1IDVDMTUuOTY2OCAxLjIyNTQ0IDE3LjcwOTYgMS43NzAxMSAxOC44NDgzIDIuNTY4MDFDMjAuMjEzMiAzLjc2Mzk4IDIwLjkwNyA1LjIzNzQ5IDIxLjM1NDEgNi44NDczMUMyMS44MDEzIDguNDU3MTIgMjEuODg3NSA5Ljk5NDczIDIxLjk4NjcgMTAuOTU5OUwxMy45Mzc1IDVDMTUuOTY2OCAxLjIyNTQ0IDE4LjE4NTcgMi44NjEyIDE5LjM1MDMgNC44MjU4MUMyMC41MTQ5IDYuNzkwNDIgMjAuNTY2NyA5LjU1NzA2IDIwLjQ2MjUgMTIuMTIwN0wxMy45Mzc1IDVDMTUuOTY2OCAxLjIyNTQ0IDE4LjEwNTMgMi45NDc4MSAxOS4zMTExIDQuOTMxNDFDMjAuNTE2OSA2LjkyNTAxIDIwLjQxNzUgOS43ODI1MiAyMC4xODI2IDEyLjM0OTNMOS4wMzMzMyA2LjkxNjY3QzcuNDYzNjggNi4zMDg0MiA1Ljk0MTcyIDUuODg0MzQgNC40ODIyMyA1LjY5NDYzTDE1Ljc3NTIgNi41MzMxTDE1Ljc3NTIgNi41MzMxQzEzLjg1OTIgNi42NjU4MiAxMi40OTYyIDguMjQ5MTUgMTEuMTU3NyA5LjU2NjYzQzkuODE5MTcgMTAuODg0MSAxMC4xOTk1IDEyLjUyMDUgOS45MDM3MyAxMy41MDE2QzkuNjA3OTYgMTQuNDgyNyA4Ljk2NDQxIDE1LjA1NDMgNy45NDgxMiAxNS44NzAxTDE0LjI0ODEgMTQuNjQwMUMxNC41MiAxNC4zNzEyIDE0Ljg2MzMgMTQuMTg1OSAxNS4yMzcyIDE0LjEwNjJDMTUuNjExMiAxNC4wMjY0IDE2LjAwMDIgMTQuMDU1NiAxNi4zNTgxIDE0LjE5MDFDMTcuMjY1NCAxNC41Mjg2IDE4LjIwODEgMTQuNzYzNSAxOS4xNjgxIDE0Ljg5MDFDMTkuNjUzOSAxNC45NTg2IDIwLjA5NzUgMTUuMjAzMyAyMC40MTQ2IDE1LjU3NzZDMjAuNzMxOCAxNS45NTE5IDIwLjkwMDMgMTYuNDI5NyAyMC44ODgxIDE2LjkyMDFaIiBzdHJva2U9IndoaXRlIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgogICAgPHBhdGggZD0iTTEzLjkzNzUgNUMxNC45MTQyIDUuMTkwNTcgMTUuODExOSA1LjY2ODI2IDE2LjUxNTYgNi4zNzE5NEMxNy4yMTkyIDcuMDc1NjEgMTcuNjk2OSA3Ljk3MzI2IDE3Ljg4NzUgOC45NU0xMy45Mzc1IDFDMTUuOTY2OCAxLjIyNTQ0IDE3LjgwNjggMi4xMzQxNyAxOS4yNTE0IDMuNTc3MDFDMjAuNjk2MSAzLjcwNzg0IDIxLjYwNzIgNS44MTcwMSAyMS44MzUxIDcuODQ2MjQiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo="> (847) 325-5447
                </a>
            </div>
        </div>
    </div>

    <div class="ant-row footer__main-content-row">
        <div class="ant-col footer__col-1 ant-col-xs-24 ant-col-md-12 ant-col-xl-6">
            <img src="<?= isset($airoom_opt['logo_footer']) ? esc_url(wp_get_attachment_image_url($airoom_opt['logo_footer'], 'full')) : ''; ?>" alt="logo" style="width: 185px; height: 60px;">
            <p><?= isset($airoom_opt['footer_description']) ? esc_html($airoom_opt['footer_description']) : ''; ?></p>
        </div>

        <div class="ant-col footer__col-2 ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-xl-14">
            <div class="ant-row">
                <div class="ant-col ant-col-24 footer__menu-title">Menu</div>
            </div>
            <div class="ant-row">
                <div class="ant-col ant-col-12 footer__menu-items">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-nav-left',
                        'container' => false,
                        'menu_class' => 'footer-navigation-left',
                    ]);
                    ?>
                </div>
                <div class="ant-col ant-col-12 footer__menu-items">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-nav-right',
                        'container' => false,
                        'menu_class' => 'footer-navigation-right',
                    ]);
                    ?>
                </div>
            </div>
        </div>

        <div class="ant-col footer__col-4 ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-xl-4 footer__find-us">
            <div class="ant-row">
                <div class="ant-col ant-col-24 footer__menu-title">Find us</div>
            </div>

            <?php if (!empty($airoom_opt['maps_url_1'])): ?>
                <div class="ant-row">
                    <div class="ant-col ant-col-24 footer__address">
                        <a href="<?= esc_url($airoom_opt['maps_url_1']); ?>" target="_blank" rel="noopener" style="color: white;">
                            <img alt="map pin" src="https://media.airoom.com/app/themes/airoom/resources/dist/images/map-pin.svg?1a1741fa5042684ddff9cefd4651b6ed">
                            <p><?= esc_html($airoom_opt['address_1']); ?></p>
                            <p><?= esc_html($airoom_opt['city_state_zip_1']); ?></p>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($airoom_opt['maps_url_2'])): ?>
                <div class="ant-row">
                    <div class="ant-col ant-col-24 footer__address">
                        <a href="<?= esc_url($airoom_opt['maps_url_2']); ?>" target="_blank" rel="noopener" style="color: white;">
                            <img alt="map pin" src="https://media.airoom.com/app/themes/airoom/resources/dist/images/map-pin.svg?1a1741fa5042684ddff9cefd4651b6ed">
                            <p><?= esc_html($airoom_opt['address_2']); ?></p>
                            <p><?= esc_html($airoom_opt['city_state_zip_2']); ?></p>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <section style="background: #1b1b1b; z-index: 3; width: 100%;">
        <div class="ant-row ant-row-center" style="margin-top: 10px;">
            <?php
            wp_nav_menu([
                'theme_location' => 'bottom-nav-upper',
                'container' => false,
                'menu_class' => 'bottom-navigation-upper',
            ]);
            ?>
        </div>

        <div class="ant-row">
            <div class="ant-col footer__trademark">
                <?= isset($airoom_opt['copyright_1']) ? airoom_copyright($airoom_opt['copyright_1']) : ''; ?>
            </div>
            <div class="ant-col footer__trademark">
                <?= isset($airoom_opt['copyright_2']) ? airoom_copyright($airoom_opt['copyright_2']) : ''; ?>
            </div>
        </div>

        <div class="ant-row ant-row-middle" style="width: 100%;">
            <div class="ant-col ant-col-sm-24 ant-col-lg-8">
                <a href="https://www.bbb.org/us/il/lincolnwood/profile/general-contractor/airoom-llc-0654-4109" target="_blank" rel="noopener" class="bbb">
                    <img src="<?= AIROOM_URI ?>/dist/images/BBB-Logo.png" alt="BBB logo" style="width: 120px; height: 60px;">
                </a>
            </div>

            <div class="ant-col footer__trademark ant-col-sm-24 ant-col-lg-8">
                <?php
                wp_nav_menu([
                    'theme_location' => 'bottom-nav',
                    'container' => false,
                    'menu_class' => 'bottom-navigation',
                ]);
                ?>
            </div>

            <div class="ant-col footer__trademark ant-col-sm-24 ant-col-lg-8" style="margin-bottom: 10px;">
                <?= isset($airoom_opt['social']) ? airoom_social('social') : ''; ?>
            </div>
        </div>
    </section>
</footer>

<style>
/* Add a class to the main row that contains the menu and find us columns for easier targeting */
.footer__main-content-row {
    /* Ensure default desktop behavior for larger screens */
    display: flex;
    flex-wrap: wrap; /* Allow columns to wrap as per Ant Design's grid */
}

@media (max-width: 767px) { /* Targeting mobile devices */
    .footer__main-content-row {
        flex-direction: column; /* Stack columns vertically on mobile */
    }

    /* Order the 'Find us' column after the 'Menu' column */
    .footer__col-1 { /* Your logo/description column, likely first */
        order: 1;
    }

    .footer__col-2 { /* This is your "Menu" column */
        order: 2;
    }

    .footer__col-4 { /* This is your "Find us" column */
        order: 3; /* Place it after the menu columns */
        text-align: center; /* Center align the text content within this column */
        padding-left: 0 !important; /* Remove any left padding that might be causing spacing issues */
        padding-right: 0 !important; /* Remove any right padding */
        **margin-bottom: 20px; /* Added spacing below the "Find us" section on mobile */**
    }

    .footer__find-us .footer__menu-title {
        text-align: center; /* Ensure the "Find us" title is centered */
    }

    .footer__find-us .footer__address {
        display: flex; /* Use flexbox to control layout */
        flex-direction: column; /* Stack the image and text vertically */
        align-items: center; /* Center horizontally within the flex container */
        justify-content: center; /* Center vertically if needed, though align-items handles horizontal here */
        margin-bottom: 15px; /* Add some space between addresses */
    }

    .footer__find-us .footer__address img {
        margin-right: 0; /* Remove any right margin from the image */
        margin-bottom: 5px; /* Add a small space below the icon to separate it from the text */
        **width: 24px; /* Optional: Set a consistent size for the SVG if it's too large/small */**
        **height: 24px; /* Optional: Set a consistent size for the SVG */**
    }

    .footer__find-us .footer__address p {
        margin-bottom: 0; /* Remove default paragraph margin to keep text close to image */
    }
}
</style>
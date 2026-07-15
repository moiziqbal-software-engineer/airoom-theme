<?php
/**
 * Template: Home Page Banner Section
 * Controller: FrontPage
 *
 * The template is used to display the banner section on the home page
 *
 *
 * @var array $banner_images
 * @var array $banner_info
 *
 * @author francis@cognistx.com
 */

?>

<script data-seraphinite-ignore="1">
    // These variables are crucial for the carousel and form logic
    let data = <?= json_encode($banner_images); ?>;
    let loadMobileForm = <?= json_encode($banner_info['load_mobile_form']); ?>;
    const bannerEffect = '<?= $banner_info['home_banner_effect']; ?>';
</script>

<style>
    /*
     * CRITICAL CSS FOR FORM VISIBILITY
     * Place this <style> block as high as possible in your HTML <head>
     * (or directly within this template if it's rendered early enough).
     * This ensures these styles are applied BEFORE the browser renders the content.
     */

    /* Initial state for forms to prevent FOUC (Flash of Unstyled Content) */
    .form-hidden {
        /*
         * Start with display: none; to completely remove from document flow initially.
         * This prevents layout shifts and ensures it's invisible before styling.
         */
        display: none;
        opacity: 0; /* Used for a smooth fade-in effect */
        visibility: hidden; /* Extra measure for visibility control */
        transition: opacity 0.3s ease-in-out; /* Smooth transition */
    }

    /* State when the form should be fully visible and styled */
    .form-visible {
        /*
         * When JavaScript reveals the form, set it to block (or flex/grid)
         * as per your layout needs. This overrides the initial display: none;
         */
        display: block; /* Adjust to 'flex' or 'grid' if your form is a flex/grid container */
        opacity: 1;
        visibility: visible;
    }

    /*
     * Ensure the mobile form container is always hidden initially by default.
     * Its content will be loaded dynamically, and its display will be controlled by JS.
     */
    .form-mobile {
        display: none;
    }
</style>

<div class="ant-row landing">
    <div class="ant-col ant-col-xs-24">
        <div class="header-ovelay"></div>
        <div class="header-ovelay__bottom"></div>
        <div id="full-width-carousel"></div>
        
        <script src="<?= AIROOM_URI ?>/dist/js/full-width-carousel-home.js" data-seraphinite-ignore="1"></script>

        <div class="header-content-wrapper">
            <div class="title-text">
                <?php if(!empty($banner_info['banner_text_left'])): ?>
                <h2 class="ant-typography landing__main-title"><?= $banner_info['banner_text_left']; ?></h2>
                <?php endif; ?>
                <?php if(!empty($banner_info['banner_text_right'])): ?>
                <h2 class="ant-typography landing__sub-title"><?= $banner_info['banner_text_right']; ?></h2>
                <?php endif; ?>
            </div>

            <?php if(!empty($banner_info['banner_form'])): ?>
            <div class="form form-hidden">
                <?= do_shortcode($banner_info['banner_form']); ?>
            </div>

            <div class="form-mobile">
                <?php if(!empty($banner_info['banner_mobile_button'])): ?>
                <button type="button" class="ant-btn ant-btn-primary main-mobile-button" ant-click-animating-without-extra-node="false"><div><?= $banner_info['banner_mobile_button']; ?></div></button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script data-seraphinite-ignore="1">
    // This script should be placed at the end of the <body> or set to 'defer'.
    // Wrapping it in DOMContentLoaded ensures the HTML elements are fully parsed
    // before the script attempts to interact with them.
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOMContentLoaded fired: Scripts are ready to run.');

        const desktopForm = document.querySelector('.form');
        const mobileFormContainer = document.querySelector('.form-mobile');
        const mainMobileButton = document.querySelector('.main-mobile-button');

        // --- Desktop Form Handling ---
        if (desktopForm) {
            console.log('Desktop form element found. Attempting to reveal.');
            // Remove the initial 'form-hidden' class to reveal the form.
            // The CSS transition will handle the fade-in.
            // The 'display: block;' (or flex/grid) will be set by .form-visible class.
            desktopForm.classList.remove('form-hidden');
            desktopForm.classList.add('form-visible');
            console.log('Desktop form classes after reveal attempt:', desktopForm.classList);
        } else {
            console.log('Desktop form element not found (.form).');
        }

        // --- Mobile Form Handling (Dynamic Loading) ---
        if (loadMobileForm && mobileFormContainer && mainMobileButton) {
            console.log('Mobile form conditions met. Initializing mobile form logic.');

            const loadMobileFormContent = () => {
                // Prevent loading content multiple times if button is clicked repeatedly
                if (mobileFormContainer.querySelector('.mobile-form')) {
                    console.log('Mobile form content already loaded.');
                    return;
                }

                console.log('Loading mobile form content dynamically...');
                const formHtml = `<?= addslashes(do_shortcode($banner_info['banner_form'])); ?>`;

                // Create a temporary div to ensure we inject properly and handle the reveal
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = `<div class="mobile-form form-hidden">${formHtml}</div>`;

                const actualMobileFormElement = tempDiv.firstElementChild; // Get the .mobile-form div

                if (actualMobileFormElement) {
                    mobileFormContainer.appendChild(actualMobileFormElement); // Append to the container

                    // Now that it's in the DOM, make it visible.
                    // First ensure it's displayed, then remove the hidden class for the fade.
                    actualMobileFormElement.style.display = 'block'; // Or 'flex', 'grid'
                    actualMobileFormElement.classList.remove('form-hidden');
                    actualMobileFormElement.classList.add('form-visible');
                    console.log('Mobile form content injected and revealed.');
                }

                mobileFormContainer.style.display = 'block'; // Ensure the main mobile container is visible
                mainMobileButton.style.display = 'none'; // Hide the button once the form is shown
            };

            // Attach event listener to the mobile button
            mainMobileButton.addEventListener('click', loadMobileFormContent);

        } else if (!mainMobileButton) {
             console.log('Mobile button not found or loadMobileForm is false. Mobile form will not be loaded.');
        }
    });
</script>
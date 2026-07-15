<?php
/**
 * Template: Home Page Signature Section
 * Controller: FrontPage
 *
 * The template is used to display the signature section on the home page
 *
 *
 * @var array $signature
 *
 * @author francis@cognistx.com
 */
?>

<section class="signature-conatiner"><h2 class="signature-moto"><?= $signature['signature_text']; ?><!-- --> </h2>
    <div class="signature__title" style="padding-right:50px"><img class="hand-signed"
                                                                  src="<?= $signature['signature_image']; ?>"
                                                                  style="width:150px;height:28px">
        <p class="signature"><?= $signature['signature_name']; ?></p>
        <p class="signature"><?= $signature['signature_title']; ?></p></div>
</section>

<?php
/**
 * Name: Social Share
 *
 * Adds social sharing icons to any page. In order
 * for this to display properly you must call the below code
 * snippet from within the controller using this snippet file.
 *
 * <code>
 *   Airoom\Setup\Util::includeMaterialIcons();
 * </code>
 *
 * @author francis@cognistx.com
 */

global $post;

$permalink = get_the_permalink( $post->ID );
$title = get_the_title( $post->ID )
?>

<div class="airoom-social-sharing">
    <div class="social-container">
        <a href="<?= generate_share_link('facebook',$permalink); ?>" class="social-click"><i class="fab fa-facebook-f fa-fw"></i> Facebook</a>
        <a href="<?= generate_share_link('twitter', $permalink, $title); ?>" class="social-click"><i class="fab fa-twitter fa-fw"></i> Twitter</a>
        <a href="<?= generate_share_link('linkedin', $permalink, $title); ?>" class="social-click"><i class="fab fa-linkedin-in fa-fw"></i> LinkedIn</a>
        <a href="<?= generate_share_link('email', $permalink, $title); ?>"><i class="fas fa-envelope fa-fw"></i> Email</a>
    </div>

    <div class="share-button">
        <i class="far fa-share-square"> </i> <span class="share-text">SHARE</span>
    </div>
</div>


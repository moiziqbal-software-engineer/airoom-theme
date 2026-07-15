<?php
global $airoom_opt;
if ( post_password_required() ) return;
?>

<div class="airoom-comments-section">
    <div class="comments-container">
        <h3 class="comments-title" id="comments">Comments</h3>

        <div class="ant-row">
            <div class="ant-col-md-16 ant-col-offset-8">
				<?php if ( have_comments() ) : ?>
                    <ul class="comment-list">
						<?php
						wp_list_comments( array(
							'style'       => 'ul',
							'short_ping'  => true,
							'avatar_size' => 36
						) );
						?>
                    </ul><!-- .comment-list -->
				<?php endif; // have_comments() ?>

				<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
                    <p class="no-comments"><?php _e( 'Comments are closed.', 'airoom' ); ?></p>
				<?php endif; ?>

                <!-- Comments Pagination -->
				<?php if ( get_comment_pages_count() > 1 ) : ?>
                    <div class="comments-pagination">
						<?php paginate_comments_links(['prev_text'  => 'Previous', 'next_text' => 'Next']); ?>
                    </div>
				<?php endif; ?>
            </div>
        </div>
    </div>


    <div class="form-comments-container">
        <h3 class="comments-form-title">Leave a comment</h3>

        <div class="ant-row">
            <div class="ant-col-md-16 ant-col-offset-8">
                <div class="comment-respond" id="respond">
                    <form action="" method="POST" id="commentform" class="comment-form">
                        <textarea id="comment" name="comment" placeholder="Enter your comment here..." aria-required="true" required></textarea>

                        <!-- Validation purposes -->
                        <input type="text" name="first_name" placeholder="First Name" autocomplete="false"/>
                        <input type="text" name="last_name" placeholder="Last Name" autocomplete="false" />

						<?php if ( ! is_user_logged_in() ) : ?>
                            <input id="email" name="email" type="email" placeholder="Your Email" aria-required="true" value="<?= $comment_author_email; ?>" required />
                            <input id="author" name="author" type="text" placeholder="Your Name'" aria-required="true" value="<?= $comment_author; ?>" required />
                            <input id="url" name="url" type="text" value="<?= $comment_author_url; ?>" placeholder="Your Website" />

                            <label for="save">
                                <input type="checkbox" id="save" name="wp-comment-cookies-consent" value="yes">
                                <span>Save my name, email, and website in this browser for the next time I comment.</span>
                            </label>
						<?php endif; ?>

                        <!--<label for="comments-via-email">
							<input type="checkbox" id="comments-via-email" name="comments-via-email" value="yes">
							<span>Notify me of new comments via email</span>
						</label>

						<label for="post-via-email">
							<input type="checkbox" id="post-via-email" name="comments-via-email" value="yes">
							<span>Notify me of new posts via email</span>
						</label>-->

                        <input type="hidden" name="comment_post_ID" id="comment_post_ID" value="<?= get_the_ID(); ?>" />
                        <input type="hidden" name="comment_parent" id="comment_parent" value="0" />

						<?php wp_nonce_field(env('AIROOM_NONCE'), 'nonce'); ?>

                        <button
                                type="submit"
                                class="btn blue g-recaptcha"
                                onclick="pRecaptcha(event);"
                        >Post Comment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><!-- comments-area -->

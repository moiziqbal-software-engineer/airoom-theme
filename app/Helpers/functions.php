<?php

use Airoom\Setup\Config;


/**
 *
 * Framework custom functions to extend overall functionality.
 * These functions should be used within either the parent or child-theme
 *
 * @since version 1.0.0
 * @author francis@cognistx.com
 * @package Airoom Framework
 */


/*
 * Returns the image html based on the json data passed to it either the theme options or meta data.
 * This must be used with airoom core functionality and not be used
 * with an WordPress image handling functions.
 *
 * @since 1.0.0
 * @return string
 */


/**
 * @param $img
 * @param string $url
 * @param bool $target
 * @param string $size
 * @param array $additional
 *
 * @return string
 */
function get_airoom_image($img, $url = '', $target = false, $size = 'full', $additional = [])
{


    // Creates the final images string to be returned:
    $image = wp_get_attachment_image($img, $size, false, $additional);

    //Checks to see if the image should be a link:
    if (!empty($url)) {
        //Creates the link and checks if the link should open in a new window or not:
        $html = sprintf('<a href="%s" %s>', esc_url($url), $target === true ? 'target="_blank"' : '');
        //Adds the image within the link tags:
        $html .= $image;
        //Closes the link tags:
        $html .= '</a>';

        //Returns the completed HTML string:
        return $html;
    }

    //Returns the completed HTML string:
    return $image;
}


/**
 * Prints the image HTML to the page.
 *
 * @param $img
 * @param string $url
 * @param bool $target
 * @param string $size
 * @param array $additional
 */
function airoom_image($img, $url = '', $target = false, $size = 'full', $additional = [])
{

    $return = get_airoom_image($img, $url, $target, $size, $additional);

    echo $return;

}


/**
 * Returns the image url.
 *
 * @param $img
 *
 * @return false|string
 */
function get_airoom_image_url($img)
{
    return wp_get_attachment_url($img);
}


/**
 * Prints either the image or the text logo option based
 * on the admin settings. The before and after only apply to text logos.
 *
 * @param $options
 * @param null $before
 * @param null $after
 */
function airoom_logo($before = null, $after = null)
{
    global $airoom_opt;

    if ($airoom_opt && $airoom_opt['logo_opt'] === 'image') {
        airoom_image($airoom_opt['logo'], home_url(), 'full');
    } else if ($airoom_opt && $airoom_opt['logo_opt'] === 'text') {
        echo $before;
        echo '<a href="' . home_url() . '">';
        echo $airoom_opt['logo_txt'];
        echo '</a>';
        echo $after;
    }
}

/**
 * Prints either the alternative image or the text logo option based
 * on the admin settings. The before and after only apply to text logos.
 *
 * @param $options
 * @param null $before
 * @param null $after
 */
function airoom_logo_alt($before = null, $after = null)
{
    global $airoom_opt;

    if (isset($airoom_opt['logo_opt_alt'])) {
        if ($airoom_opt && $airoom_opt['logo_opt_alt'] === 'image') {
            airoom_image($airoom_opt['logo_alt'], home_url(), 'full');
        } else if ($airoom_opt && $airoom_opt['logo_opt_alt'] === 'text') {
            echo $before;
            echo '<a href="' . home_url() . '">';
            echo $airoom_opt['logo_txt_alt'];
            echo '</a>';
            echo $after;
        }
    }
}


/**
 * Prints the copyright information.
 *
 * @param $copyright
 */
function airoom_copyright( $copyright )
{
    //Check to make sure that the copyright information isn't empty,
    if (!empty($copyright)) {

        //Array of options that will be replaced in the text
        $options = array(
            '%copy%' => '&copy;',
            '%year%' => date('Y'),
            '%site%' => get_bloginfo('name')
        );

        // Loop through the options to find and replace the options with the actual text
        foreach ($options as $key => $value) {

            $copyright = str_replace($key, $value, $copyright);

        }

        // Echo the final copyright text.
        echo stripslashes($copyright);

    } else {

        // Return if the copyright information is empty.
        return;

    }

}

/**
 * Generates CSS from Admin Menu.
 *
 * @param $values
 *
 * @return null|string
 */
function airoom_print_css($values)
{

    if (!empty($values)) {
        $options = array(
            'font' => 'font-family:',
            'size' => array('font-size:', 'px'),
            'color' => 'color:',
            'line' => array('line-height:', 'px')
        );

        $defaults = ['body', 'a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'];

        $css = '';

        foreach ($values as $key => $value) {

            //Check if the saved value is related to a font assignment
            if (isset($value['font'])) {
                foreach ($value as $k => $v) {

                    $styles = '';
                    //Makes sure that the value is not empty
                    if (!empty($v)) {
                        if (isset($options[$k])) {
                            if ($k == 'font') {
                                $font = explode(':', $v);

                                if (isset($font[1])) {
                                    $styles .= $options[$k] . $font[1] . ';';
                                }
                            } else {
                                if (is_array($options[$k])) {
                                    $styles .= $options[$k][0] . $v . $options[$k][1] . ';';
                                } else {
                                    $styles .= $options[$k] . $v . ';';
                                }
                            }
                        }
                    }

                    if (!empty($styles)) {
                        if (in_array($key, $defaults)) {
                            $css .= $key . '{' . $styles . '}';
                        } else {
                            $css .= '.' . $key . '{' . $styles . '}';
                        }
                    }

                }

            }
        }


        if (!empty($css)) {
            $html = '<style>' . $css . '</style>';
        } else {
            $html = null;
        }

        return $html;
    }
}


/**
 * Function to return configuration settings
 *
 * @param $name
 * @param null $default
 *
 * @return |null
 */
function config($name, $default = null)
{
    $name = explode('.', $name);
    $values = Config::get($name[0]);

    if (count($name) > 1) {
        return $values[$name[1]] ?? $default;
    }

    return $values;
}


/**
 * Finds templates within the resource/view directory
 *
 * ex: view.index as template value
 *
 * @param $template
 */
function airoom_template_part($template, $return = false, $data = [])
{

    $file = explode('.', $template);
    $location = implode('/', $file);
    $location = AIROOM_DIR . '/views/' . $location . '.php';

    if (count($data)) {
        extract($data);
    }

    if (file_exists($location) && !$return) {
        include($location);
    } elseif ($return) {
        return $location;
    }
}


/**
 * Return formatted social media icons.
 *
 * @param $social
 *
 * @return string
 */
function airoom_social( $social ){
	global $airoom_opt;

	if( isset($airoom_opt[$social])){
		$social_icons = file_get_contents(AIROOM_DIR .'/assets/json/social_media.json');
		$social_icons = json_decode($social_icons, true);

		$html = '<div class="social-media">';

		if(isset($airoom_opt[$social]['urls'])) {
			foreach ( $airoom_opt[ $social ]['urls'] as $key => $value ) {
				if ( $social_icons ) {
					$html .= '<a href="' . esc_url( $value ) . '" target="_blank"><i class="fab fa-fw fa-2xl ' . $social_icons[ $airoom_opt[ $social ]['icon_type'] ][ $key ] . '"></i></a>';
				}
			}
		}

		$html .= '</div>';

		return $html;
	}

	return '';
}

/**
 * Creates the link for sharing to social media
 *
 * @param string $network social network
 * @param string $link share link
 * @param string $text title text
 *
 * @return string
 */
function generate_share_link( $network, $link, $text = null){

	$share = '';
	$url = htmlentities($link);
	$text = $text ? htmlentities($text) : '';

	switch($network){
		case 'facebook':
			$share = 'https://facebook.com/sharer/sharer.php?u=' . $url;
			break;
		case 'twitter':
			$share = 'http://twitter.com/intent/tweet?url=' . $url . '&text=' . $text;
			break;
		case 'linkedin':
			$share = 'https://linkedin.com/shareArticle?mini=true&url=' . $url . '&title=' . $text;
			break;
		case 'email':
			$share = 'mailto:?subject= Check out: '. $text .'&body=' . $link;
			break;
	}

	return $share;
}

/**
 * Fix for Dynamic Banner Image Upload and Reset Buttons
 * Binds events to the document so that new rows added via AJAX work automatically.
 */
add_action('admin_footer', function() {
    // Ensure we only run this in the admin area
    if ( ! is_admin() ) return;
    ?>
    <script type="text/javascript">
    (function($) {
        // Variable to hold the media frame instance locally
        var dynamic_file_frame;

        // 1. DYNAMIC UPLOAD BUTTON LOGIC
        $(document).on('click', '.image-upload.btn.upload', function(e) {
            e.preventDefault();

            var $button = $(this);
            var isMulti = $button.data('multi');
            var title = $button.data('title');
            var imageVar = $button.data('image');
            var isFile = $button.data('file');

            // Create the Media Library Frame
            dynamic_file_frame = wp.media({
                title: title,
                button: { text: 'Select Image' },
                multiple: isMulti
            });

            // When an image is selected
            dynamic_file_frame.on('select', function() {
                if (isMulti) {
                    var selection = dynamic_file_frame.state().get('selection').toJSON();
                    selection.forEach(function(attachment) {
                        var thumb = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                        var html = '<li class="galleryIndImage">' +
                                   '<img src="' + thumb + '">' +
                                   '<input type="hidden" name="' + imageVar + '[]" value="' + attachment.id + '" />' +
                                   '<i class="fa fa-times-circle" aria-hidden="true"></i>' +
                                   '</li>';
                        $("div[data-receive='" + imageVar + "'] ul").append(html);
                    });
                } else {
                    var attachment = dynamic_file_frame.state().get('selection').first().toJSON();
                    // Scope specifically to the parent container of this row
                    var $previewContainer = $button.parent().find('.image-previewer');
                    
                    if (isFile) {
                        $('#' + imageVar).val(attachment.url);
                    } else {
                        $('#' + imageVar).val(attachment.id);
                        $previewContainer.removeClass('no-image');
                        $previewContainer.find('div').css('background-image', 'url(' + attachment.url + ')');
                    }
                }
            });

            dynamic_file_frame.open();
        });

        // 2. DYNAMIC RESET BUTTON LOGIC
        $(document).on('click', 'a.image-upload.btn.reset', function(e) {
            e.preventDefault();
            var $button = $(this);
            var imageVar = $button.data('image');
            var $previewContainer = $button.parent().find('.image-previewer');

            if ($button.hasClass('multi')) {
                $("div[data-receive='" + imageVar + "'] ul").empty();
            } else {
                $('#' + imageVar).val('');
                $previewContainer.addClass('no-image');
                $previewContainer.find('div').css('background-image', 'none').removeAttr('style');
            }
        });
    })(jQuery);
    </script>
    <?php
}, 100);
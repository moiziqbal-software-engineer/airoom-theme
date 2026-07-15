<?php
global $metabox;


$metabox->front_page = [
    'config' => [
        'title' => 'Home Setup',
        'id' => 'airoom-home-setup',
        'callback' => '',
        'pages' => [
            'page'
        ],
        'context' => 'normal',
        'priority' => 'high',
        'autoload' => true,
        'only' => 'front',
        'not' => 'template',
        'template' => 'template-airoom-home-page'
    ],
    'options' => [
        [
            "name" => __("Banner", "airoom"),
            "options" => [
	            [
		            "type" => "checkbox",
		            "name" => "Switch Home Page Banner Effect to Slide",
		            "description" => __("Switch Effect to Slide .", "airoom"),
		            "id" => "home_banner_effect",
		            "default" => ""
	            ],
				[
					"name" => __("Banner Text Left", "airoom"),
					"description" => __("The left text that shows above the banner", "airoom"),
					"id" => "banner_text_left",
					"default" => "",
					"type" => "text"
				],
	            [
		            "name" => __("Banner Text Right", "airoom"),
		            "description" => __("The right text that shows above the banner", "airoom"),
		            "id" => "banner_text_right",
		            "default" => "",
		            "type" => "text"
	            ],
	            [
		            "name" => __("Banner Form", "airoom"),
		            "description" => __("The form that shows in the banner", "airoom"),
		            "id" => "banner_form",
		            "default" => "",
		            "type" => "text"
	            ],
	            [
		            "name" => __("Banner Mobile Button ", "airoom"),
		            "description" => __("The text that shows on the mobile banner button", "airoom"),
		            "id" => "banner_mobile_button",
		            "default" => "",
		            "type" => "text"
	            ],
	            [
		            "name" => __("Autoload mobile form", "airoom"),
		            "description" => __("Load the mobile form when the page loads", "airoom"),
		            "id" => "load_mobile_form",
		            "default" => "",
		            "type" => "checkbox"
	            ],
                [
                    "name" => __('Banner Images', 'airoom'),
                    "description" => __("The Home Page Banner images"),
                    "id" => "banner_images",
                    "type" => "repeat",
                    "types" => [
                        [
                            "name" => __("Image", "airoom"),
                            "description" => __("The Banner image that would be used on the home page.", "airoom"),
                            "id" => "banner_image",
                            "default" => "",
                            "type" => "image"
                        ]
                    ]
                ]
            ]
        ],
        [
            "name" => __("Signature", "airoom"),
            "options" => array(
                array(
                    "name" => __("Signature Text", "airoom"),
                    "description" => __("The text that shows in the signature area", "airoom"),
                    "id" => "signature_text",
                    "default" => "",
                    "type" => "editor"
                ),
                array(
                    "name" => __("Signature Image", "airoom"),
                    "description" => __("The Signature image that shows with the name", "airoom"),
                    "id" => "signature_image",
                    "default" => "",
                    "type" => "image"
                ),
	            array(
		            "name" => __("Signature Name", "airoom"),
		            "description" => __("The name of the person", "airoom"),
		            "id" => "signature_name",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Signature title", "airoom"),
		            "description" => __("The title of the person eg CEO", "airoom"),
		            "id" => "signature_title",
		            "default" => "",
		            "type" => "text"
	            )
            )
        ],
	    [
		    "name" => __("Advantage", "airoom"),
		    "options" => array(
			    array(
				    "name" => __("Title", "airoom"),
				    "description" => __("The main title for this section", "airoom"),
				    "id" => "advantage_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Description", "airoom"),
				    "description" => __("The main description for this section", "airoom"),
				    "id" => "advantage_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Image 1", "airoom"),
				    "description" => __("The image for the first box", "airoom"),
				    "id" => "advantage_image_1",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Title 1", "airoom"),
				    "description" => __("The Title for the first box", "airoom"),
				    "id" => "advantage_title_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Subtitle 1", "airoom"),
				    "description" => __("The subtitle for the first box", "airoom"),
				    "id" => "advantage_subtitle_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Description 1", "airoom"),
				    "description" => __("The description for the first box", "airoom"),
				    "id" => "advantage_description_1",
				    "default" => "",
				    "type" => "editor"
			    ),
				array(
					"name" => __("Link Text 1", "airoom"),
					"description" => __("The link text", "airoom"),
					"id" => "advantage_link_text_1",
					"default" => "",
					"type" => "text"
				),
			    array(
				    "name" => __("Link URL 1", "airoom"),
				    "description" => __("The link url", "airoom"),
				    "id" => "advantage_link_url_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Image 2", "airoom"),
				    "description" => __("The image for the second box", "airoom"),
				    "id" => "advantage_image_2",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Title 2", "airoom"),
				    "description" => __("The Title for the second box", "airoom"),
				    "id" => "advantage_title_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Subtitle 2", "airoom"),
				    "description" => __("The subtitle for the second box", "airoom"),
				    "id" => "advantage_subtitle_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Description 2", "airoom"),
				    "description" => __("The description for the second box", "airoom"),
				    "id" => "advantage_description_2",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Link Text 2", "airoom"),
				    "description" => __("The link text", "airoom"),
				    "id" => "advantage_link_text_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Link URL 2", "airoom"),
				    "description" => __("The link url", "airoom"),
				    "id" => "advantage_link_url_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Image 3", "airoom"),
				    "description" => __("The image for the third box", "airoom"),
				    "id" => "advantage_image_3",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Title 3", "airoom"),
				    "description" => __("The Title for the third box", "airoom"),
				    "id" => "advantage_title_3",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Subtitle 3", "airoom"),
				    "description" => __("The subtitle for the third box", "airoom"),
				    "id" => "advantage_subtitle_3",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Description 3", "airoom"),
				    "description" => __("The description for the third box", "airoom"),
				    "id" => "advantage_description_3",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Link Text 3", "airoom"),
				    "description" => __("The link text", "airoom"),
				    "id" => "advantage_link_text_3",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Link URL 3", "airoom"),
				    "description" => __("The link url", "airoom"),
				    "id" => "advantage_link_url_3",
				    "default" => "",
				    "type" => "text"
			    )
		    )
	    ],
        [
            "name" => __("Field Of Work", "airoom"),
            "options" => array(
	            array(
		            "name" => __("Heading Small", "airoom"),
		            "description" => __("The top heading text", "airoom"),
		            "id" => "work_heading_small",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Heading Large", "airoom"),
		            "description" => __("The second heading text", "airoom"),
		            "id" => "work_heading_large",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Slogan", "airoom"),
		            "description" => __("Slogan", "airoom"),
		            "id" => "work_slogan",
		            "default" => "",
		            "type" => "text"
	            ),
				array(
	            "name" => __('Work Categories', 'airoom'),
	            "description" => __("The field of work categories"),
	            "id" => "work_categories",
	            "type" => "repeat",
				"types" =>array(
			            array(
				            "name" => __("Category", "airoom"),
				            "description" => __("This category", "airoom"),
				            "id" => "work_category",
				            "default" => "",
				            "type" => "text"
			            ),
			            array(
				            "name" => __("Category image", "airoom"),
				            "description" => __("Image for this category", "airoom"),
				            "id" => "work_category_image",
				            "default" => "",
				            "type" => "image"
			            ),
			            array(
				            "name" => __("Catergory descriptor", "airoom"),
				            "description" => __("The descriptor that shows above the cateogry", "airoom"),
				            "id" => "work_category_descriptor",
				            "default" => "",
				            "type" => "text"
			            ),
			            array(
				            "name" => __("Catergory URL", "airoom"),
				            "description" => __("The url to link to when this category is clicked", "airoom"),
				            "id" => "work_category_url",
				            "default" => "",
				            "type" => "text"
			            )
					)
				)
            )
        ],
	    [
		    "name" => __("Custom homes", "airoom"),
		    "options" => array(
			    array(
				    "name" => __("Box 1 Title", "airoom"),
				    "description" => __("The title for the red box", "airoom"),
				    "id" => "custom_homes_box_1_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 Description", "airoom"),
				    "description" => __("The description for the reb box", "airoom"),
				    "id" => "custom_homes_box_1_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 1 CTA Text", "airoom"),
				    "description" => __("The linkable text next to the icon", "airoom"),
				    "id" => "custom_homes_box_1_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 CTA URL", "airoom"),
				    "description" => __("The url that this text links to", "airoom"),
				    "id" => "custom_homes_box_1_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 2 Image", "airoom"),
				    "description" => __("The image for the second box", "airoom"),
				    "id" => "custom_homes_box_2_image",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 3 Image", "airoom"),
				    "description" => __("The image for the third box", "airoom"),
				    "id" => "custom_homes_box_3_image",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 4 Title", "airoom"),
				    "description" => __("The title for the white box", "airoom"),
				    "id" => "custom_homes_box_4_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 Description", "airoom"),
				    "description" => __("The description for the white box", "airoom"),
				    "id" => "custom_homes_box_4_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 4 CTA Text", "airoom"),
				    "description" => __("The linkable text next to the icon", "airoom"),
				    "id" => "custom_homes_box_4_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 CTA URL", "airoom"),
				    "description" => __("The url that this text links to", "airoom"),
				    "id" => "custom_homes_box_4_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 5 Title", "airoom"),
				    "description" => __("The title for the blue box", "airoom"),
				    "id" => "custom_homes_box_5_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 5 Description", "airoom"),
				    "description" => __("The description for the blue box", "airoom"),
				    "id" => "custom_homes_box_5_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 5 CTA Text", "airoom"),
				    "description" => __("The linkable text next to the icon", "airoom"),
				    "id" => "custom_homes_box_5_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 5 CTA URL", "airoom"),
				    "description" => __("The url that this text links to", "airoom"),
				    "id" => "custom_homes_box_5_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 6 Image", "airoom"),
				    "description" => __("The image for the last box", "airoom"),
				    "id" => "custom_homes_box_6_image",
				    "default" => "",
				    "type" => "image"
			    )
		    )
	    ],
	    [
		    "name" => __("Featured", "airoom"),
		    "options" => array(
			    array(
				    "name" => __("Featured Title", "airoom"),
				    "description" => __("The title for this section", "airoom"),
				    "id" => "featured_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Featured Image 1", "airoom"),
				    "description" => __("Featured Image", "airoom"),
				    "id" => "featured_image_1",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Featured Image 2", "airoom"),
				    "description" => __("Featured Image", "airoom"),
				    "id" => "featured_image_2",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Featured Image 3", "airoom"),
				    "description" => __("Featured Image", "airoom"),
				    "id" => "featured_image_3",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Featured Image 4", "airoom"),
				    "description" => __("Featured Image", "airoom"),
				    "id" => "featured_image_4",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Featured Image 5", "airoom"),
				    "description" => __("Featured Image", "airoom"),
				    "id" => "featured_image_5",
				    "default" => "",
				    "type" => "image"
			    )
		    )
	    ]
	    /*[
		    "name" => __("Start Project", "airoom"),
		    "options" => array(
			    array(
				    "name" => __("Box 1 Title", "airoom"),
				    "description" => __("The title for this box", "airoom"),
				    "id" => "project_box_1_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 Description", "airoom"),
				    "description" => __("The description for this box", "airoom"),
				    "id" => "project_box_1_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 1 CTA Text", "airoom"),
				    "description" => __("The text to show on the button", "airoom"),
				    "id" => "project_box_1_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 CTA URL", "airoom"),
				    "description" => __("The url that this button links to", "airoom"),
				    "id" => "project_box_1_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 2 Title", "airoom"),
				    "description" => __("The title for this box", "airoom"),
				    "id" => "project_box_2_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 2 URL", "airoom"),
				    "description" => __("The url when the picture is clicked", "airoom"),
				    "id" => "project_box_2_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 2 Backgroun Image", "airoom"),
				    "description" => __("The url that this button links to", "airoom"),
				    "id" => "project_box_2_image",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 3 Title", "airoom"),
				    "description" => __("The title for this box", "airoom"),
				    "id" => "project_box_3_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 3 URL", "airoom"),
				    "description" => __("The url when the picture is clicked", "airoom"),
				    "id" => "project_box_3_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 3 Backgroun Image", "airoom"),
				    "description" => __("The url that this button links to", "airoom"),
				    "id" => "project_box_3_image",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 4 Title", "airoom"),
				    "description" => __("The title for this box", "airoom"),
				    "id" => "project_box_4_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 Description", "airoom"),
				    "description" => __("The description for this box", "airoom"),
				    "id" => "project_box_4_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 4 CTA Text", "airoom"),
				    "description" => __("The text to show on the button", "airoom"),
				    "id" => "project_box_4_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 CTA URL", "airoom"),
				    "description" => __("The url that this button links to", "airoom"),
				    "id" => "project_box_4_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),


		    )
	    ],*/
	    /*[
            "name" => __("Luxury Division", "airoom"),
            "options" => array(
	            array(
		            "name" => __("Heading Small", "airoom"),
		            "description" => __("The top heading text", "airoom"),
		            "id" => "luxury_heading_small",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Heading Large", "airoom"),
		            "description" => __("The second heading text", "airoom"),
		            "id" => "luxury_heading_large",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Description", "airoom"),
		            "description" => __("The description", "airoom"),
		            "id" => "luxury_description",
		            "default" => "",
		            "type" => "editor"
	            ),
	            array(
		            "name" => __("CTA text", "airoom"),
		            "description" => __("The text to show on the button", "airoom"),
		            "id" => "luxury_cta_text",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("CTA url", "airoom"),
		            "description" => __("The url that this button links to", "airoom"),
		            "id" => "luxury_cta_url",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Logo", "airoom"),
		            "description" => __("The logo", "airoom"),
		            "id" => "luxury_logo",
		            "default" => "",
		            "type" => "image"
	            ),
	            array(
		            "name" => __("Logo Url", "airoom"),
		            "description" => __("The url that the logo links to", "airoom"),
		            "id" => "luxury_logo_url",
		            "default" => "",
		            "type" => "text"
	            ),
	            array(
		            "name" => __("Banner Image", "airoom"),
		            "description" => __("The large image the the bottom of this section", "airoom"),
		            "id" => "luxury_banner",
		            "default" => "",
		            "type" => "image"
	            ),
	            array(
		            "name" => __("Banner Image url", "airoom"),
		            "description" => __("The url that the image links to", "airoom"),
		            "id" => "luxury_banner_url",
		            "default" => "",
		            "type" => "text"
	            )
            )
        ],*/
        /*[
            "name" => __("Heritage", "airoom"),
            "options" => array(
	            array(
		            "name" => __("Image 1", "airoom"),
		            "description" => __("The image", "airoom"),
		            "id" => "heritage_image_1",
		            "default" => "",
		            "type" => "image"
	            ),
	            array(
		            "name" => __("Description 1", "airoom"),
		            "description" => __("The description under the image", "airoom"),
		            "id" => "heritage_description_1",
		            "default" => "",
		            "type" => "editor"
	            ),
	            array(
		            "name" => __("Image 2", "airoom"),
		            "description" => __("The image", "airoom"),
		            "id" => "heritage_image_2",
		            "default" => "",
		            "type" => "image"
	            ),
	            array(
		            "name" => __("Description 2", "airoom"),
		            "description" => __("The description under the image", "airoom"),
		            "id" => "heritage_description_2",
		            "default" => "",
		            "type" => "editor"
	            ),
	            array(
		            "name" => __("Image 3", "airoom"),
		            "description" => __("The image", "airoom"),
		            "id" => "heritage_image_3",
		            "default" => "",
		            "type" => "image"
	            ),
	            array(
		            "name" => __("Description 3", "airoom"),
		            "description" => __("The description under the image", "airoom"),
		            "id" => "heritage_description_3",
		            "default" => "",
		            "type" => "editor"
	            )
            )
        ],*/
	    /*[
		    "name" => __("Recently Sold", "airoom"),
		    "options" => array(
				array(
					"name" => __("Intro", "airoom"),
					"description" => __("The introduction text", "airoom"),
					"id" => "recent_intro",
					"default" => "",
					"type" => "text"
				),
			    array(
				    "name" => __("Image 1", "airoom"),
				    "description" => __("The house image", "airoom"),
				    "id" => "recent_image_1",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("title 1", "airoom"),
				    "description" => __("The title", "airoom"),
				    "id" => "recent_title_1",
				    "default" => "",
				    "type" => "text"
			    ),
				array(
					"name" => __("Price 1", "airoom"),
					"description" => __("The price", "airoom"),
					"id" => "recent_price_1",
					"default" => "",
					"type" => "text"
				),
			    array(
				    "name" => __("Beds 1", "airoom"),
				    "description" => __("Number of beds", "airoom"),
				    "id" => "recent_beds_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Baths 1", "airoom"),
				    "description" => __("Number of bathrooms", "airoom"),
				    "id" => "recent_baths_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Garage 1", "airoom"),
				    "description" => __("Garage size", "airoom"),
				    "id" => "recent_garage_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Size 1", "airoom"),
				    "description" => __("The house size", "airoom"),
				    "id" => "recent_size_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Lot 1", "airoom"),
				    "description" => __("The lot size", "airoom"),
				    "id" => "recent_lot_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("CTA 1", "airoom"),
				    "description" => __("The CTA text", "airoom"),
				    "id" => "recent_cta_text_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("CTA URL 1", "airoom"),
				    "description" => __("The CTA URL", "airoom"),
				    "id" => "recent_cta_url_1",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Image 2", "airoom"),
				    "description" => __("The house image", "airoom"),
				    "id" => "recent_image_2",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("title 2", "airoom"),
				    "description" => __("The title", "airoom"),
				    "id" => "recent_title_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Price 2", "airoom"),
				    "description" => __("The price", "airoom"),
				    "id" => "recent_price_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Beds 2", "airoom"),
				    "description" => __("Number of beds", "airoom"),
				    "id" => "recent_beds_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Baths 2", "airoom"),
				    "description" => __("Number of bathrooms", "airoom"),
				    "id" => "recent_baths_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Garage 2", "airoom"),
				    "description" => __("Garage size", "airoom"),
				    "id" => "recent_garage_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Size 2", "airoom"),
				    "description" => __("The house size", "airoom"),
				    "id" => "recent_size_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Lot 2", "airoom"),
				    "description" => __("The lot size", "airoom"),
				    "id" => "recent_lot_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("CTA 2", "airoom"),
				    "description" => __("The CTA text", "airoom"),
				    "id" => "recent_cta_text_2",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("CTA URL 2", "airoom"),
				    "description" => __("The CTA URL", "airoom"),
				    "id" => "recent_cta_url_2",
				    "default" => "",
				    "type" => "text"
			    )
		    )
	    ],*/
	    /*[
		    "name" => __("Showroom", "airoom"),
		    "options" => array(
			    array(
				    "name" => __("Box 1 Title", "airoom"),
				    "description" => __("The title for this box", "airoom"),
				    "id" => "showroom_box_1_title",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 Description", "airoom"),
				    "description" => __("The description for this box", "airoom"),
				    "id" => "showroom_box_1_description",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 1 CTA Text", "airoom"),
				    "description" => __("The text to show on the button", "airoom"),
				    "id" => "showroom_box_1_cta_text",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 1 CTA URL", "airoom"),
				    "description" => __("The url that this button links to", "airoom"),
				    "id" => "showroom_box_1_cta_url",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 2 Background Image 1", "airoom"),
				    "description" => __("The image for this box", "airoom"),
				    "id" => "showroom_box_2_image_1",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 2 Background Image 2", "airoom"),
				    "description" => __("The image for this box", "airoom"),
				    "id" => "showroom_box_2_image_2",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 3 Background Image", "airoom"),
				    "description" => __("The image for this box", "airoom"),
				    "id" => "showroom_box_3_image",
				    "default" => "",
				    "type" => "image"
			    ),
			    array(
				    "name" => __("Box 4 Address", "airoom"),
				    "description" => __("Address", "airoom"),
				    "id" => "showroom_box_4_address",
				    "default" => "",
				    "type" => "editor"
			    ),
			    array(
				    "name" => __("Box 4 Email", "airoom"),
				    "description" => __("The email address for this box", "airoom"),
				    "id" => "showroom_box_4_email",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 Phone", "airoom"),
				    "description" => __("The phone number", "airoom"),
				    "id" => "showroom_box_4_phone",
				    "default" => "",
				    "type" => "text"
			    ),
			    array(
				    "name" => __("Box 4 Hindale address", "airoom"),
				    "description" => __("The Hinsdale address", "airoom"),
				    "id" => "showroom_box_4_hinsdale_address",
				    "default" => "",
				    "type" => "editor"
			    )
		    )
	    ]*/
    ]
];

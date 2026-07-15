<?php
global $metabox;

$metabox->page = [
	'config' => [
		'title' => 'Page Options',
		'id' => 'airoom-page-setup',
		'callback' => '',
		'pages' => [
			'page'
		],
		'context' => 'normal',
		'priority' => 'high',
		'autoload' => true,
		'not' => ['front', 'template', 'blog'],
		'template' => [
			'template-my-account',
			'template-account-create',
			'template-admin-portfolio',
			'template-events-solutions',
			'template-hybrid',
			'template-brand-campaign',
			'template-events-types',
			'template-story',
            'template-video-image-banner'
		]
	],
	'options' => [
		[
			"name" => __( "Banner", "airoom"),
			"options" => [
				[
					"name" => __("Banner Text Left", "airoom"),
					"description" => __("The left text that shows above the banner", "airoom"),
					"id" => "banner_text_left",
					"default" => "",
					"type" => "text"
				],
				[
					"name" => __("Banner Text Rightn", "airoom"),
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
					"name" => __("Banner Dots Toggle", "airoom"),
					"description" => __("Toggle the dots under the banner.", "airoom"),
					"id" => "banner_dots",
					"default" => "",
					"type" => "checkbox"
				],
				[
					"name" => __('Banner Images', 'airoom'),
					"description" => __("The Page Banner images"),
					"id" => "banner_images",
					"type" => "repeat",
					"types" => [
						[
							"name" => __("Image", "airoom"),
							"description" => __("The Banner image that would be used on this page.", "airoom"),
							"id" => "banner_image",
							"default" => "",
							"type" => "image"
						]
					]
				]
			]
		]
	]
];

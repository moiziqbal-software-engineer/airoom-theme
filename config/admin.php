<?php

/*
   |--------------------------------------------------------------------------
   | Application Dashboard
   |--------------------------------------------------------------------------
   |
   | This array handle the display of the admin dashboard for theme setting
   | that have universal control of the theme. Altering this array will change
   | the options that area available in that dashboard menu.
   |
   */

return [
	"general" => [
		"icon" => "fas fa-cog",
		"subHeading"=> "Branding",
		"sub" => [
			"GA"=> [
				[
					"type"=> "js",
					"name"=> "Google Analytics Code",
					"description"=> "The GA code for visitor tracking.",
					"default"=> "",
					"id"=> "ga_code"
				],
				[
					"type"=> "toggle",
					"name"=> "Google Tag Manager",
					"opt"=> [
						[
							"type"=> "js",
							"name"=> "Tag Head Script",
							"description"=> "The script that goes in the <head> tag.",
							"default"=> "",
							"id"=> "ga_tag_head"
						],
						[
							"type"=> "html",
							"name"=> "Tag Body Html",
							"description"=> "The after body tag snippet.",
							"default"=> "",
							"id"=> "ga_tag_body"
						]
					]
				]
			]
		],
		"elements"=> [
						[
							"type" => "checkbox",
							"name" => "Michael Bennett Homes",
							"description" => __("Michael Bennett theme override.", "airoom"),
							"id" => "michael_bennett",
							"default" => ""
						],
						[
							"type"=> "image",
							"name"=> "Company Logo",
							"description"=> "The company's main logo.",
							"default"=> "",
							"id"=> "logo_main"
						],
						[
							"type"=> "image",
							"name"=> "Company Alt Logo",
							"description"=> "The company's main alt logo.",
							"default"=> "",
							"id"=> "logo_alt"
						],
						[
							"type"=> "image",
							"name"=> "Company Footer Logo",
							"description"=> "The company's logo that displays in the footer.",
							"default"=> "",
							"id"=> "logo_footer"
						]


			]
		],
	"typography"=> [
		"icon"=> "fas fa-pencil-alt",
		"elements" => [
			[
				"type"=> "type",
				"name"=> "Body",
				"description"=> "The font family and style for the body of the site.",
				"default"=> "",
				"id"=> "body"
			],
			[
				"type"=> "toggle",
				"name"=> "Header Tags",
				"opt" => [
					[
						"type"=> "type",
						"name"=> "H1",
						"description"=> "The font family and style for the H1 tag.",
						"default"=> "",
						"id"=> "h1"
					],
					[
						"type"=> "type",
						"name"=> "H2",
						"description"=> "The font family and style for the H2 tag.",
						"default"=> "",
						"id"=> "h2"
					],
					[
						"type"=> "type",
						"name"=> "H3",
						"description"=> "The font family and style for the H3 tag.",
						"default"=> "",
						"id"=> "h3"
					],
					[
						"type"=> "type",
						"name"=> "H4",
						"description"=> "The font family and style for the H4 tag.",
						"default"=> "",
						"id"=> "h4"
					],
					[
						"type"=> "type",
						"name"=> "H5",
						"description"=> "The font family and style for the H5 tag.",
						"default"=> "",
						"id"=> "h5"
					],
					[
						"type"=> "type",
						"name"=> "H6",
						"description"=> "The font family and style for the H6 tag.",
						"default"=> "",
						"id"=> "h6"
					]
				]
			]
		]
	],
	"contact"=> [
		"icon"=> "fas fa-phone",
		"subHeading"=> "Contact",
		"sub"=> [
			"Social Media"=> [
				[
					"type"=> "social",
					"name"=> "Social Media",
					"description"=> "Add and arrange all of your social media profiles. The social media icons can be displayed either using the available widget or the [airoom_social] shortcode.",
					"default"=> "standard",
					"id"=> "social"
				]
			]
		],
		"elements" => [
			[
				"type" => "header",
				"name" => "Contact Navigation",
				'description' => 'Below will change the navigation contact text.'
			],
			[
				"type"=> "text",
				"name"=> "Head Contact Text",
				"description"=> "Contact text",
				"default"=> "Client",
				"id"=> "contact_header_text"
			],
			[
				"type"=> "text",
				"name"=> "Header Contact Link",
				"description"=> "Where contact links to",
				"default"=> "",
				"id"=> "contact_header_link"
			],
			[
				"type" => "header",
				"name" => "Footer Contact Information",
				'description' => 'Below is the footer company information.'
			],
			[
				"type"=> "text",
				"name"=> "Mobile Start A Project Page",
				"description"=> "The page to open when the mobile start your project is clicked",
				"default"=> "",
				"id"=> "form_footer_mobile"
			],
			[
				"type"=> "editor",
				"name"=> "Description",
				"description"=> "Footer description that goes under the footer logo",
				"default"=> "",
				"id"=> "footer_description"
			],
			[
				"type"=> "text",
				"name"=> "Address 1",
				"description"=> "Street address to location 1",
				"default"=> "",
				"id"=> "address_1"
			],
			[
				"type"=> "text",
				"name"=> "City, state zip 1",
				"description"=> "The city, state zip to location 1",
				"default"=> "",
				"id"=> "city_state_zip_1"
			],
			[
				"type"=> "text",
				"name"=> "Google Maps link",
				"description"=> "The Google Maps url to location 1",
				"default"=> "",
				"id"=> "maps_url_1"
			],
			[
				"type"=> "text",
				"name"=> "Address 2",
				"description"=> "Street address to location 2",
				"default"=> "",
				"id"=> "address_2"
			],
			[
				"type"=> "text",
				"name"=> "City, state zip 2",
				"description"=> "The city, state zip to location 2",
				"default"=> "",
				"id"=> "city_state_zip_2"
			],
			[
				"type"=> "text",
				"name"=> "Google Maps link",
				"description"=> "The Google Maps url to location 2",
				"default"=> "",
				"id"=> "maps_url_2"
			],
		]
	],
	"copyright"=> [
		"icon" => "fas fa-desktop",
		"elements" =>[
			[
				"type"=> "text",
				"name"=> "Copyright first line",
				"description"=> "The first line of the copyright information for the site.",
				"default"=> "",
				"id"=> "copyright_1",
				"addDescription"=> "Legend=> %copy% = &copy;; %year% = Current Year; %site% = Site Name"
			],
			[
				"type"=> "text",
				"name"=> "Copyright second line",
				"description"=> "The second line of the copyright information for the site.",
				"default"=> "",
				"id"=> "copyright_2",
				"addDescription"=> "Legend=> %copy% = &copy;; %year% = Current Year; %site% = Site Name"
			]
		]
	],
	"advanced" => [
		"icon" => "fas fa-code",
		"elements" => [
			[
				"type"=> "js",
				"name"=> "Custom Header Scripts",
				"description"=> "Anything placed here will be added to the <head> tag.",
				"addDescription"=> "All code should be wrapper in &lt;script&gt;&lt;/script&gt;",
				"default"=> "",
				"id"=> "head_script"
			],
			[
				"type"=> "js",
				"name"=> "Custom Footer Scripts",
				"description"=> "Anything placed here will be add before the closing body tag.",
				"addDescription"=> "All code should be wrapper in &lt;script&gt;&lt;/script&gt;",
				"default"=> "",
				"id"=> "footer_script"
			]
		]
	],
];

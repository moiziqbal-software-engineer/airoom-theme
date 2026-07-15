<?php
global $metabox;

$metabox->single = [
	'config' => [
		'title' => 'Page Options',
		'id' => 'airoom-single-setup',
		'callback' => '',
		'pages' => [
			'post'
		],
		'context' => 'normal',
		'priority' => 'high',
		'autoload' => true,
	],
	'options' => [
		[
			"name" => __( "Post Options", "airoom"),
			"options" => [
				[
					"name" => __( "Read Time", "airoom" ),
					"description" => __("The users read time in minutes.", "airoom"),
					"id" => "read_time",
					"default" => "",
					"type" => "text"
				]
			]
		]
	]
];

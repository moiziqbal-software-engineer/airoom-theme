<?php


namespace Airoom\Controllers;

use Airoom\Controllers\Interfaces\ControllerInterface;
// use Airoo\Models\Posts;

class Category extends Home {

	/**
	 * Passes the view with the correct data to the page
	 *
	 * @return string
	 */
	public function view(): string
	{
		$cat = get_queried_object();

		$this->overrides();

		return $this->render('home', [
			'title' => $cat->name,
			'cat' => $this->getCategories()
		]);
	}
}

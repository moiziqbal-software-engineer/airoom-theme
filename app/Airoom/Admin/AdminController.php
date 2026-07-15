<?php
namespace Airoom\Airoom\Admin;


use Airoom\Airoom\Airoom;
use Illuminate\Http\Request;

/**
 * Class Controller
 *
 * Base controller class to be used to share functions for any controller
 *
 * @package Airoom\Controllers
 */

class AdminController {
	/**
	 * Holds the request information to pass to controllers
	 *
	 * @var Request|null
	 */
	protected ?Request $request = null;

	/**
	 * Controller constructor.
	 */
	public function __construct() {
		$this->request = Request::createFromGlobals();
	}

	/**
	 * Returns the view and extracts the data into the view
	 *
	 * @param $view
	 * @param array $data
	 *
	 * @return string
	 */
	private function render( string $view, $data = []): string {

		//Get the template string
		$template = $this->admin_template_part( $view );
		if(count($data)) extract($data);

		//Check to make sure that the file exists
		if( ! file_exists($template) ) throw new \Exception('Admin template file missing.');


		ob_start();
		include($template);

		return ob_get_clean();
	}

	/**
	 * Gets the admin template file
	 *
	 *
	 * @param $template
	 *
	 * @return string
	 */
	private function admin_template_part( $template ): string{
		$location = implode('/', explode('.', $template));
		$location = AIROOM_DIR . '/admin_includes/' . $location . '.php';

		return $location;
	}

	/**
	 * Echos the rendered page
	 *
	 * @param string $view
	 * @param array $data
	 */
	protected function view( string $view, $data = []): void{
		try {
			echo $this->render( $view, $data );
		} catch ( \Exception $e){
			echo 'There was an error';
		}
	}

}

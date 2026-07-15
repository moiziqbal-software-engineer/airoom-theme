<?php

namespace Airoom\Controllers;

use Illuminate\Http\Request;

/**
 * Class Controller
 *
 * Base controller class to be used to share functions for any controller
 *
 * @package Airoom\Controllers
 */
class Controller {
	/**
	 * Holds the request information to pass to controllers
	 *
	 * @var Request|null
	 */
	protected $request = null;

	/**
	 * Holds the content to be extended
	 *
	 * @var string
	 */
	private $_extend = '';

	/**
	 * Hold the html of the child template
	 *
	 * @var string
	 */
	private $_html = '';

	/**
	 * Controller constructor.
	 */
	public function __construct() {
		session_start();
		$this->request = Request::createFromGlobals();

		if ( isset( $_SESSION['airoom_errors'] ) ) {
			$this->errors( json_decode( $_SESSION['airoom_errors']) );
			unset( $_SESSION['airoom_errors'] );
		}
	}

	/**
	 * Returns the view and extracts the data into the view
	 *
	 * @param $view
	 * @param array $data
	 *
	 * @return string
	 */
	protected function render( $view, $data = []): string
	{
		//Handles getting the template string to include
		$template = airoom_template_part($view, true);
		if ( count($data) ) extract($data);

		ob_start();
		if ( $template && file_exists($template) ) {
			include($template);
		} else {
			airoom_template_part('index');
		}

		//Handles template file extensions
		if ( ! empty($this->_extend) ) {
			$this->_html = ob_get_clean();

			//Get the extended template
			ob_start();
			include($this->_extend);

			return ob_get_clean();
		}

		return ob_get_clean();
	}

	/**
	 * Special handler for assignable WP page templates
	 *
	 * @param $view
	 * @param array $data
	 *
	 * @return false|string
	 */
	protected function renderTemplate($view, $data = [])
	{

		$template = AIROOM_DIR . '/page-templates/' . $view . '.php';
		if(count($data)){
			extract($data);
		}

		ob_start();
		include($template);

		return ob_get_clean();
	}

	/**
	 * Handles extending a template to be reused
	 *
	 * This is called from within the template itself not from within a Controller Class
	 *
	 * @param $view
	 */
	protected function airoom_extends( $view, $data = [] ){
		$this->_extend = airoom_template_part($view, true, $data);
	}

	/**
	 * Defines errors to highlight
	 *
	 * @param array $errors
	 *
	 * @return void
	 */
	protected function errors ( array $errors ): void
	{
		add_action('airoom_after_body', function() use ( $errors ) {
			echo '<div class="airoom-body-errors">';

			foreach ( $errors as $e ) {
				?>
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<strong><?= $e; ?></strong>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php
			}

			echo '</div>';
		});
	}

	/**
	 * Returns the html from child template to the parent. In the parent template the below should exist where
	 * the desired content should be displayed
	 *
	 * <code>
	 * <?= $this->content(); ?>
	 * </code>
	 *	 *
	 * @return mixed
	 */
	protected function content(){
		return $this->_html;
	}
}

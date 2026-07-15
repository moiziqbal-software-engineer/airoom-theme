<?php

namespace Airoom\Setup;

/**
 * Class AdminDashboard
 *
 * Build the theme settings menu
 *
 * @package Airoom
 */

class AdminDashboard {
	/**
	 * Holds the menu HTML string
	 *
	 * @var string
	 */
	private $_menu = '';

	/**
	 * Holds the main content HTML string
	 *
	 * @var string
	 */
	private $_content = '';

	/**
	 * Holds the saved data array
	 *
	 * @var mixed|void
	 */
	private $_saved;

	/**
	 * Holds an instance this class
	 *
	 * @var null
	 */
	private static $_instance = null;

	/**
	 * AdminDashboard constructor.
	 *
	 * @param $saved
	 */
	private function __construct( $saved ) {

		//Get all saved theme values
		$this->_saved = $saved;

		//Creates the core admin menu
		add_action( 'admin_menu', array( $this, 'add_theme_page' ) );

	}

	/**
	 * Starts the admin menu dashboard
	 *
	 * @param $saved
	 *
	 * @return AdminDashboard|null
	 */
	public static function start( $saved ){
		if(! self::$_instance instanceof self){
			self::$_instance = new self( $saved );
		}

		return self::$_instance;
	}

	/**
	 * Create the admin menu link as a sub link of the appearance tab
	 *
	 * @since 3.0.0
	 */
	public function add_theme_page(){
		add_menu_page(
			env('THEME_NAME') . ' Theme Settings',
			env('THEME_NAME'),
			'administrator',
			strtolower(env('THEME_NAME')),
			array( $this, 'create_admin_page' ),
			AIROOM_URI . '/dist/images/Wing-icon.png',
			2
		);
	}

	/**
	 * Builds the menu page
	 *
	 * @param $fields
	 */
	private function build( $fields ){
		$this->_menu .= '<ul id="airoom-menu">';

		$this->menu( $fields );

		$this->_menu .= '</ul>';

	}

	/**
	 * Build the navigation and any sub-menus
	 *
	 * @param $options
	 */
	private function menu( $options ){

		foreach( $options as $k => $v ){

			$this->_menu .= '<li class="airoom-menu-item">';
			$this->_menu .= '<a href="#" data-content="'. strtolower(str_replace(' ', '-', $k)) .'" class="parent">';
			$this->_menu .=	'<i class="'. $v['icon'] .' fa-fw"></i>' . ucwords($k);
			$this->_menu .= '</a>';

			if(isset($v['elements']) && !empty($v['elements'])){

				$this->content($k, $v['elements']);

			}


			if(isset($v['sub']) && !empty($v['sub'])){
				$this->_menu .= '<div class="sub-drop"><i class="fas fa-caret-down"></i></div>';

				$this->_menu .= '<ul class="airoom-sub-menu">';
				$this->_menu .= '<li><a href="#" data-content="'. strtolower(str_replace(' ', '-', $k)) .'">'. $v['subHeading'] .'</a></li>';

				foreach( $v['sub'] as $i => $r){
					$this->_menu .= '<li>';
					$this->_menu .=	'<a href="#" data-content="'. strtolower(str_replace(' ', '-', $i)) .'">';
					$this->_menu .= ucfirst($i);
					$this->_menu .= '</a>';
					$this->_menu .= '</li>';

					$this->content($i, $r);
				}

				$this->_menu .= '</ul>';
			}

			$this->_menu .= '</li>';

		}
	}


	/**
	 * Builds the primary content section of setting page
	 *
	 * @param $class
	 * @param $options
	 */
	private function content( $class, $options ){

		$this->_content .= '<div class="airoom-content container-fluid hide '. strtolower(str_replace(' ', '-', $class)) .'">';

		foreach($options as $k) {
			$obj = '\\Airoom\\Setup\\Menu\\' . ucfirst($k['type']) . '\\' . ucfirst($k['type']);

			if(class_exists($obj)) {
				$this->_content .= new $obj( $k, $this->_saved );
			}
		}

		$this->_content .= '</div>';

	}

	/**
	 * @since 3.0.0
	 *
	 * Creates the html for the admin theme options pages
	 */
	public function create_admin_page(){
		//Build the theme setting page
		$this->build( Config::get('admin') );

		add_filter('admin_footer_text', array($this, 'change_admin_footer'));

		?>
		<script>
            var body = document.querySelector('body');
            body.classList.add('airoom-options-area');
		</script>

		<div class="airoom-wrap container-fluid">
			<form id="airoom-control" method="post" action="">
				<header>
					<div class="ant-row airoom-info">
						<div class="ant-col-24 airoom-framedata">
							<img src="<?= AIROOM_URI; ?>/dist/images/Pegasus.png">
							<div class="framework-info">
								<span><?= env('FRAMEWORK'); ?></span>
								<span>v<?= env('VERSION'); ?></span>
							</div>
						</div>
					</div>
				</header>

				<section class="ant-row airoom-save">
					<div class="ant-col-md-4">

					</div>
					<div class="ant-col-md-20">
						<div class="airoom-save-message">
							<div class="need-save"> Options Changed</div>
						</div>
						<button type="submit" class="save"><i class="fas fa-fw fa-save"></i> Save</button>
						<button type="reset" class="reset"><i class="fas fa-redo"></i> Reset</button>
					</div>
					<div class="save-control ant-col-24">
						<div class="save-message">Saving...</div>
					</div>
				</section>

				<main>
					<div class="ant-row">
						<div class="ant-col-md-4 airoom-menu">
							<?= $this->_menu; ?>
						</div>
						<div class="ant-col-md-20 airoom-content-wrap">
							<?= $this->_content; ?>
						</div>
					</div>
				</main>
			</form>
		</div>
		<?php

	}

	/**
	 * Adds the airoom framework acknowledgement to the footer of the admin screen.
	 *
	 * @since 1.0.0
	 */
	public function change_admin_footer(){
		echo 'Powered by The '. $_ENV['FRAMEWORK'] .' Framework';
	}

}

<?php

namespace Airoom\Setup;

class Ajax
{
    /**
     * Holds and instance of this class
     *
     * @var null
     */
    private static $_instance = null;

    /**
     * Holds the array of saved setting values
     *
     * @var array
     */
    private static $saved = [];

    /**
     * Ajax constructor.
     *
     * @param $saved
     */
    private function __construct($saved)
    {
        self::$saved = $saved;

	    //Theme options save
	    add_action('wp_ajax_save_airoom', array($this, 'admin_save'));
	    add_action('wp_ajax_nopriv_save_airoom', array($this, 'admin_save'));


        //Create repeatable ajax
        //Adds a new row based on the current data
        add_action('wp_ajax_add_repeat', ['Airoom\Setup\Menu\Repeat\Repeat', 'add_row']);

    }

    /**
     * Starts the ajax class
     *
     * @param $saved
     *
     * @return Ajax|null
     */
    public static function getInstance($saved)
    {

        if (!self::$_instance instanceof self) {
            self::$_instance = new self($saved);
        }

        return self::$_instance;
    }

	/**
	 * Handles saving the theme setting via ajax
	 */
	public function admin_save(){
		//@TODO: Add proper documents within this method and clean up code
		$data = $_POST['info'];

		$final_data = [];

		$check = '';
		for($i = 0; $i < count($data); $i++){

			if(($pos = strpos($data[$i]['name'], '[')) !== false){
				$lead = substr($data[$i]['name'], 0, $pos);
			}else{
				$lead = '';
			}

			if ( !empty($lead) ) {

				preg_match_all('/\\[(.*?)\\]/', $data[$i]['name'], $match);
				if(count($match[1]) > 1){
					$final_data[ $lead ][ $match[1][0] ][ $match[1][1] ] = $data[ $i ]['value'];
				}else {

					if(!empty($match[1][0])) {

						if ( $match[1][0] != $check ) {
							$final_data[ $lead ][ $match[1][0] ] = $data[ $i ]['value'];
						} else {
							$final_data[ $lead ][ $match[1][0] ] .= ',' . $data[ $i ]['value'];
						}

						$check = $match[1][0];

					}else{

						if($lead != $check){
							$final_data[$lead] = $data[ $i ]['value'];
						}else{
							$final_data[$lead] .= ',' . $data[$i]['value'];
						}

						$check = $lead;
					}
				}
			} else {
				$final_data[$data[$i]['name']] = $data[$i]['value'];
			}
		}

		if($final_data == self::$saved){
			echo 'success';
			exit();
		}

		if(update_option('airoom', $final_data)){

			echo 'success';
			exit();
		} else {

			echo 'failed';
			exit();
		}
	}

}

<?php

namespace Airoom\Airoom\Traits;

trait FileLocate
{
    private $loaded = [];

    /**
     * Returns the desired asset file
     *
     * @param $folder
     * @param $file
     *
     * @return false|string
     */
    private function file_locate($folder, $file)
    {
        $path = AIROOM_DIR . '/dist/' . $folder . '/*';
        $files = glob($path);

        $regex = '/(' . $file . ')[.|-][a-z0-9]*[.]?/';

        foreach ($files as $f) {
            if ( preg_match($regex, $f) && strpos($f, '.map') === false ) {
                if( !in_array($f, $this->loaded) ) {
                    array_push($this->loaded, $f);
                    return substr( $f, strrpos( $f, '/' ) + 1 );
                }
            }
        }
    }

	/**
	 * Returns the desired asset file
	 *
	 * @param $folder
	 * @param $file
	 *
	 * @return false|string
	 */
	private function file_locate_cache_buster_css($folder, $file)
	{
		$manifest = AIROOM_DIR . '/dist/mix-manifest.json';
		if ( file_exists($manifest) ) {
			$config = json_decode(file_get_contents($manifest), true);

			if( isset($config['/css/'. $file . '.css']) ) {
				return $config['/css/'. $file . '.css'];
			}
		}

	}
}

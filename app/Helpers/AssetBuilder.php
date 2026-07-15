<?php

namespace Airoom\Helpers;

/**
 * Class AssetBuilder
 *
 * This loads all the script assets and enqueues or registers them on the fly
 *
 * @package Airoom\Helpers
 * @author francis@cognistx.com
 */
class AssetBuilder
{
    /**
     * Holds the theme asset url
     *
     * @var string
     */
    private string $base_url;

    /**
     * Holds the base assets
     *
     * @var array
     */
    private array $assets = [];

    /**
     * Holds all of the vendor files
     *
     * @var array
     */
    private array $vendors = [];

    /**
     * Holds an array of the assets and their vendor files
     *
     * @var array
     */
    private array $mappings = [];

    /**
     * Holds production assets
     *
     * @var array
     */
    private array $production = [];

    /**
     * Keep track of vendor files that have been rendered to avoid double loading
     *
     * @var array
     */
    private array $loaded = [];

    /**
     * Assets that have or shouldn't be loaded
     *
     * @var array
     */
    private $dequeued = [];

    /**
     * Holds an instance of the class
     *
     * @var
     */
    private static $instance;

    /**
     * AssetBuilder constructor.
     */
    private function __construct() {
        $this->base_url = AIROOM_URI . '/dist';

        $this->getAssets();
        $this->getVendors();
        $this->mapAssetsToVendors();
    }

    /**
     * Loads the class
     *
     * @return AssetBuilder
     */
    public static function load(): AssetBuilder {
        if ( ! self::$instance instanceof self) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Runs the enqueue or register functionality
     *
     * @param $asset
     * @param bool $enqueue
     * @param bool $in_footer
     * @param bool $vendor_footer
     */
    public function build( $asset, bool $enqueue = true, bool $in_footer = true, bool $vendor_footer = true )
    {
        if ( in_array($asset, $this->assets) && ! in_array($asset, $this->dequeued) ) {
            if ( $enqueue ) : $this->enqueue( $asset, $in_footer, $vendor_footer );
            else : $this->register( $asset, $in_footer, $vendor_footer ); endif;
        }
    }

    /**
     * Removes queued scripts
     *
     * @param $asset
     *
     * @return void
     */
    public function unbuild( $asset )
    {
        if ( in_array($asset, $this->assets) ) {
            $this->dequeue( $asset );
        }
    }

    /**
     * Builds the register scripts
     *
     * @param $asset
     * @param $in_footer
     * @param $vendor_footer
     */
    private function register( $asset, $in_footer, $vendor_footer )
    {
        $vendors = [];
        foreach ( $this->mappings[$asset] as $k => $url ) {
            $vendors[] = $asset . $k;
            wp_register_script( $asset . $k, $url, null, null, $vendor_footer );
        }

        wp_register_script( $asset . '-airoom', $this->base_url . $this->envAssetGet($asset), $vendors, null, $in_footer );
    }


    /**
     * Builds the enqueue scripts
     *
     * @param $asset
     * @param $in_footer
     * @param $vendor_footer
     */
    private function enqueue ( $asset, $in_footer, $vendor_footer )
    {
        $vendors = [];
        foreach ( $this->mappings[$asset] as $k => $url ) {
            if( !in_array($url, $this->loaded) ) {
                $vendors[]      = $asset . $k;
                $this->loaded[] = $url;
                wp_enqueue_script( $asset . $k, $url, null, null, $vendor_footer );
            }
        }

        wp_enqueue_script( $asset . '-airoom', $this->base_url . $this->envAssetGet($asset), $vendors, null, $in_footer );
    }

    /**
     * Dequeues the script assets
     *
     * @param $asset
     *
     * @return void
     */
    private function dequeue ( $asset ) {
        foreach ( $this->mappings[$asset] as $k => $url ) {
            $this->dequeued[] = $asset;

            if ( in_array($url, $this->loaded) ) {
                $key = array_search($url, $this->loaded);
                unset($this->loaded[$key]);

                wp_dequeue_script( $asset . $k );
            }
        }

        wp_dequeue_script( $asset . '-airoom' );
    }

    /**
     * Checks if there is a production version of the asset
     *
     * @param $asset
     *
     * @return mixed
     */
    private function envAssetGet( $asset ) {
        return $this->production[ $asset ] ?? $asset . '.js';
    }

    /**
     * Map the assets to the vendor files
     */
    private function mapAssetsToVendors()
    {
        foreach( $this->assets as $a ) {
            $vendors = array_map(function( $e ) use ($a) {
                $test = str_replace(AIROOM_DIR,'', $e);

                if(strpos($test, $a) !== false) return AIROOM_URI . $test;
            }, $this->vendors);

            $this->mappings[$a] = array_values(array_filter($vendors));
        }
    }

    /**
     *
     * Checks if there are production assets
     *
     */
    private function checkProductionAssets(){
        $manifest = __DIR__ . '/../../resources/dist/mix-manifest.json';
        if ( file_exists($manifest) ) {
            $config = json_decode(file_get_contents($manifest), true);

            collect($this->assets)->each(function( $value ) use ($config) {
                if( isset($config['/js/'. $value . '.js']) ) {
                    $this->production[$value] = $config['/js/'. $value . '.js'];
                }
            });
        }
    }

    /**
     * Get all the base assets
     */
    private function getAssets()
    {
        $config = file_get_contents(__DIR__ . './../../config.json');
        $config = json_decode( $config, true);

        $this->assets = array_map(function( $e ){
            preg_match('%([-a-z_]+)\.%', $e, $match);
            return $match[1];
        }, $config['entries']['script']);

        $this->checkProductionAssets();
    }

    /**
     * Get all of the vendor files
     */
    private function getVendors()
    {
        $path = AIROOM_DIR . '/dist/js/*';
        $files = glob($path);

        collect($files)->each(function( $e ) use (&$vendors) {
            if( strpos($e, 'vendors') !== false ) {
                $this->vendors[] = $e;
            }
        });
    }
}

<?php

namespace Airoom\Setup;

/**
 * Class Loader
 *
 * Loads files located in directories with the lib folder
 *
 * Caution: Do not load classes from the app directory as composer autoloads those files.
 *
 * @package Airoom\Setup
 */
class Loader
{
    /**
     * Loader constructor.
     *
     * @param $includes
     */
    public function __construct($includes)
    {

        $this->init($includes);

    }

    /**
     * Finds all file within directory and includes them
     *
     * @param $dir
     */
    private function init($dir)
    {

        foreach ($dir as $path) {

            if (file_exists($path)) {
                $files = new \DirectoryIterator($path);

                foreach ($files as $file) {
                    if (!$this->is_dot($file)) {
                        if ($this->is_php($file)) {
                            include_once($path . '/' . $file->getFilename());
                        }
                    }
                }
            }
        }
    }

    /**
     * Checks if the found file is a hidden file
     *
     * @param $file
     *
     * @return mixed
     */
    private function is_dot($file)
    {
        return $file->isDot();
    }

    /**
     * Checks to make sure that the file is a php file
     *
     * @param $file
     *
     * @return bool
     */
    private function is_php($file): bool
    {
        return ($file->getExtension() === 'php') ? true : false;
    }
}

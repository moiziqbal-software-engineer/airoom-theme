<?php

namespace Airoom\Setup\Base;

/**
 * Class MenuAbstract
 * @package Airoom
 */
abstract class MenuAbstract
{
    /**
     * @var string
     */
    protected $_display = '';

    /**
     * Stop class from being cloned
     */
    private function __clone()
    {
    }

    /**
     * @return string
     */
    function __toString()
    {
        return $this->_display;
    }
}

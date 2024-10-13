<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Repository
{

    public function new(string $class = '', array $parameters = [])
    {
        if (preg_match('/^.*Repository$/', $class) === 0) {
            $class .= 'Repository';
        }
        require_once APPPATH . 'repositories/' . ucfirst($class) . '.php';

        return new $class(...$parameters);
    }

}

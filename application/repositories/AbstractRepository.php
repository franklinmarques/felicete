<?php

defined('BASEPATH') or exit('No direct script access allowed');

abstract class AbstractRepository
{

    private $_CI;
    protected $id_empresa;

    //--------------------------------------------------------------------

    public function __construct()
    {
        $this->_CI = &get_instance();
        $this->setEmpresa();
    }

    //--------------------------------------------------------------------

    private function setEmpresa()
    {
        if ($this->session->userdata('logado') and $this->session->userdata('tipo') != 'administrador') {
            $this->id_empresa = $this->session->userdata('empresa');
        } elseif ($this->config->item('index_page')) {
            $empresa = $this->db
                ->select('id')
                ->where('url', $this->config->item('index_page'))
                ->get('usuario')
                ->row();
            $this->id_empresa = $empresa->id ?? null;
        }
    }

    //--------------------------------------------------------------------

    public function select($defaultText, $defaultValue = '')
    {

    }

    //--------------------------------------------------------------------

    public function __get($key)
    {
        return $this->_CI->$key;
    }

}

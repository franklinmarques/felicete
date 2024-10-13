<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Tabela_de_ativos extends MY_Controller
{
    public function index()
    {
        $this->load->view('tabela_de_ativos');
    }
}

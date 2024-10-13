<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Candidatos extends CI_Controller
{
    public function index()
    {
        $this->load->view('candidatos');
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        //
    }
}

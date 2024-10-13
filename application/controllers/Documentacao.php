<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documentacao extends MY_Controller
{
    public function visualizar(string $url = null)
    {
        $data = $this->db
            ->where('url_pagina', $url)
            ->get('abcbr304_processos')
            ->row();

        $this->load->view('documentacao', ['processo' => $data]);
    }
}

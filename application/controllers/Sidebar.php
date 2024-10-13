<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sidebar extends MY_Controller
{
    public function gerar_localizacao(string $latitude = null, string $longitude = null)
    {
        $localizacao = $this->session->userdata('localizacao');
        if (empty($localizacao) && !empty($latitude) && !empty($longitude)) {
            $this->session->set_userdata(['localizacao' => ['latitude' => $latitude, 'longitude' => $longitude]]);
            exit('success');
        }

        exit('error');
    }
}

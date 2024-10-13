<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_site_busca_model extends MY_Model
{
    protected $table = 'icom_sp_sites_busca';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'link_acesso' => 'required|max_length[255]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}

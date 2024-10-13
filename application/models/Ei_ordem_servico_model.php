<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_ordem_servico_model extends MY_Model
{
    protected $table = 'ei_ordens_servico';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_contrato' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'numero_empenho' => 'max_length[255]',
        'ano' => 'required|is_natural_no_zero|max_length[4]',
        'semestre' => 'required|numeric|max_length[1]',
        'escolas_nao_cadastradas' => 'max_length[4294967295]',
    ];

    //--------------------------------------------------------------------

}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_percepcao_grupo_concorrente_model extends MY_Model
{
    protected $table = 'analise_percepcao_grupos_concorrentes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_grupo' => 'required|is_natural_no_zero|max_length[11]',
        'id_concorrente' => 'required|is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_objetivo_profissional_model extends MY_Model
{
    protected $table = 'recrutamento_objetivos_profissionais';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'objetivos' => 'required|max_length[65535]',
        'areas_interesse' => 'required|max_length[65535]',
        'pretensao_salarial' => 'decimal|max_length[11]',
    ];

    //--------------------------------------------------------------------

}

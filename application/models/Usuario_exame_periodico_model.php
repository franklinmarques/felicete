<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_exame_periodico_model extends MY_Model
{
    protected $table = 'usuarios_exames_periodicos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|is_natural_no_zero|max_length[11]',
        'data_programada' => 'required|valid_date',
        'data_realizacao' => 'valid_date',
        'data_entrega' => 'valid_date',
        'data_entrega_copia' => 'valid_date',
        'local_exame' => 'max_length[255]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}

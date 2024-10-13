<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documento_model extends MY_Model
{
    protected $table = 'documentos';
    protected $createdField = 'data_cadastro';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'id_tipo' => 'integer|max_length[11]',
        'id_colaborador' => 'integer|max_length[11]',
        'data_cadastro' => 'required|valid_datetime',
        'descricao' => 'required|max_length[200]',
        'arquivo' => 'max_length[65535]',
        'observacoes' => 'max_length[65535]',
    ];

    //--------------------------------------------------------------------

}

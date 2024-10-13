<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Documento_tipo_model extends MY_Model
{
    protected $table = 'documentos_tipos';
    protected $createdField = 'data_cadastro';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'data_cadastro' => 'required|valid_datetime',
        'descricao' => 'required|max_length[200]',
        'categoria' => 'integer|exact_length[1]',
    ];

    public const CATEGORIAS = [
        '1' => 'Colaborador',
        '2' => 'Organização',
    ];

    //--------------------------------------------------------------------

}

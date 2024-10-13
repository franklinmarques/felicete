<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_comunicado_model extends MY_Model
{
    protected $table = 'icom_sp_comunicados';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_subcategoria' => 'required|is_natural_no_zero|max_length[11]',
        'numero' => 'required|max_length[10]',
        'data' => 'required|valid_date',
        'tipo' => 'is_natural_no_zero|less_than_equal_to[3]',
        'titulo' => 'required|max_length[50]',
        'conteudo' => 'max_length[65535]',
        'arquivo' => 'max_length[255]',
        'palavras_chave' => 'max_length[65535]',
        'ativo' => 'exact_length[1]',
    ];

    protected $uploadConfig = ['arquivo' => ['upload_path' => './arquivos/icom/videos/', 'allowed_types' => '*']];

    //--------------------------------------------------------------------

}

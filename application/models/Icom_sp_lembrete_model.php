<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_lembrete_model extends MY_Model
{
    protected $table = 'icom_sp_lembretes';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'titulo' => 'required|max_length[50]',
        'tipo' => 'is_natural_no_zero|less_than_equal_to[3]',
        'conteudo_texto' => 'max_length[65535]',
        'arquivo_video' => 'max_length[255]',
        'palavras_chave' => 'max_length[65535]',
        'ativo' => 'exact_length[1]',
    ];

    protected $uploadConfig = [
        'arquivo_video' => ['upload_path' => './arquivos/icom/videos/', 'allowed_types' => '*'],
    ];

    //--------------------------------------------------------------------

}

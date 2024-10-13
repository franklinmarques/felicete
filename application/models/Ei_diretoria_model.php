<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ei_diretoria_model extends MY_Model
{
    protected $table = 'ei_diretorias';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[100]',
        'alias' => 'max_length[100]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'depto' => 'required|max_length[255]',
        'municipio' => 'required|max_length[100]',
        'telefone' => 'max_length[30]',
        'id_coordenador' => 'is_natural_no_zero|max_length[11]',
        'nome_supervisor' => 'max_length[255]',
        'email_supervisor' => 'valid_email|max_length[255]',
        'nome_coordenador' => 'max_length[255]',
        'email_coordenador' => 'valid_email|max_length[255]',
        'nome_administrativo' => 'max_length[255]',
        'email_administrativo' => 'valid_email|max_length[255]',
        'depto_cliente' => 'max_length[255]',
        'cargo_coordenador' => 'max_length[255]',
        'cargo_supervisor' => 'max_length[255]',
        'assinatura_digital_coordenador' => 'max_length[255]',
        'senha_exclusao' => 'max_length[255]',
    ];
    
    protected $uploadConfig = [
        'assinatura_digital_coordenador' => ['upload_path' => './arquivos/ei/assinatura_digital/', 'allowed_types' => 'gif|jpg|jpeg|png'],
    ];

    //--------------------------------------------------------------------

}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Biblioteca_model extends MY_Model
{
    protected $table = 'biblioteca';
    protected $createdField = 'datacadastro';
    protected $updatedField = 'dataeditado';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario' => 'required|integer|max_length[11]',
        'tipo' => 'required|integer|max_length[11]',
        'categoria' => 'required|integer|max_length[11]',
        'titulo' => 'required|max_length[255]',
        'descricao' => 'required|max_length[4294967295]',
        'link' => 'required|max_length[255]',
        'disciplina' => 'required|max_length[255]',
        'ano_serie' => 'required|max_length[255]',
        'tema_curricular' => 'required|max_length[255]',
        'uso' => 'required|max_length[255]',
        'licenca' => 'required|max_length[255]',
        'produzido_por' => 'required|max_length[255]',
        'tags' => 'required|max_length[4294967295]',
        'data_cadastro' => 'required|valid_datetime',
        'data_editado' => 'required|valid_datetime',
    ];

    //--------------------------------------------------------------------

}

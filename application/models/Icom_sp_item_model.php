<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_item_model extends MY_Model
{
    protected $table = 'icom_sp_itens';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'tipo' => 'required|max_length[13]',
        'versao' => 'required|max_length[50]',
        'mes' => 'required|is_natural_no_zero|less_than_equal_to[12]',
        'ano' => 'required|numeric|max_length[4]',
        'descricao' => 'max_length[65535]',
        'arquivo' => 'required|uploaded[arquivo]|max_length[255]',
        'privado' => 'exact_length[1]',
    ];

    protected $uploadConfig = [
        'arquivo' => ['upload_path' => './arquivos/icom/pdf/', 'allowed_types' => 'pdf']
    ];

    public const TIPOS = [
        'escala' => 'Escala',
        'pausa' => 'Pausa',
        'manual' => 'Manual',
        'escalonamento' => 'Escalonamento',
        'revezamento' => 'Revezamento',
    ];
    public const TIPOS_OLD = [
        '1' => 'Manual',
        '13' => 'Escala',
        '2' => 'Escala Folgas ABR',
        '3' => 'Escala Folgas ICOM',
        '4' => 'Escala Folgas ABR/ICOM',
        '5' => 'Escala Final de Semana ABR',
        '6' => 'Escala Final de Semana ICOM',
        '7' => 'Escala Final de Semana ABR/ICOM',
        '8' => 'Folga Bônus ABR',
        '9' => 'Folga Bônus ICOM',
        '10' => 'Folga Bônus ABR/ICOM',
        '11' => 'Revezamento ABR/ICOM',
        '12' => 'Escalonamento',
    ];

    //--------------------------------------------------------------------

}

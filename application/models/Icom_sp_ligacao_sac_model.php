<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_sp_ligacao_sac_model extends MY_Model
{
    protected $table = 'icom_sp_ligacoes_sac';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'nome_empresa' => 'required|max_length[255]',
        'protocolo' => 'required|max_length[25]',
        'telefone' => 'max_length[100]',
        'atendimento' => 'required|in_list[R,X,T,W,P]',
        'tipo_servico' => 'required|max_length[255]',
        'privado' => 'exact_length[1]',
    ];

    public const TIPOS_ATENDIMENTO = [
        'R' => 'Realizado',
        'X' => 'Recusado',
        'T' => 'Encaminhado para TTS',
        'W' => 'Encaminhado para atendimento Webchat',
        'P' => 'Encaminhado para atendimento presencial',
    ];

    //--------------------------------------------------------------------

}

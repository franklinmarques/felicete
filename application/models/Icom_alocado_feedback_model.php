<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_alocado_feedback_model extends MY_Model
{
    protected $table = 'icom_alocados_feedbacks';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'id_usuario_orientador' => 'is_natural_no_zero|max_length[11]',
        'nome_usuario_orientador' => 'required|max_length[255]',
        'data' => 'required|valid_date',
        'descricao' => 'max_length[65535]',
        'avaliacao_desempenho' => 'max_length[65535]',
        'plano_desenvolimento_melhorias' => 'max_length[65535]',
        'resultado' => 'max_length[65535]',
        'comportamental_1' => 'numeric|less_than_equal_to[100]',
        'comportamental_2' => 'numeric|less_than_equal_to[100]',
        'comportamental_3' => 'numeric|less_than_equal_to[100]',
        'comportamental_4' => 'numeric|less_than_equal_to[100]',
        'comportamental_5' => 'numeric|less_than_equal_to[100]',
        'comportamental_6' => 'numeric|less_than_equal_to[100]',
        'qualidade_1' => 'numeric|less_than_equal_to[100]',
        'qualidade_2' => 'numeric|less_than_equal_to[100]',
        'qualidade_3' => 'numeric|less_than_equal_to[100]',
        'qualidade_4' => 'numeric|less_than_equal_to[100]',
        'qualidade_5' => 'numeric|less_than_equal_to[100]',
        'qualidade_6' => 'numeric|less_than_equal_to[100]',
        'qualidade_7' => 'numeric|less_than_equal_to[100]',
        'qualidade_8' => 'numeric|less_than_equal_to[100]',
        'qualidade_9' => 'numeric|less_than_equal_to[100]',
        'qualidade_10' => 'numeric|less_than_equal_to[100]',
        'qualidade_11' => 'numeric|less_than_equal_to[100]',
        'qualidade_12' => 'numeric|less_than_equal_to[100]',
        'qualidade_13' => 'numeric|less_than_equal_to[100]',
        'qualidade_14' => 'numeric|less_than_equal_to[100]',
        'qualidade_15' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_1' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_2' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_3' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_4' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_5' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_6' => 'numeric|less_than_equal_to[100]',
        'infraestrutura_7' => 'numeric|less_than_equal_to[100]',
        'quantitativo_1' => 'max_length[100]',
        'quantitativo_2' => 'max_length[100]',
        'quantitativo_3' => 'max_length[100]',
        'quantitativo_4' => 'max_length[100]',
        'quantitativo_5' => 'max_length[100]',
        'quantitativo_6' => 'max_length[100]',
        'quantitativo_7' => 'max_length[100]',
        'desempenho_cp' => 'numeric|less_than_equal_to[100]',
        'desempenho_mq' => 'numeric|less_than_equal_to[100]',
        'desempenho_dq' => 'numeric|less_than_equal_to[100]',
        'desempenho_global' => 'numeric|less_than_equal_to[100]',
    ];

    //--------------------------------------------------------------------

}

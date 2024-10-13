<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_alocacao_media_desempenho_model extends MY_Model
{
    protected $table = 'icom_alocacoes_medias_desempenho';
    protected $primaryKey = 'id_alocacao';
    protected $useAutoIncrement = false;
    protected $validationRules = [
        'id_alocacao' => 'required|is_natural_no_zero|max_length[11]',
        'comprometimento' => 'numeric|less_than_equal_to[5]',
        'pontualidade' => 'numeric|less_than_equal_to[5]',
        'script' => 'numeric|less_than_equal_to[5]',
        'simpatia' => 'numeric|less_than_equal_to[5]',
        'empatia' => 'numeric|less_than_equal_to[5]',
        'postura' => 'numeric|less_than_equal_to[5]',
        'ferramenta' => 'numeric|less_than_equal_to[5]',
        'tradutorio' => 'numeric|less_than_equal_to[5]',
        'linguistico' => 'numeric|less_than_equal_to[5]',
        'neutralidade' => 'numeric|less_than_equal_to[5]',
        'discricao' => 'numeric|less_than_equal_to[5]',
        'fidelidade' => 'numeric|less_than_equal_to[5]',
        'tempo_medio' => 'valid_time',
        'qtde_atendidas' => 'numeric|max_length[11]',
        'qtde_recusadas' => 'numeric|max_length[11]',
        'taxa_ocupacao' => 'numeric|max_length[7]',
        'taxa_absenteismo' => 'numeric|max_length[7]',
        'qtde_reclamacoes' => 'numeric|max_length[11]',
        'extra_1' => 'numeric|less_than_equal_to[5]',
        'extra_2' => 'numeric|less_than_equal_to[5]',
        'extra_3' => 'numeric|less_than_equal_to[5]',
        'total_comportamento_performance' => 'numeric|less_than_equal_to[5]',
        'total_monitoria_qualidade' => 'numeric|less_than_equal_to[5]',
        'total_desempenho_quantitativo' => 'numeric|max_length[11]',
        'total' => 'numeric|max_length[11]',
    ];

}

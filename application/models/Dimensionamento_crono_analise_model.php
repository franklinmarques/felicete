<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensionamento_crono_analise_model extends MY_Model
{
    protected $table = 'dimensionamento_crono_analises';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'id_processo' => 'is_natural_no_zero|max_length[11]',
        'data_inicio' => 'required|valid_date',
        'data_termino' => 'required|valid_date',
        'status' => 'exact_length[1]',
        'base_tempo' => 'exact_length[1]',
        'unidade_producao' => 'max_length[30]',
        'data_inicio_apuracao' => 'valid_date',
        'data_termino_apuracao' => 'valid_date',
        'tipo_apuracao' => 'exact_length[1]',
        'nivel_apuracao' => 'integer|max_length[1]',
        'id_processo_apuracao' => 'integer|max_length[11]',
        'id_atividade_apuracao' => 'integer|max_length[11]',
        'id_etapa_apuracao' => 'integer|max_length[11]',
        'status_apontamento' => 'integer|max_length[1]',
    ];

    //--------------------------------------------------------------------

}

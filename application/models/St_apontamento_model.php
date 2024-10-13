<?php

defined('BASEPATH') or exit('No direct script access allowed');

class St_apontamento_model extends MY_Model
{
    protected $table = 'st_apontamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'data' => 'required|valid_date',
        'hora_entrada' => 'valid_datetime',
        'hora_intervalo' => 'valid_datetime',
        'hora_retorno' => 'valid_datetime',
        'hora_saida' => 'valid_datetime',
        'qtde_dias' => 'integer|max_length[2]',
        'hora_atraso' => 'valid_time',
        'qtde_req' => 'integer|max_length[11]',
        'qtde_rev' => 'integer|max_length[11]',
        'apontamento_extra' => 'valid_time',
        'apontamento_desc' => 'valid_time',
        'apontamento_saldo' => 'valid_time',
        'apontamento_saldo_old' => 'valid_time',
        'hora_glosa' => 'valid_time',
        'id_detalhe_evento' => 'is_natural_no_zero|max_length[11]',
        'observacoes' => 'max_length[4294967295]',
        'status' => 'required|exact_length[2]',
        'id_usuario_alocado_bck' => 'is_natural_no_zero|max_length[11]',
    ];

    //--------------------------------------------------------------------

}

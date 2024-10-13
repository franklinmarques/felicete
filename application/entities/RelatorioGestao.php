<?php

include_once APPPATH . 'entities/Entity.php';

class RelatorioGestao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'data_fechamento' => 'date',
        'indicadores' => '?string',
        'riscos_oportunidades' => '?string',
        'ocorrencias' => '?string',
        'necessidades_investimentos' => '?string',
        'objetivos_imediatos' => '?string',
        'objetivos_futuros' => '?string',
        'parecer_final' => '?string',
        'observacoes' => '?string',
        'status' => 'string',
    ];

    //--------------------------------------------------------------------

}

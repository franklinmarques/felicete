<?php

include_once APPPATH . 'entities/Entity.php';

class PapdMif extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_paciente' => 'int',
        'avaliador' => 'string',
        'data_avaliacao' => 'date',
        'mif' => '?int',
        'observacoes' => '?string',
        'alimentacao' => '?int',
        'arrumacao' => '?int',
        'banho' => '?int',
        'vestimenta_superior' => '?int',
        'vestimenta_inferior' => '?int',
        'higiene_pessoal' => '?int',
        'controle_vesical' => '?int',
        'controle_intestinal' => '?int',
        'leito_cadeira' => '?int',
        'sanitario' => '?int',
        'banheiro_chuveiro' => '?int',
        'marcha' => '?int',
        'cadeira_rodas' => '?int',
        'escadas' => '?int',
        'compreensao_ambas' => '?int',
        'compreensao_visual' => '?int',
        'expressao_verbal' => '?int',
        'expressao_nao_verbal' => '?int',
        'interacao_social' => '?int',
        'resolucao_problemas' => '?int',
        'memoria' => '?int',
    ];

    //--------------------------------------------------------------------

}

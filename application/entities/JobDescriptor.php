<?php

include_once APPPATH . 'entities/Entity.php';

class JobDescriptor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_cargo' => 'int',
        'id_funcao' => 'int',
        'versao' => 'string',
        'data' => 'string',
        'sumario' => 'int',
        'formacao_experiencia' => 'int',
        'condicoes_gerais_exercicio' => 'int',
        'codigo_internacional_ciuo88' => 'int',
        'notas' => 'int',
        'recursos_trabalho' => 'int',
        'atividades' => 'int',
        'responsabilidades' => 'int',
        'conhecimentos_habilidades' => 'int',
        'habilidades_basicas' => 'int',
        'habilidades_intermediarias' => 'int',
        'habilidades_avancadas' => 'int',
        'ambiente_trabalho' => 'int',
        'condicoes_trabalho' => 'int',
        'esforcos_fisicos' => 'int',
        'grau_autonomia' => 'int',
        'grau_complexidade' => 'int',
        'grau_iniciativa' => 'int',
        'competencias_tecnicas' => 'int',
        'competencias_comportamentais' => 'int',
        'tempo_experiencia' => 'int',
        'formacao_minima' => 'int',
        'formacao_plena' => 'int',
        'esforcos_mentais' => 'int',
        'grau_pressao' => 'int',
        'campo_livre1' => '?string',
        'campo_livre2' => '?string',
        'campo_livre3' => '?string',
        'campo_livre4' => '?string',
        'campo_livre5' => '?string',
        'id_versao_anterior' => '?int',
        'versao_homologada' => '?int',
    ];

    //--------------------------------------------------------------------

}

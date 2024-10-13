<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalCandidato extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_requisicao' => 'int',
        'id_usuario' => '?int',
        'id_usuario_banco' => '?int',
        'status' => '?string',
        'data_selecao' => '?datetime',
        'resultado_selecao' => '?string',
        'data_requisitante' => '?datetime',
        'resultado_requisitante' => '?string',
        'antecedentes_criminais' => '?int',
        'restricoes_financeiras' => '?int',
        'data_exame_admissional' => '?datetime',
        'endereco_exame_admissional' => '?string',
        'resultado_exame_admissional' => '?int',
        'aprovado' => '?int',
        'data_admissao' => '?date',
        'observacoes' => '?string',
        'desempenho_perfil' => '?string',
    ];

    //--------------------------------------------------------------------

}

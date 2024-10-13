<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalTeste extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_candidato' => 'int',
        'tipo_teste' => 'string',
        'id_modelo' => '?int',
        'nome' => '?string',
        'data_inicio' => 'datetime',
        'data_termino' => '?datetime',
        'minutos_duracao' => '?int',
        'aleatorizacao' => '?string',
        'data_acesso' => '?datetime',
        'data_envio' => '?datetime',
        'nota_aproveitamento' => '?float',
        'observacoes' => '?string',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

}

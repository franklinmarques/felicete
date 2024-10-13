<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoExperienciaProfissional extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'instituicao' => 'string',
        'data_entrada' => 'date',
        'data_saida' => '?date',
        'cargo_entrada' => 'string',
        'cargo_saida' => '?string',
        'salario_entrada' => 'float',
        'salario_saida' => '?float',
        'motivo_saida' => '?string',
        'realizacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}

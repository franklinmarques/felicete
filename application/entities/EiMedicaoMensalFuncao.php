<?php

include_once APPPATH . 'entities/Entity.php';

class EiMedicaoMensalFuncao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_medicao_mensal' => 'int',
        'cargo' => 'string',
        'funcao' => 'string',
        'total_pessoas' => 'int',
        'total_horas' => 'time',
        'receita_efetuada' => 'float',
        'pagamentos_efetuados' => 'float',
        'resultado_monetario' => 'float',
        'resultado_percentual' => 'float',
    ];

    //--------------------------------------------------------------------

}

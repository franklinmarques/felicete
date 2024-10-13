<?php

include_once APPPATH . 'entities/Entity.php';

class EiSaldoBancoHora extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_supervisao' => 'int',
        'saldo_mes1' => '?string',
        'saldo_mes2' => '?string',
        'saldo_mes3' => '?string',
        'saldo_mes4' => '?string',
        'saldo_mes5' => '?string',
        'saldo_mes6' => '?string',
        'saldo_mes7' => '?string',
        'saldo_acumulado_mes1' => '?string',
        'saldo_acumulado_mes2' => '?string',
        'saldo_acumulado_mes3' => '?string',
        'saldo_acumulado_mes4' => '?string',
        'saldo_acumulado_mes5' => '?string',
        'saldo_acumulado_mes6' => '?string',
        'saldo_acumulado_mes7' => '?string',
    ];

    //--------------------------------------------------------------------

}

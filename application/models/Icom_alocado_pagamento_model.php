<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Icom_alocado_pagamento_model extends MY_Model
{
    protected $table = 'icom_alocados_pagamentos';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocacao' => 'required|is_natural_no_zero|max_length[11]',
        'id_alocado' => 'required|is_natural_no_zero|max_length[11]',
        'nome_usuario' => 'required|max_length[255]',
        'desconto_folha' => 'valid_time',
        'qtde_horas_mes' => 'valid_time',
        'qtde_horas_pagto' => 'valid_time',
        'valor_total_pagto' => 'numeric|max_length[11]',
        'id_usuario_aprovador_pagto' => 'is_natural_no_zero|max_length[11]',
        'nome_aprovador_pagto' => 'max_length[255]',
        'data_aprovacao_pagto' => 'valid_datetime',
    ];

    //--------------------------------------------------------------------

}

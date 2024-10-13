<?php

include_once APPPATH . 'entities/Entity.php';

class EiMedicaoMensal extends Entity
{
    protected $casts = [
        'id' => 'int',
        'ano' => 'int',
        'semestre' => 'int',
        'mes' => 'int',
        'depto' => '?string',
        'id_diretoria' => '?int',
        'total_escolas' => 'int',
        'total_aluno' => 'int',
        'total_cuidadores' => 'int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}

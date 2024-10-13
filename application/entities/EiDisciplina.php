<?php

include_once APPPATH . 'entities/Entity.php';

class EiDisciplina extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_curso' => 'int',
        'nome' => 'string',
        'qtde_semestres' => '?int',
    ];

    //--------------------------------------------------------------------

}

<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoFormacaoAcademica extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_escolaridade' => 'int',
        'curso' => '?string',
        'tipo' => '?string',
        'instituicao' => 'string',
        'ano_conclusao' => '?int',
        'status' => 'int',
        'concluido' => 'int',
    ];

    //--------------------------------------------------------------------

}

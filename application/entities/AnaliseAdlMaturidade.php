<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseAdlMaturidade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_produto' => 'int',
        'grau_maturidade' => 'int',
    ];

    //--------------------------------------------------------------------

}

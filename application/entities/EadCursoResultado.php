<?php

include_once APPPATH . 'entities/Entity.php';

class EadCursoResultado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_acesso' => 'int',
        'id_questao' => 'int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'nota' => '?int',
        'data_avaliacao' => 'datetime',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

    public function setDataAvaliacao($value = null)
    {
        if (empty($this->attributes['id'])) {
            $this->attributes['data_avaliacao'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

}

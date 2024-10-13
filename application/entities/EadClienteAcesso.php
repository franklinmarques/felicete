<?php

include_once APPPATH . 'entities/Entity.php';

class EadClienteAcesso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_curso_usuario' => 'int',
        'id_pagina' => 'int',
        'data_acesso' => 'datetime',
        'data_atualizacao' => '?datetime',
        'tempo_estudo' => '?time',
        'data_finalizacao' => '?datetime',
        'status' => 'int',
    ];

    //--------------------------------------------------------------------

    public function setDataAcesso($value = null)
    {
        if (empty($this->attributes['id'])) {
            $this->attributes['data_acesso'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

    //--------------------------------------------------------------------

    public function setDataAtualizacao($value = null)
    {
        if ($this->attributes['id']) {
            $this->attributes['data_atualizacao'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

}

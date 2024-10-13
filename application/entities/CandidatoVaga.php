<?php

include_once APPPATH . 'entities/Entity.php';

class CandidatoVaga extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_candidato' => 'int',
        'codigo_vaga' => 'int',
        'data_cadastro' => 'datetime',
        'status' => '?string',
    ];

    //--------------------------------------------------------------------

    public function setDataCadastro($value = null)
    {
        if (empty($this->attributes['id'])) {
            $this->attributes['data_cadastro'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

}

<?php

include_once APPPATH . 'entities/Entity.php';

class Atividade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_atividade_mae' => '?int',
        'id_usuario' => 'int',
        'tipo' => 'string',
        'prioridade' => 'int',
        'cliente_solicitante' => '?string',
        'atividade' => 'string',
        'data_cadastro' => 'datetime',
        'data_limite' => 'datetime',
        'data_lembrete' => 'date',
        'data_fechamento' => '?datetime',
        'status' => 'int',
        'observacoes' => '?string',
        'proximos_passos' => '?string',
        'pendencias' => '?string',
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

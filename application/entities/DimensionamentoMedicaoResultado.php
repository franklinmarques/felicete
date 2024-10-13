<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoMedicaoResultado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => 'int',
        'id_crono_analise' => 'int',
        'id_executor' => 'int',
        'id_processo' => '?int',
        'id_atividade' => '?int',
        'id_etapa' => '?int',
        'grau_complexidade' => '?int',
        'tamanho_item' => '?int',
        'soma_menor' => 'float',
        'soma_media' => 'float',
        'soma_maior' => 'float',
        'mao_obra_menor' => 'float',
        'mao_obra_media' => 'float',
        'mao_obra_maior' => 'float',
        'data_cadastro' => 'datetime',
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

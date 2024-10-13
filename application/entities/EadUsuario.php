<?php

include_once APPPATH . 'entities/Entity.php';

class EadUsuario extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_curso' => '?int',
        'data_cadastro' => 'datetime',
        'data_inicio' => '?datetime',
        'data_maxima' => '?datetime',
        'colaboradores_maximo' => '?int',
        'nota_aprovacao' => '?int',
        'tipo_treinamento' => '?string',
        'local_treinamento' => '?string',
        'nome' => '?string',
        'carga_horaria_presencial' => '?time',
        'avaliacao_presencial' => '?int',
        'nome_fornecedor' => '?string',
        'observacoes' => '?string',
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

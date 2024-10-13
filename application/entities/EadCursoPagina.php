<?php

include_once APPPATH . 'entities/Entity.php';

class EadCursoPagina extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_curso' => 'int',
        'ordem' => 'int',
        'modulo' => 'string',
        'titulo' => 'string',
        'conteudo' => '?string',
        'pdf' => '?string',
        'url' => '?string',
        'arquivo_video' => '?string',
        'categoria_biblioteca' => '?int',
        'titulo_biblioteca' => '?string',
        'tags_biblioteca' => '?string',
        'biblioteca' => '?int',
        'audio' => '?string',
        'video' => '?string',
        'autoplay' => 'int',
        'nota_corte' => '?int',
        'id_pagina_aprovacao' => '?int',
        'id_pagina_reprovacao' => '?int',
        'aleatorizacao' => '?string',
        'data_cadastro' => 'datetime',
        'data_editado' => '?datetime',
        'id_copia' => '?int',
    ];

    //--------------------------------------------------------------------

    public function setDataCadastro($value = null)
    {
        if (empty($this->attributes['id'])) {
            $this->attributes['data_cadastro'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

    //--------------------------------------------------------------------

    public function setDataEditado($value = null)
    {
        if ($this->attributes['id']) {
            $this->attributes['data_editado'] = date('Y-m-d H:i:s');
        }

        return $this;
    }

}

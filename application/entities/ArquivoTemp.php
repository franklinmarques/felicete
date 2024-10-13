<?php

include_once APPPATH . 'entities/Entity.php';

class ArquivoTemp extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => '?int',
        'arquivo' => '?string',
    ];

    //--------------------------------------------------------------------

    public function setUsuario($value = null)
    {
        if (is_null($value)) {
            $ci = &get_instance();
            $value = $ci->session->userdata('id');
        }

        if (strlen($value) > 0) {
            $this->attributes['id_usuario'] = $value;
        } else {
            $this->attributes['id_usuario'] = null;
        }

        return $this;
    }

}

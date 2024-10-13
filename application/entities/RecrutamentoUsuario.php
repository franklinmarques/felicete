<?php

include_once APPPATH . 'entities/Entity.php';
include_once APPPATH . 'libraries/Auth.php';

class RecrutamentoUsuario extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data_nascimento' => '?date',
        'sexo' => '?string',
        'estado_civil' => '?int',
        'nome_mae' => '?string',
        'nome_pai' => '?string',
        'cpf' => '?string',
        'rg' => '?string',
        'pis' => '?string',
        'logradouro' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'cidade' => '?int',
        'estado' => '?int',
        'cep' => '?string',
        'escolaridade' => '?int',
        'deficiencia' => '?int',
        'foto' => '?string',
        'telefone' => 'string',
        'email' => '?string',
        'senha' => '?string',
        'token' => 'string',
        'data_inscricao' => '?datetime',
        'fonte_contratacao' => '?string',
        'resumo_cv' => '?string',
        'data_edicao' => '?datetime',
        'nivel_acesso' => 'string',
        'observacoes' => '?string',
        'arquivo_curriculo' => '?string',
        'status' => 'string',
        'status_aceite' => '?int',
        'data_hora_aceite' => '?datetime',
    ];

    //--------------------------------------------------------------------

    public function setSenha(string $humanPassword = '')
    {
        if (strlen($humanPassword) > 0) {
            $auth = new Auth();

            $this->attributes['senha'] = $auth->encryptPassword($humanPassword);
        } else {
            $this->attributes['senha'] = null;
        }

        return $this;
    }

    //--------------------------------------------------------------------

    public function setToken($value = null)
    {
        if (empty($this->attributes['id'])) {
            $this->attributes['token'] = uniqid();
        }

        return $this;
    }

}

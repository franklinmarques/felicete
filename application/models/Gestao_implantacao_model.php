<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Gestao_implantacao_model extends MY_Model
{
    protected $table = 'gestao_implantacoes';
    protected $createdField = 'criado_em';
    protected $updatedField = 'atualizado_em';
    protected $deletedField = 'finalizado_em';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'data_abertura' => 'required|valid_date',
        'data_encerramento' => 'valid_date',
        'estagio' => 'required|integer|max_length[2]',
        'status' => 'required|in_list[A,S,C,G,F,P]',
        'porcentagem_execucao' => 'decimal|max_length[5]',
        'nome_empresa' => 'required|max_length[255]',
    ];

    public const ESTAGIO = [
        '1' => '1 - Reunião de alinhamento',
        '2' => '2 - Elaboração e assinatura contrato',
        '3' => '3 - Definição de responsáveis',
        '4' => '4 - Apresentação do projeto (kick off)',
        '5' => '5 - Desenho do ciclo de vida da informação',
        '6' => '6 - Mapeamento ciclo dados',
    ];
    public const STATUS = [
        'A' => 'Ativa',
        'S' => 'Suspensa',
        'C' => 'Cancelada',
        'G' => 'Aguardando aprovação',
        'F' => 'Fechada',
        'P' => 'Fechadas parcialmente',
    ];

    //--------------------------------------------------------------------

}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensionamento_etapa_model extends MY_Model
{
    protected $table = 'dimensionamento_etapas';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[10]',
        'id_atividade' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'grau_complexidade' => 'numeric|max_length[1]',
        'tipo_atividade' => 'numeric|max_length[1]',
        'tamanho_item' => 'numeric|max_length[1]',
        'peso_item' => 'decimal|max_length[10]',
    ];

    public const GRAUS_COMPLEXIDADE = [
        '5' => 'Extremamente alta',
        '4' => 'Alta',
        '3' => 'Média',
        '2' => 'Baixa',
        '1' => 'Extremamente baixa',
    ];
    public const TIPOS_ATIVIDADE = [
        '1' => 'Administrativa',
        '2' => 'Física',
        '3' => 'Intelectual',
    ];
    public const DETALHES_TIPOS_ATIVIDADE = [
        '1' => 'Administrativa (papéis, reuniões)',
        '2' => 'Física (bens tangíveis, volumes, pesos)',
        '3' => 'Intelectual (estudos, pesquisas, relatórios)',
    ];
    public const TAMANHOS_ITEM = [
        '5' => 'Extremamente grande',
        '4' => 'Grande',
        '3' => 'Médio',
        '2' => 'Pequeno',
        '1' => 'Extremamente pequeno',
        '0' => 'Sem tamanho definido',
    ];

    //--------------------------------------------------------------------

}

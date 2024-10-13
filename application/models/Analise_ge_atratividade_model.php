<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_ge_atratividade_model extends MY_Model
{
    protected $table = 'analise_ge_atratividades';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_produto' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'peso' => 'is_natural|less_than_equal_to[100]',
        'classificacao' => 'is_natural_no_zero|less_than_equal_to[5]',
        'indice_relativo' => 'numeric|greater_than_equal_to[0]|less_than_equal_to[5]',
        'indice_padrao' => 'is_natural_no_zero|less_than_equal_to[10]',
    ];
    protected $beforeInsert = ['calcularIndiceRelativo'];
    protected $beforeUpdate = ['calcularIndiceRelativo'];

    public const NIVEIS_PRIORIDADE = [
        '3' => 'Alta',
        '2' => 'Média',
        '1' => 'Baixa',
    ];
    public const CLASSIFICACOES = [
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5',
    ];
    public const PADROES = [
        ['indice_padrao' => 1, 'classificacao' => 4, 'peso' => 20, 'nome' => 'Tamanho do mercado'],
        ['indice_padrao' => 2, 'classificacao' => 5, 'peso' => 20, 'nome' => 'Taxa de crescimento anual'],
        ['indice_padrao' => 3, 'classificacao' => 1, 'peso' => 18, 'nome' => 'Margem de lucro histórica'],
        ['indice_padrao' => 4, 'classificacao' => 2, 'peso' => 13, 'nome' => 'Atividade da concorrência'],
        ['indice_padrao' => 5, 'classificacao' => 1, 'peso' => 10, 'nome' => 'Exigências tecnológicas'],
        ['indice_padrao' => 6, 'classificacao' => 3, 'peso' => 5, 'nome' => 'Ação inflacionaria'],
        ['indice_padrao' => 7, 'classificacao' => 2, 'peso' => 5, 'nome' => 'Necessidades energéticas'],
        ['indice_padrao' => 8, 'classificacao' => 3, 'peso' => 5, 'nome' => 'Impactos ambientais'],
        ['indice_padrao' => 9, 'classificacao' => 2, 'peso' => 4, 'nome' => 'Aspectos sócio-políticos'],
    ];

    //--------------------------------------------------------------------

    protected function calcularIndiceRelativo($data)
    {
        if (is_null($data['data'])) {
            return $data;
        }

        if (isset($data['data']['peso']) and isset($data['data']['classificacao'])) {
            if (strlen($data['data']['peso']) > 0 and strlen($data['data']['classificacao']) > 0) {
                $data['data']['indice_relativo'] = ($data['data']['peso'] * $data['data']['classificacao']) / 100;
            } else {
                $data['data']['indice_relativo'] = null;
            }
        }

        return $data;
    }

}

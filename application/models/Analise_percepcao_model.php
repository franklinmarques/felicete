<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analise_percepcao_model extends MY_Model
{
    protected $table = 'analise_percepcao';
    protected $validationRules = [
        'id' => 'required|is_natural_no_zero|max_length[11]',
        'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
        'nome' => 'required|max_length[255]',
        'data' => 'required|valid_date',
        'tipo' => 'required|in_list[I,G]',
        'descricao' => 'max_length[65535]',
    ];
    protected $beforeUpdate = ['prepararPontuacoes'];

    public const TIPOS = [
        'I' => 'Individual',
        'G' => 'Grupo',
    ];
    public const TIPOS_POR_EXTENSO = [
        'I' => 'Concorrentes individualmente',
        'G' => 'Grupos de concorrentes',
    ];

    //--------------------------------------------------------------------

    protected function prepararPontuacoes($data)
    {
        if (is_null($data['data'])) {
            return $data;
        }

        $oldDataGroup = $this->find($data['id']);
        if (!is_array($oldDataGroup)) {
            $oldDataGroup = [$oldDataGroup];
        }

        $tipo = $data['data']['tipo'] ?? null;

        if (array_key_exists($tipo, self::$tipos)) {
            foreach ($oldDataGroup as $oldData) {
                if ($tipo != $oldData->tipo) {
                    if ($tipo == 'G') {
                        $atributos = $this->db
                            ->select('id')
                            ->where('id_analise', $data['id'])
                            ->get('analise_percepcao_atributos')
                            ->result_array();

                        $atributos = array_column($atributos, 'id') + [0];

                        $this->db
                            ->where_in('id_atributos', $atributos)
                            ->delete('analise_percepcao_pontuacoes');
                    } else {
                        $this->db->delete('analise_percepcao_grupos', ['id_analise' => $data['id']]);
                    }
                }
            }
        }

        return $data;
    }

}

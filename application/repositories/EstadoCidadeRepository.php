<?php

require_once 'AbstractRepository.php';

class EstadoCidadeRepository extends AbstractRepository
{

    public function getEstados(bool $uf = false): array
    {
        $estados = $this->db
            ->order_by('estado')
            ->get('estados')
            ->result_array();

        return array_column($estados, $uf ? 'uf' : 'estado', 'cod_uf');
    }

    //--------------------------------------------------------------------

    public function getCidades($codUf = '', bool $capitalPrimeiro = true): array
    {
        $qb = $this->db
            ->select('a.cod_mun, a.municipio')
            ->join('estados b', 'b.cod_uf = a.cod_uf AND b.cod_capital = a.cod_mun', 'left')
            ->where('a.cod_uf', $codUf);
        if ($capitalPrimeiro) {
            $qb->order_by('b.cod_capital', 'desc');
        }
        $cidades = $qb
            ->order_by('a.municipio')
            ->get('municipios a')
            ->result_array();

        return array_column($cidades, 'municipio', 'cod_mun');
    }

}

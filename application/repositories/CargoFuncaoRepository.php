<?php

require_once 'AbstractRepository.php';

class CargoFuncaoRepository extends AbstractRepository
{

    public function getCargos(): array
    {
        $qb = $this->db
            ->select('id, nome');
        if ($this->id_empresa) {
            $qb->where('id_empresa', $this->id_empresa);
        }
        $cargos = $qb
            ->order_by('nome')
            ->get('empresa_cargos')
            ->result_array();

        return array_column($cargos, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function getFuncoes($idCargo = ''): array
    {
        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo');
        if ($this->id_empresa) {
            $qb->where('b.id_empresa', $this->id_empresa);
        }
        $funcoes = $qb
            ->where('b.id', $idCargo)
            ->order_by('a.nome')
            ->get('empresa_funcoes a')
            ->result_array();

        return array_column($funcoes, 'nome', 'id');
    }

}

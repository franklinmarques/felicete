<?php

require_once 'AbstractRepository.php';

class DeptoAreaSetorRepository extends AbstractRepository
{

    public function getDeptos(): array
    {
        $qb = $this->db
            ->select('id, nome');
        if ($this->id_empresa) {
            $qb->where('id_empresa', $this->id_empresa);
        }
        $departamentos = $qb
            ->order_by('nome')
            ->get('empresa_departamentos')
            ->result_array();

        return array_column($departamentos, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function getAreas($idDepto = ''): array
    {
        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento');
        if ($this->id_empresa) {
            $qb->where('b.id_empresa', $this->id_empresa);
        }
        $areas = $qb
            ->where('b.id', $idDepto)
            ->order_by('a.nome')
            ->get('empresa_areas a')
            ->result_array();

        return array_column($areas, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function getSetores($idArea = ''): array
    {
        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento');
        if ($this->id_empresa) {
            $qb->where('c.id_empresa', $this->id_empresa);
        }
        $setores = $qb
            ->where('b.id', $idArea)
            ->order_by('a.nome')
            ->get('empresa_setores a')
            ->result_array();

        return array_column($setores, 'nome', 'id');
    }

}

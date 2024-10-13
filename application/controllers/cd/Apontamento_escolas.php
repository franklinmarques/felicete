<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_escolas extends MY_Controller
{
    public function ajax_list()
    {
        $this->load->model('cd_alocado_model', 'CdAlocadoModel');
        parse_str($this->input->post('busca'), $busca);
        $sql = "SELECT a.id,
                       CONCAT(a.municipio, ' &emsp; <strong>Escola:</strong> ', b.escola) AS municipio_escola,
                       GROUP_CONCAT(CONCAT('<strong>&#149; </strong><span', CASE WHEN b.id_vinculado IS NULL THEN ' class=\"text-danger\"' ELSE '' END, '>', CASE b.remanejado WHEN 0 THEN 'A contratar' WHEN 1 THEN 'Remanejado' WHEN 2 THEN 'Alocar cuidador' ELSE b.cuidador END) ORDER BY b.cuidador SEPARATOR '</span><br>') AS cuidador,
                       GROUP_CONCAT(CONCAT('<strong>&#149; </strong>', c.data_admissao) ORDER BY b.cuidador SEPARATOR '<br>') AS data_hora_admissao,
                       GROUP_CONCAT(CONCAT('<strong>&#149; </strong>', DATE_FORMAT(c.data_admissao, '%d/%m/%Y')) ORDER BY b.cuidador SEPARATOR '<br>') AS data_admissao,
                       GROUP_CONCAT(CONCAT('<strong>&#149; </strong>', IF(CHAR_LENGTH(c.valor_vt) > 0,CONCAT(c.nome_cartao, ' (', c.valor_vt, ')'), c.nome_cartao)) ORDER BY b.cuidador SEPARATOR '<br>') AS vale_transporte,
                       (CASE b.turno 
				             WHEN 'M' THEN 1
				             WHEN 'T' THEN 2
				             WHEN 'N' THEN 3
				             END) AS id_turno,
                       (CASE b.turno 
                             WHEN 'M' THEN 'Manhã'
                             WHEN 'T' THEN 'Tarde'
                             WHEN 'N' THEN 'Noite'
                             END) AS turno,
                       d.aluno,
                       d.hipotese_diagnostica
                FROM cd_alocacoes a
                INNER JOIN cd_alocados b 
                           ON b.id_alocacao = a.id
                LEFT JOIN (SELECT c1.*, c2.id AS id_vinculado 
                           FROM usuarios c1 
                           INNER JOIN cd_cuidadores c2 
                                      ON c2.id_cuidador = c1.id) c 
                           ON c.id_vinculado = b.id_vinculado
                LEFT JOIN cd_matriculados d 
                          ON d.id_alocacao = a.id 
                          AND d.escola = b.escola
                          AND d.turno = b.turno
                          AND d.status IN ('A','N')
                WHERE a.id_empresa = {$this->session->userdata('empresa')}
                      AND DATE_FORMAT(a.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'
                      AND (a.depto = '{$busca['depto']}' OR CHAR_LENGTH('{$busca['depto']}') = 0)
                      AND (CHAR_LENGTH('{$busca['diretoria']}') > 0
                          AND a.diretoria = (SELECT nome 
                                             FROM cd_diretorias 
                                             WHERE id = '{$busca['diretoria']}'))
                      AND (CHAR_LENGTH('{$busca['supervisor']}') > 0
                          AND b.supervisor = (SELECT nome 
                                              FROM usuarios 
                                              WHERE id = '{$busca['supervisor']}'))
                GROUP BY b.escola, b.turno, d.aluno, d.turno
                ORDER BY a.municipio, 
                         b.cuidador, 
                         b.escola, 
                         b.turno, 
                         d.aluno";
        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->municipio_escola,
                $row->cuidador,
                $row->data_admissao,
                $row->vale_transporte,
                $row->turno,
                $row->aluno,
                $row->hipotese_diagnostica,
            ];
        }
        $output->data = $data;
        echo json_encode($output);
    }
}

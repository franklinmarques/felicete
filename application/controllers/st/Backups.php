<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Backups extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar($pdf = false)
    {
        $data = $this->input->get();

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $qb = $this->db
            ->select('contrato AS nome')
            ->where("DATE_FORMAT(data, '%Y-%m') <=", $data['ano'] . '-' . $data['mes']);
        if (isset($data['depto'])) {
            $qb->where('depto', $data['depto']);
        } else {
            $data['depto'] = null;
        }
        if (isset($data['area'])) {
            $qb->where('area', $data['area']);
        } else {
            $data['area'] = null;
        }
        if (isset($data['setor'])) {
            $qb->where('setor', $data['setor']);
        } else {
            $data['setor'] = null;
        }
        $contrato = $qb
            ->order_by('data', 'desc')
            ->limit(1)
            ->get('st_alocacoes')
            ->row();

        $qb = $this->db
            ->select('a.id, a.nome, a.depto, a.area, a.contrato, c.setor');
        if (!empty($contrato->nome)) {
            $qb->select("'$contrato->nome' AS contrato", false);
        } else {
            $qb->select('a.contrato');
        }
        $qb->select('b.nome AS nome_usuario, b.depto AS depto_usuario, b.telefone, b.email')
            ->join('usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('st_contratos_unidades c', 'c.id_contrato = a.id')
            ->join('st_contratos_reajustes d', 'd.id_contrato = a.id');
        if ($data['depto']) {
            $qb->where('a.depto', $data['depto']);
        }
        $data['postos'] = false;
        if ($data['area']) {
            $qb->where('a.area', $data['area']);
            if (strpos($data['area'], 'Ipesp') !== false) {
                $data['postos'] = true;
            }
        }
        if ($data['setor']) {
            $qb->where('c.setor', $data['setor']);
        }
        $data['contrato'] = $qb
            ->get('st_contratos a')
            ->row();

        $qb = $this->db
            ->where("DATE_FORMAT(data, '%Y-%m') =", $data['ano'] . '-' . $data['mes']);
        if ($data['depto']) {
            $qb->where('depto', $data['depto']);
        }
        if ($data['area']) {
            $qb->where('area', $data['area']);
        }
        if ($data['setor']) {
            $qb->where('setor', $data['setor']);
        }
        $alocacao = $qb
            ->get('st_alocacoes')
            ->row();

        $data['st_alocacao_observacoes'] = $alocacao->observacoes ?? '';

        $this->load->library('Calendar');
        $data['mes_nome'] = $this->calendar->get_month_name($data['mes']);
        $data['calculo_totalizacao'] = $data['calculo_totalizacao'] ?? '1';
        $data['dias'] = 1;
        $data['is_pdf'] = $pdf;

        $get = $this->input->get();
        if (!empty($get['calculo_totalizacao'])) {
            unset($get['calculo_totalizacao']);
        }
        $data['query_string'] = http_build_query($get);

        if ($pdf) {

            $qb = $this->db
                ->select('a.status, d.setor, c.nome, e.nome AS nome_bck', false)
                ->select("DATE_FORMAT(a.data, '%d') AS dia", false)
                ->select('IFNULL(a.qtde_dias, 1) AS qtde_dias', false)
                ->select("TIME_FORMAT(a.hora_atraso, '%h:%i') AS hora_atraso", false)
                ->select('SUBTIME(IFNULL(a.apontamento_extra, 0), IFNULL(a.apontamento_desc, 0)) AS apontamento', false)
                ->join('st_alocados b', 'a.id_alocado = b.id')
                ->join('usuarios c', 'b.id_usuario = c.id')
                ->join('st_alocacoes d', 'b.id_alocacao = d.id')
                ->join('usuarios e', 'a.id_usuario_alocado_bck = e.id', 'left')
                ->where('d.id_empresa', $this->session->userdata('empresa'))
                ->where("DATE_FORMAT(a.data, '%Y-%m') =", $data['ano'] . '-' . $data['mes']);
            switch ($get['status']) {
                case 'FJ':
                    $qb->where('a.status', 'FJ');
                    break;
                case 'FN':
                    $qb->where('a.status', 'FN');
                    break;
                case 'A':
                    $qb->where_in('a.status', ['AJ', 'AN']);
                    break;
                case 'S':
                    $qb->where_in('a.status', ['SJ', 'SN']);
                    break;
                default:
                    $qb->where_in('a.status', ['AJ', 'AN', 'FJ', 'FN', 'SJ', 'SN']);
            }
            if (!empty($get['depto'])) {
                $qb->where('d.depto', $get['depto']);
            }
            if (!empty($get['area'])) {
                $qb->where('d.area', $get['area']);
            }
            if (!empty($get['setor'])) {
                $qb->where('d.setor', $get['setor']);
            }
            if (!empty($get['tipo_bck'])) {
                if ($get['tipo_bck'] === '1') {
                    $qb->where('CHAR_LENGTH(e.nome) >', 0);
                } elseif ($get['tipo_bck'] === '0') {
                    $qb->where('e.nome', null);
                }
            }
            if (!empty($get['busca'])) {
                $qb->where("d.setor LIKE '%{$get['busca']}%' OR c.nome LIKE '%{$get['busca']}%' OR e.nome LIKE '%{$get['busca']}%'", null, false);
            }
            $data['rows'] = $qb
                ->order_by('a.data', 'asc')
                ->order_by('d.setor', 'asc')
                ->order_by('c.nome', 'asc')
                ->order_by('e.nome', 'asc')
                ->get('st_apontamentos a')
                ->result();

            return $this->load->view('st/backups_pdf', $data, true);
        }

        $this->load->view('st/backups', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();
        parse_str($this->input->post('busca'), $busca);
        $depto = $busca['depto'] ?? '';
        $area = $busca['area'] ?? '';
        $setor = $busca['setor'] ?? '';

        $tipoBck = $post['tipo_bck'];
        if ($post['tipo_bck'] === '1') {
            $tipoBck = ' AND e.nome IS NOT NULL ';
        } elseif ($post['tipo_bck'] === '0') {
            $tipoBck = ' AND e.nome IS NULL ';
        }

        if ($post['status'] === 'A') {
            $status = "'AJ', 'AN'";
        } elseif ($post['status'] === 'S') {
            $status = "'SJ', 'SN'";
        } elseif (!empty($post['status'])) {
            $status = "'{$post['status']}'";
        } else {
            $status = "'AJ', 'AN', 'FJ', 'FN', 'SJ', 'SN'";
        }

        $sql = "SELECT DATE_FORMAT(a.data, '%d') AS dia,
                       d.setor,
                       a.status, 
                       CASE WHEN a.status IN ('FJ', 'FN', 'PD', 'PI', 'FR') THEN IFNULL(a.qtde_dias, 1)
                            WHEN a.status IN ('AJ', 'AN', 'SJ', 'SN') THEN TIME_FORMAT(a.hora_atraso, '%h:%i')
                            WHEN a.status = 'AE' THEN SUBTIME(IFNULL(a.apontamento_extra, 0), IFNULL(a.apontamento_desc, 0))
                            END AS glosa,
                       c.nome,
                       e.nome AS nome_bck
                FROM st_apontamentos a
                INNER JOIN st_alocados b
                           ON a.id_alocado = b.id
                INNER JOIN usuarios c
                           ON b.id_usuario = c.id
                INNER JOIN st_alocacoes d
                           ON b.id_alocacao = d.id
                LEFT JOIN usuarios e
                          ON a.id_usuario_alocado_bck = e.id
                WHERE d.id_empresa = {$this->session->userdata('empresa')}
                      AND DATE_FORMAT(a.data, '%Y-%m') = '{$busca['ano']}-{$busca['mes']}'
                      AND a.status IN ($status)
                      AND (d.depto = '$depto' OR CHAR_LENGTH('$depto') = 0)
                      AND (d.area = '$area' OR CHAR_LENGTH('$area') = 0)
                      AND (d.setor = '$setor' OR CHAR_LENGTH('$setor') = 0)
                      $tipoBck
                ORDER BY a.data ASC, 
                         d.setor ASC, 
                         c.nome ASC, 
                         e.nome ASC";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->dia,
                $row->setor,
                $row->status,
                $row->glosa,
                $row->nome,
                $row->nome_bck,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#backup thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 4px; background-color: #DFF0D8; border: 1px solid #444; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#table tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#totalizacao { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#servicos { border: 1px solid #444; } ';
        $stylesheet .= '#totalizacao thead th, #servicos thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#totalizacao tbody td, #servicos tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $stylesheet .= '#reajuste { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#reajuste thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#reajuste tbody td { font-size: 12px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= '#reajuste tbody tr:nth-child(8) td { font-size: 13px; padding: 5px; font-weight: bold; background-color: #f5f5f5; } ';

        $stylesheet .= '#observacoes { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#observacoes thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#observacoes thead td, #observacoes tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->gerenciar(true));

        $data = $this->input->get();

        $qb = $this->db
            ->select('contrato AS nome')
            ->where("DATE_FORMAT(data, '%Y-%m') <=", $data['ano'] . '-' . $data['mes']);
        if (!empty($data['depto'])) {
            $qb->where('depto', $data['depto']);
        }
        if (!empty($data['area'])) {
            $qb->where('area', $data['area']);
        }
        if (!empty($data['setor'])) {
            $qb->where('setor', $data['setor']);
        }
        $contrato = $qb
            ->order_by('data', 'desc')
            ->limit(1)
            ->get('st_alocacoes')
            ->row();

        $qb = $this->db
            ->select('a.area')
            ->join('usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('st_contratos_unidades c', 'c.id_contrato = a.id')
            ->join('st_contratos_reajustes d', 'd.id_contrato = a.id');
        if (!empty($contrato->nome)) {
            $qb->where('a.contrato', $contrato->nome);
        } else {
            if (!empty($data['depto'])) {
                $qb->where('a.depto', $data['depto']);
            }
            if (!empty($data['area'])) {
                $qb->where('a.area', $data['area']);
            }
            if (!empty($data['setor'])) {
                $qb->where('c.setor', $data['setor']);
            }
        }
        $row = $qb
            ->get('st_contratos a')
            ->row();

        $nome = 'Alocação de backups - ';
        if (isset($row->area)) {
            $nome .= $row->area;
        }
        $nome .= date('_m-Y', mktime(0, 0, 0, $data['mes'], 1, $data['ano']));

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}

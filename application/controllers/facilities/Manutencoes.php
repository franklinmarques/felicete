<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Manutencoes extends MY_Controller
{
    public function index()
    {
        $data['idEmpresa'] = $this->session->userdata('empresa');
        $data['modelos'] = ['' => 'selecione...'] + $this->getModelosManutencoes();
        $data['responsaveis'] = ['' => 'selecione...'] + $this->getResponsaveis();
        $data['meses'] = $this->getMeses();
        $data['itens'] = $this->getItens();

        $this->load->view('facilities/manutencoes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select(["b.nome AS modelo, CONCAT(a.ano, '-', a.mes) AS data, a.status, a.pendencias, c.nome AS responsavel"], false)
            ->select(["(CASE a.status WHEN 'P' THEN 'Programada' WHEN 'N' THEN 'Não realizada' WHEN 'R' THEN 'Realizada' END) AS nome_status"], false)
            ->select(["CONCAT(a.mes, '/', a.ano) AS mes_ano, IF(a.pendencias = 1, 'Com pendências', 'Sem pendências') AS nome_pendencia, a.id"], false)
            ->select(["(CASE a.tipo_executor WHEN 'I' THEN 'Interna' WHEN 'E' THEN 'Externa' END) AS execucao"], false)
            ->join('facilities_modelos b', "b.id = a.id_modelo AND b.tipo = 'M'")
            ->join('usuarios c', 'c.id = a.id_usuario_vistoriador', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($post['status'])) {
            $qb->where('a.status', $post['status']);
        }
        if (!empty($post['mes'])) {
            $qb->where('a.mes', $post['mes']);
        }
        if (!empty($post['ano'])) {
            $qb->where('a.ano', $post['ano']);
        }
        $query = $qb
            ->get('facilities_realizacoes a');

        $config = [
            'search' => ['modelo', 'responsavel'],
        ];
        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->modelo,
                $row->mes_ano,
                $row->nome_status,
                $row->nome_pendencia,
                $row->responsavel,
                $row->execucao,
                '<button class="btn btn-sm btn-info" onclick="editManutencao(\'' . $row->id . '\')" title="Editar manutenção"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteManutencao(\'' . $row->id . '\')" title="Excluir manutenção"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('facilities/manutencoes/realizacao/' . $row->id) . '" target="_blank" title="Cadastrar realização de manutenção"><i class="glyphicon glyphicon-list-alt"></i> Realização</a>
                 <button class="btn btn-sm btn-info" onclick="laudos(\'' . $row->id . '\')" title="Gerenciar laudos de terceiros"><i class="glyphicon glyphicon-import"></i> Laudos</button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('facilities/manutencoes/relatorio/' . $row->id) . '" target="_blank" title="Imprimir manutenção"><i class="glyphicon glyphicon-list-alt"></i> Imprimir</a>',
                $row->status,
                $row->pendencias,
            ];
        }

        $status = [
            '' => 'Todas',
            'N' => 'Não realizadas',
            'P' => 'Programadas',
            'R' => 'Realizadas',
        ];

        $output->status = form_dropdown('busca_status', $status, $post['status'], 'class="form-control input-sm" aria-controls="table" onchange="reloadTable()"');
        $output->ano = form_input('busca_ano', $post['ano'], 'class="form-control text-center input-sm ano" style="width: 60px;" aria-controls="table" onblur="reloadTable()"');

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_laudos()
    {
        $id = $this->input->post('id_realizacao');

        $query = $this->db
            ->select('b.nome, a.arquivo, a.id')
            ->join('facilities_itens b', 'b.id = a.id_item')
            ->where('a.id_realizacao', $id)
            ->get('facilities_realizacoes_laudos a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->arquivo,
                '<button class="btn btn-sm btn-danger" onclick="deleteLaudo(\'' . $row->id . '\')" title="Excluir laudo"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . base_url('arquivos/laudos/' . convert_accented_characters($row->arquivo)) . '" target="_blank" title="Visualizar laudo"><i class="glyphicon glyphicon-eye-open"></i> Visualizar</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        echo json_encode($this->getData($this->input->post('id')));
    }

    //--------------------------------------------------------------------

    public function edit_laudos()
    {
        $realizacao = $this->db
            ->select('id_modelo')
            ->where('id', $this->input->post('id'))
            ->get('facilities_realizacoes')
            ->row();

        $itens = $this->getItens($realizacao->id_modelo);

        $data['itens'] = form_dropdown('id_item', $itens, '');
        $data['codigo_localizador'] = md5(uniqid($this->config->item('encryption_key')));

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->setData();
        $status = $this->db->insert('facilities_realizacoes', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_laudo()
    {
        $data = $this->input->post();

        if (empty($data['id_item'])) {
            exit(json_encode(['erro' => 'O campo de ativo/facility é obrigatório']));
        }

        $numRows = $this->db
            ->select('id')
            ->where('id_realizacao', $data['id_realizacao'])
            ->where('id_item', $data['id_item'])
            ->get('facilities_realizacoes_laudos')
            ->num_rows();

        if ($numRows > 0) {
            exit(json_encode(['erro' => 'O ativo/facility selecionado já foi cadastrado']));
        }

        if (!empty($_FILES['arquivo'])) {
            $config['upload_path'] = './arquivos/laudos/';
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = utf8_decode($_FILES['arquivo']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('arquivo')) {
                exit(json_encode(['erro' => $this->upload->display_errors('', '')]));
            }

            $arquivo = $this->upload->data();
            $data['arquivo'] = utf8_encode($arquivo['file_name']);
            $data['tipo_mime'] = $arquivo['file_type'];
        } else {
            exit(json_encode(['erro' => 'O campo arquivo é obrigatório']));
        }

        $data['data_cadastro'] = date('Y-m-d H:i:s');

        if (strlen($data['local_armazem']) == 0) {
            $data['local_armazem'] = null;
        }
        if (strlen($data['sala_box']) == 0) {
            $data['sala_box'] = null;
        }
        if (strlen($data['arquivo_fisico']) == 0) {
            $data['arquivo_fisico'] = null;
        }
        if (strlen($data['pasta_caixa']) == 0) {
            $data['pasta_caixa'] = null;
        }

        $status = $this->db->insert('facilities_realizacoes_laudos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $status = $this->db
            ->set($this->setData())
            ->where('id', $this->input->post('id'))
            ->update('facilities_realizacoes');

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $status = $this->db->delete('facilities_realizacoes', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_laudo()
    {
        $laudo = $this->db
            ->where('id', $this->input->post('id'))
            ->get('facilities_realizacoes_laudos')
            ->row();

        $status = $this->db->delete('facilities_realizacoes_laudos', ['id' => $laudo->id]);

        unlink('arquivos/laudos/' . $laudo->arquivo);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function realizacao()
    {
        $idManutencao = $this->uri->rsegment(3);

        $row = $this->db
            ->select('id_empresa, mes, ano')
            ->where('id', $this->uri->rsegment(3))
            ->get('facilities_realizacoes')
            ->row();

        $data = $this->dadosRelatorio($idManutencao);

        $data['query_string'] = '?id=' . $idManutencao . '&mes=' . $row->mes . '&ano=' . $row->ano;
        $data['idUsuario'] = $this->session->userdata('id');
        $data['is_pdf'] = false;

        $novaOs = $this->db
            ->select('MAX(numero_os) + 1 AS numero_os', false)
            ->get('facilities_ordens_servico')
            ->row();

        $data['numeroOS'] = [$novaOs->numero_os => $novaOs->numero_os . ' (nova O. S.)'];
        $data['novaOS'] = $novaOs->numero_os;

        $os = $this->db
            ->select('numero_os')
            ->order_by('numero_os', 'desc')
            ->get('facilities_ordens_servico')
            ->result();

        $data['numeroOS'] += array_column($os, 'numero_os', 'numero_os');

        $data['os'] = $this->getEstruturas($row->id_empresa);

        $this->load->view('facilities/realizacao_manutencoes', $data);
    }

    //--------------------------------------------------------------------

    /**
     * @todo Copiado da classe Ordens_servico.php
     */
    private function getEstruturas($idUsuario): array
    {
        $usuario = $this->db
            ->select('id AS id_requisitante, id_depto, id_area, id_setor')
            ->where('id', $idUsuario)
            ->where_in('status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->get('usuarios')
            ->row();

        if (empty($usuario)) {
            return [];
        }

        $data = (array)$usuario;

        $data['deptos'] = $this->getDepartamentos();
        $data['areas'] = $this->getAreas($usuario->id_depto);
        $data['setores'] = $this->getSetores($usuario->id_depto, $usuario->id_area);
        $data['requisitantes'] = $this->getRequisitantes($usuario->id_depto, $usuario->id_area, $usuario->id_setor);

        return $data;
    }

    //--------------------------------------------------------------------

    private function getDepartamentos(): array
    {
        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        return ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    private function getAreas($idDepto = null): array
    {
        $rows = $this->db
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        return ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    private function getSetores($idDepto = null, $idArea = null): array
    {
        $rows = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('b.id_departamento', $idDepto)
            ->where('a.id_area', $idArea)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        return ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    private function getRequisitantes($idDepto = null, $idArea = null, $idSetor = null): array
    {
        $rows = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto')
            ->join('empresa_areas c', 'c.id = a.id_area')
            ->join('empresa_setores d', 'd.id = a.id_setor')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.tipo', 'funcionario')
            ->where_in('a.status', [USUARIO_ATIVO, USUARIO_EM_EXPERIENCIA])
            ->where('b.id', $idDepto)
            ->where('c.id', $idArea)
            ->where('d.id', $idSetor)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        return ['' => 'selecione...'] + array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function relatorio(string $idManutencao = null, ?bool $pdf = false)
    {
        $data = $this->dadosRelatorio($idManutencao, $pdf);

        if ($pdf) {
            return $this->load->view('facilities/relatorio_manutencoes', $data, true);
        }

        $this->load->view('facilities/relatorio_manutencoes', $data);
    }

    //--------------------------------------------------------------------

    private function dadosRelatorio(?int $idManutencao, ?bool $pdf = false): array
    {
        $data = [
            'idManutencao' => $idManutencao,
            'is_pdf' => $pdf,
        ];

        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $manutencao = $this->db
            ->select(["b.nome, a.id_modelo, c.nome AS empresa, a.mes, a.ano, CONCAT(a.mes, '/', a.ano) AS mes_ano"], false)
            ->join('facilities_modelos b', 'b.id = a.id_modelo')
            ->join('facilities_empresas c', 'c.id = b.id_facility_empresa')
            ->where('a.id', $idManutencao)
            ->where('b.tipo', 'M')
            ->get('facilities_realizacoes a')
            ->row();

        $data['nomeManutencao'] = $manutencao->nome;
        $data['empresaFacilities'] = $manutencao->empresa;
        $data['mesAno'] = $manutencao->mes_ano;
        $data['query_string'] = '?id=' . $idManutencao . '&mes=' . $manutencao->mes . '&ano=' . $manutencao->ano;

        $sql = "SELECT e.id AS id_item,
                       c.id AS id_subitem,
                       f.id AS id_sala,
                       d.nome AS subitem,
                       'manutencao' AS tipo,
                       e.nome AS item,
                       f.sala,
                       g.andar,
                       h.nome AS unidade,
                       i.id,
                       i.descricao_problema,
                       i.observacoes,
                       i.numero_os,
                       i.vistoriado,
                       i.possui_problema,
                       DATE_FORMAT(i.data_realizacao, '%d/%m/%Y') AS data_realizacao,
                       i.realizacao_cat
                FROM facilities_realizacoes a
                INNER JOIN facilities_modelos b ON b.id = a.id_modelo
                INNER JOIN facilities_modelos_manutencoes c ON c.id_modelo = b.id
                INNER JOIN facilities_manutencoes d ON d.id = c.id_manutencao
                INNER JOIN facilities_itens e ON e.id = d.id_item
                INNER JOIN facilities_salas f ON f.id = e.id_sala
                INNER JOIN facilities_andares g ON g.id = f.id_andar
                INNER JOIN facilities_unidades h ON h.id = g.id_unidade
                LEFT JOIN facilities_realizacoes_manutencoes i ON i.id_realizacao AND i.id_modelo_manutencao = c.id
                WHERE a.id = '$idManutencao'";

        $manutencaoItens = $this->db->query($sql)->result();

        $data['manutencoes'] = [];
        $data['totalManutencoes'] = 0;
        $data['totalManutencoes'] = 0;

        foreach ($manutencaoItens as $manutencaoItem) {
            if (!isset($data['manutencoes'][$manutencaoItem->id_sala])) {
                $data['manutencoes'][$manutencaoItem->id_sala]['nome'] = $manutencaoItem;
            }
            $data['manutencoes'][$manutencaoItem->id_sala]['itens'][] = $manutencaoItem;
            $data['manutencoes'][$manutencaoItem->id_sala]['subitens'][] = $manutencaoItem;

            if ($manutencaoItem->tipo === 'V') {
                $data['totalManutencoes']++;
            } elseif ($manutencaoItem->tipo === 'M') {
                $data['totalManutencoes']++;
            }
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function salvar_os()
    {
        $numeroOS = $this->input->post('numero_os');

        $dataOS = $this->setDataOS();

        $this->db->trans_start();

        $os = $this->db
            ->select('numero_os')
            ->where('numero_os', $numeroOS)
            ->get('facilities_ordens_servico')
            ->row();

        if ($os) {
            $this->db->update('facilities_ordens_servico', $dataOS, ['numero_os' => $numeroOS]);
        } else {
            $this->db->insert('facilities_ordens_servico', $dataOS);
        }

        $data = [
            'id_realizacao' => $this->input->post('id_realizacao'),
            'id_modelo_manutencao' => $this->input->post('id_modelo_manutencao'),
            'numero_os' => $numeroOS,
        ];

        $item = $this->db
            ->where('id_realizacao', $data['id_realizacao'])
            ->where('id_modelo_manutencao', $data['id_modelo_manutencao'])
            ->get('facilities_realizacoes_manutencoes')
            ->row();

        if ($item) {
            $this->db->update('facilities_realizacoes_manutencoes', $data, ['id' => $item->id]);
        } else {
            $this->db->insert('facilities_realizacoes_manutencoes', $data);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_itens()
    {
        $posts = $this->input->post();
        $data = [];
        foreach ($posts as $field => $post) {
            foreach ($post as $idItem => $value) {
                $data[$idItem]['id_realizacao'] = $this->uri->rsegment(3);
                $data[$idItem]['id_modelo_manutencao'] = $idItem;
                $data[$idItem][$field] = $value;
            }
        }

        $dataInsert = [];
        $dataUpdate = [];
        foreach ($data as $row) {
            if (strlen($row['data_realizacao']) > 0) {
                $row['data_realizacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $row['data_realizacao'])));
            } else {
                $row['data_realizacao'] = null;
            }
            if ($row['id']) {
                $dataUpdate[] = $row;
            } else {
                $dataInsert[] = $row;
            }
        }

        $status = true;

        if ($dataInsert) {
            $status = $this->db->insert_batch('facilities_realizacoes_manutencoes', $dataInsert);
        }
        if ($dataUpdate and $status) {
            $status = $this->db->update_batch('facilities_realizacoes_manutencoes', $dataUpdate, 'id');
        }

        if (!($status !== false)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar itens de manutenção, tente novamente']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Itens de manutenção salvos com sucesso', 'redireciona' => 1, 'pagina' => site_url('facilities/manutencoes/realizacao/' . $this->uri->rsegment(3))]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '.itens { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '.itens thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '.itens tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= '#no_itens { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '#no_itens thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '#no_itens tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(54);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);

        $data = $this->input->get();
        $this->m_pdf->pdf->writeHTML($this->relatorio($data['id'], true));


        $this->load->library('Calendar');
        $this->calendar->month_type = 'short';
        $nome = 'Programa de Manutenção Periódica - ' . $this->calendar->get_month_name($data['mes']) . '_' . $data['ano'];

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }

    //--------------------------------------------------------------------

    /* -------------------------------------------------------------------------
     *
     * -------------------------------------------------------------------------
     */

    //--------------------------------------------------------------------

    protected function getData(?int $id = null)
    {
        $qb = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($id) {
            $qb->where('id', $id);
        }
        return $qb->get_where('facilities_realizacoes')->row();
    }

    //--------------------------------------------------------------------

    private function getMeses(): array
    {
        return [
            '01' => 'Janeiro',
            '02' => 'Fevereiro',
            '03' => 'Março',
            '04' => 'Abril',
            '05' => 'Maio',
            '06' => 'Junho',
            '07' => 'Julho',
            '08' => 'Agosto',
            '09' => 'Setembro',
            '10' => 'Outubro',
            '11' => 'Novembro',
            '12' => 'Dezembro',
        ];
    }

    //--------------------------------------------------------------------

    private function getItens(?int $idModelo = null): array
    {
        $rows = $this->db
            ->select('a.id, a.nome')
            ->join('facilities_manutencoes b', 'b.id_item = a.id')
            ->join('facilities_modelos_manutencoes c', 'c.id_manutencao = b.id')
            ->join('facilities_modelos d', 'd.id = c.id_modelo')
            ->where('d.id', $idModelo)
            ->order_by('a.nome', 'asc')
            ->get('facilities_itens a')
            ->result();

        $data = ['' => 'selecione...'];
        if ($rows) {
            $data += array_column($rows, 'nome', 'id');
        }

        return $data;
    }

    //--------------------------------------------------------------------

    protected function getModelosManutencoes(): array
    {
        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', 'M')
            ->order_by('nome', 'asc')
            ->get('facilities_modelos')
            ->result();

        return array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    protected function getResponsaveis(): array
    {
        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', 'funcionario')
            ->where('nivel_acesso', 17)
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        return array_column($rows, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    protected function setData(): array
    {
        $data = $this->input->post();

        if (strlen($data['id_modelo']) == 0) {
            exit(json_encode(['erro' => 'O modelo de manutenção é obrigatório']));
        }

        if (strlen($data['ano']) == 0) {
            exit(json_encode(['erro' => 'O ano é obrigatório']));
        }

        if (strlen($data['id_usuario_vistoriador']) == 0) {
            $data['id_usuario_vistoriador'] = null;
        }

        if (strlen($data['tipo_executor']) == 0) {
            $data['tipo_executor'] = null;
        }

        if (!isset($data['pendencias'])) {
            $data['pendencias'] = 0;
        }

        unset($data['id']);

        return $data;
    }

    //--------------------------------------------------------------------

    protected function setDataOS(): array
    {
        $data = $this->input->post();

        if (strlen($data['data_abertura']) > 0) {

            $dataAbertura = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_abertura'])));
            if ($data['data_abertura'] != preg_replace('/(\d+)-(\d+)-(\d+)/', '$3/$2/$1', $dataAbertura)) {
                exit(json_encode(['erro' => 'A data de abertura é inválida.']));
            }

            $data['data_abertura'] = $dataAbertura;
        } else {
            exit(json_encode(['erro' => 'A data de abertura é obrigatória.']));
        }

        if (strlen($data['data_resolucao_problema']) > 0) {

            $dataResolucaoProblema = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_resolucao_problema'])));
            if ($data['data_resolucao_problema'] != preg_replace('/(\d+)-(\d+)-(\d+)/', '$3/$2/$1', $dataResolucaoProblema)) {
                exit(json_encode(['erro' => 'A data estimada de solução do problema é inválida.']));
            }

            if (strtotime($dataResolucaoProblema) < strtotime($data['data_abertura'])) {
                exit(json_encode(['erro' => 'A data estimada de solução do problema deve ser maior ou igual à data de abertura.']));
            }

            $data['data_resolucao_problema'] = $dataResolucaoProblema;
        } else {
            $data['data_resolucao_problema'] = null;
        }

        if (strlen($data['data_fechamento']) > 0) {

            $dataFechamento = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_fechamento'])));
            if ($data['data_fechamento'] != preg_replace('/(\d+)-(\d+)-(\d+)/', '$3/$2/$1', $dataFechamento)) {
                exit(json_encode(['erro' => 'A data de fechamento é inválida.']));
            }

            if (strtotime($dataFechamento) < strtotime($data['data_abertura'])) {
                exit(json_encode(['erro' => 'A data de fechamento deve ser maior ou igual à data de abertura.']));
            }

            $data['data_fechamento'] = $dataFechamento;
        } else {
            $data['data_fechamento'] = null;
        }

        if (strlen($data['id_depto']) == 0) {
            $data['id_depto'] = null;
        }
        if (strlen($data['id_area']) == 0) {
            $data['id_area'] = null;
        }
        if (strlen($data['id_setor']) == 0) {
            $data['id_setor'] = null;
        }

        if (strlen($data['descricao_problema']) == 0) {
            $data['descricao_problema'] = null;
        }

        if (strlen($data['observacoes']) == 0) {
            $data['observacoes'] = null;
        }

        if (strlen($data['resolucao_satisfatoria']) == 0) {
            $data['resolucao_satisfatoria'] = null;
        }

        if (strlen($data['observacoes_positivas']) == 0) {
            $data['observacoes_positivas'] = null;
        }

        if (strlen($data['observacoes_negativas']) == 0) {
            $data['observacoes_negativas'] = null;
        }

        unset($data['numero_os'], $data['id_realizacao'], $data['id_modelo_manutencao']);

        return $data;
    }
}

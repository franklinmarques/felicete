<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Clientes_treinamentos extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['idCliente'] = $this->uri->rsegment(3, '');
        $this->load->view('ead/clientes_treinamentos', $data);
    }

    //--------------------------------------------------------------------

    public function avaliacao($isPdf = false)
    {
        $idCliente = $this->uri->rsegment(3, $this->input->get('id_cliente'));
        $idTreinamento = $this->uri->rsegment(4, $this->input->get('id'));

        $data = $this->db
            ->select('a.id, b.nome AS treinamento, c.id AS id_cliente, c.nome AS usuario, c.cliente', false)
            ->select("DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima", false)
            ->select("DATE_FORMAT(MAX(d.data_finalizacao), '%d/%m/%Y') AS data_finalizacao", false)
            ->select("TIME_FORMAT(SEC_TO_TIME(SUM(TIME_TO_SEC(d.tempo_estudo))), '%H:%i:%s') AS tempo_estudo", false)
            ->select('ROUND(AVG(e.nota)) AS avaliacao_final', false)
            ->join('ead_cursos b', 'b.id = a.id_curso')
            ->join('ead_clientes c', 'c.id = a.id_usuario')
            ->join('ead_clientes_acessos d', 'd.id_curso_usuario = a.id', 'left')
            ->join('ead_clientes_resultados e', 'e.id_acesso = d.id', 'left')
            ->where('a.id', $idTreinamento)
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.id')
            ->get('ead_clientes_treinamentos a')
            ->row();

        if (empty($data)) {
            redirect(site_url('ead/clientes_treinamentos/gerenciar/' . $idCliente));
        }

        $data->resultados = $this->db
            ->select('g.id, d.conteudo, g.nota, f.data_finalizacao')
            ->select('IF(g.id_alternativa, e.alternativa, g.resposta) AS resposta', false)
            ->join('ead_cursos b', 'b.id = a.id_curso')
            ->join('ead_cursos_paginas c', 'c.id_curso = b.id')
            ->join('ead_cursos_questoes d', 'd.id_pagina = c.id')
            ->join('ead_cursos_alternativas e', 'e.id_questao = d.id', 'left')
            ->join('ead_clientes_acessos f', 'f.id_curso_usuario = a.id AND f.id_pagina = c.id', 'left')
            ->join('ead_clientes_resultados g', 'g.id_acesso = f.id AND g.id_questao = d.id AND (g.id_alternativa = e.id OR g.id_alternativa IS NULL)', 'left')
            ->where('a.id', $idTreinamento)
            ->group_by('d.id, e.id')
            ->get('ead_clientes_treinamentos a')
            ->result();

        $data->is_pdf = $isPdf === true;
        $data->query_string = 'id_cliente=' . $idCliente . '&id=' . $idTreinamento;

        if ($data->is_pdf) {
            $data->empresa = $this->db
                ->select('foto, foto_descricao')
                ->where('id', $this->session->userdata('empresa'))
                ->get('usuarios')
                ->row();

            return $this->load->view('ead/clientes_avaliacao_pdf', $data, true);
        }

        $this->load->view('ead/clientes_avaliacao', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idCliente = $this->input->post('id_cliente');

        $qb = $this->db
            ->select('IFNULL(c.nome, a.nome) AS nome', false)
            ->select('a.data_inicio, a.data_maxima, ROUND(AVG(e.nota), 1) AS avaliacao_final, a.id', false)
            ->select(["DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de"], false)
            ->select(["DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima_de"], false)
            ->join('ead_clientes b', 'b.id = a.id_usuario')
            ->join('ead_cursos c', 'c.id = a.id_curso', 'left')
            ->join('ead_clientes_acessos d', 'd.id_curso_usuario = a.id', 'left')
            ->join('ead_clientes_resultados e', 'e.id_acesso = d.id', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'));
        if ($idCliente) {
            $qb->where('a.id_usuario', $idCliente);
        }
        $query = $qb
            ->group_by('a.id')
            ->get('ead_clientes_treinamentos a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->data_inicio_de,
                $row->data_maxima_de,
                str_replace('.', ',', $row->avaliacao_final),
                '<button class="btn btn-sm btn-info" onclick="editTreinamento(\'' . $row->id . '\')" title="Editar treinamento"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteTreinamento(\'' . $row->id . '\')" title="Excluir treinamento"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('ead/clientes_treinamentos/avaliacao/' . $idCliente . '/' . $row->id) . '" title="Gerenciar avaliação do treinamento cliente"><i class="glyphicon glyphicon-list-alt"></i> Ver avaliação</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $empresa = $this->session->userdata('empresa');
        $idUsuario = $this->input->post('id_usuario');
        $id = $this->input->post('id');

        $cursoUsuario = $this->db
            ->select('a.id, a.id_curso, a.nota_aprovacao, a.tipo_treinamento, a.local_treinamento')
            ->select('a.nome_fornecedor, a.avaliacao_presencial')
            ->select('IF(b.id IS NOT NULL, b.nome, a.nome) AS nome', false)
            ->select("DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio", false)
            ->select("DATE_FORMAT(a.data_maxima, '%d/%m/%Y') AS data_maxima", false)
            ->select("TIME_FORMAT(a.carga_horaria_presencial, '%H:%i') AS carga_horaria_presencial", false)
            ->join('ead_clientes c', 'c.id = a.id_usuario')
            ->join('ead_cursos b', 'b.id = a.id_curso', 'left')
            ->where('a.id', $id)
            ->where('c.id_empresa', $empresa)
            ->group_by('a.id')
            ->get('ead_clientes_treinamentos a')
            ->row();

        $idCurso = $cursoUsuario->id_curso ?? '';
        $data['id'] = $cursoUsuario->id ?? null;
        $data['nome'] = $cursoUsuario->nome ?? null;
        $data['tipo_treinamento'] = $cursoUsuario->tipo_treinamento ?? null;
        $data['local_treinamento'] = $cursoUsuario->local_treinamento ?? null;
        $data['data_inicio'] = $cursoUsuario->data_inicio ?? null;
        $data['data_maxima'] = $cursoUsuario->data_maxima ?? null;
        $data['nota_aprovacao'] = $cursoUsuario->nota_aprovacao ?? null;
        $data['carga_horaria_presencial'] = $cursoUsuario->carga_horaria_presencial ?? null;
        $data['avaliacao_presencial'] = $cursoUsuario->avaliacao_presencial ?? null;
        $data['nome_fornecedor'] = $cursoUsuario->nome_fornecedor ?? null;

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('ead_clientes_treinamentos b', "b.id_curso = a.id AND b.id_usuario = '$idUsuario'", 'left')
            ->where('a.id_empresa =', $empresa);
        if ($id) {
            $qb->where("(b.id IS NULL OR b.id_curso = '$id')");
        } else {
            $qb->where('b.id', null);
        }
        if ($idCurso) {
            $qb->or_where('a.id', $idCurso);
            $data['nome'] = '';
        } else {
            $data['nome'] = $cursoUsuario->nome ?? null;
        }
        $rows = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'ASC')
            ->get('ead_cursos a')
            ->result();

        $options = ['' => 'selecione...'];
        foreach ($rows as $row) {
            $options[$row->id] = $row->nome;
        }

        $data['cursos'] = form_dropdown('id_curso', $options, $idCurso, 'class="form-control"');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EadClienteTreinamento', $this->input->post());

        $this->load->model('ead_cliente_treinamento_model', 'EadClienteTreinamentoModel');

        $this->EadClienteTreinamentoModel->setValidationLabel('data_inicio', 'Data Início');
        $this->EadClienteTreinamentoModel->setValidationLabel('data_termino', 'Data Término');

        $this->EadClienteTreinamentoModel->insert($data) or exit(json_encode(['erro' => $this->EadClienteTreinamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EadClienteTreinamento', $this->input->post());

        $this->load->model('ead_cliente_treinamento_model', 'EadClienteTreinamentoModel');

        $this->EadClienteTreinamentoModel->setValidationLabel('data_inicio', 'Data Início');
        $this->EadClienteTreinamentoModel->setValidationLabel('data_termino', 'Data Término');

        $this->EadClienteTreinamentoModel->update($data->id, $data) or exit(json_encode(['erro' => $this->EadClienteTreinamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('ead_cliente_treinamento_model', 'EadClienteTreinamentoModel');

        $this->EadClienteTreinamentoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EadClienteTreinamentoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_avaliacao()
    {
        $idCliente = $this->uri->rsegment(3);
        $idTreinamento = $this->uri->rsegment(4);
        $data = $this->input->post('nota');

        if (empty($data)) {
            exit(json_encode(['retorno' => 2, 'aviso' => 'Nenhum questionário finalizado encontrado.']));
        }

        $this->db->trans_start();

        foreach ($data as $id => $nota) {
            $this->db
                ->set('nota', strlen($nota) ? $nota : null)
                ->where('id', $id)
                ->update('ead_clientes_resultados');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar a avaliação']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Avaliação realizada com sucesso', 'redireciona' => 1, 'pagina' => site_url('ead/clientes_treinamentos/avaliacao/' . $idCliente . '/' . $idTreinamento)]);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.avaliacao thead th { font-size: 14px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= 'table.avaliacao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador { border-width: 1px; border-color: #ddd; } ';
        $stylesheet .= 'table.avaliacao tbody td { font-size: 14px; padding: 5px; } ';
        $stylesheet .= 'table.avaliacao tbody tr.avaliador td { width: 50%; border-width: 1px; border-color: #ddd; } ';

        $stylesheet .= '#table thead th { font-size: 13px; padding: 5px; background-color: #f5f5f5; } ';
        $stylesheet .= '#table tbody td { font-size: 13px; padding: 5px; text-align: left; } ';
        $stylesheet .= '#table tbody td:nth-child(3) { text-align: right; }';

        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->avaliacao(true));

        $row = $this->db
            ->select("CONCAT(c.nome, ' - ', b.nome) AS nome", false)
            ->join('ead_clientes b', 'b.id = a.id_usuario')
            ->join('ead_cursos c', 'c.id = a.id_curso')
            ->where('a.id', $this->input->get('id'))
            ->get('ead_clientes_treinamentos a')
            ->row();

        $this->m_pdf->pdf->Output("Avaliação de Treinamento de Clientes - $row->nome.pdf", 'D');
    }
}

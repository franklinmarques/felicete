<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_documentos extends MY_Controller
{
    public function index()
    {
        $data = $this->getFilters();
        $data['foto'] = $this->session->userdata('foto');
        $data['foto_descricao'] = $this->session->userdata('foto_descricao');
        $data['is_pdf'] = false;
        $this->load->view('funcionarios_documentos_relatorio', $data);
    }

    //--------------------------------------------------------------------

    private function getFilters(): array
    {
        $tipos = $this->db
            ->select('a.id, a.descricao')
            ->join('documentos b', 'b.id_tipo = a.id')
            ->where('a.categoria', 1)
            ->order_by('a.id')
            ->get('documentos_tipos a')
            ->result_array();
        $deptos = $this->db
            ->select('a.id, a.nome')
            ->join('usuarios b', 'b.id_depto = a.id')
            ->join('documentos c', 'c.id_colaborador = b.id')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->order_by('a.nome')
            ->get('empresa_departamentos a')
            ->result_array();
        return [
            'tipos' => ['' => 'Todos'] + array_column($tipos, 'descricao', 'id'),
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'nome', 'id'),
        ];
    }

    //--------------------------------------------------------------------

    private function getList()
    {
        $idTipo = $this->input->get_post('tipo');
        $idDepto = $this->input->get_post('depto');
        $idArea = $this->input->get_post('area');
        $idSetor = $this->input->get_post('setor');
        $qb = $this->db
            ->select('b.nome AS funcionario, c.descricao AS tipo, a.descricao, a.observacoes, a.id')
            ->join('usuarios b', 'b.id = a.id_colaborador')
            ->join('documentos_tipos c', 'c.id = a.id_tipo')
            ->where('c.categoria', 1);
        if ($idTipo) {
            $qb->where('a.id_tipo', $idTipo);
        }
        if ($idDepto) {
            $qb->where('b.id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('b.id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('b.id_setor', $idSetor);
        }
        $sql = $qb->group_by('a.id')
            ->get_compiled_select('documentos a');
        $this->load->library('dataTables');
        return $this->datatables->query($sql);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idTipo = $this->input->post('tipo');
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $output = $this->getList();
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->funcionario,
                $row->tipo,
                $row->descricao,
                $row->observacoes,
                '<button class="btn btn-sm btn-info" onclick="editDocumento(\'' . $row->id . '\')" title="Editar documento"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDocumento(\'' . $row->id . '\')" title="Excluir documento"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="visualizarDocumento(\'' . $row->id . '\')" title="Visualizar documento"><i class="glyphicon glyphicon-eye-open"></i> Visualizar</button>
                 <button class="btn btn-sm btn-info" onclick="downloadDocumento(\'' . $row->id . '\')" title="Baixar documento"><i class="glyphicon glyphicon-download"></i> Download</button>',
            ];
        }
        $output->data = $data;
        $filters = $this->getFilters();
        $output->tipos = form_dropdown('', $filters['tipos'], $idTipo);
        $output->deptos = form_dropdown('', $filters['deptos'], $idDepto);
        $areas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome')
            ->get('empresa_areas')
            ->result_array();
        $areas = ['' => 'Todas'] + array_column($areas, 'nome', 'id');
        $output->areas = form_dropdown('', $areas, $idArea);
        $setores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('b.id', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome')
            ->get('empresa_setores a')
            ->result_array();
        $setores = ['' => 'Todos'] + array_column($setores, 'nome', 'id');
        $output->setores = form_dropdown('', $setores, $idSetor);
        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('documento_model', 'DocumentoModel');
        $data = $this->DocumentoModel->findOne($this->input->post('id'));
        if (empty($data)) {
            die(json_encode(['erro' => 'Documento não encontrado']));
        }
        $tipos = $this->db
            ->select('id, descricao')
            ->where('categoria', 1)
            ->order_by('id')
            ->get('documentos_tipos')
            ->result_array();
        $tipos = ['' => 'selecione...'] + array_column($tipos, 'descricao', 'id');
        $data->tipos = form_dropdown('', $tipos, $data->id_tipo);
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            die(json_encode(['erro' => 'Acesso não permitido']));
        }

        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('documentos')
            ->row();

        if (empty($data)) {
            die(json_encode(['erro' => 'Documento não encontrado']));
        }

        $descricao = $this->input->post('descricao');
        $observacoes = $this->input->post('observacoes');
        $idTipo = $this->input->post('id_tipo');
        if (empty($idTipo) and empty($descricao)) {
            exit(json_encode(['erro' => 'Todos os campos devem ser preenchidos']));
        }

        $data->id_tipo = $idTipo;
        $data->descricao = $descricao;
        $data->observacoes = $observacoes;

        if (!empty($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
            $config['upload_path'] = './arquivos/documentos/colaborador/';
            $config['allowed_types'] = 'jpeg|jpg|png|pdf';
            $config['max_size'] = '012400';

            $this->load->library('upload', $config);
            $_FILES['arquivo']['name'] = $this->removeCaracterEspecial($_FILES['arquivo']['name']);

            if ($this->upload->do_upload('arquivo') == false) {
                exit(json_encode(['retorno' => 0, 'aviso' => 'Erro no upload do arquivo: ' . $this->upload->display_errors(), 'redireciona' => 0]));
            }

            $foto = $this->upload->data();
            $data->arquivo = $foto['file_name'];

            if ($foto['file_ext'] === '.doc' || $foto['file_ext'] === '.docx') {
                shell_exec('unoconv -f pdf ' . $config['upload_path'] . $foto['file_name']);
                $data->arquivo = $foto['raw_name'] . '.pdf';
                unlink($config['upload_path'] . $foto['file_name']);
            }
        }

        if ($this->db->where('id', $data->id)->update('documentos', $data) == false) {
            exit(json_encode(['erro' => 'Erro ao salvar o arquivo']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function removeCaracterEspecial(?string $texto): ?string
    {
        if (strlen($texto) == 0) {
            return null;
        }

        # desconvertendo do padrão entitie (tipo á para á)
        $texto = trim(html_entity_decode($texto));
        # tirando os acentos
        $texto = preg_replace('![áàãâä]+!u', 'a', $texto);
        $texto = preg_replace('![éèêë]+!u', 'e', $texto);
        $texto = preg_replace('![íìîï]+!u', 'i', $texto);
        $texto = preg_replace('![óòõôö]+!u', 'o', $texto);
        $texto = preg_replace('![úùûü]+!u', 'u', $texto);
        # parte que tira o cedilha e o ñ
        $texto = preg_replace('![ç]+!u', 'c', $texto);
        $texto = preg_replace('![ñ]+!u', 'n', $texto);
        # tirando outros caracteres invalidos
        $texto = preg_replace('[^a-z0-9\-]', '-', $texto);
        # tirando espaços
        $texto = str_replace(' ', '-', $texto);
        # trocando duplo espaço (hifen) por 1 hifen só
        $texto = str_replace('--', '-', $texto);
        $texto = str_replace('{', '', $texto);
        $texto = str_replace('}', '', $texto);
        $texto = str_replace('[', '', $texto);
        $texto = str_replace(']', '', $texto);
        $texto = str_replace('/', '', $texto);

        return strtolower($texto);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        if ($this->session->userdata('tipo') != 'empresa') {
            die(json_encode(['erro' => 'Acesso não permitido']));
        }

        $id = $this->input->post('id');

        $data = $this->db
            ->select('d.id, d.arquivo, td.categoria')
            ->join('documentos_tipos td', 'td.id = d.id_tipo')
            ->where('d.id', $id)
            ->order_by('d.descricao', 'asc')
            ->get('documentos d')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Erro ao excluir o arquivo']));
        }

        $this->db->trans_begin();

        $this->db
            ->where('id', $id)
            ->delete('documentos');

        $status = true;

        if ($this->db->trans_status()) {
            $pasta = $data->categoria == 1 ? 'colaborador' : 'organizacao';
            $status = unlink("./arquivos/documentos/$pasta/$data->arquivo");
        }
        if ($this->db->trans_status() == false or $status == false) {
            $this->db->trans_rollback();
            print_r([$this->db->trans_status(), $status]);
            exit(json_encode(['erro' => 'Erro ao excluir o arquivo']));
        }
        $this->db->trans_commit();
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $data = $this->db
            ->select('arquivo')
            ->where('id', $this->input->post('id'))
            ->get('documentos')
            ->row();
        if (empty($data)) {
            exit(json_encode(['erro' => 'Documento não encontrado']));
        }
        $data->url_arquivo = base_url('arquivos/documentos/colaborador/' . $data->arquivo);
        if (pathinfo($data->url_arquivo, PATHINFO_EXTENSION) == 'pdf') {
            $data->url_arquivo = 'https://docs.google.com/gview?embedded=true&url=' . convert_accented_characters($data->url_arquivo);
        }
        unset($data->arquivo);
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function download()
    {
        $id = $this->input->post('id');

        $dados['resultado'] = $this->db->query('SELECT d.arquivo, td.categoria
                                                FROM documentos d
                                                INNER JOIN documentos_tipos td ON td.id = d.id_tipo
                                                WHERE d.id = ?', [$id]);

        if ($dados['resultado']->num_rows() > 0) {
            # Nome do arquivo
            $name = $dados['resultado']->row(0)->arquivo;

            # Subpasta do arquivo
            if ($dados['resultado']->row(0)->categoria == 1) {
                $pasta = 'colaborador';
            } else {
                $pasta = 'organizacao';
            }

            # Download
            $path = "./arquivos/documentos/$pasta/";
            # make sure it's a file before doing anything!
            if (is_file($path . $name)) {
                $this->load->helper('download');
                $data = file_get_contents($path . $name); # Read the file's contents
                force_download($name, $data);
            }
        }
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = 'table.title tr { border-width: 3px; border-color: #ddd; } ';
        $stylesheet .= 'table.documentos tr th, table.documentos tr td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= 'table.documentos thead tr th { background-color: #f5f5f5; } ';
        $stylesheet .= 'table.documentos thead tr th.text-center { width: auto; } ';
        $stylesheet .= 'table.documentos tbody tr th { background-color: #dff0d8; } ';

        $output = $this->getList();
        $rows = [];
        foreach ($output->data as $row) {
            $rows[] = [
                'funcionario' => $row->funcionario,
                'tipo' => $row->tipo,
                'descricao' => $row->descricao,
                'observacoes' => $row->observacoes,
            ];
        }
        $data = [
            'foto' => $this->session->userdata('foto'),
            'foto_descricao' => $this->session->userdata('foto_descricao'),
            'rows' => $rows,
        ];

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('funcionarios_documentos_pdf', $data, true));
        $this->m_pdf->pdf->Output('Relatório de Documentos.pdf', 'D');
    }
}

<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_documentos extends MY_Controller
{
    public function index()
    {
        $this->candidato();
    }

    //--------------------------------------------------------------------

    public function candidato(string $idCandidato = null)
    {
        $data = [
            'id_usuario' => '',
            'id_candidato' => '',
            'requisicao' => '',
            'nome_candidato' => '',
            'nome_cargo' => '',
            'nome_requisicao' => '',
            'modelos' => ['' => 'selecione ...'],
            'modulo' => '',
        ];

        if ($this->uri->rsegment(3)) {
            $row = $this->db
                ->select('a.id, a.nome, c.nome AS nome_cargo, b.id AS candidato')
                ->select('d.id AS id_requisicao, d.numero AS nome_requisicao')
                ->join('requisicoes_pessoal_candidatos b', 'b.id_usuario = a.id')
                ->join('requisicoes_pessoal d', 'd.id = b.id_requisicao')
                ->join('empresa_cargos c', 'c.id = d.id_cargo')
                ->where('b.id', $this->uri->rsegment(3))
                ->get('recrutamento_usuarios a')
                ->row();

            if ($row) {
                $data['id_usuario'] = $row->id;
                $data['id_candidato'] = $row->candidato;
                $data['requisicao'] = $row->id_requisicao;
                $data['nome_candidato'] = $row->nome;
                $data['nome_cargo'] = $row->nome_cargo;
                $data['nome_requisicao'] = $row->nome_requisicao;
            }
        }

        $rows = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('recrutamento_modelos')
            ->result();

        foreach ($rows as $row) {
            $data['modelos'][$row->id] = $row->nome;
        }

        $data['idCandidato'] = $idCandidato;

        $this->load->view('requisicao_pessoal_documentos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $idCandidato = null)
    {
        $sql = "SELECT c.nome AS candidato,
                       d.nome_arquivo,
                       d.id
                FROM requisicoes_pessoal_candidatos a
                INNER JOIN requisicoes_pessoal b ON 
                           b.id = a.id_requisicao
                INNER JOIN recrutamento_usuarios c ON 
                           c.id = a.id_usuario
                LEFT JOIN requisicoes_pessoal_documentos d ON 
                          d.id_candidato = a.id
                WHERE c.id_empresa = '{$this->session->userdata('empresa')}'";
        if ($idCandidato) {
            $sql .= " AND a.id = '$idCandidato'";
        }

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if (strlen($row->nome_arquivo) > 0) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="visualizar(\'' . $row->id . '\')" title="Visualizar documento"><i class="glyphicon glyphicon-eye-open"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteDocumento(\'' . $row->id . '\')" title="Excluir documento"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-primary" onclick="baixar(\'' . $row->id . '\')" title="Baixar documento"><i class="glyphicon glyphicon-download-alt"></i></button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info disabled" title="Visualizar documento"><i class="glyphicon glyphicon-eye-open"></i></button>
                          <button class="btn btn-sm btn-danger disabled" title="Excluir documento"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-primary disabled" title="Baixar documento"><i class="glyphicon glyphicon-download-alt"></i></button>';
            }

            $data[] = [
                $row->candidato,
                $row->nome_arquivo,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $idCandidato = $this->input->post('id_candidato');

        if (!empty($_FILES['nome_arquivo']) == false) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Arquivo não encontrado', 'redireciona' => 0, 'pagina' => '']));
        }

        $config['upload_path'] = './arquivos/empresa-docs/';
        $config['allowed_types'] = '*';
        $config['file_name'] = utf8_decode($_FILES['nome_arquivo']['name']);

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('nome_arquivo')) {
            $nomeArquivo = $this->upload->data();

            $data['nome_arquivo'] = utf8_encode($nomeArquivo['file_name']);
            $data['tipo_arquivo'] = utf8_encode($nomeArquivo['file_type']);
            $data['id_candidato'] = $idCandidato;
            $data['data_upload'] = date('Y-m-d H:i:s');
        } else {
            exit(json_encode(['retorno' => 0, 'aviso' => $this->upload->display_errors(), 'redireciona' => 0, 'pagina' => '']));
        }

        if (!$this->db->insert('requisicoes_pessoal_documentos', $data)) {
            exit (json_encode(['retorno' => 0, 'aviso' => 'Erro ao salvar documento, tente novamente, se o erro persistir entre em contato com o administrador']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Documento salvo com sucesso', 'redireciona' => 1, 'pagina' => site_url('requisicao_pessoal_documentos/candidato/' . $idCandidato)]);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $id = $this->input->post('id');
        $arquivo = $this->localizarArquivo($id);

        if (!$arquivo) {
            exit(['erro' => 'Arquivo não encontrado']);
        }

        echo json_encode(['file' => base_url($arquivo)]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $id = $this->input->post('id');
        $arquivo = $this->localizarArquivo($id);
        if ($arquivo) {
            unlink($arquivo);
        }

        $status = $this->db->delete('requisicoes_pessoal_documentos', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function baixar()
    {
        $id = $this->input->post('id');
        $arquivo = $this->localizarArquivo($id);

        if ($arquivo) {
            $this->load->helper('download');

            $data = file_get_contents($arquivo);
            force_download($arquivo, $data);
        }
    }

    //--------------------------------------------------------------------

    private function localizarArquivo(?int $id)
    {
        $documento = $this->db
            ->select('nome_arquivo')
            ->where('id', $id)
            ->get('requisicoes_pessoal_documentos')
            ->row();

        $arquivo = './arquivos/empresa-docs/' . $documento->nome_arquivo;

        if (!file_exists($arquivo)) {
            return false;
        }

        return $arquivo;
    }
}

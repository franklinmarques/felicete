<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Parametros_comportamentais extends MY_Controller
{
    public function index()
    {
        $this->load->view('icom/parametros_comportamentais', ['rows' => $this->listarDados()]);
    }

    //--------------------------------------------------------------------

    public function buscar()
    {
        echo json_encode($this->listarDados());
    }

    //--------------------------------------------------------------------

    private function listarDados()
    {
        $data = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('posicao', 'asc')
            ->get('icom_parametros_comportamentais')
            ->result();
        if (empty($data)) {
            $data = $this->db->list_fields('icom_parametros_comportamentais');
            $data = array_combine($data, array_pad([], count($data), null));
            $data = array_pad([], 6, $data);
            foreach ($data as $key => &$row) {
                $row['posicao'] = $key + 1;
                $row = (object)$row;
            }
        }
        return $data;
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $posts = [];
        foreach ($this->input->post() as $field => $values) {
            foreach ($values as $key => $value) {
                $posts[$key][$field] = $value;
            }
        }
        if (($title = array_filter(array_column($posts, 'titulo'))) and $title != array_unique($title)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Alguns títulos possuem valores duplicados.']));
        }
        $this->load->library('entities');
        $this->load->model('icom_parametro_comportamental_model', 'IcomParametroComportamentalModel');
        $this->IcomParametroComportamentalModel->setValidationLabel('titulo', 'Título');
        $this->IcomParametroComportamentalModel->setValidationLabel('range_0', 'Range 0');
        $this->IcomParametroComportamentalModel->setValidationLabel('fator_0', 'Fator 0');
        $this->IcomParametroComportamentalModel->setValidationLabel('range_1', 'Range 1');
        $this->IcomParametroComportamentalModel->setValidationLabel('fator_1', 'Fator 1');
        $this->IcomParametroComportamentalModel->setValidationLabel('range_2', 'Range 2');
        $this->IcomParametroComportamentalModel->setValidationLabel('fator_2', 'Fator 2');
        $this->IcomParametroComportamentalModel->setValidationLabel('range_3', 'Range 3');
        $this->IcomParametroComportamentalModel->setValidationLabel('fator_3', 'Fator 3');
        $this->IcomParametroComportamentalModel->setValidationLabel('range_4', 'Range 4');
        $this->IcomParametroComportamentalModel->setValidationLabel('fator_4', 'Fator 4');
        $this->db->trans_begin();
        foreach ($posts as $posicao => $post) {
            $data = $this->entities->create('IcomParametroComportamental', $post);
            $data->id_empresa = $this->session->userdata('empresa');
            $data->posicao = $posicao;
            if ($this->db->trans_status()) {
                $this->IcomParametroComportamentalModel->save($data);
            }
        }
        if ($this->IcomParametroComportamentalModel->errors()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_parametros_comportamentais AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => str_replace(chr(10), '<br>', $this->IcomParametroComportamentalModel->errors())]));
        }
        if (!$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_parametros_comportamentais AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar parâmetros, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        $this->db->trans_commit();
        echo json_encode(['retorno' => 1, 'aviso' => 'Parâmetros salvos com sucesso', 'redireciona' => 1, 'pagina' => site_url('icom/parametros_comportamentais')]);
    }
}

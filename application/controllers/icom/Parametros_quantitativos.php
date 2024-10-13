<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Parametros_quantitativos extends MY_Controller
{
    public function index()
    {
        $data = [
            'tipos' => ['Texto' => 'Texto', 'Numérico' => 'Numérico', 'Data/hora' => 'Data/hora'],
            'graus' => ['0' => 'Neutro', '1' => 'Positivo', '-1' => 'Negativo'],
            'rows' => $this->listarDados(),
        ];
        $this->load->view('icom/parametros_quantitativos', $data);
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
            ->get('icom_parametros_quantitativos')
            ->result();
        if (empty($data)) {
            $data = $this->db->list_fields('icom_parametros_quantitativos');
            $data = array_combine($data, array_pad([], count($data), null));
            $data = array_pad([], 8, $data);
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
        if (($title = array_column($posts, 'titulo')) and $title != array_unique($title)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Alguns títulos possuem valores duplicados.']));
        }
        $this->load->library('entities');
        $this->load->model('icom_parametro_quantitativo_model', 'IcomParametroQuantitativoModel');
        $this->IcomParametroQuantitativoModel->setValidationLabel('titulo', 'Título');
        $this->IcomParametroQuantitativoModel->setValidationLabel('tipo', 'Tipo');
        $this->IcomParametroQuantitativoModel->setValidationLabel('grau', 'Grau');
        $this->IcomParametroQuantitativoModel->setValidationLabel('range_0', 'Range 0');
        $this->IcomParametroQuantitativoModel->setValidationLabel('fator_0', 'Fator 0');
        $this->IcomParametroQuantitativoModel->setValidationLabel('range_1', 'Range 1');
        $this->IcomParametroQuantitativoModel->setValidationLabel('fator_1', 'Fator 1');
        $this->IcomParametroQuantitativoModel->setValidationLabel('range_2', 'Range 2');
        $this->IcomParametroQuantitativoModel->setValidationLabel('fator_2', 'Fator 2');
        $this->IcomParametroQuantitativoModel->setValidationLabel('range_3', 'Range 3');
        $this->IcomParametroQuantitativoModel->setValidationLabel('fator_3', 'Fator 3');
        $this->IcomParametroQuantitativoModel->setValidationLabel('range_4', 'Range 4');
        $this->IcomParametroQuantitativoModel->setValidationLabel('fator_4', 'Fator 4');
        $this->db->trans_begin();
        foreach ($posts as $posicao => $post) {
            $data = $this->entities->create('IcomParametroQuantitativo', $post);
            $data->id_empresa = $this->session->userdata('empresa');
            $data->posicao = $posicao;
            if ($this->db->trans_status()) {
                $this->IcomParametroQuantitativoModel->save($data);
            }
        }
        if ($this->IcomParametroQuantitativoModel->errors()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_parametros_quantitativos AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => str_replace(chr(10), '<br>', $this->IcomParametroQuantitativoModel->errors())]));
        }
        if (!$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->db->query('ALTER TABLE icom_parametros_quantitativos AUTO_INCREMENT = 1');
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar parâmetros, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        $this->db->trans_commit();
        echo json_encode(['retorno' => 1, 'aviso' => 'Parâmetros salvos com sucesso', 'redireciona' => 1, 'pagina' => site_url('icom/parametros_quantitativos')]);
    }
}

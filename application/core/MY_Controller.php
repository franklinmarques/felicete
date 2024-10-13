<?php

defined('BASEPATH') or exit('No direct script access allowed');

abstract class MY_Controller extends CI_Controller
{

    public function __construct()
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, OPTIONS");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
        
        parent::__construct();

        if (!$this->session->userdata('logado') and !in_array($this->uri->rsegment(2), ['alterarsenha', 'alterarsenha_json'])) {

            if ($this->input->is_ajax_request()) {
                set_status_header(401, 'expirado');
                exit;
            } else {
                redirect(site_url('login'));
            }
        }

        if ($this->input->is_ajax_request() == false and $this->uri->uri_string() !== 'paginas_visitadas' and in_array($this->input->ip_address(), ['186.233.113.189', '127.0.0.1']) == false) {
            $data = [
                'id_empresa' => $this->session->userdata('empresa'),
                'id_usuario' => $this->session->userdata('id'),
                'nome_usuario' => $this->session->userdata('nome'),
                'tipo_usuario' => $this->session->userdata('tipo'),
                'url_pagina' => base_url($this->uri->uri_string()),
                'data_hora_acesso' => date('Y-m-d H:i:s'),
            ];

            $this->db->insert('abcbr304_paginas_visitadas', $data);
        }
    }


    protected function datatable($query, array $config = [])
    {
        $this->load->library('dataTables');
        $this->datatables->setOptions($config);
        if (is_string($query)) {
            $data = $this->datatables->query($query);
        } else {
            $data = $this->datatables->generate($query);
        }
        return $data;
    }

    //==========================================================================

    protected function entity(string $name, $data = null)
    {
        if ($this->load->is_loaded('entities') == false) {
            $this->load->library('entities');
        }
        if (is_null($data)) {
            $files = [];
            foreach ($_FILES as $filename => $filedata) {
                $files[$filename] = $filedata['error'] == 0 ? $filedata['name'] : false;
            }
            $data = array_merge($this->input->{$this->input->method()}(), $files);
        }
        return $this->entities->create($name, $data);
    }


    public function manutencao()
    {
        $this->load->view('manutencao');
    }


    static function url_exists($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($code == 200);
    }

    public function get_filtros_usuarios($depto = '', $area = '', $setor = '', $cargo = '', $funcao = '')
    {
        $idEmpresa = $this->session->userdata('empresa');

        $arrSql = array('depto', 'area', 'setor', 'cargo', 'funcao');

        $args = func_get_args();
        $arrWhere = array();

        foreach ($arrSql as $k => $field) {

            $data[$field] = array('' => in_array($field, array('area', 'funcao')) ? 'Todas' : 'Todos');

            $this->db->select("DISTINCT({$field}) AS field", false);
            $this->db->where('id_empresa', $idEmpresa);
            foreach ($arrWhere as $where => $value) {
                if (is_array($value)) {
                    $this->db->where_in($where, $value);
                } elseif ($value) {
                    $this->db->where($where, $value);
                }
            }
            $this->db->where("CHAR_LENGTH({$field}) >", 0);
            $this->db->order_by($field, 'asc');
            $rows = $this->db->get('usuarios')->result();

            foreach ($rows as $row) {

                $data[$field][$row->field] = $row->field;
            }

            if (isset($args[$k])) {

                if (strpos($args[$k], '/') !== false) {
                    $arrWhere[$field] = explode('/', $args[$k]);
                } else {
                    $arrWhere[$field] = $args[$k];
                }
            }
        }

        return $data;
    }

    public function consultar_cep()
    {
        $cep = $this->input->post('cep');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://viacep.com.br/ws/{$cep}/json/unicode/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resultado = json_decode(curl_exec($ch));
        curl_close($ch);

        $data = array();
        if (!isset($resultado->erro) && isset($resultado->cep)) {
            $this->db->select('cod_uf');
            $estado = $this->db->get_where('estados', array('uf' => $resultado->uf))->row();

            $sql = "SELECT a.cod_mun,
                           a.municipio 
                    FROM municipios a 
                    INNER JOIN estados b ON 
                               b.cod_uf = a.cod_uf 
                    WHERE a.cod_uf = {$estado->cod_uf}";
            $rows = $this->db->query($sql)->result();
            $options = array('' => 'selecione ...');
            foreach ($rows as $row) {
                $options[$row->cod_mun] = $row->municipio;
            }

            $data = array(
                'cep' => $resultado->cep,
                'logradouro' => $resultado->logradouro,
                'complemento' => $resultado->complemento,
                'bairro' => $resultado->bairro,
                'estado' => $estado->cod_uf,
                'numero' => $resultado->unidade,
                'cidade' => form_dropdown('cidade', $options, $resultado->ibge, 'id="cidade" class="form-control filtro"')
            );
        } elseif (isset($resultado->erro)) {
            $data['erro'] = $resultado->erro;
        }

        echo json_encode($data);
    }

    public function ajax_cidades()
    {
        $estado = $this->input->post('estado');

        $this->db->order_by('municipio', 'asc');
        $rows = $this->db->get_where('municipios', array('cod_uf' => $estado))->result();
        $options = array('' => 'selecione ...');
        foreach ($rows as $row) {
            $options[$row->cod_mun] = $row->municipio;
        }

        $data['cidades'] = form_dropdown('cidade', $options, array(), 'id="cidade" class="form-control"');

        echo json_encode($data);
    }

//    protected function get_datatables_query($columns, $subquery)
//    {
//        $sql = 'SELECT';
//        
//        if ($post['search']['value']) {
//            foreach ($columns as $key => $column) {
//                if ($key > 0) {
//                    $sql .= " OR
//                         {$column} LIKE '%{$post['search']['value']}%'";
//                } elseif ($key == 1) {
//                    $sql .= " 
//                        WHERE {$column} LIKE '%{$post['search']['value']}%'";
//                }
//            }
//        }
//        $recordsFiltered = $this->db->query($sql)->num_rows();
//
//        if (isset($post['order'])) {
//            $orderBy = array();
//            foreach ($post['order'] as $order) {
//                $orderBy[] = $columns[$order['column']] . ' ' . $order['dir'];
//            }
//            $sql .= ' 
//                    ORDER BY ' . implode(', ', $orderBy);
//        }
//        $sql .= " 
//                LIMIT {$post['start']}, {$post['length']}";
//        $list = $this->db->query($sql)->result();
//    }


    protected function format($data = null)
    {
        if (is_array($data) or is_object($data)) {
            $data = json_encode($data);
        }
        echo $data;
        if (is_null($data)) {
            return null;
        }
        return '';
    }

    public function respond($data = null, int $status = null, string $message = '')
    {
        if ($data === null && $status === null) {
            $status = 404;

            // Create the output var here in case of $this->response([]);
            $output = null;
        } // If data is null but status provided, keep the output empty.
        elseif ($data === null && is_numeric($status)) {
            $output = null;
        } else {
            $status = empty($status) ? 200 : $status;
            $output = $data;
        }

        if ($status < 400) {
            http_response_code($status);
        }

        echo json_encode(is_null($output) ? ['status' => true] : $output);

        return true;
    }

    public function respondCreated($data = null, string $message = '')
    {
        http_response_code(201);
        echo json_encode(['status' => true]);
        return true;
    }

    public function respondUpdated($data = null, string $message = '')
    {
        echo json_encode(['status' => true]);
        return true;
    }

    public function respondDeleted($data = null, string $message = '')
    {
        echo json_encode(['status' => true]);
        return true;
    }

    public function respondNoContent(string $message = 'No Content')
    {
        http_response_code(204);
        echo json_encode(['status' => true]);
        return true;
    }

    public function fail($messages, int $status = 400, string $code = null, string $customMessage = '')
    {
//        http_response_code($status);
        if ($status != 200) {
            exit(json_encode(['erro' => $messages]));
        }
        return false;
    }

    public function failUnauthorized(string $description = 'Unauthorized', string $code = null, string $message = '')
    {
        return $this->fail($description, 401, $code, $message);
    }

    public function failForbidden(string $description = 'Forbidden', string $code = null, string $message = '')
    {
        return $this->fail($description, 403, $code, $message);
    }

    public function failNotFound(string $description = 'Not Found', string $code = null, string $message = '')
    {
        return $this->fail($description, 404, $code, $message);
    }

    public function failValidationError(string $description = 'Bad Request', string $code = null, string $message = '')
    {
        return $this->fail($description, 400, $code, $message);
    }

    public function failResourceExists(string $description = 'Conflict', string $code = null, string $message = '')
    {
        return $this->fail($description, 409, $code, $message);
    }

    public function failResourceGone(string $description = 'Gone', string $code = null, string $message = '')
    {
        return $this->fail($description, 410, $code, $message);
    }

    public function failTooManyRequests(string $description = 'Too Many Requests', string $code = null, string $message = '')
    {
        return $this->fail($description, 429, $code, $message);
    }

    public function failServerError(string $description = 'Internal Server Error', string $code = null, string $message = '')
    {
        return $this->fail($description, 500, $code, $message);
    }

}

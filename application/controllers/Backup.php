<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Backup extends MY_Controller
{
    protected array $backupTb = [];

    //--------------------------------------------------------------------

    public function __construct()
    {
        parent::__construct();
        if (!in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])) {
            redirect(site_url('home'));
        }
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->load->view('backup');
    }

    //--------------------------------------------------------------------

    public function ftp()
    {
        $arquivo = 'arquivos/backup/ftp/rhsuite_app_' . date('dmY_His') . '.zip';
        $uptime = exec('zip -r $arquivo ../app/');

        if (isset($arquivo) && file_exists($arquivo)) {
            // faz o teste se a variavel não esta vazia e se o arquivo realmente existe
            $tipo = '';
            switch (strtolower(substr(strrchr(basename($arquivo), '.'), 1))) {

                // verifica a extensão do arquivo para pegar o tipo
                case 'pdf':
                    $tipo = 'application/pdf';
                    break;
                case 'exe':
                    $tipo = 'application/octet-stream';
                    break;
                case 'zip':
                    $tipo = 'application/zip';
                    break;
                case 'doc':
                    $tipo = 'application/msword';
                    break;
                case 'xls':
                    $tipo = 'application/vnd.ms-excel';
                    break;
                case 'ppt':
                    $tipo = 'application/vnd.ms-powerpoint';
                    break;
                case 'gif':
                    $tipo = 'image/gif';
                    break;
                case 'png':
                    $tipo = 'image/png';
                    break;
                case 'jpg':
                    $tipo = 'image/jpg';
                    break;
                case 'mp3':
                    $tipo = 'audio/mpeg';
                    break;
                case 'php': // deixar vazio por segurança
                case 'htm': // deixar vazio por segurança
                case 'html': // deixar vazio por segurança
                    break;
            }
            header('Content-Type: ' . $tipo); // informa o tipo do arquivo ao navegador
            header('Content-Length: ' . filesize($arquivo)); // informa o tamanho do arquivo ao navegador
            header('Content-Disposition: attachment; filename=' . basename($arquivo));
            // informa ao navegador que é tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
            readfile($arquivo); // lê o arquivo
        }

        // aborta pós-ações
        return $uptime;
    }

    //--------------------------------------------------------------------

    public function mysql1()
    {
        $this->load->dbutil();

        $backup =& $this->dbutil->backup(['format' => 'txt']);

        $filename = $this->db->database . ' ' . date('Ymd_His') . '.sql';

        $this->load->helper('file');
        write_file('arquivos/backup/sql/' . $filename, $backup);

        $this->load->helper('download');
        force_download($filename, $backup);
    }

    //--------------------------------------------------------------------

    public function mysql()
    {
        $query = $this->db->query('SHOW TABLES');
        $tabelas = [];

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $obj = 'Tables_in_' . $this->db->database;
                $tabelas[] = $row->$obj;
            }
        }
        unset($tabelas[array_search('view_alocacao', $tabelas)]);
        unset($tabelas[array_search('view_alocacao2', $tabelas)]);
        unset($tabelas[array_search('view_alocacao_apontamento', $tabelas)]);

        $this->backupTb = [];

        foreach ($tabelas as $tabela) {

            $query = $this->db->query('SELECT * FROM ' . $tabela);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    # Apago todos os array númericos
                    if (is_array($row)) {
                        foreach (array_keys($row) as $key) {
                            if (gettype($key) == 'integer') {
                                unset($row[$key]);
                            }
                        }
                    }
                    $this->backupTb[$tabela][] = $row;
                }
            }
        }

        if ($tipo = $this->input->get('tipo')) {

            if ($tipo == 'json') {
                $this->mysql_json();
            } elseif ($tipo == 'sql') {
                $this->mysql_sql();
            }
        } else {
            exit();
        }
    }

    //--------------------------------------------------------------------

    public function mysql_json()
    {
        $dbase = null;

        $json = [
            [$dbase => $this->backupTb],
        ];

        header('Content-disposition: attachment; filename=rhsuite_' . date('dmY_His') . '.json');
        header('Content-Type:text/json');

        echo json_encode($json);
    }

    //--------------------------------------------------------------------

    public function mysql_sql(): bool
    {
        $dbhost = $this->db->hostname;
        $dbuser = $this->db->username;
        $dbpass = $this->db->password;
        $dbname = $this->db->database;
        $arquivo = $dbname . date('dmY_His') . '.sql';

        $backupFile = 'arquivos/backup/sql/' . $arquivo;

        # Comando SQL
        $command = "mysqldump --opt -h $dbhost -u $dbuser -p'$dbpass' " . "$dbname > $backupFile";
        exec($command);

        if (file_exists($backupFile) === false) {
            return false;
        }

        $this->load->helper('download');
        $data = file_get_contents($backupFile); // Read the file's contents
        force_download($arquivo, $data);

        # essa linha pode ser comentada caso queira fazer copia no servidor
        //unlink($backupFile); # destroi o arquivo temporário

        return true;
    }

    //--------------------------------------------------------------------

    public function importar_sql()
    {
        $sql = $this->input->post();
        $this->db->query($sql);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();

        $ftp = 'arquivos/backup/ftp/';
        $sql = 'arquivos/backup/sql/';

        $arrFtp = scandir($ftp);
        $arrSql = scandir($sql);

        $list = [];
        $recordsTotal = 0;
        $recordsFiltered = 0;

        if ($this->session->userdata('tipo') == 'administrador') {
            foreach ($arrFtp as $arquivo) {
                if (is_file($ftp . $arquivo)) {
                    $list[] = [
                        'data' => stat($ftp . $arquivo)['ctime'],
                        'nome' => $arquivo,
                        'tipo' => 'Diretório de arquivos',
                        'formato' => strstr($arquivo, '.'),
                        'protegido' => '<span class="text-muted glyphicon glyphicon-ok"></span>',
                    ];
                }
                $recordsTotal++;
            }
        }
        foreach ($arrSql as $arquivo) {
            if (is_file($sql . $arquivo)) {
                $list[] = [
                    'data' => stat($sql . $arquivo)['ctime'],
                    'nome' => $arquivo,
                    'tipo' => 'Banco de dados',
                    'formato' => strstr($arquivo, '.'),
                    'protegido' => '<span class="text-success glyphicon glyphicon-ok"></span>',
                ];
            }
            $recordsTotal++;
        }

        $tmp = [];
        $columns = ['data', 'nome', 'tipo', 'formato', 'protegido'];
        foreach ($list as $key => $value) {
            if (!empty($post['search']['value'])) {
                $search = strtolower($post['search']['value']);
                $lwData = date('d/m/Y H:i:s', $value['data']);
                $lwNome = strtolower($value['nome']);
                if (!(strstr($lwData, $search) or strstr($lwNome, $search))) {
                    unset($list[$key]);
                    continue;
                }
            }
            $tmp[] = $value[$columns[$post['order'][0]['column']]];
            $recordsFiltered++;
        }

        array_multisort($tmp, $post['order'][0]['dir'] === 'asc' ? SORT_ASC : ($post['order'][0]['dir'] === 'desc' ? SORT_DESC : SORT_REGULAR), $list);

        $data = [];
        foreach ($list as $arquivo) {
            if ($arquivo['tipo'] === 'Banco de dados') {
                $nomeArquivo = '<span class="text-info fa fa-database"></span> ' . $arquivo['nome'];
                $acoes = '<button class="btn btn-sm btn-primary" title="Baixar" onclick="baixarBackup(\'' . $arquivo['nome'] . '\')"><i class="glyphicon glyphicon-save"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="backupDelete(\'' . $arquivo['nome'] . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-success" title="Restaurar" onclick="restauraBackup(\'' . $arquivo['nome'] . '\')"><i class="glyphicon glyphicon-import"></i> Restaurar</button>';
            } else {
                $nomeArquivo = '<span class="text-warning fa fa-archive"></span> ' . $arquivo['nome'];
                $acoes = '<button class="btn btn-sm btn-primary" title="Baixar" onclick="baixarBackup(\'' . $arquivo['nome'] . '\')"><i class="glyphicon glyphicon-save"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="backupDelete(\'' . $arquivo['nome'] . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-success disabled" title="Restaurar"><i class="glyphicon glyphicon-import"></i> Restaurar</button>';
            }

            $data[] = [
                date('d/m/Y H:i:s', $arquivo['data']),
                $nomeArquivo,
                $arquivo['tipo'],
                $arquivo['formato'],
                $arquivo['protegido'],
                $acoes,
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $filename = $this->input->post('filename');
        $status = true;

        if (is_file('arquivos/backup/ftp/' . $filename)) {
            $filepath = 'arquivos/backup/ftp/' . $filename;
        } elseif (is_file('arquivos/backup/sql/' . $filename)) {
            $filepath = 'arquivos/backup/sql/' . $filename;
        } else {
            $filepath = '';
            $status = false;
        }

        if ($status) {
            $status = unlink($filepath);
        }

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function baixar()
    {
        $filename = $this->input->post('filename');
        $status = true;

        if (is_file('arquivos/backup/ftp/' . $filename)) {
            $filepath = 'arquivos/backup/ftp/' . $filename;
        } elseif (is_file('arquivos/backup/sql/' . $filename)) {
            $filepath = 'arquivos/backup/sql/' . $filename;
        } else {
            $filepath = '';
            $status = false;
        }
        if ($status) {
            $this->load->helper('download');
            $data = file_get_contents($filepath);
            force_download($filepath, $data);
        }
    }

    //--------------------------------------------------------------------

    public function restaurar()
    {
        $filename = $this->input->post('filename');
        if (empty($filename) and isset($_FILES['arquivo'])) {
            $filename = $_FILES['arquivo']['tmp_name'];
        }
        $status = false;

        if (is_file('arquivos/backup/ftp/' . $filename)) {
            $backupFile = 'arquivos/backup/ftp/' . $filename;
            exec('zip -r ' . $backupFile . ' ../app/');
        } elseif (is_file('arquivos/backup/sql/' . $filename)) {
            $backupFile = 'arquivos/backup/sql/' . $filename;

            $dbhost = $this->db->hostname;
            $dbuser = $this->db->username;
            $dbpass = $this->db->password;
            $dbname = $this->db->database;

            $command = "mysql -h $dbhost -u $dbuser -p'$dbpass' " . "$dbname < $backupFile";

            try {
                exec($command);
                $status = true;
            } catch (Exception $exc) {
                $status = $exc->getTraceAsString();
            }
        }
        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function cron_job()
    {
        $this->load->library('email');
        $this->email
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to('mhffortes@hotmail.com')
            ->subject('Cron job - teste')
            ->message('Testando cron job:' . date('d/m/Y H:i:s'))
            ->send();
    }
}

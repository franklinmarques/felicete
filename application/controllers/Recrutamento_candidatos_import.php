<?php

class Recrutamento_candidatos_import
{
    /*public function index()
    {
        $handle = fopen('arquivos/listagem_de_candidatos_sem_deficiencia_ame2.csv', "r");

        $label = [
            'nome' => 'Nome',
            'ddd' => 'DDD',
            'celular' => 'Celular',
            'email' => 'E-mail',
            'funcao' => 'Função',
        ];

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'deficiencia' => 0,
            'nivel_acesso' => 'C',
            'status' => 'A',
            'spa' => 1,
        ];

        $this->db->trans_start();

        $x = 0;
        while (($row = fgetcsv($handle, 1850, ";")) !== FALSE) {
            $x++;
            if ($x == 1) {
                if (count(array_filter($row)) == count($label)) {
                    $label = array_combine(array_keys($label), array_filter($row));
                }
                continue;
            }

            $row = array_pad($row, count($label), '');

            $nome = utf8_encode(trim($row[0]));
            $ddd = utf8_encode(trim(str_replace('_', '', $row[1])));
            if (strlen($ddd) > 0) {
                $ddd = '(' . $ddd . ')';
            }
            $celular = utf8_encode(trim($row[2]));
            $telefone = implode(' ', array_filter([$ddd, $celular]));

            if (strlen($nome) == 0 or strlen($telefone) == 0) {
                continue;
            }

            $email = utf8_encode(trim($row[3]));
            $emailExistente = $this->db->where('email', $email)->get('recrutamento_usuarios')->num_rows();
            if ($emailExistente > 0) {
                $email = 'old_1_' . $x . '_' . $email;
            }
            $funcao = utf8_encode(trim($row[4]));

            $data['nome'] = $nome;
            $data['telefone'] = $telefone;
            $data['email'] = strlen($email) > 0 ? $email : null;
            $data['profissao_cargo_funcao_1'] = strlen($funcao) > 0 ? $funcao : null;
            $data['token'] = uniqid(rand());


            $this->db->insert('recrutamento_usuarios', $data);
        }

        fclose($handle);

        $this->db->trans_complete();

        echo $this->db->trans_status() === true ? 'Deu certo' : 'Deu errado';
    }


    public function index2()
    {
        $handle = fopen('arquivos/candidatos_com_deficiencia_ame2.csv', "r");

        $label = [
            'nome' => 'Nome',
            'ddd' => 'DDD',
            'celular' => 'Celular',
            'email' => 'E-mail',
            'id_deficiencia' => 'id_deficiencia',
            'deficiencia' => 'Deficiência',
            'funcao' => 'Função',
        ];

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'nivel_acesso' => 'C',
            'status' => 'A',
            'spa' => 1,
        ];

        $deficiencias = $this->db->get('deficiencias')->result_array();
        $deficiencias = array_column($deficiencias, 'id', 'tipo');

        $this->db->trans_start();

        $x = 0;
        while (($row = fgetcsv($handle, 1850, ";")) !== FALSE) {
            $x++;
            if ($x == 1) {
                if (count(array_filter($row)) == count($label)) {
                    $label = array_combine(array_keys($label), array_filter($row));
                }
                continue;
            }

            $row = array_pad($row, count($label), '');

            $nome = utf8_encode(trim($row[0]));
            $ddd = utf8_encode(trim(str_replace('_', '', $row[1])));
            if (strlen($ddd) > 0) {
                $ddd = '(' . $ddd . ')';
            }
            $celular = utf8_encode(trim($row[2]));
            $telefone = implode(' ', array_filter([$ddd, $celular]));

            if (strlen($nome) == 0 or strlen($telefone) == 0) {
                continue;
            }

            $email = utf8_encode(trim($row[3]));
            $emailExistente = $this->db->where('email', $email)->get('recrutamento_usuarios')->num_rows();
            if ($emailExistente > 0) {
                $email = 'old_2_' . $x . '_' . $email;
            }
            $deficiencia = strlen(trim($row[4])) > 0 ? utf8_encode(trim($row[5])) : '';
            $funcao = utf8_encode(trim($row[6]));

            $data['nome'] = $nome;
            $data['telefone'] = $telefone;
            $data['email'] = strlen($email) > 0 ? $email : null;
            $data['deficiencia'] = $deficiencias[$deficiencia] ?? 0;
            $data['profissao_cargo_funcao_1'] = strlen($funcao) > 0 ? $funcao : null;
            $data['token'] = uniqid(rand());


            $this->db->insert('recrutamento_usuarios', $data);
        }

        fclose($handle);

        $this->db->trans_complete();

        echo $this->db->trans_status() === true ? 'Deu certo' : 'Deu errado';
    }*/
}

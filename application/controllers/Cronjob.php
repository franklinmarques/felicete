<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cronjob extends CI_Controller
{
    /**
     * Comando para o cron job
     *
     * /usr/local/bin/php /home1/abcbr304/public_html/index.php cronjob backup
     */
    public function backup()
    {
        $this->load->library('email');
        $this->email
            ->from('sistema@rhsuite.com.br', 'RhSuite')
            ->to('mhffortes@hotmail.com')
            ->cc('franklinmarques1@gmail.com')
            ->subject('Cron job - teste')
            ->message('Testando cron job: ' . date('d/m/Y H:i:s'))
            ->send();
    }
}
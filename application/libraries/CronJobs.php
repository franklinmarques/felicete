<?php


class CronJobs
{
    private int $statusAtivo = USUARIO_ATIVO;

    private array $statusAfastamento = [
        USUARIO_DESLIGADO,
        USUARIO_AFASTADO_MATERNIDADE,
        USUARIO_AFASTADO_APOSENTADORIA,
        USUARIO_AFASTADO_INSS,
        USUARIO_AFASTADO_ACIDENTE,
        USUARIO_AFASTADO_ATESTADO
    ];

    //--------------------------------------------------------------------

    public function index()
    {
        $this->atualizar_status();
    }

    //--------------------------------------------------------------------

    private function atualizar_status()
    {
        $this->db
            ->set('a.status', $this->statusAtivo)
            ->where_in('a.status', $this->statusAfastamento)
            ->where('b.data_retorno', date('Y-m-d'))
            ->update('usuarios a');
    }

}

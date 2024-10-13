<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    .jstree-defaulto {
        color: #31708f;
    }

    .jstree-warning {
        color: #f0ad4e;
    }
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-pencil-square-o"></i> Edição Rápida de Funcionário
                        - <?= $row->nome; ?>
                    </header>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist" style="font-size: small; font-weight: bolder;">
                            <li role="presentation" class="active">
                                <a href="#dados" aria-controls="dados" role="tab" data-toggle="tab">Cadastro</a>
                            </li>
                            <?php if ($row->depto == 'Icom') : ?>
                                <li role="presentation" class="disabled">
                                    <a href="#">Horários de Trabalho</a>
                                </li>
                            <?php else: ?>
                                <li role="presentation">
                                    <a href="#horarios" aria-controls="horarios" role="tab" data-toggle="tab">Horários
                                        de Trabalho</a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="dados">
                                <?= form_open('apontamentos_colaboradores/salvar/' . $row->id, 'data-aviso="alert" class="form-horizontal ajax-upload"'); ?>
                                <div class="text-right">
                                    <br>
                                    <button type="submit" name="submit" class="btn btn-success"><i
                                                class="fa fa-save"></i> Salvar
                                    </button>
                                    <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 col-lg-2 control-label">Logo</label>
                                    <div class="col-sm-9 col-lg-10 controls">
                                        <div class="fileinput fileinput-new" data-provides="fileinput">

                                            <div class="fileinput-new thumbnail" style="width: auto; height: 150px;">
                                                <?php
                                                $nome_foto = $row->foto;
                                                $logo = base_url('imagens/usuarios/' . $nome_foto);

                                                if (!$logo) {
                                                    $nome_foto = 'Sem imagem';
                                                    $logo = "https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem";
                                                }
                                                ?>
                                                <img src="<?= $logo; ?>" alt="<?= $row->nome; ?>">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail"
                                                 style="width: auto; height: 150px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Área</label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <?= form_dropdown('area', $area, $row->area, 'class="combobox form-control"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Setor</label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <?= form_dropdown('setor', $setor, $row->setor, 'class="combobox form-control"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Contrato</label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <?= form_dropdown('contrato', $contrato, $row->contrato, 'class="combobox form-control"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Data de admissão</label>
                                        <div class="col-sm-3 col-lg-2 controls">
                                            <input type="text" name="data_admissao" id="data_admissao"
                                                   placeholder="dd/mm/aaaa" value="<?= $row->data_admissao; ?>"
                                                   class="form-control text-center"/>
                                        </div>
                                        <label class="col-sm-3 col-lg-2 control-label">Data de demissão</label>
                                        <div class="col-sm-3 col-lg-2 controls">
                                            <input type="text" name="data_demissao" id="data_demissao"
                                                   placeholder="dd/mm/aaaa" value="<?= $row->data_demissao; ?>"
                                                   class="form-control text-center"/>
                                        </div>
                                        <label class="col-sm-2 col-lg-1 control-label">Status</label>
                                        <div class="col-sm-3 col-lg-3 controls">
                                            <?= form_dropdown('status', $status, $row->status, 'class="form-control"'); ?>
                                        </div>
                                    </div>
                                    <!--<div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Saldo dos apontamentos
                                    realizados</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input name="saldo_apontamentos" id="saldo_apontamentos"
                                           class="hora form-control text-center"
                                           value="<? /*= $row->saldo_apontamentos */ ?>" placeholder="hhh:mm"
                                           autocomplete="off"
                                           type="text">
                                </div>
                            </div>-->
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Banco de horas</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <input name="banco_horas_icom" id="banco_horas_icom"
                                                   class="hora form-control text-center"
                                                   value="<?= $row->banco_horas_icom ?>" placeholder="hhh:mm"
                                                   autocomplete="off"
                                                   type="text">
                                        </div>
                                        <label class="col-sm-3 col-lg-2 control-label">Nome banco</label>
                                        <div class="col-sm-5 col-lg-4 controls">
                                            <input type="text" name="nome_banco" placeholder="Nome do banco"
                                                   value="<?= $row->nome_banco; ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Agência</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <input type="text" name="agencia_bancaria"
                                                   placeholder="Agência bancária"
                                                   value="<?= $row->agencia_bancaria; ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-sm-3 col-lg-2 control-label">E-mail<span
                                                    class="text-danger">*</span></label>
                                        <div class="col-sm-5 col-lg-4 controls">
                                            <input type="text" name="email" placeholder="E-mail"
                                                   value="<?= $row->email; ?>" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Conta</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <input type="text" name="conta_bancaria"
                                                   placeholder="Conta bancária"
                                                   value="<?= $row->conta_bancaria; ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-sm-3 col-lg-2 control-label">Senha</label>
                                        <div class="col-sm-5 col-lg-4 controls">
                                            <input type="password" name="senha" placeholder="Senha" value=""
                                                   class="form-control" autocomplete="new-password"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">Tipo conta</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <?= form_dropdown('tipo_conta_bancaria', $tipo_conta_bancaria, $row->tipo_conta_bancaria, 'class="form-control"'); ?>
                                        </div>
                                        <label class="col-sm-3 col-lg-2 control-label">Confirmar Senha</label>
                                        <div class="col-sm-5 col-lg-4 controls">
                                            <input type="password" name="confirmar_senha"
                                                   placeholder="Confirmar Senha" value=""
                                                   class="form-control" autocomplete="new-password"/>
                                        </div>
                                    </div>
                                    <div id="box-progresso" style="display: none;">
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">&nbsp;</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <div id="progresso" class="progress progress-mini pbar">
                                                    <div class="progress-bar progress-bar-success ui-progressbar-value"
                                                         style="width:0%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2">
                                            <button type="submit" name="submit" class="btn btn-success"><i
                                                        class="fa fa-save"></i> Salvar
                                            </button>
                                        </div>
                                    </div>
                                    <?= form_close(); ?>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="horarios">

                                <?= form_open('funcionario/salvar_horarios_trabalho/' . $row->id, 'id="form_horarios" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>

                                <div class="row">
                                    <br>
                                    <div class="col-xs-2">
                                        <h4>Turnos</h4>
                                    </div>
                                    <div class="col-xs-4">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_manha" name="turno[1]"
                                                   value="1" <?= $horarioTrabalho['1']->turno == '1' ? 'checked' : '' ?>>
                                            Manhã
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_tarde" name="turno[2]"
                                                   value="2" <?= $horarioTrabalho['2']->turno == '2' ? 'checked' : '' ?>>
                                            Tarde
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_noite" name="turno[3]"
                                                   value="3" <?= $horarioTrabalho['3']->turno == '3' ? 'checked' : '' ?>>
                                            Noite
                                        </label>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                        <br>
                                        <br>
                                    </div>
                                </div>
                                <h4>Manhã</h4>
                                <div id="campos_turno_manha">
                                    <input type="hidden" name="id[1]" value="<?= $horarioTrabalho['1']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 1</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[1]"
                                                       value="1" <?= $horarioTrabalho['1']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 1</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 1</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_1" name="sem_intervalo[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h4>Tarde</h4>
                                <div id="campos_turno_tarde">
                                    <input type="hidden" name="id[2]" value="<?= $horarioTrabalho['2']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 2</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[2]"
                                                       value="1" <?= $horarioTrabalho['2']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 2</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 2</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_2" name="sem_intervalo[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h4>Noite</h4>
                                <div id="campos_turno_noite">
                                    <input type="hidden" name="id[3]" value="<?= $horarioTrabalho['3']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 3</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[3]"
                                                       value="1" <?= $horarioTrabalho['3']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 3</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 3</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_3" name="sem_intervalo[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-xs-10 col-xs-offset-2">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Salvar
                                        </button>
                                    </div>
                                </div>
                                <?= form_close(); ?>

                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->
    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-combobox/css/bootstrap-combobox.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Edição Rápida de Funcionário - <?= $row->nome; ?>';
    });
</script>

<script src="<?= base_url("assets/js/bootstrap-combobox/js/bootstrap-combobox.js"); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    $('.tags').tagsInput({width: 'auto', defaultText: 'Telefone', placeholderColor: '#999', delimiter: '/'});
    $('#data_admissao, #data_demissao').mask('00/00/0000');
    $('.hora').mask('Z#00:00', {
        translation: {
            'Z': {pattern: /-/, optional: true},
            '#': {pattern: /\d/, optional: true}
        },
        reverse: true
    });

    $(document).ready(function () {
        $('.combobox').combobox();

        const hash_acesso = <?= $row->hash_acesso ?>;
        $.each(hash_acesso, function (i, item) {
            $.each(item, function (a, value) {
                $('input[name="hash_acesso[' + i + '][]"][value="' + value + '"]').trigger('click');
            });
        });
    });

    $('#tree input[type="checkbox"]').change(function (e) {

        var checked = $(this).prop("checked"),
            container = $(this).parent(),
            siblings = container.siblings();

        container.find('input[type="checkbox"]').prop({
            indeterminate: false,
            checked: checked
        });

        function checkSiblings(el) {

            var parent = el.parent().parent(),
                all = true;

            el.siblings().each(function () {
                return all = ($(this).children('input[type="checkbox"]').prop("checked") === checked);
            });

            if (all && checked) {

                parent.children('input[type="checkbox"]').prop({
                    indeterminate: false,
                    checked: checked
                });

                checkSiblings(parent);

            } else if (all && !checked) {

                parent.children('input[type="checkbox"]').prop("checked", checked);
                parent.children('input[type="checkbox"]').prop("indeterminate", (parent.find('input[type="checkbox"]:checked').length > 0));
                checkSiblings(parent);

            } else {

                el.parents("li").children('input[type="checkbox"]').prop({
                    indeterminate: true,
                    checked: false
                });

            }

        }

        checkSiblings(container);
    });

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>

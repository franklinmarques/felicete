<?php
$uri1 = $this->uri->rsegment(1);
$uri2 = $this->uri->rsegment(2);
$toggleMenu = ($uri1 == 'consolidacoes_swot' or $uri2 === 'acessarcurso') ? 'hide-left-bar' : '';
$hash_acesso = $this->session->userdata('hash_acesso');

$this->db->select('depto, nivel_acesso');
$this->db->where('id', $this->session->userdata('id'));
$usuariox = $this->db->get('usuarios')->row();
?>

<?php if ($toggleMenu): ?>
    <style>
        @media only screen and (max-width: 479px) {
            .hide-left-bar {
                margin-left: -240px !important;
            }
        }
    </style>
<?php endif; ?>

<!--sidebar start-->
<aside>
    <div id="sidebar" class="nav-collapse <?= $toggleMenu ?>">

        <!-- sidebar menu start-->

        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <li>
                    <a href="<?= site_url('home'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'home')) ? 'active' : ''); ?>">
                        <i class="fa fa-home"></i>
                        <span>Início</span>
                    </a>
                </li>

<!--                --><?php //if (isset($hash_acesso['GFE'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"<?php echo(in_array($this->uri->rsegment(1), array('icom/sessoes_libras')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Administrativa</span>
                        </a>
                        <ul class="sub">
<!--                            --><?php //if (isset($hash_acesso['GFE']) and in_array('131', $hash_acesso['GFE'])): ?>
                                <li<?php echo($this->uri->uri_string(1) === 'sessoes_libras' ? ' class="active"' : ''); ?>>
                                    <a href="<?= site_url('icom/sessoes_libras'); ?>">Gerenciar eventos</a>
                                </li>
<!--                            --><?php //endif; ?>
<!--                            --><?php //if (isset($hash_acesso['GFE']) and in_array('132', $hash_acesso['GFE'])): ?>
                                <li>
                                    <a href="<?= site_url('icom/produtos'); ?>">Gerenciar produtos</a>
                                </li>
<!--                            --><?php //endif; ?>
<!--                            --><?php //if (isset($hash_acesso['GFE']) and in_array('133', $hash_acesso['GFE'])): ?>
                                <li>
                                    <a href="<?= site_url('icom/clientes'); ?>">Gerenciar pacientes</a>
                                </li>
<!--                            --><?php //endif; ?>
                        </ul>
                    </li>

<!--                --><?php //endif; ?>

                <?php if (isset($hash_acesso['PD'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);">
                            <i class="fa fa-calendar"></i>
                            <span>Gestão Processos/Atividades</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?= site_url('atividades_scheduler'); ?>">
                                    <span>Scheduler - Atividades</span>
                                </a>
                            </li>
                            <!--<li>
                                <a href="<?php /*= site_url('atividades_workflow'); */ ?>">
                                    <span>Cadastrar Workflow</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('atividades_workflow_boards'); */ ?>">
                                    <span>Gerenciar Workflow</span>
                                </a>
                            </li>-->
                            <li>
                                <a href="<?= site_url('atividades'); ?>">
                                    <span>Gerenciar Processos</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="sub-menu">
                    <a href="javascript:void(0);"
                        <?= (in_array($this->uri->rsegment(2), array('estruturas', 'cargo_funcao')) ? ' class="active"' : ''); ?>>
                        <i class="fa fa-industry"> </i>
                        <span>Estrutura Organizacional</span>
                    </a>
                    <ul class="sub">
                        <li class="<?php echo(in_array($this->uri->rsegment(2), array('estruturas')) ? 'active' : ''); ?>">
                            <a href="<?= site_url('estruturas'); ?>">Gerenciar Estruturas</a>
                        </li>
                        <li class="<?php echo(in_array($this->uri->rsegment(2), array('cargo_funcao')) ? 'active' : ''); ?>">
                            <a href="<?= site_url('cargo_funcao'); ?>">Gerenciar Cargos/Funções</a>
                        </li>
                    </ul>
                </li>

                <?php if (isset($hash_acesso['JD'])): ?>
                    <li>
                        <a href="<?= site_url('job_descriptor'); ?>"<?php echo($this->uri->rsegment(2) == 'job_descriptor' ? 'class="active"' : ''); ?>>
                            <i class="glyphicon glyphicon-briefcase"> </i>
                            <span>Job Descriptor</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['GP'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('home', 'funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'novofuncionario', 'editarfuncionario')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-users"></i>
                            <span>Gestão de Pessoas</span>
                        </a>
                        <ul class="sub">
                            <li class="<?= (in_array($this->uri->rsegment(2), array('novofuncionario')) ? 'active' : ''); ?>">
                                <a href="<?= site_url('funcionario/novo'); ?>">Adicionar colaborador (CLT/PJ)</a>
                            </li>
                            <li class="<?= (in_array($this->uri->rsegment(2), array('funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'editarfuncionario')) ? 'active' : ''); ?>">
                                <a href="<?= site_url('home/funcionarios1'); ?>">Gerenciar colaboradores
                                    (CLT/PJ)</a>
                            </li>
                            <li class="<?= (in_array($this->uri->rsegment(1), array('importacao_funcionarios')) ? 'active' : ''); ?>">
                                <a href="<?= site_url('importacao_funcionarios'); ?>">Importar
                                    colaboradores (CLT)</a>
                            </li>
                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);">
                                <a href="<?= site_url('gestao_de_pessoal'); ?>">Relatórios de Gestão GP</a>
                            </li>

                            <li>
                                <a href="<?= site_url('exames_periodicos'); ?>">Relatório de Exames
                                    Periódicos</a>
                            </li>
                            <li>
                                <a href="<?= site_url('usuario_afastamentos'); ?>">Relatório de Afastamentos</a>
                            </li>
                            <li>
                                <a href="<?= site_url('usuario_admissoes'); ?>">Relatório de Admissões</a>
                            </li>
                            <li>
                                <a href="<?= site_url('usuario_demissoes'); ?>">Relatório de Demissões</a>
                            </li>
                            <li>
                                <a href="<?= site_url('usuario_documentos'); ?>">Relatório de Documentos</a>
                            </li>
                            <li>
                                <a href="<?= site_url('funcionario/aniversariantes'); ?>">Lista de
                                    Aniversariantes</a>
                            </li>
                            <li <?= (in_array($this->uri->rsegment(2), array('status')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('ead/funcionarios'); ?>">Gerenciar alocação
                                    treinamentos</a>
                            </li>
                            <li><a href="<?= site_url('avaliacaoexp_avaliados/status/2'); ?>">Status Avaliações
                                    Experiência</a></li>
                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                        href="<?= site_url('avaliacaoexp_avaliados/status/1'); ?>">Status
                                    Avaliações
                                    Periódicas</a></li>

                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                        href="<?= site_url('home/funcionarios'); ?>">PDIs - Planos Desenv.
                                    Individuais</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['PS'])): ?>
                    <?php
                    if (in_array($usuariox->nivel_acesso, array(0, 1, 4, 7, 8, 9)) or $usuariox->depto == 'Gestão de Pessoas'): ?>
                        <li class="sub-menu">
                            <a href="javascript:;">
                                <i class="fa fa-user-plus"></i>
                                <span>Gestão Processos Seletivos</span>
                            </a>
                            <ul class="sub">
                                <li><a href="<?= site_url('recrutamento_modelos'); ?>">Modelos de Testes
                                        Online</a>
                                </li>
                                <li><a href="<?= site_url('requisicao_pessoal_emails'); ?>">E-mails - De
                                        Apoio</a>
                                </li>
                                <li><a href="<?= site_url('recrutamento_candidatos'); ?>">Banco de Candidatos</a>
                                <li><a href="<?= site_url('gestao_vagas'); ?>">Gerenciar Vagas Publicadas</a>
                                </li>
                                <li><a href="<?= site_url('vagas'); ?>" target="_blank">Visualizar Vagas
                                        Publicadas</a></li>
                                <li><a href="<?= site_url('requisicao_pessoal_fontes'); ?>">Gerenciar
                                        fontes/aprovadores</a>
                                </li>
                                <li><a href="<?= site_url('requisicao_pessoal_candidatos'); ?>">Relatório de
                                        Gestão</a>
                                </li>
                                <li><a href="<?= site_url('requisicao_pessoal_estagios'); ?>">Texto e-mails
                                        apoio</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <li>
                    <a href="<?= site_url('requisicao_pessoal'); ?>"<?php echo($this->uri->rsegment(2) == 'requisicaoPessoal' ? 'class="active"' : ''); ?>>
                        <i class="glyphicon glyphicon-briefcase"> </i>
                        <span>Requisições de Pessoal</span>
                    </a>
                </li>

                <?php if (isset($hash_acesso['FE'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"
                            <?= (in_array($this->uri->rsegment(2), array('faltas_atrasos')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-sticky-note-o"></i>
                            <span>Gestão Frequências/Eventos</span>
                        </a>
                        <ul class="sub">
                            <li <?= (in_array($this->uri->rsegment(2), array('apontamentos')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('apontamentos'); ?>">Apontamentos de Eventos</a></li>
                            <li><a href="<?= site_url('geolocalizacao'); ?>">Geolocalização</a>
                            </li>
                            <!--<li <? /*= (in_array($this->uri->rsegment(2), array('faltas_atrasos')) ? ' class="active"' : ''); */ ?>>
							<a href="<?php /*echo site_url('faltas_atrasos'); */ ?>">Apontamento Manual</a></li>
						<li <? /*= (in_array($this->uri->rsegment(2), array('controle_frequencias')) ? ' class="active"' : ''); */ ?>>
							<a href="<?php /*echo site_url('controle_frequencias'); */ ?>">Apontamento Web</a></li>-->
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['PC'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"
                            <?= (in_array($this->uri->rsegment(2), array('cursos', 'paginascurso', 'novapaginacurso', 'editarpaginacurso', 'novocurso', 'editarcurso')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-graduation-cap"></i>
                            <span>Programas de Capacitação</span>
                        </a>
                        <ul class="sub">
                            <li <?= (in_array($this->uri->rsegment(2), array('novocurso')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('ead/cursos/novo'); ?>">Adicionar treinamento</a></li>
                            <li <?= (in_array($this->uri->rsegment(2), array('cursos', 'paginascurso', 'novapaginacurso', 'editarpaginacurso', 'editarcurso')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('ead/cursos'); ?>">Gerenciar treinamentos</a></li>
                            <li <?= (in_array($this->uri->rsegment(2), array('cursos_usuarios', 'cursos_usuarios/novo', 'cursos_usuarios/editar')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('ead/clientes'); ?>">Gerenciar Treinamentos Clientes</a>
                            </li>
                            <li <?= (in_array($this->uri->rsegment(2), array('pilulas_conhecimento')) ? ' class="active"' : ''); ?>>
                                <a href="<?= site_url('ead/pilulas_conhecimento/'); ?>">Gerenciar Pílulas
                                    Conhecimento</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['DO'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"
                            <?= (in_array($this->uri->rsegment(1), array('documentos')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-files-o"></i>
                            <span>Gestão de Documentos</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="javascript: void(0);"
                                    <?= (in_array($this->uri->rsegment(1), array('documentos')) && in_array($this->uri->rsegment(2), array('organizacao')) ? ' class="active"' : ''); ?>>
                                    <i class="fa fa-institution"></i>
                                    Docs. corporativos
                                </a>
                                <ul class="menu">
                                    <li>
                                        <a href="<?= site_url('documentos/organizacao'); ?>"
                                            <?= (in_array($this->uri->rsegment(1), array('documentos')) && in_array($this->uri->rsegment(2), array('organizacao')) && in_array($this->uri->rsegment(3), array('novo', '')) ? ' class="active"' : ''); ?>>
                                            Adicionar documentos
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= site_url('documentos/organizacao/gerenciar'); ?>"
                                            <?= (in_array($this->uri->rsegment(1), array('documentos')) && in_array($this->uri->rsegment(2), array('organizacao')) && in_array($this->uri->rsegment(3), array('gerenciar')) ? ' class="active"' : ''); ?>>
                                            Gerenciar documentos
                                        </a>
                                    </li>
                                    <li class="divider"></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['AS'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:void(0);"
                            <?= (in_array($this->uri->rsegment(2), array('home', 'funcionarios', 'cursosfuncionario', 'novocursofuncionario', 'novofuncionario', 'editarfuncionario')) ? ' class="active"' : ''); ?>>
                            <i class="glyphicons glyphicons-charts"> </i>
                            <span>Ferramentas de Assessment</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?= site_url('pesquisa_modelos'); ?>">Modelos de Pesquisa/Assessment</a>
                            </li>
                            <li>
                                <a href="<?= site_url('pesquisa/eneagrama'); ?>">Personalidade - Eneagrama</a>
                            </li>
                            <li>
                                <a href="<?= site_url('pesquisa/jung'); ?>">Personalidade - Jung</a>
                            </li>
                            <li>
                                <a href="<?= site_url('pesquisa/lifo'); ?>">Personalidade - Estilos LIFO</a>
                            </li>
                            <!-- <li>
								<a href="<?php // echo site_url('home/manutencao'); ?>">Potencial - NineBox</a>
							</li> -->
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['DE'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="glyphicons glyphicons-stats"> </i>
                            <span>Gestão de Desempenho</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?= site_url('competencias/cargos'); ?>">Mapeamento de Competências</a>
                            </li>
                            <li style="border-bottom: solid 1px rgba(255,255,255,0.2);"><a
                                        href="<?= site_url('competencias/avaliacao'); ?>">Avaliações por
                                    Competências</a></li>
                            <li><a href="<?= site_url('avaliacaoexp_modelos'); ?>">Modelos de Avaliações</a></li>
                            <li><a href="<?= site_url('home/funcionarios'); ?>">Avaliações Período
                                    Experiência</a></li>
                            <li><a href="<?= site_url('avaliacaoexp'); ?>">Avaliações Periódicas Desempenho</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['PE'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;"
                            <?= (in_array($this->uri->rsegment(1), array('pesquisa', 'pesquisa_modelos')) ? ' class="active"' : ''); ?>>
                            <i class="fa fa-list-ol"></i>
                            <span>Gestão de Pesquisas</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?= site_url('pesquisa/clima'); ?>">Pesquisa de Clima Organizacional</a>
                            </li>
                            <li>
                                <a href="<?= site_url('pesquisa/perfil'); ?>">Pesquisa de Perfil Profissional</a>
                            </li>
                            <li>
                                <a href="<?= site_url('pesquisa_modelos'); ?>">Modelos de Pesquisa/Assessment</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['FA'])): ?>
                    <!--<li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Facilities</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?php /*= site_url('facilities/empresas'); */ ?>">Itens de
                                    Vistoria/Manutenção</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('facilities/estruturas'); */ ?>">Cadastro Estrutural</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('facilities/modelos'); */ ?>">Modelos de
                                    Vistorias/Manutenções</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('facilities/vistorias'); */ ?>">Gerenciar Vistorias</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('facilities/manutencoes'); */ ?>">Gerenciar Manutenções</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('facilities/contas_mensais'); */ ?>">Contas Mensais
                                    Facilities</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('compras/fornecedores_prestadores'); */ ?>">Gerenciar
                                    fornecedores</a>
                            </li>
                        </ul>
                    </li>-->
                <?php endif; ?>

                <?php if (isset($hash_acesso['OR'])): ?>
                    <li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão de Compras</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?= site_url('compras/fornecedores_prestadores'); ?>">Gerenciar
                                    fornecedores</a>
                            </li>
                            <li>
                                <a href="<?= site_url('compras/orcamentos_entregas'); ?>">Gerenciar
                                    orçamentos/entregas</a>
                            </li>
                            <li>
                                <a href="<?= site_url('compras/requisicoes_orcamentos'); ?>">Requisições
                                    compras/orçamentos</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['OS'])): ?>
                    <li>
                        <a href="<?= site_url('facilities/ordens_servico'); ?>">
                            <i class="fa fa-sticky-note-o"></i>
                            <span>Gestão de Ordens de Serviço</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (isset($hash_acesso['GC']) or in_array($usuariox->nivel_acesso, [0, 7, 8, 9, 10, 18, 19])): ?>
                    <!--<li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-institution"></i>
                            <span>Gestão Comercial</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?php /*= site_url('icom/produtos'); */ ?>">Gerenciar produtos</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('icom/clientes'); */ ?>">Gerenciar clientes</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('icom/propostas'); */ ?>">Gerenciar propostas</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('icom/contratos'); */ ?>">Gerenciar contratos</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('icom/modelos_propostas'); */ ?>">Modelos de propostas</a>
                            </li>
                        </ul>
                    </li>-->
                <?php endif; ?>

                <?php if (isset($hash_acesso['RG'])): ?>
                    <!--<li>
                        <a href="<?php /*= site_url('relatorios_gestao'); */ ?>">
                            <i class="glyphicons glyphicons-list"> </i>
                            <span>Relatórios de Gestão</span>
                        </a>
                    </li>-->
                <?php endif; ?>

                <?php if (isset($hash_acesso['PJ'])): ?>
                    <!--<li>
                        <a href="<?php /*= site_url('pj/colaboradores'); */ ?>">
                            <i class="fa fa-user-plus"> </i>
                            <span>Gestão de PJs</span>
                        </a>
                    </li>-->
                <?php endif; ?>

                <?php if (in_array($this->uri->rsegment(2), array('acessarcurso'))): ?>
                    <!--<li class="sub-menu" id="menu-curso">
                        <a href="javascript:;"
                            <?php /*= (in_array($this->uri->rsegment(2), array('acessarcurso')) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-book"></i>
                            <span><?php /*= $curso->curso; */ ?></span>
                        </a>
                        <ul class="sub">
                            <?php /*foreach ($paginas->result() as $p => $rowpagina): */ ?>
                                <li <?php /*= (in_array($p, array($this->uri->rsegment(4))) ? ' class="active"' : ''); */ ?>>
                                    <a target="_blank"
                                       href="<?php /*= site_url('home/acessarcurso/' . $this->uri->rsegment(3) . '/' . $p); */ ?>">
                                        <?php /*= $rowpagina->titulo; */ ?>
                                    </a>
                                </li>
                            <?php /*endforeach; */ ?>
                        </ul>
                    </li>-->
                <?php endif; ?>

                <?php if (isset($hash_acesso['DM']) or in_array($usuariox->nivel_acesso, [0, 7, 8, 9, 10, 18, 19])): ?>
                    <!--<li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-truck"></i>
                            <span>Gestão de Processos</span>
                        </a>
                        <ul class="sub">
                            <li>
                                <a href="<?php /*= site_url('dimensionamento/estruturas'); */ ?>">Estrutura X
                                    Processos</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('dimensionamento/equipes'); */ ?>" target="_blank">Gerenciar
                                    Equipes</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('dimensionamento/crono_analises'); */ ?>">Crono Análises</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('dimensionamento/plano_trabalho'); */ ?>">Plano de
                                    trabalho</a>
                            </li>
                            <li>
                                <a href="<?php /*echo site_url('dimensionamento/demo/supervisorio'); */ ?>">Demo
                                    Supervisório</a>
                            </li>
                            <li>
                                <a href="<?php /*echo site_url('dimensionamento/demo/vista_geral'); */ ?>">Demo
                                    Vista Geral</a>
                            </li>
                        </ul>
                    </li>-->
                <?php endif; ?>

                <?php if ($this->session->userdata('empresa') == 78): ?>
                    <!-- <li class="sub-menu">
                        <a href="javascript:;"<?php //echo((strstr($this->uri->uri_string(), '/', true) === 'st' or $this->uri->uri_string() === 'requisicao_pessoal/st') ? ' class="active"' : ''); ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional ST</span>
                        </a>
                        <ul class="sub">
                            <li<?php //echo(strstr($this->uri->uri_string(), '/', true) === 'st' ? ' class="active"' : ''); ?>>
                                <a href="<?php //echo site_url('st/apontamento'); ?>">Gerenciar apontamentos</a>
                            </li<?php //echo($this->uri->uri_string() === 'requisicao_pessoal/st' ? ' class="active"' : ''); ?>>
                            <li><a href="<?php //echo site_url('requisicao_pessoal/st'); ?>">Requisição de pessoal</a>
                            </li>
                        </ul>
                    </li> -->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo((strstr($this->uri->uri_string(), '/', true) === 'cd' or $this->uri->uri_string() === 'requisicao_pessoal/cd') ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional CD</span>
                        </a>
                        <ul class="sub">
                            <li<?php /*echo(strstr($this->uri->uri_string(), '/', true) === 'cd' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('cd/apontamento'); */ ?>">Gerenciar apontamentos</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'requisicao_pessoal/cd' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('requisicao_pessoal/cd'); */ ?>">Requisição de pessoal</a>
                            </li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo((strstr($this->uri->uri_string(), '/', true) === 'ei' or $this->uri->uri_string() === 'requisicao_pessoal/ei') ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional EI</span>
                        </a>
                        <ul class="sub">
                            <li<?php /*echo(strstr($this->uri->uri_string(), '/', true) === 'ei' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('ei/apontamento'); */ ?>">Gerenciar apontamentos</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'requisicao_pessoal/ei' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('requisicao_pessoal/ei'); */ ?>">Requisição de pessoal</a>
                            </li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(strstr($this->uri->uri_string(), '/', true) === 'papd' ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-hospital-o"></i>
                            <span>Gestão Operacional PAPD</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?php /*= site_url('papd/pacientes'); */ ?>">Gerenciar Pacientes</a></li>
                            <li><a href="<?php /*= site_url('papd/atividades_deficiencias'); */ ?>">Gerenciar
                                    Atividades/Deficiências</a></li>
                            <li><a href="<?php /*= site_url('papd/relatorios/medicao_mensal'); */ ?>">Relatório de
                                    medição
                                    (individual)</a>
                            <li><a href="<?php /*= site_url('papd/relatorios/medicao_consolidada'); */ ?>">Relatório
                                    de
                                    medição
                                    (equipe)</a>
                            </li>
                            <li><a href="<?php /*= site_url('papd/relatorios/medicao_anual'); */ ?>">Relatório de
                                    medição
                                    (consolidado)</a>
                            </li>
                            <li><a href="<?php /*= site_url('requisicao_pessoal/papd'); */ ?>">Gerenciar Requisição de
                                    Pessoal</a></li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(strstr($this->uri->uri_string(), '/', true) === 'cdh' ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional CDH</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Gerenciar apontamentos</a></li>
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Requisição de pessoal</a></li>
                        </ul>
                    </li>-->


                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo((strstr($this->uri->uri_string(), '/', true) === 'icom' or $this->uri->uri_string() === 'requisicao_pessoal/icom') ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional ICOM</span>
                        </a>
                        <ul class="sub">
                            <li<?php /*echo(strstr($this->uri->uri_string(), '/', true) === 'icom' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/apontamento'); */ ?>">Gerenciar apontamentos</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'requisicao_pessoal/icom' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('requisicao_pessoal/icom'); */ ?>">Requisição de pessoal</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/recursos_apoio_sp' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/recursos_apoio_sp'); */ ?>">Portal ICOM SP</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/recursos_apoio_op' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/recursos_apoio_op'); */ ?>">Portal ICOM OP</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/dimensoes_avaliacao' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/dimensoes_avaliacao'); */ ?>">Config. Pesos</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/parametros_comportamentais' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/parametros_comportamentais'); */ ?>">Config. Parâmetros
                                    Comportamentais</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/parametros_qualidade' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/parametros_qualidade'); */ ?>">Config. Parâmetros de
                                    Qualidade</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/parametros_infraestrutura' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/parametros_infraestrutura'); */ ?>">Config. Parâmetros de
                                    Infraestrutura</a>
                            </li>
                            <li<?php /*echo($this->uri->uri_string() === 'icom/parametros_quantitativos' ? ' class="active"' : ''); */ ?>>
                                <a href="<?php /*= site_url('icom/parametros_quantitativos'); */ ?>">Config. Parâmetros Quantitativos</a>
                            </li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(in_array($this->uri->rsegment(1), ['apontamento']) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional EMTU</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?php /*echo site_url('emtu/apontamento'); */ ?>">Gerenciar apontamentos</a></li>
                            <li><a href="<?php /*echo site_url('manutencao'); */ ?>">Requisição de pessoal</a></li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(in_array($this->uri->rsegment(1), array('admfin/apontamento')) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional ADM-FIN</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Gerenciar apontamentos</a></li>
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Requisição de pessoal</a></li>
                        </ul>
                    </li>-->

                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(in_array($this->uri->rsegment(1), array('gexec/apontamento')) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-history"></i>
                            <span>Gestão Operacional GExec</span>
                        </a>
                        <ul class="sub">
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Gerenciar apontamentos</a></li>
                            <li><a href="<?php /*= site_url('manutencao'); */ ?>">Requisição de pessoal</a></li>
                        </ul>
                    </li>-->
                <?php endif; ?>

                <?php if (isset($hash_acesso['PL'])): ?>
                    <!--<li class="sub-menu">
                        <a href="javascript:;"<?php /*echo(in_array($this->uri->rsegment(1), array('gestao_processos', 'backup', 'log_usuarios', 'paginas_visitadas')) ? ' class="active"' : ''); */ ?>>
                            <i class="fa fa-server"></i>
                            <span>Gestão da Plataforma</span>
                        </a>
                        <ul class="sub">
                            <li class="<?php /*$this->uri->rsegment(1) == 'gestao_processos' ? 'active' : ''; */ ?>">
                                <a href="<?php /*= site_url('gestao_processos'); */ ?>">Gestão de Processos</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('backup'); */ ?>">Backup/Restore de Database</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('log_usuarios'); */ ?>">Log de usuários</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('paginas_visitadas'); */ ?>">Páginas visitadas</a>
                            </li>
                            <li>
                                <a href="<?php /*= site_url('documentos_termos'); */ ?>">Termo de uso/consentimento</a>
                            </li>
                        </ul>
                    </li>-->
                <?php endif; ?>
                <?php if (isset($hash_acesso['IM'])): ?>
                    <!--<li>
                        <a href="<?php /*= site_url('gestao_implantacoes'); */ ?>">
                            <i class="glyphicons glyphicons-list"> </i>
                            <span>Gestão de Implantações</span>
                        </a>
                    </li>-->
                <?php endif; ?>
                <?php //$hash_acesso['ES'] = ['101','102','103','104','105','106','107','108','109','110','111']; ?>
                <?php if (isset($hash_acesso['ES'])): ?>
                    <!--<li class="sub-menu">
                        <a href="javascript:;">
                            <i class="fa fa-server"></i>
                            <span>Gestão Estratégica</span>
                        </a>
                        <ul class="sub">
                            <?php /*if (in_array('101', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_ife'); */ ?>">Internal Factor Evaluation
                                        (IFE)</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('102', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_efe'); */ ?>">External Factor Evaluation
                                        (EFE)</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('103', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_swot'); */ ?>">Análise SWOT</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('104', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_cfe'); */ ?>">Critical Factor Evaluation
                                        (CFE)</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('105', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_multicriterios'); */ ?>">Análise concorrência -
                                        Multicritérios</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('106', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_percepcao'); */ ?>">Mapa de Percepção/Grupos</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('107', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_adl'); */ ?>">Matriz ADL - Posição
                                        competitiva</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('108', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_lucratividade'); */ ?>">Matriz
                                        LucratividadeXProdutosXClientes</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('109', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('analises_ge'); */ ?>">Matriz GE - Atratividade X Força
                                        Neg.</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('110', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Análise da estrutura das
                                        indústrias</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('111', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Análise das forças competitivas</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('112', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Análise elasticidade de demanda</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('113', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Análise do ponto de equilíbrio</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('114', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Matriz de tomada de decisão</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('115', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Matriz de Maturidade Digital</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('116', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Matriz BCG</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('117', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Matriz do Ciclo de Vida do
                                        Portifólio</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('118', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*= site_url('manutencao'); */ ?>">Estrutura das Indústrias</a>
                                </li>
                            <?php /*endif; */ ?>
                            <?php /*if (in_array('119', $hash_acesso['ES'])): */ ?>
                                <li>
                                    <a href="<?php /*echo site_url('analises_grupos'); */ ?>">Mapa de Grupos</a>
                                </li>
                            <?php /*endif; */ ?>
                        </ul>
                    </li>-->
                <?php endif; ?>
            </ul>
        </div>

        <!-- sidebar menu end-->

    </div>
</aside>

<!--sidebar end-->

<!--sidebar start-->
<aside>
	<div id="sidebar" class="nav-collapse">

		<!-- sidebar menu start-->

		<div class="leftside-navigation">
			<ul class="sidebar-menu" id="nav-accordion">
				<li class="sub-menu">
					<a href="javascript:;">
						<i class="fa fa-graduation-cap"></i>
						<span>Testes de Seleção</span>
					</a>
					<ul class="sub">
						<li <?= (in_array($this->uri->rsegment(2), array('matematica')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/matematica'); ?>">
								<i class="glyphicons glyphicons-calculator"></i>
								<span> Matemática</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('raciocinio-logico')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/raciocinio-logico'); ?>">
								<i class="fa fa-puzzle-piece"></i>
								<span>TestRaciocínio Lógico</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('portugues')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/portugues'); ?>">
								<i class="fa fa-language"></i>
								<span>Português</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('lideranca')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/lideranca'); ?>">
								<i class="glyphicons glyphicons-bullhorn"></i>
								<span>Liderança</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('personalidade-eneagrama')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/personalidade-eneagrama'); ?>">
								<i class="glyphicons glyphicons-tie"></i>
								<span>Personalidade - Eneagrama</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('personalidade-jung')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/personalidade-jung'); ?>">
								<i class="glyphicons glyphicons-tie"></i>
								<span>Personalidade - Jung</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('personalidade-lifo')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/personalidade-lifo'); ?>">
								<i class="glyphicons glyphicons-tie"></i>
								<span>Personalidade - Estilos LIFO</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('digitacao')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/digitacao'); ?>">
								<i class="fa fa-keyboard-o"></i>
								<span>Digitação</span>
							</a>
						</li>
						<!--<li <? /*= (in_array($this->uri->rsegment(2), array('interpretacao')) ? ' class="active"' : ''); */ ?>>
							<a href="<?php /*echo site_url('recrutamento/testes/interpretacao'); */ ?>">
								<i class="fa fa-lightbulb-o"></i>
								<span>Testes de Interpretação</span>
							</a>
						</li>-->
						<li <?= (in_array($this->uri->rsegment(2), array('entrevista')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/entrevista'); ?>">
								<i class="glyphicons glyphicons-nameplate"></i>
								<span>Entrevista por Competências</span>
							</a>
						</li>
						<li <?= (in_array($this->uri->rsegment(2), array('preferencias')) ? ' class="active"' : ''); ?>>
							<a href="<?= site_url('recrutamento/testes/preferencias'); ?>">
								<i class="fa fa-universal-access"></i>
								<span>Entrevista por Preferências</span>
							</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="<?= site_url('candidato/painel_de_vagas'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'painel_de_vagas')) ? 'active' : ''); ?>">
                        <i class="fa fa-home"></i>
                        <span>Painel de Vagas</span>
                    </a>
				</li>
				<li>
					<a href="<?= site_url('candidato/cadastro'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'cadastro')) ? 'active' : ''); ?>">
                        <i class="fa fa-user"></i>
                        <span>Cadastro do Candidato</span>
                    </a>
				</li>
				<li>
					<a href="<?= site_url('candidato/processos_seletivos'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'processos_seletivos')) ? 'active' : ''); ?>">
                        <i class="fa fa-calendar"></i>
                        <span>Meus Processos Seletivos</span>
                    </a>
				</li>
				<li>
					<a href="<?= site_url('home/sair'); ?>"
                       class="<?= (in_array($this->uri->rsegment(2), array('', 'sair')) ? 'active' : ''); ?>">
                        <i class="fa fa-sign-out"></i>
                        <span>Sair</span>
                    </a>
				</li>
			</ul>
		</div>

		<!-- sidebar menu end-->

	</div>
</aside>

<!--sidebar end-->

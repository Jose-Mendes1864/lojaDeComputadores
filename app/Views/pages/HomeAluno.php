<div class="container">
	<!--Verificar se receber o vetor-->
	<?php if(!empty($computadores)):?>
		<?php foreach($computadores as $computadores_item):?>
			<div class="card my-5">
				<div class="card-body">
					<h3><?php echo $computadores_item['Titulo'];?></h3>
					<p><?php echo $computadores_item['Texto_curto'];?></p>
				</div>
				<div class="card-footer">
				<a href= "<?= $computadores_item['ID_Conteudo'] ?>" class="btn btn-success">Saiba mais</a>					
			
			</div>
			</div>
		<?php endforeach;?>
	<?php else:?>
		<h3>Sem Conteúdo</h3>
		<p>Não existe computadores cadastrado.</p>
	<?php endif?>
</div>
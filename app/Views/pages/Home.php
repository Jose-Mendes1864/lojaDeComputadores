<div class="container">
	<!--Verificar se receber o vetor-->
	<?php if(!empty($computadores)):?>
		<?php foreach($computadores as $computadores_item):?>
			<div class="card my-5">
				<div class="card-body">
					<h3><?php echo $computadores_item['marca'];?></h3>
					<p><?php echo $computadores_item['memoria_ram'] . $computadores_item['modelo'];?></p>
					<h2>R$ <?php  echo  $computadores_item['preco']?></h2>
				</div>
				<div class="card-footer">
				<a href= "<?= $computadores_item['id'] ?>" class="btn btn-success">Saiba mais</a>					
				<a href="" class="btn btn-warning">Editar</a>
					<a href="" class="btn btn-danger">Excluir</a>

			</div>
			</div>
		<?php endforeach;?>
	<?php else:?>
		<h3>Sem Conteúdo</h3>
		<p>Não existe computadores cadastrado.</p>
	<?php endif?>
</div>
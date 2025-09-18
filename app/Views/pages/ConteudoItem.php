<div class="container">
    <div class="card my-3">
        <div class="card-body">
        <h3><?php echo $computadores['marca'];?></h3>
					<p><?php echo $computadores['memoria_ram'] . $computadores['modelo'];?></p>
                    <h2>R$ <?php  echo $computadores['preco']?></h2>

   </div>
        <div class="card-footer">
            <a href="javascript:history.back()" class="btn btn-primary">Voltar</a>
        </div>
    </div>
</div>

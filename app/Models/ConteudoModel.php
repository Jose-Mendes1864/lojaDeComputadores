<?php
namespace App\Models;
use CodeIgniter\Model;

class ConteudoModel extends Model{
	//Atributos de configuração
	protected $table = 'computadores';
	protected $primaryKey = 'id';
	//Campos editáveis
	protected $allowedFields = ['Titulo','Texto_curto','Texto_completo','Imagem'];
	//Método para apresentar os registros
	public function getConteudo(){
		return $this->findAll();
	}
	//mostra conteúdo específica
	public function getConteudoItem($id){
		return $this->asArray()->where(['id' => $id])->first();
	}
		// => significa correspondendete 
}
?>
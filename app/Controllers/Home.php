<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\ConteudoModel;

class Home extends Controller
{
	public function index()
	{
		//return view('welcome_message');
		$model = new ConteudoModel();
		$data['computadores'] = $model->getConteudo();
		echo view('templates/Header');
		echo view('pages/Home',$data);
		echo view('templates/Footer');
	}
	public function item($id =NULL){
		$model = new ConteudoModel();
		$data['computadores'] = $model->getConteudoItem($id);
		echo view('templates/Header');
		echo view('pages/ConteudoItem', $data);
		echo view('templates/Footer');
	}
	public function computador()
{
    $model = new ConteudoModel();
    $data['computadores'] = $model->getConteudo();
    echo view('templates/Header');
    echo view('pages/HomeComputador', $data);
    echo view('templates/Footer');
}

}

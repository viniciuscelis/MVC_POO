<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController{
    public function index(): void{
        echo "<h2>LogiTech Sistemas - Listagem de Chamados</h2>";
        echo "<p>Rota padrão acionada com sucesso via Controller</p>";
    }

    public function criar(): void{
        echo "<h2>LogiTech Sistemas - Formulário de Novo Chamado</h2>";
    }

    public function exibir(): void{
        $chamadoModel = new chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status){
        $chamadoModel = new Chamado();
        $filtro = $chamadoModel->listarPorStatus($status);

        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($filtro, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>
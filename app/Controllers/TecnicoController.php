<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Tecnico;

class TecnicoController{
    public function index(): void{
        $tecnicos = [
            ['id'=>1,'nome'=>'FALLEN','email'=>'FallenMaisUmAno@email.com'],
            ['id'=>2,'nome'=>'Gabriel Braga','email'=>'braga@email.com'],
            ['id'=>3,'nome'=>'Lucas Bortoletto','email'=>'Lucas@email.com'],
        ];
        echo "<h2>LogiTech Sistemas - Listagem de Técnicos</h2>";
        foreach($tecnicos as $tec){
            echo "<p>ID: {$tec['id']}</p>";
            echo "<p>Nome: {$tec['nome']}</p>";
            echo "<p>E-MAIL: {$tec['email']}</p>";
            echo "<hr>";
        }
    }

    public function perfil(string $id = '0'): void{
        $idSeguro = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        echo "<h2>Detalhes do técnico #{$idSeguro}</h2>";
    }

        public function exibir(): void{
        $chamadoModel = new Tecnico();
        $lista = $chamadoModel->listarAtivos();

        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private function criar(): void{
        echo "Novo tecnico";
    }
}
?>
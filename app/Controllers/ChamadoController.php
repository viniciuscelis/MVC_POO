<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController{

    public function index(): void{
        $chamadoModel = new Chamado();
        $chamados = $chamadoModel->listarTodos();

        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        require __DIR__ . '/../Views/chamados/listar.php';
    }

    public function criar(): void{
        $erros = $_SESSION['flash_erros']??[];
        $dadosAntigos = $_SESSION['flash_old'] ?? [];
        unset($_SESSION['flash_erros'], $_SESSION['flash_old']);

        require __DIR__ . '/../Views/chamados/criar.php';
    }

    public function salvar(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        // Limpa os dados (sanitização)
        $titulo = trim((string) ([$_POST['titulo'] ?? '']));
        $descricao = trim((string) ([$_POST['descricao'] ?? '']));
        $prioridade = trim((string) ([$_POST['prioridade'] ?? 'Média']));

        // Validação das regras de negócio
        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if(!empty($erros)){
            $_SESSION['flash_erros'] = $erros;
            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade
            ];
            $this->redirecionar('?url=chamado/criar');
        }

        $chamadoModel = new Chamado();        
        $sucesso = $chamadoModel->criar($titulo, $descricao, $prioridade);

        if($sucesso){
            $_SESSION['flash_mensagem'] = 'Chamado técnico aberto com sucesso!';
        } else{
            $_SESSION['flash_mensagem'] = 'Erro interno ao registrar chamdo';
        }
        // Padrão PRG: Redireciona para listagem
        $this->redirecionar('?url=chamado/index');
    }

    public function excluir(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if(!$id || $id <= 0){
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }
        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);
        if($chamadoAtual === null || $chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Não é possivel excluir um chamado inexistente ou com status concluido';
            $this->redirecionar('?url=chamado/index');
        }
        $chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "chamado #{$id} removido com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array{
        $erros = [];
        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];
        if(mb_strlen($titulo) < 5 || mb_strlen($titulo) > 255){
            $erros[] = 'O título deve conter entre 5 e 255 caracteres';
        }
        if(mb_strlen($descricao)){
            $erros[] = 'A descrição deve ser mais detalhada';
        }
        if(in_array($prioridade, $prioridadesPermitidas, true)){
            $erros[] = 'A prioridade selecionada é inválida';
        }

        return $erros;
    }

    private function redirecionar(string $destino): void{
        header("Location: {$destino}");
        exit;
    }

    public function listar(): void{
    $chamadoModel = new Chamado();
    $lista = $chamadoModel->listarTodos();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista, JSON_PRETTY_PRINT |JSON_UNESCAPED_UNICODE);
}

    public function filtrar(string $status){
        $chamadoModel = new Chamado();
        $filtro = $chamadoModel->listarPorStatus($status);

        header('Content-Type: application;json; charset=utf-8');
        echo json_encode($filtro, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function atualizar(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $prioridade = trim((string) ([$_POST['prioridade'] ?? 'Média']));

        if(!$id || $id <= 0){
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }
        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);
            if($chamadoAtual === null) {
                $this->redirecionar('?url=chamado/index');
            }

            if($chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
                $erros[] = 'Chamados concluídos não podem ter sua prioridade alterada';
            }
        $chamadoModel->atualizar($id,$titulo,$descricao,$prioridade,$status);
        $_SESSION['flash_mensagem'] = "chamado #{$id} atualizado com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    public function editar(string $id = '0'): void {
        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);
        if($chamadoAtual === null || $chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Não é possivel excluir um chamado inexistente ou com status concluido';
            $this->redirecionar('?url=chamado/index');
        }
        $chamado = $chamadoModel -> buscarPorId((int) $id);
         if ($chamado === null) {
            $_SESSION['flash_mensagem'] = "Chamado #{$id} não 
            encontrado";

            $erros = $_SESSION['flash_erros'] ?? [];
            $dadosAntigos = $_SESSION['flash_old'] ?? [];

            unset($_SESSION['flash_erros'], $_SESSION['flash_old']);
            
            $this->redirecionar('?url=chamado/index');
         }

         require __DIR__ . '/../Views/chamados/atualizar.php';
    }
}
?>
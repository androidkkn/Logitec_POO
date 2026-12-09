<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private ?Chamado $chamadoModel = null;

    public function index(): void
    {
        $this->renderizarLista($this->chamados()->listarTodos());
    }

    public function filtrar(string $status = ''): void
    {
        if (!in_array($status, Chamado::STATUS, true)) {
            http_response_code(400);
            echo '<h1>Erro 400</h1><p>Status informado é inválido.</p>';
            return;
        }

        $this->renderizarLista($this->chamados()->listarPorStatus($status), $status);
    }

    private function renderizarLista(array $chamados, ?string $status = null): void
    {
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        $this->render('chamados/index', [
            'tituloPagina' => 'Chamados técnicos',
            'chamados' => $chamados,
            'mensagem' => $mensagem,
            'statusPermitidos' => Chamado::STATUS,
            'statusAtual' => $status,
        ]);
    }

    public function criar(): void
    {
        $this->render('chamados/criar', [
            'tituloPagina' => 'Novo chamado',
            'chamado' => ['titulo' => '', 'descricao' => '', 'prioridade' => 'Media'],
            'prioridades' => Chamado::PRIORIDADES,
            'erros' => $this->consumirErros(),
        ]);
    }

    public function salvar(): void
    {
        $this->exigirPost();

        $titulo = $this->textoPost('titulo');
        $descricao = $this->textoPost('descricao');
        $prioridade = $this->textoPost('prioridade', 'Media');
        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if ($erros !== []) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirect('?url=chamado/criar');
        }

        $this->chamados()->criar($titulo, $descricao, $prioridade);
        $_SESSION['flash_mensagem'] = 'Chamado criado com sucesso!';
        $this->redirect('?url=chamado/index');
    }

    public function editar(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $this->chamados()->buscarPorId($idInt);
        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);

        View::render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'prioridades' => Chamado::PRIORIDADES,
            'statusPermitidos' => Chamado::STATUS,
            'erros' => $erros,
        ]);
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirect('?url=chamado/index');
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'Status informado é inválido.';
        }
        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $chamadoAtual = $this->chamados()->buscarPorId($id);
        if ($chamadoAtual && $chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
            $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $this->chamados()->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        $this->exigirPost();

        $id = $this->idPost();
        $chamadoAtual = $this->chamados()->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
            $this->redirect('?url=chamado/index');
        }

        $this->chamados()->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} excluído com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function apiListar(): void
    {
        $chamados = $this->chamados()->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados,
        ], 200);
    }

    private function chamados(): Chamado
    {
        return $this->chamadoModel ??= new Chamado();
    }

    private function exigirPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }
    }

    private function idPost(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!is_int($id)) {
            $_SESSION['flash_mensagem'] = 'ID inválido para a operação.';
            $this->redirect('?url=chamado/index');
        }

        return $id;
    }

    private function textoPost(string $campo, string $padrao = ''): string
    {
        $valor = $_POST[$campo] ?? $padrao;
        return is_string($valor) ? trim($valor) : '';
    }

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array
    {
        $erros = [];
        if (preg_match('/^.{1,255}$/us', $titulo) !== 1) {
            $erros[] = 'Informe um título de até 255 caracteres.';
        }
        if ($descricao === '' || strlen($descricao) > 65535) {
            $erros[] = 'Informe uma descrição de até 65.535 bytes.';
        }
        if (!in_array($prioridade, Chamado::PRIORIDADES, true)) {
            $erros[] = 'Prioridade informada é inválida.';
        }

        return $erros;
    }

    private function consumirErros(): array
    {
        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);
        return $erros;
    }
}

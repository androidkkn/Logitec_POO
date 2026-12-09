<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use PDOException;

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

        $this->render('chamados/listar', [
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
        $this->exigirPostComCsrf();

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
        $edicao = $_SESSION['flash_edicao'] ?? null;
        if (($edicao['id'] ?? null) === $idInt) {
            unset($_SESSION['flash_edicao']);
        } else {
            $edicao = null;
        }

        $chamado = $this->chamados()->buscarPorId($idInt);
        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $this->render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => array_replace($chamado, $edicao['flash_old'] ?? []),
            'prioridades' => Chamado::PRIORIDADES,
            'statusPermitidos' => Chamado::STATUS,
            'erros' => $edicao['erros'] ?? [],
        ]);
    }

    public function atualizar(): void
    {
        $this->exigirPostComCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamados()->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $titulo = $this->textoPost('titulo');
        $descricao = $this->textoPost('descricao');
        $prioridade = $this->textoPost('prioridade', 'Media');
        $status = $this->textoPost('status', 'Aberto');
        $dados = compact('titulo', 'descricao', 'prioridade', 'status');

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if (!in_array($status, Chamado::STATUS, true)) {
            $erros[] = 'Status informado é inválido.';
        }
        if ($erros !== []) {
            $this->voltarParaEdicao($id, $erros, $dados);
        }

        if ($chamadoAtual['status'] === Chamado::CONCLUIDO && $chamadoAtual['prioridade'] !== $prioridade) {
            $this->voltarParaEdicao($id, ['Não é permitido alterar a prioridade de um chamado já concluído.'], $dados);
        }

        if (!$this->chamados()->atualizar($id, $titulo, $descricao, $prioridade, $status)) {
            $this->voltarParaEdicao($id, ['O chamado mudou durante a atualização. Confira os dados e tente novamente.'], $dados);
        }
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        $this->exigirPostComCsrf();

        $id = $this->idPost();
        $chamadoAtual = $this->chamados()->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === Chamado::CONCLUIDO) {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
            $this->redirect('?url=chamado/index');
        }

        $_SESSION['flash_mensagem'] = $this->chamados()->excluir($id)
            ? "Chamado #{$id} excluído com sucesso!"
            : 'O chamado mudou durante a exclusão. Confira a listagem e tente novamente.';
        $this->redirect('?url=chamado/index');
    }

    public function apiListar(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            header('Allow: GET');
            $this->jsonResponse(['sucesso' => false, 'mensagem' => 'Método HTTP não permitido.'], 405);
        }

        try {
            $chamados = $this->chamados()->listarTodos();
        } catch (PDOException $erro) {
            error_log('Falha na API de chamados: ' . $erro->getMessage());
            $this->jsonResponse(['sucesso' => false, 'mensagem' => 'Não foi possível consultar os chamados.'], 500);
        }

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

    private function voltarParaEdicao(int $id, array $erros, array $dados): void
    {
        $_SESSION['flash_edicao'] = ['id' => $id, 'erros' => $erros, 'flash_old' => $dados];
        $this->redirect("?url=chamado/editar/{$id}");
    }

    private function exigirPostComCsrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }

        $tokenSessao = $_SESSION['csrf_token'] ?? null;
        $tokenEnviado = $_POST['csrf_token'] ?? null;
        if (!is_string($tokenSessao) || $tokenSessao === '' || !is_string($tokenEnviado)
            || !hash_equals($tokenSessao, $tokenEnviado)) {
            http_response_code(403);
            header('Content-Type: text/plain; charset=utf-8');
            exit('Token CSRF inválido. Recarregue a página e envie o formulário novamente.');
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

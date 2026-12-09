<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use PDOException;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        $this->render('chamados/index', [
            'tituloPagina' => 'Chamados técnicos',
            'chamados' => $this->chamadoModel->listarTodos(),
            'mensagem' => $mensagem,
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

        $this->chamadoModel->criar($titulo, $descricao, $prioridade);
        $_SESSION['flash_mensagem'] = 'Chamado criado com sucesso!';
        $this->redirect('?url=chamado/index');
    }

    public function editar(string $id = '0'): void
    {
        $erros = $this->consumirErros();
        $idInt = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $chamado = $idInt === false ? null : $this->chamadoModel->buscarPorId($idInt);
        if ($chamado === null) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $this->render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'prioridades' => Chamado::PRIORIDADES,
            'statusPermitidos' => Chamado::STATUS,
            'erros' => $erros,
        ]);
    }

    public function atualizar(): void
    {
        $this->exigirPost();

        $id = $this->idPost();
        $titulo = $this->textoPost('titulo');
        $descricao = $this->textoPost('descricao');
        $prioridade = $this->textoPost('prioridade', 'Media');
        $status = $this->textoPost('status', 'Aberto');
        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if (!in_array($status, Chamado::STATUS, true)) {
            $erros[] = 'Status informado é inválido.';
        }
        if ($erros !== []) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === Chamado::CONCLUIDO && $chamadoAtual['prioridade'] !== $prioridade) {
            $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
            $this->redirect("?url=chamado/editar/{$id}");
        }
        if (!$this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status)) {
            $_SESSION['flash_erros'] = ['O chamado mudou durante a atualização. Confira os dados e tente novamente.'];
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function excluir(): void
    {
        $this->exigirPost();

        $id = $this->idPost();
        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }
        if ($chamadoAtual['status'] === Chamado::CONCLUIDO) {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: chamados concluídos não podem ser excluídos.';
            $this->redirect('?url=chamado/index');
        }

        $_SESSION['flash_mensagem'] = $this->chamadoModel->excluir($id)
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
            $chamados = $this->chamadoModel->listarTodos();
        } catch (PDOException $erro) {
            error_log('Falha na API de chamados: ' . $erro->getMessage());
            $this->jsonResponse(['sucesso' => false, 'mensagem' => 'Não foi possível consultar os chamados.'], 500);
        }

        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados,
        ]);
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

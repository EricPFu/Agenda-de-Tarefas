<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\ModelFactory;

final class TaskController
{
    public function __construct(private \PDO $pdo) {}

    public function dashboard(): void
    {
        Auth::requireAuth();
        $tasks = ModelFactory::create('task', $this->pdo);
        render('dashboard/index', [
            'pageTitle' => 'Visão geral',
            'tasks' => $tasks->allByUser(Auth::id()),
            'counts' => $tasks->countsByUser(Auth::id()),
        ]);
    }

    public function createForm(): void
    {
        Auth::requireAuth();
        render('tasks/create', ['pageTitle' => 'Nova tarefa']);
    }

    public function store(): void
    {
        Auth::requireAuth();
        verify_csrf();

        [$title, $description, $dueDate] = $this->validatedInput();
        if ($title === null) {
            redirect('/tasks/create');
        }

        $tasks = ModelFactory::create('task', $this->pdo);
        $tasks->create(Auth::id(), $title, $description, $dueDate);
        flash('success', 'Tarefa adicionada com sucesso.');
        redirect('/dashboard');
    }

    public function editForm(): void
    {
        Auth::requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $task = ModelFactory::create('task', $this->pdo)->findForUser($id, Auth::id());
        if (!$task) {
            flash('error', 'Tarefa não encontrada.');
            redirect('/dashboard');
        }
        render('tasks/edit', ['pageTitle' => 'Editar tarefa', 'task' => $task]);
    }

    public function update(): void
    {
        Auth::requireAuth();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $tasks = ModelFactory::create('task', $this->pdo);
        if (!$tasks->findForUser($id, Auth::id())) {
            flash('error', 'Tarefa não encontrada.');
            redirect('/dashboard');
        }

        [$title, $description, $dueDate] = $this->validatedInput();
        if ($title === null) {
            redirect('/tasks/edit?id=' . $id);
        }

        $status = ($_POST['status'] ?? 'pending') === 'completed' ? 'completed' : 'pending';
        $tasks->update($id, Auth::id(), $title, $description, $dueDate, $status);
        flash('success', 'Tarefa atualizada.');
        redirect('/dashboard');
    }

    public function toggle(): void
    {
        Auth::requireAuth();
        verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        ModelFactory::create('task', $this->pdo)->toggleStatus($id, Auth::id());
        flash('success', 'Status da tarefa atualizado.');
        redirect('/dashboard');
    }

    public function delete(): void
    {
        Auth::requireAuth();
        verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        ModelFactory::create('task', $this->pdo)->delete($id, Auth::id());
        flash('success', 'Tarefa excluída.');
        redirect('/dashboard');
    }

    private function validatedInput(): array
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $dueDate = trim((string) ($_POST['due_date'] ?? ''));

        if ($title === '' || mb_strlen($title) > 120) {
            flash('error', 'O título é obrigatório e deve ter até 120 caracteres.');
            return [null, $description, $dueDate ?: null];
        }
        if ($dueDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)) {
            flash('error', 'Informe uma data válida.');
            return [null, $description, null];
        }
        return [$title, $description, $dueDate ?: null];
    }
}

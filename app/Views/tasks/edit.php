<section class="page-heading">
    <div><div class="eyebrow">MANTENHA TUDO ATUALIZADO</div><h1>Editar <span class="gold-text">tarefa.</span></h1><p class="muted">Altere os detalhes ou atualize o andamento.</p></div>
    <a class="btn btn-outline" href="<?= e(url('/dashboard')) ?>">← Voltar</a>
</section>

<section class="form-panel">
    <div class="form-panel-title"><span class="panel-symbol">✎</span><div><h2>Detalhes da tarefa</h2><p>Faça as alterações necessárias.</p></div></div>
    <form action="<?= e(url('/tasks/edit')) ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
        <label for="title">Título da tarefa <span class="required">*</span></label>
        <input id="title" name="title" type="text" value="<?= e($task['title']) ?>" maxlength="120" required>
        <label for="description">Descrição</label>
        <textarea id="description" name="description" rows="5"><?= e($task['description']) ?></textarea>
        <label for="due_date">Data de conclusão <span class="optional">(opcional)</span></label>
        <input id="due_date" name="due_date" type="date" value="<?= e($task['due_date']) ?>">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
            <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Concluída</option>
        </select>
        <div class="form-actions"><a class="btn btn-ghost" href="<?= e(url('/dashboard')) ?>">Cancelar</a><button class="btn btn-primary" type="submit">Salvar alterações <span>→</span></button></div>
    </form>
</section>

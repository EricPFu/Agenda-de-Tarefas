<section class="page-heading">
    <div>
        <div class="eyebrow">PAINEL DE CONTROLE</div>
        <h1>Olá, <?= e(explode(' ', trim(\App\Core\Auth::userName()))[0]) ?> <span class="wave">✦</span></h1>
        <p class="muted">Aqui está um resumo do que merece sua atenção.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/tasks/create')) ?>"><span class="plus">＋</span> Nova tarefa</a>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon">▤</span><span class="stat-caption">NO TOTAL</span></div>
        <div class="stat-number"><?= (int) $counts['total'] ?></div>
        <div class="stat-label">Tarefas cadastradas</div>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon stat-icon-gold">◷</span><span class="stat-caption">EM ANDAMENTO</span></div>
        <div class="stat-number"><?= (int) $counts['pending'] ?></div>
        <div class="stat-label">Precisam da sua atenção</div>
    </article>
    <article class="stat-card">
        <div class="stat-top"><span class="stat-icon stat-icon-green">✓</span><span class="stat-caption">CONCLUÍDAS</span></div>
        <div class="stat-number"><?= (int) $counts['completed'] ?></div>
        <div class="stat-label">Objetivos alcançados</div>
    </article>
</section>

<section class="tasks-panel">
    <div class="panel-heading">
        <div><div class="eyebrow">SUA ORGANIZAÇÃO</div><h2>Minhas tarefas</h2></div>
        <span class="task-count"><?= count($tasks) ?> <?= count($tasks) === 1 ? 'item' : 'itens' ?></span>
    </div>

    <?php if (!$tasks): ?>
        <div class="empty-state">
            <div class="empty-icon">✧</div>
            <h3>Seu espaço está livre</h3>
            <p>Adicione sua primeira tarefa e comece a organizar sua rotina.</p>
            <a class="btn btn-outline" href="<?= e(url('/tasks/create')) ?>">Adicionar primeira tarefa</a>
        </div>
    <?php else: ?>
        <div class="task-list">
            <?php foreach ($tasks as $task): ?>
                <article class="task-row <?= $task['status'] === 'completed' ? 'is-completed' : '' ?>">
                    <form action="<?= e(url('/tasks/toggle')) ?>" method="post" class="task-check-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                        <button class="task-check" type="submit" aria-label="Alterar status da tarefa"><?= $task['status'] === 'completed' ? '✓' : '' ?></button>
                    </form>
                    <div class="task-main">
                        <h3><?= e($task['title']) ?></h3>
                        <?php if ($task['description']): ?><p><?= e($task['description']) ?></p><?php endif; ?>
                        <?php if ($task['due_date']): ?><span class="task-date">◷ <?= e(date('d/m/Y', strtotime($task['due_date']))) ?></span><?php endif; ?>
                    </div>
                    <span class="status-pill <?= $task['status'] === 'completed' ? 'completed' : 'pending' ?>">
                        <?= $task['status'] === 'completed' ? 'Concluída' : 'Pendente' ?>
                    </span>
                    <div class="task-actions">
                        <a href="<?= e(url('/tasks/edit?id=' . (int) $task['id'])) ?>" class="icon-action" title="Editar">✎</a>
                        <form action="<?= e(url('/tasks/delete')) ?>" method="post" data-confirm="Tem certeza de que deseja excluir esta tarefa?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                            <button class="icon-action danger-action" type="submit" title="Excluir">×</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

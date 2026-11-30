<section class="page-heading">
    <div><div class="eyebrow">ORGANIZE SUA ROTINA</div><h1>Nova <span class="gold-text">tarefa.</span></h1><p class="muted">Registre uma nova atividade para manter tudo em ordem.</p></div>
    <a class="btn btn-outline" href="<?= e(url('/dashboard')) ?>">← Voltar</a>
</section>

<section class="form-panel">
    <div class="form-panel-title"><span class="panel-symbol">＋</span><div><h2>Detalhes da tarefa</h2><p>Preencha as informações abaixo.</p></div></div>
    <form action="<?= e(url('/tasks/create')) ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label for="title">Título da tarefa <span class="required">*</span></label>
        <input id="title" name="title" type="text" placeholder="Ex.: Finalizar atividade de programação" maxlength="120" required autofocus>
        <label for="description">Descrição</label>
        <textarea id="description" name="description" rows="5" placeholder="Adicione detalhes, observações ou próximos passos..."></textarea>
        <label for="due_date">Data de conclusão <span class="optional">(opcional)</span></label>
        <input id="due_date" name="due_date" type="date">
        <div class="form-actions"><a class="btn btn-ghost" href="<?= e(url('/dashboard')) ?>">Cancelar</a><button class="btn btn-primary" type="submit">Salvar tarefa <span>→</span></button></div>
    </form>
</section>

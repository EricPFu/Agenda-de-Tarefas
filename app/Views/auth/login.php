<section class="auth-card">
    <a class="brand auth-brand" href="<?= e(url('/login')) ?>">
        <span class="brand-mark">AT</span><span>Agenda de <span class="gold-text">Tarefas</span></span>
    </a>
    <div class="eyebrow">BEM-VINDO DE VOLTA</div>
    <h1>Entre na sua<br><span class="gold-text">conta.</span></h1>
    <p class="auth-description">Organize suas prioridades e mantenha o foco no que realmente importa.</p>

    <form action="<?= e(url('/login')) ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" placeholder="voce@exemplo.com" autocomplete="email" required>
        <label for="password">Senha</label>
        <input id="password" name="password" type="password" placeholder="Sua senha" autocomplete="current-password" required>
        <button class="btn btn-primary btn-full" type="submit">Entrar na plataforma <span>→</span></button>
    </form>
    <p class="auth-switch">Ainda não tem uma conta? <a href="<?= e(url('/register')) ?>">Criar conta</a></p>
    <div class="auth-footnote"><span class="tiny-lock">◆</span> Seus dados são protegidos e privados</div>
</section>

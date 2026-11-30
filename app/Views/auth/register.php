<section class="auth-card auth-card-wide">
    <a class="brand auth-brand" href="<?= e(url('/register')) ?>">
        <span class="brand-mark">AT</span><span>Agenda de <span class="gold-text">Tarefas</span></span>
    </a>
    <div class="eyebrow">COMECE AGORA</div>
    <h1>Crie sua <span class="gold-text">conta.</span></h1>
    <p class="auth-description">Um espaço simples para planejar, acompanhar e concluir suas tarefas.</p>

    <form action="<?= e(url('/register')) ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label for="name">Nome</label>
        <input id="name" name="name" type="text" placeholder="Como podemos chamar você?" autocomplete="name" maxlength="100" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" placeholder="voce@exemplo.com" autocomplete="email" required>
        <div class="form-two">
            <div><label for="password">Senha</label><input id="password" name="password" type="password" placeholder="Mínimo 8 caracteres" autocomplete="new-password" minlength="8" required></div>
            <div><label for="password_confirmation">Confirmar senha</label><input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repita a senha" autocomplete="new-password" minlength="8" required></div>
        </div>
        <button class="btn btn-primary btn-full" type="submit">Criar minha conta <span>→</span></button>
    </form>
    <p class="auth-switch">Já possui uma conta? <a href="<?= e(url('/login')) ?>">Fazer login</a></p>
    <div class="auth-footnote"><span class="tiny-lock">◆</span> Cadastro seguro com senha criptografada (bcrypt)</div>
</section>

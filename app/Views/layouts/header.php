<?php
use App\Core\Auth;
$successMessage = flash('success');
$errorMessage = flash('error');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111111">
    <title><?= e($pageTitle ?? 'Agenda de Tarefas') ?> | Agenda de Tarefas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('/css/style.css')) ?>">
</head>
<body>
<?php if (Auth::check()): ?>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= e(url('/dashboard')) ?>">
            <span class="brand-mark">AT</span>
            <span>Agenda de <span class="gold-text">Tarefas</span></span>
        </a>
        <div class="brand-ra">RA: 1214944-1</div>
        <div class="sidebar-label">MENU PRINCIPAL</div>
        <nav class="side-nav">
            <a class="nav-link active" href="<?= e(url('/dashboard')) ?>"><span class="nav-icon">◫</span> Visão geral</a>
            <a class="nav-link" href="<?= e(url('/tasks/create')) ?>"><span class="nav-icon">＋</span> Nova tarefa</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="profile-chip">
                <div class="avatar"><?= e(mb_strtoupper(mb_substr(Auth::userName(), 0, 1))) ?></div>
                <div class="profile-copy"><strong><?= e(Auth::userName()) ?></strong><small>Conta pessoal</small></div>
            </div>
            <form action="<?= e(url('/logout')) ?>" method="post">
                <?= csrf_field() ?>
                <button class="logout-link" type="submit"><span>↪</span> Sair da conta</button>
            </form>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div class="mobile-brand"><span class="brand-mark">AT</span> Agenda de <span class="gold-text">Tarefas</span></div>
            <div class="topbar-note">SEU ESPAÇO DE PRODUTIVIDADE</div>
            <div class="topbar-user"><span class="status-dot"></span> Online</div>
        </header>
        <div class="content-wrap">
<?php else: ?>
<div class="auth-shell">
<?php endif; ?>

<?php if ($successMessage): ?><div class="alert alert-success"><?= e($successMessage) ?></div><?php endif; ?>
<?php if ($errorMessage): ?><div class="alert alert-error"><?= e($errorMessage) ?></div><?php endif; ?>

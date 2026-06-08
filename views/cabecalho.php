<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestão</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 20px; background: #f0f0f0; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        nav { background: #333; padding: 10px; margin-bottom: 20px; }
        nav a { color: white; text-decoration: none; padding: 10px 15px; margin: 5px; display: inline-block; }
        nav a:hover { background: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #4CAF50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .btn { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none; border-radius: 3px; }
        .btn-add { background: #4CAF50; color: white; }
        .btn-edit { background: #ff9800; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .btn-back { background: #999; color: white; }
        form { margin: 20px 0; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 3px; }
        .msg { padding: 10px; margin: 10px 0; border-radius: 3px; }
        .msg-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .msg-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<div class="container">
    <nav>
        <a href="index.php?page=home">🏠 Início</a>
        <a href="index.php?page=contatos&action=list">📞 Contatos</a>
        <a href="index.php?page=clientes&action=list">👥 Clientes</a>
        <a href="index.php?page=produtos&action=list">📦 Produtos</a>
    </nav>
    
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="msg msg-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
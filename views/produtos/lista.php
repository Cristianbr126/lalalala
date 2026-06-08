<div>
    <h2>📦 Lista de Produtos</h2>
    <a href="index.php?page=produtos&action=create" class="btn btn-add">➕ Novo Produto</a>
    
    <table>
        <thead>
            <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach($produtos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td><?= htmlspecialchars($p['descricao']) ?></td>
                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                <td><?= $p['estoque'] ?></td>
                <td>
                    <a href="index.php?page=produtos&action=edit&id=<?= $p['id'] ?>" class="btn btn-edit">✏️ Editar</a>
                    <a href="index.php?page=produtos&action=delete&id=<?= $p['id'] ?>" class="btn btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
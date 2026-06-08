<div>
    <h2>📞 Lista de Contatos</h2>
    <a href="index.php?page=contatos&action=create" class="btn btn-add">➕ Novo Contato</a>
    
    <table>
        <thead>
            <tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach($contatos as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nome']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['telefone']) ?></td>
                <td>
                    <a href="index.php?page=contatos&action=edit&id=<?= $c['id'] ?>" class="btn btn-edit">✏️ Editar</a>
                    <a href="index.php?page=contatos&action=delete&id=<?= $c['id'] ?>" class="btn btn-delete" onclick="return confirm('Tem certeza?')">🗑️ Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
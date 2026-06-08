<div>
    <h2><?= isset($cliente) ? '✏️ Editar Cliente' : '➕ Novo Cliente' ?></h2>
    
    <form method="POST" action="index.php?page=clientes&action=<?= isset($cliente) ? 'update' : 'save' ?>">
        <?php if(isset($cliente)): ?>
            <input type="hidden" name="id" value="<?= $cliente->getId() ?>">
        <?php endif; ?>
        
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" required value="<?= isset($cliente) ? htmlspecialchars($cliente->getNome()) : '' ?>">
        </div>
        
        <div>
            <label>CPF:</label>
            <input type="text" name="cpf" value="<?= isset($cliente) ? htmlspecialchars($cliente->getCpf()) : '' ?>">
        </div>
        
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="<?= isset($cliente) ? htmlspecialchars($cliente->getEmail()) : '' ?>">
        </div>
        
        <div>
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?= isset($cliente) ? htmlspecialchars($cliente->getTelefone()) : '' ?>">
        </div>
        
        <div>
            <label>Endereço:</label>
            <textarea name="endereco"><?= isset($cliente) ? htmlspecialchars($cliente->getEndereco()) : '' ?></textarea>
        </div>
        
        <div>
            <button type="submit" class="btn btn-add">💾 Salvar</button>
            <a href="index.php?page=clientes&action=list" class="btn btn-back">❌ Cancelar</a>
        </div>
    </form>
</div>
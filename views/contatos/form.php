<div>
    <h2><?= isset($contato) ? '✏️ Editar Contato' : '➕ Novo Contato' ?></h2>
    
    <form method="POST" action="index.php?page=contatos&action=<?= isset($contato) ? 'update' : 'save' ?>">
        <?php if(isset($contato)): ?>
            <input type="hidden" name="id" value="<?= $contato['id'] ?>">
        <?php endif; ?>
        
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" required value="<?= isset($contato) ? htmlspecialchars($contato['nome']) : '' ?>">
        </div>
        
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="<?= isset($contato) ? htmlspecialchars($contato['email']) : '' ?>">
        </div>
        
        <div>
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?= isset($contato) ? htmlspecialchars($contato['telefone']) : '' ?>">
        </div>
        
        <div>
            <button type="submit" class="btn btn-add">💾 Salvar</button>
            <a href="index.php?page=contatos&action=list" class="btn btn-back">❌ Cancelar</a>
        </div>
    </form>
</div>
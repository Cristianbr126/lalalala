<div>
    <h2><?= isset($produto) ? '✏️ Editar Produto' : '➕ Novo Produto' ?></h2>
    
    <form method="POST" action="index.php?page=produtos&action=<?= isset($produto) ? 'update' : 'save' ?>">
        <?php if(isset($produto)): ?>
            <input type="hidden" name="id" value="<?= $produto['id'] ?>">
        <?php endif; ?>
        
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" required value="<?= isset($produto) ? htmlspecialchars($produto['nome']) : '' ?>">
        </div>
        
        <div>
            <label>Descrição:</label>
            <textarea name="descricao"><?= isset($produto) ? htmlspecialchars($produto['descricao']) : '' ?></textarea>
        </div>
        
        <div>
            <label>Preço:</label>
            <input type="number" step="0.01" name="preco" required value="<?= isset($produto) ? $produto['preco'] : '' ?>">
        </div>
        
        <div>
            <label>Estoque:</label>
            <input type="number" name="estoque" required value="<?= isset($produto) ? $produto['estoque'] : '' ?>">
        </div>
        
        <div>
            <button type="submit" class="btn btn-add">💾 Salvar</button>
            <a href="index.php?page=produtos&action=list" class="btn btn-back">❌ Cancelar</a>
        </div>
    </form>
</div>
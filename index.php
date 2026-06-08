<?php
require __DIR__ . "/config/conexao.php";
require __DIR__ . "/models/cliente.php";
require __DIR__ . "/models/clienteDAO.php";
require __DIR__ . "/models/contato.php";
require __DIR__ . "/models/contatoDAO.php";
require __DIR__ . "/models/produto.php";
require __DIR__ . "/models/produtoDAO.php";

session_start();

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

try {
    switch ($page) {
        case 'home':
            require __DIR__ . "/views/cabecalho.php";
            echo "<h1>Bem-vindo ao Sistema de Gestão</h1>";
            echo "<p>Escolha uma opção no menu acima.</p>";
            require __DIR__ . "/views/rodape.php";
            break;
        
        // ========= CONTATOS =========
        case 'contatos':
            $dao = new ContatoDAO();
            
            switch ($action) {
                case 'list':
                    $sql = "SELECT * FROM contactos ORDER BY nome";
                    $stmt = $dao->conn->query($sql);
                    $contatos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/contatos/lista.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'create':
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/contatos/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'save':
                    $contato = new Contato(null, $_POST['nome'], $_POST['email'], $_POST['telefone']);
                    $dao->create($contato);
                    $_SESSION['msg'] = "Contato salvo com sucesso!";
                    header("Location: index.php?page=contatos&action=list");
                    break;
                
                case 'edit':
                    $sql = "SELECT * FROM contactos WHERE id = ?";
                    $stmt = $dao->conn->prepare($sql);
                    $stmt->execute([$id]);
                    $contato = $stmt->fetch(PDO::FETCH_ASSOC);
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/contatos/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'update':
                    $contato = new Contato($id, $_POST['nome'], $_POST['email'], $_POST['telefone']);
                    $dao->update($contato);
                    $_SESSION['msg'] = "Contato atualizado com sucesso!";
                    header("Location: index.php?page=contatos&action=list");
                    break;
                
                case 'delete':
                    $dao->delete($id);
                    $_SESSION['msg'] = "Contato excluído com sucesso!";
                    header("Location: index.php?page=contatos&action=list");
                    break;
            }
            break;
        
        // ========= CLIENTES =========
        case 'clientes':
            $dao = new ClienteDAO();
            
            switch ($action) {
                case 'list':
                    $clientes = $dao->getAll();
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/clientes/lista.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'create':
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/clientes/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'save':
                    $cliente = new Cliente(null, $_POST['nome'], $_POST['cpf'], $_POST['email'], $_POST['telefone'], $_POST['endereco']);
                    $dao->create($cliente);
                    $_SESSION['msg'] = "Cliente salvo com sucesso!";
                    header("Location: index.php?page=clientes&action=list");
                    break;
                
                case 'edit':
                    $dados = $dao->get($id);
                    $cliente = new Cliente($dados['id'], $dados['nome'], $dados['CPF'], $dados['email'], $dados['telefone'], $dados['endereco']);
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/clientes/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'update':
                    $cliente = new Cliente($id, $_POST['nome'], $_POST['CPF'], $_POST['email'], $_POST['telefone'], $_POST['endereco']);
                    $dao->update($cliente);
                    $_SESSION['msg'] = "Cliente atualizado com sucesso!";
                    header("Location: index.php?page=clientes&action=list");
                    break;
                
                case 'delete':
                    $dao->delete($id);
                    $_SESSION['msg'] = "Cliente excluído com sucesso!";
                    header("Location: index.php?page=clientes&action=list");
                    break;
            }
            break;
        
        // ========= PRODUTOS =========
        case 'produtos':
            $dao = new ProdutoDAO();
            
            switch ($action) {
                case 'list':
                    $sql = "SELECT * FROM produtos ORDER BY nome";
                    $stmt = $dao->conn->query($sql);
                    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/produtos/lista.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'create':
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/produtos/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'save':
                    $produto = new Produto(null, $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['estoque'], null);
                    $dao->create($produto);
                    $_SESSION['msg'] = "Produto salvo com sucesso!";
                    header("Location: index.php?page=produtos&action=list");
                    break;
                
                case 'edit':
                    $sql = "SELECT * FROM produtos WHERE id = ?";
                    $stmt = $dao->conn->prepare($sql);
                    $stmt->execute([$id]);
                    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
                    require __DIR__ . "/views/cabecalho.php";
                    require __DIR__ . "/views/produtos/form.php";
                    require __DIR__ . "/views/rodape.php";
                    break;
                
                case 'update':
                    $produto = new Produto($id, $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['estoque'], null);
                    $dao->update($produto);
                    $_SESSION['msg'] = "Produto atualizado com sucesso!";
                    header("Location: index.php?page=produtos&action=list");
                    break;
                
                case 'delete':
                    $dao->delete($id);
                    $_SESSION['msg'] = "Produto excluído com sucesso!";
                    header("Location: index.php?page=produtos&action=list");
                    break;
            }
            break;
        
        default:
            require __DIR__ . "/views/cabecalho.php";
            echo "<h1>Página não encontrada</h1>";
            require __DIR__ . "/views/rodape.php";
    }
} catch (Exception $e) {
    echo "<div style='color:red; padding:20px;'>Erro: " . $e->getMessage() . "</div>";
}
?>
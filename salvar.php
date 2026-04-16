<?php
require 'conexao.php';
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido.");
}
$produto = trim($_POST['produto']);
$marca = trim($_POST['marca']);
$quantidade = trim($_POST['quantidade']);
$valor_compra = trim($_POST['valor_compra']);
$valor_venda = trim($_POST['valor_venda']);

if (empty($produto) || empty($marca) || empty($quantidade) || empty($valor_compra)) {
    die("Preencha todos os campos.");
}
try {
    $sql = "INSERT INTO produtos 
    (produto, marca, quantidade, valor_compra, valor_venda) 
    VALUES (:produto, :marca, :quantidade, :valor_compra, :valor_venda)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':produto' => $produto,
        ':marca' => $marca,
        ':quantidade' => $quantidade,
        ':valor_compra' => $valor_compra,
        ':valor_venda' => $valor_venda
    ]);
    $sucesso = true;
} catch (PDOException $e) {
    $sucesso = false;
    $erro = "Erro ao salvar.";
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Resultado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 text-center">
<?php if($sucesso): ?>
<div class="alert alert-success">
Produto cadastrado com sucesso!
</div>
<?php else: ?>
<div class="alert alert-danger">
<?php echo $erro; ?>
</div>
<?php endif; ?>
<a href="index.php" class="btn btn-primary mt-3">Voltar</a>
</div>
</div>
</body>
</html>
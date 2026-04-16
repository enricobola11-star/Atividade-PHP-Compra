<?php
$produto = $_POST['produto'];
$marca = $_POST['marca'];
$quantidade = $_POST['quantidade'];
$valor_compra = $_POST['valor_compra'];

if (empty($produto) || empty($marca) || empty($quantidade) || empty($valor_compra)) {
    die("Preencha todos os campos!");
}

$valor_venda = $valor_compra * 1.30;
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Confirmar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow">
<h3>Confirme os dados</h3>
<p><strong>Produto:</strong> <?php echo $produto; ?></p>
<p><strong>Marca:</strong> <?php echo $marca; ?></p>
<p><strong>Quantidade:</strong> <?php echo $quantidade; ?></p>
<p><strong>Valor Compra:</strong> R$ <?php echo $valor_compra; ?></p>
<p><strong>Valor Venda (+30%):</strong> R$ <?php echo number_format($valor_venda,2); ?></p>
<div class="d-flex gap-2 mt-3">

<form action="salvar.php" method="POST">
<input type="hidden" name="produto" value="<?php echo $produto; ?>">
<input type="hidden" name="marca" value="<?php echo $marca; ?>">
<input type="hidden" name="quantidade" value="<?php echo $quantidade; ?>">
<input type="hidden" name="valor_compra" value="<?php echo $valor_compra; ?>">
<input type="hidden" name="valor_venda" value="<?php echo $valor_venda; ?>">
<button class="btn btn-success">Cadastrar no Banco</button>
</form>

<form action="index.php" method="GET">
<input type="hidden" name="produto" value="<?php echo $produto; ?>">
<input type="hidden" name="marca" value="<?php echo $marca; ?>">
<input type="hidden" name="quantidade" value="<?php echo $quantidade; ?>">
<input type="hidden" name="valor_compra" value="<?php echo $valor_compra; ?>">
<button class="btn btn-warning">Voltar</button>
</form>
</div>
</div>
</div>
</body>
</html>
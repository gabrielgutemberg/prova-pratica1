<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Folha de Pagamento</title>
	<link rel="stylesheet" href="assets/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">

    <h1>Calcular Folha de Pagamento</h1>
    <img src="assets/dinheiro.webp" alt="Dinheiro" width="100"><br>
    <p>
    <strong>Descontos aplicados:</strong><br>
    Imposto de Renda (IR): 11%<br>
    INSS: 8%<br>
    Sindicato: 2%
    </p>
    <form method="POST">

        <label class = "bonito">Nome do Funcionário:</label><br>
        <input type="text" name="nome" required><br><br>

        <label class = "bonito">Salário Bruto:</label><br>
        <input type="number" name="salario" step="0.01" required><br>
        <br>
        <button type="submit">Calcular</button>

    </form>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $salario = $_POST["salario"];

    $imposto = $salario * 0.11;
    $inss = $salario * 0.08;
    $sindicato = $salario * 0.02;

    $descontos = $imposto + $inss + $sindicato;
    $salariofinal = $salario - $descontos;

    $resultado = "
        <h3>Resultado:</h3>
        Nome: $nome <br>
        Salário bruto: R$ $salario <br>
        Salário final: R$ $salariofinal <br>
        <img src='assets/edelric.webp' width='120'>
    ";
    echo $resultado; 
    }
    ?>



</div>

</body>
</html>
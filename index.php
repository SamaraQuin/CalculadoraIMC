<?php
function calcularIMC($peso,$altura)
{
    return $peso/($altura * $altura);
}
if ($_SERVER ["REQUEST_METHOD"] == "POST"){
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];
    $resultado = calcularIMC($peso,$altura);
    }
?>

<form method="POST">
    Peso <input type="PESO" name="peso" required><br>
    Altura <input type="ALTURA" name="altura" required><br>

    <input type="submit">
</form>

<li>
    Resultado:
    <?php
    if (isset($resultado)) {
        echo $resultado;
    }
    ?>
</li>
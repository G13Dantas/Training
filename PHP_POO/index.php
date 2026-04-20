<body>
    <?php
    include_once 'Pessoa.php';
    $p = new Pessoa();
    $p ->   nome = "João";
    $p -> sobrenome = "Silva";

    echo "Nome: " . $p -> nome . "<br>";
    ?>
</body>
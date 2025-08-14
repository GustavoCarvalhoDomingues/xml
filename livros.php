<?php 
$xml = simplexml_load_file("livros.xml") or die("Erro ao carregar o arquivo XML.");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Livros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>📚 Catálogo de Livros</h1>

<div class="catalogo">
<?php
foreach ($xml->livro as $livro) {
    echo "<div class='livro'>";
    echo "<img src='" . $livro->imagem . "' alt='Capa de " . $livro->titulo . "'>";
    echo "<div class='info'>";
    echo "<h2>" . $livro->titulo . "</h2>";
    echo "<p><strong>Autor:</strong> " . $livro->autor . "</p>";
    echo "<p><strong>Ano:</strong> " . $livro->ano . "</p>";
    echo "<p><strong>Gênero:</strong> " . $livro->genero . "</p>";
    echo "<p><strong>ISBN:</strong> " . $livro->isbn . "</p>";
    echo "</div>";
    echo "</div>";
}
?>
</div>

</body>
</html>

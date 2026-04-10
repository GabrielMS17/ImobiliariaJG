<h2>Lista de Cidades</h2>

<?php foreach ($cidades as $cidade): ?>
    
    ID: <?= $cidade->id ?> <br>
    Nome: <?= $cidade->nome ?> <br>
    Estado: <?= $cidade->estado ?> <br>
    <hr>

<?php endforeach; ?>
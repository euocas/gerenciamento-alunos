<?php
session_start();

// Inicializa array
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = [];
}

// FUNÇÕES
function calcularMedia($n1, $n2) {
    return ($n1 + $n2) / 2;
}

function situacao($media, $faltas) {
    $frequencia = 100 - ($faltas * 2); // simples (cada falta = 2%)
    
    if ($media >= 7 && $frequencia >= 75) {
        return "Aprovado";
    } else {
        return "Reprovado";
    }
}

// CADASTRAR
if (isset($_POST['cadastrar'])) {
    $_SESSION['alunos'][] = [
        'matricula' => $_POST['matricula'],
        'nome' => $_POST['nome'],
        'n1' => $_POST['n1'],
        'n2' => $_POST['n2'],
        'faltas' => $_POST['faltas']
    ];
}

// EXCLUIR
if (isset($_GET['excluir'])) {
    unset($_SESSION['alunos'][$_GET['excluir']]);
}

// BUSCAR
$busca = null;
if (isset($_POST['buscar'])) {
    foreach ($_SESSION['alunos'] as $aluno) {
        if ($aluno['matricula'] == $_POST['matricula_busca']) {
            $busca = $aluno;
        }
    }
}

// MÉTRICAS
$total = count($_SESSION['alunos']);
$soma = 0;
$maior = null;
$menor = null;

foreach ($_SESSION['alunos'] as $a) {
    $media = calcularMedia($a['n1'], $a['n2']);
    $soma += $media;

    if ($maior === null || $media > $maior) $maior = $media;
    if ($menor === null || $media < $menor) $menor = $media;
}

$mediaGeral = $total > 0 ? $soma / $total : 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema de Alunos</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<h1>Gerenciamento de Alunos</h1>

<h2>Cadastrar</h2>
<form method="POST">
    <input type="text" name="matricula" placeholder="Matrícula" required>
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="number" step="0.1" name="n1" placeholder="Nota 1" required>
    <input type="number" step="0.1" name="n2" placeholder="Nota 2" required>
    <input type="number" name="faltas" placeholder="Faltas" required>
    <button name="cadastrar">Cadastrar</button>
</form>

<h2>Buscar</h2>
<form method="POST">
    <input type="text" name="matricula_busca" placeholder="Matrícula">
    <button name="buscar">Buscar</button>
</form>

<?php if ($busca): ?>
<p>Encontrado: <?= $busca['nome'] ?></p>
<?php endif; ?>

<h2>Lista</h2>
<table>
<tr>
    <th>Matrícula</th>
    <th>Nome</th>
    <th>Média</th>
    <th>Situação</th>
    <th>Ações</th>
</tr>

<?php foreach ($_SESSION['alunos'] as $i => $a): 
    $media = calcularMedia($a['n1'], $a['n2']);
?>
<tr>
    <td><?= $a['matricula'] ?></td>
    <td><?= $a['nome'] ?></td>
    <td><?= number_format($media, 1) ?></td>
    <td><?= situacao($media, $a['faltas']) ?></td>
    <td>
        <a href="?excluir=<?= $i ?>">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>Estatísticas</h2>
<p>Total de alunos: <?= $total ?></p>
<p>Média geral: <?= number_format($mediaGeral, 1) ?></p>
<p>Maior média: <?= $maior ?></p>
<p>Menor média: <?= $menor ?></p>

<h2>Aprovados</h2>
<ul>
<?php foreach ($_SESSION['alunos'] as $a):
    $m = calcularMedia($a['n1'], $a['n2']);
    if (situacao($m, $a['faltas']) == "Aprovado"):
?>
<li><?= $a['nome'] ?></li>
<?php endif; endforeach; ?>
</ul>

<h2>Reprovados</h2>
<ul>
<?php foreach ($_SESSION['alunos'] as $a):
    $m = calcularMedia($a['n1'], $a['n2']);
    if (situacao($m, $a['faltas']) == "Reprovado"):
?>
<li><?= $a['nome'] ?></li>
<?php endif; endforeach; ?>
</ul>

</body>
</html>
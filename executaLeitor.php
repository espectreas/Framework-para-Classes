<?php

require_once "LeitorSQL.php";

$leitor = new LeitorSQL("framework.sql");

echo "<pre>";

echo "<h2>Tabelas</h2>";

$arrayTabelas = $leitor->getTabelas();
print_r($arrayTabelas);

echo "<hr>";

echo "<h2>Atributos da tabela:</h2>";

foreach($arrayTabelas as $tabela)
{
    print_r($leitor->getAtributos("$tabela"));
    echo "<br><br><br>";
}

$pasta = "modelo/";
if (!is_dir($pasta))
{
    mkdir($pasta, 0777, true);
}

echo "<hr>";

foreach($arrayTabelas as $tabela)
{
    $leitor->criarClasse("modelo/", ucfirst($tabela), $leitor->getAtributos($tabela));
}
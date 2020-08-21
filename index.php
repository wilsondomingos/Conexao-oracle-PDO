<?php
require_once('config.php');

$pessoa=new Pessoa("Wilson Domingos","wilson.md@hotmail.com","1988");
/*
$pessoa->loadById(6);
echo $pessoa;
*/
//$lista=Pessoa::getLista();
//var_dump (($lista));

//$searh=Pessoa::seach("WIL");
//echo json_encode($searh);

//$pessoa->login("Flavia","flav");
//var_dump($pessoa);

//$pessoa->setNome("Filo");
//$pessoa->setEmail("filo@hotmal.com");
//$pessoa->setSenha("filo88");
$pessoa->insert();
$lista=Pessoa::getLista();
$pessoa->loadById(3);
$pessoa->loadById(4);
$pessoa->loadById(5);

//$pessoa->update("Felgueira e Silva","Felgueira88");
//$pessoa->deletar();
var_dump (($pessoa));
echo"================================";
var_dump (($pessoa));
echo"================================";
var_dump (($lista));
?>
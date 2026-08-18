<?php

require "Gato.php";

$cat1 = new Gato();

$cat1->nome = "Dionísio";
$cat1->raca = "Shorthair";
$cat1->cor = "Laranja";
$cat1->idade = 4;
$cat1->peso = 4.300;
$cat1->vacinado = false;

echo $cat1->nome . "<br>";
$cat1->miar();
$cat1->comer();
 $cat1->tomarVacina();
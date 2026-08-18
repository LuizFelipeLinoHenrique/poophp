<?php

class Gato
{
    public $nome;
    public $raca;
    public $cor;
    public $idade;
    public $peso;
    public $vacinado;

    public function miar()
    {
        echo "Miau..." . "<br>";
    }

    public function comer()
    {
        echo "Comendo..." . "<br>";
    }

    public function dormir()
    {
        echo "Comendo..." . "<br>";
    }

    public function tomarVacina()
    {
        echo "Sendo Vacinado..." . "<br>";
        $this->vacinado = true;
        echo "Vacinado! <br>";
    }
}

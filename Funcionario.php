<?php

class funcionario
{
    public string $nome;
    public int $idade;
    public string $setor;
    public int $salario;
    public int $rg;
    public int $cpf;

    public function receberSalario()
    {
        $this->salario -= 200; // INSS
        echo "Salário Líquido: R$" . $this->salario;
    }

    public function receberAumento(int $aumento)
    {
        $this->salario += $aumento;
        echo "Novo Salário: R$" . $this->salario;
    }
}

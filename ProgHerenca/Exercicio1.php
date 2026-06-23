<?php

class Funcionario {
    public $nome;
    public $salario;

    public function calcularBonus() {
        return $this->salario * 0.10;
    }
}

class Gerente extends Funcionario {

}

class Desenvolvedor extends Funcionario {

}

$g = new Gerente();
$g->nome = "João";
$g->salario = 20000;

$d = new Desenvolvedor();
$d->nome = "Maria";
$d->salario = 8000;

echo "Nome: " . $g->nome . "<br>";
echo "Cargo: Gerente<br>";
echo "Bônus: " . $g->calcularBonus() . "<br><br>";

echo "Nome: " . $d->nome . "<br>";
echo "Cargo: Desenvolvedor<br>";
echo "Bônus: " . $d->calcularBonus();

?>
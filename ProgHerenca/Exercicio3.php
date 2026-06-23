<?php

class Funcionario {
    public $nome;
    public $salario;

    public function calcularBonus() {
        return $this->salario * 0.10;
    }

    public function exibirDados() {
        echo "Funcionário: " . $this->nome . "<br>";
    }
}

class Gerente extends Funcionario {
    public function calcularBonus() {
        return $this->salario * 0.20;
    }

    public function exibirDados() {
        echo "Funcionário: " . $this->nome . " (Gerente)<br>";
    }
}

class Desenvolvedor extends Funcionario {
    public function calcularBonus() {
        return $this->salario * 0.15;
    }

    public function exibirDados() {
        echo "Funcionário: " . $this->nome . " (Desenvolvedor)<br>";
    }
}

?>
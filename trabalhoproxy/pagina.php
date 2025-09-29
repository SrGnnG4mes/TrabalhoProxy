<?php
interface Servico {
    public function executar();
}

class ServicoReal implements Servico {
    public function executar() {
        echo "Serviço real sendo executado!<br>";
    }
}

class ServicoProxy implements Servico {
    private $usuario;

    public function __construct($usuario) {
        $this->usuario = $usuario;
    }

    public function executar() {
        if ($this->usuario == "admin") {
            (new ServicoReal())->executar();
        } else {
            echo "Acesso negado para {$this->usuario}<br>";
        }
    }
}

// Teste
$normal = new ServicoProxy("joao");
$normal->executar(); // nega
$admin = new ServicoProxy("admin");
$admin->executar();  // executa

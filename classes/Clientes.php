<?php

class Clientes
{
    private int $id;
    private string $nome;
    private string $cpf;

    function __construct(int $id = 0, string $nome = '', string $cpf = '')
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->cpf = $cpf;
    }

    public function getId(){
        return $this->id;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getCpf(){
        return $this->cpf;
    }

    public function obterClientes(){
        return $clientes = [
            new Clientes(1,"Erick","000.000.000-00"),
            new Clientes(2,"fulano","111.111.111-00"),
            new Clientes(3,"Relma","223.121.222-00"),
            new Clientes(4,"Zig","446.654.318-00"),
        ];
    }
}
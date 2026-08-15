<?php

    class ContaBancaria {

        public string $titular;
        public float $saldo;

        public function __construct(string $titular, float $saldoInicial = 0) {
            $this->titular = $titular;
            $this->saldo = $saldoInicial;
        } 

        // Métodos
        // Saque
        public function sacar(float $valor): bool {
            if ($valor <= $this->saldo) {
                $this->saldo -= $valor;
                return true;
            }
            return false;
        }

        // Depósito
        public function depositar(float $valor): void {
            $this->saldo += $saldo;
        }

    }
    $contaDev = new ContaBancaria("DevMenthors", 67.67);

    // $contaDev->titular = "DevMenthors";
    // $contaDev->saldo = 100.000.000;

    echo "Conta da {$contaDev->titular}: {$contaDev->saldo}";
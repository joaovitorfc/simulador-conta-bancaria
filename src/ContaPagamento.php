<?php

namespace Unimar\Poo;

use Unimar\Poo\ContaBancaria;

class ContaPagamento extends ContaBancaria
{
    public function sacar(float $valor): bool
    {
        $debito = $this->debitarValor($valor);

        if (!$debito) {
            echo "Não foi possível sacar R$ $valor. Saldo insuficiente.\n";
            return false;
        }

        echo "Saque de R$ $valor feito com sucesso!\n";
        return true;
    }

    public function depositar(float $valor): void
    {
        $this->creditarValor($valor);
        echo "Depósito no valor de R$ $valor realizado com sucesso!\n";
    }

    public function pagarBoleto(string $linhaDigitavel, float $valor): bool
    {
        echo "Pagando o boleto $linhaDigitavel no valor de R$ $valor... ";

        $debito = $this->debitarValor($valor);

        if (!$debito) {
            echo "Não foi possível pagar o boleto no valor de R$ $valor. Saldo insuficiente.\n";
            return false;
        }

        echo "Pagamento realizado.\n";
        return true;
    }
}

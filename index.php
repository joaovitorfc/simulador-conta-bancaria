<?php

require_once 'vendor/autoload.php';

use Unimar\Poo\ContaCorrente;
use Unimar\Poo\ContaPagamento;
use Unimar\Poo\Pessoa;

$joao = new Pessoa("00011122233", "João", "Silva");
$contaDoJoao = new ContaCorrente($joao, 1400);

$neide = new Pessoa("11122233344", "Neide", "Trancoso");
$contaDaNeide = new ContaCorrente($neide, 9530);

$felipe = new Pessoa("11122233333", "Felipe", "Silva");
$contaDoFelipe = new ContaCorrente($felipe, 2007);

$andressa= new Pessoa("99122233333", "Andressa", "Silva");
$contaDaAndressa = new ContaCorrente($andressa, 2307);

$contaSecundariaDaAndressa = new ContaCorrente($andressa, 1500);
//// 
$leonardo= new Pessoa("99122230333", "Leonardo", "Santos");
$contaDoLeonardo = new ContaPagamento($leonardo, 5307);
// ---

echo $contaDoJoao->retornarDados();
echo "\n---------\n";
echo $contaDaNeide->retornarDados();
echo "\n";
echo $contaDoFelipe->retornarDados();
echo "\n";
echo $contaDaAndressa->retornarDados();
echo "\n";
echo $contaDoLeonardo->retornarDados();
echo "\n";

$linhaDigitavel = "001 9 0500 9 5 4014481606 9 0680935031 4 3 3737 0000000100";
$contaDaNeide->pagarBoleto($linhaDigitavel, 100.0);

$contaDaNeide->transferir($contaDoJoao, 953.12);

$contaDoJoao->sacar(150);

$contaDaNeide->depositar(312.98);

$contaDaAndressa->transferir($contaSecundariaDaAndressa, 200);
$contaSecundariaDaAndressa->transferir($contaDoFelipe, 100);

echo "\n---------\n";
echo $contaDoJoao->retornarDados();
echo "\n---------\n";
echo $contaDaNeide->retornarDados();
echo "\n";
echo $contaDoFelipe->retornarDados();
echo "\n";
echo $contaDaAndressa->retornarDados();
echo "\n";
echo $contaDoLeonardo->retornarDados();
echo "\n";
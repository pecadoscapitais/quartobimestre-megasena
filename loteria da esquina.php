<?php

function menu(): void {

    $continuar = true;

    do {
        print("\n-------> LOTERIA DA ESQUINA <-------\n");
        print("\nEscolha uma loteria:\n");
        print("1 - Mega Sena\n");
        print("2 - Quina\n");
        print("3 - Lotomania\n");
        print("4 - Lotofácil\n");
        print("0 - Sair\n");
        print("Opção: ");

        $opcao = trim(readline());

        switch ($opcao) {
            case "1":
                print("Você escolheu apostar na Mega Sena!\n");
                megasena();
                break;

            case "2":
                print("Você escolheu apostar na Quina!\n");
                quina();
                break;

            case "3":
                print("Você escolheu apostar na Lotomania!\n");
                lotomania();
                break;

            case "4":
                print("Você escolheu apostar na Lotofácil!\n");
                lotofacil();
                break;

            case "0":
                print("Você saiu.\n");
                $continuar = false;
                break;

            default:
                print("Opção inválida.\n");
        }

    } while ($continuar == true);
}

/* -------------------- FUNÇÃO QUE GERA NÚMEROS -------------------- */

function gerarNumeros(int $qtd, int $limite): array {

    $sorteados = [];

    while (count($sorteados) < $qtd) {
        $n = rand(1, $limite);

        if (!in_array($n, $sorteados)) {
            $sorteados[] = $n;
        }
    }

    sort($sorteados);
    return $sorteados;
}

/* -------------------- MEGA SENA -------------------- */

function megasena(): void {

    $qtdApostas = (int) readline("Quantas apostas deseja gerar? ");

    $qntdDezenas = (int) readline("Quantas dezenas por aposta? (6 a 20) ");

    if ($qntdDezenas < 6 || $qntdDezenas > 20) {
        print("Quantidade inválida! Deve ser entre 6 e 20.\n");
        return;
    }

    $valor = tabelaMega()[$qntdDezenas];
    $total = 0;

    for ($i = 1; $i <= $qtdApostas; $i++) {
        $aposta = gerarNumeros($qntdDezenas, 60);
        print("Aposta $i: ");
        print_r($aposta);
        $total += $valor;
    }

    print("Valor por aposta: R$ $valor\n");
    print("Total gasto: R$ $total\n");
}

/* -------------------- QUINA -------------------- */

function quina(): void {

    $qtdApostas = (int) readline("Quantas apostas deseja gerar? ");
    $qntd = (int) readline("Quantas dezenas? (5 a 15) ");

    if ($qntd < 5 || $qntd > 15) {
        print("Quantidade inválida!\n");
        return;
    }

    $valor = tabelaQuina()[$qntd];
    $total = 0;

    for ($i = 1; $i <= $qtdApostas; $i++) {
        $aposta = gerarNumeros($qntd, 80);
        print("Aposta $i: ");
        print_r($aposta);
        $total += $valor;
    }

    print("Valor por aposta: R$ $valor\n");
    print("Total gasto: R$ $total\n");
}

/* -------------------- LOTOMANIA -------------------- */

function lotomania(): void {

    print("Lotomania sempre usa 50 dezenas!\n");

    $qtdApostas = (int) readline("Quantas apostas deseja gerar? ");

    $valor = 2.50; // valor fixo
    $total = 0;

    for ($i = 1; $i <= $qtdApostas; $i++) {
        $aposta = gerarNumeros(50, 100);
        print("Aposta $i: ");
        print_r($aposta);
        $total += $valor;
    }

    print("Valor por aposta: R$ $valor\n");
    print("Total gasto: R$ $total\n");
}

/* -------------------- LOTOFÁCIL -------------------- */

function lotofacil(): void {

    $qtdApostas = (int) readline("Quantas apostas deseja gerar? ");
    $qntd = (int) readline("Quantas dezenas? (15 a 20) ");

    if ($qntd < 15 || $qntd > 20) {
        print("Quantidade inválida!\n");
        return;
    }

    $valor = tabelaLotofacil()[$qntd];
    $total = 0;

    for ($i = 1; $i <= $qtdApostas; $i++) {
        $aposta = gerarNumeros($qntd, 25);
        print("Aposta $i: ");
        print_r($aposta);
        $total += $valor;
    }

    print("Valor por aposta: R$ $valor\n");
    print("Total gasto: R$ $total\n");
}

/* -------------------- TABELAS DOS PREÇOS -------------------- */

function tabelaMega(): array {
    return [
        6 => 5.00, 7 => 35.00, 8 => 140.00, 9 => 420.00, 10 => 1050.00,
        11 => 2310.00, 12 => 4620.00, 13 => 8580.00, 14 => 15015.00,
        15 => 25025.00, 16 => 40040.00, 17 => 61880.00, 18 => 92820.00,
        19 => 135660.00, 20 => 193800.00
    ];
}

function tabelaQuina(): array {
    return [
        5 => 2.50, 6 => 15.00, 7 => 52.50, 8 => 140.00, 9 => 315.00,
        10 => 630.00, 11 => 1155.00, 12 => 1980.00, 13 => 3185.00,
        14 => 4890.00, 15 => 7324.00
    ];
}

function tabelaLotofacil(): array {
    return [
        15 => 3.00, 16 => 48.00, 17 => 408.00, 18 => 2448.00,
        19 => 11628.00, 20 => 46512.00
    ];
}

menu();

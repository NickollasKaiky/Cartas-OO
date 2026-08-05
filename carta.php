<?php

class Carta{
    private int $num;
    private string $name;

    public function __construct(int $num, string $name)
    {
        $this -> num = $num;
        $this -> name = $name; 
    }

        public function getNum(): int
    {
        return $this->num;
    }
 
    public function getName(): string
    {
        return $this->name;
    }
}

$cartas = [new Carta (1, "Ás"),
           new Carta (2, "Dois"),
           new Carta (3, "Três"),
           new Carta (4, "Quatro"),
           new Carta (5, "Cinco"),
           new Carta (6, "Seis"),
           new Carta (7, "Sete")];

$sorteada = array_rand($cartas);

$pontos = 100;

print "▄▖ ▌▘  ▘  ▌   ▌\n▌▌▛▌▌▌▌▌▛▌▛▌█▌▌\n▛▌▙▌▌▚▘▌▌▌▌▌▙▖▖
               \n\n";
while (true) {
    for ($i=0; $i < sizeof($cartas); $i++) { 
        print $i+1 . "\n _____\n|" . $cartas[$i] -> getNum() . "    |\n|     |\n|  ♠  |\n|     |\n|____" . $cartas[$i] -> getNum() ."|\n";
        print "\n";
    }

    $chute = readline("Digite o número da carta: ");

    if ($chute == $cartas[$sorteada] -> getNum()) {
        print "\033c\nVocê Ganhou!!!\n";
        if ($pontos < 0) {
            $pontos = 0;
        }
        print "Pontos: " . $pontos . "\n";
        die;
    }
    else{
        print "\033cVocê errou :(\n
        Tente Novamente\n";
        $pontos -= 14;
    }
}
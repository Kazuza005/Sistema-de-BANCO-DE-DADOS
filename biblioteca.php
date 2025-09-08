<?php
// Nome: João Vitor Caixeta
// Disciplina: Tópicos Especiais I
// APS Nº 1 - Programação Orientada a Objetos em PHP
class Livro {
    private $titulo;
    private $autor;
    private $emprestado;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->emprestado = false;
    }

    public function emprestar() {
        if (!$this->emprestado) {
            $this->emprestado = true;
            echo "O livro '{$this->titulo}' foi emprestado.<br>";
        } else {
            echo "O livro '{$this->titulo}' já está emprestado.<br>";
        }
    }

    public function devolver() {
        if ($this->emprestado) {
            $this->emprestado = false;
            echo "O livro '{$this->titulo}' foi devolvido.<br>";
        } else {
            echo "O livro '{$this->titulo}' já está disponível.<br>";
        }
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function estaEmprestado() {
        return $this->emprestado;
    }
}
$livros = [
    new Livro("A Menina que Roubava Livros", "Markus Zusak"),
    new Livro("Sapiens: Uma Breve História da Humanidade", "Yuval Noah Harari"),
    new Livro("O Alquimista", "Paulo Coelho")
];

foreach ($livros as $livro) {    
    $opcao = rand(1, 3);
    switch ($opcao) {
        case 1:
            $livro->emprestar();
            break;
        case 2:
            $livro->devolver();
            break;
        case 3:
            echo "Nenhuma ação realizada no livro '{$livro->getTitulo()}'.<br>";
            break;
        default:
            echo "Opção inválida.<br>";
    }
}
echo "<h2>Relatório de livros:</h2>";
foreach ($livros as $livro) {
    echo "Título: " . $livro->getTitulo() . "<br>";
    echo "Autor: " . $livro->getAutor() . "<br>";
    if ($livro->estaEmprestado()) {
        echo "Situação: Emprestado<br><br>";
    } else {
        echo "Situação: Disponível<br><br>";
    }
}
?>

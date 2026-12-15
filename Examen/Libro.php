<?php
class Libro
{
    private $contenido;
    private $portada;
    private $titulo;
    private $autor;
    private $indice;
    private $numCapitulos;
    private $numPags;
    private $contraPortada;

    public function __construct($contenido, $portada, $titulo, $autor, $indice, $numCapitulos, $numPags, $contraPortada)
    {
        $this->contenido = $contenido;
        $this->portada = $portada;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->indice = $indice;
        $this->numCapitulos = $numCapitulos;
        $this->contenido = $contenido;
        $this->numPags = $numPags;
        $this->contraPortada = $contraPortada;
    }
    public function __destruct()
    {
       echo "Destructor de libre <br>";
    }

    public function getContenido(){
        return $this->contenido;
    }
    public function getPortada(){
        return $this->portada;
    }
    public function getTitulo(){
        return $this->titulo;
    }
    public function getAutor(){
        return $this->autor;
    }
    public function getIndice(){
        return $this->indice;
    }
    public function getNumCapitulos(){
        return $this->numCapitulos;
    }
    public function getNumPags(){
        return $this->numPags;
    }
    public function getContraPortada(){
        return $this->contraPortada;
    }
}

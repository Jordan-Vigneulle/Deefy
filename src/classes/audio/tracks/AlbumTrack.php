<?php
declare(strict_types = 1);
namespace iutnc\deefy\audio\tracks;

require_once 'vendor/autoload.php';

class AlbumTrack extends AudioTrack{

    protected String $album;
    protected int $numero;

    public function __construct(String $titre, String $chemin, String $nom, int $numero){
        parent:: __construct($titre,$chemin);
        $this->album = $nom;
        $this->numero = $numero;
    }

    public function __toString() : String {
        return json_encode(get_object_vars($this));
    }

} 
<?php
declare(strict_types = 1);
namespace iutnc\deefy\audio\tracks;
use iutnc\deefy\exception\InvalidPropertyNameException;
use iutnc\deefy\exception\InvalidPropertyValueException;

 class AudioTrack {

    protected String $titre;
    protected ?String $auteur = null;
    protected ?String $date = null;
    protected ?String $genre = null;
    protected ?int $duree = null;
    protected String $chemin;
     private int $id;

     function __construct(String $titre, String $chemin){
        $this ->titre = $titre;
        $this ->chemin = $chemin;
    }

    public function __get(String $att):mixed{
        try{
            if (property_exists($this, $att)) 
                return $this->$att;
            throw new InvalidPropertyNameException("$att: invalid property");
        }catch (InvalidPropertyNameException $e){
            print($e->getMessage());
        }
        return null;
    }

    public function __set(String $att, mixed $value): void {
    if ($att === "duree") {
        if (!is_int($value) || $value <= 0) {
            throw new InvalidPropertyValueException("$att: invalid value");
        }
        $this->duree = $value;
    } elseif (property_exists($this, $att)) {
        $this->$att = $value;
    }
}

     public function setID(int $lastInsertId)
     {
         $this->id = $lastInsertId;
     }

     public function getID()
     {
         return $this->id;
     }

 }
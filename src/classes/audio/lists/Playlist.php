<?php
declare(strict_types = 1);

namespace iutnc\deefy\audio\lists;

use iutnc\deefy\audio\tracks\AudioTrack;
require_once 'vendor/autoload.php';

class Playlist extends AudioList {
    public function __construct(string $nom, array $tab = []) {
        parent::__construct($nom, $tab);
    }

    public function ajouterPiste(AudioTrack $a): void {
        $this->listeAudio[] = $a;
        $this->duree += $a->duree ?? 0;
        $this->nbPistes = count($this->listeAudio);
    }

    public function supprimerPiste(AudioTrack $a): void {
        if (isset($this->listeAudio) && $a != null) {
            foreach ($this->listeAudio as $k => $v) {
                if ($v === $a) {
                    unset($this->listeAudio[$k]);
                }
            }
            $this->listeAudio = array_values($this->listeAudio);
            $this->nbPistes = count($this->listeAudio);
//            $this->duree = $this->duree - 1; TODO : La durée n'est pas encore implémenter
        }
    }

    public function findAudioTrack(string $a) : ?AudioTrack {
        if (isset($this->listeAudio)) {
            foreach ($this->listeAudio as $k => $v) {
                if ($v->__get('titre') === $a) {
                    return $this->listeAudio[$k];
                }
            }
        }
        return null;
    }

    public function ajouterTabPiste(array $a): void {
        $this->listeAudio[] = $a;
        $this->duree += $a->duree ?? 0;
        $this->nbPistes = count($this->listeAudio);
    }

    public function __toString(): string {
        $res  = "<h3>Playlist : {$this->nom}</h3>";
        $res .= "Nombre de pistes dans la playlist : " . count($this->listeAudio) .'<br>';
        $res .= "<h4>Pistes :</h4>";

        foreach ($this->listeAudio as $v) {
            if ($v !== null) {
                $src = "src/audio/".$v->chemin;
                $res .= "<div style='margin-bottom: 15px;'>";
                $res .= "<strong>{$v->titre}</strong><br>";
                $res .= "<audio controls style='width:300px;'>
                            <source src='{$src}' type='audio/mpeg'>
                            Votre navigateur ne supporte pas la lecture audio.
                         </audio>";
                $res .= "</div>";
            }
        }
        return $res;
    }

    public function setID(int $lastInsertId)
    {
        $this->id = $lastInsertId;
    }

    public function getID()
    {
        return $this->id;
    }

    public function getTrack(){
        return $this->listeAudio;
    }

    public function getNbpiste(){
        return $this->nbPistes;
    }

}

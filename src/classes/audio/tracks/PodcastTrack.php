<?php

declare(strict_types = 1);
namespace iutnc\deefy\audio\tracks;
require_once 'vendor/autoload.php';

class PodcastTrack extends AudioTrack{

        function __construct(String $t,string $chem){
            parent::__construct($t,$chem);
        }

        function getName(){
            return $this->titre;
        }

}
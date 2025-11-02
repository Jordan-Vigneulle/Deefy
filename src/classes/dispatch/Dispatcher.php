<?php


namespace iutnc\deefy\dispatch;

use iutnc\deefy\action as a;
require_once 'vendor/autoload.php';


class Dispatcher{

    private string $action;

    public function __construct(string $s){
        $this->action = $s;
    }

    public function run(){
        $html = "";
        switch($this->action){
            case 'playlist':
                $html = (new a\DisplayPlaylistAction())->execute();
                break;
            case 'add-user':
                $html = (new a\AddUserAction())->execute();
                break;
            case 'connexion':
                $html = (new a\ConnectionUserAction())->execute();
                break;
            case 'add-playlist':
                $html = (new a\AddPlaylistAction())->execute();
                break;
            case 'add-track':
                $html = (new a\AddPodcastTrackAction())->execute();
                break;
            case 'display-action':
                $html = (new a\DisplayPlaylistActionbd())->execute();
                break;
            case 'delete-track':
                $html = (new a\DeleteTrack())->execute();
                break;
            case 'delete-playlist':
                $html = (new a\DeletePlaylistAction())->execute();
                break;
            default:
                $html = (new a\DefaultAction())->execute();
                break;
        }
        $this->renderPage($html);
    }


    public function renderPage(string $s): void{
        echo <<<Limite
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="src/style/css/style.css">
        <title>Deefy</title>
    </head>
    <body>
        <header>
            <a href="." id="none"><h1>Deefy</h1></a>
            <nav>
                <ul>
                    <li><a href=".">Accueil</a></li>
                    <li><a href="?action=display-action">Mes Playlist</a></li>
                    <li><a href="?action=add-user">Inscription</a></li>
                    <li><a href="?action=connexion">Connexion</a></li>
                    <li><a href="?action=playlist">Playlist</a></li>
                    <li><a href="?action=add-playlist">Ajouter Playlist</a></li>
                    <li><a href="?action=add-track">Ajouter Track</a></li>
                    <li><a href="?action=delete-track">Supprimer Track</a></li>
                    <li><a href="?action=delete-playlist">Supprimer Playlist</a></li>
                </ul>
            </nav>
        </header>
        <main>
            {$s}
        </main>
        <footer>
            <img id="deefy" src="src/style/image/deefylogo.png" alt="Deefy logo">
            <p>&copy; 2025 Deefy - Tous droits réservés</p>
        </footer>
    </body>
    </html>
    Limite;
    }


}
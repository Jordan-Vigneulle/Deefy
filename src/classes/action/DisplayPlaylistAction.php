<?php

namespace iutnc\deefy\action;
use iutnc\deefy\audio\lists\Album;
use iutnc\deefy\audio\tracks\AlbumTrack;
require_once 'vendor/autoload.php';

/*
 * Affichage de la playlist en session.
 *
 * */
class DisplayPlaylistAction extends Action
{

    public function __invoke(): string
    {
        if ($_SERVER['HTTP_METHOD'] == 'GET') {
            return "<div id=titleaction>Display Playlist Action : </div>";
        } else {
            return "";
        }
    }

    public function execute(): string
    {
        session_start();
        // Verification si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour effectuer cette action.</div>";
        }
        if (isset ($_SESSION['playlist'])) {
            $playlist = unserialize($_SESSION['playlist']);
            return $playlist->__toString();
        } else {
            return "<div class='message-info'>Aucune playlist trouvée dans votre session.</div>";
        }
    }
}
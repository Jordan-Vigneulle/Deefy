<?php
namespace iutnc\deefy\action;
use iutnc\deefy\audio\lists\Album;
use iutnc\deefy\audio\lists\AudioList;
use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\render\AlbumTrackRenderer;
use iutnc\deefy\repository\DeefyRepository;

require_once 'vendor/autoload.php';

/*
 * Classe permettant la création d'une playlist
 *
 * */
class AddPlaylistAction extends Action{
    public function execute(): string{
        session_start();
        // Verification si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour effectuer cette action.</div>";
        }
        if($_SERVER['REQUEST_METHOD'] === 'GET') {
            // Affichage du formulaire
            return <<<HTML
                    <form method="post" action="?action=add-playlist">
                    <div id="titleaction">Nom de la playlist :</div>
                        <input type="text" name="name" placeholder="Name">
                        <br>
                        <br>
                        <input type="submit" value="Ajouter la playlist">
                    </form>
                    HTML;
        }
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = filter_var($_POST['name'] , FILTER_SANITIZE_SPECIAL_CHARS) ;
            $tab[] = null;
            // Création de l'objet playlist
            $playlist = new Playlist($nom,$tab);
            // Sauvegarde dans la base de données
            $r = DeefyRepository::getInstance();
            $pl = $r->saveEmptyPlaylist( $playlist );
            // La met en session
            $_SESSION['playlist'] = serialize($pl);
            return <<<HTML
                <p>$nom est crée.</p>
            HTML;
        }
        return "";
    }
}
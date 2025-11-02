<?php
namespace iutnc\deefy\action;

use iutnc\deefy\repository\DeefyRepository;

require_once 'vendor/autoload.php';


/*
 * Classe permettant de supprimer un musique de la playlist courante
 *
 * */
class DeleteTrack extends Action{
    public function execute(): string{
        session_start();
        // Verification si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour effectuer cette action.</div>";
        }
        if(!isset($_SESSION['playlist'])){
            return "<div class='message-info'>Aucune playlist trouvée pour votre compte.</div>";

        }
        if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['playlist'])) {
            $pl = unserialize($_SESSION['playlist']);
            return <<<HTML
                    <form method="post" action="?action=delete-track">
                    <div id="titleaction">Supprimer Track</div>
                        {$pl->__toString()}
                        <input type="text" name="name" placeholder="Name">
                        <br>
                        <br>
                        <input type="submit" value="Enlever playlist">
                    </form>
                    HTML;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['playlist'])){
            $nom = filter_var($_POST['name'] , FILTER_SANITIZE_SPECIAL_CHARS);
            $r = DeefyRepository::getInstance();
            $res = $r->deleteTrack($nom);
            return <<<HTML
                <p>$res</p>
            HTML;
        }
        return "";
    }
}
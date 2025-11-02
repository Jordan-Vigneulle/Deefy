<?php
namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\repository\DeefyRepository;


require_once 'vendor/autoload.php';


/*
 * Classe permettant de crée des musiques qui sont ajouté directement dans la playlist courante.
 *
 * */
class AddPodcastTrackAction extends Action {
    public function execute(): string {
        session_start();
        // Verification si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour effectuer cette action.</div>";
        }
        if ($this->http_method === 'GET') {
            // Affichage du formulaire
            return <<<HTML
                <form method="POST" action="?action=add-track" enctype="multipart/form-data">
                    <div id="titleaction">Ajouter une piste de podcast</div>
                    <input type="text" name="nomPiste" placeholder="Nom de la piste" required><br>
                    <input type="file" name="fichier" accept="audio/mpeg" required><br>
                    <button type="submit">Ajouter la track</button>
                </form>
            HTML;
        }
        else {
            $nom_piste = filter_var($_POST['nomPiste'], FILTER_SANITIZE_STRING);
            $file = $_FILES['fichier'];
            // Verification si il n'y a pas d'erreur dans l'upload
            if ($file['error'] !== UPLOAD_ERR_OK) {
                return "Erreur lors de l'upload du fichier.";
            }
            // Vérification si il c'est bien un fichier .mp3
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($ext !== 'mp3') {
                return "Le fichier doit être un MP3 valide.";
            }

            // Lien vers le fichier audio.

            $uploadDir = __DIR__ . '/../../audio/';

            // Nom du fichier
            $name = $nom_piste . '.mp3';

            // Chemin d'accès
            $chemin = $uploadDir . $name;
            // Verification si il y'a une playlist en session
            if (!isset($_SESSION['playlist'])) {
                return "Aucune playlist trouvée en session.";
            }

            // Déplacer le fichier dans le chemin audio.
            if (!move_uploaded_file($file['tmp_name'], $chemin)) {
                return "Impossible de déplacer le fichier uploadé.";
            }
            // Vérifie si il n'y a pas deux fois le même titre dans une même playlist
            $playlist = unserialize($_SESSION['playlist']);
            if ($playlist->getNbpiste() !== 0) {
                foreach ($playlist->getTrack() as $track) {
                    if ($track !== null && $track->__get('titre') === $nom_piste) {
                        return "La piste ne peut pas être créée : nom identique.";
                    }
                }
            }
            // Ajout de la musique dans la playlist
            $audiotrack = new PodcastTrack($nom_piste, $name);
            $playlist->ajouterPiste($audiotrack);
            $r = DeefyRepository::getInstance();
            $r->savePiste( $audiotrack );
            $_SESSION['playlist'] = serialize($playlist);
            return "La piste '{$nom_piste}' a été ajoutée à la playlist.";
        }
    }
}

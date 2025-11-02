<?php

namespace iutnc\deefy\action;

use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\audio\lists\Playlist;

require_once 'vendor/autoload.php';

/*
 * Affichage de tout les playlist sauvegarder dans la BD. et ajoute la possibilité de la mettre en courante
 * */
class DisplayPlaylistActionbd extends Action {

    public function execute(): string
    {
        session_start();

        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour afficher vos playlists.</div>";
        }

        try {
            $repo = DeefyRepository::getInstance();
            $sorti = false;
            $playlists = $repo->findPlaylistsByUserEmail($_SESSION['user']);
            if (isset($_GET['playlist_id'])) {
                $id = intval($_GET['playlist_id']);
                $data = $repo->findPlaylistById($id);
                if ($data) {
                    foreach ($playlists as $playlist) {
                        if ($playlist->getId() === $data->getId()) {
                            $sorti = true;
                            break;
                        }
                    }
                    if($sorti === false){
                        return "<div class='message-info'>Le playlist n'existe pas !</div>";
                    }else{
                        $p = new Playlist($data->nom);
                        $p->setId($data->getId());
                        $tracks = $data->getTrack();
                        foreach ($tracks as $track) {
                            $p->ajouterPiste($track);
                        }
                        $_SESSION['playlist'] = serialize($p);
                    }
                }
            }
            $html = '<link rel="stylesheet" href="src/style/css/style.css">';
            $html .= "<div class='playlist-container'>";
            $html .= "<h2 id='titleaction'>Vos playlists :</h2>";

            if (empty($playlists)) {
                $html .= "<div class='message-info'>Aucune playlist trouvée pour votre compte.</div>";
            } else {
                $html .= "<div class='playlist-grid'>";

                foreach ($playlists as $playlist) {
                    $id = $playlist->getId();
                    $html .= "<div class='playlist-card'>";
                    $html .= "<h3>{$playlist->nom}</h3>";
                    $html .= "<p>" . count($playlist->getTrack()) . " pistes</p>";
                    $html .= "<div class='card-actions'>";
                    $html .= "<a href='?action=display-action&playlist_id={$id}' class='btn-view-playlist'>Mettre en courante</a>";
                    $html .= "</div>";
                    $html .= "</div>";
                }
                $html .= "</div>";
            }

            if (isset($_SESSION['playlist'])) {
                $pl = unserialize($_SESSION['playlist']);
                $html .= "<div class='current-playlist'>Playlist courante : " . $pl->nom . "</div>";
            }


            $html .= "</div>";
            return $html;

        } catch (\Exception $e) {
            return "<div class='message-info'>Erreur : {$e->getMessage()}</div>";
        }
    }

    /*
 * Pour des raisons de logique, pour faire une liste cliquable nous ne somme pas passé pour un get / post.
 * Nous avons pris cette solution pour nous aider un maximum lors de notre code.
 * */
}
<?php

namespace iutnc\deefy\action;

use iutnc\deefy\repository\DeefyRepository;

require_once 'vendor/autoload.php';

/*
 * Classe permettant de supprimer une playlist de la base de données.
 *
 * */
class DeletePlaylistAction extends Action {

    public function execute(): string
    {
        session_start();
        // Verification si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            return "<div class='message-info'>Vous devez être connecté pour effectuer cette action.</div>";
        }

        try {
            $delete = false;
            $repo = DeefyRepository::getInstance();
            $playlists = $repo->findPlaylistsByUserEmail($_SESSION['user']);
            // Verification si il y'a playlist_id= dans l'URL
            if (isset($_GET['playlist_id'])) {
                $id = intval($_GET['playlist_id']);
                $data = $repo->findPlaylistById($id);
                if ($data) {
                    //Vérification si la playlist choisi est de l'utilisateur
                    foreach ($playlists as $pl) {
                        if ($pl->getID() === $data->getID()) {
                            $repo->deletePlaylist($pl);
                            $delete = true;
                            break;
                        }
                    }if($delete === false){
                        //Message d'erreur si il ne lui appartient pas / existe pas
                        return "<div class='message-info'>Le playlist n'existe pas !</div>";
                    }else{
                        // Suppression
                        $playlists = $repo->findPlaylistsByUserEmail($_SESSION['user']);
                    }
                }
            }

            // Affichage les playlist de l'utilisateur
            $html = "<div class='playlist-container'>";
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
                    $html .= "<a href='?action=delete-playlist&playlist_id={$id}' class='btn-delete-playlist'>Supprimer</a>";
                    $html .= "</div>";
                    $html .= "</div>";
                }
                $html .= "</div>";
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
     *
     * */
}
<?php
namespace iutnc\deefy\action;

/*
 * Classe pour le cas de l'acceuil.
 *
 * */
class DefaultAction extends Action{

    public function execute(): string
    {
        return '<br><br><br>Bienvenue sur <strong>Deefy</strong> !<br><br> Une application web entièrement réalisée par Léandre Aimé–Cabocel et Jordan Vigneulle.<br><br> Toutes les fonctionnalités sont opérationnelles à vous d’essayer !<br><br> Inscrivez-vous, connectez-vous (vous pouvez bien évidemment vous déconnecter ! Si vous êtes connecté, retournez sur la page de connexion : le formulaire aura changé).<br><br> Ajoutez des musiques, jouez des playlists, modifiez vos playlists d’utilisation ou supprimer !<br><br>Faites ce que vous voulez, quand vous le voulez.<br><br><br> Bienvenue sur <strong>Deefy</strong> !';
    }


}

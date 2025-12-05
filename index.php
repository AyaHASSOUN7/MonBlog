<?php
require('Controleur.php');

try {

    if (isset($_GET['action'])) {

        if ($_GET['action'] == 'billet') {

            if (isset($_GET['id'])) {

                $idBillet = intval($_GET['id']);

                if ($idBillet != 0) {
                    billet($idBillet); // afficher le billet demandé
                } else {
                    throw new Exception("Identifiant de billet non valide");
                }

            } else {
                throw new Exception("Identifiant de billet non défini");
            }

        } else {
            throw new Exception("Action non valide");
        }

    } else {
        // action par défaut : afficher la page d'accueil
        accueil();
    }

} catch (Exception $e) {
    // afficher la page d'erreur avec le message
    erreur($e->getMessage());
}

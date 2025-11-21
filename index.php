<?php 

// Chargement des données
require 'Modele.php'; 
$billets = getBillets(); 


// Affichage 
require 'vueAccueil.php';
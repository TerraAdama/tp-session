<?php
// TODO 1: Démarrer la session
session_start();

// TODO 2: Vider le panier
$_SESSION['panier'] = [];

// TODO 3: Rediriger vers la page du panier
header('Location: ../panier.php');
exit();

<?php 
    $titre = "Mon Blog - " . $billet['titre']; 
?>

<?php ob_start(); ?>

<article>
    <header>
        <h1 class="titreBillet"><?= $billet['titre'] ?></h1>
        <time><?= $billet['date'] ?></time>
    </header>

    <p><?= $billet['contenu'] ?></p>
</article>

<hr />

<header>
    <h1 id="titreReponses">Réponses à <?= $billet['titre'] ?></h1>
</header>

<?php foreach ($commentaires as $commentaire): ?>
    <p><strong><?= $commentaire['auteur'] ?></strong> dit :</p>
    <p><?= $commentaire['contenu'] ?></p>
<?php endforeach; ?>

<?php 
    $contenu = ob_get_clean();
    require 'gabarit.php'; 
?>

<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT * FROM `livre` ORDER BY dateajout DESC LIMIT 3");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$livres = $stmt->fetchAll();
$nombreLivres = count($livres);
?>

<div id="carouseldelivre" class="carousel slide w-100">
  <div class="carousel-inner">
    <?php foreach ($livres as $poslivre => $livre): ?>
      <div class="carousel-item <?php if ($poslivre == 0) { echo 'active'; } ?>">
        <img
          src="covers/<?=($livre->photo) ?>"
          class="d-block w-100"
          alt="<?=($livre->titre) ?>">
      </div>
    <?php endforeach; ?>
  </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouseldelivre" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouseldelivre" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Suivant</span>
    </button>
</div>
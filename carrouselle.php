    <?php
    require_once('connexion.php');
    $stmt = $connexion->prepare("SELECT * FROM `livre` ORDER BY dateajout DESC LIMIT 3");
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();
    $livres = $stmt->fetchAll();
    ?>

<div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
	<div class="carousel-inner">
		<?php foreach ($livres as $index => $livre): ?>
			<div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
				<img src="covers/<?= htmlspecialchars($livre->photo, ENT_QUOTES, 'UTF-8') ?>" class="d-block w-100" alt="<?= htmlspecialchars($livre->titre, ENT_QUOTES, 'UTF-8') ?>">
			</div>
		<?php endforeach; ?>
	</div>
	<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
		<span class="carousel-control-prev-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Precedent</span>
	</button>
	<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
		<span class="carousel-control-next-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Suivant</span>
	</button>
</div>
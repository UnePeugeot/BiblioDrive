<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT Titre FROM `livre`");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$titres = $stmt->fetchAll();
?>


<!-- <a href=> -->

<nav class="navbar bg-dark container-fluid" data-bs-theme="dark">
  <div class="container-fluid">
    <form class="d-flex w-100" role="search" >
      <input class="form-control " type="search" placeholder="Search" aria-label="Search"/>
      
      
      
      
      
      
      <button class="btn btn-success" type="submit">Panier</button>
    </form>
  </div>
</nav>

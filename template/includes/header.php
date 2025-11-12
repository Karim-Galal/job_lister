<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Lister</title>
  <link rel="stylesheet" href="<?php echo $css ?>/all.min.css?v=1.0">
  <link rel="stylesheet" href="<?php echo $css ?>/jumbotron.css">
  <link rel="stylesheet" href="<?php echo $css ?>/bootstrap.min.css">
  <!-- Bootswatch Superhero Theme -->
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/superhero/bootstrap.min.css" rel="stylesheet"> -->
  <!-- Bootswatch flaty Theme -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.2/flatly/bootstrap.min.css">
  <!-- Bootswatch darkly Theme -->
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.2/darkly/bootstrap.min.css"> -->


  <link rel="stylesheet" href="<?php echo $css ?>/main.css">
</head>
<body>
<div class="container mb-5">
      <div class="header mb-5 d-flex justify-content-between align-items-center">
        <h3 class="text-muted"><?= SITE_TITLE ?></h3>
        <nav>
          <ul class="nav nav-pills ">
            <li role="presentation " class="active"><a class="p-1 m-1 " href="index.php">Home</a></li>
            <li role="presentation "><a  class="p-1 m-1 " href="create.php">Create Listing</a></li>
          </ul>
        </nav>
      </div>

      <?php  displayMsg() ?>


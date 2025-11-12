<?php


$incRout = 'includes'.DIRECTORY_SEPARATOR;

$css = 'layout'.DIRECTORY_SEPARATOR.'CSS';
$JS = 'layout'.DIRECTORY_SEPARATOR.'JS';

include $incRout.'header.php';


// echo '<br>kkkkkkkkkkkkkkkkkk<br>';
// echo $job-> id;
// echo '<br>kkkkkkkkkkkkkkkkkk<br>';

// echo $test;
// echo $projectTitle;
// echo '------------<br>';
// echo '<pre>';
// print_r( $job);
// echo '<pre>';
// echo '------------<br>';
?>
<div class="job-data">

  <h2 class="page-header"> <?= ucwords( $job-> job_title )?></h2>
  <div class="location fs-4"> <?= $job-> location ?></div>
  <small class="info">Posted by <strong><?= $job-> contact_user ?> </strong> on  <?= $job-> DATE ?> </small>
  <p class="lead mt-2"><?= $job-> description ?> </p>
  <ul class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Company: <?= $job-> company ?>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Salary: <?= $job-> salary ?>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Contact Email: <?= $job-> contact_email ?>
  </li>
</ul>
<br><br>
<a href="<?php echo (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !='')? $_SERVER['HTTP_REFERER'] : 'index.php'; ?>">Go Back</a>
</div>
<br> <br>
<div class="well bg-light p-3 rounded">
  <a href="edit.php?id=<?= $job->id ?>" class="btn btn-secondary">edit</a>

  <form action="job.php" method="POST" style="display: inline;">
    <input type="hidden" name="del_id" value="<?= $job-> id ?>">
    <input type="submit" class="btn btn-danger" value="Delete">
  </form>
</div>
<?php
// echo $_SERVER['HTTP_REFERER'];
include $incRout.'footer.php';
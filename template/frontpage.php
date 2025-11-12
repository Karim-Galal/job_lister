<?php

$incRout = 'includes'.DIRECTORY_SEPARATOR;

$css = 'layout'.DIRECTORY_SEPARATOR.'CSS';
$JS = 'layout'.DIRECTORY_SEPARATOR.'JS';

include $incRout.'header.php';


?> 



      <div class="jumbotron mb-4 p-3 ">
        <h1>Find A Job</h1>
        <form action="index.php" method="GET" class="mb-3">
          <!-- <select name="categories" class="form-control" id="">

          </select> -->
          <div class="px-lg-5 py-3">
            <select class="form-select" id="exampleSelect1" class="form-control" name="category"  >
              <option value="0">Choose a category</option>
              <?php 
              foreach($categories as $cat) {
              ?>
                <option value="<?= $cat-> id ?>"><?= $cat-> name ?> </option>
                
              <?php
              }
              ?>
            </select>
          </div>
          <input type="submit" class="btn btn-lg btn-success" value="FIND">
        </form>
      </div>
      
      <?php
      if (isset($title)) echo "<h3> Jobs in <strong> $title </strong> </h3>";
      
    foreach ($allJobs as $job) {
    ?>
      <div class="row marketing align-items-center">
        <div class="col-md-10">
          <h4><?= $job->job_title ?></h4>
          <p> <?= $job->description ?></p>
        </div>
        <div class="col-md-2 text-end"><a href="job.php?id=<?= $job-> id ?>" class="btn btn-primary">view</a></div>
      </div>
      <?php
    }
      ?>

</div>

<?php
include $incRout.'footer.php';
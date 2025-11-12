<?php

$incRout = 'includes' . DIRECTORY_SEPARATOR;

$css = 'layout' . DIRECTORY_SEPARATOR . 'CSS';
$JS = 'layout' . DIRECTORY_SEPARATOR . 'JS';

include $incRout . 'header.php';
?>
<div class="create-listing ">
  <h2 class="page-header mb-3">Edit Job Listing</h2>
  <form method="POST" action="edit.php?id=<?= $job-> id?>" class="border border-success rounded p-3 pb-5">
    <fieldset>
      <div class="form-group">
        <label for="title" class="form-label mt-4"> Job Title</label>
        <input type="text" name="job_title" value="<?= $job-> job_title ?>" require class="form-control" id="title" aria-describedby="job title" placeholder="Enter Job Title">
      </div>
      <div class="form-group">
        <label for="select" class="form-label mt-4">Job Category</label>
        <select class="form-select" id="select" class="form-control" name="category">
          <option value="0">Choose a category</option>
          <?php
          foreach ($categories as $cat) {
          ?>
            <option <?php if ($cat-> id == $job-> category_id) echo'selected'; ?> value="<?= $cat->id ?>">
              <?= $cat->name ?> 
            </option>

          <?php
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label for="description" class="form-label mt-4">Description </label>
        <textarea type="text" name="description"  require class="form-control" id="description" aria-describedby="job description" placeholder="Enter description"> <?= $job-> description  ?> </textarea>
      </div>
      <div class="form-group">
        <label for="contact_user" class="form-label mt-4"> Contact User</label>
        <input type="text" name="contact_user" value="<?= $job->contact_user?>" class="form-control" id="contact_user" aria-describedby="contact user" placeholder="Enter Contact User">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1" class="form-label mt-4">Email address</label>
        <input type="email" name="contact_email" value="<?= $job-> contact_email ?>" require class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
      </div>

      <div class="form-group">
        <label for="company" class="form-label mt-4">company </label>
        <input type="text" name="company" value="<?= $job-> company ?>" class="form-control" id="company" aria-describedby="company" placeholder="company">
      </div>

      <div class="form-group">
        <label for="location" class="form-label mt-4">Location </label>
        <input type="text" name="location" value="<?= $job-> location ?>" class="form-control" id="location" aria-describedby="location" placeholder="Enter location">
      </div>
      <div class="form-group mb-3">
        <label for="salary" class="form-label mt-4">Salary </label>
        <input type="text" name="salary" value="<?= $job-> salary ?>" class="form-control" id="salary" aria-describedby="salary" placeholder="Enter Salary">
      </div>

      <button type="submit" class="btn btn-primary">Edit</button>
    </fieldset>
  </form>

</div>



<?php
include $incRout . 'footer.php';

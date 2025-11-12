<?php 

include_once 'config'.DIRECTORY_SEPARATOR.'init.php';

$projectTitle = 'Job Lister';
// echo $test;

$job = new Jobs();

$template = new Template('template'.DIRECTORY_SEPARATOR.'frontpage.php');

$category = isset($_GET['category']) ? $_GET['category'] : null;

if ($category && $category != 0) {

  $template-> allJobs = $job -> getByCategory($category);

  $template -> title = $job -> getCategory($category) -> name;
  
} else {
  
  $template-> allJobs = $job -> getAllJobs();
}


// $template-> allJobs = $job -> getAllJobs();
$template-> categories = $job-> getCategories();

echo $template;

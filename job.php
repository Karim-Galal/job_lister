<?php 

include_once 'config'.DIRECTORY_SEPARATOR.'init.php';

$projectTitle = 'Job Lister';
// echo $test;
$job = new Jobs();


if ($_SERVER['REQUEST_METHOD'] == 'POST' ) {

  $del_id = $_POST['del_id'];



  if ( $job-> delete($del_id)) {
   
    redirect('index.php', 'Job deleted','success');
  } else   redirect('index.php', 'Job wasn\'t deleted','error');

} 



$template = new Template('template'.DIRECTORY_SEPARATOR.'job-single.php');


$job_id = isset($_GET['id']) ? $_GET['id'] : null;

$template-> job = $job -> getJob($job_id);


echo $template;
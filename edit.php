<?php

include_once 'config'.DIRECTORY_SEPARATOR.'init.php';


$job_id = isset($_GET['id']) ? $_GET['id'] : null;

$job = new Jobs();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $data = [];

  

  // $data['job_id'] = $_POST[$job_id];
  $data['job_title'] = $_POST['job_title'];
  $data['category_id'] = $_POST['category'];
  $data['contact_email'] = $_POST['contact_email'];
  $data['description'] = $_POST['description'];
  $data['contact_user'] = $_POST['contact_user'];
  $data['company'] = $_POST['company'];
  $data['salary'] = $_POST['salary'];
  $data['location'] = $_POST['location'];



  if($job-> update($job_id, $data)) {

    redirect('index.php','Your Job has been updated','success');
  }else {
    
    redirect('index.php','Something went wrong','error');
  }


}

$template = new Template('template'.DIRECTORY_SEPARATOR.'job-edit.php');


$template-> job = $job -> getJob($job_id);;
$template-> categories = $job-> getCategories();



echo $template;

<?php 
// custom redirect function
function redirect($page = false , $msg = null, $status = null) {

  $location = (is_string($page)) ? $page :$_SERVER['SCRIPT_NAME'];

  // check for msg
  if ($msg != null) $_SESSION['message'] = $msg;
  
  // check for status
  if ($status != null) $_SESSION['message_status'] = $status;

  header("location: $location");
  exit();
}

function displayMsg( ) {
  
  if (! empty($_SESSION['message'])) {

    $msg = $_SESSION['message'];

    $msg_status =  $_SESSION['message_status'];

    if ($msg_status == 'error'){
      echo "<div class='alert alert-dismissible alert-danger> $msg ";
      echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button> </div>';
    } else {
      echo "<div class='alert  alert-dismissible alert-success'>  $msg ";
      echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button> </div>';
    } 
    
    unset($_SESSION['message']);
    unset($_SESSION['message_status']);

  } else echo '';
} 
?>

    
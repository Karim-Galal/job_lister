<?php
session_start();

require_once 'config.php';
// require_once '..'.DIRECTORY_SEPARATOR.'helpers'.DIRECTORY_SEPARATOR.'helpers';
require_once 'helpers'.DIRECTORY_SEPARATOR.'helpers.php';


spl_autoload_register(function($class) {
  
  require 'lib'.DIRECTORY_SEPARATOR.$class.'.php';
});


$test = 'adfeinbqeoi3499999323';
// routs

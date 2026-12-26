<?php

function enregistrerErreur($e){


$date = date('Y-m-d H:i:s');

$message = "[". $date . "] " . $e->getMessage() .PHP_EOL;

error_log(

$message,
3,
__DIR__ . "/../logs/errors.logs"
);


}
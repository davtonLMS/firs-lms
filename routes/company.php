<?php
use Illuminate\Support\Facades\Route;

include_once('hr_routes.php');
include_once('staff_routes.php');

Route::any('/delete/{model}/{id}', 'DeleteController@index');

?>

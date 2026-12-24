<?php
require 'blade.php';
 
echo $blade->run('escape', ['text' => '<b>Ram</b>']);

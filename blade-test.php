<?php
require __DIR__ . '/vendor/autoload.php';


use eftec\bladeone\BladeOne;


$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache');
echo $blade->run('hello', ['name' => 'Blade']);

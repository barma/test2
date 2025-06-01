<?php

// comment out the following two lines when deployed to production
use app\container\DI;
use Dotenv\Dotenv;

require __DIR__ . '/../bootstrap/env.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

$app = new yii\web\Application($config);
DI::init();
$app->run();

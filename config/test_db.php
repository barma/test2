<?php
$db = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$db['dsn'] = str_replace('yii2basic', 'yii2basic_test', $db['dsn']);

return $db;

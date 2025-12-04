<?php

require "config/autoload.php";

$router = new Router();
$router->handleRequest();

$um = new UserManager();
$um->findAll();



// $u = new User('uaeziC', 'moT', 'rf.uaeziC@moT', 'uaeziCmoT', new DateTime("2025-12-5 10:25:00"), 20);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);
// $um->delete($u);

// $u->setfirstName('Tom');
// $um->update($u);

// $um->findOne(1);
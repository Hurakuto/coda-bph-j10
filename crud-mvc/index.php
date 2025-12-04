<?php
// Application entry point
require 'config/autoload.php';
$r = new Router();
$r->handleRequest($_GET);
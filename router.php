<?php
$request_uri = $_SERVER['REQUEST_URI'];

$path = parse_url($request_uri, PHP_URL_PATH);

$path = ltrim($path, '/');

if (empty($path)) {
  $_GET['views'] = 'login';
  include 'index.php';
  return;
}

if (file_exists(__DIR__ . '/' . $path) && !is_dir(__DIR__ . '/' . $path)) {
  return false;
}

$_GET['views'] = $path;
include 'index.php';

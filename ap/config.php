<?php
session_start();
const DB_HOST='127.0.0.1';
const DB_PORT='3307';
const DB_NAME='ap_portfolio';
const DB_USER='root';
const DB_PASS='';
try {
 $pdo=new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch(PDOException $e){ die('Database connection failed. Import database.sql and check config.php. Error: '.htmlspecialchars($e->getMessage())); }

<?php
require_once __DIR__.'/config.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function is_admin(){return !empty($_SESSION['admin_id']);}
function admin_required(){if(!is_admin()){header('Location: admin/login.php');exit;}}
function slugify($text){$text=strtolower(trim($text));$text=preg_replace('/[^a-z0-9]+/','-',$text);return trim($text,'-')?:'project';}

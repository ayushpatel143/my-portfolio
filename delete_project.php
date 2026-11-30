<?php
require_once '../functions.php';admin_required();
if(isset($_GET['id'])){$s=$pdo->prepare('DELETE FROM projects WHERE id=?');$s->execute([(int)$_GET['id']]);}
header('Location:index.php?deleted=1');exit;

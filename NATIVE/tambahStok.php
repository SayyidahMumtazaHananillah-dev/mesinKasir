<?php
require 'functions.php';

$id = $_GET["id"];
tambahStok($id);

header("Location: index.php");
exit;

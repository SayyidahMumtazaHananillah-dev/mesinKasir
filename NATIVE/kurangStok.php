<?php
require 'functions.php';

$id = $_GET["id"];
kurangStok($id);

header("Location: index.php");
exit;

<?php
$conn = new PDO(
    "mysql:host=mysql;dbname=notes_app","root","root");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
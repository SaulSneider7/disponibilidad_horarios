<?php
require "../app/config/session.php";

session_destroy();

header("Location: index.php");
exit;
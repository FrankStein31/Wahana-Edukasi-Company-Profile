<?php
session_start();
session_destroy();
header('Location: /wahana_edukasi/index.php');
exit;

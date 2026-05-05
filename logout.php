<?php
session_start();
session_unset();
session_destroy();

header("Location: /car-rental-platform/index.php");
exit;

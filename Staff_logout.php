<?php
session_start();
session_unset();
session_destroy();
header("Location: Staff_login.html");
exit();

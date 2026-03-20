<?php
session_start();

// CHỈ logout tài khoản
unset($_SESSION['username']);
unset($_SESSION['user_id']); // nếu có

// KHÔNG session_destroy()
header("Location: home.php");
exit();

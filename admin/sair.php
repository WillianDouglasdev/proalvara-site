<?php
require dirname(__DIR__) . '/inc/auth.php';
logout();
redirect('/admin/login.php');

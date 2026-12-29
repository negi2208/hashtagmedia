<?php
require __DIR__ . '/_init.php';
unset($_SESSION['admin'], $_SESSION['admin_exp']);
session_regenerate_id(true);
redirect(url('admin/index.php'));

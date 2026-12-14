<?php
require_once __DIR__ . '/auth.php';

ait_admin_logout();
header('Location: ' . ait_admin_base_path() . '/login');
exit;

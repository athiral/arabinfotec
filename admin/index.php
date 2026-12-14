<?php
require_once __DIR__ . '/auth.php';

if (ait_admin_is_logged_in()) {
    header('Location: ' . ait_admin_base_path() . '/blogs');
} else {
    header('Location: ' . ait_admin_base_path() . '/login');
}
exit;

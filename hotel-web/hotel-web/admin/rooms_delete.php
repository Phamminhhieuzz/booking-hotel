<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin('../auth/login.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: rooms_manage.php');
    exit();
}
$roomId = (int)$_GET['id'];
$db = getDB();

// Xóa phòng
$db->delete('Room', 'RoomID = ?', [$roomId]);

header('Location: rooms_manage.php');
exit();
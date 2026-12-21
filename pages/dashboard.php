<?php
require_once 'config/session.php';
require_once 'includes/auth-guard.php';

switch($_SESSION['user']['role']){
    case 'mother':  header('Location: mother/profile.php'); break;
    case 'midwife': header('Location: midwife/patients.php'); break;
    case 'admin':   header('Location: admin/dashboard.php'); break;
    default:        session_destroy(); header('Location: ../index.php');
}
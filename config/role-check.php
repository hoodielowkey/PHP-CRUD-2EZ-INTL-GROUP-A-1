<?php
$user_role = $_SESSION['user_role'] ?? '';

$isAdmin = $user_role === 'Admin';
$isDentist = $user_role === 'Dentist';
$isReceptionist = $user_role === 'Receptionist';
$isAssistant = $user_role === 'Assistant';
?>
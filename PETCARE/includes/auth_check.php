<?php
function require_login(){ if (empty($_SESSION['user'])) redirect('auth/login.php'); }
function require_admin(){ require_login(); if ($_SESSION['user']['role'] !== 'ADMIN') redirect('user/dashboard.php'); }
function me(){ return (int)$_SESSION['user']['id']; }

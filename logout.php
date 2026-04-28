<?php
require_once 'sessao.php';

session_unset();
session_destroy();

header('Location: login.php');
exit;
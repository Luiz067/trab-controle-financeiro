<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

if (!isset($_SESSION['transacoes'])) {
    $_SESSION['transacoes'] = [];
}
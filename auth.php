<?php
// helper për autentikim
function isLogged() {
    return !empty($_SESSION['user']);
}
function isAdmin() {
    return isLogged() && $_SESSION['user']['role'] === 'admin';
}
?>
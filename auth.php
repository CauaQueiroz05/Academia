<?php

session_start();

function protegerPagina() {

    if (empty($_SESSION['usuario_logado'])) {

        header("Location: index.php");
        exit();

    }

}
?>
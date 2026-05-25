<?php
// Clase encargada de cerrar la sesión del usuario.
// Borra todas las variables de sesión y destruye la cookie de sesión.
class logout {
    function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();

        $datos_cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $datos_cookie['path'], $datos_cookie['domain'], $datos_cookie['secure'], $datos_cookie['httponly']);
        header('Location: ../index.php');
        exit;
    }
}

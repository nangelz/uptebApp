<?php
// Clase de seguridad que controla el inicio de sesión de usuarios.
// Extiende de User para poder consultar usuarios y verificar credenciales.
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/User.php';

class security_us extends User {
    function __construct() {
        parent::__construct();
    }

    /**
     * Intenta iniciar sesión con usuario y contraseña.
     * Si el usuario es válido, crea datos de sesión y redirige según el rol.
     */
    function login($user, $password) {
        $this->requireDb();
        $users = $this->get_user($user);

        if ($users !== false && $users !== null) {
            $dbpassword = $users['user_password'];
            $dbrole = $users['role_id'];
            $status = $users['status_user'];

            if (password_verify($password, $dbpassword)) {
                $session = new SessionManager();
                $_SESSION['logged'] = true;
                $_SESSION['username'] = $users['username'];
                $_SESSION['userId'] = $users['user_id'];
                $_SESSION['role_id'] = $dbrole;

                if ($dbrole == 1 && $status === 'activo') {
                    header('Location: ../admin/dashboard.php');
                    return true;
                } elseif ($dbrole == 2 && $status === 'activo') {
                    header('Location: ../user/iu.php');
                    return true;
                }

                echo '<script>alert("Usuario inactivo");window.location = "../index.php";</script>';
                return false;
            }

            echo '<script>alert("Contraseña incorrecta");window.location = "../index.php";</script>';
            return false;
        }

        echo '<script>alert("Usuario no encontrado");window.location = "../index.php";</script>';
        return false;
    }

    /**
     * Verifica si el usuario ha superado el límite de intentos de acceso.
     */
    function attemps_limit($username) {
        $this->requireDb();
        $attemps = (int) $this->getAttemps($username);
        $limit = 3;

        if ($attemps >= $limit) {
            echo 'Limite de intentos alcanzado, contactar al Administrador';
            return false;
        }

        $user = $this->get_user($username);
        if ($user && isset($user['user_id'])) {
            $this->setAttemps($user['user_id'], $attemps + 1);
        }

        return true;
    }

    /**
     * Devuelve cuántos intentos de acceso tiene un usuario guardados en seguridad.
     */
    function getAttemps($username) {
        $this->requireDb();
        $sql = 'SELECT attemp FROM security_user sur JOIN users us ON us.user_id = sur.user_id WHERE username = :username';
        $get = $this->pdo->prepare($sql);
        $get->bindValue(':username', $username);
        $get->execute();
        return (int) $get->fetchColumn();
    }

    /**
     * Guarda el número de intentos de acceso fallidos para un usuario.
     */
    function setAttemps($id, $count) {
        $this->requireDb();
        $sql = 'UPDATE security_user SET attemp = :attemp WHERE user_id = :id';
        $setAttemp = $this->pdo->prepare($sql);
        $setAttemp->bindValue(':id', $id, PDO::PARAM_INT);
        $setAttemp->bindValue(':attemp', $count, PDO::PARAM_INT);
        $setAttemp->execute();
        return $setAttemp;
    }
}

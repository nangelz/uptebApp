<?php
require_once __DIR__ . '/roles.php';

/**
 * Class User
 * Operaciones CRUD sobre usuarios y tablas relacionadas.
 * Implementa comprobación de disponibilidad de BD para fallar de forma controlada.
 */
class User extends roles {
    /** @var bool Indica si la conexión a la DB está disponible */
    protected $dbAvailable = true;

    function __construct() {
        // El constructor intenta conectar con la base de datos.
        // Si no se puede conectar, la aplicación sigue funcionando en modo degradado.
        try {
            parent::__construct();
            $this->dbAvailable = $this->dbAvailable && true;
        } catch (PDOException $e) {
            $this->dbAvailable = false;
        }
    }

    /**
     * Verifica disponibilidad DB y lanza RuntimeException en caso contrario.
     * @throws RuntimeException
     */
    protected function requireDb() {
        if (!$this->dbAvailable) {
            throw new RuntimeException('Base de datos no disponible en este entorno.');
        }
    }

    /**
     * Inserta un nuevo usuario en la tabla users.
     */
    function add_user($username, $role, $email, $password) {
        $this->requireDb();
        $sql = 'INSERT INTO users (username, role_id, user_email, user_password) VALUES (:username, :usrole, :email, :uspassword)';
        $addUser = $this->pdo->prepare($sql);
        $addUser->bindValue(':username', $username);
        $addUser->bindValue(':usrole', $role);
        $addUser->bindValue(':email', $email);
        $addUser->bindValue(':uspassword', $password);
        $addUser->execute();
    }

    /**
     * Devuelve el último ID insertado en la base de datos.
     */
    function getId() {
        $this->requireDb();
        return $this->pdo->lastInsertId();
    }

    /**
     * Guarda información adicional del usuario en la tabla info_user.
     */
    function add_infouser($name, $lastname) {
        $this->requireDb();
        $lastId = $this->getId();
        $sql = 'INSERT INTO info_user (user_id, name_us, user_lastname) VALUES (:userid, :nameus, :lastname)';
        $addInfo = $this->pdo->prepare($sql);
        $addInfo->bindValue(':userid', $lastId);
        $addInfo->bindValue(':nameus', $name);
        $addInfo->bindValue(':lastname', $lastname);
        $addInfo->execute();
    }

    /**
     * Asocia preguntas y respuestas de seguridad a un usuario.
     */
    function add_quest($id, $quest1, $quest2, $answer1, $answer2) {
        $this->requireDb();
        $sql = 'INSERT INTO security_user (user_id, quest_1, quest_2, answer_1, answer_2) VALUES (:userid, :quest1, :quest2, :answer1, :answer2)';
        $addsecurity = $this->pdo->prepare($sql);
        $addsecurity->bindValue(':userid', $id, PDO::PARAM_INT);
        $addsecurity->bindValue(':quest1', $quest1);
        $addsecurity->bindValue(':quest2', $quest2);
        $addsecurity->bindValue(':answer1', $answer1);
        $addsecurity->bindValue(':answer2', $answer2);
        $addsecurity->execute();
    }

    function update_Infouser($id, $name, $lastname) {
        $this->requireDb();
        $sql = 'UPDATE info_user SET name_us = :name, user_lastname = :lastname WHERE user_id = :id';
        $updateInfo = $this->pdo->prepare($sql);
        $updateInfo->bindValue(':name', $name);
        $updateInfo->bindValue(':lastname', $lastname);
        $updateInfo->bindValue(':id', $id, PDO::PARAM_INT);
        $updateInfo->execute();
    }

    /**
     * Actualiza los datos de un usuario existente.
     * Si se envía contraseña, se actualiza también la contraseña.
     */
    function update_user($id, $username, $email, $role, $name, $lastname, $password = null) {
        $this->requireDb();
        $sql = 'UPDATE users SET username = :username, user_email = :email, role_id = :role';
        if ($password !== null && $password !== '') {
            $sql .= ', user_password = :password';
        }
        $sql .= ' WHERE user_id = :id';

        $updateUser = $this->pdo->prepare($sql);
        $updateUser->bindValue(':username', $username);
        $updateUser->bindValue(':email', $email);
        $updateUser->bindValue(':role', $role, PDO::PARAM_INT);
        $updateUser->bindValue(':id', $id, PDO::PARAM_INT);

        if ($password !== null && $password !== '') {
            $updateUser->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));
        }

        $updateUser->execute();
        $this->update_Infouser($id, $name, $lastname);
    }

    /**
     * Elimina un usuario de la base de datos.
     */
    function delete_user($id) {
        $this->requireDb();
        $sql = 'DELETE FROM users WHERE user_id = :id';
        $deleteuser = $this->pdo->prepare($sql);
        $deleteuser->bindValue(':id', $id, PDO::PARAM_INT);
        $deleteuser->execute();
    }

    /**
     * Devuelve los datos de un usuario según su nombre de usuario.
     */
    function get_user($username) {
        $this->requireDb();
        try {
            $sql = 'SELECT user_id, username, role_id, user_password, status_user FROM users WHERE username = :username';
            $getuser = $this->pdo->prepare($sql);
            $getuser->bindValue(':username', $username);
            $getuser->execute();
            return $getuser->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw $e;
        }
    }

    /**
     * Devuelve todos los usuarios con su información adicional y su rol.
     */
    function view_users() {
        $this->requireDb();
        $sql = 'SELECT * FROM users AS us JOIN info_user AS inf ON us.user_id = inf.user_id JOIN roles AS rol ON us.role_id = rol.role_id';
        $viewus = $this->pdo->prepare($sql);
        $viewus->execute();
        return $viewus->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cambia el estado del usuario a activo o inactivo.
     */
    function set_status($id, $status) {
        $this->requireDb();
        $sql = 'UPDATE users SET status_user = :status WHERE user_id = :id';
        $updateStatus = $this->pdo->prepare($sql);
        $updateStatus->bindValue(':status', $status);
        $updateStatus->bindValue(':id', $id, PDO::PARAM_INT);
        $updateStatus->execute();
    }

    /**
     * Devuelve el número total de usuarios registrados.
     */
    function get_total_users() {
        $this->requireDb();
        $sql = 'SELECT COUNT(*) FROM users';
        return (int) $this->query($sql)->fetchColumn();
    }

    /**
     * Devuelve los datos de un solo usuario según su ID.
     */
    function view_user($id) {
        $this->requireDb();
        $sql = 'SELECT * FROM users AS us JOIN info_user AS inf ON us.user_id = inf.user_id JOIN roles AS rol ON us.role_id = rol.role_id WHERE us.user_id = :id';
        $viewus = $this->pdo->prepare($sql);
        $viewus->bindValue(':id', $id, PDO::PARAM_INT);
        $viewus->execute();
        return $viewus->fetch(PDO::FETCH_ASSOC);
    }
}

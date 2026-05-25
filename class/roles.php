<?php
require_once __DIR__ . '/../db/conect.php';

/**
 * Class roles
 * Maneja operaciones CRUD sobre la tabla `roles`.
 * La conexión a la BD se inicializa perezosamente y el constructor
 * captura errores para permitir un fallo degradado controlado.
 */
class roles extends Conect {
    protected $roleId;
    protected $code;
    protected $name;
    protected $descripcion;
    /** @var bool Indica si la conexión a la DB está disponible */
    protected $dbAvailable = true;

    function __construct() {
        try {
            parent::__construct();
            $this->dbAvailable = true;
        } catch (PDOException $e) {
            // No detener la ejecución; marcar DB como no disponible
            $this->dbAvailable = false;
        }
    }

    /**
     * Lanza una excepción si la DB no está disponible.
     * @throws RuntimeException
     */
    protected function requireDb() {
        if (!$this->dbAvailable) {
            throw new RuntimeException('Base de datos no disponible en este entorno.');
        }
    }

    function addRole() {
        $this->requireDb();
        $sql = 'INSERT INTO roles (role_code, role_name, role_descripcion) VALUES (:code, :name, :descripcion)';
        $addrole = $this->pdo->prepare($sql);
        $addrole->bindValue(':code', $this->code);
        $addrole->bindValue(':name', $this->name);
        $addrole->bindValue(':descripcion', $this->descripcion);
        $addrole->execute();
    }

    function updateRole() {
        $this->requireDb();
        $sql = 'UPDATE roles SET role_code = :rolecode, role_name = :rolename, role_descripcion = :roledescrip WHERE role_id = :idrole';
        $updaterole = $this->pdo->prepare($sql);
        $updaterole->bindValue(':rolecode', $this->code);
        $updaterole->bindValue(':rolename', $this->name);
        $updaterole->bindValue(':roledescrip', $this->descripcion);
        $updaterole->bindValue(':idrole', $this->roleId, PDO::PARAM_INT);
        $updaterole->execute();
    }

    function deleteRole() {
        $this->requireDb();
        $sql = 'DELETE FROM roles WHERE role_id = :idrole';
        $deleterole = $this->pdo->prepare($sql);
        $deleterole->bindValue(':idrole', $this->roleId, PDO::PARAM_INT);
        $deleterole->execute();
    }

    function getRoles() {
        $this->requireDb();
        $sql = 'SELECT * FROM roles';
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

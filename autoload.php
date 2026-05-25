<?php
$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$appRoot = str_replace('\\', '/', realpath(__DIR__));
$baseUrl = '';
if ($documentRoot !== '' && strpos($appRoot, $documentRoot) === 0) {
    $baseUrl = substr($appRoot, strlen($documentRoot));
}
$baseUrl = rtrim(str_replace('\\', '/', $baseUrl), '/');
define('BASE_URL', $baseUrl === '/' ? '' : $baseUrl);

// Carga la conexión a la base de datos y las clases auxiliares más importantes.
require_once __DIR__ . '/db/conect.php';
require_once __DIR__ . '/functions/security.php';
require_once __DIR__ . '/class/session.php';
require_once __DIR__ . '/class/User.php';
require_once __DIR__ . '/class/security.php';
require_once __DIR__ . '/functions/logout.php';

// Instancias ligeras que no requieren conexión DB
$session = new SessionManager();
$sanity = new Security();

// Proveedor perezoso para `User` — evita instanciar la conexión DB hasta
// que se invoque un método de `User`. Esto permite que la app cargue incluso
// si PDO no está disponible, y que las llamadas fallen con excepciones claras.
class LazyUserProxy {
    private $instance = null;

    public function __call($name, $arguments) {
        if ($this->instance === null) {
            try {
                $this->instance = new User();
            } catch (Exception $e) {
                throw new RuntimeException('No se pudo inicializar el servicio de usuarios.');
            }
        }

        if (!method_exists($this->instance, $name)) {
            throw new BadMethodCallException("Método $name no existe en User");
        }

        return call_user_func_array([$this->instance, $name], $arguments);
    }
}

class LazySecurityProxy {
    private $instance = null;

    public function __call($name, $arguments) {
        if ($this->instance === null) {
            try {
                $this->instance = new security_us();
            } catch (Exception $e) {
                throw new RuntimeException('No se pudo inicializar el servicio de seguridad.');
            }
        }

        if (!method_exists($this->instance, $name)) {
            throw new BadMethodCallException("Método $name no existe en security_us");
        }

        return call_user_func_array([$this->instance, $name], $arguments);
    }
}

class LazyLogoutProxy {
    private $instance = null;

    public function __call($name, $arguments) {
        if ($this->instance === null) {
            $this->instance = new logout();
        }

        if (!method_exists($this->instance, $name)) {
            throw new BadMethodCallException("Método $name no existe en logout");
        }

        return call_user_func_array([$this->instance, $name], $arguments);
    }
}

$users = new LazyUserProxy();
$security = new LazySecurityProxy();
$logout = new LazyLogoutProxy();


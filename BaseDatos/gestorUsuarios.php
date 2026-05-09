<?php
require_once __DIR__ . '/conexion.php';

class GestorUsuarios
{
    private mysqli $bd;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->bd = (new ConexionBD())->getConexion();
            $this->bd->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $error) {
            error_log('DB connection error: ' . $error->getMessage());
            throw new RuntimeException('Error de conexión a base de datos.');
        }
        
    }

    private function normalizar(string $algo): string
    {
        return trim(preg_replace('/\s+/', ' ', $algo)); //recorta espacios y colapsa espacios internos
    }


    public function existePorNombre(string $nombre): bool
    {
        $nombre = $this->normalizar($nombre);

        $sql = 'SELECT 1 FROM Usuario WHERE Nombre = ? LIMIT 1';
        $statement = $this->bd->prepare($sql);
        $statement->bind_param('s', $nombre);//la s es uqe va a ser un string
        $statement->execute();
        $statement->store_result();

        return $statement->num_rows > 0;
    }

    public function getId(string $nombre): ?int
    {
        $nombre = $this->normalizar($nombre);

        $sql = 'SELECT id FROM Usuario WHERE Nombre = ?';
        $statement = $this->bd->prepare($sql);
        $statement->bind_param('s', $nombre);
        $statement->execute();
        $statement->bind_result($id_obtenido);//asocia la col del resultdao al idobtenido

        if ($statement->fetch()) {//extrae una fila del resultado, si no hay devuelve nill 
            return (int)$id_obtenido;
        }
        return null;
    }

    public function agregarUsuario(Usuario $nuevoUsuario): int {
        $contraseniaPlano= $nuevoUsuario->getContrasenia();
        $nombre = $nuevoUsuario->getNombre();
        $nombre = $this->normalizar($nombre);

        if ($nombre === '' || mb_strlen($nombre) > 50) {
            throw new InvalidArgumentException('Nombre inválido.');
        }
        if (mb_strlen($contraseniaPlano) < 3) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 3 caracteres.');
        }

        $hash = password_hash($contraseniaPlano, PASSWORD_DEFAULT);

        $sql = 'INSERT INTO Usuario (Nombre, Contrasenia) VALUES (?, ?)';
        $statement = $this->bd->prepare($sql);
        try {
            $statement->bind_param('ss', $nombre, $hash);
            $statement->execute();
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {//es el error para duplicado si tiene unique 
            
                throw new RuntimeException('El nombre de usuario ya existe.');
            }
            throw $error;
        }
        finally {
            if (isset($statement)) {
            $statement->close();                
            }
        }

        return (int)$this->bd->insert_id;//devcuelve el id del user insertado
    }

    public function eliminarUsuarioPorNombre(string $nombre): bool{
        $nombre = $this->normalizar($nombre);

        $sql = 'DELETE FROM Usuario WHERE Nombre = ?';
        $statement = $this->bd->prepare($sql);
        $statement->bind_param('s', $nombre);
       $statement->execute();
        return $statement->affected_rows > 0;
    }

    public function modificarNombreUser(Usuario $user, string $nuevoNombre): bool{
        $nombreActual = $user-> getNombre();
        $nombreActual = $this->normalizar($nombreActual);
        $nuevoNombre  = $this->normalizar($nuevoNombre);

        if ($nuevoNombre === '' || mb_strlen($nuevoNombre) > 50) {
            throw new InvalidArgumentException('Nuevo nombre inválido.');
        }

        $sql = 'UPDATE Usuario SET Nombre = ? WHERE Nombre = ?';
        $statement = $this->bd->prepare($sql);
        try {
            $statement->bind_param('ss', $nuevoNombre, $nombreActual);
           $statement->execute();
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {
                throw new RuntimeException('El nuevo nombre ya está en uso.');
            }
            throw $error;
        }
            finally {
            if (isset($statement)) {
            $statement->close();                
            }
        }
        return $statement->affected_rows > 0;
    }

    
    public function modificarContrasenia(Usuario $user, string $nuevaContrasenia): bool{
        $nombre= $user->getNombre();
        $nombre = $this->normalizar($nombre);

        if (mb_strlen($nuevaContrasenia) < 8) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres.');
        }

        $hash = password_hash($nuevaContrasenia, PASSWORD_DEFAULT);

        $sql = 'UPDATE Usuario SET Contrasenia = ? WHERE Nombre = ?';
        $statement = $this->bd->prepare($sql);
        $statement->bind_param('ss', $hash, $nombre);
        $statement->execute();

        return $statement->affected_rows > 0;
    }

    
    public function verificarCredenciales(Usuario $user): bool{
        $nombre = $user->getNombre();
        $contrasenia= $user->getContrasenia();
        $nombre = $this->normalizar($nombre);

        $sql = 'SELECT Contrasenia FROM Usuario WHERE Nombre = ?';
         $statement  = $this->bd->prepare($sql);
         $statement->bind_param('s', $nombre);
         $statement->execute();
         $statement->bind_result($hash);
        if ( $statement->fetch() && $hash !== null) {
            return password_verify($contrasenia, $hash);
        }
        
        return false;
    }
}
?>

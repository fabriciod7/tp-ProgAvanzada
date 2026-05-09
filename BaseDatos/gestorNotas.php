<?php
require_once __DIR__ . '/nota.php';
require_once __DIR__ . '/conexion.php';

class GestorNotas
{
    private mysqli $bd;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->bd = (new ConexionBD())->getConexion();
            $this->bd->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $error) {
            error_log('Error al conectar a la bd: ' . $error->getMessage());
            throw new RuntimeException('Error de conexión a base de datos.');
        } 
        
    }


    public function agregarNota(Nota $nuevaNota, int $id):bool{
        $titulo      = trim($nuevaNota->getTitulo());       
        $descripcion = trim($nuevaNota->getDescripcion());
        $color       = trim($nuevaNota->getColor());
        $fechayhora  = trim($nuevaNota->getFechayHora());
        if($titulo === '' || $descripcion === '' || $color === '' || $fechayhora === ''){
            throw new InvalidArgumentException('Parametros inválidos: no pueden estar vacios.');
        }
        if (!DateTime::createFromFormat('Y-m-d H:i:s', $fechayhora)) {
        throw new InvalidArgumentException('Formato de fecha/hora inválido. Debe ser Y-m-d H:i:s.');
        }
        $sql= 'INSERT INTO Nota (Titulo, Descripcion, Color, UsuarioID, Fechayhora) VALUES ( ?,?,?,?,?)';
        $statement = $this->bd->prepare($sql);
        
        try{
            $statement->bind_param('sssis', $titulo, $descripcion, $color, $id, $fechayhora);
            $statement->execute();
            $statement->close();
            return true;
        }catch (mysqli_sql_exception $error){
            error_log('Error al insertar nota: ' . $error->getMessage()); 
            return false;
        }
     
    }

    public function eliminarNota(int $idNota, int $idUsuario) : bool
    {
        $sql = 'DELETE FROM Nota WHERE UsuarioID = ? AND ID = ?';
        $statement = $this->bd->prepare($sql);
        $exito = false;

        try {
            $statement->bind_param('ii', $idUsuario,$idNota);
            $statement->execute();
            $exito = $statement->affected_rows > 0;
        } catch (mysqli_sql_exception $error) {
            $exito = false;
        } finally {
            if (isset($statement) && $statement instanceof mysqli_stmt) {
                $statement->close();
            }
        }

        return $exito;
    }

    public function getAll($id){
        $sql = 'SELECT * FROM Nota WHERE UsuarioID = ?';
        $statement = $this->bd->prepare($sql);

        try{
            $statement-> bind_param('i', $id);
            $statement-> execute();
            $resultado = $statement->get_result();
            $notas = $resultado->fetch_all(MYSQLI_ASSOC);
            $statement->close();
        return $notas;
        }
        catch (mysqli_sql_exception $error){
            $statement->close();
            return [];
        }
    }
    public function getNota($idNota, $idUsuario){
        $sql = 'SELECT Titulo, Descripcion, Color FROM Nota WHERE UsuarioID = ? AND ID = ? LIMIT 1';
        $statement = $this->bd->prepare($sql);
        try{
            $statement->bind_param('ii',$idUsuario,$idNota);
            $statement->execute();
            $resultado = $statement->get_result();
            $nota = $resultado->fetch_assoc();
            $statement->close();
            return $nota;
        } catch (mysqli_sql_exception $error){
            $statement->close();
            return [];
        }
    }
    
    public function getUltimasNotas($id, $cantidad){
        $sql = 'SELECT ID, Titulo, Descripcion, Color, Fechayhora, UltimoUso
            FROM Nota
            WHERE UsuarioID = ?
            ORDER BY COALESCE(UltimoUso, Fechayhora) DESC
            LIMIT ?';
        $statement = $this->bd->prepare($sql);
        try{
            $statement->bind_param('ii', $id, $cantidad);
            $statement->execute();
            $resultado= $statement->get_result();
            $ultimas = $resultado->fetch_all(MYSQLI_ASSOC);
            $statement->close();
            return $ultimas;
        }
        catch (mysqli_sql_exception $error){
            $statement->close();
            return [];
        }
    }
    public function modificarNota($Titulo,$Descripcion, $color, $idNota, $idUsuario)
    {
        $sql = 'UPDATE  Nota SET Titulo = ?, Descripcion = ?, Color = ?, UltimoUso = NOW() WHERE ID = ? AND UsuarioID = ?';
        $statement = $this->bd->prepare($sql);
        $exito = false;
        try{
            $statement->bind_param('sssii',$Titulo,$Descripcion,$color,$idNota, $idUsuario);
            $statement->execute();
            $exito = $statement->affected_rows > 0;
        } catch (mysqli_sql_exception $error){
            $exito = false;
        } finally{
            if (isset($statement) && $statement instanceof mysqli_stmt){
                $statement->close();
            }
        }
        return $exito;
    }

public function getNota_Especifica(int $idNota, int $idUsuario): ?array
{
    $sql = 'SELECT Id, Titulo, Descripcion, Color FROM Nota WHERE UsuarioId = ? AND Id = ? LIMIT 1';
    $statement = $this->bd->prepare($sql);

    try {
        $statement->bind_param('ii', $idUsuario, $idNota);
        $statement->execute();
        $resultado = $statement->get_result();
        $nota = $resultado->fetch_assoc();

        return $nota ?: null;
    } catch (mysqli_sql_exception $error) {
        return null;
    } finally {
        if (isset($statement) && $statement instanceof mysqli_stmt) {
            $statement->close();
        }
    }
}

}
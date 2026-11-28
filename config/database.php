<?php
class Database
{
    // Propiedades: los datos de conexión. "private" = solo se ven dentro de esta clase
    private string $host   = 'localhost';
    private string $dbname = 'dblibreria';
    private string $user   = 'root';
    private string $pass   = '';   // XAMPP: root sin contraseña

    // Método público: se puede llamar desde fuera de la clase
    public function getConnection(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            return new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }
}

?>
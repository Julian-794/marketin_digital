<?php
class User {
    private $conn;
    private $table_name = "usuarios";

    // Propiedades del objeto
    public $id;               // Agregado para corregir error
    public $nombre_completo;
    public $email;
    public $password;         // Contraseña plana (entrada usuario)
    public $password_hash;    // Agregado para corregir error (hash de BD)
    public $rol;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear usuario
    public function registrar() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nombre_completo=:nombre, email=:email, password_hash=:pass, rol=:rol, creado_en=NOW()";

        $stmt = $this->conn->prepare($query);

        // Sanitizar
        $this->nombre_completo = htmlspecialchars(strip_tags($this->nombre_completo));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->rol = 'usuario'; // Default

        // Hash de contraseña
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind
        $stmt->bindParam(":nombre", $this->nombre_completo);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":pass", $password_hash);
        $stmt->bindParam(":rol", $this->rol);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Verificar si email existe
    public function emailExists() {
        $query = "SELECT id_usuario, nombre_completo, password_hash, rol 
                  FROM " . $this->table_name . " 
                  WHERE email = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Asignar valores a las propiedades del objeto
            $this->id = $row['id_usuario'];
            $this->nombre_completo = $row['nombre_completo'];
            $this->password_hash = $row['password_hash']; // Ahora sí existe la propiedad
            $this->rol = $row['rol'];
            return true;
        }
        return false;
    }
}
?>
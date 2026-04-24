<?php

class ZoomUser extends Model {
    
    protected $table = 'zoom_users';

    /**
     * Crear o actualizar un usuario de Zoom
     */
    public function createOrUpdate($data) {
        // Verificar si ya existe
        $existing = $this->db->query(
            "SELECT id FROM {$this->table} WHERE zoom_user_id = ?",
            [$data['zoom_user_id']]
        )->fetch();

        if ($existing) {
            // Actualizar
            return $this->db->query(
                "UPDATE {$this->table} SET 
                    email = ?,
                    first_name = ?,
                    last_name = ?,
                    status = ?,
                    type = ?
                WHERE zoom_user_id = ?",
                [
                    $data['email'],
                    $data['first_name'],
                    $data['last_name'],
                    $data['status'],
                    $data['type'],
                    $data['zoom_user_id']
                ]
            );
        } else {
            // Insertar
            return $this->db->query(
                "INSERT INTO {$this->table} 
                (zoom_user_id, email, first_name, last_name, status, type)
                VALUES (?, ?, ?, ?, ?, ?)",
                [
                    $data['zoom_user_id'],
                    $data['email'],
                    $data['first_name'],
                    $data['last_name'],
                    $data['status'],
                    $data['type']
                ]
            );
        }
    }

    /**
     * Obtener todos los usuarios activos
     */
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'active'
                ORDER BY first_name, last_name";
        
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Buscar usuario por email
     */
    public function findByEmail($email) {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE email = ?",
            [$email]
        )->fetch();
    }
}

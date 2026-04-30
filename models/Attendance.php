<?php

if (!class_exists('Attendance')) {
    class Attendance {
        private $conn;
        public $id;
        public $employee_id;
        public $date;
        public $time_in;
        public $time_out;

        public function __construct($db) {
            $this->conn = $db;
        }

        public function readAll() {
            $sql = "SELECT a.*, e.full_name AS employee_name
                    FROM attendances a
                    LEFT JOIN employees e ON a.id_empleado = e.id
                    ORDER BY a.fecha DESC, a.hora_entrada DESC";
            return $this->conn->query($sql);
        }

        public function readOne() {
            $query = "SELECT * FROM attendances WHERE id = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$this->id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
            $sql = "INSERT INTO attendances (id_empleado, fecha, hora_entrada, hora_salida)
                    VALUES (:employee_id, :date, :time_in, :time_out)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':employee_id' => $this->employee_id,
                ':date' => $this->date,
                ':time_in' => $this->time_in,
                ':time_out' => $this->time_out,
            ]);
        }

        public function update() {
            $sql = "UPDATE attendances
                    SET id_empleado = :employee_id,
                        fecha = :date,
                        hora_entrada = :time_in,
                        hora_salida = :time_out
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':employee_id' => $this->employee_id,
                ':date' => $this->date,
                ':time_in' => $this->time_in,
                ':time_out' => $this->time_out,
                ':id' => $this->id,
            ]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM attendances WHERE id = ?");
            return $stmt->execute([$this->id]);
        }
    }
}

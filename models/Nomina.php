<?php

if (!class_exists('Nomina')) {
    class Nomina {
        private $conn;
        public $id;
        public $employee_id;
        public $salary_base;
        public $bonuses;
        public $deductions;
        public $total_salary;

        public function __construct($db) {
            $this->conn = $db;
        }

        public function readAll() {
            $sql = "SELECT n.*, e.full_name AS employee_name
                    FROM nomina n
                    LEFT JOIN employees e ON n.id_empleado = e.id
                    ORDER BY n.id DESC";
            return $this->conn->query($sql);
        }

        public function readOne() {
            $query = "SELECT * FROM nomina WHERE id = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$this->id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function calculateTotal() {
            $base = floatval($this->salary_base);
            $bonuses = floatval($this->bonuses);
            $deductions = floatval($this->deductions);
            return $base + $bonuses - $deductions;
        }

        public function create() {
            $this->total_salary = $this->calculateTotal();
            $sql = "INSERT INTO nomina (id_empleado, salario_base, bonificaciones, deducciones, salario_total)
                    VALUES (:employee_id, :salary_base, :bonuses, :deductions, :total_salary)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':employee_id' => $this->employee_id,
                ':salary_base' => $this->salary_base,
                ':bonuses' => $this->bonuses,
                ':deductions' => $this->deductions,
                ':total_salary' => $this->total_salary,
            ]);
        }

        public function update() {
            $this->total_salary = $this->calculateTotal();
            $sql = "UPDATE nomina
                    SET id_empleado = :employee_id,
                        salario_base = :salary_base,
                        bonificaciones = :bonuses,
                        deducciones = :deductions,
                        salario_total = :total_salary
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':employee_id' => $this->employee_id,
                ':salary_base' => $this->salary_base,
                ':bonuses' => $this->bonuses,
                ':deductions' => $this->deductions,
                ':total_salary' => $this->total_salary,
                ':id' => $this->id,
            ]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM nomina WHERE id = ?");
            return $stmt->execute([$this->id]);
        }
    }
}

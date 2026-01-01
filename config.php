<?php

class Database
{
    private $conn;

    public function __construct()
    {
        $servername = "localhost";
        $username   = "root";
        $password   = "";
        $dbname     = "business_website";

        $this->conn = new mysqli($servername, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            die("DB Connection Failed: " . $this->conn->connect_error);
        }
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    /* ===============================
       EXECUTE PREPARED QUERY (FIXED)
    =============================== */
    public function eQuery($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        if (!empty($params)) {
            $types = '';
            $refs  = [];

            foreach ($params as $key => $value) {
                if (is_int($value)) {
                    $types .= 'i';
                } elseif (is_float($value)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $refs[$key] = &$params[$key]; // BY REFERENCE
            }

            array_unshift($refs, $types);
            call_user_func_array([$stmt, 'bind_param'], $refs);
        }

        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        if (stripos($sql, 'SELECT') === 0) {
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        return true;
    }

    /* ===============================
       HELPERS
    =============================== */
    public function validate($value)
    {
        $value = trim($value);
        $value = stripslashes($value);
        $value = str_replace(['"', '“', '”', '„', '‟', '«', '»', '`', '´'], '"', $value);
        return $value;
    }

    public function hashPassword($password)
    {
        return hash_hmac('sha256', $password, 'iqbolshoh');
    }

    public function login($username, $password, $table)
    {
        $username = $this->validate($username);
        $condition = "WHERE username = '" . $this->conn->real_escape_string($username) . "' AND password = '" . $this->hashPassword($password) . "'";
        return $this->select($table, '*', $condition);
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    /* ===============================
       BASIC QUERY HELPERS
    =============================== */
    public function executeQuery($sql)
    {
        $result = $this->conn->query($sql);
        if ($result === false) {
            die("Query error: " . $this->conn->error);
        }
        return $result;
    }

    public function select($table, $columns = "*", $condition = "")
    {
        $sql = "SELECT $columns FROM $table $condition";
        return $this->executeQuery($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function update($table, $data, $condition)
    {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key='" . addslashes($value) . "'";
        }
        $sql = "UPDATE $table SET " . implode(',', $set) . " $condition";
        return $this->executeQuery($sql);
    }

    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $values  = implode(', ', array_map(function ($item) {
            return "'" . addslashes($item) . "'";
        }, array_values($data)));
        $sql = "INSERT INTO $table ($columns) VALUES ($values)";
        return $this->executeQuery($sql);
    }

    public function delete($table, $condition)
    {
        $sql = "DELETE FROM $table $condition";
        return $this->executeQuery($sql);
    }

    public function getById($table, $id)
    {
        $id = intval($id);
        $condition = "WHERE id = $id";
        $result = $this->select($table, "*", $condition);
        return $result ? $result[0] : null;
    }
}

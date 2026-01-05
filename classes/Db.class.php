<?php
/*
  This database class contains various db operations in the system.
  Development of this class was inspired by EMR project (presented by JOYCE NASHA)
  it contains complex structures that ease database operations in the whole system
  
  Copy Righted to MURANGA UNIVERSITY OF TECHNOLOGY
  Credits to: 
	TOTONA JOYCE NASHA - MUT STUDENT
					(BACHELOR OF BUSINESS INFORMATION TECHNOLOGY)
	
	GLORY BE TO GOD
*/
class Db {

    public static function returnedSQlError($e) {
        die($e);
    }

    public static function connect() {
        try {
            $db = new PDO("mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME, Config::DB_USER, Config::DB_PASSWORD);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $db;
        } catch (Exception $e) {
            self::returnedSQlError($e);
        }
    }

    public static function insert($table, array $columns, array $colValues) {
        $con = self::connect();
        try {
            $cols = implode(", ", $columns);
            $placeholders = str_repeat("?, ", count($colValues) - 1) . "?";
            $sql = "INSERT INTO $table ($cols) VALUES ($placeholders)";
            $query = $con->prepare($sql);
            $query->execute($colValues);
            return 1;
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public static function update($table, array $columns, array $colValues, $where, $whereValue) {
        $con = self::connect();
        try {
            $setParts = [];
            foreach ($columns as $col) {
                $setParts[] = "$col = ?";
            }
            $setClause = implode(", ", $setParts);
            $sql = "UPDATE $table SET $setClause WHERE $where";
            $query = $con->prepare($sql);

            $params = array_values($colValues);
            if (is_array($whereValue)) {
                $params = array_merge($params, $whereValue);
            } else {
                $params[] = $whereValue;
            }

            $query->execute($params);
            return 1;
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public static function delete($table, $where = "", $whereValue = "") {
        $con = self::connect();
        try {
            if ($where !== "") {
                $sql = "DELETE FROM $table WHERE $where";
                $query = $con->prepare($sql);
                if (is_array($whereValue)) {
                    $query->execute($whereValue);
                } else {
                    $query->execute([$whereValue]);
                }
            } else {
                $sql = "DELETE FROM $table";
                $con->exec($sql);
            }
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public static function fetch($table, $columns = "", $whereClause = "", $whereValue = "", $orderBy = "", $limit = "", $groupBy = "") {
        $con = self::connect();

        // Build column list
        if ($columns === "" || $columns === "*") {
            $select = "*";
        } elseif (is_array($columns)) {
            $select = implode(", ", $columns);
        } else {
            $select = $columns;
        }

        $sql = "SELECT $select FROM $table";

        $params = [];

        if ($whereClause !== "") {
            $sql .= " WHERE $whereClause";
            if (is_array($whereValue)) {
                $params = $whereValue;
            } elseif ($whereValue !== "") {
                $params = [$whereValue];
            }
        }

        if ($groupBy !== "") {
            $sql .= " GROUP BY $groupBy";
        }

        if ($orderBy !== "") {
            $sql .= " ORDER BY $orderBy";
        }

        if ($limit !== "") {
            $sql .= " LIMIT $limit";
        }

        $query = $con->prepare($sql);
        $query->execute($params);
        return $query;
    }

    // Legacy methods (kept for compatibility)
    public static function fetchAll($table, $where = "", $whereValue = "", $order = "", $limit = "") {
        return self::fetch($table, "*", $where, $whereValue, $order, $limit);
    }

    public static function fetchSpecial($table, $where = "", $whereValue = "", $groupBy = "", $order = "", $limit = "") {
        return self::fetch($table, "*", $where, $whereValue, $order, $limit, $groupBy);
    }

    public static function fetchCols($table, array $cols, $where = "", $whereValue = "", $order = "", $limit = "") {
        return self::fetch($table, $cols, $where, $whereValue, $order, $limit);
    }

    // Utility methods
    public static function count($query) {
        return $query->rowCount();
    }

    public static function assoc($query) {
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public static function num($query) {
        return $query->fetch(PDO::FETCH_NUM);
    }

    public static function get($table, $colToken, $tokenValue, $field) {
        $con = self::connect();
        try {
            $query = $con->prepare("SELECT $field FROM $table WHERE $colToken = ?");
            $query->execute([$tokenValue]);
            if ($query->rowCount()) {
                $data = $query->fetch(PDO::FETCH_NUM);
                return $data[0];
            }
            return null;
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // Form helpers (optional)
    public static function form(array $label, $labelDistance, array $name, array $type, $submit) {
        // ... (keep your existing form code as-is)
        // Since it's working, no need to change unless you want to
    }

    public static function formSpecial($label, $labelDistance, $name, $type, $textAreaLabel, $textAreaName, $selectLabel, $select, $selectOptions, $submit) {
        // ... (keep as-is)
    }
}
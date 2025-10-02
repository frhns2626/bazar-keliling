<?php
/**
 * Database Helper dengan Prepared Statements
 * Untuk mencegah SQL injection
 */

require_once 'security.php';

class DatabaseHelper {
    private $connection;
    
    public function __construct($connection) {
        $this->connection = $connection;
    }
    
    /**
     * Execute SELECT query dengan prepared statement
     */
    public function select($query, $params = [], $types = '') {
        try {
            $stmt = $this->connection->prepare($query);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            $data = [];
            
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            
            $stmt->close();
            return $data;
        } catch (Exception $e) {
            logError("Database select error: " . $e->getMessage(), ['query' => $query, 'params' => $params]);
            throw $e;
        }
    }
    
    /**
     * Execute INSERT query dengan prepared statement
     */
    public function insert($query, $params = [], $types = '') {
        try {
            $stmt = $this->connection->prepare($query);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $result = $stmt->execute();
            $insertId = $this->connection->insert_id;
            $stmt->close();
            
            return $result ? $insertId : false;
        } catch (Exception $e) {
            logError("Database insert error: " . $e->getMessage(), ['query' => $query, 'params' => $params]);
            throw $e;
        }
    }
    
    /**
     * Execute UPDATE query dengan prepared statement
     */
    public function update($query, $params = [], $types = '') {
        try {
            $stmt = $this->connection->prepare($query);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $result = $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();
            
            return $result ? $affectedRows : false;
        } catch (Exception $e) {
            logError("Database update error: " . $e->getMessage(), ['query' => $query, 'params' => $params]);
            throw $e;
        }
    }
    
    /**
     * Execute DELETE query dengan prepared statement
     */
    public function delete($query, $params = [], $types = '') {
        try {
            $stmt = $this->connection->prepare($query);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $result = $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            $stmt->close();
            
            return $result ? $affectedRows : false;
        } catch (Exception $e) {
            logError("Database delete error: " . $e->getMessage(), ['query' => $query, 'params' => $params]);
            throw $e;
        }
    }
    
    /**
     * Get single row
     */
    public function getRow($query, $params = [], $types = '') {
        $data = $this->select($query, $params, $types);
        return !empty($data) ? $data[0] : null;
    }
    
    /**
     * Get count
     */
    public function getCount($query, $params = [], $types = '') {
        $data = $this->select($query, $params, $types);
        return !empty($data) ? $data[0]['count'] : 0;
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->connection->begin_transaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->connection->rollback();
    }
}
?>

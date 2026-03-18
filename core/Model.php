<?php
/**
 * Base Model
 * All DB operations go through stored procedures — never raw SQL in PHP
 */
class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Call a stored procedure and return all rows
     */
    public function callSP(string $procedure, array $params = []): array {
        $placeholders = implode(', ', array_fill(0, count($params), '?'));
        $sql = empty($params)
            ? "CALL {$procedure}()"
            : "CALL {$procedure}({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        // Close the cursor so subsequent queries work (multi-result set from SP)
        try { $stmt->closeCursor(); } catch (Exception $e) {}
        return $results ?: [];
    }

    /**
     * Call a stored procedure and return a single row
     */
    public function callSPRow(string $procedure, array $params = []): ?array {
        $rows = $this->callSP($procedure, $params);
        return $rows[0] ?? null;
    }

    /**
     * Call a stored procedure that doesn't return rows (INSERT/UPDATE/DELETE action SPs)
     */
    public function callSPExec(string $procedure, array $params = []): bool {
        $placeholders = implode(', ', array_fill(0, count($params), '?'));
        $sql = empty($params)
            ? "CALL {$procedure}()"
            : "CALL {$procedure}({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($params);
        try { $stmt->closeCursor(); } catch (Exception $e) {}
        return $result;
    }
}

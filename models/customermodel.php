<?php
class CustomerModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_customers_a215504 ORDER BY fld_customer_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_customers_a215504 WHERE fld_customer_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_customers_a215504
                (fld_customer_num, fld_customer_name)
                VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['customer_num'], PDO::PARAM_STR);
        $stmt->bindValue(2, $data['customer_name'], PDO::PARAM_STR);
        $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_customers_a215504
                SET fld_customer_num = ?,
                    fld_customer_name = ?
                WHERE fld_customer_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['customer_num'], PDO::PARAM_STR);
        $stmt->bindValue(2, $data['customer_name'], PDO::PARAM_STR);
        $stmt->bindValue(3, $data['original_customer_num'], PDO::PARAM_STR);
        $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_customers_a215504 WHERE fld_customer_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_STR);
        $stmt->execute();
    }
}
?>

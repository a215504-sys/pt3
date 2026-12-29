<?php
class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a215504 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a215504 WHERE fld_staff_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a215504
                (fld_staff_num, fld_staff_name)
                VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(2, $data['staff_name'], PDO::PARAM_STR);
        $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_staffs_a215504
                SET fld_staff_num = ?,
                    fld_staff_name = ?
                WHERE fld_staff_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $data['staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(2, $data['staff_name'], PDO::PARAM_STR);
        $stmt->bindValue(3, $data['original_staff_num'], PDO::PARAM_STR);
        $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a215504 WHERE fld_staff_num = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_STR);
        $stmt->execute();
    }
}
?>

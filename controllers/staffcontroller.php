<?php
class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", ["staffs" => $records]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);
        $this->index();
    }

    public function edit($id) {
        $staff = $this->model->readById($id);
        if (!$staff) {
            exit;
        }
        $this->view("staffs", [
            "staff" => $staff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);
        $this->index();
    }

    public function delete($id) {
        $staff = $this->model->readById($id);
        if (!$staff) {
            exit;
        }
        $this->model->delete($id);
        $this->index();
    }
}
?>

<?php
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../core/BaseController.php';

class StudentController extends BaseController {
    private $model;

    public function __construct() {
        $this->model = new StudentModel();
    }

    public function index() {
        $this->view('students/index');
    }

    public function api() {
        $action = $_GET['action'] ?? 'list';

        try {
            switch ($action) {
                case 'list':
                    $data = $this->model->all();
                    $this->json(['success'=>true,'data'=>$data]);
                    break;

                case 'create':
                    $this->validate($_POST);
                    $this->model->create($_POST);
                    $this->json(['success'=>true,'message'=>'Thêm thành công']);
                    break;

                case 'update':
                    $this->validate($_POST);
                    $this->model->update($_POST['id'], $_POST);
                    $this->json(['success'=>true,'message'=>'Cập nhật thành công']);
                    break;

                case 'delete':
                    $this->model->delete($_POST['id']);
                    $this->json(['success'=>true,'message'=>'Đã xóa']);
                    break;
            }
        } catch (Exception $e) {
            $this->json(['success'=>false,'message'=>$e->getMessage()]);
        }
    }

    private function validate($data) {
        if (empty($data['code']) || empty($data['full_name']) || empty($data['email'])) {
            throw new Exception('Thiếu dữ liệu bắt buộc');
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email không hợp lệ');
        }
    }
}

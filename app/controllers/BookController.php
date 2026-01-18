<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/BookModel.php';

class BookController extends BaseController {

    public function index() {
        $this->view('books/index');
    }

    // API JSON
    public function api() {
        header('Content-Type: application/json');
        $action = $_GET['do'] ?? 'list';

        try {
            switch ($action) {
                case 'list':
                    echo json_encode([
                        'success'=>true,
                        'data'=>BookModel::all()
                    ]);
                    break;

                case 'create':
                    $this->validate($_POST);
                    BookModel::create($_POST);
                    echo json_encode(['success'=>true,'message'=>'Đã thêm sách']);
                    break;

                case 'update':
                    $this->validate($_POST);
                    BookModel::update($_POST['id'],$_POST);
                    echo json_encode(['success'=>true,'message'=>'Đã cập nhật']);
                    break;

                case 'delete':
                    BookModel::delete($_POST['id']);
                    echo json_encode(['success'=>true,'message'=>'Đã xóa']);
                    break;
            }
        } catch (Exception $e) {
            echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
        }
    }

    private function validate($d) {
        if (empty($d['isbn']) || empty($d['title']) || empty($d['author'])) {
            throw new Exception('Thiếu dữ liệu bắt buộc');
        }
        if ($d['quantity'] < 0) {
            throw new Exception('Số lượng không hợp lệ');
        }
    }
}

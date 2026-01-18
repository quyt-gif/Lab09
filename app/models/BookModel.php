<?php
require_once __DIR__ . '/../core/Database.php';

class BookModel {

    public static function all() {
        $db = Database::getInstance();
        return $db->query("SELECT * FROM books ORDER BY id DESC")
                  ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($d) {
        $db = Database::getInstance();
        $sql = "INSERT INTO books(isbn,title,author,category,quantity)
                VALUES(?,?,?,?,?)";
        $db->prepare($sql)->execute([
            $d['isbn'],$d['title'],$d['author'],$d['category'],$d['quantity']
        ]);
    }

    public static function delete($id) {
        $db = Database::getInstance();
        $db->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
    }
}

<?php
class OrderModel {
    private $conn;
    private $table_name = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. Chỉ lấy đơn hàng khớp với trạng thái truyền vào (Ví dụ: 'Chưa xử lý')
    // Đơn nào chuyển sang 'Đã xác nhận' sẽ tự động bị loại bỏ khỏi danh sách này
    public function getOrdersByStatus($status) {
        $query = "SELECT id, name as user_name, phone, address, status, created_at 
                  FROM " . $this->table_name . " 
                  WHERE status = :status 
                  ORDER BY created_at DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy toàn bộ đơn hàng không lọc
    public function getOrders() {
        $query = "SELECT id, name as user_name, phone, address, status, created_at 
                  FROM " . $this->table_name . " 
                  ORDER BY created_at DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Ghi nhận đơn hàng mới với trạng thái mặc định "Chưa xử lý"
    public function createOrder($name, $phone, $address) {
        $query = "INSERT INTO " . $this->table_name . " (name, phone, address, status, created_at) 
                  VALUES (:name, :phone, :address, 'Chưa xử lý', NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // 4. CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (Dành cho Admin duyệt đơn)
    public function updateOrderStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status 
                  WHERE id = :id";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>
<?php
class ProductModel
{
    private $conn; // Bạn đang dùng tên biến này
    private $table_name = "product"; // Hãy kiểm tra lại tên bảng là "product" hay "products"

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 1. Lấy toàn bộ danh sách
    public function getProducts()
    {
        // Lưu ý: Nếu tên bảng trong DB là 'products' thì sửa lại dòng này
        $query = "SELECT p.id, p.name, p.description, p.price, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 2. Tìm chi tiết theo ID
    public function getProductById($id)
    {
        $query = "SELECT p.id, p.name, p.description, p.price, p.category_id, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 3. Thêm sản phẩm
    public function addProduct($name, $description, $price, $category_id)
    {
        $query = "INSERT INTO " . $this->table_name . " (name, description, price, category_id) 
                  VALUES (:name, :description, :price, :category_id)";
        $stmt = $this->conn->prepare($query);
        
        $name = htmlspecialchars(strip_tags($name));
        $description = htmlspecialchars(strip_tags($description));
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        
        return $stmt->execute();
    }

    // 4. Cập nhật
    public function updateProduct($id, $name, $description, $price, $category_id) 
    {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, category_id=:category_id 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        
        return $stmt->execute();
    }

    // 5. Xóa
    public function deleteProduct($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // 6. SỬA LỖI: Hàm tìm kiếm
    public function searchProducts($keyword) {
        // Đã sửa $this->db thành $this->conn để khớp với __construct
        $query = "SELECT * FROM " . $this->table_name . " WHERE name LIKE :keyword";
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%$keyword%";
        $stmt->bindParam(':keyword', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function getProductsByCategory($category_id) {
    $query = "SELECT p.id, p.name, p.description, p.price, c.name as category_name
              FROM " . $this->table_name . " p
              LEFT JOIN category c ON p.category_id = c.id
              WHERE p.category_id = :category_id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
public function searchAndFilterProducts($keyword = null, $category_id = null) {
        $query = "SELECT p.id, p.name, p.description, p.price, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id
                  WHERE 1=1"; // Điều kiện luôn đúng để dễ nối chuỗi
        
        $params = [];

        if ($keyword) {
            $query .= " AND p.name LIKE :keyword";
            $params[':keyword'] = "%" . $keyword . "%";
        }

        if ($category_id) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
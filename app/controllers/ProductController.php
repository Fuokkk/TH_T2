<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    // 1. TRANG CHỦ CLIENT GIAO DIỆN CHÍNH
    public function index()
    {
        $keyword = $_GET['search'] ?? '';
        $category_id = $_GET['category_id'] ?? '';

        if (!empty($keyword)) {
            $products = $this->productModel->searchProducts($keyword);
        } elseif (!empty($category_id)) {
            $products = $this->productModel->getProductsByCategory($category_id);
        } else {
            $products = $this->productModel->getProducts();
        }

        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/index.php'; 
    }

    // 2. TRANG BẢNG QUẢN TRỊ ADMIN (LIST)
    public function list()
    {
        $keyword = $_GET['search'] ?? '';
        $category_id = $_GET['category_id'] ?? '';

        if (!empty($keyword)) {
            $products = $this->productModel->searchProducts($keyword);
        } elseif (!empty($category_id)) {
            $products = $this->productModel->getProductsByCategory($category_id);
        } else {
            $products = $this->productModel->getProducts();
        }

        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/list.php';
    }

    // 3. GIAO DIỆN FORM THÊM
    public function add()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/add.php';
    }

    // 4. XỬ LÝ LƯU THÊM MỚI -> TRỎ THẲNG VỀ LIST THÀNH CÔNG
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $imageName = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $targetDir = "public/images/";
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $imageExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $imageName = time() . '_' . uniqid() . '.' . $imageExtension;
                move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $imageName);
            }

            $this->productModel->addProduct($name, $description, $price, $category_id, $imageName);
            
            // Điều hướng bắt buộc bằng Header PHP
            header("Location: /project1/product/list");
            // Dự phòng bằng HTML Meta & JS nếu Server chặn Header
            echo "<meta http-equiv='refresh' content='0;url=/project1/product/list'>";
            echo "<script>window.location.href='/project1/product/list';</script>";
            exit();
        }
    }

    // 5. GIAO DIỆN FORM SỬA
    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    // 6. XỬ LÝ LƯU CẬP NHẬT -> TRỎ THẲNG VỀ LIST THÀNH CÔNG
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $old_image = $_POST['old_image'] ?? '';
            $imageName = $old_image;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $targetDir = "public/images/";
                $imageExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $imageName = time() . '_' . uniqid() . '.' . $imageExtension;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $imageName)) {
                    if (!empty($old_image) && file_exists($targetDir . $old_image)) {
                        unlink($targetDir . $old_image);
                    }
                }
            }

            $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $imageName);
            
            header("Location: /project1/product/list");
            echo "<meta http-equiv='refresh' content='0;url=/project1/product/list'>";
            echo "<script>window.location.href='/project1/product/list';</script>";
            exit();
        }
    }

    // 7. XỬ LÝ XÓA
    public function delete($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            $imageName = $product->image;
            if ($this->productModel->deleteProduct($id)) {
                if (!empty($imageName) && file_exists("public/images/" . $imageName)) {
                    unlink("public/images/" . $imageName);
                }
            }
        }
        header("Location: /project1/product/list");
        echo "<meta http-equiv='refresh' content='0;url=/project1/product/list'>";
        echo "<script>window.location.href='/project1/product/list';</script>";
        exit();
    }
}
?>
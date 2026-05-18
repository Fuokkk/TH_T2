<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Sản Phẩm - Hệ Thống Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-cpu-fill me-2"></i> TRANG QUẢN TRỊ - DANH SÁCH LINH KIỆN</h5>
            <div class="gap-2 d-flex">
                <a href="/project1/" class="btn btn-primary btn-sm"><i class="bi bi-house-door"></i> Xem Trang Chủ</a>
                <a href="/project1/product/add" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Thêm Mặt Hàng Mới</a>
            </div>
        </div>
        <div class="card-body p-4">
            
            <div class="row g-3 mb-4 bg-white p-3 rounded border">
                <div class="col-md-5">
                    <form method="GET" action="/project1/product/list" class="input-group">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm kiếm nhanh trong kho..." value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <button class="btn btn-dark btn-sm" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="col-md-4">
                    <select class="form-select form-select-sm" onchange="location = this.value;">
                        <option value="/project1/product/list">-- Lọc theo mục admin --</option>
                        <option value="/project1/product/list" <?php echo empty($_GET['category_id']) ? 'selected' : ''; ?>>Tất cả nhóm</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="/project1/product/list?category_id=<?php echo $cat->id; ?>" <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <?php if(!empty($_GET['search']) || !empty($_GET['category_id'])): ?>
                        <a href="/project1/product/list" class="btn btn-secondary btn-sm w-100">Xóa Bộ Lọc Kho</a>
                    <?php endif; ?>
                </div>
            </div>

            <table class="table table-striped align-middle border">
                <thead class="table-secondary">
                    <tr>
                        <th style="width: 80px;">Hình ảnh</th>
                        <th>Tên Linh Kiện</th>
                        <th>Danh Mục</th>
                        <th>Mô Tả Thông Số</th>
                        <th>Đơn Giá</th>
                        <th class="text-center" style="width: 180px;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php if (!empty($product->image) && file_exists("public/images/" . $product->image)): ?>
                                    <img src="/project1/public/images/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light border text-center rounded" style="width: 50px; height: 50px; line-height: 50px;"><i class="bi bi-image text-muted"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="small text-muted"><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-danger fw-bold"><?php echo number_format($product->price, 2); ?> $</td>
                            <td class="text-center">
                                <a href="/project1/product/edit/<?php echo $product->id; ?>" class="btn btn-warning btn-sm fw-bold"><i class="bi bi-pencil-square"></i> Sửa</a>
                                <a href="/project1/product/delete/<?php echo $product->id; ?>" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Xóa linh kiện này khỏi hệ thống?');"><i class="bi bi-trash"></i> Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">Không tìm thấy linh kiện nào trong kho khớp với bộ lọc.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
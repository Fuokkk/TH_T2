<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">
            <i class="fas fa-th-large me-2 text-pink"></i> Quản Lý Danh Mục
        </h3>
        <a href="/Category/add" class="btn btn-pink fw-bold shadow-sm rounded-pill px-4 py-2">
            <i class="fas fa-plus-circle me-1"></i> Thêm danh mục mới
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="background:#fffafc;">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-gradient text-dark small text-uppercase fw-bold" style="background:linear-gradient(135deg,#fce1e4,#e0f7fa);">
                <tr>
                    <th class="border-0 px-4 py-3" style="width: 15%;">ID</th>
                    <th class="border-0 py-3" style="width: 55%;">Tên danh mục sản phẩm</th>
                    <th class="border-0 text-center py-3" style="width: 30%;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td class="px-4 py-3 fw-bold text-muted">#<?php echo $category->id; ?></td>
                        <td class="align-middle fw-bold text-dark">
                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                        </td>
                        <td class="text-center align-middle">
                            <a href="/Category/edit/<?php echo $category->id; ?>" class="btn btn-sm btn-info fw-bold rounded-pill shadow-sm me-2 px-3">
                                <i class="fas fa-edit me-1"></i> Sửa
                            </a>
                            <a href="/Category/delete/<?php echo $category->id; ?>" class="btn btn-sm btn-pink fw-bold rounded-pill shadow-sm px-3"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                <i class="fas fa-trash-alt me-1"></i> Xóa
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <i class="fas fa-folder-open me-1"></i> Chưa có danh mục nào được tạo.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .btn-pink { background-color:#ff6f91; color:#fff; }
    .btn-pink:hover { background-color:#ff4f7d; }
    .text-pink { color:#ff6f91; }
    .table-hover tbody tr:hover { background-color:#fce1e4 !important; }
</style>

<?php include 'app/views/shares/footer.php'; ?>

<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom border-secondary">
        <div>
            <h2 class="fw-bold text-light mb-1">📦 Hệ thống Kho Hàng</h2>
            <p class="text-muted small mb-0">Quản lý, theo dõi và cập nhật trạng thái sản phẩm</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <a href="/Category/add" class="btn btn-outline-info px-4 py-2 fw-bold rounded-pill shadow-sm me-2">
                <i class="fas fa-folder-plus me-2"></i> Thêm danh mục
            </a>
            <a href="/Product/add" class="btn btn-outline-success px-4 py-2 fw-bold rounded-pill shadow-sm">
                <i class="fas fa-plus me-2"></i> Thêm sản phẩm mới
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-lg bg-dark text-light h-100 rounded-4">
                <div class="d-flex align-items-center p-3">
                    <div class="rounded-circle bg-secondary p-3 me-3 text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-box fa-lg"></i>
                    </div>
                    <div>
                        <span class="small text-uppercase text-muted">Tổng sản phẩm</span>
                        <h4 class="fw-bold mb-0 text-info"><?php echo count($products); ?></h4>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-lg bg-dark text-light h-100 rounded-4">
                <div class="d-flex align-items-center p-3">
                    <div class="rounded-circle bg-secondary p-3 me-3 text-info d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-th-large fa-lg"></i>
                    </div>
                    <div>
                        <span class="small text-uppercase text-muted">Phân loại hàng</span>
                        <h6 class="fw-bold mb-0 mt-1"><a href="/Category/add" class="text-info text-decoration-none">Cài đặt danh mục <i class="fas fa-arrow-right small ms-1"></i></a></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-lg bg-dark text-light rounded-4">
        <div class="card-body p-0">
            <?php if (!empty($products)): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead class="bg-secondary text-white small text-uppercase">
                            <tr>
                                <th class="px-4" style="width: 80px;">Ảnh</th>
                                <th>Thông tin sản phẩm</th>
                                <th class="text-center" style="width: 150px;">Danh mục</th>
                                <th class="text-end" style="width: 180px;">Giá bán</th>
                                <th class="text-center" style="width: 260px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="bg-secondary rounded overflow-hidden d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <?php if (!empty($product->image)): ?>
                                                <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" 
                                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" 
                                                     class="img-fluid object-fit-cover w-100 h-100">
                                            <?php else: ?>
                                                <img src="/images/no-image.png" alt="No-image" class="img-fluid opacity-50" style="max-height: 35px;">
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td class="py-3">
                                        <h6 class="fw-bold mb-1">
                                            <a href="/Product/show/<?php echo $product->id; ?>" class="text-decoration-none text-info">
                                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h6>
                                        <p class="text-muted small mb-0 text-truncate" style="max-width: 350px;">
                                            <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    </td>

                                    <td class="text-center py-3">
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2 fw-bold">
                                            <?php echo !empty($product->category_name) ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8') : 'Máy tính bảng'; ?>
                                        </span>
                                    </td>

                                    <td class="text-end py-3 fw-bold text-warning pe-4">
                                        <?php echo number_format((float)$product->price, 0, ',', '.'); ?>đ
                                    </td>

                                    <td class="text-center py-3 px-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/Product/show/<?php echo $product->id; ?>" class="btn btn-sm btn-outline-info rounded-pill" title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-outline-warning rounded-pill" title="Chỉnh sửa">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="/Product/delete/<?php echo $product->id; ?>" 
                                               class="btn btn-sm btn-outline-danger rounded-pill" 
                                               title="Xóa sản phẩm"
                                               onclick="return confirm('Xóa vĩnh viễn sản phẩm [<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>]?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center my-5 py-5 text-muted">
                    <div class="mb-3"><i class="fas fa-box-open fa-4x opacity-50"></i></div>
                    <h5 class="fw-bold">Danh sách kho hàng trống</h5>
                    <p class="small">Vui lòng thêm sản phẩm đầu tiên.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .object-fit-cover { object-fit: cover; }
    .table td, .table th { vertical-align: middle !important; }
</style>

<?php include 'app/views/shares/footer.php'; ?>

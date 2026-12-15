<h3 class="mb-3">Đặt hàng</h3>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="post" action="index.php?c=order&a=place">
                    <div class="mb-3">
                        <label class="form-label">Tên khách hàng</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <button class="btn btn-success">Xác nhận đặt hàng</button>
                    <a href="index.php?c=cart" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">Tóm tắt đơn hàng</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($cart as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= htmlspecialchars($item['name']) ?> × <?= $item['qty'] ?></span>
                        <span><?= money($item['price'] * $item['qty']) ?></span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Tổng tiền</span>
                    <span class="text-danger"><?= money($total) ?></span>
                </li>
            </ul>
        </div>
    </div>
</div>

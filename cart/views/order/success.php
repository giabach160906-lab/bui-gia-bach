<div class="alert alert-success text-center py-5">
    <h3>🎉 Đặt hàng thành công!</h3>
    <p class="mb-1">Mã đơn hàng: <strong>#<?= $order['id'] ?></strong></p>
    <p class="mb-1">Khách hàng: <strong><?= htmlspecialchars($order['name']) ?></strong></p>
    <p>Tổng tiền: <strong class="text-danger"><?= money($order['total']) ?></strong></p>
    <a href="index.php?c=product" class="btn btn-primary">Tiếp tục mua sắm</a>
</div>

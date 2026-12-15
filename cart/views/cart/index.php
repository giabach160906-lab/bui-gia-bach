<h3 class="mb-3">Giỏ hàng của bạn</h3>
<?php if (empty($cart)): ?>
    <div class="alert alert-info">Giỏ hàng trống. <a href="index.php?c=product">Tiếp tục mua sắm</a></div>
<?php else: ?>
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark">
            <tr>
                <th>Sản phẩm</th>
                <th class="text-end">Đơn giá</th>
                <th class="text-center">Số lượng</th>
                <th class="text-end">Thành tiền</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $item): ?>
            <tr>
                <td>
                    <?php if (!empty($item['image'])): ?>
                        <img src="images/<?= htmlspecialchars($item['image']) ?>" alt=""
                             style="width:56px;height:56px;object-fit:contain" class="me-2 border rounded bg-white">
                    <?php endif; ?>
                    <?= htmlspecialchars($item['name']) ?>
                </td>
                <td class="text-end"><?= money($item['price']) ?></td>
                <td class="text-center"><?= $item['qty'] ?></td>
                <td class="text-end"><?= money($item['price'] * $item['qty']) ?></td>
                <td class="text-center">
                    <form method="post" action="index.php?c=cart&a=remove"
                          onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Tổng tiền:</th>
                <th class="text-end text-danger fs-5"><?= money($total) ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>
    <div class="d-flex justify-content-between">
        <a href="index.php?c=product" class="btn btn-outline-secondary">← Tiếp tục mua sắm</a>
        <a href="index.php?c=order&a=checkout" class="btn btn-success">Đặt hàng</a>
    </div>
<?php endif; ?>

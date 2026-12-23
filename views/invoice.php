<?php
$grandTotal = 0;
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4 print-header-card">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">Order #<?= htmlspecialchars($order['fld_order_num'] ?? '') ?></p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm invoice-card">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>Galaxy Socks</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Invoice No.: </strong><?= htmlspecialchars($order['fld_order_num'] ?? '') ?><br>
                <strong>Date: </strong><?= htmlspecialchars($order['fld_order_date'] ?? '') ?>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                <?= htmlspecialchars($order['fld_customer_name'] ?? 'N/A') ?><br>
                <?= htmlspecialchars($order['fld_customer_phone'] ?? '') ?>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                <?= htmlspecialchars($order['fld_staff_name'] ?? 'N/A') ?><br>
                <?= htmlspecialchars($order['fld_staff_email'] ?? '') ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($details)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($details as $item): ?>
                            <?php
                            $price = (float)($item['fld_product_price'] ?? 0);
                            $qty = (int)($item['fld_order_detail_quantity'] ?? 0);
                            $subtotal = $price * $qty;
                            $grandTotal += $subtotal;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($item['fld_product_name'] ?? '') ?></td>
                                <td>RM <?= number_format($price, 2) ?></td>
                                <td><?= $qty ?></td>
                                <td class="text-end">RM <?= number_format($subtotal, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No products added to this order</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th class="text-end">RM <?= number_format($grandTotal, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= htmlspecialchars($order['fld_order_num'] ?? '') ?>" class="btn btn-secondary btn-back">
            <i class="bi bi-arrow-left me-1"></i>Back to Details
        </a>
    </div>
</div>

<style>
@media print {
    #mySidebar,
    #myBurger,
    .btn {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    .table-dark th {
        background-color: #212529 !important;
        color: #ffffff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .col.bg-light {
        background-color: transparent !important;
        padding: 0 !important;
    }
}
</style>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
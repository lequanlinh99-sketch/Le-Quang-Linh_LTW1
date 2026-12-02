<?php
if (!function_exists('formatPrice')) {
    function formatPrice(float|int $price, string $currency = 'đ', int $decimals = 0): string
    {
        return number_format((float)$price, $decimals, ',', '.') . ' ' . $currency;
    }
}

if (!function_exists('showProductTable')) {
    function showProductTable(string $title, array $products, string $currency = 'đ', int $decimals = 0): void
    {
        $totalQuantity = 0;
        foreach ($products as $item) {
            $totalQuantity += (int)($item['quantity'] ?? 0);
        }
        ?>
        <section class="mb-4">
            <h2 class="h4 fw-semibold mb-3"><?= htmlspecialchars($title) ?></h2>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 70px;">STT</th>
                            <th style="width: 120px;">Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th class="text-end" style="width: 120px;">Số lượng</th>
                            <th class="text-end" style="width: 180px;">Giá nhập</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $index => $product): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars((string)($product['id'] ?? '')) ?></td>
                                <td><?= htmlspecialchars((string)($product['proname'] ?? '')) ?></td>
                                <td class="text-end"><?= (int)($product['quantity'] ?? 0) ?></td>
                                <td class="text-end"><?= htmlspecialchars(formatPrice((float)($product['price'] ?? 0), $currency, $decimals)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-warning fw-bold">
                            <td colspan="3" class="text-end">Tổng cộng</td>
                            <td class="text-end"><?= $totalQuantity ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <?php
    }
}
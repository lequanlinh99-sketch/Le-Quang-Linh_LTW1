
<?php require_once "includes/header.php"?>
<?php
$siteName     = "Lập trình web 1 - PHP&MySQL - Lab 3";
$studentName  = "Lê Quang Linh";
$studentId    = "22123456";
$studentEmail = "lequanlinh@example.com";

require_once __DIR__ . "/functions/common.php";

$laptops = [
    ['id' => 'LT001', 'proname' => 'Dell Inspiron 15',       'quantity' => 10, 'price' => 16500000],
    ['id' => 'LT002', 'proname' => 'HP Pavilion 14',        'quantity' => 8,  'price' => 17200000],
    ['id' => 'LT003', 'proname' => 'Asus Vivobook 15',      'quantity' => 12, 'price' => 14800000],
    ['id' => 'LT004', 'proname' => 'Lenovo IdeaPad Slim 5', 'quantity' => 6,  'price' => 18900000],
    ['id' => 'LT005', 'proname' => 'Acer Aspire 5',         'quantity' => 9,  'price' => 13500000],
    ['id' => 'LT006', 'proname' => 'MacBook Air M1',        'quantity' => 5,  'price' => 19500000],
    ['id' => 'LT007', 'proname' => 'MSI Modern 14',         'quantity' => 7,  'price' => 15400000],
    ['id' => 'LT008', 'proname' => 'Asus TUF Gaming F15',   'quantity' => 4,  'price' => 22800000],
    ['id' => 'LT009', 'proname' => 'Lenovo LOQ 15',         'quantity' => 6,  'price' => 23500000],
    ['id' => 'LT010', 'proname' => 'HP Victus 16',          'quantity' => 5,  'price' => 24200000],
];

$accessories = [
    ['id' => 'PK001', 'proname' => 'Chuột Logitech M331',      'quantity' => 30, 'price' => 320000],
    ['id' => 'PK002', 'proname' => 'Bàn phím DareU EK87',      'quantity' => 20, 'price' => 690000],
    ['id' => 'PK003', 'proname' => 'Tai nghe HyperX Cloud II', 'quantity' => 15, 'price' => 1850000],
    ['id' => 'PK004', 'proname' => 'Lót chuột cỡ lớn',         'quantity' => 40, 'price' => 120000],
    ['id' => 'PK005', 'proname' => 'USB Kingston 64GB',        'quantity' => 25, 'price' => 190000],
    ['id' => 'PK006', 'proname' => 'Ổ cứng SSD Samsung 1TB',   'quantity' => 12, 'price' => 2450000],
    ['id' => 'PK007', 'proname' => 'Hub chuyển đổi Type-C',    'quantity' => 18, 'price' => 450000],
    ['id' => 'PK008', 'proname' => 'Đế tản nhiệt laptop',      'quantity' => 16, 'price' => 280000],
    ['id' => 'PK009', 'proname' => 'Webcam Full HD 1080p',     'quantity' => 10, 'price' => 650000],
    ['id' => 'PK010', 'proname' => 'Balo chống sốc 15.6 inch', 'quantity' => 22, 'price' => 390000],
];

require_once __DIR__ . "/includes/header.php";
?>

<main class="p-4">
    <div id="section-1">
        <?php showProductTable("Danh sách Laptop", $laptops); ?>
    </div>

    <div id="section-2">
        <?php showProductTable("Danh sách Phụ kiện", $accessories, "VNĐ", 2); ?>
    </div>

    <section id="section-3" class="mb-2">
        <h2 class="h4 fw-semibold mb-2">Lorem ipsum dolor sit amet.</h2>
        <p class="small text-secondary lh-base mb-0">
            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe!
            Quasi repellat aliquid est dolorem quidem tenetur error ad similique, molestias non, iste
            exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptates facilis nobis
            et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo
            vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum.
        </p>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
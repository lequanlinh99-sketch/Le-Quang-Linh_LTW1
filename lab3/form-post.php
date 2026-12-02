<?php
require_once 'includes/header.php';

$fullname = '';
$age = '';
$email = '';
$gender = '';
$mclass = '';
$submitted = false;

if (isset($_POST['fullname'])) {
    $fullname = $_POST['fullname'] ?? '';
    $age = $_POST['age'] ?? '';
    $email = $_POST['email'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';
    $submitted = true;
}
?>

<div class="container my-4">
    <h2 class="mb-3">Form đăng ký (POST)</h2>

    <div class="card mb-4">
        <div class="card-body">
            <form action="form-post.php" method="post">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Tuổi</label>
                    <input type="number" class="form-control" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Giới tính</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Nam" <?= $gender === 'Nam' ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="genderMale">Nam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Nữ" <?= $gender === 'Nữ' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="genderFemale">Nữ</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select class="form-select" id="mclass" name="mclass" required>
                        <option value="">-- Chọn lớp --</option>
                        <option value="DHTH19A" <?= $mclass === 'DHTH19A' ? 'selected' : '' ?>>DHTH19A</option>
                        <option value="DHTH19B" <?= $mclass === 'DHTH19B' ? 'selected' : '' ?>>DHTH19B</option>
                        <option value="DHTH19C" <?= $mclass === 'DHTH19C' ? 'selected' : '' ?>>DHTH19C</label>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Nhập lại</button>
            </form>
        </div>
    </div>

    <?php if ($submitted): ?>
        <div class="card mb-4">
            <div class="card-header">Thông tin đã gửi (Card)</div>
            <div class="card-body">
                <p class="mb-1"><strong>Họ và tên:</strong> <?= htmlspecialchars($fullname) ?></p>
                <p class="mb-1"><strong>Tuổi:</strong> <?= htmlspecialchars($age) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                <p class="mb-1"><strong>Giới tính:</strong> <?= htmlspecialchars($gender) ?></p>
                <p class="mb-0"><strong>Lớp:</strong> <?= htmlspecialchars($mclass) ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Bảng dữ liệu nhận từ $_POST</div>
            <div class="card-body">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Họ và tên</th>
                            <th>Tuổi</th>
                            <th>Email</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= htmlspecialchars($fullname) ?></td>
                            <td><?= htmlspecialchars($age) ?></td>
                            <td><?= htmlspecialchars($email) ?></td>
                            <td><?= htmlspecialchars($gender) ?></td>
                            <td><?= htmlspecialchars($mclass) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
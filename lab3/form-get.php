<?php
require_once 'includes/header.php';
?>

<main class="container my-4">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2 class="mb-3">Thông tin sinh viên</h2>
        <form action="form-get.php" method="get">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" min="1" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="1" checked>
                    <label class="form-check-label" for="genderMale">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="2">
                    <label class="form-check-label" for="genderFemale">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderOther" value="3">
                    <label class="form-check-label" for="genderOther">Khác</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <option value="D21_TH01">CCQ2511C</option>
                    <option value="D21_TH02">CCQ2511D</option>
                    <option value="D21_TH03">CCQ2511E</option>
                    <option value="D21_TH04">CCQ2511G</option>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>

        <?php
        if (isset($_GET['fullname'])) {
            $fullname = $_GET['fullname'] ?? '';
            $age      = $_GET['age'] ?? '';
            $email    = $_GET['email'] ?? '';
            $gender   = $_GET['gender'] ?? '';
            $mclass   = $_GET['mclass'] ?? '';

            $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
        ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    Thông tin đã nhập
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th style="width: 35%;">Họ và tên</th>
                            <td><?= htmlspecialchars($fullname) ?></td>
                        </tr>
                        <tr>
                            <th>Tuổi</th>
                            <td><?= htmlspecialchars($age) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($email) ?></td>
                        </tr>
                        <tr>
                            <th>Giới tính</th>
                            <td><?= htmlspecialchars($genderText) ?></td>
                        </tr>
                        <tr>
                            <th>Lớp</th>
                            <td><?= htmlspecialchars($mclass) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        <?php
        }
        ?>
    </section>
</main>

<?php
require_once 'includes/footer.php';
?>
```[cite: 1, 2, 3]
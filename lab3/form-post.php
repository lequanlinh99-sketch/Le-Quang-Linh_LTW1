<?php
require_once 'includes/header.php';

$fullname = '';
$age = '';
$email = '';
$gender = '';
$mclass = '';

$errors = [];
$submitted = false;
$isValid = false;

$allowedGenders = ['Nam', 'Nữ'];
$allowedClasses = ['CCQ2511A', 'CCQ2511B', 'CCQ2511C'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;

    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    if ($fullname === '') {
        $errors['fullname'] = 'Họ và tên không được để trống.';
    } elseif (mb_strlen($fullname, 'UTF-8') < 5) {
        $errors['fullname'] = 'Họ và tên phải có ít nhất 5 ký tự.';
    }

    $ageInt = filter_var($age, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 18,
            'max_range' => 60,
        ],
    ]);
    if ($age === '') {
        $errors['age'] = 'Tuổi không được để trống.';
    } elseif ($ageInt === false) {
        $errors['age'] = 'Tuổi phải là số nguyên từ 18 đến 60.';
    } else {
        $age = (string) $ageInt;
    }

    if ($email === '') {
        $errors['email'] = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    if (!in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Vui lòng chọn giới tính hợp lệ.';
    }

    if (!in_array($mclass, $allowedClasses, true)) {
        $errors['mclass'] = 'Vui lòng chọn lớp hợp lệ.';
    }

    $isValid = empty($errors);
}
?>

<div class="container my-4">
    <h2 class="mb-3">Form đăng ký (POST)</h2>

    <?php if ($submitted && !$isValid): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Vui lòng kiểm tra lại dữ liệu nhập:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $msg): ?>
                    <li><?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form action="form-post.php" method="post" novalidate>
                <div class="mb-3">
                    <label for="fullname" class="form-label">Họ và tên</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['fullname']) ? 'is-invalid' : '' ?>"
                        id="fullname"
                        name="fullname"
                        value="<?= htmlspecialchars($fullname) ?>"
                        required
                    >
                    <?php if (isset($errors['fullname'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['fullname']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Tuổi</label>
                    <input
                        type="number"
                        class="form-control <?= isset($errors['age']) ? 'is-invalid' : '' ?>"
                        id="age"
                        name="age"
                        min="18"
                        max="60"
                        step="1"
                        value="<?= htmlspecialchars($age) ?>"
                        required
                    >
                    <?php if (isset($errors['age'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['age']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Giới tính</label>
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            type="radio"
                            name="gender"
                            id="genderMale"
                            value="Nam"
                            <?= $gender === 'Nam' ? 'checked' : '' ?>
                            required
                        >
                        <label class="form-check-label" for="genderMale">Nam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            type="radio"
                            name="gender"
                            id="genderFemale"
                            value="Nữ"
                            <?= $gender === 'Nữ' ? 'checked' : '' ?>
                        >
                        <label class="form-check-label" for="genderFemale">Nữ</label>
                    </div>
                    <?php if (isset($errors['gender'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['gender']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select
                        class="form-select <?= isset($errors['mclass']) ? 'is-invalid' : '' ?>"
                        id="mclass"
                        name="mclass"
                        required
                    >
                        <option value="">-- Chọn lớp --</option>
                        <option value="CCQ2511A" <?= $mclass === 'CCQ2511A' ? 'selected' : '' ?>>CCQ2511A</option>
                        <option value="CCQ2511B" <?= $mclass === 'CCQ2511B' ? 'selected' : '' ?>>CCQ2511B</option>
                        <option value="CCQ2511C" <?= $mclass === 'CCQ2511C' ? 'selected' : '' ?>>CCQ2511C</option>
                    </select>
                    <?php if (isset($errors['mclass'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['mclass']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </form>
        </div>
    </div>

    <?php if ($submitted && $isValid): ?>
        <div class="card">
            <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="w-25">Họ và tên</th>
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
                            <td><?= htmlspecialchars($gender) ?></td>
                        </tr>
                        <tr>
                            <th>Lớp</th>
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
<?php
require_once __DIR__ . '/../dao/studentdao.php';

$studentdao = new studentdao();
$students = $studentdao->getAllStudents();
require_once __DIR__ . '/../include/header.php';
?>
<main class="container my-5">
    <section class="d-flex justify-content-between mb-3">
        <h4>Danh sách sinh viên</h4>
        <a href="#" class="btn btn-primary">Thêm sinh viên</a>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Mã Sv</th>
                <th>Họ và tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
                <th width="180">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $key => $student): ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $student->getStudentId() ?></td>
                    <td><?= $student->getName() ?></td>
                    <td><?= $student->getPhone() ?></td>
                    <td><?= $student->getGender() ?></td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info">Chi tiết</a>
                        <a href="#" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="#" class="btn btn-sm btn-danger">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </section>
</main>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
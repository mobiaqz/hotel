<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$contact_us = $conn->query("SELECT * FROM `contact_us` ORDER BY `id` DESC")->fetchAll();
?>
<div class="col-12 col-md-9 col-lg-10 p-4" id="content">
    <div class="shadow-sm border-0">
        <div>
            <?Php
            if (!empty($_SESSION['done']) && $_SESSION['done'] != "") {
            ?>
                <div class="alert alert-success" role="alert" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #d4edda, #c3e6cb); color: #155724; font-size: 1.05rem; padding: 1rem 1.5rem;">
                    <?= $_SESSION['done'] ?>
                    <?php
                    $_SESSION['done'] = "";
                    ?>
                </div>
            <?php
            } elseif (!empty($_SESSION['error']) && isset($_SESSION['error'])) {
            ?>
                <div class="alert alert-danger" role="alert" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #f8d7da, #f5c6cb); color: #721c24; font-size: 1.05rem; padding: 1rem 1.5rem;">
                    <?= $_SESSION['error'] ?>
                    <?php
                    $_SESSION['error'] = "";
                    ?>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <h1 class="h4 mb-3" style="color: #003260; font-weight: 700;">ارتباط با ما</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>نام</th>
                            <th>ایمیل</th>
                            <th>تلفن</th>
                            <th>پیام</th>
                            <th>وضعیت</th>
                            <th>عملیات ها</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($contact_us as $contact) {
                        ?>
                            <tr>
                                <td><?= $contact['id'] ?></td>
                                <td><?= $contact['name'] ?></td>
                                <td><?= $contact['email'] ?></td>
                                <td><?= $contact['phone'] ?></td>
                                <td style="max-width: 400px;"><?= $contact['message'] ?></td>
                                <td>
                                    <a class="btn"
                                        href="<?= Url("controller/contact_us/statusController.php?id=" . $contact['id']) ?>"
                                        style="<?= $contact['status'] == 1 ?
                                                    'background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; text-decoration: none; display: inline-block;' :
                                                    'background: linear-gradient(135deg, #ffc107, #ff9f1c); color: #212529; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; text-decoration: none; display: inline-block;' ?>"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='<?= $contact['status'] == 1 ? '0 4px 15px rgba(40, 167, 69, 0.3)' : '0 4px 15px rgba(255, 193, 7, 0.3)' ?>';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <?= $contact['status'] == 1 ? 'خوانده شده' : 'خوانده نشده' ?>
                                    </a>
                                </td>
                                <td>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?= $contact['id'] ?>"
                                        style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(245, 87, 108, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </td>
                            </tr>
                            <!-- Modal -->
                            <div class="modal fade" id="deleteModal<?= $contact['id'] ?>" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                                        <div class="modal-header" style="border-bottom: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <h5 class="modal-title" style="color: #003260; font-weight: 700; font-size: 1.3rem; display: flex; align-items: center; gap: 10px;">
                                                <i class="bi bi-exclamation-triangle-fill" style="color: #f5576c;"></i>
                                               حذف پیام <?= $contact['name'] ?>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="color: #555; font-size: 1.1rem; padding: 1.5rem;">
                                            <p>
                                                آیا از حذف پیام <?= $contact['name'] ?> مطمئن هستید ؟
                                            </p>
                                        </div>
                                        <div class="modal-footer" style="border-top: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                                style="border-radius: 10px; padding: 10px 30px; background: #e0e0e0; border: none; color: #555; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='#d0d0d0'"
                                                onmouseout="this.style.backgroundColor='#e0e0e0'">بستن</button>
                                            <a class="btn" type="button" href="<?= Url("controller/contact_us/deleteController.php?id=" . $contact['id']) ?>"
                                                style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; border-radius: 10px; padding: 10px 30px; font-weight: 600; font-size: 1rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 20px rgba(245, 87, 108, 0.3)';"
                                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">حذف</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
require_once "../layouts/footer.php";
?>
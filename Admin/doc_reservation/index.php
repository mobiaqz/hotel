<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$rooms = $conn->query("SELECT id, title, room_number FROM `rooms` WHERE status = 1")->fetchAll();
$query = "SELECT doc_reservation.*, users.full_name AS user_name, rooms.title AS room_title, rooms.room_number FROM `doc_reservation` LEFT JOIN `reservation` ON doc_reservation.reservation_id = reservation.id LEFT JOIN `users` ON reservation.user_id = users.id LEFT JOIN `rooms` ON doc_reservation.room_id = rooms.id";
$params = [];
if (isset($_GET['reservation_id']) && !empty($_GET['reservation_id'])) {
    $query .= " WHERE doc_reservation.reservation_id = ?";
    $params[] = $_GET['reservation_id'];
}
$query .= " ORDER BY doc_reservation.id DESC";
$stm = $conn->prepare($query);
$stm->execute($params);
$doc_reservations = $stm->fetchAll();
?>
<div class="col-12 col-md-9 col-lg-10 p-4" id="content">
    <?php
    if (!empty($_SESSION['done']) && $_SESSION['done'] != "") {
    ?>
        <div class="alert alert-success" role="alert" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #d4edda, #c3e6cb); color: #155724; font-size: 0.95rem; padding: 0.8rem 1.2rem; margin-bottom: 1.5rem;">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $_SESSION['done'] ?>
            <?php
            $_SESSION['done'] = "";
            ?>
        </div>
    <?php
    } elseif (!empty($_SESSION['error']) && isset($_SESSION['error'])) {
    ?>
        <div class="alert alert-danger" role="alert" style="border-radius: 10px; border: none; background: linear-gradient(135deg, #f8d7da, #f5c6cb); color: #721c24; font-size: 0.95rem; padding: 0.8rem 1.2rem; margin-bottom: 1.5rem;">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <?= $_SESSION['error'] ?>
            <?php
            $_SESSION['error'] = "";
            ?>
        </div>
    <?php
    }
    ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">لیست مدارک</h1>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>رزروکننده</th>
                            <th>اتاق</th>
                            <th>نام همراه</th>
                            <th>نام خانوادگی</th>
                            <th>کد ملی</th>
                            <th>شماره تماس</th>
                            <th>تصویر کارت ملی</th>
                            <th>توضیحات</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (count($doc_reservations) > 0) {
                            foreach ($doc_reservations as $doc) {
                        ?>
                                <tr>
                                    <td><?= $doc['id'] ?></span></td>
                                    <td><?= $doc['user_name'] ?></td>
                                    <td><?= $doc['room_title'] ?></td>
                                    <td><?= $doc['first_name'] ?></td>
                                    <td><?= $doc['last_name'] ?></td>
                                    <td><?= $doc['national_number'] ?></td>
                                    <td><?= $doc['phone_number'] ?></td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <?php
                                        if (!empty($doc['image']) && file_exists("../../public/docreservation_images/" . $doc['image'])) {
                                        ?>
                                            <img width="80px" height="55px" src="<?= Assets("docreservation_images/" . $doc['image']) ?>"
                                                style="cursor: pointer; transition: all 0.3s ease;"
                                                onclick="showImage(this.src, '<?= $doc['first_name'] . ' ' . $doc['last_name'] ?>')"
                                                onmouseover="this.style.transform='scale(1.05)'; this.style.borderColor='#667eea';"
                                                onmouseout="this.style.transform='scale(1)'; this.style.borderColor='rgba(0, 50, 96, 0.1)';">
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td style="max-width: 80px; word-wrap: break-word; word-break: break-word;">
                                        <?= $doc['description'] ?>
                                    </td>
                                    <td>
                                        <a class="btn"
                                            href="<?= Url("controller/doc_reservation/statusController.php?id=" . $doc['id']) ?>"
                                            style="<?= $doc['status'] == 1 ?
                                                        'background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px; height: 34px; line-height: 1; min-width: 85px;' :
                                                        'background: linear-gradient(135deg, #f5576c, #e74c3c); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px; height: 34px; line-height: 1; min-width: 85px;' ?>"
                                            onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='<?= $doc['status'] == 1 ? '0 4px 15px rgba(40, 167, 69, 0.3)' : '0 4px 15px rgba(245, 87, 108, 0.3)' ?>';"
                                            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                            <?= $doc['status'] == 1 ? 'تاییدشده' : 'تاییدنشده' ?>
                                        </a>
                                    </td>
                                    <td>
                                        <button type="button" class="btn" data-bs-toggle="modal"
                                            data-bs-target="#editDocModal<?= $doc['id'] ?>"
                                            style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                            onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';"
                                            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                            <i class="bi bi-pencil-square"></i> ویرایش
                                        </button>
                                        <button type="button" class="btn" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?= $doc['id'] ?>"
                                            style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                            onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(245, 87, 108, 0.3)';"
                                            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                            <i class="bi bi-trash"></i> حذف
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal ویرایش مدرک -->
                                <div class="modal fade" id="editDocModal<?= $doc['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
                                            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                                                <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span>ویرایش مدرک - <?= $doc['first_name'] . ' ' . $doc['last_name'] ?></span>
                                                </h5>
                                            </div>
                                            <div class="modal-body" style="padding: 1.8rem;">
                                                <form action="<?= Url("controller/doc_reservation/updateController.php?id=" . $doc['id']) ?>" method="POST" enctype="multipart/form-data" id="editDocForm<?= $doc['id'] ?>">
                                                    <input type="hidden" name="reservation_id" value="<?= $doc['reservation_id'] ?>">
                                                    <input type="hidden" name="room_id" value="<?= $doc['room_id'] ?>">

                                                    <div class="row">
                                                        <div class="form-group col-md-6 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">نام</label>
                                                            <input name="first_name" type="text" class="form-control mt-1" value="<?= $doc['first_name'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        </div>
                                                        <div class="form-group col-md-6 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">نام خانوادگی</label>
                                                            <input name="last_name" type="text" class="form-control mt-1" value="<?= $doc['last_name'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        </div>
                                                        <div class="form-group col-md-6 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">کد ملی</label>
                                                            <input name="national_number" type="text" class="form-control mt-1" value="<?= $doc['national_number'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        </div>
                                                        <div class="form-group col-md-6 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">شماره تلفن</label>
                                                            <input name="phone_number" type="text" class="form-control mt-1" value="<?= $doc['phone_number'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        </div>
                                                        <div class="form-group col-md-12 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تصویر کارت ملی</label>
                                                            <input name="image" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                            <?php if (!empty($doc['image'])): ?>
                                                                <small class="text-muted mt-1 d-block">تصویر فعلی: <?= $doc['image'] ?></small>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="form-group col-md-12 mb-3">
                                                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                                                            <textarea name="description" class="form-control mt-1" rows="3" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $doc['description'] ?></textarea>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer" style="border-top: 1px solid #eee; padding: 1.2rem 1.8rem;">
                                                <button type="button" class="btn" data-bs-dismiss="modal" style="background: #f5f5f5; color: #555; border: none; padding: 8px 28px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.background='#e8e8e8';"
                                                    onmouseout="this.style.background='#f5f5f5';">
                                                    انصراف
                                                </button>
                                                <button type="submit" form="editDocForm<?= $doc['id'] ?>" class="btn"
                                                    style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 32px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
                                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                    <i class="bi bi-check2-circle me-1"></i>ذخیره تغییرات
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal حذف -->
                                <div class="modal fade" id="deleteModal<?= $doc['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                                            <div class="modal-header" style="border-bottom: 2px solid rgba(0, 50, 96, 0.1); padding: 1.5rem;">
                                                <h5 class="modal-title" style="color: #003260; font-weight: 700; font-size: 1.3rem; display: flex; align-items: center; gap: 10px;">
                                                    <i class="bi bi-exclamation-triangle-fill" style="color: #f5576c;"></i>
                                                    حذف مدرک <?= $doc['first_name'] . ' ' . $doc['last_name'] ?>
                                                </h5>
                                            </div>
                                            <div class="modal-body" style="color: #555; font-size: 1.1rem; padding: 1.5rem;">
                                                <p>آیا از حذف مدرک <?= $doc['first_name'] . ' ' . $doc['last_name'] ?> مطمئن هستید ؟</p>
                                            </div>
                                            <div class="modal-footer" style="border-top: 2px solid rgba(0, 50, 96, 0.1); padding: 1.5rem;">
                                                <button type="button" class="btn" data-bs-dismiss="modal"
                                                    style="border-radius: 10px; padding: 10px 30px; background: #e0e0e0; border: none; color: #555; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.backgroundColor='#d0d0d0'"
                                                    onmouseout="this.style.backgroundColor='#e0e0e0'">بستن</button>
                                                <a class="btn" type="button" href="<?= Url("controller/doc_reservation/deleteController.php?id=" . $doc['id']) ?>"
                                                    style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; border-radius: 10px; padding: 10px 30px; font-weight: 600; font-size: 1rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 20px rgba(245, 87, 108, 0.3)';"
                                                    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">حذف</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="11" class="text-center py-4" style="color: #999;">
                                    <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                    هیچ مدرکی ثبت نشده است
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
function showImage(src, name) {
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.85); z-index: 9999;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; padding: 20px;
    `;
    const img = document.createElement('img');
    img.src = src;
    img.style.cssText = `
        max-width: 90%; max-height: 80vh;
        border-radius: 12px; box-shadow: 0 4px 40px rgba(0,0,0,0.4);
        object-fit: contain;
    `;
    const closeBtn = document.createElement('div');
    closeBtn.style.cssText = `
        position: absolute; top: 20px; right: 30px;
        color: white; font-size: 2rem; cursor: pointer;
        transition: all 0.3s ease;
        font-family: Arial, sans-serif;
    `;
    closeBtn.innerHTML = '&times;';
    closeBtn.onmouseover = function() { this.style.transform = 'scale(1.2)'; };
    closeBtn.onmouseout = function() { this.style.transform = 'scale(1)'; };
    overlay.appendChild(closeBtn);
    overlay.appendChild(img);
    document.body.appendChild(overlay);
    overlay.onclick = function(e) {
        if (e.target === overlay || e.target === closeBtn) {
            document.body.removeChild(overlay);
        }
    };
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.body.contains(overlay)) {
            document.body.removeChild(overlay);
        }
    });
}
</script>
<?php
require_once "../layouts/footer.php";
?>
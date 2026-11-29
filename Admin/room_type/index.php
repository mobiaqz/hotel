<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$room_types = $conn->query("SELECT * FROM `room_type` ORDER BY room_type.id DESC")->fetchAll();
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">دسته بندی اتاق ها</h1>
        <button type="button" class="btn"
            style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 25px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
            data-bs-toggle="modal" data-bs-target="#addRoomTypeModal"
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <i class="bi bi-plus-circle"></i> افزودن دسته‌بندی
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>عنوان</th>
                            <th>توضیحات</th>
                            <th>وضعیت</th>
                            <th>عملیات ها</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($room_types as $room_type) {
                        ?>
                            <tr>
                                <td><?= $room_type['id'] ?></td>
                                <td><?= $room_type['title'] ?></td>
                                <td><?= $room_type['description'] ?></td>
                                    <td>
                                        <a class="btn"
                                            href="<?= Url("controller/room_type/statusController.php?id=" . $room_type['id']) ?>"
                                            style="<?= $room_type['status'] == 1 ?
                                                        'background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.90rem; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px; height: 34px; line-height: 1; min-width: 85px;' :
                                                        'background: linear-gradient(135deg, #f5576c, #e74c3c); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.90rem; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px; height: 34px; line-height: 1; min-width: 85px;' ?>"
                                            onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='<?= $room_type['status'] == 1 ? '0 4px 15px rgba(40, 167, 69, 0.3)' : '0 4px 15px rgba(245, 87, 108, 0.3)' ?>';"
                                            onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                            <?= $room_type['status'] == 1 ? 'فعال' : 'غیرفعال' ?>
                                        </a>
                                    </td>
                                <td>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#updateModal<?= $room_type['id'] ?>"
                                        style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-pencil-square"></i> ویرایش
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal ویرایش دسته‌بندی اتاق -->
                            <div class="modal fade" id="updateModal<?= $room_type['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                                            <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>ویرایش دسته بندی <?= $room_type['title'] ?></span>
                                            </h5>
                                        </div>
                                        <form action="<?= Url("controller/room_type/updateController.php?id=" . $room_type['id']) ?>" method="POST" id="editForm<?= $room_type['id'] ?>">
                                            <div class="modal-body" style="padding: 1.8rem;">
                                                <div class="row">
                                                    <div class="form-group col-md-12 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عنوان</label>
                                                        <input name="title" type="text" class="form-control mt-1" value="<?= $room_type['title'] ?>"
                                                            style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>
                                                    <div class="form-group col-md-12 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                                                        <textarea name="description" class="form-control mt-1" rows="3"
                                                            style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $room_type['description'] ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="border-top: 1px solid #eee; padding: 1.2rem 1.8rem;">
                                                <button type="button" class="btn" data-bs-dismiss="modal" style="background: #f5f5f5; color: #555; border: none; padding: 8px 28px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.background='#e8e8e8';"
                                                    onmouseout="this.style.background='#f5f5f5';">
                                                    انصراف
                                                </button>
                                                <button type="submit" form="editForm<?= $room_type['id'] ?>" class="btn"
                                                    style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 32px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
                                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                    <i class="bi bi-check2-circle me-1"></i>ذخیره تغییرات
                                                </button>
                                            </div>
                                        </form>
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

<!-- Modal افزودن دسته‌بندی جدید -->
<div class="modal fade" id="addRoomTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>افزودن دسته‌بندی جدید</span>
                </h5>
            </div>
            <div class="modal-body" style="padding: 1.8rem;">
                <form action="<?= Url("controller/room_type/insertController.php") ?>" method="POST" id="addRoomTypeForm">
                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عنوان</label>
                            <input name="title" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                            <textarea name="description" class="form-control mt-1" rows="3" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"></textarea>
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
                <button type="submit" form="addRoomTypeForm" class="btn"
                    style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 32px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <i class="bi bi-check2-circle me-1"></i>افزودن
                </button>
            </div>
        </div>
    </div>
</div>
<?php
require_once "../layouts/footer.php";
?>
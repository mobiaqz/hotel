<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$galleries = $conn->query("SELECT room_gallery.* , rooms.title AS room_title FROM `room_gallery` INNER JOIN `rooms` ON room_gallery.room_id=rooms.id ORDER BY room_gallery.id DESC")->fetchAll();
$rooms = $conn->query("SELECT id , title FROM `rooms`")->fetchAll();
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">گالری اتاق ها</h1>
        <button type="button" class="btn"
            style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 25px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
            data-bs-toggle="modal" data-bs-target="#addGalleryModal"
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <i class="bi bi-plus-circle"></i> افزودن به گالری
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>نام اتاق</th>
                            <th>تصویر</th>
                            <th>عملیات ها</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($galleries as $gallery) {
                        ?>
                            <tr>
                                <td><?= $gallery['id'] ?></td>
                                <td><?= $gallery['room_title'] ?></td>
                                <td>
                                    <?php
                                    if (!empty($gallery['image']) && file_exists("../../public/room_gallery/" . $gallery['image'])) {
                                    ?>
                                        <img width="50px" height="50px" src="<?= Assets("room_gallery/" . $gallery['image']) ?>" alt="">
                                    <?php
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#editGalleryModal<?= $gallery['id'] ?>"
                                        style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-pencil-square"></i> ویرایش
                                    </button>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?= $gallery['id'] ?>"
                                        style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; padding: 6px 18px; border-radius: 8px; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(245, 87, 108, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal ویرایش گالری -->
                            <div class="modal fade" id="editGalleryModal<?= $gallery['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                                            <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>ویرایش گالری</span>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="padding: 1.8rem;">
                                            <form action="<?= Url("controller/room_gallery/updateController.php?id=" . $gallery['id']) ?>" method="POST" enctype="multipart/form-data" id="editGalleryForm<?= $gallery['id'] ?>">
                                                <div class="row">
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عکس</label>
                                                        <input name="image" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        <?php if (!empty($gallery['image'])): ?>
                                                            <small class="text-muted mt-1 d-block">تصویر فعلی: <?= $gallery['image'] ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">انتخاب اتاق</label>
                                                        <select name="room_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                            <?php
                                                            foreach ($rooms as $room) {
                                                            ?>
                                                                <option value="<?= $room['id'] ?>" <?= ($room['id'] == $gallery['room_id']) ? 'selected' : '' ?>>
                                                                    <?= $room['title'] ?>
                                                                </option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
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
                                            <button type="submit" form="editGalleryForm<?= $gallery['id'] ?>" class="btn"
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
                            <div class="modal fade" id="deleteModal<?= $gallery['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                                        <div class="modal-header" style="border-bottom: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <h5 class="modal-title" style="color: #003260; font-weight: 700; font-size: 1.3rem; display: flex; align-items: center; gap: 10px;">
                                                <i class="bi bi-exclamation-triangle-fill" style="color: #f5576c;"></i>
                                                حذف از گالری <?= $gallery['room_title'] ?>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="color: #555; font-size: 1.1rem; padding: 1.5rem;">
                                            <p>آیا از حذف این عکس از گالری <?= $gallery['room_title'] ?> مطمئن هستید ؟</p>
                                        </div>
                                        <div class="modal-footer" style="border-top: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <button type="button" class="btn" data-bs-dismiss="modal"
                                                style="border-radius: 10px; padding: 10px 30px; background: #e0e0e0; border: none; color: #555; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='#d0d0d0'"
                                                onmouseout="this.style.backgroundColor='#e0e0e0'">بستن</button>
                                            <a class="btn" type="button" href="<?= Url("controller/room_gallery/deleteController.php?id=" . $gallery['id']) ?>"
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

<!-- Modal افزودن گالری -->
<div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>افزودن گالری جدید</span>
                </h5>
            </div>
            <div class="modal-body" style="padding: 1.8rem;">
                <form action="<?= Url("controller/room_gallery/insertController.php") ?>" method="POST" enctype="multipart/form-data" id="addGalleryForm">
                    <div class="row">
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عکس</label>
                            <input name="image" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">انتخاب اتاق</label>
                            <select name="room_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                <?php
                                foreach ($rooms as $room) {
                                ?>
                                    <option value="<?= $room['id'] ?>"><?= $room['title'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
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
                <button type="submit" form="addGalleryForm" class="btn"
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
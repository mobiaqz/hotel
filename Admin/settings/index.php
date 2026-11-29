<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$settings = $conn->query("SELECT * FROM `settings`")->fetch();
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">تنظیمات</h1>
        <button type="button" class="btn" 
            style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 25px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
            data-bs-toggle="modal" data-bs-target="#editSettingsModal"
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <i class="bi bi-pencil-square"></i> ویرایش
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
                            <th>لوگو</th>
                            <th>توضیحات</th>
                            <th>آدرس</th>
                            <th>تلفن</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $settings['id'] ?></td>
                            <td><?= $settings['title'] ?></td>
                            <td>
                                <?php
                                if (!empty($settings['logo']) && file_exists("../../public/settings_images/" . $settings['logo'])) {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("settings_images/" . $settings['logo']) ?>" alt="">
                                <?php
                                } else {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("settings_images/default-logo.png") ?>" alt="">
                                <?php
                                }
                                ?>
                            </td>
                            <td><?= $settings['description'] ?></td>
                            <td><?= $settings['address'] ?></td>
                            <td><?= $settings['phone'] ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal ویرایش تنظیمات -->
<div class="modal fade" id="editSettingsModal" tabindex="-1" aria-labelledby="editSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                <h5 class="modal-title" id="editSettingsModalLabel" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                    <i class="bi bi-gear-fill"></i>
                    <span>ویرایش تنظیمات</span>
                </h5>
            </div>
            <div class="modal-body" style="padding: 1.8rem;">
                <form action="<?= Url("controller/settings/updateController.php") ?>" method="POST" enctype="multipart/form-data" id="editSettingsForm">
                    <div class="row">
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عنوان</label>
                            <input name="title" type="text" class="form-control mt-1" value="<?= $settings['title'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">لوگو</label>
                            <input name="logo" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php if (!empty($settings['logo'])): ?>
                                <small class="text-muted mt-1 d-block">لوگو فعلی: <?= $settings['logo'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">آدرس</label>
                            <input name="address" type="text" class="form-control mt-1" value="<?= $settings['address'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تلفن</label>
                            <input name="phone" type="text" class="form-control mt-1" value="<?= $settings['phone'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                            <textarea name="description" class="form-control mt-1" rows="3" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $settings['description'] ?></textarea>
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
                <button type="submit" form="editSettingsForm" class="btn" 
                    style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 32px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(102, 126, 234, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <i class="bi bi-check2-circle me-1"></i>ذخیره تغییرات
                </button>
            </div>
        </div>
    </div>
</div>

<?php
require_once "../layouts/footer.php";
?>
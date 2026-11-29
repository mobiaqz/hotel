<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$about_us = $conn->query("SELECT * FROM `about_us`")->fetch();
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">درباره ما</h1>
        <button type="button" class="btn" 
            style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 25px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
            data-bs-toggle="modal" data-bs-target="#editAboutUsModal"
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
                            <th>تصویر اول</th>
                            <th>تصویر دوم</th>
                            <th>تصویر سوم</th>
                            <th>توضیحات</th>
                            <th>محتوا</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $about_us['id'] ?></td>
                            <td><?= $about_us['title'] ?></td>
                            <td>
                                <?php
                                if (!empty($about_us['image_1']) && file_exists("../../public/aboutus_images/" . $about_us['image_1'])) {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/" . $about_us['image_1']) ?>" alt="">
                                <?php
                                } else {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/default-image.jpg") ?>" alt="">
                                <?php
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if (!empty($about_us['image_2']) && file_exists("../../public/aboutus_images/" . $about_us['image_2'])) {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/" . $about_us['image_2']) ?>" alt="">
                                <?php
                                } else {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/default-image.jpg") ?>" alt="">
                                <?php
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if (!empty($about_us['image_3']) && file_exists("../../public/aboutus_images/" . $about_us['image_3'])) {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/" . $about_us['image_3']) ?>" alt="">
                                <?php
                                } else {
                                ?>
                                    <img width="50px" height="50px" src="<?= Assets("aboutus_images/default-image.jpg") ?>" alt="">
                                <?php
                                }
                                ?>
                            </td>
                            <td><?= $about_us['description'] ?></td>
                            <td style="max-width: 1000px;"><?= $about_us['content'] ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal ویرایش درباره ما -->
<div class="modal fade" id="editAboutUsModal" tabindex="-1" aria-labelledby="editAboutUsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                <h5 class="modal-title" id="editAboutUsModalLabel" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>ویرایش درباره ما</span>
                </h5>
            </div>
            <div class="modal-body" style="padding: 1.8rem;">
                <form action="<?= Url("controller/about_us/updateController.php") ?>" method="POST" enctype="multipart/form-data" id="editAboutUsForm">
                    <div class="row">
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">عنوان</label>
                            <input name="title" type="text" class="form-control mt-1" value="<?= $about_us['title'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تصویر اول</label>
                            <input name="image_1" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php if (!empty($about_us['image_1'])): ?>
                                <small class="text-muted mt-1 d-block">تصویر فعلی: <?= $about_us['image_1'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تصویر دوم</label>
                            <input name="image_2" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php if (!empty($about_us['image_2'])): ?>
                                <small class="text-muted mt-1 d-block">تصویر فعلی: <?= $about_us['image_2'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تصویر سوم</label>
                            <input name="image_3" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php if (!empty($about_us['image_3'])): ?>
                                <small class="text-muted mt-1 d-block">تصویر فعلی: <?= $about_us['image_3'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                            <textarea name="description" class="form-control mt-1" rows="5" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $about_us['description'] ?></textarea>
                        </div>
                        <div class="form-group col-md-6 mb-3">
                            <label style="font-weight: 600; font-size: 0.9rem; color: #555;">محتوا</label>
                            <textarea name="content" class="form-control mt-1" rows="5" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $about_us['content'] ?></textarea>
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
                <button type="submit" form="editAboutUsForm" class="btn" 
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
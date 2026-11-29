<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$rooms = $conn->query("SELECT * FROM `rooms` WHERE status = 1 ORDER BY id DESC")->fetchAll();
$users = $conn->query("SELECT * FROM `users` ORDER BY id DESC")->fetchAll();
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">ثبت رزرو جدید</h1>
    </div>
    <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
        <div class="card-body" style="padding: 2rem;">
            <form action="<?= Url("controller/reservation_register/insertController.php") ?>" method="POST" id="addReservationForm">
                <div class="row">
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">کاربر</label>
                        <select name="user_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php
                            foreach ($users as $user) {
                            ?>
                                <option value="<?= $user['id'] ?>"><?= $user['full_name'] ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">اتاق</label>
                        <select name="room_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <?php
                            foreach ($rooms as $room) {
                            ?>
                                <option value="<?= $room['id'] ?>"><?= $room['title'] ?> - شماره <?= $room['room_number'] ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تاریخ شروع</label>
                        <input name="start_date" type="date" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;" min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تاریخ پایان</label>
                        <input name="end_date" type="date" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;" min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">ساعت شروع</label>
                        <input name="start_time" type="text" class="form-control mt-1" placeholder="مثال: 00:00"
                            pattern="[0-9]{2}:[0-9]{2}"
                            style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">ساعت پایان</label>
                        <input name="end_time" type="text" class="form-control mt-1" placeholder="مثال: 12:00"
                            pattern="[0-9]{2}:[0-9]{2}"
                            style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">قیمت</label>
                        <input name="price" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تعداد نفرات</label>
                        <input name="count" type="number" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">وضعیت</label>
                        <select name="status" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                            <option value="0">رزرو موقت</option>
                            <option value="1">پرداخت شده</option>
                            <option value="2">پرداخت نشده</option>
                            <option value="3">چک اوت</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                        <textarea name="description" class="form-control mt-1" rows="1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"></textarea>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 10px 35px; border-radius: 10px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(0, 50, 96, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                        <i class="bi bi-check2-circle me-1"></i>ثبت رزرو
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
require_once "../layouts/footer.php";
?>
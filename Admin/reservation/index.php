<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
$reservations = $conn->query("SELECT reservation.* , users.full_name as username , rooms.title as room_title , rooms.room_number as room_number FROM `reservation` LEFT JOIN `users` ON reservation.user_id=users.id LEFT JOIN `rooms` ON reservation.room_id=rooms.id ORDER BY reservation.id DESC");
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
        <h1 class="h4 mb-0" style="color: #003260; font-weight: 700;">لیست رزروها</h1>
        <a href="<?= Url("Admin/reservation_register/index.php") ?>" class="btn" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 8px 25px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(0, 50, 96, 0.4)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
            <i class="bi bi-plus-circle"></i> ثبت رزرو جدید
        </a>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>آیدی</th>
                            <th>رزروکننده</th>
                            <th>همراهان</th>
                            <th>اتاق</th>
                            <th>تاریخ شروع</th>
                            <th>تاریخ پایان</th>
                            <th>ساعت شروع</th>
                            <th>ساعت پایان</th>
                            <th>قیمت</th>
                            <th>تعداد</th>
                            <th>وضعیت</th>
                            <th>توضیحات</th>
                            <th>عملیات ها</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($reservations as $reservation) {
                        ?>
                            <tr>
                                <td><?= $reservation['id'] ?></td>
                                <td><?= $reservation['username'] ?></td>
                                <td>
                                    <a href="<?= Url("Admin/doc_reservation/index.php?reservation_id=" . $reservation['id']) ?>"
                                        style="color: #667eea; text-decoration: none; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 4px;"
                                        onmouseover="this.style.color='#003260'; this.style.transform='scale(1.05)';"
                                        onmouseout="this.style.color='#667eea'; this.style.transform='scale(1)';">
                                        <i class="bi bi-info-circle" style="font-size: 0.9rem;"></i>
                                        جزئیات
                                    </a>
                                </td>
                                <td><?= $reservation['room_title'] ?></td>
                                <td><?= date('Y/m/d', strtotime($reservation['start_date'])) ?></td>
                                <td><?= date('Y/m/d', strtotime($reservation['end_date'])) ?></td>
                                <td><?= date('H:i', strtotime($reservation['start_time'])) ?></td>
                                <td><?= date('H:i', strtotime($reservation['end_time'])) ?></td>
                                <td><?= number_format($reservation['price']) ?></td>
                                <td><?= $reservation['count'] ?></td>
                                <td>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#statusModal<?= $reservation['id'] ?>"
                                        style="<?php
                                                $statusClass = '';
                                                switch ($reservation['status']) {
                                                    case 0:
                                                        $statusClass = 'background: linear-gradient(135deg, #ffc107, #ff9f1c);';
                                                        break;
                                                    case 1:
                                                        $statusClass = 'background: linear-gradient(135deg, #00b894, #00a86b);';
                                                        break;
                                                    case 2:
                                                        $statusClass = 'background: linear-gradient(135deg, #f5576c, #e74c3c);';
                                                        break;
                                                    case 3:
                                                        $statusClass = 'background: linear-gradient(135deg, #6c757d, #5a6268);';
                                                        break;
                                                    default:
                                                        $statusClass = 'background: #6c757d;';
                                                }
                                                echo $statusClass;
                                                ?> color: white; border: none; padding: 4px 10px; border-radius: 6px; font-weight: 500; font-size: 0.75rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 3px; height: 29px; line-height: 1; max-width: 90px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.15)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <?php
                                        $statusText = '';
                                        switch ($reservation['status']) {
                                            case 0:
                                                $statusText = 'رزرو موقت';
                                                break;
                                            case 1:
                                                $statusText = 'پرداخت شده';
                                                break;
                                            case 2:
                                                $statusText = 'پرداخت نشده';
                                                break;
                                            case 3:
                                                $statusText = 'چک اوت';
                                                break;
                                            default:
                                                $statusText = 'نامشخص';
                                        }
                                        echo $statusText;
                                        ?>
                                        <i class="bi bi-chevron-down" style="font-size: 0.55rem;"></i>
                                    </button>
                                </td>
                                <td><?= $reservation['description'] ?></td>
                                <td>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#uploadDocModal<?= $reservation['id'] ?>"
                                        style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; border: none; padding: 4px 12px; border-radius: 6px; font-weight: 500; font-size: 0.75rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(23, 162, 184, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-upload"></i> مدارک
                                    </button>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#editRoomModal<?= $reservation['id'] ?>"
                                        style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border: none; padding: 4px 12px; border-radius: 6px; font-weight: 500; font-size: 0.75rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-pencil-square"></i> ویرایش
                                    </button>
                                    <button type="button" class="btn" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal<?= $reservation['id'] ?>"
                                        style="background: linear-gradient(135deg, #f5576c, #ff6b81); color: white; border: none; padding: 4px 12px; border-radius: 6px; font-weight: 500; font-size: 0.75rem; transition: all 0.3s ease;"
                                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(245, 87, 108, 0.3)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal تغییر وضعیت -->
                            <div class="modal fade" id="statusModal<?= $reservation['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="border-bottom: 2px solid rgba(0, 50, 96, 0.1); padding: 1rem 1.5rem;">
                                            <h5 class="modal-title" style="color: #003260; font-weight: 700; font-size: 1rem; display: flex; align-items: center; gap: 8px;">
                                                <i class="bi bi-arrow-repeat"></i>
                                                تغییر وضعیت
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="padding: 1.5rem;">
                                            <form action="<?= Url("controller/reservation/statusController.php?id=" . $reservation['id']) ?>" method="POST" id="statusForm<?= $reservation['id'] ?>">
                                                <div class="form-group">
                                                    <label style="font-weight: 600; font-size: 0.85rem; color: #555; margin-bottom: 0.5rem;">وضعیت جدید</label>
                                                    <select name="status" class="form-control" style="border-radius: 8px; border: 2px solid #e8e8e8; padding: 10px 14px; font-size: 0.9rem; transition: all 0.3s ease;"
                                                        onfocus="this.style.borderColor='#4a90d9'; this.style.boxShadow='0 0 0 3px rgba(74, 144, 217, 0.1)';"
                                                        onblur="this.style.borderColor='#e8e8e8'; this.style.boxShadow='none';">
                                                        <option value="0" <?= $reservation['status'] == 0 ? 'selected' : '' ?>>رزرو موقت</option>
                                                        <option value="1" <?= $reservation['status'] == 1 ? 'selected' : '' ?>>پرداخت شده</option>
                                                        <option value="2" <?= $reservation['status'] == 2 ? 'selected' : '' ?>>پرداخت نشده</option>
                                                        <option value="3" <?= $reservation['status'] == 3 ? 'selected' : '' ?>>چک اوت</option>
                                                    </select>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer" style="border-top: 2px solid rgba(0, 50, 96, 0.1); padding: 1rem 1.5rem;">
                                            <button type="button" class="btn" data-bs-dismiss="modal"
                                                style="border-radius: 8px; padding: 6px 20px; background: #f5f5f5; border: none; color: #555; font-weight: 500; font-size: 0.85rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.background='#e8e8e8';"
                                                onmouseout="this.style.background='#f5f5f5';">انصراف</button>
                                            <button type="submit" form="statusForm<?= $reservation['id'] ?>" class="btn"
                                                style="background: linear-gradient(135deg, #667eea 0%, #003260 100%);; color: white; border: none; padding: 6px 25px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 15px rgba(0, 50, 96, 0.3)';"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                <i class="bi bi-check2"></i> تایید
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal آپلود مدارک -->
                            <div class="modal fade" id="uploadDocModal<?= $reservation['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                                            <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                                                <i class="bi bi-upload"></i>
                                                <span>آپلود مدارک - <?= $reservation['username'] ?></span>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="padding: 1.8rem;">
                                            <form action="<?= Url("controller/reservation/uploadDocController.php") ?>" method="POST" enctype="multipart/form-data" id="uploadForm<?= $reservation['id'] ?>">
                                                <input type="hidden" name="reservation_id" value="<?= $reservation['id'] ?>">
                                                <input type="hidden" name="room_id" value="<?= $reservation['room_id'] ?>">
                                                <div class="row">
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">نام</label>
                                                        <input name="first_name" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">نام خانوادگی</label>
                                                        <input name="last_name" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">کد ملی</label>
                                                        <input name="national_number" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">شماره تلفن</label>
                                                        <input name="phone_number" type="text" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">وضعیت</label>
                                                        <select name="status" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                            <option value="1" selected>تایید شده</option>
                                                            <option value="0">رد شده</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">آپلود مدارک</label>
                                                        <input name="image" type="file" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                        <small class="text-muted">فرمت‌های مجاز: jpg, jpeg, png, pdf</small>
                                                    </div>
                                                    <div class="form-group col-md-12 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                                                        <textarea name="description" class="form-control mt-1" rows="2" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"></textarea>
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
                                            <button type="submit" form="uploadForm<?= $reservation['id'] ?>" class="btn"
                                                style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; border: none; padding: 8px 32px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(23, 162, 184, 0.4)';"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                <i class="bi bi-check2-circle me-1"></i>آپلود
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal ویرایش رزرو -->
                            <div class="modal fade" id="editRoomModal<?= $reservation['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #003260 100%); color: white; border-radius: 15px 15px 0 0; border: none; padding: 1.2rem 1.8rem;">
                                            <h5 class="modal-title" style="font-weight: 600; display: flex; align-items: center; gap: 12px;">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>ویرایش رزرو <?= $reservation['username'] ?></span>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="padding: 1.8rem;">
                                            <form action="<?= Url("controller/reservation/updateController.php?id=" . $reservation['id']) ?>" method="POST" id="editForm<?= $reservation['id'] ?>">
                                                <div class="row">
                                                    <!-- انتخاب رزرو کننده -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">رزرو کننده</label>
                                                        <select name="user_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                            <?php
                                                            // دریافت لیست کاربران
                                                            $users = $conn->query("SELECT id, full_name FROM `users` ORDER BY full_name ASC")->fetchAll();
                                                            foreach ($users as $user) {
                                                            ?>
                                                                <option value="<?= $user['id'] ?>" <?= ($user['id'] == $reservation['user_id']) ? 'selected' : '' ?>>
                                                                    <?= htmlspecialchars($user['full_name']) ?>
                                                                </option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <!-- انتخاب اتاق -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">اتاق</label>
                                                        <select name="room_id" class="form-control mt-1" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                            <?php
                                                            $rooms = $conn->query("SELECT * FROM `rooms` WHERE status = 1")->fetchAll();
                                                            foreach ($rooms as $room) {
                                                            ?>
                                                                <option value="<?= $room['id'] ?>" <?= ($room['id'] == $reservation['room_id']) ? 'selected' : '' ?>>
                                                                    <?= $room['title'] ?> - شماره <?= $room['room_number'] ?>
                                                                </option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <!-- تاریخ شروع -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تاریخ شروع</label>
                                                        <input name="start_date" type="date" class="form-control mt-1" value="<?= date('Y-m-d', strtotime($reservation['start_date'])) ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- تاریخ پایان -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تاریخ پایان</label>
                                                        <input name="end_date" type="date" class="form-control mt-1" value="<?= date('Y-m-d', strtotime($reservation['end_date'])) ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- ساعت شروع -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">ساعت شروع</label>
                                                        <input name="start_time" type="time" class="form-control mt-1" value="<?= date('H:i', strtotime($reservation['start_time'])) ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- ساعت پایان -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">ساعت پایان</label>
                                                        <input name="end_time" type="time" class="form-control mt-1" value="<?= date('H:i', strtotime($reservation['end_time'])) ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- قیمت -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">قیمت (تومان)</label>
                                                        <input name="price" type="text" class="form-control mt-1" value="<?= $reservation['price'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- تعداد نفرات -->
                                                    <div class="form-group col-md-6 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">تعداد نفرات</label>
                                                        <input name="count" type="number" class="form-control mt-1" value="<?= $reservation['count'] ?>" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;">
                                                    </div>

                                                    <!-- توضیحات -->
                                                    <div class="form-group col-md-12 mb-3">
                                                        <label style="font-weight: 600; font-size: 0.9rem; color: #555;">توضیحات</label>
                                                        <textarea name="description" class="form-control mt-1" rows="3" style="border-radius: 8px; border: 1px solid #ddd; padding: 8px 14px; font-size: 0.9rem;"><?= $reservation['description'] ?></textarea>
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
                                            <button type="submit" form="editForm<?= $reservation['id'] ?>" class="btn"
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
                            <div class="modal fade" id="deleteModal<?= $reservation['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                                        <div class="modal-header" style="border-bottom: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <h5 class="modal-title" style="color: #003260; font-weight: 700; font-size: 1.3rem; display: flex; align-items: center; gap: 10px;">
                                                <i class="bi bi-exclamation-triangle-fill" style="color: #f5576c;"></i>
                                                حذف رزرو <?= $reservation['username'] ?>
                                            </h5>
                                        </div>
                                        <div class="modal-body" style="color: #555; font-size: 1.1rem; padding: 1.5rem;">
                                            <p>آیا از حذف رزرو <?= $reservation['username'] ?> مطمئن هستید ؟</p>
                                        </div>
                                        <div class="modal-footer" style="border-top: 2px solid rgba(102, 126, 234, 0.1); padding: 1.5rem;">
                                            <button type="button" class="btn" data-bs-dismiss="modal"
                                                style="border-radius: 10px; padding: 10px 30px; background: #e0e0e0; border: none; color: #555; font-weight: 500; font-size: 1rem; transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='#d0d0d0'"
                                                onmouseout="this.style.backgroundColor='#e0e0e0'">بستن</button>
                                            <a class="btn" type="button" href="<?= Url("controller/reservation/deleteController.php?id=" . $reservation['id']) ?>"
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
<?php
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once '../../vendor/autoload.php';

use Morilog\Jalali\Jalalian;
?>
<div class="col-12 col-md-9 col-lg-10 p-4" id="content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h1 class="h3 mb-0" style="color: #003260; font-weight: 700;">داشبورد مدیریت هتل</h1>
        <div style="background: #003260; color: white; padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 20px rgba(0, 50, 96, 0.25); font-size: 0.95rem; font-weight: 500;">
            <i class="bi bi-calendar3" style="font-size: 1.2rem;"></i>
            <span><?= Jalalian::now()->format('%A, %d %B %Y - ساعت H:i') ?></span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 stat-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 30px rgba(0, 50, 96, 0.15)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 0.125rem 0.25rem rgba(0,0,0,0.075)';">
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, rgba(0, 50, 96, 0.1), rgba(0, 50, 96, 0.1)); display: flex; align-items: center; justify-content: center; min-width: 60px;">
                            <i class="bi bi-door-open fs-1" style="color: #003260;"></i>
                        </div>
                        <div>
                            <div class="h5 mb-0" style="color: #2d3436; font-weight: 700; font-size: 1.5rem;"><?= number_format($totalRooms ?? 0) ?></div>
                            <div class="text-muted" style="color: #636e72; font-size: 0.9rem; font-weight: 500;">اتاق‌های هتل</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 stat-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 30px rgba(0, 184, 148, 0.15)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 0.125rem 0.25rem rgba(0,0,0,0.075)';">
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, rgba(0, 184, 148, 0.1), rgba(0, 206, 201, 0.1)); display: flex; align-items: center; justify-content: center; min-width: 60px;">
                            <i class="bi bi-people fs-1" style="color: #00b894;"></i>
                        </div>
                        <div>
                            <div class="h5 mb-0" style="color: #2d3436; font-weight: 700; font-size: 1.5rem;"><?= number_format($totalUsers ?? 0) ?></div>
                            <div class="text-muted" style="color: #636e72; font-size: 0.9rem; font-weight: 500;">کاربران سایت</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 stat-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 30px rgba(253, 203, 110, 0.15)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 0.125rem 0.25rem rgba(0,0,0,0.075)';">
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, rgba(253, 203, 110, 0.1), rgba(253, 203, 110, 0.1)); display: flex; align-items: center; justify-content: center; min-width: 60px;">
                            <i class="bi bi-calendar-check fs-1" style="color: #fdcb6e;"></i>
                        </div>
                        <div>
                            <div class="h5 mb-0" style="color: #2d3436; font-weight: 700; font-size: 1.5rem;"><?= number_format($activeReservations ?? 0) ?></div>
                            <div class="text-muted" style="color: #636e72; font-size: 0.9rem; font-weight: 500;">رزروهای فعال</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 stat-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;"
                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 30px rgba(255, 118, 117, 0.15)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 0.125rem 0.25rem rgba(0,0,0,0.075)';">
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, rgba(255, 118, 117, 0.1), rgba(255, 118, 117, 0.1)); display: flex; align-items: center; justify-content: center; min-width: 60px;">
                            <i class="bi bi-person-badge fs-1" style="color: #ff7675;"></i>
                        </div>
                        <div>
                            <div class="h5 mb-0" style="color: #2d3436; font-weight: 700; font-size: 1.5rem;"><?= number_format($totalAdmins ?? 0) ?></div>
                            <div class="text-muted" style="color: #636e72; font-size: 0.9rem; font-weight: 500;">مدیران سیستم</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-white" style="border-bottom: 2px solid rgba(0, 50, 96, 0.1); padding: 1.25rem 1.5rem;">
            <h5 style="color: #003260; font-weight: 700; margin: 0; font-size: 1.1rem;">
                <i class="bi bi-clock-history me-2" style="color: #003260;"></i>
                آخرین فعالیت‌های هتل
            </h5>
        </div>
        <div class="card-body" style="padding: 0;">
            <ul class="list-group list-group-flush">
                <li class="list-group-item" style="border-bottom: 1px solid rgba(0, 50, 96, 0.05); padding: 1rem 1.5rem; color: #555; font-weight: 500; transition: all 0.3s ease;"
                    onmouseover="this.style.backgroundColor='rgba(0, 50, 96, 0.03)'"
                    onmouseout="this.style.backgroundColor='transparent'">
                    <i class="bi bi-person-plus me-2" style="color: #00b894;"></i>
                    کاربر جدید ثبت نام کرد
                </li>
                <li class="list-group-item" style="border-bottom: 1px solid rgba(0, 50, 96, 0.05); padding: 1rem 1.5rem; color: #555; font-weight: 500; transition: all 0.3s ease;"
                    onmouseover="this.style.backgroundColor='rgba(0, 50, 96, 0.03)'"
                    onmouseout="this.style.backgroundColor='transparent'">
                    <i class="bi bi-door-open me-2" style="color: #003260;"></i>
                    رزرو جدید ثبت شد
                </li>
                <li class="list-group-item" style="border-bottom: 1px solid rgba(0, 50, 96, 0.05); padding: 1rem 1.5rem; color: #555; font-weight: 500; transition: all 0.3s ease;"
                    onmouseover="this.style.backgroundColor='rgba(0, 50, 96, 0.03)'"
                    onmouseout="this.style.backgroundColor='transparent'">
                    <i class="bi bi-cup-hot me-2" style="color: #fdcb6e;"></i>
                    سفارش جدید در کافه ثبت شد
                </li>
                <li class="list-group-item" style="border-bottom: 1px solid rgba(0, 50, 96, 0.05); padding: 1rem 1.5rem; color: #555; font-weight: 500; transition: all 0.3s ease;"
                    onmouseover="this.style.backgroundColor='rgba(0, 50, 96, 0.03)'"
                    onmouseout="this.style.backgroundColor='transparent'">
                    <i class="bi bi-envelope me-2" style="color: #ff7675;"></i>
                    پیام جدید از سوی کاربران
                </li>
            </ul>
        </div>
    </div>
</div>
<?php
require_once "../layouts/footer.php";
?>
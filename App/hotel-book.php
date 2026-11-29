<?php
include "layouts/header.php";
if (isset($_GET['id'])) {
	$room_id = $_GET['id'];
}
?>
<div class="header-container container">
	<div class="header-row">
		<div class="header-column">
			<div class="header-row">
				<div class="header-logo">
					<a href="<?= Url("App/index.php") ?>">
						<img alt="Porto" width="192" height="55" src="<?= Assets("settings_images/" . $settings['logo']) ?>">
					</a>
				</div>
			</div>
		</div>
		<div class="header-column justify-content-end">
			<div class="header-row">
				<div class="header-nav">
					<div class="header-nav-main header-nav-main-square header-nav-main-effect-1 header-nav-main-sub-effect-1">
						<nav class="collapse">
							<ul class="nav nav-pills" id="mainNav">
								<li>
									<a class="nav-link" href="<?= Url("App/index.php") ?>">
										خانه
									</a>
								</li>
								<li>
									<a class="nav-link" href="<?= Url("App/hotel-hotel.php") ?>">
										هتل
									</a>
								</li>
								<li>
									<a class="nav-link" href="<?= Url("App/hotel-rooms-rates.php") ?>">
										اتاق ها و قیمت ها
									</a>
								</li>
								<li>
									<a class="nav-link" href="<?= Url("App/hotel-special-offers.php") ?>">
										پیشنهادهای ویژه
									</a>
								</li>
								<li>
									<a class="nav-link" href="<?= Url("App/hotel-location.php") ?>">
										موقعیت
									</a>
								</li>
								<li class="dropdown dropdown-full-color dropdown-primary dropdown-mega dropdown-mega-book-now" id="headerBookNow">
									<a class="nav-link dropdown-toggle active" href="<?= Url("App/hotel-book.php") ?>">
										رزرو کنید
									</a>
									<ul class="dropdown-menu">
										<li>
											<div class="dropdown-mega-content">
												<form id="bookFormHeader" action="demo-hotel-book.html" method="POST">
													<div class="form-row">
														<div class="form-group col">
															<div class="form-control-custom form-control-datepicker-custom">
																<input type="text" value="" class="form-control text-uppercase text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="شروع" name="bookNowArrivalHeader" id="bookNowArrivalHeader" autocomplete="off" required>
															</div>
														</div>
													</div>
													<div class="form-row">
														<div class="form-group col">
															<div class="form-control-custom form-control-datepicker-custom">
																<input type="text" value="" class="form-control text-uppercase text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="پایان" name="bookNowDepartureHeader" id="bookNowDepartureHeader" autocomplete="off" required>
															</div>
														</div>
													</div>
													<div class="form-row">
														<div class="form-group col-lg-6">
															<div class="form-control-custom">
																<select class="form-control text-uppercase text-2" name="bookNowAdults" data-msg-required="وارد کردن این قسمت الزامی است." id="bookNowAdults" required>
																	<option value="">تعداد همراهان</option>
																	<option value="1">1</option>
																	<option value="2">2</option>
																	<option value="3">3</option>
																	<option value="4">4</option>
																	<option value="5">5</option>
																</select>
															</div>
														</div>
														<div class="form-group col-lg-6">
															<div class="form-control-custom">
																<select class="form-control text-uppercase text-2" name="room_id" id="roomSelect" required>
																	<option value="">انتخاب اتاق</option>
																	<?php
																	$rooms = $conn->query("SELECT * FROM `rooms` WHERE status = 1 ORDER BY id ASC")->fetchAll();
																	$selectedRoomId = isset($room_id) ? (int)$room_id : 0;
																	foreach ($rooms as $room):
																	?>
																		<option value="<?= $room['id'] ?>" <?= ($selectedRoomId == $room['id']) ? 'selected' : '' ?>>
																			<?= htmlspecialchars($room['title']) ?>
																		</option>
																	<?php endforeach; ?>
																</select>
															</div>
														</div>
													</div>
													<div class="form-row">
														<div class="form-group col mb-0">
															<input type="submit" value="بررسی درخواست" class="btn btn-secondary btn-lg btn-block text-uppercase text-2">
														</div>
													</div>
												</form>
											</div>
										</li>
									</ul>
								</li>
							</ul>
						</nav>
					</div>
					<button class="btn header-btn-collapse-nav" data-toggle="collapse" data-target=".header-nav-main nav">
						<i class="fas fa-bars"></i>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</header>

<div role="main" class="main">
	<section class="page-header page-header-modern bg-color-primary page-header-md mb-0">
		<div class="container">
			<div class="row">
				<div class="col-md-12 align-self-center p-static order-2 text-center">
					<h1 class="font-weight-bold text-light">رزرو کنید <span class="d-block mt-2 primary-font">یک رزرو ثبت کنید</span></h1>
				</div>
			</div>
		</div>
	</section>
	<div class="container">

		<form id="bookForm" action="<?= Url("controller/reservation_register/insertControllerApp.php") ?>" method="POST">
			<div class="row mt-5 mb-5 justify-content-center">
				<div class="col-lg-4">

					<section class="section section-tertiary section-no-border p-5 mt-0 mb-4" data-plugin-sticky data-plugin-options="{'minWidth': 991, 'containerSelector': '.container', 'padding': {'top': 150}}">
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

						<div class="form-row">
							<div class="form-group col">
								<h4 class="mt-4 mb-4 pb-0 text-uppercase">جزئیات رزرو</h4>
							</div>
						</div>

						<input type="hidden" name="user_id" value="0">

						<div class="form-row">
							<div class="form-group col">
								<div class="form-control-custom">
									<select class="form-control text-uppercase text-2" name="room_id" id="roomSelect" required>
										<option value="">انتخاب اتاق</option>
										<?php
										$rooms = $conn->query("SELECT * FROM `rooms` WHERE status = 1 ORDER BY id ASC")->fetchAll();
										$selectedRoomId = isset($room_id) ? (int)$room_id : 0;
										foreach ($rooms as $room):
										?>
											<option value="<?= $room['id'] ?>" <?= ($selectedRoomId == $room['id']) ? 'selected' : '' ?>>
												<?= htmlspecialchars($room['title']) ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>

						<div class="form-row">
							<div class="form-group col">
								<label for="" style="color: white; font-weight: 400; font-size: 0.83rem;">تاریخ شروع</label>
								<div class="form-control-custom">
									<input type="date" value="" class="form-control text-uppercase text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="تاریخ شروع" name="start_date" min="<?= date('Y-m-d') ?>" required>
								</div>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col">
								<label for="" style="color: white; font-weight: 400; font-size: 0.83rem;">تاریخ پایان</label>
								<div class="form-control-custom">
									<input type="date" value="" class="form-control text-uppercase text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="تاریخ پایان" name="end_date" min="<?= date('Y-m-d') ?>" required>
								</div>
							</div>
						</div>

						<div class="form-row">
							<div class="form-group col">
								<label for="" style="color: white; font-weight: 400; font-size: 0.83rem;">ساعت شروع</label>
								<div class="form-control-custom">
									<input type="time" value="14:00" class="form-control text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="ساعت شروع" name="start_time" required>
								</div>
							</div>
						</div>

						<div class="form-row">
							<div class="form-group col">
								<label for="" style="color: white; font-weight: 400; font-size: 0.83rem;">ساعت پایان</label>
								<div class="form-control-custom">
									<input type="time" value="12:00" class="form-control text-2" data-msg-required="وارد کردن این قسمت الزامی است." placeholder="ساعت پایان" name="end_time" required>
								</div>
							</div>
						</div>

						<div class="form-row">
							<div class="form-group col">
								<div class="form-control-custom">
									<select class="form-control text-uppercase text-2" name="count" data-msg-required="وارد کردن این قسمت الزامی است." id="bookNowAdults2" required>
										<option value="">تعداد همراهان</option>
										<option value="1">1</option>
										<option value="2">2</option>
										<option value="3">3</option>
										<option value="4">4</option>
										<option value="5">5</option>
									</select>
								</div>
							</div>
						</div>

						<input type="hidden" name="price" value="0">
						<input type="hidden" name="status" value="0">
						<input type="hidden" name="description" value="رزرو از طریق سایت هتل گرند">

						<div class="form-row mt-3">
							<div class="form-group col">
								<button type="submit" class="btn btn-primary btn-block text-uppercase py-3" style="font-size: 0.95rem; border-radius: 8px;">ثبت رزرو</button>
							</div>
						</div>
					</section>
				</div>
			</div>
		</form>
	</div>
</div>
<?php
require_once "layouts/footer.php";
?>
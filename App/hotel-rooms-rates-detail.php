<?php
require_once "layouts/header.php";
$id = $_GET['id'];
$query = $conn->prepare("SELECT rooms.* , room_type.title AS room_type , room_type.description AS type_desc FROM `rooms` INNER JOIN `room_type` ON rooms.type_id=room_type.id WHERE rooms.id = ?");
$query->execute([$id]);
$room = $query->fetch();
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
									<a class="nav-link active" href="<?= Url("App/hotel-rooms-rates.php") ?>">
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
									<a class="nav-link dropdown-toggle" href="<?= Url("App/hotel-book.php") ?>">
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
																	$rooms_in_header = $conn->query("SELECT * FROM `rooms` WHERE status = 1 ORDER BY id ASC")->fetchAll();
																	$selectedRoomId = isset($room_id) ? (int)$room_id : 0;
																	foreach ($rooms_in_header as $room_in_header):
																	?>
																		<option value="<?= $room_in_header['id'] ?>" <?= ($selectedRoomId == $room['id']) ? 'selected' : '' ?>>
																			<?= htmlspecialchars($room_in_header['title']) ?>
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
					<h1 class="font-weight-bold text-light text-uppercase">اتاق ها و قیمت ها <span class="d-block mt-2 primary-font">گزینه های شگفت انگیز ما را بررسی کنید</span></h1>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-no-background section-no-border m-0 p-0">
		<div class="container">
			<div class="row mb-4">

				<div class="col">

					<h3 class="mt-4 pt-4 mb-0 pb-0 primary-font"><?= $room['title'] ?></h3>
					<div class="divider divider-primary divider-small mb-4 mt-0">
						<hr class="mt-2 mr-auto">
					</div>

					<div class="row">
						<div class="col-lg-7">

							<p class="mt-4 lead"><?= $room['type_desc'] ?></p>

							<p class="mt-4"><?= $room['description'] ?></p>

							<div class="room-suite-info">
								<ul>
									<li><label>نوع اتاق</label> <span><?= $room['room_type'] ?></span></li>
									<li><label>شماره اتاق</label> <span><?= $room['room_number'] ?></span></li>
									<li><label>ظرفیت</label> <span><?= $room['count'] ?></span></li>
									<li><label>قیمت از</label> <strong>نامشخص</strong></li>
									<li>
										<a class="btn btn-primary btn-lg text-2 text-uppercase mt-2 room-suite-info-book-now" href="<?= Url("App/hotel-book.php?id=" . $room['id']) ?>">رزرو کنید</a>
									</li>
								</ul>
							</div>

						</div>
						<div class="col-lg-5">

							<div class="owl-carousel owl-theme dots-inside box-shadow-custom mt-4" data-plugin-options="{'items': 1, 'margin': 10, 'animateOut': 'fadeOut', 'autoplay': true, 'autoplayTimeout': 3000}">
								<div>
									<img src="<?= Assets("rooms_images/" . $room['image']) ?>" class="img-fluid" alt="">
								</div>
							</div>

						</div>
					</div>

				</div>

			</div>
		</div>
	</section>
</div>
<?php
require_once "layouts/footer.php";
?>
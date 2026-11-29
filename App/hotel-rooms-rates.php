<?php
require_once "layouts/header.php";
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
					<h1 class="font-weight-bold text-light text-uppercase">اتاق ها و قیمت ها <span class="d-block mt-2 primary-font">گزینه های شگفت انگیز ما را بررسی کنید</span></h1>
				</div>
			</div>
		</div>
	</section>
	<section class="section section-no-background section-no-border m-0 p-0">
		<div class="container">
			<div class="row mb-4">
				<div class="col">
					<div class="row">
						<div class="col d-flex justify-content-center">
							<ul class="nav nav-pills nav-pills-center sort-source text-2 text-uppercase my-4 py-2" data-sort-id="portfolio" data-option-key="filter" data-plugin-options="{'layoutMode': 'fitRows', 'filter': '*'}">
								<li class="nav-item active" data-option-value="*"><a class="nav-link active" href="#">نمایش همه</a></li>
								<?php
								$room_types = $conn->query("SELECT * FROM `room_type`")->fetchAll();
								foreach ($room_types as $room_type) {
								?>
									<li class="nav-item" data-option-value=".<?= $room_type['id'] ?>"><a class="nav-link" href="#"><?= $room_type['title'] ?></a></li>
									<!-- <li class="nav-item" data-option-value=".suites"><a class="nav-link" href="#">سوئیت ها</a></li> -->
								<?php
								}
								?>
						</div>
					</div>
					<div class="sort-destination-loader sort-destination-loader-showing">
						<div class="row portfolio-list sort-destination" data-sort-id="portfolio">
							<?php
							$rooms = $conn->query("SELECT rooms.* , room_type.title AS room_type FROM `rooms` INNER JOIN `room_type` ON rooms.type_id=room_type.id")->fetchAll();
							foreach ($rooms as $room) {
							?>
								<div class="col-md-6 col-lg-4 isotope-item <?= $room['type_id'] ?> mb-4 pb-3">
									<a href="<?= Url("App/hotel-rooms-rates-detail.php?id=" . $room['id']) ?>">
										<span class="thumb-info thumb-info-centered-info thumb-info-no-borders">
											<span class="thumb-info-wrapper">
												<img src="<?= Assets("rooms_images/" . $room['image']) ?>" class="img-fluid" alt="">
												<span class="thumb-info-title">
													<span class="thumb-info-inner">مشاهده جزئیات</span>
												</span>
											</span>
										</span>
									</a>
									<h5 class="mt-3 mb-0 primary-font"><?= $room['title'] ?></h5>
									<div class="room-suite-info">
										<ul>
											<li><label>نوع اتاق</label> <span><?= $room['room_type'] ?></span></li>
											<li><label>شماره اتاق</label> <span><?= $room['room_number'] ?></span></li>
											<li><label>ظرفیت</label> <span><?= $room['count'] ?></span></li>
											<li><label>قیمت از</label> <strong>نامشخص</strong></li>
											<li>
												<a href="<?= Url("App/hotel-rooms-rates-detail.php?id=" . $room['id']) ?>" class="room-suite-info-detail" title="">مشاهده جزئیات <i class="fas fa-long-arrow-alt-left"></i></a>
												<a href="<?= Url("App/hotel-book.php?id=" . $room['id']) ?>" class="room-suite-info-book" title="">رزرو کنید</a>
											</li>
										</ul>
									</div>
								</div>
							<?php
							} ?>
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
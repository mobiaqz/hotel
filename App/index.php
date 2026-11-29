<?php
include "layouts/header.php";
$about_us = $conn->query("SELECT * FROM about_us LIMIT 1")->fetch();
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
									<a class="nav-link active" href="<?= Url("App/index.php") ?>">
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
	<div class="slider-container rev_slider_wrapper" style="height: 530px;">
		<div id="revolutionSlider" class="slider rev_slider manual" data-version="5.4.8">
			<ul>
				<?php
				$room_gallery = $conn->query("SELECT * FROM `room_gallery` ORDER BY id ASC LIMIT 3")->fetchAll();
				foreach ($room_gallery as $picture) {
				?>
					<li data-transition="boxfade">
						<img src="<?= Assets("room_gallery/" . $picture['image']) ?>" alt="" data-bgposition="center bottom" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="10" class="rev-slidebg" data-no-retina>
					</li>
				<?php
				}
				?>
			</ul>
		</div>
	</div>

	<section class="section section-no-background section-no-border m-0">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">

					<h3 class="mt-4 mb-0 pb-0 text-uppercase"><?= $settings['title'] ?></h3>
					<div class="divider divider-primary divider-small mb-4 mt-0">
						<hr class="mt-2 mr-auto">
					</div>

					<p class="lead"><?= $about_us['description'] ?></p>

					<p class="mt-4"><?= $settings['description'] ?></p>

					<a class="btn btn-primary btn-lg text-2 text-uppercase mt-2 mb-4" href="<?= Url("App/hotel-hotel.php") ?>">آشنایی بیشتر</a>
				</div>
				<div class="col-lg-4">

					<div class="micro-map box-shadow-custom clearfix">
						<div class="micro-map-map">
							<div id="googleMapsMicro" class="google-map m-0" style="height: 280px;"></div>
						</div>
						<div class="micro-map-info">
							<div class="micro-map-info-detail">
								<i class="icon-location-pin icons text-color-primary"></i>
								<label>آدرس</label>
								<strong><?= $settings['address'] ?></strong>
								<a href="<?= Url("App/hotel-location.php") ?>" title="">(مشاهده مکان)</a>
							</div>
							<div class="micro-map-info-detail">
								<i class="icon-phone icons text-color-primary"></i>
								<label>با ما تماس بگیرید</label>
								<strong class="ltr-text"><?= $settings['phone'] ?></strong>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

	<section class="parallax section section-parallax section-center m-0 section-overlay-opacity section-overlay-opacity-scale-4" data-plugin-parallax data-plugin-options="{'speed': 1.5}" data-image-src="<?= Assets("aboutus_images/" . $about_us['image_3']) ?>">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h3 class="mb-1 mt-0 text-light text-uppercase"><?= $settings['title'] ?></h3>
					<p class="lead text-light mb-4">رزرو خود را هم اکنون با بهترین قیمت ثبت کنید</p>
					<a class="btn btn-primary btn-lg text-2 text-uppercase mt-2" href="<?= Url("App/hotel-book.php") ?>">رزرو کنید</a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-no-background section-no-border m-0">
		<div class="container">
			<div class="row">
				<div class="col-lg-4">

					<div class="owl-carousel owl-theme dots-inside box-shadow-custom mt-4" data-plugin-options="{'items': 1, 'margin': 10, 'animateOut': 'fadeOut', 'autoplay': true, 'autoplayTimeout': 3000}">
						<?php
						$room_gallery = $conn->query("SELECT * FROM `room_gallery` ORDER BY id DESC LIMIT 2")->fetchAll();
						foreach ($room_gallery as $pic) {
						?>
							<div>
								<img alt="" class="img-fluid" src="<?= Assets("room_gallery/" . $pic['image']) ?>">
							</div>
						<?php
						}
						?>
					</div>

				</div>
				<div class="col-lg-8">

					<h3 class="mt-4 mb-0 pb-0 text-uppercase">نمای کلی هتل</h3>
					<div class="divider divider-primary divider-small mb-4 mt-0">
						<hr class="mt-2 mr-auto">
					</div>

					<p class="mt-4 mb-2">هتل گرند با ارائه اقامتی لوکس، امکانات رفاهی مدرن و خدمات حرفه‌ای، محیطی آرام و دلنشین را برای مهمانان فراهم می‌کند. موقعیت مکانی مناسب و توجه به جزئیات، این هتل را به انتخابی ایده‌آل برای سفرهای کاری و تفریحی تبدیل کرده است.<a href="<?= Url("App/hotel-hotel.php") ?>" class="custom-rtl-link-fix" title="">(مشاهده بیشتر ...)</a></p>

					<div class="row">
						<div class="col-lg-4">
							<ul class="list list-icons list-primary list-borders text-uppercase text-color-dark text-2">
								<li><i class="fas fa-check"></i>بیش از ۱۲۰ اتاق و سوئیت لوکس</li>
								<li><i class="fas fa-check"></i> رستوران ایرانی و بین‌المللی</li>
								<li><i class="fas fa-check"></i> کافی‌شاپ ۲۴ ساعته</li>
							</ul>
						</div>
						<div class="col-lg-4">
							<ul class="list list-icons list-primary list-borders text-uppercase text-color-dark text-2">
								<li><i class="fas fa-check"></i>مجموعه اسپا، سونا، جکوزی و ماساژ</li>
								<li><i class="fas fa-check"></i>استخر سرپوشیده</li>
								<li><i class="fas fa-check"></i>سالن بدنسازی مجهز</li>
							</ul>
						</div>
						<div class="col-lg-4">
							<ul class="list list-icons list-primary list-borders text-uppercase text-color-dark text-2">
								<li><i class="fas fa-check"></i>سالن همایش و برگزاری مراسم</li>
								<li><i class="fas fa-check"></i>اینترنت پرسرعت رایگان</li>
								<li><i class="fas fa-check"></i>پارکینگ اختصاصی</li>
							</ul>
						</div>
					</div>

				</div>


			</div>
		</div>
	</section>

	<section class="section section-text-light section-background section-center section-overlay-opacity section-overlay-opacity-scale-4 m-0" style="background-image: url(<?= Assets("room_gallery/" . $picture['image']) ?>);">
		<div class="container">
			<div class="row">
				<div class="col-lg-12" style="height: 360px;">
					<a href="https://vimeo.com/178747566" class="play-video-custom"><img src="img/demos/hotel/play-icon.png" class="img-fluid" width="90" height="90"></a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-primary section-no-border m-0" data-plugin-parallax data-plugin-options="{'speed': 6}" data-image-src="img/demos/hotel/parallax-hotel-map.png">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h3 class="mt-4 mb-0 pb-0 text-light text-uppercase">نقد و بررسی میهمانان</h3>
					<div class="divider divider-light divider-small divider-small-center mb-4 mt-0">
						<hr class="mt-2">
					</div>
				</div>
			</div>
			<div class="row">
				<?php
				$comments = $conn->query("SELECT * FROM `contact_us` LIMIT 3")->fetchAll();
				foreach ($comments as $index => $comment) {
				?>
					<div class="col-lg-4 mt-4">
						<div class="testimonial testimonial-style-3 testimonial-style-custom appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="<?= $index * 300 ?>">
							<blockquote class="box-shadow-custom">
								<p><?= htmlspecialchars($comment['message']) ?></p>
							</blockquote>
							<div class="testimonial-arrow-down mx-auto"></div>
							<div class="testimonial-author">
								<p><strong><?= htmlspecialchars($comment['name']) ?></strong><span>میهمان گرند</span></p>
							</div>
						</div>
					</div>
				<?php
				}
				?>
			</div>
		</div>
	</section>

	<section class="section section-no-background section-no-border m-0">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">

					<h3 class="mb-0 pb-0 text-uppercase">پیشنهادهای ویژه</h3>
					<div class="divider divider-primary divider-small divider-small-center mb-4 mt-0">
						<hr class="mt-2">
					</div>

					<div class="row pt-4">
						<div class="col-lg-6">
							<a href="<?= Url("App/hotel-special-offers.php") ?>" class="text-decoration-none">
								<span class="thumb-info thumb-info-side-image thumb-info-side-image-custom thumb-info-no-zoom box-shadow-custom thumb-info-no-zoom thumb-info-side-image-custom-highlight appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="0">
									<span class="thumb-info-side-image-wrapper">
										<img alt="" class="img-fluid" src="img/demos/hotel/gallery/gallery-4.jpg">
									</span>
									<span class="thumb-info-caption">
										<span class="thumb-info-caption-text">
											<h4 class="text-uppercase">مخصوص هتل لوکس گرند</h4>
											<p>هتل لوکس گرند با پکیج‌های سلطنتی، عاشقانه و خانوادگی، اقامتی بی‌نظیر را برای شما رقم می‌زند.</p>
										</span>
									</span>
								</span>
							</a>
						</div>
						<div class="col-lg-6">
							<a href="<?= Url("App/hotel-special-offers.php") ?>" class="text-decoration-none">
								<span class="thumb-info thumb-info-side-image thumb-info-side-image-custom thumb-info-no-zoom box-shadow-custom appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="300">
									<span class="thumb-info-side-image-wrapper">
										<img alt="" class="img-fluid" style="max-width: 225px;" src="img/demos/hotel/gallery/gallery-2.jpg">
									</span>
									<span class="thumb-info-caption pb-3 pb-lg-0 pt-2 pt-lg-0 mt-1 mt-lg-0">
										<span class="thumb-info-caption-text pr-3">
											<h4 class="text-uppercase">پیش برنامه ریزی</h4>
											<p>هتل لوکس گرند با برنامه‌ریزی جامع، به دنبال بهبود مستمر کیفیت خدمات خود است.</p>
										</span>
									</span>
								</span>
							</a>

							<a href="<?= Url("App/hotel-special-offers.php") ?>" class="text-decoration-none">
								<span class="thumb-info thumb-info-side-image thumb-info-side-image-custom thumb-info-no-zoom box-shadow-custom appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="600">
									<span class="thumb-info-side-image-wrapper">
										<img alt="" class="img-fluid" style="max-width: 225px;" src="img/demos/hotel/gallery/gallery-3.jpg">
									</span>
									<span class="thumb-info-caption pb-3 pb-lg-0 pt-2 pt-lg-0 mt-1 mt-lg-0">
										<span class="thumb-info-caption-text pr-3">
											<h4 class="text-uppercase">روز ولنتاین</h4>
											<p>هتل لوکس گرند برای شب ولنتاین پکیج عاشقانه ویژه‌ای تدارک دیده است. </p>
										</span>
									</span>
								</span>
							</a>
						</div>
					</div>
					<a class="btn btn-primary btn-lg text-2 text-uppercase mt-2" href="<?= Url("App/hotel-special-offers.php") ?>">مشاهده همه</a>
				</div>

			</div>
		</div>
	</section>
</div>
<?php
require_once "layouts/footer.php";
?>
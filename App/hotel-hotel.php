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
									<a class="nav-link" href="<?= Url("App/index.php") ?>">
										خانه
									</a>
								</li>
								<li>
									<a class="nav-link active" href="<?= Url("App/hotel-hotel.php") ?>">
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

	<section class="page-header page-header-modern page-header-background page-header-background-sm parallax overlay overlay-color-dark overlay-show overlay-op-1 my-0" data-plugin-parallax data-plugin-options="{'speed': 1.5}" data-image-src="<?= Assets("aboutus_images/" . $about_us['image_3']) ?>">
		<div class="container">
			<div class="row my-4">
				<div class="col-md-12 align-self-center text-center">
					<h1 class="font-weight-bold text-light"><?= $settings['title'] ?><span class="d-block mt-2 primary-font">از <?= $settings['title'] ?> لذت ببرید</span></h1>
				</div>
			</div>
		</div>
	</section>

	<section class="section section-no-background section-no-border m-0">
		<div class="container">
			<div class="row mt-2">

				<div class="col-lg-3">
					<div class="tabs tabs-vertical tabs-left tabs-navigation">
						<ul class="nav nav-tabs col-sm-3">
							<li class="nav-item active">
								<a class="nav-link" href="#tabsNavigation1" data-toggle="tab"> نمای کلی</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#tabsNavigation2" data-toggle="tab"> خدمات</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#tabsNavigation3" data-toggle="tab"> سوالات متداول</a>
							</li>
						</ul>
					</div>

					<a href="demo-hotel-special-offers.html" class="mt-4 mb-4 appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="0" title="">
						<img alt="" class="img-fluid mt-2 mt-lg-4 mb-4" src="<?= Assets("aboutus_images/" . $about_us['image_2']) ?>">
					</a>
				</div>
				<div class="col-lg-9 mt-4 mt-lg-0">
					<div class="tab-pane tab-pane-navigation active" id="tabsNavigation1">

						<h3 class="mb-0 pb-0 text-uppercase"><?= $about_us['title'] ?></h3>
						<div class="divider divider-primary divider-small mb-4 mt-0">
							<hr class="mt-2 mr-auto">
						</div>

						<div class="row">
							<div class="col-lg-8">

								<p class="lead"><?= $about_us['description'] ?></p>

								<p class="mt-4"><?= $about_us['content'] ?></p>

							</div>
							<div class="col-lg-4">

								<div class="owl-carousel owl-theme dots-inside box-shadow-custom mt-4" data-plugin-options="{'items': 1, 'margin': 10, 'animateOut': 'fadeOut', 'autoplay': true, 'autoplayTimeout': 3000}">
									<div>
										<img alt="" class="img-fluid" src="<?= Assets("aboutus_images/" . $about_us['image_1']) ?>">
									</div>
									<div>
										<img alt="" class="img-fluid" src="img/demos/hotel/gallery/gallery-2.jpg">
									</div>
								</div>

							</div>
						</div>

						<div class="row mt-4">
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

						<h4 class="mt-4 mb-4 pb-0 text-uppercase">جاذبه ها و امتیازات</h4>

						<div class="row">
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> دسترسی آسان به مراکز تجاری، اداری و گردشگری شهر</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="100"><i class="fas fa-check"></i> اتاق‌ها و سوئیت‌های لوکس با امکانات رفاهی کامل</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="200"><i class="fas fa-check"></i> رستوران‌های ایرانی و بین‌المللی با منوی متنوع</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="200"><i class="fas fa-check"></i> مجموعه اسپا، سونا، جکوزی و خدمات ماساژ حرفه‌ای</li>
								</ul>

							</div>
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> اینترنت پرسرعت رایگان در تمامی بخش‌های هتل</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="300"><i class="fas fa-check"></i> سالن همایش و فضای مناسب برای برگزاری رویدادها</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> پارکینگ اختصاصی با ظرفیت بالا برای مهمانان</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> پذیرش و خدمات پشتیبانی به صورت ۲۴ ساعته</li>
								</ul>

							</div>
						</div>

					</div>
					<div class="tab-pane tab-pane-navigation" id="tabsNavigation2">

						<h3 class="mb-0 pb-0 text-uppercase">خدمات و امکانات هتل گرند</h3>
						<div class="divider divider-primary divider-small mb-4 mt-0">
							<hr class="mt-2 mr-auto">
						</div>

						<div class="row">
							<div class="col">

								<p class="lead">هتل گرند با ارائه خدمات لوکس و امکانات مدرن، تجربه‌ای بی‌نظیر از اقامت را برای مهمانان خود به ارمغان می‌آورد.</p>

								<p class="mt-4">هتل گرند با افتخار میزبان شماست تا با بهره‌مندی از مدرن‌ترین امکانات اقامتی، لحظاتی آرام و خاطره‌انگیز را تجربه کنید. از پذیرش ۲۴ ساعته تا خدمات ویژه اتاق، همه چیز برای راحتی شما طراحی شده است.</p>

							</div>
						</div>

						<h4 class="mt-4 mb-4 pb-0 text-uppercase">خدمات ویژه هتل گرند</h4>

						<div class="row">
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> پذیرش ۲۴ ساعته و خدمات ویژه مهمانان</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="300"><i class="fas fa-check"></i> رستوران و کافه لوکس با منوی متنوع و با کیفیت</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> استخر مدرن سرپوشیده با آب گرم و جکوزی</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="900"><i class="fas fa-check"></i> پارکینگ اختصاصی امن و رایگان برای مهمانان</li>
								</ul>

							</div>
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> اینترنت پرسرعت Wi-Fi در تمام بخش‌های هتل</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="300"><i class="fas fa-check"></i> اتاق‌های مدرن و لوکس با چشماندازهای زیبا</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> سالن ورزشی مجهز و مرکز تناسب‌اندام</li>
								</ul>

							</div>
						</div>

						<h4 class="mt-4 mb-4 pb-0 text-uppercase">امکانات رفاهی هتل گرند</h4>

						<div class="row">
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> صبحانه رایگان و متنوع با غذاهای تازه و سالم</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="300"><i class="fas fa-check"></i> خدمات اتاق ۲۴ ساعته و تخت‌های فوق‌راحت</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> تراس و فضای سبز دنج برای استراحت و آرامش</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="900"><i class="fas fa-check"></i> سرویس رفت و آمد به فرودگاه و مراکز مهم شهر</li>
								</ul>

							</div>
							<div class="col-lg-6">

								<ul class="list list-icons list-primary mb-0 mb-lg-3">
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="0"><i class="fas fa-check"></i> کافه‌تریا و لانج دنج با نوشیدنی‌های گرم</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="300"><i class="fas fa-check"></i> اتاق‌های بزرگ و مدرن با امکانات کامل</li>
									<li class="appear-animation" data-appear-animation="fadeInUp" data-appear-animation-delay="600"><i class="fas fa-check"></i> خدمات ویژه برای خانواده‌ها و کودکان</li>
								</ul>

							</div>
						</div>

					</div>
					<div class="tab-pane tab-pane-navigation" id="tabsNavigation3">

						<h3 class="mb-0 pb-0 text-uppercase">سوالات متداول هتل گرند</h3>
						<div class="divider divider-primary divider-small mb-4 mt-0">
							<hr class="mt-2 mr-auto">
						</div>

						<div class="row">
							<div class="col">

								<p class="lead">پاسخ به سوالات رایج شما درباره اقامت، امکانات و خدمات هتل گرند</p>

								<p class="mt-4">در این بخش سعی کرده‌ایم به رایج‌ترین سوالات مهمانان عزیز پاسخ دهیم. اگر سوال دیگری دارید، تیم پشتیبانی هتل گرند ۲۴ ساعته آماده پاسخگویی به شماست.</p>

							</div>
						</div>

						<div class="toggle toggle-primary" data-plugin-toggle>
							<section class="toggle">
								<a class="toggle-title">ساعت ورود و خروج به هتل گرند چگونه است؟</a>
								<p>ساعت ورود به هتل گرند از ساعت ۱۴:۰۰ به بعد است و ساعت خروج نیز تا ۱۲:۰۰ ظهر می‌باشد. در صورت نیاز به ورود زودتر یا خروج دیرتر، لطفاً با پذیرش هتل هماهنگ کنید تا در صورت وجود اتاق خالی، امکان‌پذیر شود.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند دارای پارکینگ اختصاصی است؟</a>
								<p>بله، هتل گرند دارای پارکینگ اختصاصی و امن برای مهمانان عزیز است. پارکینگ به صورت ۲۴ ساعته تحت نظارت دوربین‌های مداربسته بوده و ورود و خروج با کارت هوشمند انجام می‌شود.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا امکان رزرو غذا و سرویس اتاق در هتل گرند وجود دارد؟</a>
								<p>بله، هتل گرند دارای رستوران و کافه لوکس با منوی متنوع است. همچنین سرویس اتاق (Room Service) به صورت ۲۴ ساعته ارائه می‌شود و شما می‌توانید انواع غذاها و نوشیدنی‌ها را در اتاق خود سفارش دهید.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند برای خانواده‌ها و کودکان مناسب است؟</a>
								<p>بله، هتل گرند با ارائه امکانات ویژه برای خانواده‌ها از جمله اتاق‌های بزرگ، تخت‌های اضافی، منوی غذای کودکان و فضای بازی، محیطی امن و دلپذیر برای اقامت خانواده‌ها فراهم کرده است.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند به اینترنت Wi-Fi رایگان مجهز است؟</a>
								<p>بله، هتل گرند اینترنت پرسرعت Wi-Fi را به صورت رایگان و نامحدود در تمام بخش‌های هتل از جمله اتاق‌ها، لابی، رستوران و سالن‌های جلسات ارائه می‌دهد.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند دارای استخر و مرکز ورزشی است؟</a>
								<p>بله، هتل گرند دارای استخر سرپوشیده مدرن با آب گرم، جکوزی و سالن ورزشی مجهز به جدیدترین دستگاه‌های بدنسازی است که به صورت رایگان در اختیار مهمانان قرار می‌گیرد.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند خدمات حمل و نقل به فرودگاه ارائه می‌دهد؟</a>
								<p>بله، هتل گرند با همکاری تاکسی‌های معتبر، سرویس رفت و آمد به فرودگاه را برای مهمانان خود فراهم کرده است. برای هماهنگی، لطفاً ۲۴ ساعت قبل با پذیرش هتل تماس بگیرید.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا امکان لغو رزرو در هتل گرند وجود دارد؟</a>
								<p>بله، لغو رزرو تا ۴۸ ساعت قبل از تاریخ ورود، بدون هزینه و به صورت رایگان امکان‌پذیر است. برای لغو رزرو، لطفاً با بخش رزرواسیون هتل تماس بگیرید یا از طریق سایت اقدام کنید.</p>
							</section>

							<section class="toggle">
								<a class="toggle-title">آیا هتل گرند دارای اتاق‌های ویژه معلولین است؟</a>
								<p>بله، هتل گرند با رعایت استانداردهای جهانی، اتاق‌های ویژه معلولین با دسترسی آسان، حمام مناسب و امکانات ویژه را برای رفاه همه مهمانان عزیز طراحی کرده است.</p>
							</section>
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
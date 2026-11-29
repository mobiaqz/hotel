<?php
require_once "../config/confApp.php";
$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch();
?>
<!DOCTYPE html>
<html dir="rtl" class="boxed sticky-header-reveal">

<head>
	<!-- Basic -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<title><?= $settings['title'] ?></title>

	<meta name="keywords" content="HTML5 Template">
	<meta name="description" content="Porto - Responsive HTML5 Template">
	<meta name="author" content="okler.net">

	<!-- Favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" href="img/apple-touch-icon.png">

	<!-- Mobile Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="vendor/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="vendor/animate/animate.min.css">
	<link rel="stylesheet" href="vendor/simple-line-icons/css/simple-line-icons.min.css">
	<link rel="stylesheet" href="vendor/owl.carousel/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="vendor/owl.carousel/assets/owl.theme.default.min.css">
	<link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.min.css">
	<link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" href="css/theme.css">
	<link rel="stylesheet" href="css/theme-elements.css">
	<link rel="stylesheet" href="css/theme-blog.css">
	<link rel="stylesheet" href="css/theme-shop.css">

	<!-- Current Page CSS -->
	<link rel="stylesheet" href="vendor/rs-plugin/css/settings.css">
	<link rel="stylesheet" href="vendor/rs-plugin/css/layers.css">
	<link rel="stylesheet" href="vendor/rs-plugin/css/navigation.css">

	<!-- Demo CSS -->
	<link rel="stylesheet" href="css/demos/demo-hotel.css">

	<!-- Skin CSS -->
	<link rel="stylesheet" href="css/skins/skin-hotel.css">

	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="css/custom.css">

	<!-- Head Libs -->
	<script src="vendor/modernizr/modernizr.min.js"></script>
</head>

<body>
	<div class="body">
		<header id="header" class="header-effect-reveal" data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'reveal', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': true, 'stickyChangeLogo': false, 'stickyStartAt': 220, 'stickySetTop': '-81px'}">
			<div class="header-body border-top-0">
				<div class="header-top header-top-simple-border-bottom">
					<div class="container h-100">
						<div class="header-row h-100">
							<div class="header-column justify-content-start">
								<div class="header-row">
									<ul class="header-extra-info d-flex align-items-center pt-3 pb-3">
										<li class="d-none d-sm-inline-flex ml-0">
											<div class="header-extra-info-icon">
												<i class="icon-location-pin icons text-color-primary"></i>
											</div>
											<div class="header-extra-info-text">
												<label class="text-light opacity-7">آدرس</label>
												<strong class="text-light"><?= $settings['address'] ?></strong>
											</div>
										</li>
										<li>
											<div class="header-extra-info-icon">
												<i class="icon-phone icons text-color-primary"></i>
											</div>
											<div class="header-extra-info-text">
												<label class="text-light opacity-7">با ما تماس بگیرید</label>
												<strong class="text-uppercase"><a href="tel:8001234567" class="text-light ltr-text"><?= $settings['phone'] ?></a></strong>
											</div>
										</li>
									</ul>
								</div>
							</div>
							<div class="header-column justify-content-end">
								<div class="header-row">
									<ul class="header-extra-info d-flex align-items-center pt-3 pb-3">
										<li class="d-none d-lg-inline-flex ml-0">
											<div class="header-extra-info-icon">
												<i class="icon-share icons text-color-primary"></i>
											</div>
											<div class="header-extra-info-text">
												<label class="text-light opacity-7">ما را دنبال کنید</label>
												<strong class="text-uppercase text-2">
													<a class="pr-3 text-light" href="http://www.instagram.com/" target="_blank" title="Instagram"><i class="fab fa-instagram align-middle"></i> <span>اینستاگرام</span></a>
													<a class="pr-3 text-light" href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f align-middle"></i> <span>فیسبوک</span></a>
													<a class="text-light" href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fab fa-twitter align-middle"></i> <span>توییتر</span></a>
												</strong>
											</div>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
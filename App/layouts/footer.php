		<section class="section section-tertiary section-no-border m-0">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-3">

						<p class="lead p-0 m-0 text-3 text-uppercase">با ارسال نظر خود درباره ی هتل گرند، از</p>
						<h4 class="mb-1 mt-1 text-light">پیشنهادهای ویژه و تخفیف‌های اختصاصی بهره‌مند شوید :</h4>

					</div>
					<div class="col-lg-9">

						<div class="alert alert-success d-none" id="newsletterSuccess">
							<strong>موفقیت!</strong> شما به لیست ایمیل ما افزوده شدید.
						</div>

						<div class="alert alert-danger d-none" id="newsletterError"></div>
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
						<form action="<?= Url("controller/contact_us/insertController.php") ?>" method="POST">
							<div class="form-row mb-n3 mb-lg-0 mt-3 mt-lg-0">
								<div class="form-group col-md-2">
									<div class="form-control-custom">
										<input type="text" name="name" class="form-control form-control-lg text-2 mt-3" id="newsletterName" placeholder="نام کامل *">
									</div>
								</div>
								<div class="form-group col-md-2">
									<div class="form-control-custom">
										<input type="email" name="email" class="form-control form-control-lg text-left text-2 mt-3" id="newsletterEmail" placeholder="* آدرس ایمیل" dir="ltr">
									</div>
								</div>
								<div class="form-group col-md-2">
									<div class="form-control-custom">
										<input type="tel" name="phone" class="form-control form-control-lg text-left text-2 mt-3" id="newsletterPhone" placeholder="* تلفن" dir="ltr">
									</div>
								</div>
								<div class="form-group col-md-2">
									<div class="form-control-custom">
										<textarea name="message" class="form-control form-control-lg text-left text-2 mt-3" id="newsletterMessage" placeholder="* پیام" dir="ltr" rows="1"></textarea>
									</div>
								</div>
								<div class="form-group col-md-3">
									<button type="submit" class="btn btn-primary btn-lg btn-block text-2 mt-3">ارسال</button>
								</div>
							</div>
						</form>

					</div>
				</div>
			</div>
		</section>

		<footer id="footer" class="color bg-primary mt-0 pt-5 pb-5">
			<div class="container">
				<div class="row pt-1 pb-1 text-center">
					<div class="col-lg-3 mb-3 mb-lg-0 mt-n2 mt-lg-0">
						<img alt="Porto" class="img-fluid logo mt-4" style="max-width: 145px;" src="<?= Assets("settings_images/" . $settings['logo']) ?>">
					</div>
					<div class="col-lg-3 mb-0 mt-3 mt-lg-n1">
						<div class="footer-info">
							<i class="icon-location-pin icons"></i>
							<label>آدرس</label>
							<strong><?= $settings['address'] ?></strong>
						</div>
					</div>
					<div class="col-lg-2 mb-0 mt-3 mt-lg-n1">
						<div class="footer-info">
							<i class="icon-phone icons"></i>
							<label>تماس بگیرید</label>
							<strong class="ltr-text"><?= $settings['phone'] ?></strong>
						</div>
					</div>
					<div class="col-lg-4 mb-0 mt-3 mt-lg-n1">
						<div class="footer-info">
							<i class="icon-share icons"></i>
							<label>ما را دنبال کنید</label>
							<ul class="social-icons">
								<li class="social-icons-instagram"><a href="http://www.instagram.com/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i> اینستاگرام</a></li>
								<li class="social-icons-facebook"><a href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i> فیسبوک</a></li>
								<li class="social-icons-twitter"><a href="http://www.twitter.com/" target="_blank" title="Twitter"><i class="fab fa-twitter"></i> توییتر</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</footer>

		</div>

		</div>



		<!-- Vendor -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/jquery.appear/jquery.appear.min.js"></script>
		<script src="vendor/jquery.easing/jquery.easing.min.js"></script>
		<script src="vendor/jquery.cookie/jquery.cookie.min.js"></script>
		<script src="vendor/popper/umd/popper.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/common/common.min.js"></script>
		<script src="vendor/jquery.validation/jquery.validate.min.js"></script>
		<script src="vendor/jquery.easy-pie-chart/jquery.easypiechart.min.js"></script>
		<script src="vendor/jquery.gmap/jquery.gmap.min.js"></script>
		<script src="vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
		<script src="vendor/isotope/jquery.isotope.min.js"></script>
		<script src="vendor/owl.carousel/owl.carousel.min.js"></script>
		<script src="vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
		<script src="vendor/vide/jquery.vide.min.js"></script>
		<script src="vendor/vivus/vivus.min.js"></script>
		<script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>

		<!-- Theme Base, Components and Settings -->
		<script src="js/theme.js"></script>

		<!-- Current Page Vendor and Views -->
		<script src="vendor/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
		<script src="vendor/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>

		<!-- Current Page Vendor and Views -->
		<script src="js/views/view.contact.js"></script>

		<!-- Demo -->
		<script src="js/demos/demo-hotel.js"></script>

		<!-- Theme Custom -->
		<script src="js/custom.js"></script>

		<!-- Theme Initialization Files -->
		<script src="js/theme.init.js"></script>

		<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAEn4c_T1rFt7ltf_oNavnjND8dDPm4KQs"></script>
		<script>
			// Map Markers
			var mapMarkers = [{
				address: "New York, NY 10017",
				icon: {
					image: "img/pin.png",
					iconsize: [26, 46],
					iconanchor: [12, 46]
				}
			}];

			// Map Initial Location
			var initLatitude = 40.75198;
			var initLongitude = -73.96978;

			$('#googleMapsMacro').gMap({
				controls: {
					draggable: (($.browser.mobile) ? false : true),
					panControl: true,
					zoomControl: true,
					mapTypeControl: true,
					scaleControl: true,
					streetViewControl: true,
					overviewMapControl: true
				},
				scrollwheel: false,
				markers: mapMarkers,
				latitude: initLatitude,
				longitude: initLongitude,
				zoom: 13
			});

			$('#googleMapsMicro').gMap({
				controls: {
					draggable: false,
					panControl: false,
					zoomControl: false,
					mapTypeControl: false,
					scaleControl: false,
					streetViewControl: false,
					overviewMapControl: false
				},
				scrollwheel: false,
				markers: mapMarkers,
				latitude: initLatitude,
				longitude: initLongitude,
				zoom: 13
			});

			var mapRef = $('#googleMapsMacro, #googleMapsMicro').data('gMap.reference');

			// Styles from https://snazzymaps.com/
			var styles = [{
				"featureType": "water",
				"elementType": "geometry",
				"stylers": [{
					"color": "#e9e9e9"
				}, {
					"lightness": 17
				}]
			}, {
				"featureType": "landscape",
				"elementType": "geometry",
				"stylers": [{
					"color": "#f5f5f5"
				}, {
					"lightness": 20
				}]
			}, {
				"featureType": "road.highway",
				"elementType": "geometry.fill",
				"stylers": [{
					"color": "#ffffff"
				}, {
					"lightness": 17
				}]
			}, {
				"featureType": "road.highway",
				"elementType": "geometry.stroke",
				"stylers": [{
					"color": "#ffffff"
				}, {
					"lightness": 29
				}, {
					"weight": 0.2
				}]
			}, {
				"featureType": "road.arterial",
				"elementType": "geometry",
				"stylers": [{
					"color": "#ffffff"
				}, {
					"lightness": 18
				}]
			}, {
				"featureType": "road.local",
				"elementType": "geometry",
				"stylers": [{
					"color": "#ffffff"
				}, {
					"lightness": 16
				}]
			}, {
				"featureType": "poi",
				"elementType": "geometry",
				"stylers": [{
					"color": "#f5f5f5"
				}, {
					"lightness": 21
				}]
			}, {
				"featureType": "poi.park",
				"elementType": "geometry",
				"stylers": [{
					"color": "#dedede"
				}, {
					"lightness": 21
				}]
			}, {
				"elementType": "labels.text.stroke",
				"stylers": [{
					"visibility": "on"
				}, {
					"color": "#ffffff"
				}, {
					"lightness": 16
				}]
			}, {
				"elementType": "labels.text.fill",
				"stylers": [{
					"saturation": 36
				}, {
					"color": "#333333"
				}, {
					"lightness": 40
				}]
			}, {
				"elementType": "labels.icon",
				"stylers": [{
					"visibility": "off"
				}]
			}, {
				"featureType": "transit",
				"elementType": "geometry",
				"stylers": [{
					"color": "#f2f2f2"
				}, {
					"lightness": 19
				}]
			}, {
				"featureType": "administrative",
				"elementType": "geometry.fill",
				"stylers": [{
					"color": "#fefefe"
				}, {
					"lightness": 20
				}]
			}, {
				"featureType": "administrative",
				"elementType": "geometry.stroke",
				"stylers": [{
					"color": "#fefefe"
				}, {
					"lightness": 17
				}, {
					"weight": 1.2
				}]
			}];

			var styledMap = new google.maps.StyledMapType(styles, {
				name: 'Styled Map'
			});

			mapRef.mapTypes.set('map_style', styledMap);
			mapRef.setMapTypeId('map_style');
		</script>
		<!-- Google Analytics: Change UA-XXXXX-X to be your site's ID. Go to http://www.google.com/analytics/ for more information.
		<script>
			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
			(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
			m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
			})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
		
			ga('create', 'UA-12345678-1', 'auto');
			ga('send', 'pageview');
		</script>
		 -->
		</body>

		</html>
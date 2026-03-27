<?php

$title = "UrbanFlow - WebShop";

$navigation = [
	[
		"name" => "Men",
		"link" => "men.php"
	],
	[
		"name" => "Women",
		"link" => "women.php"
	],
	[
		"name" => "Kids",
		"link" => "kids.php"
	]
];

$heroTittle = "The new spring collection has arrived!";

$footerContact = [
	"location" => "Los Angeles, CA, USA",
	"street" => "Sunset Blvd 1234",
	"phone_number" => "+1 (213) 555-7890",
	"email" => "info@urbanflow.com",
	"working_hours" => "Mon-Fri: 9AM - 6PM"
];

$footerContactIcons = [
    "location" => "fa-location-dot",
    "street" => "fa-road",
    "phone_number" => "fa-phone",
    "email" => "fa-envelope",
    "working_hours" => "fa-clock"
];


?>


<!doctype html>
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/bootstrap.min.css" />
		<link rel="stylesheet" href="css/style.css" />
		<link rel="stylesheet" href="css/all.min.css" />
		<script src="js/bootstrap.min.js"></script>
		<script src="./js/fontawesome.min.js"></script>
		<title><?php echo $title; ?></title>
	</head>
	<body>
		<header>
			<nav
				class="navbar navbar-expand-lg bg-body-tertiary"
				role="navigation"
				aria-label="Main navigation"
			>
				<div class="container">
					<a class="navbar-brand" href="#"
						><img src="images/logo/logoipsum-331.svg" alt="My logo"
					/></a>
					<div
						class="collapse navbar-collapse ms-3"
						id="navbarSupportedContent"
					>
						<ul class="navbar-nav me-auto mb-2 mb-lg-0">
							<?php foreach($navigation as $item): ?>
								<li class="nav-item">
									<a class="nav-link" href="<?= $item['link']; ?>">
										<?= $item['name']; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<form class="d-flex" role="search">
						<input
							class="form-control me-2 d-none d-lg-block"
							type="search"
							placeholder="Search"
							aria-label="Search"
						/>
						<button class="btn btn-outline-dark" type="submit">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
					</form>
					<a class="navbar-brand ms-3" href="#"
						><i class="fa-solid fa-heart"></i
					></a>
					<a class="navbar-brand" href="#"
						><i class="fa-solid fa-bag-shopping"></i
					></a>
					<button
						class="navbar-toggler"
						type="button"
						data-bs-toggle="collapse"
						data-bs-target="#navbarSupportedContent"
						aria-controls="navbarSupportedContent"
						aria-expanded="false"
						aria-label="Toggle navigation"
					>
						<span class="navbar-toggler-icon"></span>
					</button>
				</div>
			</nav>
		</header>
		<main>
			<section
				class="hero d-flex align-items-center text-center text-dark"
				aria-label="Hero section"
			>
				<div class="container">
					<h1 class="display-4 fw-bold shadow bg-warning rounded p-2 mb-4 mb-md-5"> <?php echo $heroTittle; ?> </h1>
					<a href="#new-arrivals" class="btn btn-primary btn-lg"
						>Check the offer</a
					>
				</div>
			</section>

			<section aria-label="Popular products">
				<div class="container">
					<div
						class="d-flex justify-content-center align-items-center mt-5 mb-3"
					>
						<h2 class="text-uppercase fs-4">Popular products</h2>
					</div>
					<div class="row">
						<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
							<article>
								<div class="card text-center">
									<img
										src="images/products/sneakers/img-1.jpg"
										class="card-img-top"
										alt="..."
									/>
									<div class="card-body">
										<h5 class="card-title mb-3">Lorem ipsum</h5>
										<p class="card-text">119,99&euro;</p>
										<a href="" class="btn btn-primary fs-5 px-5">Add to Bag</a>
									</div>
								</div>
							</article>
						</div>

						<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
							<article>
								<div class="card text-center">
									<img
										src="images/products/sneakers/img-2.jpg"
										class="card-img-top"
										alt="..."
									/>
									<div class="card-body">
										<h5 class="card-title mb-3">Lorem ipsum</h5>
										<p class="card-text">139,99&euro;</p>
										<a href="" class="btn btn-primary fs-5 px-5">Add to Bag</a>
									</div>
								</div>
							</article>
						</div>

						<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
							<article>
								<div class="card text-center">
									<img
										src="images/products/sneakers/img-3.jpg"
										class="card-img-top"
										alt="..."
									/>
									<div class="card-body">
										<h5 class="card-title mb-3">Lorem ipsum</h5>
										<p class="card-text">109,99&euro;</p>
										<a href="" class="btn btn-primary fs-5 px-5">Add to Bag</a>
									</div>
								</div>
							</article>
						</div>

						<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
							<article>
								<div class="card text-center">
									<img
										src="images/products/sneakers/img-4.jpg"
										class="card-img-top"
										alt="..."
									/>
									<div class="card-body">
										<h5 class="card-title mb-3">Lorem ipsum</h5>
										<p class="card-text">149,99&euro;</p>
										<a href="" class="btn btn-primary fs-5 px-5">Add to Bag</a>
									</div>
								</div>
							</article>
						</div>
					</div>
					<div class="d-flex justify-content-center mt-4 mb-2">
						<a href="" class="btn btn-dark px-5 fs-5">View More</a>
					</div>
				</div>
			</section>

			<hr class="featurette-divider mt-5 mb-5" />

			<section aria-label="Featured product categories">
				<div class="text-center py-4">
					<div class="container">
						<div class="row">
							<div class="col-12 col-lg-4 col-xxl-4">
								<svg
									aria-label="Placeholder"
									class="bd-placeholder-img rounded-circle"
									height="140"
									preserveAspectRatio="xMidYMid slice"
									role="img"
									width="140"
									xmlns="http://www.w3.org/2000/svg"
								>
									<title>Placeholder</title>
									<rect
										width="100%"
										height="100%"
										fill="var(--bs-secondary-color)"
									></rect>
								</svg>
								<h2 class="fw-normal">Accessories</h2>
								<p><a class="btn btn-secondary" href="#">View »</a></p>
							</div>

							<div class="col-lg-4">
								<svg
									aria-label="Placeholder"
									class="bd-placeholder-img rounded-circle"
									height="140"
									preserveAspectRatio="xMidYMid slice"
									role="img"
									width="140"
									xmlns="http://www.w3.org/2000/svg"
								>
									<title>Placeholder</title>
									<rect
										width="100%"
										height="100%"
										fill="var(--bs-secondary-color)"
									></rect>
								</svg>
								<h2 class="fw-normal">Shoes</h2>
								<p><a class="btn btn-secondary" href="#">View »</a></p>
							</div>

							<div class="col-lg-4">
								<svg
									aria-label="Placeholder"
									class="bd-placeholder-img rounded-circle"
									height="140"
									preserveAspectRatio="xMidYMid slice"
									role="img"
									width="140"
									xmlns="http://www.w3.org/2000/svg"
								>
									<title>Placeholder</title>
									<rect
										width="100%"
										height="100%"
										fill="var(--bs-secondary-color)"
									></rect>
								</svg>
								<h2 class="fw-normal">Jackets</h2>
								<p><a class="btn btn-secondary" href="#">View »</a></p>
							</div>
						</div>
					</div>
				</div>
			</section>

			<section id="new-arrivals" aria-label="New arrivals">
				<div class="bg-dark">
					<div class="container py-5">
						<div class="d-flex justify-content-center align-items-center mb-3">
							<h2 class="text-uppercase fs-4 text-white">New Arrivals</h2>
						</div>
						<div class="row">
							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-1.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">119,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-2.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">139,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-3.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">109,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-4.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">149,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-5.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">159,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-6.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">169,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-7.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">189,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>

							<div class="col-12 col-md-6 col-lg-4 col-xxl-3 mb-4">
								<article>
									<div class="card text-center">
										<img
											src="images/products/sneakers/img-8.jpg"
											class="card-img-top"
											alt="..."
										/>
										<div class="card-body">
											<h5 class="card-title mb-3">Lorem ipsum</h5>
											<p class="card-text">199,99&euro;</p>
											<a href="" class="btn btn-primary fs-5 px-5"
												>Add to Bag</a
											>
										</div>
									</div>
								</article>
							</div>
						</div>
						<div class="d-flex justify-content-center mt-4">
							<a href="" class="btn btn-light px-5 fs-5">View More</a>
						</div>
					</div>
				</div>
			</section>
		</main>
		<div class="container">
			<footer class="py-5">
				<div class="row">
					<div class="col-6 col-md-2 mb-3">
						<h5>Shop</h5>
						<ul class="nav flex-column">
							<li class="nav-item mb-2">
								<a href="<?php echo $navigation[0]['link'];?>" class="nav-link p-0 text-body-secondary"><?php echo $navigation[0]['name'];?></a>
							</li>
							<li class="nav-item mb-2">
								<a href="<?php echo $navigation[1]['link'];?>" class="nav-link p-0 text-body-secondary"><?php echo $navigation[1]['name'];?></a>
							</li>
							<li class="nav-item mb-2">
								<a href="<?php echo $navigation[2]['link'];?>" class="nav-link p-0 text-body-secondary"><?php echo $navigation[2]['name'];?></a>
							</li>
							<li class="nav-item mb-2">
								<a href="#new-arrivals" class="nav-link p-0 text-body-secondary"
									>New Arrivals</a
								>
							</li>
							<li class="nav-item mb-2">
								<a href="#" class="nav-link p-0 text-body-secondary">Sale</a>
							</li>
						</ul>
					</div>
					<div class="col-6 col-md-4 mb-3">
						<h5>Contact</h5>
						<address class="text-body-secondary">
							<?php foreach($footerContact as $key => $value): ?>
								<i class="fa-solid <?= $footerContactIcons[$key]; ?> me-2 mb-2"></i>
								<?= $value; ?><br />
							<?php endforeach; ?>
						</address>
					</div>
					<div class="col-md-5 offset-md-1 mb-3">
						<form>
							<h5>Subscribe to our newsletter</h5>
							<p>
								Get updates on new collections, exclusive offers and latest
								trends.
							</p>
							<div class="d-flex flex-column flex-sm-row w-100 gap-2">
								<label for="newsletter1" class="visually-hidden"
									>Email address</label
								>
								<input
									id="newsletter1"
									type="email"
									class="form-control"
									placeholder="Email address"
								/>
								<button class="btn btn-primary" type="button">Subscribe</button>
							</div>
						</form>
					</div>
				</div>
				<div
					class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top"
				>
					<p>Copyright &COPY; <?php echo date("Y"); ?> UrbanFlow</p>
					<ul class="list-unstyled d-flex">
						<li class="ms-3">
							<a class="link-body-emphasis" href="" aria-label="Instagram"
								><i class="fa-brands fa-instagram"></i
							></a>
						</li>
						<li class="ms-3">
							<a class="link-body-emphasis" href="" aria-label="Facebook"
								><i class="fa-brands fa-square-facebook"></i
							></a>
						</li>
					</ul>
				</div>
			</footer>
		</div>
	</body>
</html>

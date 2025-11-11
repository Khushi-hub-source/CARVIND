<?php $page_css = "home.css";
include ('include/header.php')?>
<div class="container-fluid m-0 p-0" >
  <div id="mycarouselindicators" class="carousel slide" data-bs-ride="carousel">
    <div class=" carousel-indicators">
      <button type="button" data-bs-target="#mycarouselindicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide1"></button>
      <button type="button" data-bs-target="#mycarouselindicators" data-bs-slide-to="1"  aria-current="true" aria-label="Slide2"></button>
      <button type="button" data-bs-target="#mycarouselindicators" data-bs-slide-to="2"  aria-current="true" aria-label="Slide3"></button>
    </div>
    <div class="carousel-inner">
      <div class=" carousel-item active">
        <img src="img/Banner_001_01_1 (1).webp" class="d-block w-100"  alt ="first">
      </div>
      <div class="carousel-item">
        <img src="img/Banner_002_01.webp" class="d-block w-100 "alt="two">
      </div>
      <div class="carousel-item">
        <img src="img/Banner_003_01.webp" class="d-block w-100"alt="three">
      </div>
  </div>
</div>

</div>
	  <button class="carousel-control-prev" type="button" data-bs-target="#mycarousecontrols" data-bs-slide="prev">
    <span class="carousel-control-prev-icon " aria-hidden="true" style="co"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#cmycarousecontrols" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>

<div class="container-fluid mt-5 m-0 p-0 ">
	<div class="container mt-4">
  <form class="search-bar row g-3 border bg-light rounded-5 ">
    
    <!-- Search In -->
    <div class="col-12 col-md-2 py-4 my-2 border-end">
      <label class="form-label text-muted ms-3">Search In</label>
      <select class="form-select">
        <option>Select</option>
        <option>Cars</option>
        <option>Bikes</option>
      </select>
    </div>

    <!-- Brand -->
    <div class="col-12 col-md-2 py-4 my-2 border-end">
      <label class="form-label text-muted ms-3">Brand</label>
      <select class="form-select">
        <option>Select Brand</option>
        <option>Toyota</option>
        <option>BMW</option>
      </select>
    </div>

    <!-- Model -->
    <div class="col-12 col-md-2 py-4 my-2 border-end">
      <label class="form-label text-muted ms-3">Model</label>
      <select class="form-select">
        <option>Select Model</option>
      </select>
    </div>

    <!-- Year (From + To side by side in one column) -->
    <div class="col-12 col-md-2 py-4 my-2 border-end">
      <label class="form-label text-muted ms-3">Year</label>
      <div class="d-flex gap-2">
        <select class="form-select">
          <option>From</option>
          <option>2015</option>
          <option>2018</option>
        </select>
        <select class="form-select">
          <option>To</option>
          <option>2020</option>
          <option>2023</option>
        </select>
      </div>
    </div>

    <!-- City -->
    <div class="col-12 col-md-2 py-4 my-2 border-end">
      <label class="form-label text-muted ms-3">City</label>
      <select class="form-select">
        <option>Select City</option>
        <option>Delhi</option>
        <option>Mumbai</option>
      </select>
    </div>

    <!-- Search Button -->
    <div class="col-12 col-md-2 mb-2 d-flex justify-content-center align-items-center text-center">
      <button type="submit" class="btn btn-lg btn-danger rounded-pill">
      	<i class="bi bi-search"></i>search
       
      </button>
    </div>

  </form>
</div>
</div>
<div class="container-fluid  m-0 p-0 " >
	   <div class="container">
    <div class="row g-3 align-items-center mt-5 mx-2 rounded-5" style="display: flex ; justify-content: space-around;" >

		<div class=" col-12 col-md-2  "  >
      
			<div class=" card neeti border-0 rounded-5 m-0 p-0 text-center" style="height:200px; width: 100%;">
			<img src="img/car1-removebg-preview.png" class="card-img-top mt-4" alt="car1" style="height:110px;width: 80%; object-fit: contain;" >
			<div class="card-body mt-0 p-0">
				<h5 class="card-title text-center mt-0 pt-0 "> Carvind Online </h5>
				<p><small class=" text-center">+New Cars</small></p>
			</div>
		</div>
	</div>
			<div class=" col-12 col-md-2    ">

			<div class=" card neeti border-0 rounded-5 m-0 p-0 text-center" style="height:200px; width: 100%;">
			<img src="img/car20.webp" class="card-img-top mt-4" alt="car1" style="height:120px;width: 97%; object-fit: contain;" >
			<div class="card-body mt-0 p-0">

				<h5 class="card-title text-center mt-0 pt-0 "> Market </h5>
				<p><small class=" text-center">+ Various Cars</small></p>
			</div>
		</div>
	</div>
	<div class=" col-12 col-md-2    ">

			<div class=" card neeti border-0 rounded-5 m-0 p-0 text-center" style="height:200px; width: 100%;">
			<img src="img/offerss.webp" class="card-img-top mt-4" alt="car1" style="height:102px;width: 80%; object-fit: cover;  " >
			<div class="card-body mt-0 p-0">
				<h5 class="card-title text-center mt-0 pt-0 "  > special Offers </h5>
				<p ><small class=" text-center mb-5" >+Cars</small></p>
			</div>
		</div>
	</div>
	<div class=" col-12 col-md-2    ">

			<div class=" card neeti border-0 rounded-5 m-0 p-0 text-center" style="height:200px; width: 100%;">
			<img src="img/car21.webp" class="card-img-top mt-1" alt="car1" style="height:120px;width: 80%; object-fit: contain;" >
			<div class="card-body mt-0 p-0">

				<h5 class="card-title text-center mt-0 pt-0 "> Services & products </h5>

				<p class="text-light text-center ">Coming Soon</p>
			</div>
		</div>
	</div>
	<div class=" col-12 col-md-2    ">
<div class=" card neeti border-0 rounded-5 m-0 p-0 text-center" style="height:200px; width: 100%;">
			<img src="img/newse.webp" class="card-img-top mt-1" alt="car1" style="height:120px;width: 97%; object-fit: contain; " >
			<div class="card-body mt-0 p-0">

				<h5 class="card-title text-center mt-0 pt-0 "> News</h5>

				<p class="visi text-center ">Coming Soon</p>
			</div>
		</div>
	</div>
</div>
</div>
</div>
<div class="container-fluid  m-0 p-0 " style="margin-top:100px!important">
	<div class="container ">
		<h3 class=" fs-1 fw-bold text-center"> Easy & Quick Steps to Buy your Car..</h3>
	</div>
</div>

<div class="container-fluid ">
	<div class="container  " >
		<div class= "mainclass  mobile-card  ">
			 <div class="bur-card">
				<img src="img/buy1.webp">
				<h3 class="fw-bold text-center " >Search</h3>
				<p class="fs-6 text-center">Start your journey with a simple search!</p>
			</div>
			<div class="bur-card">
				<img src="img/buy2.webp"  >
				<h3 class="fw-bold text-center" >Select</h3>
				<p class="fs-6 text-center">Choose the Car That Fits Your Lifestyle.</p>
			</div>
			<div class=" bur-card" >
				<img src="img/buy3.webp"  >
				<h3 class="fw-bold text-center">Book & Buy</h3>
				<p class="fs-6 text-center ">Buy Your Car with Confidence (cash or financing options)</p>
			</div>
			<div class= "bur-card">
				<img src="img/buy4.webp" >
				<h3 class="fw-bold text-center">Delivery</h3>
				<p class="fs-6 text-center">Your Car delivered to Your Door.</p>
			</div>
			<div class=" bur-card" >
				<img src="img/buy5.webp"  >
				<h3 class="fw-bold text-center" >Congrats</h3>
				<p class="fs-6 text-center">Enjoy the ride & Drive safely!</p>
			</div>
		</div>
	</div>
</div>
<div class="container-fluid m-0 p-0 ">
	<p class="text-center"style="padding-top:70px; font-size: 40px;">Latest Newsletter</p>
	<div class="container   mt-4  "  >

<div class="row g-3 	  " >
  	
    <div class="col-12 col-md-6">
    	<div class="card p-2  " style="  height: 150px; width: 100%;">
    		<div class="row g-0 justify-content-center align-items-center">

    <div class="col-9 mt-2">

      <div class="card-body p-0 m-0">
       
        <p class=" card-text fw-bold fs-4 mt-3" style="line-height:2.5px;" >
Finance Request</p>
<p class="card-text">Apply & own your car with best finance option</p>
 
       </div>
       <button class="btn btn-danger rounded-pill mt-2 " type="button"> Submit</button>
    </div>
        			<div class="col-3">
      <img src="img/fea1.webp" alt="..." style="max-width: 100%;height: 90px;">
    </div>
  </div>
</div>
 </div>
 <div class="col-12 col-md-6">
    	<div class="card p-2  " style="  height: 150px; width: 100%;">
    		<div class="row g-0 d-flex justify-content-center align-items-center">

    <div class="col-9 mt-2">

      <div class="card-body p-0 m-0">
       
        <p class=" card-text fw-bold fs-4 mt-3" style="line-height:2.5px;" >
Car Comparison</p>
<p class="card-text">Compare between two or more cars easily</p>
 
       </div>
       <button class="btn btn-danger rounded-pill mt-2" type="button">View All</button>
    </div>
        			<div class="col-3">
      <img src="img/fea5.webp" alt="..." style="max-width: 100%;height: 90px;">
    </div>
  </div>
</div>
 </div>
</div>
</div>

<div class="container-fluid m-0 p-0 mt-5 mb-5">
<div class="container text-center mt-5">
	<h3 class="fw-bold text-center fs-1"> Car Reviews</h3>
    <div class=" row mt-3 ">
    	<div class=" col-12 col-md-3 ">
    		<video width="100%" height="100%" controls>
  <source src="movie.mp4" type="video/mp4">
  
  Your browser does not support the video tag.
</video>
    	</div>

    	<div class=" col-12 col-md-3">
    		<video width="100%" height="100%" controls>
  <source src="movie.mp4" type="video/mp4">
  
  Your browser does not support the video tag.
</video>
    	</div>

    	<div class=" col-12 col-md-3">
    		<video width="100%" height="100%" controls>
  <source src="movie.mp4" type="video/mp4">
 
  Your browser does not support the video tag.
</video>
    	</div>

    	<div class=" col-12 col-md-3">
    		<video width="100%" height="100%" controls>
  <source src="movie.mp4" type="video/mp4">
  
  Your browser does not support the video tag.
</video>
    	</div>
    </div>
	 
	 <a class="text-dark d-block mt-5 fs-4" href=".">View all</a>
</div>
  
</div>

<div class="container-fluid m-0 p-0">
	
		<img src="img/apps.webp" style="width:100%; height: 480px; ">
	</div>
</div>
<?php include ('include/footer.php')?>
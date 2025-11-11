<?php $page_css = "The Market.css";
include ('include/header.php')?>


<div class="container">
<!-- Breadcrumb Section -->
<nav aria-label="breadcrumb" class="mt-3 ms-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="index.php" class="text-decoration-none text-dark">Home</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">The Market</li>
  </ol>
</nav>
</div>
<body>

<div class="container mt-3">
  <div class="row g-3">

   <body>

  <div class="container-fluid py-4 ">
    <div class="row g-4">

      <!-- Left Filter Panel -->
      <div class="col-lg-3 col-md-3">
        <div class="filter-panel">
          <h5>Filters</h5>
          <hr>
          <!-- Search -->
          <div class="filter-section">
            <label>Search By Brand Or Model</label>
            <div class="search-box">
              <input type="text" class="form-control" placeholder="Search For Car...">
            </div>
          </div>
          <div class="filter-section">
            <label>Condition</label>
            <div class="row text-center">
              <div class="col-4">
                <div class="icon-btn w-100">All</div>
              </div>
              <div class="col-4"><div class="icon-btn w-100">New</div></div>
              <div class="col-4"><div class="icon-btn w-100">Used</div></div>
            </div>
          </div>
          <div class="filter-section">
            <label>Seller</label>
            <div class="row text-center">
              <div class="col-4">
                <div class="icon-btn w-100">All</div>
              </div>
              <div class="col-4"><div class="icon-btn w-100">Individual</div></div>
              <div class="col-4"><div class="icon-btn w-100">Dealer</div></div>
            </div>
          </div>

          <!-- Body Type -->
          <div class="filter-section">
            <label>Body Type</label>
            <div class="row g-2">
              <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/Group_5260_1.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Pickup</h6></div> </div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/Group_5263_2.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Hatchback</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/Group_5258_3.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Sedan</h6></div></div>
            </div>
            <div class="row mt-2 g-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="img/Group_5264_4.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">CUV</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/Group_5261_5.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">SUV</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/Group_5265_6.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">VAN</h6></div>
            </div>
          </div>
          </div>

          <!-- Brand -->
          <div class="filter-section">
            <div class="brand">
            <label>Brand</label>
            <div class="row g-2">
              <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_honda.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">HONDA</h6></div> </div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_changan.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHANGAN</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_peugeot.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">PEUGEOT</h6></div></div>
            </div>
            <div class="row g-2 mt-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="img/brand_baic.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">BAIC</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_chery.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHERY PRO</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_chevrolet.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHEVROLET</h6></div>
            </div>
          </div>
          </div>
           <div class="row g-2 mt-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="img/brand_ford.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">FORD</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_geely.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">GELLY</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="img/brand_gmc.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">GMC</h6></div>
            </div>
          </div>
          </div>

          <!-- Model -->
          <div class="filter-section">
            <label>Model</label>
            <select class="form-select">
              <option>All Models</option>
              <option>Civic</option>
              <option>City</option>
              <option>BR-V</option>
            </select>
          </div>

          <!-- Year -->
          <div class="filter-section">
            <label>Year</label>
            <div class="d-flex gap-2">
              <select class="form-select">
                <option>From</option>
              </select>
              <select class="form-select">
                <option>To</option>
              </select>
            </div>
          </div>
          <!--cities-->
          <div class="filter-section">
            <label>City</label>
            <select class="form-select">
              <option>All Cities</option>
              <option>Al Bukayriyah</option>
              <option>Riyadh</option>
              <option>Hautat Sudair</option>
            </select>
          </div>

          <!-- Fuel Type -->
          <div class="filter-section">
            <label>Fuel Type</label>
            <div class="row g-2 mt-2">
               <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="img/petrol_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Petrol</h6></div></div>
               <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="img/diesel_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Diesel</h6></div></div>
              <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="img/electric_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Electric</h6></div>
            </div>
            </div>
          </div>

          <!-- Price -->
          <div class="filter-section">
            <label>Price</label>
            <div class="price-labels">
              <span>₹25,000</span>
              <span>₹2,000,000+</span>
            </div>
            <input type="range" class="form-range" min="25000" max="2000000">
          </div>
        
      
      </div>
      </div>

    <!-- Right Side -->
    <div class="col-md-8">
      <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4><strong>All cars – 129 Cars</strong></h4>
          <button class="btn sort-btn"><i class="bi bi-funnel"></i> Sort</button>
        </div>

        <div class="row">
          <!-- Car 1 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Fortuner 2024 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#865725 | 05 Sep 2025</small><br>
                <span class="badge-custom">Used</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">On Auction • 232 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 2 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Fortuner 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#509690 | 19 Aug 2025</small><br>
                <span class="badge-custom">Used</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 3,200,000 • 24 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 3 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>

           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/9c42c3d3-9169-4777-a251-30bad4e30c69 (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/396f180a-c900-412d-87b5-239bc11ce7fd.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/396f180a-c900-412d-87b5-239bc11ce7fd.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/396f180a-c900-412d-87b5-239bc11ce7fd.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/396f180a-c900-412d-87b5-239bc11ce7fd.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/6c1f51dc63e372a39ca167024d642afca5d7f52d.png" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="img/396f180a-c900-412d-87b5-239bc11ce7fd.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="img/1f11c57d-f507-43b1-b968-db5f1bd86c0f.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
        </div> <!-- Row End -->
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include ('include/footer.php')?>
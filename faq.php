<?php $page_css="faq.css";
 include('include/header.php')?>

<body>

  <!-- ===== HEADER (with curved bottom downward) ===== -->
  <section class="faq-header">
    <h1>FAQ</h1>
    <p>How Can We Help You?</p>
              
     
    <!--Tabs Navigation -->
    <div class="faq-tabs">
    <ul class="nav nav-tabs justify-content-center mb-4" id="faqTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
         All
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="about-tab" data-bs-toggle="tab" data-bs-target="#about" type="button" role="tab">
          About CARVIND
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buying" type="button" role="tab">
          Buy From CARVIND
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance" type="button" role="tab">
          Finance
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance" type="button" role="tab">
          Insurance
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
          Shipping & Delivery
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id=" loyalty-tab" data-bs-toggle="tab" data-bs-target="#loyalty" type="button" role="tab">
           Loyalty Points
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
          Shipping & Delivery
        </button>
      </li>
       <li class="nav-item" role="presentation">
        <button class="nav-link" id="referral-tab" data-bs-toggle="tab" data-bs-target="#referral" type="button" role="tab">
         Referral Points
        </button>
      </li> 
    </ul>
  </section>

  <!-- ===== ACCORDION ===== -->
  <div class="faq-section">
    <!-- All Tab -->
    <div class="tab-pane fade show active" id="all" role="tabpanel">
      <div class="accordion" id="accordionAll">
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse1" aria-expanded="false">
              Who are we?
            </button>
          </h2>
          <div id="allCollapse1" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
            <div class="accordion-body">
              CARVIND® application and website is a registered trademark owned by Car App Company under a commercial registration Number 1010766972 issued by the Ministry of Commerce and documented in Maroof platform with the number 279848
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse2" aria-expanded="false">
              What we offer?
            </button>
             </h2>
            <div id="allCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
              <div class="accordion-body">
                 CARVIND® application and website specializes in selling new cars and related services and products, and we are keen to provide all the needs of our customers of all brands, noting that all cars offered in CARVIND® are guaranteed by the local agents.
              </div>
            </div>
         
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse3" aria-expanded="false">
              What are the daily offers?
            </button>
          </h2>
            <div id="allCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
              <div class="accordion-body">
               CARVIND® team works to provide daily offers of added value to our customers, and these offers can be followed up by visiting the daily offers page on the website or application.
              </div>
            </div>
                  </div>

      </div>
    </div>
   <!--about-->
    <div class="tab-pane fade " id="about" role="tabpanel">
      <div class="accordion" id="accordionAbout">
        <div class="accordion-item">
          <h2 class="accordion-header" id="aboutHeading1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse1" aria-expanded="false">
              Who are we?
            </button>
          </h2>
          <div id="aboutCollapse1" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
            <div class="accordion-body">
              CARVIND® application and website is a registered trademark owned by Car App Company under a commercial registration Number 1010766972 issued by the Ministry of Commerce and documented in Maroof platform with the number 279848
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="aboutHeading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse2" aria-expanded="false">
              What we offer?
            </button>
            <div id="aboutCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
              <div class="accordion-body">
                 CARVIND® application and website specializes in selling new cars and related services and products, and we are keen to provide all the needs of our customers of all brands, noting that all cars offered in CARVIND® are guaranteed by the local agents.
              </div>
            </div>
         </h2>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="aboutHeading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse3" aria-expanded="false">
              What are the daily offers?
            </button> </h2>
            <div id="aboutCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
              <div class="accordion-body">
               CARVIND® team works to provide daily offers of added value to our customers, and these offers can be followed up by visiting the daily offers page on the website or application.
              </div>
            </div>
         
        </div>
     
      </div>
    </div>
     <!--buy-->
    <div class="tab-pane fade " id="buying" role="tabpanel">
      <div class="accordion" id="accordionbuy">
        <div class="accordion-item">
          <h2 class="accordion-header" id="buyHeading1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#buyCollapse1" aria-expanded="false">
              Who are we?
            </button>
          </h2>
          <div id="buyCollapse1" class="accordion-collapse collapse" data-bs-parent="#accordionbuy">
            <div class="accordion-body">
              CARVIND® application and website is a registered trademark owned by Car App Company under a commercial registration Number 1010766972 issued by the Ministry of Commerce and documented in Maroof platform with the number 279848
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="buyHeading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#buyCollapse2" aria-expanded="false">
              What we offer?
            </button>
             </h2>
            <div id="buyCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionbuy">
              <div class="accordion-body">
                 CARVIND® application and website specializes in selling new cars and related services and products, and we are keen to provide all the needs of our customers of all brands, noting that all cars offered in CARVIND® are guaranteed by the local agents.
              </div>
            </div>
         
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="buyHeading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#buyCollapse3" aria-expanded="false">
              What are the daily offers?
            </button>
            <div id="buyCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionbuy">
              <div class="accordion-body">
               CARVIND® team works to provide daily offers of added value to our customers, and these offers can be followed up by visiting the daily offers page on the website or application.
              </div>
            </div>
          </h2>
        </div>
      </div>
    </div>
           
         
      </div>
    </div>
  </section>
   

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include('include/footer.php')?>        
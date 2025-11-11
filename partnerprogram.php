<?php 
$page_css = "partnerprogram.css";
include ('include/header.php');
?>

<!-- Meta viewport for mobile responsiveness -->

<div class="partner-section py-3">
    <div class="container border-0 ">
        <div class="card w-100 bg-light p-5 border-0" style="min-height: 700px;">
            <div class="card-body p-3">
    <form>
        <h2 class="mb-4 fw-bold">Carvind Partner Program</h2>
        <p class="text-muted mb-4">Hi, if you have a business related to the automobile industry in Saudi Arabia, then you are at the right place. You are more than welcome to register as a partner or suggest any entity to our partnership program.</p>
        <hr class="thick" style="width: 100%">
        <div class="mb-4">
            <label class="form-label d-block">I want to *</label>
            <div class="form-check form-check-inline borderinline">
                <input class="form-check-input" type="radio" name="partnerOption" id="becomePartner" value="become">
                <label class="form-check-label" for="becomePartner">Become A Partner</label>
            </div>
            <div class="form-check form-check-inline borderinline">
                <input class="form-check-input" type="radio" name="partnerOption" id="suggestPartner" value="suggest">
                <label class="form-check-label" for="suggestPartner">Suggest A Partner</label>
            </div>
        </div>
      
        <div class="row g-3 mb-3">
            
            <div class="col-md-3">
                <label for="businessType" class="form-label ">Business Type*</label>
                <input type="text" class="form-control bg-light" id="businessType" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="firstName" class="form-label ">First Name*</label>
                <input type="text" class="form-control bg-light" id="firstName" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="lastName" class="form-label  bg-light">Last Name*</label>
                <input type="text" class="form-control bg-light" id="lastName" placeholder="Enter Here">
            </div>
            
            <div class="col-md-3">
                <label for="mobileNumber" class="form-label ">Mobile Number*</label>
                <input type="tel" class="form-control bg-light" id="mobileNumber" placeholder="Enter Here">
            </div>

        </div>

        <div class="row g-3 mb-3">
            
            <div class="col-md-3">
                <label for="emailAddress" class="form-label">Email Address*</label>
                <input type="email " class="form-control bg-light" id="emailAddress" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="city" class="form-label">City*</label>
                <input type="text" class="form-control bg-light" id="city" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="companyName" class="form-label">Company Name*</label>
                <input type="text" class="form-control bg-light" id="companyName" placeholder="Enter Here">
            </div>

        </div>
        <div class="button-container text-end ">
        <button type="submit" class="submit-button btn-lg btn-danger submitbtn ">Submit</button>
    </div>
</div>

        </form>
</div>
</div>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include ('include/footer.php')?>
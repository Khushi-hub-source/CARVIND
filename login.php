<?php 
include ('include/header.php')?>

<style>
	.bgimg{
background-color: black;
 background-image: url("img/230b009cdf79456689d2c85afc0a6858158159bd.png");
 background-repeat: no-repeat;
 background-position: center;
 background-size: cover;
 
 height: 700px;
 width: 100%;
}

.loginpage{
	margin-top:40px;
	margin-right: 200px;
	background-color: transparent;
	display: flex;
	justify-content: center;
	
}
.loginpage input{
       
      background-color: #f6f7fb;
      border: 1px solid #ddd;
      font-size: 14px;
      padding: 8px 12px;
    }

    .loginpage p{
    	color:white;
    	font-size: 40px;

    }

    .loginpage label{
    	color:white;
    }

    .loginpage a{
    	text-decoration-color: red;
    }
   @media(max-width: 700px){
   	.loginpage{
	margin-top:40px;
	margin-left: 20px;
	margin-right: 0px;
	background-color: transparent;
	display: flex;
	justify-content: center;
	
}
   
}

</style>
<div class="container-fluid m-0 p-0">
	<div class="bgimg d-flex justify-content-end" >
		<div class="loginpage ">
			<form>
				 <p>Login</p>
        
				
						<label for= "mobilenumber "class="form-label"> Mobile Number</label>
						<div class="row m-0 p-0">
					<div class="col-4 col-md-3">
        <input type="tel" class="form-control bg-light" id="mobileNumber" placeholder="+966">
					</div>
					<div class="col-8">
						<input type="tel" class="form-control bg-light w-100" id="mobileNumber" placeholder="Enter your number">
				</div>

       
	</div>
	<div class="row m-0 p-0"> 
		<div class="col-12">
			<button class="btn btn-danger py-2 px-5 mt-4 rounded-pill w-100 "> Login <i class="bi bi-arrow-bar-right"></i></button>
		</div>
	</div>
	<div class="row m-0 p-0">
		<div class="col-12 mt-2 text-center">
			<p style="color:white; font-size: 15px;">i am a new user , <a href="." ><span style="color: red;"> Register</span></a></p>
		</div>

</form>/
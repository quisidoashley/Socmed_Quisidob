<?php include 'views/header.php'; ?>

        <div class="registration-form">
                  <p class="title">Register</p>
            <form action="models/register_account.php"method="POST">
                <label for="email">Email</label>
                  <input type="email" id="email" name="email" placeholder="ash@gmail.com">
                <label for="firstname">First name</label>  
                  <input type="text" id="firstname" name="firstname" placeholder="ash">
                <label for="lastname">Last name</label>  
                  <input type="text" id="lastname" name="lastname" placeholder="quisido">
                <label for="password">Password</label>   
                  <input type="text" id="password" name="password" placeholder="*****">
                <label for="cpassword">Confirm Password</label>     
                  <input type="password" id="cpassword" name="cpassword" placeholder="*****">
                  <input type="submit" value="Signup">
            </form>      
        </div>   

<?php include 'views/footer.php'; 
        
    

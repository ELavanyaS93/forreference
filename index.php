<?php
include_once('header.php');
/*include_once('config.php');*/


?>
<!-- partial:index.partial.html -->

      <form action="reg-process.php" method="post" enctype="multipart/form-data">
         <div class="form-row">
            <div class="input-data">
               <input type="text"  maxlength="60" name="stu_name" value="" required>
               <div class="underline"></div>
               <label for="" >Student Name</label>
            </div>
            <div class="input-data">
               <input style="color:#928b8b;" type="date" name="stu_dob" value="" required>
               <div class="underline"></div>
               <label for="">Date of Birth</label>
            </div>
            
         </div>
         <br />
         <div class="form-row">
            <div class="input-data">
               <select value="" type="text" name="stu_gen" required>
                  <div class="underline"></div>
                     <option value=""></option>
                     <option value="Male">Male</option>
                     <option value="Female">Female</option>
               </select>
                  <label for="">Gender</label>
            </div>
            <div class="input-data">
               <input type="text" minlength="10" maxlength="10" name="stu_mob" value="" required>
               <div class="underline"></div>
               <label for="">Mobile Number</label>
            </div> 
             
         </div>
         <br />
         <div class="form-row">
            <div class="input-data">
               <input type="email" maxlength="50" name="stu_email" value="" required>
               <div class="underline"></div>
               <label for="">Email Address</label>
            </div> 
            <div class="input-data">
              
            </div> 
         </div>   
         <div class="input-data textarea">
            <!--textarea rows="8" cols="80" required></textarea>
            <br />
            <div class="underline"></div>
            <label for="">Write your message</label-->
            
            <div class="form-row submit-btn">
               <div class="input-data">
                  <div class="inner"></div>
                  <input type="submit" value="submit" name="submit">
               </div>
            </div>
      </form>
      </div>
<!-- partial -->
  
</body>
</html>


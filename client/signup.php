<div class="container">
   <h1 class="heading">Sign Up</h1>
   <form method="post" action="./server/requests.php">
      <div class="sm-3 col-6 offset-sm-3 margin-b-15">
         <label for="exampleInputEmail1" class="form-label">User Name</label>
         <input type="text" class="form-control" id="userName" name="name" placeholder="Enter User Name">
      </div>
      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="exampleInputEmail1" class="form-label">Email</label>
         <input type="text" class="form-control" id="Email" name="email" placeholder="Enter email">
      </div>
      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="exampleInputEmail1" class="form-label">Password</label>
         <input type="password" class="form-control" id="userPassword" name="password" placeholder="Enter password">
      </div>
      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="exampleInputEmail1" class="form-label">City</label>
         <input type="text" class="form-control" id="userCity" name="city" placeholder="Enter city">
      </div>
      <div class="sm-3 col-6 offset-sm-3">
         <button type="submit" class="btn btn-primary" name="signup">Sign Up</button>
      </div>

   </form>

</div>
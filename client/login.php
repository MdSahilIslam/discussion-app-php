<div class="container">
   <h1 class="heading">Login</h1>
   <form method="post" action="./server/requests.php">

      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="exampleInputEmail1" class="form-label">Email</label>
         <input type="text" class="form-control" id="Email" name="email" placeholder="Enter email">
      </div>
      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="exampleInputEmail1" class="form-label">Password</label>
         <input type="password" class="form-control" id="userPassword" name="password" placeholder="Enter password">
      </div>

      <div class="sm-3 col-6 offset-sm-3">
         <button type="submit" class="btn btn-primary" name="login">Login</button>
      </div>

   </form>

</div>
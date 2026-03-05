<div class="container">
   <h1 class="heading">Ask a Question</h1>
   <form method="post" action="./server/requests.php">

      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="title" class="form-label">Title</label>
         <input type="text" class="form-control" id="title" name="title" placeholder="Enter question Title" required>
      </div>
      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="description" class="form-label">Description</label>
         <textarea type="text" class="form-control" id="description" name="description"
            placeholder="Enter the question Description" rows="6" required></textarea>
      </div>

      <div class="sm-3 col-6 offset-sm-3 mb-3">
         <label for="category" class="form-label">Category</label>
         <?php
         include("category.php");
         ?>
      </div>

      <div class="sm-3 col-6 offset-sm-3">
         <button type="submit" class="btn btn-primary" name="ask">Submit</button>
      </div>

   </form>

</div>
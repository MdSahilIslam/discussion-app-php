<nav class="navbar navbar-expand-lg bg-body-tertiary nav-bar">
  <div class="container-fluid">
    <a href="./"><img src="./public/logo2.png" width="100" alt=""></a>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="./">Home</a>
        </li>

        <?php
        if (isset($_SESSION['user']["email"])) { ?>

          <li class="nav-item">
            <a class="nav-link" href="?logout=true">Logout (<?php echo $_SESSION["user"]["name"] ?>)</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?ask=true">Ask Question</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?u_id=<?php echo $_SESSION["user"]["userId"] ?>">My Questions</a>
          </li>

        <?php } else { ?>

          <li class="nav-item">
            <a class="nav-link" href="?login=true">Login</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="?signup=true">Sign Up</a>
          </li>

        <?php } ?>

        <li class="nav-item">
          <a class="nav-link" href="?latest=true">Latest Questions</a>
        </li>
      </ul>

    </div>
    <div class=" ms-md-auto me-md-3 me-lg-5">
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search Questions" name="search" required />
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>
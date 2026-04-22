<div id="header">
  <div class="container">
    <div class="header-left">
      <div class="logo-container">
        <img src="http://localhost/jobportal/assets/images/logo.png" alt="logo">
        <h3>JobifyHub</h3>
      </div>
      <nav class="navbar">
        <ul>
          <li><a href="http://localhost/jobportal/index.php">Home</a> </li>
          <li><a href="http://localhost/jobportal/findJobs.php">Find Jobs</a></li>
          <li><a href="http://localhost/jobportal/browseCompanies.php">Browse Companies</a></li>
         
        </ul>
      </nav>
    </div>

    <div class="navigation header-right">
      <?php
      session_start();
      // Check if the user is logged in
      if (isset($_SESSION['email'])) {
        // User is logged in, display the user's name and dropdown menu
        $username = explode('@', $_SESSION['email'])[0];
        echo '<div class="dropdown">';
        echo '<button class="dropdown-btn">' . 'Hi,  ' . $username . '!' . '</button>';
        echo '<div class="dropdown-content">';
        echo '<a href="http://localhost/jobportal/dashboard/dashboard.php" class="nav-link"> <i class="fa-solid fa-table-cells-large"></i> Dashboard</a>';
        echo '<a href="http://localhost/jobportal/dashboard/editProfile.php" class="nav-link"> <i class="fa-solid fa-user"></i> My Profile</a>';
        echo '<a href="http://localhost/jobportal/process/logout.php" class="nav-link"> <i class="fa-solid fa-power-off"></i> Logout</a>';
        echo '</div>';
        echo '</div>';
      } else {
        // User is not logged in, display the "LogIn" button
        echo '<a href="http://localhost/jobportal/login.php#login" class="btn" >LOGIN</a>';
      }
      ?>
    </div>
  </div>
</div>
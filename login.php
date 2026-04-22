<?php include 'includes/indexHeader.php'; ?>

<body>

  <?php include 'includes/indexNavbar.php'; ?>

  <!-- Page content -->
  <div class="container">
    <div class="modal-content">
      <div class="signin-form-part">
        <ul class="popup-tabs-nav-item" >
          <li id="tab-title" style="font-size: 24px; color: white; font-weight: bold; display: inline-block;">Log In</li>
        </ul>

        <div class="popup-container-part-tabs">
          <!-- Login -->
          <div class="popup-tab-content-item" id="login">
            <div class="welcome-text-item">
              <h3>Welcome Back! Sign in to Continue</h3>
              <span>Don't Have an Account? <a href="#register" class="register-tab">Sign Up!</a></span>
            </div>
            <form method="post" id="login-form" action="./process/login.php">
              <div class="input-group">
                <div class="select-container">
                  <select id="select-category" name="acctype" required>
                    <option value="Applicant">Job Seeker/Applicant</option>
                    <option value="Employer">Employer</option>
                    <option value="Admin">Admin</option>
                  </select>
                  <span class="custom-arrow"></span>
                </div>
              </div>
              <div class="input-group">
                <input type="email" name="email" id="email" placeholder="Email Address" required />
              </div>
              <div class="input-group">
                <input type="password" name="password" id="password" placeholder="Password" required minlength="6" />
              </div>
              <button class="btn btn-secondary-form" type="submit" name="loginbtn">Log In</button>
            </form>
          </div>

          <!-- Register -->
          <div class="popup-tab-content-item" id="register" style="display: none;">
            <div class="welcome-text-item">
              <h3>Create Your Account!</h3>
              <span>Already Have an Account? <a href="#login" class="login-tab">Log In!</a></span>
            </div>
            <form method="post" id="register-account-form" action="./process/register.php">
              <div class="input-group">
                <div class="select-container">
                  <select id="select-category" name="acctype" required>
                    <option value="Applicant">Job Seeker/Applicant</option>
                    <option value="Employer">Employer</option>
                  </select>
                  <span class="custom-arrow"></span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" name="fullname" placeholder="Full Name / Company's Name" required />
              </div>
              <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required />
              </div>
              <div class="input-group">
                <input type="password" name="password" placeholder="Password" required minlength="6" />
              </div>
              <div class="input-group">
                <input type="password" name="passwordrepeat" placeholder="Repeat Password" required minlength="6" />
              </div>
              <button class="btn btn-secondary-form" type="submit" name="registerbtn">Create an Account</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="footer">
    <!-- Footer Widgets -->
    <?php include 'includes/indexFooterWidgets.php'; ?>
    <!-- Footer Copyrights -->
    <?php include 'includes/footer.php'; ?>
  </div>

  <!-- JavaScript to switch tabs based on URL hash -->
  <script>
    function showTab(tab) {
      document.getElementById("login").style.display = tab === "login" ? "block" : "none";
      document.getElementById("register").style.display = tab === "register" ? "block" : "none";
      document.getElementById("tab-title").innerText = tab === "login" ? "Log In" : "Register";
    }

    // Check URL hash and switch tab accordingly
    function checkHash() {
      const hash = window.location.hash.substring(1); // Remove #
      if (hash === "register") {
        showTab("register");
      } else {
        showTab("login");
      }
    }

    // Run checkHash on page load
    window.onload = checkHash;

    // Update tab when clicking the links
    document.querySelector(".register-tab").addEventListener("click", () => showTab("register"));
    document.querySelector(".login-tab").addEventListener("click", () => showTab("login"));
  </script>

</body>
</html>

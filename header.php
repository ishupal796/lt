 <nav id="mainNavbar" class="navbar navbar-expand-lg bg-white fixed-top">
         <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="https://vcanaglobal.in/LT/homenew.html#">
            <img src="assets/images/Limitless Technologies.png" alt="Logo">
            </a>
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Menu -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
               <ul class="navbar-nav">
                  <li class="nav-item">
                     <a class="nav-link " href="/LT/homenew.html#hero">Home</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" href="/LT/homenew.html#about-us">Who We Are</a>
                  </li>
                  <!-- SERVICES DROPDOWN -->
                  <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="/LT/homenew.html#services" role="button" data-bs-toggle="dropdown">
                     Services
                     </a>
                     <ul class="dropdown-menu">
                        <li>
                           <a class="dropdown-item" href="/LT/homenew.html?service=insurance#services">
                           For Insurers
                           </a>
                        </li>
                        <li>
                           <a class="dropdown-item" href="/LT/homenew.html?service=healthcare#services">
                           For Healthcare Providers
                           </a>
                        </li>
                     </ul>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" href="/LT/homenew.html#team">Team</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" href="/LT/homenew.html#why">Why Us</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='careers.php'){echo 'active';} ?>" href="/LT/careers.php">Careers</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" href="/LT/homenew.html#contact">Contact</a>
                  </li>
               </ul>
            </div>
            <!-- Login Button -->
            <div class="d-block">
               <a href="https://demo.limitless-tech.ai/login" target="_blank" class="login-btn text-decoration-none">Login</a>
            </div>
         </div>
      </nav>
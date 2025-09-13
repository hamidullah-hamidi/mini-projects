<nav id="sidebar">
  <!-- Sidebar Header-->
  <div class="sidebar-header d-flex align-items-center">
    <div class="avatar">
      <img src="img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle" />
    </div>
    <div class="title">
            <h1 class="h5">
                <?php 
                if(isset($_SESSION['username'])) {
                    echo htmlspecialchars($_SESSION['username']);
                } else {
                    echo "کاربر";
                }
                ?>
            </h1>
            <p>
                <?php 
                if(isset($_SESSION['userType'])) {
                    echo htmlspecialchars($_SESSION['userType']);
                } else {
                    echo "کاربر سیستم";
                }
                ?>
            </p>
        </div>
  </div>
  <!-- Sidebar Navidation Menus--><span class="heading">Main</span>
  <ul class="list-unstyled">
    <li class="active">
      <a href="articles.php"> <i class="icon-home"></i>Articles </a>
    </li>
    <!-- <li>
      <a href="tables.html"> <i class="icon-grid"></i>Tables </a>
    </li>
    <li>
      <a href="charts.html"> <i class="fa fa-bar-chart"></i>Charts </a>
    </li>
    <li>
      <a href="forms.html"> <i class="icon-padnote"></i>Forms </a>
    </li> -->
  </ul>

</nav>
<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="dashboard.php">
        <img src="./assets/img/logo_white.webp" class="rounded" alt="">
      </a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="dashboard.php">
        <img src="./assets/img/icon.png" alt="">
      </a>
    </div>
    <ul class="sidebar-menu">
      <li class="<?php if ($page == 'dashboard')
                    echo 'active' ?>">
        <a href="./dashboard.php" class="nav-link">
          <i class="fa-solid fa-grip"></i><span>Dashboard</span>
        </a>
      </li>
      <li class="dropdown <?php if ($page == 'manage_items') echo 'active' ?>">
        <a href="#" class="nav-link has-dropdown">
          <i class="fa-solid fa-clapperboard"></i><span>Manage Items</span>
        </a>
        <ul class="dropdown-menu">
          <li class="<?php if ($page1 == 'items') echo 'active' ?>">
            <a class="nav-link" href="./items">Items</a>
          </li>
          <li class="<?php if ($page1 == 'add_item') echo 'active' ?>">
            <a class="nav-link" href="./add_item">Add item</a>
          </li>
        </ul>
      </li>

      <li class="dropdown <?php if ($page == 'manage_departments')
                            echo 'active' ?>">
        <a href="#" class="nav-link has-dropdown"><i class="fa-solid fa-tachograph-digital"></i><span>Manage Departments</span></a>
        <ul class="dropdown-menu">
          <li class="<?php if ($page1 == 'departments') echo 'active' ?>">
            <a class="nav-link" href="./departments">Departments</a>
          </li>
          <li class="<?php if ($page1 == 'new_department') echo 'active' ?>">
            <a class="nav-link" href="./new_department">New Department</a>
          </li>
          <li class="<?php if ($page1 == 'new_department_item_transaction') echo 'active' ?>">
            <a class="nav-link" href="./new_department_item_transaction"> New Item Transaction</a>
          </li>
          <li class="<?php if ($page1 == 'department_item_transactions') echo 'active' ?>">
            <a class="nav-link" href="./department_item_transactions">Item Transactions</a>
          </li>
        </ul>
      </li>

      <li>
        <a href="./logout" class="nav-link">
          <i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span>
        </a>
      </li>
    </ul>

  </aside>
  <div class="credit">
    <p class="text-center bg-light py-2">
      Developed by <a target="_blank" href="https://github.com/Samrat0709">Samrat Mondal</a>
    </p>
  </div>
</div>
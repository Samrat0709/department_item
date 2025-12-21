<?php $page = "dashboard";
require './assets/components/head.php' ?>
<title>Dashboard</title>
<style>
  .box-shadow {
    box-shadow: none;
  }
</style>
</head>

<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <?php require './assets/components/navbar.php' ?>

      <?php require './assets/components/sidebar.php' ?>

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header d-flex justify-content-between">
            <h1>Dashboard</h1>
            <div class="digital-clock d-flex gap align-items-end">
              <div class="clock-time h5 font-weight-bold mb-0 text-primary" id="clock-time">00:00:00 AM</div>
              <div class="clock-date text-sm" id="clock-date">January 1, 2024</div>
            </div>
          </div>
          <div class="container-fluid">
            <div class="row">

              <!-- Total Items -->
              <div class="col-md-4 col-6 p-1">
                <a href="./items" class="card text-decoration-none text-dark">
                  <div class="card-body d-flex align-items-center">
                    <div>
                      <div class="fw-bold">Total Items</div>
                      <div class="fs-5">
                        <?php
                        $item_stmt = $con->prepare("SELECT COUNT(*) AS total_items FROM items");
                        $item_stmt->execute();
                        echo number_format($item_stmt->get_result()->fetch_assoc()['total_items']);
                        ?>
                      </div>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Total Departments -->
              <div class="col-md-4 col-6 p-1">
                <a href="./departments" class="card text-decoration-none text-dark">
                  <div class="card-body d-flex align-items-center">
                    <div>
                      <div class="fw-bold">Total Departments</div>
                      <div class="fs-5">
                        <?php
                        $department_stmt = $con->prepare("SELECT COUNT(*) AS total_departments FROM departments");
                        $department_stmt->execute();
                        echo number_format($department_stmt->get_result()->fetch_assoc()['total_departments']);
                        ?>
                      </div>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Total Mapped Items -->
              <div class="col-md-4 col-6 p-1">
                <a href="#" class="card text-decoration-none text-dark">
                  <div class="card-body d-flex align-items-center">
                    <div>
                      <div class="fw-bolder">Total Mapped Items</div>
                      <div class="fs-4">
                        <?php
                        $mapped_stmt = $con->prepare("
                          SELECT COUNT(DISTINCT item_id) AS total_mapped_items 
                          FROM department_item_mapping
                      ");
                        $mapped_stmt->execute();
                        echo number_format($mapped_stmt->get_result()->fetch_assoc()['total_mapped_items']);
                        ?>
                      </div>
                    </div>
                  </div>
                </a>
              </div>

            </div>
          </div>


        </section>
      </div>
    </div>
  </div>







  <?php require './assets/components/script.php' ?>
  <script>
    let table = new DataTable('#myTable');
    let table1 = new DataTable('#myTable1');


    function updateClock() {
      const now = new Date();

      // Format time with AM/PM
      let hours = now.getHours();
      let minutes = now.getMinutes();
      let seconds = now.getSeconds();
      let ampm = hours >= 12 ? 'PM' : 'AM';

      // Convert to 12-hour format
      hours = hours % 12;
      hours = hours ? hours : 12; // 0 should be 12

      // Add leading zeros
      hours = hours.toString().padStart(2, '0');
      minutes = minutes.toString().padStart(2, '0');
      seconds = seconds.toString().padStart(2, '0');

      // Format date
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      };
      const dateString = now.toLocaleDateString('en-US', options);

      // Update display
      document.getElementById('clock-time').textContent = `${hours}:${minutes}:${seconds} ${ampm}`;
      document.getElementById('clock-date').textContent = dateString;
    }

    // Update clock immediately and then every second
    updateClock();
    setInterval(updateClock, 1000);

    // Optional: Add a subtle animation when seconds change
    let lastSecond = -1;
    setInterval(() => {
      const currentSecond = new Date().getSeconds();
      if (currentSecond !== lastSecond) {
        const clockElement = document.querySelector('.digital-clock');
        clockElement.style.opacity = '0.9';
        setTimeout(() => {
          clockElement.style.opacity = '1';
        }, 100);
        lastSecond = currentSecond;
      }
    }, 1000);
  </script>

</body>

</html>
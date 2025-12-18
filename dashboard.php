<?php
session_start();
include('./config/db_con.php');
include './vendor/autoload.php';
if (!isset($_SESSION['UID'])) {
  header('location:index.php');
  die();
}
date_default_timezone_set('Asia/Kolkata');
$current_date = date('Y-m-d');
$current_month = date('m');
$current_year = date('Y');

?>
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
    <!-- <button id="low_stock_btn" onclick="openPopup(this)" data-id="low_stock"><span class="icon"><i
          class="fa-solid fa-triangle-exclamation fa-fade"></i></span> Low Stocks</button> -->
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
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/menu.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Total Category</div>
                    <div class="number">
                      62 </div>
                  </div>
                </a>
              </div>
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/youtube.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Total Videos</div>
                    <div class="number">
                      480 </div>
                  </div>
                </a>
              </div>

              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/group.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Total Users</div>
                    <div class="number">
                      182 </div>
                  </div>
                </a>
              </div>

              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/active_loan.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Total Category Purchased</div>
                    <div class="number">
                      224
                    </div>
                  </div>
                </a>
              </div>

              <!------ TODAY SELL ---------->
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/today_sell.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Today Sell</div>

                    <div class="number">
                      <span class="badge badge-success custom-font-size mr-2">₹1,555</span>
                    </div>
                  </div>

                </a>
              </div>

              <!------ MONTH SELL ---------->
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/today_sell.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">This Month Sell</div>

                    <div class="number">
                      <span class="badge badge-success custom-font-size mr-2">₹40,764</span>
                    </div>
                  </div>
                </a>
              </div>

              <!------ YEAR SELL ---------->
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/today_sell.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Yearly Income</div>

                    <div class="number">
                      <span class="badge badge-success custom-font-size mr-2">₹277,254</span>
                      <span class="badge badge-success custom-font-size mr-2">£77</span>
                    </div>
                  </div>
                </a>
              </div>

              <!------ TOTAL SELL ---------->
              <div class="col-lg-3 col-md-4 col-6 p-1">
                <a href="#" class="dashboard-card">
                  <div class="icon">
                    <img src="./assets/img/today_sell.png" alt="">
                  </div>
                  <div class="details">
                    <div class="title">Total Income</div>
                    <div class="number">
                      <span class="badge badge-success custom-font-size mr-2">₹277,254</span>
                      <span class="badge badge-success custom-font-size mr-2">£77</span>
                    </div>
                  </div>
                </a>
              </div>

              <div class="col-md-12 mt-3 p-1">
                <div class="card">
                  <div class="card-heading p-2 bg-success text-white d-flex justify-content-between">
                    <h6 class="card-heading p-2 mb-0">Transactions</h6>
                    <div class="btns">
                      <a href="./view_all_transaction" class="btn btn-sm btn-warning box-shadow"> View All Transactions</a>
                    </div>
                  </div>
                  <div class="card-body p-3">
                    <div class="table-responsive max-height-400">
                      <table id="myTable">
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Product info</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td>sona kr</td>
                            <td>₹1555.00</td>
                            <td><span class="badge badge-success">Complete</span></td>
                            <td>2025-12-18</td>
                            <td>01:22:45</td>
                            <td>ANCESTORS ENERGY CLEARING - SELF - 28 Days Subscription</td>
                            <td>
                              <a href="./view_transaction?id=385" class="btn btn-sm btn-primary"> View</a>
                            </td>
                          </tr>

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>




              <div class="col-md-12 p-1">
                <div class="card">
                  <h6 class="card-heading p-2 bg-success text-white mb-0">Today Traffic <span class="ml-3"><i class="fa-solid fa-chart-line"></i> 139</span></h6>
                  <div class="card-body p-3">
                    <div class="table-responsive max-height-400">
                      <table id="myTable1">
                        <thead>
                          <tr>
                            <th>SN.</th>
                            <th>Device</th>
                            <th>Location</th>
                            <th>Lang</th>
                            <th>Time</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Patna, Bihar, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 21:08:06</td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 20:49:33</td>
                          </tr>
                          <tr>
                            <td>3</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Prayagraj, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 20:47:58</td>
                          </tr>
                          <tr>
                            <td>4</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Mumbai, Maharashtra, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 20:35:58</td>
                          </tr>
                          <tr>
                            <td>5</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Indore, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 20:26:44</td>
                          </tr>
                          <tr>
                            <td>6</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pune, Maharashtra, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 20:15:06</td>
                          </tr>
                          <tr>
                            <td>7</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bhubaneswar, Odisha, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 20:12:43</td>
                          </tr>
                          <tr>
                            <td>8</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bhubaneswar, Odisha, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 20:11:37</td>
                          </tr>
                          <tr>
                            <td>9</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 20:05:48</td>
                          </tr>
                          <tr>
                            <td>10</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Lucknow, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 19:58:31</td>
                          </tr>
                          <tr>
                            <td>11</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 19:57:41</td>
                          </tr>
                          <tr>
                            <td>12</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 19:31:55</td>
                          </tr>
                          <tr>
                            <td>13</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kollam, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 19:22:11</td>
                          </tr>
                          <tr>
                            <td>14</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Prayagraj, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 18:56:58</td>
                          </tr>
                          <tr>
                            <td>15</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 18:53:30</td>
                          </tr>
                          <tr>
                            <td>16</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Hisar, Haryana, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 18:51:03</td>
                          </tr>
                          <tr>
                            <td>17</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bengaluru, Karnataka, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 18:48:56</td>
                          </tr>
                          <tr>
                            <td>18</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Badūria, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 18:43:38</td>
                          </tr>
                          <tr>
                            <td>19</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kollam, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 18:38:09</td>
                          </tr>
                          <tr>
                            <td>20</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Indore, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 18:41:37</td>
                          </tr>
                          <tr>
                            <td>21</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 18:26:16</td>
                          </tr>
                          <tr>
                            <td>22</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 18:16:41</td>
                          </tr>
                          <tr>
                            <td>23</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 18:13:56</td>
                          </tr>
                          <tr>
                            <td>24</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 18:00:20</td>
                          </tr>
                          <tr>
                            <td>25</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kākori, Uttar Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 17:36:09</td>
                          </tr>
                          <tr>
                            <td>26</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bharatpur, Bagmati Province, NP</td>
                            <td>en-US</td>
                            <td>2025-12-18 17:49:28</td>
                          </tr>
                          <tr>
                            <td>27</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Panna, Madhya Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 17:27:15</td>
                          </tr>
                          <tr>
                            <td>28</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bhubaneswar, Odisha, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 17:25:35</td>
                          </tr>
                          <tr>
                            <td>29</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 17:22:16</td>
                          </tr>
                          <tr>
                            <td>30</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Indore, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 17:20:28</td>
                          </tr>
                          <tr>
                            <td>31</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Dehra Dūn, Uttarakhand, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 17:09:21</td>
                          </tr>
                          <tr>
                            <td>32</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-US</td>
                            <td>2025-12-18 17:06:57</td>
                          </tr>
                          <tr>
                            <td>33</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 17:00:36</td>
                          </tr>
                          <tr>
                            <td>34</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 16:42:26</td>
                          </tr>
                          <tr>
                            <td>35</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 16:29:27</td>
                          </tr>
                          <tr>
                            <td>36</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Vijayawada, Andhra Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 16:26:38</td>
                          </tr>
                          <tr>
                            <td>37</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 16:13:41</td>
                          </tr>
                          <tr>
                            <td>38</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bengaluru, Karnataka, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 16:09:42</td>
                          </tr>
                          <tr>
                            <td>39</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 16:08:07</td>
                          </tr>
                          <tr>
                            <td>40</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-US</td>
                            <td>2025-12-18 16:04:17</td>
                          </tr>
                          <tr>
                            <td>41</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Chhibrāmau, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 15:51:21</td>
                          </tr>
                          <tr>
                            <td>42</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bharatpur, Bagmati Province, NP</td>
                            <td>en-US</td>
                            <td>2025-12-18 16:04:20</td>
                          </tr>
                          <tr>
                            <td>43</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Indore, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 15:49:27</td>
                          </tr>
                          <tr>
                            <td>44</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Aurangabad, Maharashtra, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 15:32:44</td>
                          </tr>
                          <tr>
                            <td>45</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-US</td>
                            <td>2025-12-18 15:31:43</td>
                          </tr>
                          <tr>
                            <td>46</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 15:11:00</td>
                          </tr>
                          <tr>
                            <td>47</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 15:10:26</td>
                          </tr>
                          <tr>
                            <td>48</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pimpri, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 15:04:59</td>
                          </tr>
                          <tr>
                            <td>49</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 15:01:06</td>
                          </tr>
                          <tr>
                            <td>50</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanjhawāla, Delhi, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 14:59:14</td>
                          </tr>
                          <tr>
                            <td>51</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Mumbai, Maharashtra, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 14:58:14</td>
                          </tr>
                          <tr>
                            <td>52</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Puruliya, West Bengal, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 14:57:28</td>
                          </tr>
                          <tr>
                            <td>53</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 14:49:04</td>
                          </tr>
                          <tr>
                            <td>54</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 14:42:31</td>
                          </tr>
                          <tr>
                            <td>55</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jabalpur, Madhya Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 14:39:08</td>
                          </tr>
                          <tr>
                            <td>56</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>New Delhi, Delhi, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 14:33:57</td>
                          </tr>
                          <tr>
                            <td>57</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 14:27:46</td>
                          </tr>
                          <tr>
                            <td>58</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-US</td>
                            <td>2025-12-18 14:22:40</td>
                          </tr>
                          <tr>
                            <td>59</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pune, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 14:12:13</td>
                          </tr>
                          <tr>
                            <td>60</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 14:07:35</td>
                          </tr>
                          <tr>
                            <td>61</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 14:03:29</td>
                          </tr>
                          <tr>
                            <td>62</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jaspur, Uttarakhand, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 13:37:39</td>
                          </tr>
                          <tr>
                            <td>63</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 13:36:06</td>
                          </tr>
                          <tr>
                            <td>64</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pune, Maharashtra, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 13:31:25</td>
                          </tr>
                          <tr>
                            <td>65</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bhubaneswar, Odisha, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 13:25:52</td>
                          </tr>
                          <tr>
                            <td>66</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 13:19:35</td>
                          </tr>
                          <tr>
                            <td>67</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 13:08:09</td>
                          </tr>
                          <tr>
                            <td>68</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Panna, Madhya Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 13:06:34</td>
                          </tr>
                          <tr>
                            <td>69</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 13:02:37</td>
                          </tr>
                          <tr>
                            <td>70</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-US</td>
                            <td>2025-12-18 13:01:05</td>
                          </tr>
                          <tr>
                            <td>71</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Panna, Madhya Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 12:53:57</td>
                          </tr>
                          <tr>
                            <td>72</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 12:40:52</td>
                          </tr>
                          <tr>
                            <td>73</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 12:25:16</td>
                          </tr>
                          <tr>
                            <td>74</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 12:15:34</td>
                          </tr>
                          <tr>
                            <td>75</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 12:15:10</td>
                          </tr>
                          <tr>
                            <td>76</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 12:13:05</td>
                          </tr>
                          <tr>
                            <td>77</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bengaluru, Karnataka, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 12:12:35</td>
                          </tr>
                          <tr>
                            <td>78</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanjhawāla, Delhi, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 12:08:48</td>
                          </tr>
                          <tr>
                            <td>79</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 12:07:01</td>
                          </tr>
                          <tr>
                            <td>80</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 11:50:52</td>
                          </tr>
                          <tr>
                            <td>81</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 11:48:12</td>
                          </tr>
                          <tr>
                            <td>82</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Chhibrāmau, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 11:47:44</td>
                          </tr>
                          <tr>
                            <td>83</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 11:45:52</td>
                          </tr>
                          <tr>
                            <td>84</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jabalpur, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 11:44:02</td>
                          </tr>
                          <tr>
                            <td>85</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Koch Bihār, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 11:32:56</td>
                          </tr>
                          <tr>
                            <td>86</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 11:30:51</td>
                          </tr>
                          <tr>
                            <td>87</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Murshidābād, West Bengal, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 11:15:15</td>
                          </tr>
                          <tr>
                            <td>88</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 11:14:12</td>
                          </tr>
                          <tr>
                            <td>89</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kolkata, West Bengal, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 10:53:43</td>
                          </tr>
                          <tr>
                            <td>90</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Indore, Madhya Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 10:57:48</td>
                          </tr>
                          <tr>
                            <td>91</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kākori, Uttar Pradesh, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 10:49:44</td>
                          </tr>
                          <tr>
                            <td>92</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kozhikode, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 10:39:40</td>
                          </tr>
                          <tr>
                            <td>93</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Bhubaneswar, Odisha, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 10:37:42</td>
                          </tr>
                          <tr>
                            <td>94</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bengaluru, Karnataka, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 10:05:31</td>
                          </tr>
                          <tr>
                            <td>95</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Patna, Bihar, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 10:00:30</td>
                          </tr>
                          <tr>
                            <td>96</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Bengaluru, Karnataka, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 09:43:09</td>
                          </tr>
                          <tr>
                            <td>97</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pune, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 09:41:21</td>
                          </tr>
                          <tr>
                            <td>98</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Lucknow, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 09:39:42</td>
                          </tr>
                          <tr>
                            <td>99</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 09:26:43</td>
                          </tr>
                          <tr>
                            <td>100</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Varanasi, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 09:23:17</td>
                          </tr>
                          <tr>
                            <td>101</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Airoli, Maharashtra, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 09:21:56</td>
                          </tr>
                          <tr>
                            <td>102</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jodhpur, Rajasthan, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 09:21:52</td>
                          </tr>
                          <tr>
                            <td>103</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Delhi, Delhi, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 09:17:33</td>
                          </tr>
                          <tr>
                            <td>104</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jaipur, Rajasthan, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 09:06:42</td>
                          </tr>
                          <tr>
                            <td>105</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Jaipur, Rajasthan, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 09:06:33</td>
                          </tr>
                          <tr>
                            <td>106</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Guwahati, Assam, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 09:02:57</td>
                          </tr>
                          <tr>
                            <td>107</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Mumbai, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 08:57:28</td>
                          </tr>
                          <tr>
                            <td>108</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Patna, Bihar, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 08:35:25</td>
                          </tr>
                          <tr>
                            <td>109</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 08:26:27</td>
                          </tr>
                          <tr>
                            <td>110</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 08:25:11</td>
                          </tr>
                          <tr>
                            <td>111</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 08:10:49</td>
                          </tr>
                          <tr>
                            <td>112</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>New Delhi, Delhi, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 08:09:03</td>
                          </tr>
                          <tr>
                            <td>113</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Pune, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 08:07:36</td>
                          </tr>
                          <tr>
                            <td>114</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Hisar, Haryana, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 07:46:27</td>
                          </tr>
                          <tr>
                            <td>115</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 07:42:46</td>
                          </tr>
                          <tr>
                            <td>116</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Chhibrāmau, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 07:33:03</td>
                          </tr>
                          <tr>
                            <td>117</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 07:28:26</td>
                          </tr>
                          <tr>
                            <td>118</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 06:58:50</td>
                          </tr>
                          <tr>
                            <td>119</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Varanasi, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 06:48:03</td>
                          </tr>
                          <tr>
                            <td>120</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Delhi, Delhi, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 06:02:17</td>
                          </tr>
                          <tr>
                            <td>121</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>London, England, GB</td>
                            <td>en-GB</td>
                            <td>2025-12-18 00:27:52</td>
                          </tr>
                          <tr>
                            <td>122</td>
                            <td><img class="rounded" src="./assets/img/laptop.png" height="40px" alt=""></td>
                            <td>Bharatpur, Bagmati Province, NP</td>
                            <td>en-GB</td>
                            <td>2025-12-18 05:53:17</td>
                          </tr>
                          <tr>
                            <td>123</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Hisar, Haryana, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 04:34:45</td>
                          </tr>
                          <tr>
                            <td>124</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Karnāl, Haryana, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 04:24:56</td>
                          </tr>
                          <tr>
                            <td>125</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 04:15:10</td>
                          </tr>
                          <tr>
                            <td>126</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Chhibrāmau, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 04:07:35</td>
                          </tr>
                          <tr>
                            <td>127</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Lucknow, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 03:33:42</td>
                          </tr>
                          <tr>
                            <td>128</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Mumbai, Maharashtra, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 03:04:25</td>
                          </tr>
                          <tr>
                            <td>129</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 02:53:44</td>
                          </tr>
                          <tr>
                            <td>130</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Lucknow, Uttar Pradesh, IN</td>
                            <td>en-GB</td>
                            <td>2025-12-18 02:52:04</td>
                          </tr>
                          <tr>
                            <td>131</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Mumbai, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 02:12:16</td>
                          </tr>
                          <tr>
                            <td>132</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Hisar, Haryana, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 01:40:59</td>
                          </tr>
                          <tr>
                            <td>133</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Raipur, Chhattisgarh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 01:31:44</td>
                          </tr>
                          <tr>
                            <td>134</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 01:21:23</td>
                          </tr>
                          <tr>
                            <td>135</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Virār, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 01:03:02</td>
                          </tr>
                          <tr>
                            <td>136</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Virār, Maharashtra, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 00:55:02</td>
                          </tr>
                          <tr>
                            <td>137</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanayannur, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 00:38:33</td>
                          </tr>
                          <tr>
                            <td>138</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Kanpur, Uttar Pradesh, IN</td>
                            <td>en-US</td>
                            <td>2025-12-18 00:11:07</td>
                          </tr>
                          <tr>
                            <td>139</td>
                            <td><img class="rounded" src="./assets/img/mobile.png" height="40px" alt=""></td>
                            <td>Thiruvananthapuram, Kerala, IN</td>
                            <td>en-IN</td>
                            <td>2025-12-18 00:03:31</td>
                          </tr>



                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEU Library Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/LibDash.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <style>

    </style>
</head>
<body>
    <!-- Mobile menu toggle -->
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar overlay for mobile -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Theme toggle button -->
    <div class="theme-toggle" id="theme-toggle">
        <i class="fas fa-moon"></i>
    </div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-book-reader"></i>
            <h1><span>Library360</span></h1>
        </div>

        <nav class="nav-menu">
            <h3>Main Navigation</h3>
            <ul>
                <li class="active" data-target="dashboard"><a href="#"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li data-target="acquisition"><a href="#"><i class="fas fa-shopping-cart"></i> <span>Acquisition</span></a></li>
                <li data-target="system"><a href="#"><i class="fas fa-cog"></i> <span>System Management</span></a></li>
                <li data-target="transaction"><a href="#"><i class="fas fa-exchange-alt"></i> <span>Transaction</span></a></li>
                <li data-target="news"><a href="#"><i class="fas fa-newspaper"></i> <span>News & Events</span></a></li>
                <li data-target="mylibrary"><a href="#"><i class="fas fa-book-reader"></i> <span>My Library</span></a></li>
                <li data-target="messages"><a href="#"><i class="fas fa-comments"></i> <span>Notification</span></a></li>

                <li data-target="guide"><a href="#"><i class="fas fa-info-circle"></i> <span>Guide</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
       <div class="header">
           <h2 id="page-title">Library Dashboard</h2>
           <div class="view-toggle">
               <button id="toggle-view-btn" class="btn btn-outline">
                   <i class="fas fa-chart-bar"></i> Show Graphs
               </button>
           </div>
           <div class="user-info" id="user-info">
               <img src="https://ui-avatars.com/api/?name=Maria+Santos&background=008C45&color=fff" alt="Maria Santos">
               <div class="user-details">
                   <h4>Maria Santos</h4>
                   <p>Senior Librarian</p>
               </div>

               <!-- User dropdown menu -->
               <div class="user-dropdown" id="user-dropdown">
                   <ul>
                       <li>
                           <a href="#">
                               <i class="fas fa-user-edit"></i>
                               Edit Profile
                           </a>
                       </li>
                       <li>
                           <a href="#">
                               <i class="fas fa-sign-out-alt"></i>
                               Sign Out
                           </a>
                       </li>
                   </ul>
               </div>
           </div>
       </div>

       <!-- Dashboard Content -->
       <div id="dashboard" class="content-section active">
           <h3 class="section-title">
               <i class="fas fa-calendar-day"></i>Today's Data
           </h3>
           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Reserved Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-bookmark"></i>
                       </div>
                   </div>
                   <div class="card-value">42</div>
                   <div class="card-trend">+12% from yesterday</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Borrowed Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-book"></i>
                       </div>
                   </div>
                   <div class="card-value">128</div>
                   <div class="card-trend">+8% from yesterday</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Returned Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-undo-alt"></i>
                       </div>
                   </div>
                   <div class="card-value">96</div>
                   <div class="card-trend negative">-5% from yesterday</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Violations</h3>
                       <div class="card-icon">
                           <i class="fas fa-exclamation-triangle"></i>
                       </div>
                   </div>
                   <div class="card-value">7</div>
                   <div class="card-trend">+2 today</div>
                   <div class="card-footer">

                   </div>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-database"></i>All Data
           </h3>
           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Reserved Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-bookmark"></i>
                       </div>
                   </div>
                   <div class="card-value">1,254</div>
                   <div class="card-trend">+15% from last month</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Borrowed Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-book"></i>
                       </div>
                   </div>
                   <div class="card-value">3,842</div>
                   <div class="card-trend">+22% from last month</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Returned Resources</h3>
                       <div class="card-icon">
                           <i class="fas fa-undo-alt"></i>
                       </div>
                   </div>
                   <div class="card-value">3,521</div>
                   <div class="card-trend">+18% from last month</div>
                   <div class="card-footer">

                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Violations</h3>
                       <div class="card-icon">
                           <i class="fas fa-exclamation-triangle"></i>
                       </div>
                   </div>
                   <div class="card-value">84</div>
                   <div class="card-trend negative">-5% from last month</div>
                   <div class="card-footer">

                   </div>
               </div>
           </div>

           <!-- Graphs Section -->
           <div class="graphs-container" id="graphs-container" style="display: none;">
               <!-- Grade School & High School Graph -->
               <div class="card graph-card">
                   <div class="card-header">
                       <h3 class="card-title">Grade School & High School Monthly Trends</h3>
                       <div class="card-icon">
                           <i class="fas fa-chart-line"></i>
                       </div>
                   </div>
                   <div class="graph-placeholder">
                       <canvas id="gradeTrendChart" height="350"></canvas>
                   </div>
                   <div class="card-footer">
                   </div>
               </div>

               <!-- College Graph -->
               <div class="card graph-card">
                   <div class="card-header">
                       <h3 class="card-title">College Monthly Trends</h3>
                       <div class="card-icon">
                           <i class="fas fa-chart-line"></i>
                       </div>
                   </div>
                   <div class="graph-placeholder">
                       <canvas id="collegeTrendChart" height="350"></canvas>
                   </div>
                   <div class="card-footer">

                   </div>
               </div>
           </div>

           <!-- Utilization Report Section -->
           <div class="utilization-section">
               <div class="utilization-header">
                   <h3 class="section-title">
                       <i class="fas fa-chart-bar"></i> Library Utilization Report
                   </h3>
               </div>

               <div class="report-controls">
                   <select class="report-control" id="report-year">
                       <option value="2023">2023</option>
                       <option value="2022">2022</option>
                       <option value="2021">2021</option>
                   </select>

                   <select class="report-control" id="report-type">
                       <option value="all">All Levels & Courses</option>
                       <option value="grades">Grade Levels Only</option>
                       <option value="courses">College Courses Only</option>
                   </select>

                   <button class="btn btn-primary" id="generate-report">
                   </button>

                   <button class="btn btn-outline" id="export-pdf">
                       <i class="fas fa-download"></i> Export to PDF
                   </button>

                   <button class="btn btn-success" id="export-csv">
                       <i class="fas fa-file-csv"></i> Export to CSV
                   </button>
               </div>

               <div class="toggle-buttons">
                   <button class="btn btn-outline" id="toggle-reports-btn">
                       <i class="fas fa-table"></i> Hide Reports
                   </button>
                   <button class="btn btn-outline" id="toggle-graphs-btn">
                       <i class="fas fa-chart-bar"></i> Hide Graphs
                   </button>
               </div>

               <div class="reports-section" id="utilization-reports">
                   <!-- Grade School and High School Table -->
                   <div class="card">
                       <div class="card-header">
                           <h3 class="card-title">Grade School & High School Utilization</h3>
                           <div class="card-icon">
                               <i class="fas fa-graduation-cap"></i>
                           </div>
                       </div>

                       <div class="report-table-container">
                           <table class="report-table" id="grade-school-table">
                               <thead>
                                   <tr>
                                       <th rowspan="2">Grade Level</th>
                                       <th colspan="12">Months</th>
                                       <th rowspan="2">Total</th>
                                   </tr>
                                   <tr>
                                       <th>Jan</th>
                                       <th>Feb</th>
                                       <th>Mar</th>
                                       <th>Apr</th>
                                       <th>May</th>
                                       <th>Jun</th>
                                       <th>Jul</th>
                                       <th>Aug</th>
                                       <th>Sep</th>
                                       <th>Oct</th>
                                       <th>Nov</th>
                                       <th>Dec</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr class="grade-section">
                                       <td colspan="14" style="text-align: left; font-weight: 600;">Grade School</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 1</td>
                                       <td>45</td><td>38</td><td>42</td><td>35</td><td>28</td><td>15</td><td>12</td><td>22</td><td>48</td><td>52</td><td>46</td><td>40</td>
                                       <td class="total-row">423</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 2</td>
                                       <td>52</td><td>48</td><td>51</td><td>44</td><td>32</td><td>18</td><td>15</td><td>26</td><td>55</td><td>58</td><td>52</td><td>47</td>
                                       <td class="total-row">498</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 3</td>
                                       <td>61</td><td>55</td><td>59</td><td>51</td><td>38</td><td>22</td><td>18</td><td>32</td><td>64</td><td>68</td><td>61</td><td>55</td>
                                       <td class="total-row">584</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 4</td>
                                       <td>68</td><td>62</td><td>66</td><td>58</td><td>42</td><td>25</td><td>21</td><td>38</td><td>72</td><td>76</td><td>68</td><td>62</td>
                                       <td class="total-row">658</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 5</td>
                                       <td>75</td><td>68</td><td>72</td><td>64</td><td>48</td><td>28</td><td>24</td><td>42</td><td>80</td><td>84</td><td>76</td><td>70</td>
                                       <td class="total-row">731</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 6</td>
                                       <td>82</td><td>75</td><td>79</td><td>70</td><td>52</td><td>32</td><td>27</td><td>48</td><td>88</td><td>92</td><td>84</td><td>78</td>
                                       <td class="total-row">807</td>
                                   </tr>

                                   <tr class="grade-section">
                                       <td colspan="14" style="text-align: left; font-weight: 600;">High School</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 7</td>
                                       <td>125</td><td>115</td><td>128</td><td>105</td><td>75</td><td>45</td><td>38</td><td>68</td><td>135</td><td>142</td><td>130</td><td>120</td>
                                       <td class="total-row">1226</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 8</td>
                                       <td>135</td><td>125</td><td>138</td><td>115</td><td>85</td><td>52</td><td>45</td><td>75</td><td>145</td><td>152</td><td>140</td><td>130</td>
                                       <td class="total-row">1337</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 9</td>
                                       <td>145</td><td>135</td><td>148</td><td>125</td><td>92</td><td>58</td><td>52</td><td>82</td><td>155</td><td>162</td><td>150</td><td>140</td>
                                       <td class="total-row">1444</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 10</td>
                                       <td>155</td><td>145</td><td>158</td><td>135</td><td>98</td><td>62</td><td>58</td><td>88</td><td>165</td><td>172</td><td>160</td><td>150</td>
                                       <td class="total-row">1546</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 11</td>
                                       <td>165</td><td>155</td><td>168</td><td>145</td><td>105</td><td>68</td><td>62</td><td>95</td><td>175</td><td>182</td><td>170</td><td>160</td>
                                       <td class="total-row">1650</td>
                                   </tr>
                                   <tr>
                                       <td>Grade 12</td>
                                       <td>175</td><td>165</td><td>178</td><td>155</td><td>112</td><td>72</td><td>68</td><td>102</td><td>185</td><td>192</td><td>180</td><td>170</td>
                                       <td class="total-row">1754</td>
                                   </tr>

                                   <!-- Monthly Totals Row -->
                                   <tr class="month-total">
                                       <td>Grade School Total</td>
                                       <td>383</td><td>346</td><td>370</td><td>322</td><td>240</td><td>140</td><td>117</td><td>208</td><td>407</td><td>430</td><td>387</td><td>352</td>
                                       <td class="total-row">3701</td>
                                   </tr>
                                   <tr class="month-total">
                                       <td>High School Total</td>
                                       <td>900</td><td>840</td><td>918</td><td>780</td><td>567</td><td>357</td><td>323</td><td>510</td><td>960</td><td>1002</td><td>930</td><td>870</td>
                                       <td class="total-row">8957</td>
                                   </tr>
                                   <tr class="total-row">
                                       <td>Overall Total</td>
                                       <td>1283</td><td>1186</td><td>1288</td><td>1102</td><td>807</td><td>497</td><td>440</td><td>718</td><td>1367</td><td>1432</td><td>1317</td><td>1222</td>
                                       <td class="total-row">12658</td>
                                   </tr>
                               </tbody>
                           </table>
                       </div>

                       <div class="card-footer">
                           <div class="card-trend">Data updated: October 2023</div>
                           <a href="#" class="more-info">Print Report <i class="fas fa-print"></i></a>
                       </div>
                   </div>

                   <br>
                   <br>
                   <div class="card">
                       <div class="card-header">
                           <h3 class="card-title">College Utilization</h3>
                           <div class="card-icon">
                               <i class="fas fa-university"></i>
                           </div>
                       </div>

                       <div class="report-table-container">
                           <table class="report-table" id="college-table">
                               <thead>
                                   <tr>
                                       <th rowspan="2">College Course</th>
                                       <th colspan="12">Months</th>
                                       <th rowspan="2">Total</th>
                                   </tr>
                                   <tr>
                                       <th>Jan</th>
                                       <th>Feb</th><th>Mar</th><th>Apr</th><th>May</th><th>Jun</th><th>Jul</th>
                                       <th>Aug</th><th>Sep</th><th>Oct</th><th>Nov</th><th>Dec</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr>
                                       <td>BS Information Technology</td>
                                       <td>245</td><td>235</td><td>248</td><td>215</td><td>165</td><td>125</td><td>115</td><td>185</td><td>255</td><td>265</td><td>245</td><td>235</td>
                                       <td class="total-row">2533</td>
                                   </tr>
                                   <tr>
                                       <td>BS Computer Science</td>
                                       <td>225</td><td>215</td><td>228</td><td>195</td><td>155</td><td>115</td><td>105</td><td>175</td><td>235</td><td>245</td><td>225</td><td>215</td>
                                       <td class="total-row">2333</td>
                                   </tr>
                                   <tr>
                                       <td>BS Business Administration</td>
                                       <td>205</td><td>195</td><td>208</td><td>185</td><td>145</td><td>105</td><td>95</td><td>165</td><td>215</td><td>225</td><td>205</td><td>195</td>
                                       <td class="total-row">2138</td>
                                   </tr>
                                   <tr>
                                       <td>BS Education</td>
                                       <td>185</td><td>175</td><td>188</td><td>165</td><td>125</td><td>85</td><td>75</td><td>145</td><td>195</td><td>205</td><td>185</td><td>175</td>
                                       <td class="total-row">1898</td>
                                   </tr>
                                   <tr>
                                       <td>BS Nursing</td>
                                       <td>195</td><td>185</td><td>198</td><td>175</td><td>135</td><td>95</td><td>85</td><td>155</td><td>205</td><td>215</td><td>195</td><td>185</td>
                                       <td class="total-row">2023</td>
                                   </tr>
                                   <tr>
                                       <td>BS Engineering</td>
                                       <td>175</td><td>165</td><td>178</td><td>155</td><td>115</td><td>75</td><td>65</td><td>135</td><td>185</td><td>195</td><td>175</td><td>165</td>
                                       <td class="total-row">1783</td>
                                   </tr>
                                   <tr>
                                       <td>BS Architecture</td>
                                       <td>155</td><td>145</td><td>158</td><td>135</td><td>105</td><td>65</td><td>55</td><td>125</td><td>165</td><td>175</td><td>155</td><td>145</td>
                                       <td class="total-row">1583</td>
                                   </tr>

                                   <!-- Monthly Totals Row -->
                                   <tr class="month-total">
                                       <td>Monthly Total</td>
                                       <td>1385</td><td>1315</td><td>1406</td><td>1225</td><td>945</td><td>665</td><td>595</td><td>1085</td><td>1455</td><td>1525</td><td>1385</td><td>1315</td>
                                       <td class="total-row">14286</td>
                                   </tr>
                               </tbody>
                           </table>
                       </div>

                       <div class="card-footer">
                           <div class="card-trend">Data updated: October 2023</div>
                           <a href="#" class="more-info">Print Report <i class="fas fa-print"></i></a>
                       </div>
                   </div>
               </div>

               <div class="graphs-section" id="utilization-graphs" style="display: none;">
                   <h3 class="section-title">
                       <i class="fas fa-chart-pie"></i> Utilization Visualization
                   </h3>

                   <div class="graphs-container">
                       <!-- Grade School & High School Graph -->
                       <div class="card graph-card">
                           <div class="card-header">
                               <h3 class="card-title">Grade School & High School Monthly Trends</h3>
                               <div class="card-icon">
                                   <i class="fas fa-chart-line"></i>
                               </div>
                           </div>
                           <div class="graph-placeholder">
                               <canvas id="gradeTrendReportChart" height="350"></canvas>
                           </div>
                       </div>

                       <!-- College Graph -->
                       <div class="card graph-card">
                           <div class="card-header">
                               <h3 class="card-title">College Monthly Trends</h3>
                               <div class="card-icon">
                                   <i class="fas fa-chart-line"></i>
                               </div>
                           </div>
                           <div class="graph-placeholder">
                               <canvas id="collegeTrendReportChart" height="350"></canvas>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>


       <div id="acquisition" class="content-section">
           <h3 class="section-title">
               <i class="fas fa-shopping-cart"></i> Acquisition Management
           </h3>

           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Pending Orders</h3>
                       <div class="card-icon">
                           <i class="fas fa-clipboard-list"></i>
                       </div>
                   </div>
                   <div class="card-value" id="pending-orders-count">24</div>
                   <div class="card-trend">+5 from last month</div>
                   <div class="card-footer">
                       <a href="#" class="more-info" id="view-pending-orders">View Orders <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Budget Allocation</h3>
                       <div class="card-icon">
                           <i class="fas fa-money-bill-wave"></i>
                       </div>
                   </div>
                   <div class="card-value" id="budget-total">₱125,000</div>
                   <div class="card-trend" id="budget-remaining">₱25,000 remaining</div>
                   <div class="card-footer">
                       <a href="#" class="more-info" id="view-budget">View Budget <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Vendors</h3>
                       <div class="card-icon">
                           <i class="fas fa-store"></i>
                       </div>
                   </div>
                   <div class="card-value" id="vendors-count">12</div>
                   <div class="card-trend">3 active this month</div>
                   <div class="card-footer">
                       <a href="#" class="more-info" id="manage-vendors">Manage Vendors <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">New Arrivals</h3>
                       <div class="card-icon">
                           <i class="fas fa-box-open"></i>
                       </div>
                   </div>
                   <div class="card-value" id="new-arrivals-count">156</div>
                   <div class="card-trend">This month</div>
                   <div class="card-footer">
                       <a href="#" class="more-info" id="view-new-arrivals">View Items <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>

           <div class="acquisition-controls">
               <select class="acquisition-control" id="acquisition-year">
                   <option value="2023">2023</option>
                   <option value="2022">2022</option>
                   <option value="2021">2021</option>
               </select>

               <select class="acquisition-control" id="acquisition-status">
                   <option value="all">All Status</option>
                   <option value="pending">Pending</option>
                   <option value="ordered">Ordered</option>
                   <option value="received">Received</option>
                   <option value="cancelled">Cancelled</option>
               </select>

               <select class="acquisition-control" id="acquisition-fund">
                   <option value="all">All Funds</option>
                   <option value="general">General Fund</option>
                   <option value="research">Research Fund</option>
                   <option value="reference">Reference Fund</option>
                   <option value="periodicals">Periodicals Fund</option>
               </select>

               <button class="btn btn-primary" id="new-order-btn">
                   <i class="fas fa-plus"></i> New Order
               </button>

               <button class="btn btn-outline" id="export-acquisition-pdf">
                   <i class="fas fa-download"></i> Export to PDF
               </button>
           </div>

           <h3 class="section-title">
               <i class="fas fa-clipboard-list"></i> Recent Orders
           </h3>

           <div class="acquisition-table-container">
               <table class="acquisition-table" id="orders-table">
                   <thead>
                       <tr>
                           <th>Order No.</th>
                           <th>Title</th>
                           <th>Vendor</th>
                           <th>Order Date</th>
                           <th>Fund</th>
                           <th>Cost</th>
                           <th>Status</th>
                           <th>Actions</th>
                       </tr>
                   </thead>
                   <tbody id="orders-table-body">
                       <!-- Orders will be populated by JavaScript -->
                   </tbody>
               </table>
           </div>

           <h3 class="section-title">
               <i class="fas fa-chart-pie"></i> Budget Summary
           </h3>

           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">General Fund</h3>
                       <div class="card-icon">
                           <i class="fas fa-money-bill"></i>
                       </div>
                   </div>
                   <div class="card-value">₱75,000</div>
                   <div class="card-trend budget-status-warning">₱12,500 remaining</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Research Fund</h3>
                       <div class="card-icon">
                           <i class="fas fa-flask"></i>
                       </div>
                   </div>
                   <div class="card-value">₱35,000</div>
                   <div class="card-trend budget-status-available">₱18,250 remaining</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Reference Fund</h3>
                       <div class="card-icon">
                           <i class="fas fa-book"></i>
                       </div>
                   </div>
                   <div class="card-value">₱25,000</div>
                   <div class="card-trend budget-status-danger">₱2,100 remaining</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Periodicals Fund</h3>
                       <div class="card-icon">
                           <i class="fas fa-newspaper"></i>
                       </div>
                   </div>
                   <div class="card-value">₱15,000</div>
                   <div class="card-trend budget-status-available">₱9,800 remaining</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-store"></i> Vendor Management
           </h3>

           <div class="card">
               <div class="card-header">
                   <h3 class="card-title">Active Vendors</h3>
                   <div class="card-icon">
                       <i class="fas fa-users"></i>
                   </div>
               </div>

               <ul class="vendor-list" id="vendors-list">
                   <!-- Vendors will be populated by JavaScript -->
               </ul>

               <div class="card-footer">
                   <a href="#" class="more-info" id="view-all-vendors">View All Vendors <i class="fas fa-arrow-right"></i></a>
               </div>
           </div>
       </div>

       <!-- Other content sections would go here -->

     <!-- New Order Modal -->
     <div class="modal" id="new-order-modal">
       <div class="modal-content">
           <div class="modal-header">
               <h3 class="modal-title">Create New Order</h3>
               <button class="modal-close" id="new-order-close">&times;</button>
           </div>
           <div class="modal-body">
               <form id="new-order-form">
                   <div class="form-group">
                       <label for="order-title">Title</label>
                       <input type="text" id="order-title" class="form-control" placeholder="Enter book title" required>
                   </div>
                   <div class="form-group">
                       <label for="order-vendor">Vendor</label>
                       <select id="order-vendor" class="form-control" required>
                           <option value="">Select Vendor</option>
                           <option value="Academic Books Ltd.">Academic Books Ltd.</option>
                           <option value="Tech Publications Inc.">Tech Publications Inc.</option>
                           <option value="Global Publishers">Global Publishers</option>
                       </select>
                   </div>
                   <div class="form-group">
                       <label for="order-fund">Fund</label>
                       <select id="order-fund" class="form-control" required>
                           <option value="">Select Fund</option>
                           <option value="General Fund">General Fund</option>
                           <option value="Research Fund">Research Fund</option>
                           <option value="Reference Fund">Reference Fund</option>
                           <option value="Periodicals Fund">Periodicals Fund</option>
                       </select>
                   </div>
                   <div class="form-group">
                       <label for="order-cost">Cost (₱)</label>
                       <input type="number" id="order-cost" class="form-control" placeholder="Enter cost" min="0" step="0.01" required>
                   </div>
                   <div class="form-group">
                       <label for="order-status">Status</label>
                       <select id="order-status" class="form-control" required>
                           <option value="pending">Pending</option>
                           <option value="ordered">Ordered</option>
                           <option value="received">Received</option>
                           <option value="cancelled">Cancelled</option>
                       </select>
                   </div>
               </form>
           </div>
           <div class="modal-footer">
               <button class="btn btn-outline" id="new-order-cancel">Cancel</button>
               <button class="btn btn-primary" id="new-order-submit">Create Order</button>
           </div>
       </div>
     </div>

     <!-- View Order Modal -->
     <div class="modal" id="view-order-modal">
       <div class="modal-content">
           <div class="modal-header">
               <h3 class="modal-title">Order Details</h3>
               <button class="modal-close" id="view-order-close">&times;</button>
           </div>
           <div class="modal-body">
               <div class="order-details" id="order-details-content">
                   <!-- Order details will be populated by JavaScript -->
               </div>

               <div class="order-history">
                   <h4>Order History</h4>
                   <div id="order-history-content">
                       <!-- Order history will be populated by JavaScript -->
                   </div>
               </div>
           </div>
           <div class="modal-footer">
               <button class="btn btn-outline" id="view-order-edit">Edit Order</button>
               <button class="btn btn-outline" id="view-order-close-btn">Close</button>
           </div>
       </div>
     </div>

     <!-- Edit Order Modal -->
     <div class="modal" id="edit-order-modal">
       <div class="modal-content">
           <div class="modal-header">
               <h3 class="modal-title">Edit Order</h3>
               <button class="modal-close" id="edit-order-close">&times;</button>
           </div>
           <div class="modal-body">
               <form id="edit-order-form">
                   <input type="hidden" id="edit-order-id">
                   <div class="form-group">
                       <label for="edit-order-title">Title</label>
                       <input type="text" id="edit-order-title" class="form-control" required>
                   </div>
                   <div class="form-group">
                       <label for="edit-order-vendor">Vendor</label>
                       <select id="edit-order-vendor" class="form-control" required>
                           <option value="">Select Vendor</option>
                           <option value="Academic Books Ltd.">Academic Books Ltd.</option>
                           <option value="Tech Publications Inc.">Tech Publications Inc.</option>
                           <option value="Global Publishers">Global Publishers</option>
                       </select>
                   </div>
                   <div class="form-group">
                       <label for="edit-order-fund">Fund</label>
                       <select id="edit-order-fund" class="form-control" required>
                           <option value="">Select Fund</option>
                           <option value="General Fund">General Fund</option>
                           <option value="Research Fund">Research Fund</option>
                           <option value="Reference Fund">Reference Fund</option>
                           <option value="Periodicals Fund">Periodicals Fund</option>
                       </select>
                   </div>
                   <div class="form-group">
                       <label for="edit-order-cost">Cost (₱)</label>
                       <input type="number" id="edit-order-cost" class="form-control" min="0" step="0.01" required>
                   </div>
                   <div class="form-group">
                       <label for="edit-order-status">Status</label>
                       <select id="edit-order-status" class="form-control" required>
                           <option value="pending">Pending</option>
                           <option value="ordered">Ordered</option>
                           <option value="received">Received</option>
                           <option value="cancelled">Cancelled</option>
                       </select>
                   </div>
                   <div class="form-group">
                       <label for="edit-order-notes">Notes</label>
                       <textarea id="edit-order-notes" class="form-control" rows="3" placeholder="Add any notes about this order"></textarea>
                   </div>
               </form>
           </div>
           <div class="modal-footer">
               <button class="btn btn-outline" id="edit-order-cancel">Cancel</button>
               <button class="btn btn-primary" id="edit-order-submit">Update Order</button>
           </div>
       </div>
     </div>






        <!--System Management -->

        <div id="system" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-cog"></i>System Configuration
            </h3>
            <div class="circular-cards-container">
                <a href="{{ route('patron') }}" class="card-link" style="text-decoration: none; color: inherit;">
                    <div class="circular-card">
                        <div class="circle">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Patron Management</h3>
                        <p>Manage user accounts, permissions, and patron categories</p>
                    </div>
                </a>

                <a href="{{ route('circulation') }}" class="card-link" style="text-decoration: none; color: inherit;">
                    <div class="circular-card">
                        <div class="circle">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <h3>Circulations</h3>
                        <p>Configure check in, check out and reservation of books</p>
                    </div>
                 </a>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Fine Management</h3>
                    <p>Set up fine calculations and payment methods</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Catalog Management</h3>
                    <p>Manage bibliographic records and item types</p>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-database"></i>System Operations
            </h3>
            <div class="circular-cards-container">
                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>System Backup</h3>
                    <p>Schedule and perform database backups</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <h3>System Preferences</h3>
                    <p>Configure global system settings and parameters</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>OPAC Configuration</h3>
                    <p>Customize the public catalog interface</p>
                </div>

                <a href="{{ route('reports') }}" class="card-link" style="text-decoration: none; color: inherit;">
                    <div class="circular-card">
                        <div class="circle">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3>Reports & Statistics</h3>
                        <p>Generate custom reports and analyze usage</p>
                    </div>
                </a>
            </div>

            <h3 class="section-title">
                <i class="fas fa-tools"></i>Advanced Settings
            </h3>
            <div class="circular-cards-container">
                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-server"></i>
                    </div>
                    <h3>Z39.50 Setup</h3>
                    <p>Configure federated searching settings</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>API & Integration</h3>
                    <p>Manage API access and third-party integrations</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Logs & Auditing</h3>
                    <p>View system logs and track user activities</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3>Tools & Utilities</h3>
                    <p>Access system maintenance tools</p>
                </div>
            </div>
        </div>
    <!-- Transaction Content -->
          <div id="transaction" class="content-section">
              <h3 class="section-title">
                  <i class="fas fa-exchange-alt"></i>Transaction Management
              </h3>

              <div class="cards-container">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Check-out Transactions</h3>
                          <div class="card-icon">
                              <i class="fas fa-arrow-right"></i>
                          </div>
                      </div>
                      <div class="card-value">158</div>
                      <div class="card-trend">Today's transactions</div>
                      <div class="card-footer">

                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Check-in Transactions</h3>
                          <div class="card-icon">
                              <i class="fas fa-arrow-left"></i>
                          </div>
                      </div>
                      <div class="card-value">124</div>
                      <div class="card-trend">Today's transactions</div>
                      <div class="card-footer">

                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Renewals</h3>
                          <div class="card-icon">
                              <i class="fas fa-sync-alt"></i>
                          </div>
                      </div>
                      <div class="card-value">42</div>
                      <div class="card-trend">Today's renewals</div>
                      <div class="card-footer">

                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Holds Processed</h3>
                          <div class="card-icon">
                              <i class="fas fa-tasks"></i>
                          </div>
                      </div>
                      <div class="card-value">27</div>
                      <div class="card-trend">Today's holds</div>
                      <div class="card-footer">

                      </div>
                  </div>
              </div>

              <h3 class="section-title">
                  <i class="fas fa-list"></i>Recent Transactions
              </h3>

              <table class="data-table">
                  <thead>
                      <tr>
                          <th>Patron</th>
                          <th>Resource</th>
                          <th>Type</th>
                          <th>Date</th>
                          <th>Status</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr>
                          <td>Juan Dela Cruz</td>
                          <td>Introduction to Programming</td>
                          <td>Check-out</td>
                          <td>Oct 12, 2023</td>
                          <td>Active</td>
                      </tr>
                      <tr>
                          <td>Maria Santos</td>
                          <td>Data Structures & Algorithms</td>
                          <td>Renewal</td>
                          <td>Oct 11, 2023</td>
                          <td>Active</td>
                      </tr>
                      <tr>
                          <td>James Garcia</td>
                          <td>Database Systems</td>
                          <td>Return</td>
                          <td>Oct 10, 2023</td>
                          <td>Completed</td>
                      </tr>
                      <tr>
                          <td>Anna Reyes</td>
                          <td>Web Development Basics</td>
                          <td>Check-out</td>
                          <td>Oct 10, 2023</td>
                          <td>Active</td>
                      </tr>
                      <tr>
                          <td>Michael Ocampo</td>
                          <td>Network Security</td>
                          <td>Hold</td>
                          <td>Oct 9, 2023</td>
                          <td>Pending</td>
                      </tr>
                  </tbody>
              </table>
          </div>

          <!-- News & Events Content -->
          <div id="news" class="content-section">
              <h3 class="section-title">
                  <i class="fas fa-newspaper"></i>News & Events
              </h3>

              <div class="cards-container">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Upcoming Events</h3>
                          <div class="card-icon">
                              <i class="fas fa-calendar-alt"></i>
                          </div>
                      </div>
                      <div class="card-value">5</div>
                      <div class="card-trend">This month</div>
                      <div class="card-footer">
                          <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">News Articles</h3>
                          <div class="card-icon">
                              <i class="fas fa-newspaper"></i>
                          </div>
                      </div>
                      <div class="card-value">12</div>
                      <div class="card-trend">Published this month</div>
                      <div class="card-footer">
                          <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>
              </div>

              <h3 class="section-title">
                  <i class="fas fa-calendar-check"></i>Upcoming Events
              </h3>

              <div class="cards-container">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Library Orientation</h3>
                          <div class="card-icon">
                              <i class="fas fa-users"></i>
                          </div>
                      </div>
                      <p><strong>Date:</strong> October 15, 2023</p>
                      <p><strong>Time:</strong> 10:00 AM - 12:00 PM</p>
                      <p><strong>Location:</strong> Main Library Hall</p>
                      <div class="card-footer">
                          <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Author Talk: Local Writers</h3>
                          <div class="card-icon">
                              <i class="fas fa-microphone"></i>
                          </div>
                      </div>
                      <p><strong>Date:</strong> October 22, 2023</p>
                      <p><strong>Time:</strong> 2:00 PM - 4:00 PM</p>
                      <p><strong>Location:</strong> Conference Room A</p>
                      <div class="card-footer">
                          <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Research Workshop</h3>
                          <div class="card-icon">
                              <i class="fas fa-graduation-cap"></i>
                          </div>
                      </div>
                      <p><strong>Date:</strong> October 28, 2023</p>
                      <p><strong>Time:</strong> 9:00 AM - 11:00 AM</p>
                      <p><strong>Location:</strong> Computer Lab 3</p>
                      <div class="card-footer">
                          <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>
              </div>
          </div>



    <!-- My Library Content -->
          <div id="mylibrary" class="content-section">
              <h3 class="section-title">
                  <i class="fas fa-book-reader"></i>My Library
              </h3>

              <div class="cards-container">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Checked Out</h3>
                          <div class="card-icon">
                              <i class="fas fa-book"></i>
                          </div>
                      </div>
                      <div class="card-value">3</div>
                      <div class="card-trend">Items currently borrowed</div>
                      <div class="card-footer">

                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">On Hold</h3>
                          <div class="card-icon">
                              <i class="fas fa-bookmark"></i>
                          </div>
                      </div>
                      <div class="card-value">2</div>
                      <div class="card-trend">Items reserved</div>
                      <div class="card-footer">

                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Fines</h3>
                          <div class="card-icon">
                              <i class="fas fa-money-bill-wave"></i>
                          </div>
                      </div>
                      <div class="card-value">₱0.00</div>
                      <div class="card-trend">No outstanding fines</div>
                      <div class="card-footer">

                      </div>
                  </div>


              </div>

              <h3 class="section-title">
                  <i class="fas fa-clock"></i>Currently Checked Out
              </h3>

              <table class="data-table">
                  <thead>
                      <tr>
                          <th>Title</th>
                          <th>Due Date</th>
                          <th>Renewals</th>
                          <th>Status</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr>
                          <td>Introduction to Programming</td>
                          <td>Oct 20, 2023</td>
                          <td>1 of 2</td>
                          <td>Due in 8 days</td>
                      </tr>
                      <tr>
                          <td>Data Structures & Algorithms</td>
                          <td>Oct 25, 2023</td>
                          <td>0 of 2</td>
                          <td>Due in 13 days</td>
                      </tr>
                      <tr>
                          <td>Web Development Basics</td>
                          <td>Oct 18, 2023</td>
                          <td>2 of 2</td>
                          <td>Due in 6 days</td>
                      </tr>
                  </tbody>
              </table>
          </div>

          <!-- Messages Content -->
          <div id="messages" class="content-section">
              <h3 class="section-title">
                  <i class="fas fa-comments"></i>Notifactions
              </h3>

              <div class="cards-container">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Inbox</h3>
                          <div class="card-icon">
                              <i class="fas fa-inbox"></i>
                          </div>
                      </div>
                      <div class="card-value">12</div>
                      <div class="card-trend">Unread: 3</div>
                      <div class="card-footer">
                          <a href="#" class="more-info">View Messages <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>

                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">Sent</h3>
                          <div class="card-icon">
                              <i class="fas fa-paper-plane"></i>
                          </div>
                      </div>
                      <div class="card-value">24</div>
                      <div class="card-trend">Last 30 days</div>
                      <div class="card-footer">
                          <a href="#" class="more-info">View Sent <i class="fas fa-arrow-right"></i></a>
                      </div>
                  </div>
              </div>

              <h3 class="section-title">
                  <i class="fas fa-inbox"></i>Recent Messages
              </h3>

              <ul class="message-list">
                  <li class="message-item unread">
                      <div class="message-icon">
                          <i class="fas fa-envelope"></i>
                      </div>
                      <div class="message-content">
                          <div class="message-title">Library Fine Notice</div>
                          <div class="message-preview">Your item is overdue. Please return it as soon as possible.</div>
                      </div>
                      <div class="message-time">2 hours ago</div>
                  </li>
                  <li class="message-item">
                      <div class="message-icon">
                          <i class="fas fa-envelope"></i>
                      </div>
                      <div class="message-content">
                          <div class="message-title">Hold Available</div>
                          <div class="message-preview">Your requested item is now available for pickup.</div>
                      </div>
                      <div class="message-time">1 day ago</div>
                  </li>
                  <li class="message-item unread">
                      <div class="message-icon">
                          <i class="fas fa-envelope"></i>
                      </div>
                      <div class="message-content">
                          <div class="message-title">Library Event Reminder</div>
                          <div class="message-pview">Reminder: Library Orientation on October 15, 2023.</div>
                      </div>
                      <div class="message-time">2 days ago</div>
                  </li>
                  <li class="message-item unread">
                      <div class="message-icon">
                          <i class="fas fa-envelope"></i>
                      </div>
                      <div class="message-content">
                          <div class="message-title">Welcome to FEU Library</div>
                          <div class="message-preview">Thank you for registering with FEU Library System.</div>
                      </div>
                      <div class="message-time">1 week ago</div>
                  </li>
              </ul>
          </div>

    <!-- My Shelves Content -->
    <div id="shelves" class="content-section">
        <h3 class="section-title">
            <i class="fas fa-book"></i>My Shelves
        </h3>

        <div class="cards-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Want to Read</h3>
                    <div class="card-icon">
                        <i class="fas fa-bookmark"></i>
                    </div>
                </div>
                <div class="card-value">8</div>
                <div class="card-trend">Books in list</div>
                <div class="card-footer">
                    <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Currently Reading</h3>
                    <div class="card-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <div class="card-value">3</div>
                <div class="card-trend">Books in progress</div>
                <div class="card-footer">
                    <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Read</h3>
                    <div class="card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="card-value">24</div>
                <div class="card-trend">Books completed</div>
                <div class="card-footer">
                    <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <h3 class="section-title">
            <i class="fas fa-book-open"></i>Currently Reading
        </h3>

        <div class="cards-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Introduction to Programming</h3>
                    <div class="card-icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
                <p><strong>Author:</strong> John Smith</p>
                <p><strong>Progress:</strong> 35%</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Structures & Algorithms</h3>
                    <div class="card-icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
                <p><strong>Author:</strong> Maria Johnson</p>
                <p><strong>Progress:</strong> 20%</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Web Development Basics</h3>
                    <div class="card-icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
                <p><strong>Author:</strong> Sarah Brown</p>
                <p><strong>Progress:</strong> 65%</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Guide Content -->
    <div id="guide" class="content-section">
        <h3 class="section-title">
            <i class="fas fa-info-circle"></i>Library Guide
        </h3>

        <div class="cards-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Getting Started</h3>
                    <div class="card-icon">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </div>
                <p>Learn how to use the library system, find resources, and manage your account.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Research Help</h3>
                    <div class="card-icon">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <p>Tips and tutorials for effective research using library resources.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Citation Guide</h3>
                    <div class="card-icon">
                        <i class="fas fa-quote-right"></i>
                    </div>
                </div>
                <p>Learn how to properly cite sources in APA, MLA, Chicago, and other formats.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">FAQs</h3>
                    <div class="card-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                </div>
                <p>Frequently asked questions about library services and resources.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">View FAQs <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <h3 class="section-title">
            <i class="fas fa-video"></i>Video Tutorials
        </h3>

        <div class="cards-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Basic Search</h3>
                    <div class="card-icon">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <p>Learn how to perform basic searches in the library catalog.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Advanced Search</h3>
                    <div class="card-icon">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <p>Learn how to use advanced search options to find specific resources.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Managing Account</h3>
                    <div class="card-icon">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <p>Learn how to manage your library account, renew items, and place holds.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</main>

    <script>



    // Toggle sidebar on mobile
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });

    // User dropdown functionality
    const userInfo = document.getElementById('user-info');
    const userDropdown = document.getElementById('user-dropdown');

    userInfo.addEventListener('click', function(e) {
        e.stopPropagation();
        userDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (userDropdown.classList.contains('active') && !e.target.closest('#user-info')) {
            userDropdown.classList.remove('active');
        }
    });

    // Navigation functionality
    const menuItems = document.querySelectorAll('.nav-menu li');
    const contentSections = document.querySelectorAll('.content-section');
    const toggleBtn = document.getElementById('toggle-view-btn');
    const viewToggle = document.querySelector('.view-toggle');

    // Function to change active navigation and content
    function setActiveNav(target) {
        // Update navigation active state
        menuItems.forEach(item => {
            if (item.getAttribute('data-target') === target) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });

        // Update content sections
        contentSections.forEach(section => {
            if (section.id === target) {
                section.classList.add('active');
            } else {
                section.classList.remove('active');
            }
        });

        // Update page title
        const activeItem = document.querySelector(`.nav-menu li[data-target="${target}"]`);
        if (activeItem) {
            const pageTitle = activeItem.querySelector('span').textContent;
            document.getElementById('page-title').textContent = pageTitle;
        }

        // Show/hide the toggle button based on whether we're in dashboard
        if (target === 'dashboard') {
            viewToggle.style.display = 'block';
        } else {
            viewToggle.style.display = 'none';
            // Reset to cards view when leaving dashboard
            showingGraphs = false;
            updateDashboardView();
        }

        // On mobile, close the sidebar after selection
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }
    }

    // Add click event to each menu item
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            setActiveNav(target);
        });
    });

    // Theme toggle functionality
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle.querySelector('i');

    // Check for saved theme preference or respect OS preference
    const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }

    themeToggle.addEventListener('click', function() {
        let theme = document.documentElement.getAttribute('data-theme');

        if (theme === 'dark') {
            document.documentElement.removeAttribute('data-theme');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            localStorage.setItem('theme', 'dark');
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }
    });

    // Toggle between cards and graphs (Dashboard only)
    const dashboardCards = document.querySelectorAll('#dashboard .cards-container');
    const dashboardTitles = document.querySelectorAll('#dashboard .section-title');
    const graphsContainer = document.getElementById('graphs-container');

    let showingGraphs = false;

    function updateDashboardView() {
        if (showingGraphs) {
            // Hide the dashboard cards and show graphs
            dashboardCards.forEach(container => container.style.display = 'none');
            dashboardTitles.forEach(title => title.style.display = 'none');
            graphsContainer.style.display = 'grid';
            toggleBtn.innerHTML = '<i class="fas fa-table"></i> Show Data Cards';

            // Update charts when they become visible
            if (window.gradeTrendChart) {
                window.gradeTrendChart.update();
            }
            if (window.collegeTrendChart) {
                window.collegeTrendChart.update();
            }
        } else {
            // Show the dashboard cards and hide graphs
            dashboardCards.forEach(container => container.style.display = 'grid');
            dashboardTitles.forEach(title => title.style.display = 'flex');
            graphsContainer.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-chart-bar"></i> Show Graphs';
        }
    }

    toggleBtn.addEventListener('click', function() {
        // Only toggle if we're in the dashboard section
        if (document.getElementById('dashboard').classList.contains('active')) {
            showingGraphs = !showingGraphs;
            updateDashboardView();
        }
    });

    // Initialize charts for dashboard
    const gradeTrendCtx = document.getElementById('gradeTrendChart').getContext('2d');
    window.gradeTrendChart = new Chart(gradeTrendCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Grade School',
                    data: [383, 346, 370, 322, 240, 140, 117, 208, 407, 430, 387, 352],
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'High School',
                    data: [900, 840, 918, 780, 567, 357, 323, 510, 960, 1002, 930, 870],
                    borderColor: '#2196F3',
                    backgroundColor: 'rgba(33, 150, 243, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Monthly Borrowing Trends 2023 - Grade School & High School'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Books Borrowed'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });

    const collegeTrendCtx = document.getElementById('collegeTrendChart').getContext('2d');
    window.collegeTrendChart = new Chart(collegeTrendCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'BS Information Technology',
                    data: [245, 235, 248, 215, 165, 125, 115, 185, 255, 265, 245, 235],
                    borderColor: '#FF9800',
                    backgroundColor: 'rgba(255, 152, 0, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'BS Computer Science',
                    data: [225, 215, 228, 195, 155, 115, 105, 175, 235, 245, 225, 215],
                    borderColor: '#9C27B0',
                    backgroundColor: 'rgba(156, 39, 176, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'BS Business Administration',
                    data: [205, 195, 208, 185, 145, 105, 95, 165, 215, 225, 205, 195],
                    borderColor: '#F44336',
                    backgroundColor: 'rgba(244, 67, 54, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'Total College',
                    data: [1385, 1315, 1406, 1225, 945, 665, 595, 1085, 1455, 1525, 1385, 1315],
                    borderColor: '#008C45',
                    backgroundColor: 'rgba(0, 140, 69, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Monthly Borrowing Trends 2023 - College'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Books Borrowed'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });

    // Initialize charts for utilization report
    const gradeTrendReportCtx = document.getElementById('gradeTrendReportChart').getContext('2d');
    const gradeTrendReportChart = new Chart(gradeTrendReportCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Grade School',
                    data: [383, 346, 370, 322, 240, 140, 117, 208, 407, 430, 387, 352],
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'High School',
                    data: [900, 840, 918, 780, 567, 357, 323, 510, 960, 1002, 930, 870],
                    borderColor: '#2196F3',
                    backgroundColor: 'rgba(33, 150, 243, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Monthly Borrowing Trends 2023 - Grade School & High School'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Books Borrowed'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });

    const collegeTrendReportCtx = document.getElementById('collegeTrendReportChart').getContext('2d');
    const collegeTrendReportChart = new Chart(collegeTrendReportCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'BS Information Technology',
                    data: [245, 235, 248, 215, 165, 125, 115, 185, 255, 265, 245, 235],
                    borderColor: '#FF9800',
                    backgroundColor: 'rgba(255, 152, 0, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'BS Computer Science',
                    data: [225, 215, 228, 195, 155, 115, 105, 175, 235, 245, 225, 215],
                    borderColor: '#9C27B0',
                    backgroundColor: 'rgba(156, 39, 176, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'BS Business Administration',
                    data: [205, 195, 208, 185, 145, 105, 95, 165, 215, 225, 205, 195],
                    borderColor: '#F44336',
                    backgroundColor: 'rgba(244, 67, 54, 0.1)',
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'Total College',
                    data: [1385, 1315, 1406, 1225, 945, 665, 595, 1085, 1455, 1525, 1385, 1315],
                    borderColor: '#008C45',
                    backgroundColor: 'rgba(0, 140, 69, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Monthly Borrowing Trends 2023 - College'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Books Borrowed'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });

    // Report filtering functionality
    document.getElementById('generate-report').addEventListener('click', function() {
        const year = document.getElementById('report-year').value;
        const semester = document.getElementById('report-type').value;

        alert(`Report generated for ${year}, Filter: ${semester}. This would filter data in a real application.`);
    });



    // Export to CSV function
    document.getElementById('export-csv').addEventListener('click', function() {
        // Get the selected year and report type
        const year = document.getElementById('report-year').value;
        const reportType = document.getElementById('report-type').value;

        // Create CSV content for grade school table
        let csvContent = "data:text/csv;charset=utf-8,";

        // Add header
        csvContent += `Library Utilization Report - ${year}\r\n`;
        csvContent += `Report Type: ${document.getElementById('report-type').options[document.getElementById('report-type').selectedIndex].text}\r\n`;
        csvContent += `Generated on: ${new Date().toLocaleDateString()}\r\n\r\n`;

        // Add grade school table
        csvContent += "Grade School & High School Utilization\r\n";

        const gradeTable = document.getElementById('grade-school-table');
        const rows = gradeTable.querySelectorAll('tr');

        for (let i = 0; i < rows.length; i++) {
            const row = [], cols = rows[i].querySelectorAll('td, th');

            for (let j = 0; j < cols.length; j++) {
                // Handle rowspan and colspan
                let cellValue = cols[j].innerText;

                // Replace any commas to avoid CSV issues
                cellValue = cellValue.replace(/,/g, ';');

                row.push(`"${cellValue}"`);
            }
            csvContent += row.join(',') + '\r\n';
        }

        csvContent += '\r\n';

        // Add college table
        csvContent += "College Utilization\r\n";

        const collegeTable = document.getElementById('college-table');
        const collegeRows = collegeTable.querySelectorAll('tr');

        for (let i = 0; i < collegeRows.length; i++) {
            const row = [], cols = collegeRows[i].querySelectorAll('td, th');

            for (let j = 0; j < cols.length; j++) {
                let cellValue = cols[j].innerText;
                cellValue = cellValue.replace(/,/g, ';');
                row.push(`"${cellValue}"`);
            }
            csvContent += row.join(',') + '\r\n';
        }

        // Create download link
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `Library_Utilization_Report_${year}.csv`);
        document.body.appendChild(link);

        // Trigger download
        link.click();
        document.body.removeChild(link);

        showNotification('CSV exported successfully!');
    });


    // Export functionality (simulated)
    document.getElementById('export-pdf').addEventListener('click', function() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Add title
        doc.setFontSize(20);
        doc.text('Library Utilization Report', 14, 15);

        // Add date
        doc.setFontSize(12);
        doc.text(`Generated on: ${new Date().toLocaleDateString()}`, 14, 22);

        // Add grade school table
        doc.autoTable({
            html: '#grade-school-table',
            startY: 30,
            theme: 'grid',
            headStyles: {
                fillColor: [41, 128, 185],
                textColor: 255
            },
            alternateRowStyles: {
                fillColor: [240, 240, 240]
            }
        });

        // Add college table on a new page if there's not enough space
        const finalY = doc.lastAutoTable.finalY;
        if (finalY > 180) {
            doc.addPage();
        }

        doc.autoTable({
            html: '#college-table',
            startY: finalY + 20,
            theme: 'grid',
            headStyles: {
                fillColor: [41, 128, 185],
                textColor: 255
            },
            alternateRowStyles: {
                fillColor: [240, 240, 240]
            }
        });

        // Save the PDF
        doc.save('Library_Utilization_Report.pdf');
        showNotification('PDF exported successfully!');
    });

    // Toggle Reports and Graphs functionality
    const toggleReportsBtn = document.getElementById('toggle-reports-btn');
    const toggleGraphsBtn = document.getElementById('toggle-graphs-btn');
    const reportsSection = document.querySelector('.reports-section');
    const graphsSection = document.querySelector('.graphs-section');

    toggleReportsBtn.addEventListener('click', function() {
        if (reportsSection.style.display === 'none') {
            reportsSection.style.display = 'block';
            toggleReportsBtn.innerHTML = '<i class="fas fa-table"></i> Hide Reports';
        } else {
            reportsSection.style.display = 'none';
            toggleReportsBtn.innerHTML = '<i class="fas fa-table"></i> Show Reports';
        }
    });

    toggleGraphsBtn.addEventListener('click', function() {
        if (graphsSection.style.display === 'none') {
            graphsSection.style.display = 'block';
            toggleGraphsBtn.innerHTML = '<i class="fas fa-chart-bar"></i> Hide Graphs';
        } else {
            graphsSection.style.display = 'none';
            toggleGraphsBtn.innerHTML = '<i class="fas fa-chart-bar"></i> Show Graphs';
        }
    });



    // Initialize view toggle visibility
    viewToggle.style.display = 'block'; // Show for dashboard (default active)
    </script>
</body>
</html>

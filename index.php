<?php
$userName = "ICT Officer";
$userRole = "ICT Administrator";
$currentPage = "dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PCK | Asset Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/sidebar.php'; ?>


<main class="main-content">

    <!-- TOP NAVIGATION -->

    <header class="topbar">

        <div>
            <h5 class="mb-1">Dashboard</h5>
            <small class="text-muted">Asset Management Overview</small>
        </div>

        <div class="topbar-right">

            <button class="notification-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </button>

            <div class="user-profile">
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <div>
                    <strong><?php echo htmlspecialchars($userName); ?></strong>
                    <small><?php echo htmlspecialchars($userRole); ?></small>
                </div>
            </div>

        </div>

    </header>


    <!-- DASHBOARD BODY -->

    <section class="dashboard-body">

        <div class="welcome-section">
            <div>
                <h4>Welcome back, <?php echo htmlspecialchars($userName); ?>!</h4>
                <p>Here is what's happening with PCK assets today.</p>
            </div>

            <button class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Register New Asset
            </button>
        </div>


        <!-- SUMMARY CARDS -->

        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <div class="card-icon green">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <p>Total Assets</p>
                    <h3>1,250</h3>
                    <small>All registered assets</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <div class="card-icon blue">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <p>Assigned Assets</p>
                    <h3>980</h3>
                    <small>Assets issued to staff</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <div class="card-icon orange">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <p>Available Assets</p>
                    <h3>200</h3>
                    <small>Awaiting allocation</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <div class="card-icon red">
                        <i class="bi bi-tools"></i>
                    </div>
                    <p>Under Maintenance</p>
                    <h3>70</h3>
                    <small>Currently being serviced</small>
                </div>
            </div>

        </div>


        <!-- QUICK ACTIONS -->

        <div class="section-heading">
            <h5>Quick Actions</h5>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-3 col-6">
                <button class="quick-action">
                    <i class="bi bi-plus-circle"></i>
                    <span>Register Asset</span>
                </button>
            </div>

            <div class="col-md-3 col-6">
                <button class="quick-action">
                    <i class="bi bi-person-plus"></i>
                    <span>Assign Asset</span>
                </button>
            </div>

            <div class="col-md-3 col-6">
                <button class="quick-action">
                    <i class="bi bi-wrench-adjustable"></i>
                    <span>Record Maintenance</span>
                </button>
            </div>

            <div class="col-md-3 col-6">
                <button class="quick-action">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Generate Report</span>
                </button>
            </div>

        </div>


        <!-- CHARTS -->

        <div class="row g-3 mb-4">

            <div class="col-lg-7">
                <div class="content-card">
                    <h5>Asset Acquisition Overview</h5>
                    <p class="text-muted small">Illustrative acquisition values by year</p>
                    <canvas id="acquisitionChart"></canvas>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="content-card">
                    <h5>Asset Distribution</h5>
                    <p class="text-muted small">Assets by allocation status</p>
                    <canvas id="distributionChart"></canvas>
                </div>
            </div>

        </div>


        <!-- FINANCIAL SUMMARY AND NOTIFICATIONS -->

        <div class="row g-3 mb-4">

            <div class="col-lg-6">
                <div class="content-card">
                    <h5>Asset Financial Summary</h5>

                    <div class="financial-row">
                        <span>Total Acquisition Value</span>
                        <strong>KSh 25,000,000</strong>
                    </div>

                    <div class="financial-row">
                        <span>Accumulated Depreciation</span>
                        <strong>KSh 5,000,000</strong>
                    </div>

                    <hr>

                    <div class="financial-row net-value">
                        <span>Net Book Value</span>
                        <strong>KSh 20,000,000</strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="content-card">
                    <h5>Notifications & Alerts</h5>

                    <div class="alert-item warning">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            <strong>Maintenance Reminder</strong>
                            <small>Scheduled servicing requires attention.</small>
                        </div>
                    </div>

                    <div class="alert-item info">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <strong>Pending Approval</strong>
                            <small>An asset transaction requires review.</small>
                        </div>
                    </div>

                    <div class="alert-item success">
                        <i class="bi bi-check-circle"></i>
                        <div>
                            <strong>Asset Records</strong>
                            <small>Latest asset records updated.</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>


        <!-- RECENT ACTIVITY -->

        <div class="content-card">

            <div class="section-heading">
                <h5>Recent Activities</h5>
                <a href="#">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Asset</th>
                            <th>Officer</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Asset Registered</td>
                            <td>Laptop</td>
                            <td>ICT Officer</td>
                            <td>26 Nov 2026</td>
                            <td><span class="status-badge completed">Completed</span></td>
                        </tr>

                        <tr>
                            <td>Asset Allocation</td>
                            <td>Desktop Computer</td>
                            <td>Procurement</td>
                            <td>25 Nov 2026</td>
                            <td><span class="status-badge completed">Completed</span></td>
                        </tr>

                        <tr>
                            <td>Maintenance Request</td>
                            <td>Printer</td>
                            <td>ICT Officer</td>
                            <td>24 Nov 2026</td>
                            <td><span class="status-badge pending">Pending</span></td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <footer class="footer">
            Physiotherapy Council of Kenya © 2026
            <span>Asset Management System</span>
        </footer>

    </section>

</main>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Custom JavaScript -->
<script src="assets/js/dashboard.js"></script>

</body>
</html>

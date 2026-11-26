<?php require_once __DIR__ . "/includes/auth_guard.php"; ?>
<?php
include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container mt-4">

    <h2 class="mb-4">Dashboard</h2>

    <div class="row">

        <div class="col-md-3">

            <div class="card text-bg-primary mb-3 shadow">

                <div class="card-body">

                    <h5>Total Students</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-bg-success mb-3 shadow">

                <div class="card-body">

                    <h5>Total Courses</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-bg-warning mb-3 shadow">

                <div class="card-body">

                    <h5>Male Students</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-bg-danger mb-3 shadow">

                <div class="card-body">

                    <h5>Female Students</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow mt-3">

        <div class="card-header">

            <h4>Welcome</h4>

        </div>

        <div class="card-body">

            <p>Welcome to Student Management System.</p>

            <p>Use the navigation bar to manage students.</p>

        </div>

    </div>

</div>

<?php
include("includes/footer.php");
?>
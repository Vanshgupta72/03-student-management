<?php require_once __DIR__ . "/../includes/auth_guard.php"; ?>
<?php
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h3>Add Student</h3>

        </div>

        <div class="card-body">

            <form action="" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Course</label>
                        <input type="text" class="form-control" name="course">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Year</label>
                        <select class="form-control" name="year">
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Gender</label>
                        <select class="form-control" name="gender">
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Add Student
                </button>

            </form>

        </div>

    </div>

</div>

<?php
include("../includes/footer.php");
?>
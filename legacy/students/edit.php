<?php require_once __DIR__ . "/../includes/auth_guard.php"; ?>
<?php
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h3>Edit Student</h3>

        </div>

        <div class="card-body">

            <form>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" value="Rahul Sharma">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" value="rahul@gmail.com">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" class="form-control" value="9876543210">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Course</label>
                        <input type="text" class="form-control" value="BCA">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Year</label>

                        <select class="form-control">

                            <option selected>2nd Year</option>
                            <option>1st Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Gender</label>

                        <select class="form-control">

                            <option selected>Male</option>
                            <option>Female</option>

                        </select>

                    </div>

                    <div class="col-md-12 mb-3">

                        <label>Address</label>

                        <textarea class="form-control" rows="3">Raipur</textarea>

                    </div>

                </div>

                <button class="btn btn-warning">

                    Update Student

                </button>

            </form>

        </div>

    </div>

</div>

<?php
include("../includes/footer.php");
?>
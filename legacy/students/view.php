<?php require_once __DIR__ . "/../includes/auth_guard.php"; ?>
<?php
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2>Student List</h2>

        <a href="add.php" class="btn btn-success">
            + Add Student
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Gender</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td colspan="8" class="text-center">
                            No Students Found
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include("../includes/footer.php");
?>
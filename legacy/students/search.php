<?php require_once __DIR__ . "/../includes/auth_guard.php"; ?>
<?php
include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-info text-white">

            <h3>Search Student</h3>

        </div>

        <div class="card-body">

            <form class="row g-3">

                <div class="col-md-10">

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Enter Name, Email or Course">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-info w-100">

                        Search

                    </button>

                </div>

            </form>

            <hr>

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td colspan="5" class="text-center">

                            Search Result Will Appear Here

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
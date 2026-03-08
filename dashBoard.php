<?php
session_start();

if (!isset($_SESSION['firstname'])) {
  header("Location: loginPage.php");
  exit();
}

require('../activity1/database/db.php');

// Handle Add Record
if (isset($_POST['submit'])) {
  $firstname = $_POST['firstname'];
  $lastname  = $_POST['lastname'];
  $email     = $_POST['email'];
  $role      = $_POST['role'];
  $status    = $_POST['status'];

  // Check if email already exists
  $emailCheck = "SELECT * FROM yahoodb WHERE email='$email'";
  $result1    = mysqli_query($conn, $emailCheck);

  if ($result1->num_rows > 0) {
    $_SESSION['error'] = "Email already exists.";
  } else {
    $sql = "INSERT INTO yahoodb (firstname, lastname, email, role, status) VALUES ('$firstname', '$lastname', '$email', '$role', '$status')";
    if (mysqli_query($conn, $sql)) {
      $_SESSION['success'] = "Record added successfully!";
    } else {
      $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
  }

  header("Location: dashBoard.php");
  exit();
}

// Fetch all records
$sql    = "SELECT * FROM yahoodb";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: system-ui, -apple-system, sans-serif;
    }

    .sidebar {
      background-color: #212529;
      min-height: 100vh;
      color: white;
      padding-top: 1.5rem;
    }

    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      padding: 0.75rem 1.5rem;
      display: block;
      font-weight: 500;
      transition: all 0.2s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #343a40;
      color: white;
      border-left: 3px solid #0d6efd;
    }

    .main-content {
      padding: 2rem;
    }

    .table-responsive {
      border-radius: 0.5rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
  </style>
</head>

<body>
  <div class="container-fluid p-0">
    <div class="row g-0">
      <!-- Sidebar -->
      <nav class="col-md-2 d-none d-md-block sidebar">
        <h4 class="text-center mb-4 text-white">Admin Panel</h4>
        <a href="dashboard.php" class="active"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="profilePage.php"><i class="fas fa-user me-2"></i> Profile</a>
      </nav>

      <!-- Main Content -->
      <main class="col-md-10 ms-sm-auto main-content">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
          <h2 class="fw-bold mb-0">Welcome, <?php echo $_SESSION['firstname']; ?>!</h2>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addRecordModal">
              <i class="fas fa-plus me-1"></i> Add New Record
            </button>
            <a href="../activity1/logout.php" class="btn btn-danger shadow-sm">
              <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
          </div>
        </div>

        <!-- Table -->
        <div class="table-responsive bg-white p-3">
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['firstname']; ?></td>
                  <td><?php echo $row['lastname']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['role']; ?></td>
                  <td><?php echo $row['status']; ?></td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal">
                      <i class="fas fa-trash-alt"></i> Delete
                    </button>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>


  <div class="modal fade" id="addRecordModal" tabindex="-1" aria-labelledby="addRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="dashBoard.php">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="addRecordModalLabel">Add New Record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-medium">First Name</label>
              <input type="text" name="firstname" class="form-control" placeholder="Enter first name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Last Name</label>
              <input type="text" name="lastname" class="form-control" placeholder="Enter last name" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Email</label>
              <!-- FIX: added name="email" -->
              <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Role</label>
              <select name="role" class="form-select" required>
                <option value="">Select Role...</option>
                <option value="User">User</option>
                <option value="Editor">Editor</option>
                <option value="Admin">Admin</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Status</label>
              <select name="status" class="form-select" required>
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Record Modal -->
  <div class="modal fade" id="editRecordModal" tabindex="-1" aria-labelledby="editRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="dashBoard.php">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="editRecordModalLabel">Edit Record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-medium">First Name</label>
              <input type="text" name="firstname" class="form-control" value="Juan">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Last Name</label>
              <input type="text" name="lastname" class="form-control" value="Dela Cruz">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Email</label>
              <input type="email" name="email" class="form-control" value="name@example.com">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Role</label>
              <select name="role" class="form-select">
                <option value="User">User</option>
                <option value="Editor">Editor</option>
                <option value="Admin" selected>Admin</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Status</label>
              <select name="status" class="form-select">
                <option value="Active" selected>Active</option>
                <option value="Pending">Pending</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Record Modal -->
  <div class="modal fade" id="deleteRecordModal" tabindex="-1" aria-labelledby="deleteRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-danger">
        <div class="modal-header text-bg-danger">
          <h5 class="modal-title fw-bold" id="deleteRecordModalLabel">
            <i class="fas fa-exclamation-triangle me-2"></i> Confirm Delete
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center p-4">
          <i class="fas fa-trash-alt text-danger mb-3" style="font-size: 3rem;"></i>
          <h5 class="fw-bold">Are you sure?</h5>
          <p class="text-muted mb-0">Do you really want to delete this record? This action cannot be undone.</p>
        </div>
        <div class="modal-footer bg-light justify-content-center">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger px-4">Confirm Delete</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Success Toast -->
  <?php if (isset($_SESSION['success'])) { ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
      <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
          <div class="toast-body"><?php echo $_SESSION['success']; ?></div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    </div>
  <?php unset($_SESSION['success']);
  } ?>

  <!-- Error Toast -->
  <?php if (isset($_SESSION['error'])) { ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
      <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert">
        <div class="d-flex">
          <div class="toast-body"><?php echo $_SESSION['error']; ?></div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    </div>
  <?php unset($_SESSION['error']);
  } ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var toastEl = document.getElementById('successToast');
        var toastError = document.getElementById('errorToast');

        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
        
        if (toastError) {
            var toast = new bootstrap.Toast(toastError);
            toast.show();
        }
    });

    setTimeout(() => {
        document.querySelector('.toast')?.classList.remove('show');
    }, 2000);
</script>
</body>

</html>
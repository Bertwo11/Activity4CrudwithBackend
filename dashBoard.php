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
          <h2 class="fw-bold mb-0">Dashboard</h2>
          <!-- Add New Record Button -->
          <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addRecordModal">
            <i class="fas fa-plus me-1"></i> Add New Record
          </button>
        </div>

        <!-- Table Display (Read) -->
        <div class="table-responsive bg-white p-3">
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Dummy Record 1 -->
              <tr>
                <td>1</td>
                <td class="fw-medium">Roberto Blanco</td>
                <td>robertoquibanblanco17@gmail.com</td>
                <td>Admin</td>
                <td><span class="badge bg-success rounded-pill">Active</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal"><i class="fas fa-edit"></i> Edit</button>
                  <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="fas fa-trash"></i> Delete</button>
                </td>
              </tr>
              <!-- Dummy Record 2 -->
              <tr>
                <td>2</td>
                <td class="fw-medium">Mara Laurito</td>
                <td>maralaurito@gmail.com</td>
                <td>User</td>
                <td><span class="badge bg-warning text-dark rounded-pill">Pending</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal"><i class="fas fa-edit"></i> Edit</button>
                  <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="fas fa-trash"></i> Delete</button>
                </td>
              </tr>
              <!-- Dummy Record 3 -->
              <tr>
                <td>3</td>
                <td class="fw-medium">Michael Capanayan</td>
                <td>michaelcapanayan@gmail.com</td>
                <td>Editor</td>
                <td><span class="badge bg-success rounded-pill">Active</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal"><i class="fas fa-edit"></i> Edit</button>
                  <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="fas fa-trash"></i> Delete</button>
                </td>
              </tr>
              <!-- Dummy Record 4 -->
              <tr>
                <td>4</td>
                <td class="fw-medium">Gerald Apuntar</td>
                <td>geraldapuntar@gmail.com</td>
                <td>User</td>
                <td><span class="badge bg-secondary rounded-pill">Inactive</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal"><i class="fas fa-edit"></i> Edit</button>
                  <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="fas fa-trash"></i> Delete</button>
                </td>
              </tr>
              <!-- Dummy Record 5 -->
              <tr>
                <td>5</td>
                <td class="fw-medium">Jahziel Hawan</td>
                <td>jahzielhawan@gmail.com</td>
                <td>User</td>
                <td><span class="badge bg-success rounded-pill">Active</span></td>
                <td class="text-center">
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editRecordModal"><i class="fas fa-edit"></i> Edit</button>
                  <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="fas fa-trash"></i> Delete</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <!-- Add Record Modal (Insert) -->
  <div class="modal fade" id="addRecordModal" tabindex="-1" aria-labelledby="addRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="addRecordModalLabel">Add New Record</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label class="form-label fw-medium">Full Name</label>
              <input type="text" class="form-control" placeholder="Enter full name">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Email</label>
              <input type="email" class="form-control" placeholder="Enter email">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Role</label>
              <select class="form-select">
                <option value="">Select Role...</option>
                <option value="User">User</option>
                <option value="Editor">Editor</option>
                <option value="Admin">Admin</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Status</label>
              <select class="form-select">
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary">Submit</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Record Modal (Update) -->
  <div class="modal fade" id="editRecordModal" tabindex="-1" aria-labelledby="editRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="editRecordModalLabel">Edit Record</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label class="form-label fw-medium">Full Name</label>
              <input type="text" class="form-control" value="Juan Dela Cruz">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Email</label>
              <input type="email" class="form-control" value="name@example.com">
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Role</label>
              <select class="form-select">
                <option value="User">User</option>
                <option value="Editor">Editor</option>
                <option value="Admin" selected>Admin</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-medium">Status</label>
              <select class="form-select">
                <option value="Active" selected>Active</option>
                <option value="Pending">Pending</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Delete Record Modal (Delete) -->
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
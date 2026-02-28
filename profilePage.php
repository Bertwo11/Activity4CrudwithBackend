<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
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

        .profile-img-wrapper {
            width: 160px;
            height: 160px;
            margin: 0 auto;
            position: relative;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            background-color: #fff;
        }

        .change-photo-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            transition: transform 0.2s;
        }

        .change-photo-btn:hover {
            transform: scale(1.1);
        }

        .card {
            border: none;
            border-radius: 0.75rem;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <h4 class="text-center mb-4 text-white">Admin Panel</h4>
                <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                <a href="profile.php" class="active"><i class="fas fa-user me-2"></i> Profile</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
                    <h2 class="fw-bold mb-0">User Profile</h2>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <div class="card shadow-sm">
                            <div class="card-body p-5">

                                <!-- Profile Picture Section -->
                                <div class="text-center mb-5">
                                    <div class="profile-img-wrapper mb-3">
                                        <!-- Use a placeholder image or a default avatar -->
                                        <img src="https://ui-avatars.com/api/?name=Roberto+Blanco&background=0D8ABC&color=fff&size=160" alt="Profile Picture" class="profile-img" id="profileImagePreview">

                                        <label for="profilePhotoInput" class="btn btn-primary change-photo-btn shadow" title="Change Photo">
                                            <i class="fas fa-camera"></i>
                                        </label>
                                        <input type="file" id="profilePhotoInput" class="d-none" accept="image/png, image/jpeg, image/jpg">
                                    </div>
                                    <h3 class="fw-bold mb-1">Roberto Blanco</h3>
                                    <p class="text-muted mb-0"><i class="fas fa-shield-alt me-1 text-primary"></i> Administrator</p>
                                </div>

                                <hr class="mb-4 text-muted">

                                <!-- User Information Form -->
                                <form>
                                    <h5 class="fw-bold mb-4">Personal Information</h5>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Full Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                                <input type="text" class="form-control" value="Roberto Blanco">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                                <input type="email" class="form-control" value="roberto@example.com">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Phone Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                                <input type="tel" class="form-control" value="+63 0949 596 4014">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-muted small text-uppercase">Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                                <input type="text" class="form-control" value="123 Main Street, Cityville, Countryland">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-5">
                                        <label class="form-label fw-medium text-muted small text-uppercase">Short Bio</label>
                                        <textarea class="form-control" rows="4" placeholder="Tell us a little bit about yourself...">Experienced administrator with a passion for building efficient web applications and managing digital teams. I enjoy optimizing workflows and creating intuitive user experiences.</textarea>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-light px-4">Cancel</button>
                                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // script para magbago yung profile picture preview
        document.getElementById('profilePhotoInput').addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                const file = event.target.files[0];

                // tapos ito kung meron bang file at kung image ba yun
                if (!file.type.match('image.*')) {
                    alert('Please select an image file (PNG, JPG, JPEG)');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImagePreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
<?php include './header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle bg-white"
                        src="./src/images/profile_picture/default.png" alt="User profile picture">
                </div>
                <h3 class="profile-username text-center">Ilhomjonov Iqbolshoh</h3>
                <p class="text-muted text-center">Administrator</p>
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Username</b> <span>admin</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Email</b> <span>admin@example.com</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Role</b> <span class="badge bg-primary">Admin</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit mr-1"></i> Edit profile</h3>
            </div>
            <!-- Demo form: connect it to your own backend to save the changes. -->
            <form onsubmit="event.preventDefault(); Swal.fire({icon: 'info', title: 'Demo form', text: 'Connect this form to your backend to save profile changes.'});">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full name</label>
                        <input type="text" class="form-control" id="fullName" value="Ilhomjonov Iqbolshoh">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="admin@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New password</label>
                        <input type="password" class="form-control" id="password" placeholder="Leave empty to keep the current one" autocomplete="new-password">
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include './footer.php'; ?>

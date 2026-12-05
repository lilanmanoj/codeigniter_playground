<div class="row justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h4>Edit User</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('users/update/' . $user->user_id) ?>" id='user_form' method="POST">

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="name_with_initials">Name with Initials<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"
                                        name="name_with_initials" id="name_with_initials" 
                                        value="<?= ($user->name_with_initials) ?? '' ?>" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="firstname">First Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"
                                        name="firstname" id="firstname" 
                                        value="<?= ($user->firstname) ?? '' ?>" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="lastname">Last Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"
                                        name="lastname" id="lastname" 
                                        value="<?= ($user->lastname) ?? '' ?>" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="email">Email address<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"
                                        name="email" id="email" 
                                        value="<?= ($user->email) ?? '' ?>" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="email">Username<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"
                                        name="username" id="username" 
                                        value="<?= ($user->username) ?? '' ?>" disabled>

                                </div>

                            </div>

                        </div>

                    </div>

                    <input type="submit" name="submit" id="submit" class="btn btn-success" value="Update" />

                </form>
            </div>

        </div>
    </div>
</div>

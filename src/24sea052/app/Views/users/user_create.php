<div class="row justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h4>Add User</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('users/store') ?>" id='user_form' method="POST">

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="name_with_initials">Name with Initials<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="name_with_initials" id="name_with_initials" value="" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="firstname">First Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="firstname" id="firstname" value="" required>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="lastname">Last Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="lastname" id="lastname" value="">

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="email">Email address<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="email" id="email" value="">

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="email">Username<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="username" id="username" value="" required>
                                    <span id="username_error" class="text-danger"></span>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="password">Password<span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control" name="password" id="password" value="">
                                    <span id="password_error" class="text-danger"></span>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label for="confirm_password">Confirm Password<span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" value="">
                                    <span id="confirm_password_error" class="text-danger"></span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <input type="hidden" name="hidden_id" id="hidden_id" />
                    <input type="hidden" name="action" id="action" value="Add" />
                    <input type="submit" name="submit" id="submit" class="btn btn-success" value="Add" />

                </form>
            </div>

        </div>
    </div>
</div>





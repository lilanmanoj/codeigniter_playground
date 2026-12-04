
<span id="message"></span>
<div class="container">

    <div class="row">

        <div class="col-6 offset-md-3 mt-5 pt-3 bg-white">

            <div class="card card-widget widget-user">

                <div class="card-header bg-info" >

                    <div class="widget-user-header bg-info">
                        <h3 class="widget-user-username"><?= $user['name_with_initials']?></h3>
                        <h5 class="widget-user-desc">Member</h5>
                    </div>

                    <div class="widget-user-image mt-3">
                            <img src="assets/avatar-icon.png" class="img-circle elevation-2" height="160" width="160" alt="User Image">
                    </div>

                </div>

                <div class="card-body justify-content-center">

                    <div class="row">
                        <label class="col-3 col-form-label">First Name: </label>
                        <div class="col-3">
                            <input type="text" readonly class="form-control-plaintext" value="<?= $user['firstname']?>">
                        </div>
                    </div>

                    <div class="row">
                        <label class="col-3 col-form-label">Last Name: </label>
                        <div class="col-3">
                            <input type="text" readonly class="form-control-plaintext" value="<?= $user['lastname']?>">
                        </div>
                    </div>

                    <div class="row">
                        <label class="col-3 col-form-label">Email: </label>
                        <div class="col-6">
                            <input type="text" readonly class="form-control-plaintext" value="<?= $user['email']?>">
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>


</style>




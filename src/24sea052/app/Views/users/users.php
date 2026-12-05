<div class="card">

    <div class="card-header">

        <div class="row">

            <div class="col-9" style="text-align: right; vertical-align: middle;">

                <h3 class="card-title"><b>Users</b></h3>

            </div>

            <div class="col-3" style="text-align: right; vertical-align: middle;">

            </div>

        </div>

    </div>

    <div class="card-body" id="body_table">

        <div>

            <table id="table" class="display" style="width:100%; text-align:center;">
                <thead>
                <tr>
                    <th style="text-align:center;">ID</th>
                    <th style="text-align:left;">Edit</th>
                    <th style="text-align:left;">Delete</th>
                    <th style="text-align:center;">Name with Initials</th>
                    <th style="text-align:center;">First Name</th>
                    <th style="text-align:center;">Last Name</th>
                    <th style="text-align:center;">Email</th>
                    <th style="text-align:center;">Username</th>
                </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr>
                            <td style="text-align:center;"><?= $user->user_id ?></td>
                            <th style="text-align:left;">
                                <a href="<?= base_url('users/edit_user/' . $user->user_id) ?>"
                                    class="btn btn-sm btn-primary">
                                    <span class="fas fa-edit"></span> Edit
                                </a>
                            </th>
                            <th style="text-align:left;">
                                <a href="<?= base_url('users/delete_user/' . $user->user_id) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                    <span class="fas fa-trash"></span> Delete
                                </a>
                            </th>
                            <td style="text-align:center;"><?= $user->name_with_initials ?></td>
                            <td style="text-align:center;"><?= $user->firstname ?></td>
                            <td style="text-align:center;"><?= $user->lastname ?></td>
                            <td style="text-align:center;"><?= $user->email ?></td>
                            <td style="text-align:center;"><?= $user->username ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <th style="text-align:center;">ID</th>
                    <th style="text-align:left;">Edit</th>
                    <th style="text-align:left;">Delete</th>
                    <th style="text-align:center;">Name with Initials</th>
                    <th style="text-align:center;">First Name</th>
                    <th style="text-align:center;">Last Name</th>
                    <th style="text-align:center;">Email</th>
                    <th style="text-align:center;">Username</th>
                </tr>
                </tfoot>
            </table>

        </div>

    </div>

</div>

<script>
    $('#table').DataTable();
</script>
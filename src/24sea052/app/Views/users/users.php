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
                    <th style="text-align:center;">Name with Initials</th>
                    <th style="text-align:center;">First Name</th>
                    <th style="text-align:center;">Last Name</th>
                    <th style="text-align:center;">Email</th>
                    <th style="text-align:center;">Username</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
                <tfoot>
                <tr>
                    <th style="text-align:center;">ID</th>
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
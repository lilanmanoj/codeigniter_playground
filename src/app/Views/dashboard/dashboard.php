<?php

if(!empty(session()->has('logged_in'))){ ?>
    <div class="alert alert-info">
        Hello! Welcome to EA 3140 course. You are logged in as <?= session()->get('logged_firstname')." ".session()->get('logged_lastname')?>.
    </div>
<?php }else{ ?>
    <div class="alert alert-info">
        Hello! Welcome to EA 3140 course. You are logged in as a guest
    </div>
<?php } ?>

<?php echo getUserName(13); ?>

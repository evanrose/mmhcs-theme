<form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post"><input type="hidden" name="action" value="my_simple_form">
    <input type="hidden" name="redirect" value="<?php echo $args['redirect']; ?>">
    <input type="hidden" name="page" value="<?php echo $args['page']; ?>">
    <?php wp_nonce_field(); ?>
    <div class="row">
        <div class="col">
            <label for="inputEmail4" class="form-label">First Name</label>
            <input id="firstName" type="text" class="form-control" name="firstName">
        </div>
        <div class="col">
            <label for="lastName" class="form-label">Last Name</label>
            <input id="lastName" type="text" class="form-control" name="lastName">
        </div>
    </div>
    <div class="row">
        <div class="col">
        <label for="inputEmail4" class="form-label">Email</label>
        <input type="email" class="form-control" id="inputEmail4" name="email">
        </div>
    </div>
    <div class="row">
        <div class="col">
            <label for="phoneNumber" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" class="form-control"></textarea>
        </div>
    </div>
    <div class="row">
        <div class="col">
        <button class="btn btn-yellow" type="submit">Submit Form</button>
        </div>
    </div>
</form>
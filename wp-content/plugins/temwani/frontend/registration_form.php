<?php

// registration form fields
function pippin_registration_form_fields() {

    ob_start(); ?>
    <h3 class="pippin_header"><?php _e('Register New Account'); ?></h3>

    <?php
    // show any error messages after form submission
    pippin_show_error_messages(); ?>

    <form id="pippin_registration_form" class="pippin_form" action="" method="POST">
        <fieldset>
            <p>
                <label for="pippin_user_Login"><?php _e('Login'); ?></label>
                <input name="pippin_user_login" id="pippin_user_login" class="required" type="text"/>
            </p>
            <p>
                <label for="pippin_user_first"><?php _e('Name Company or Investor'); ?></label>
                <input name="pippin_user_first" id="pippin_user_first" type="text"/>
            </p>
            <p>
                <label for="pippin_user_email"><?php _e('Email'); ?></label>
                <input name="pippin_user_email" id="pippin_user_email" class="required" type="email"/>
            </p>
            <p>
                <label for="pippin_user_phone"><?php _e('Phone (format: xxxx-xxx-xxxx):'); ?></label>
                <input type="text" name="pippin_user_phone" id="pippin_user_phone" class="required" pattern="^\d{4}-\d{3}-\d{4}$" />
            </p>
            <p>
                <label for="password"><?php _e('Password'); ?></label>
                <input name="pippin_user_pass" id="password" class="required" type="password"/>
            </p>
            <p>
                <label for="password_again"><?php _e('Password Again'); ?></label>
                <input name="pippin_user_pass_confirm" id="password_again" class="required" type="password"/>
            </p>
            <p>
                <label for="roles"><?php _e('Who you are?'); ?></label>
                <input type="hidden" name="status" value="Your profile is pending"/>
                <select name="user_roles" aria-required="true" id="roles" class="register-form-block required" type="text">
                    <option  id="roles" class="required" type="text">Investor</option>
                    <option  id="roles" class="required" type="text">Company</option>
                </select>
            </p>
            <p>
                <input name="user_checkbox" class="required" type="checkbox" />
                I accept the <a class="nav-link" href="<?php echo home_url(); ?>/terms-and-conditions/">Terms and conditions</a>
            </p>
            <p>
                <input type="hidden" name="pippin_register_nonce" value="<?php echo wp_create_nonce('pippin-register-nonce'); ?>"/>
                <input type="submit" value="<?php _e('Register Your Account'); ?>"/>
            </p>
        </fieldset>
    </form>

        <script>
            // select Role
            var select = document.querySelector('.register-form-block');
            var options = document.querySelectorAll('option')

            options[0].setAttribute("name", "user_roles")

            select.addEventListener("change", () => {
                for (var i = 0; i < options.length; i++) {
                    options[i].removeAttribute("name")
                }

                for (var i = 0; i < options.length; i++) {
                    if (select.value === options[i].value) {
                        options[i].setAttribute("name", "user_roles")
                    }
                }
            })

        </script>
    <?php
    return ob_get_clean();
}







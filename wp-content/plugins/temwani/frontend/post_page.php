<?php

add_shortcode( 'custom_post_page_fields', 'custom_post_page_fields' );
function custom_post_page_fields() {

    // create a post, depending on the user's role
    global $wp_roles;

    $current_user = wp_get_current_user();
    $roles = $current_user->roles;
    $role = array_shift($roles);
    //echo '<p>' . $role . '</p>';
    if ($role == 'investor'){
        ?>
        <div class="create_post">
            <div id="postbox">
                <form id="new_post" name="new_post" method="post" enctype="multipart/form-data">

                    <p><label for="title">Title</label><br />
                        <input type="text" id="title" value="" tabindex="1" size="20" name="title" required/>
                    </p>

                    <p>
                        <label for="content">Description</label><br />
                        <textarea id="content" tabindex="3" name="content" cols="50" rows="6" required></textarea>
                    </p>

                    <select class="categories" name="category_list">
                        <?php
                        //get list categories
                        $terms = get_terms(array(
                            'taxonomy' => 'categories_investor',
                            'hide_empty' => false,
                        ));
                        foreach ($terms as $term) {
                            $option = '<option value="'.$term->name.'">';
                            $option .= $term->name;
                            $option .= '</option>';
                            echo $option;
                        }
                        ?>
                    </select>

                    <p>
                        <label for="mit">Minimum Investment Threshold</label><br />
                        <input type="number" id="mit" value="" min="0.001" step="0.001" name="mit" required />$
                    </p>

                    <p>
                        <label for="po">PO</label><br />
                        <input type="number" id="po" value="" min="0.001" step="0.001" name="po" required />%
                    </p>

                    <p>
                        <label for="quotation">Quotation</label><br />
                        <input type="number" min="0.001" step="0.001" id="quotation" value=""  name="quotation" required />$
                    </p>


                    <p><label for="fileToUpload">Upload document:</label><br />
                        <input type="file" multiple name="fileToUpload[]" id="fileToUpload" required />
                    </p>


                    <?php wp_nonce_field( 'wps-frontend-post' ); ?>

                    <p align="right"><input type="submit" value="Add" tabindex="6" id="submit" name="submit" /></p>

                </form>
            </div>
        </div>
        <?php
        wpshout_save_post_investor_if_submitted();
    }
    elseif ($role == 'company'){
        ?>
        <div class="create_post">
            <div id="postbox">
                <form id="new_post" name="new_post" method="post" enctype="multipart/form-data">

                    <p><label for="title">Title</label><br />
                        <input type="text" id="title" value="" tabindex="1" size="20" name="title" required/>
                    </p>

                    <p>
                        <label for="content">Post Content</label><br />
                        <textarea id="content" tabindex="3" name="content" cols="50" rows="6" required></textarea>
                    </p>

                    <select class="categories" name="category_list">
                        <?php
                        //get list categories
                        $terms = get_terms(array(
                            'taxonomy' => 'categories_company',
                            'hide_empty' => false,
                        ));
                        foreach ($terms as $term) {
                            $option = '<option value="'.$term->name.'">';
                            $option .= $term->name;
                            $option .= '</option>';
                            echo $option;
                        }
                        ?>
                    </select>

                    <p>
                        <label for="mit">Minimum Investment Threshold</label><br />
                        <input type="number" id="mit" value="" min="0.001" step="0.001" name="mit" required />$
                    </p>

                    <p>
                        <label for="po">PO</label><br />
                        <input type="number" id="po" value="" min="0.001" step="0.001" name="po" required />%
                    </p>

                    <p>
                        <label for="quotation">Quotation</label><br />
                        <input type="number" min="0.001" step="0.001" id="quotation" value=""  name="quotation" required />$
                    </p>

                    <p><label for="fileToUpload">Upload document:</label><br />
                        <span class="type_file" style="display: block; margin: 15px 0;">You can upload files of the format: GIF, JPG, PNG, JPEG, PDF, DOC, DOCX, TXT</span>
                       <input type="file" multiple name="fileToUpload[]" id="fileToUpload" class="remove-file" required />
                        <button class='remove'>Remove file</button>
                    </p>


                    <?php wp_nonce_field( 'wps-frontend-post' ); ?>

                    <p align="right"><input type="submit" value="Add" tabindex="6" id="submit" name="submit" /></p>

                </form>
            </div>
        </div>
        <?php
        wpshout_save_post_if_submitted();
    }
    ?>
    <script type="text/javascript">

        // select categories
        let select = document.querySelector('.categories');
        let options = document.querySelectorAll('option')

        options[0].setAttribute("name", "category_list")

        select.addEventListener("change", () => {
            for (let i = 0; i < options.length; i++) {
                options[i].removeAttribute("name")
            }

            for (let i = 0; i < options.length; i++) {
                if (select.value === options[i].value) {
                    options[i].setAttribute("name", "category_list")
                }
            }
        })
        console.log(options);

        let file = document.querySelector('.remove-file'),
            removeBtn = document.querySelector('.remove');

        removeBtn.addEventListener('click', function () {
            file.value = '';
        }, false);

    </script>
<?php
}




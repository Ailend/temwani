<?php

add_shortcode( 'edit_post_page_fields', 'edit_post_page_fields' );

function edit_post_page_fields()
{

    if (!empty($_GET["id"])) {
        $userFormID = $_GET["id"];
        $the_post = get_post( $userFormID );
        $post_field_mit = get_field( "mit", $userFormID );
        $post_field_po = get_field( "po", $userFormID );
        $post_field_quotation = get_field( "quotation", $userFormID );
        $post_field_files = get_post_meta($userFormID, 'post_files', true);
        $post_type = get_post_type( $the_post );
        $taxonomies = get_object_taxonomies( $post_type);
        $tax_terms = get_the_terms ($userFormID, $taxonomies);

    ?>

    <!-- edit Post Form -->
    <div id="postbox">
        <form id="new_post" name="new_post" class="edit_post" method="post" enctype="multipart/form-data">
            <p>
                <label for="title">Title</label><br/>
                <input type="text" id="title" value="<?php echo get_the_title( $the_post ); ?>" name="title"/>
            </p>
            <p>
                <label for="content">Description</label><br/>
                <textarea id="content" tabindex="3" name="content"><?php echo get_post_field('post_content', $userFormID); ?></textarea>
            </p>
            <select class="categories" name="category_list" value="<?php echo $tax_terms[0]->name; ?>">
                <?php
                //get list categories
                $terms = get_terms(array(
                    'taxonomy' => $taxonomies,
                    'hide_empty' => false,
                ));

                foreach ($terms as $term) {
                    ?>
                    <option <?php if ($tax_terms[0]->name == $term->name) echo 'selected'?> value="<?php echo $term->name;?>"><?php echo $term->name;?></option>
                <?php
                    }
                ?>
            </select>
            <p>
                <label for="mit">Minimum Investment Threshold</label><br />
                <input type="number" id="mit" value="<?php echo $post_field_mit; ?>" min="0.001" step="0.001" name="mit" />$
            </p>
            <p>
                <label for="po">PO</label><br />
                <input type="number" id="po" value="<?php echo $post_field_po; ?>" min="0.001" step="0.001" name="po" />%
            </p>
            <p>
                <label for="quotation">Quotation</label><br />
                <input type="number" min="0.001" step="0.001" id="quotation" value="<?php echo $post_field_quotation; ?>"  name="quotation" />$
            </p>
            <span class="type_file" style="display: block; margin: 15px 0;">You can upload files of the format: GIF, JPG, PNG, JPEG, PDF, DOC, DOCX, TXT</span>
            <input type="file" multiple name="fileToUpload[]" id="fileToUpload" />
            <?php wp_nonce_field( 'wps-frontend-post' ); ?>

            <input type="submit" value="Save" tabindex="6" id="submit"  class="submit" name="submit" />
        </form>
        <div class="Files">
            <label for="fileToUpload">Upload document:</label><br />

            <?php
            $attachments = get_children(array(
                'post_type' => 'attachment',
                'posts_per_page' => -1,
                'post_parent' => $post_field_files,
                'exclude' => get_post_thumbnail_id()
            ));
            foreach ($attachments as $attachment_id => $attachment) {
                if ($userFormID == $attachment->post_parent) {
                    $parsed = parse_url( wp_get_attachment_url( $attachment->ID ) );
                    $url = dirname( $parsed [ 'path' ] ) . '/' . rawurlencode( basename( $parsed[ 'path' ] ) );
                    ?>
                    <form action="<?php echo site_url()?>/wp-content/plugins/temwani/account/edit-post-page-functions/delete_attachment_post_page_function.php?delete=<?php echo $attachment->ID; ?>" method="post" enctype="multipart/form-data">
                        <a class="file_src" style="padding: 10px 0; : 100%;" href="<?php echo $url;?>" download>
                            <?php echo $attachment->post_title; ?>
                        </a></br>
                        <input type="submit" name="delete" value="X" />
                        <input type="hidden" name="<?php echo $attachment_id; ?>" value="X" />
                    </form>

                    <?php
                }
            }
            ?>
        </div>
    </div>

    <?php
        if (isset($_GET['success'])) {
            ?>
            <div class="success" style="display: block">Updated your post successfully! :)</div>
            <?php
        }
        wpshout_update_post_if_submitted();
        if (!empty($_GET["deleted"])) {
            ?>
            <div class="delete" style="display: block">Delete your document post successfully! :)</div>
            <?php
        }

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

        // jQuery(document).ready(function () {
        //     if(jQuery('form').hasClass('edit_post')){
        //         jQuery('a.file_src').each(function () {
        //             let style = 'style="position: absolute;\n' +
        //                 'right: 0;\n' +
        //                 'cursor: pointer;\n'+
        //                 'background: transparent;\n' +
        //                 'color: #000;\n' +
        //                 'padding: 0;\n' +
        //                 'margin: 0;"';
        //             jQuery(this).parent().append('<input type="submit" '+ style +' value="X" >');
        //         });
        //     }
        // });
    </script>

<?php }
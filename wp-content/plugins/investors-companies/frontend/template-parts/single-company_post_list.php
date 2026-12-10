<?php
get_header(); ?>

<!--Single post-->
    <div class="wrap company">
        <div id="primary" class="content-area">
            <main id="main" class="site-main" role="main">

             <?php
                 global $post;

                 $userFormID = get_the_ID();
                 $post_field_mit = get_post_meta( $userFormID, "mit", true );
                 $post_field_po = get_post_meta( $userFormID, "po", true );
                 $post_field_quotation = get_post_meta( $userFormID, "quotation", true );
                 $post_field_files = get_post_meta($userFormID, 'post_files', true);
                 $author_ID = $post->post_author;
                 $author_name = get_the_author_meta('user_nicename', $author_ID);

                    echo '<p class="title">'.get_the_title().'</p>';
                    echo '<p class="title">'.get_the_content().'</p>';

             ?>

                <div class="offer">
                    <label for="mit">Minimum Investment Threshold</label><br />
                    <p class="value"><?php echo $post_field_mit; ?> - $</p>
                </div>
                <div class="offer">
                    <label for="po">PO</label><br />
                    <p class="value"><?php echo $post_field_po; ?> - %</p>
                </div>
                <div class="offer">
                    <label for="quotation">Quotation</label><br />
                    <p class="value"><?php echo $post_field_quotation; ?> - $</p>
                </div>

                <?php
                foreach ((is_array($post_field_files) ? $post_field_files : array()) as $file){ ?>
                    <a class="file_src" style="padding: 10px 0; : 100%;" href="<?php echo $file['url'];?>" download>
                        <?php echo $file['name'];?>
                    </a></br>
                    <?php
                } ?>

                <span class="author"><?php echo $author_name; ?></span>
            </main><!-- #main -->
        </div><!-- #primary -->
        <?php get_sidebar(); ?>
    </div><!-- .wrap -->

<?php
get_footer();
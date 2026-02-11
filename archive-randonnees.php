<?php get_header(); ?>

<main class="archive-randonnees">

    <h1 class="page-title">
        <?php post_type_archive_title(); ?>
    </h1>

    <div class="randonnees-grid">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <?php
            $post_id = get_the_ID();
            $distance_km = scf_get('distance_km', $post_id);
            $duree = scf_get('duree', $post_id);
            $image = scf_get('image', $post_id);
            ?>

            <article class="randonnee-card">

                <a href="<?php the_permalink(); ?>">

                    <!-- Image -->
                    <div class="card-image">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('medium_large');
                        } elseif (!empty($image)) {

                            // Si image = ID
                            if (is_numeric($image)) {
                                echo wp_get_attachment_image($image, 'medium_large');
                            }

                            // Si image = tableau
                            elseif (is_array($image) && !empty($image['url'])) {
                                echo '<img src="' . esc_url($image['url']) . '" alt="' . esc_attr(get_the_title()) . '">';
                            }

                            // Si image = URL
                            elseif (filter_var($image, FILTER_VALIDATE_URL)) {
                                echo '<img src="' . esc_url($image) . '" alt="' . esc_attr(get_the_title()) . '">';
                            }
                        }
                        ?>
                    </div>

                    <!-- Contenu -->
                    <div class="card-content">
                        <h2 class="card-title"><?php the_title(); ?></h2>

                        <div class="card-meta">
                            <?php if ($distance_km) : ?>
                                <span class="meta-distance">📏 <?php echo esc_html($distance_km); ?> km</span>
                            <?php endif; ?>

                            <?php if ($duree) : ?>
                                <span class="meta-duree">⏱ <?php echo esc_html($duree); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="card-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                        </div>
                    </div>

                </a>

            </article>

        <?php endwhile; else : ?>

            <p>Aucune randonnée trouvée.</p>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>

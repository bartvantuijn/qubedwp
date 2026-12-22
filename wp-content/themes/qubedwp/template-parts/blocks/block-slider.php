<?php
// BLOCK SLIDER

// GET BLOCK DATA
$overlay = get_sub_field('overlay');
$opacity = get_sub_field('transparantie');
$color = get_sub_field('kleur');
$height = get_sub_field('hoogte');
$slides = get_sub_field('slides');

if ( $slides ) : ?>

    <div id="carouselExampleControls<?php echo $args['blockCount']; ?>" class="block-slider carousel slide" data-bs-ride="carousel" data-block data-block-count="<?php echo $args['blockCount']; ?>">

        <?php if ( count(get_sub_field('slides')) > 1 ) : ?>

            <div class="carousel-indicators">
                <?php while ( have_rows('slides') ) : the_row(); ?>
                    <button type="button" class="<?php echo $overlay . (get_row_index() == 1 ? ' active' : ''); ?>" data-bs-target="#carouselExampleControls<?php echo $args['blockCount']; ?>" data-bs-slide-to="<?php echo get_row_index() - 1; ?>" aria-current="<?php echo get_row_index() == 1 ? 'true' : 'false'; ?>" aria-label="Slide <?php echo get_row_index(); ?>"></button>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>

        <div class="carousel-inner">

            <?php while ( have_rows('slides') ) : the_row();

                $text = get_sub_field('tekst');
                $image = get_sub_field('afbeelding');
                $alignment = get_sub_field('uitlijnen');
                $link = get_sub_field('link'); ?>

                <div class="carousel-item carousel-item-<?php echo get_row_index(); ?> <?php echo get_row_index() == 1 ? ' active' : ''; ?> py-5" style="min-height:<?php echo $height ?: '450px'; ?>;background-image:url('<?php echo $image ?: bloginfo('template_url') . '/img/placeholder.png'; ?>');background-size:cover;background-position:<?php echo str_replace('-', ' ', $alignment) ?: 'center'; ?>;">
                    <div class="overlay"></div>

                    <div class="container" style="z-index:1;">

                        <div class="<?php echo $color; ?>" data-aos="fade-up">

                            <?php if ( $text ) : ?>

                                <?php echo $text; ?>

                            <?php endif; ?>

                            <?php if ( $link ) :

                                if ( preg_match('~{(.*?)}~', $link['title'], $output) ) {
                                    $link['title'] = explode('{', $link['title'])[0];
                                    $class = $output[1];
                                } else {
                                    $class = 'btn-primary';
                                }

                                ?>

                                <?php echo '<a class="btn ' . $class . ' mt-4" href="' . $link['url'] . '" title="' . $link['title'] . '" target="' . $link['target'] . '">' . $link['title'] . '</a>'; ?>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

                <style type="text/css">
                    *[data-block-count="<?php echo $args['blockCount']; ?>"] .carousel-item-<?php echo get_row_index(); ?>.scrolled {
                        background-position: <?php echo explode('-', $alignment)[1] == 'top' ? 'center 2.5%' : (explode('-', $alignment)[1] == 'bottom' ? 'center 97.5%' : explode('-', $alignment)[1] . ' 47.5%'); ?>!important;
                    }
                </style>

            <?php endwhile; ?>

        </div>

        <?php if ( count(get_sub_field('slides')) > 1 ) : ?>

            <button class="carousel-control-prev <?php echo $color; ?>" type="button" data-bs-target="#carouselExampleControls<?php echo $args['blockCount']; ?>" data-bs-slide="prev" style="width:5%;">
                <i class="fas fa-chevron-left d-none d-lg-block"></i>
                <span class="visually-hidden">Previous</span>
            </button>

            <button class="carousel-control-next <?php echo $color; ?>" type="button" data-bs-target="#carouselExampleControls<?php echo $args['blockCount']; ?>" data-bs-slide="next" style="width:5%;">
                <i class="fas fa-chevron-right d-none d-lg-block"></i>
                <span class="visually-hidden">Next</span>
            </button>

        <?php endif; ?>

        <script type="text/javascript">
            $('*[data-block-count="<?php echo $args['blockCount']; ?>"]').append('<div class="<?php echo $overlay; ?>"></div>');
            var c = $('*[data-block-count="<?php echo $args['blockCount']; ?>"] .<?php echo $overlay; ?>').css('background-color').replace('b', 'ba').replace(')', ', <?php echo $opacity ? ($opacity / 100) : '1'; ?>)');
            $('*[data-block-count="<?php echo $args['blockCount']; ?>"] .overlay').css('background-color', c);

            $(document).scroll(function () {
                $('*[data-block-count="<?php echo $args['blockCount']; ?>"] .carousel-item').toggleClass('scrolled', $(this).scrollTop() > 25);
            });
        </script>
    </div>

<?php endif; ?>
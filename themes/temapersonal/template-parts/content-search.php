<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

?>

					<article id="post-<?php the_ID(); ?>" <?php post_class('col-12 col-md-6 mb-4'); ?>>
                        <div class="card h-100">
                            <div class="row g-0">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="col-md-4 d-flex align-items-center">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium', ['class' => 'img-fluid rounded-start']); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="<?php echo has_post_thumbnail() ? 'col-md-8' : 'col-md-12'; ?>">
                                    <div class="card-body">
                                        <h2 class="card-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <p class="card-text">
                                            <?php the_excerpt(); ?>
                                        </p>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">Leer más</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article><!-- #post-<?php the_ID(); ?> -->

					
<?php $background_color = get_sub_field('background_color'); ?>

<section class="page-gutter py-80px py-md-100px container-fluid d-flex justify-content-center <?php the_sub_field('background_color'); ?> <?php if ($background_color == 'bg-white') : ?>bg-white <?php else : ?>bg-black<?php endif; ?>">
  <div class="col-12 col-md-8 px-0">

    <?php $title = get_sub_field('title'); ?>
    <?php if ($title) : ?>
      <header class="w-100 text-center">
        <h2 class="heading -heading-xlarge -unset fw-bold m-0 pb-10px pb-sm-40px">
          <?php the_sub_field('title'); ?>
      </h2>
      </header>
    <?php endif; ?>
    <?php if (have_rows('qas')) : ?>
      <?php $count = 1; ?>
      <div class="accordion" id="accordionExample">
        <?php while (have_rows('qas')) : the_row(); ?>
          <div class="accordion-item">
              <h2 class="accordion-header accordion-button collapsed py-30px heading -heading-medium fw-400 justify-content-between px-0px" id="heading<?php echo $count; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#panel<?php echo $count; ?>" aria-expanded="false" aria-controls="panel<?php echo $count; ?>">
                  <?php the_sub_field('title'); ?>
              </h2>
            <div id="panel<?php echo $count; ?>" class="collapse" data-parent="#accordion" role="tabpanel" aria-labelledby="heading<?php echo $count; ?>">
              <div class="accordion-body px-0px pb-0px">
                <div class="wysiwyg text -text-small">
                  <?php the_sub_field('body'); ?>
                </div>
              </div>
            </div>
          </div>
          <?php $count++; ?>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
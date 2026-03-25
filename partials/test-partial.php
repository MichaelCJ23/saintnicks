<style>
.sticky-element {
  position: sticky;
  top: 0; /* Stick to the top of the viewport */
  height: 100vh; /* Full viewport height */
  background-color: #f5f5f5;
  padding: 20px;
  z-index: 1000; /* Adjust as necessary */
}
</style>
</head>
<body>

<div class="col-12 col-lg-6 background-wrapper">
        <div class="background-img">
            <img class="sticky-element lozad" data-src="<?php echo esc_url($background_image['sizes']['sd']); ?>" alt="">
            <h2 class="service-heading -<?php echo $term->slug; ?>">
                <?php echo $service_title ?>
                <!-- BR<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A<br>&nbsp;&nbsp;&nbsp;N&nbsp;&nbsp;&nbsp;D -->
            </h2>
        </div>
    </div>
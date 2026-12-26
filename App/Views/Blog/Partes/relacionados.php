<?php
/**
 * Artículos relacionados de la misma sección editorial.
 */
$related = $related ?? [];
?>
<section class="mt36 pt24 text-protected" aria-labelledby="related-heading">
  <div class="np-single-rule mb20" aria-hidden="true"></div>
  <h2 id="related-heading" class="np-panel-h2 mb20"><?= e(__("blog.article.related_heading")) ?></h2>
  <div class="np-articles-grid gap24">
    <?php _each("Blog.Partes.tarjetaArticulo", $related, "article"); ?>
  </div>
</section>

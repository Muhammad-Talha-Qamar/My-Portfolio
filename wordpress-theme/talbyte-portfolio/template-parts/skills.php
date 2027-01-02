<?php
/**
 * Tech arsenal / skills section — Build Bench.
 *
 * @package Talbyte_Portfolio
 */

defined( 'ABSPATH' ) || exit;

$d     = talbyte_defaults();
$title = talbyte_option( 'skills_title', $d['skills_title'] );
?>
    <section class="skills site-section" id="skills" aria-label="Tech Arsenal and Skills">
      <div class="skills__container">
        <div class="skills__header">
          <div class="skills__header-left">
            <span class="skills__section-num" data-fx="drop" data-fx-out="rise">02</span>
            <h2 class="skills__title" data-heading-type data-fx="clip" data-fx-out="spin"><?php echo esc_html( $title ); ?></h2>
          </div>
          <p class="skills__lead">Skills are not a list here. Choose a shipped product and watch the exact stack lock into it.</p>
        </div>

        <div class="rail" id="rail" role="tablist" aria-label="Shipped projects"></div>

        <div class="bench" id="bench">
          <div class="bench__stage" id="stage">
            <div class="bench__scan" aria-hidden="true"></div>
            <svg class="bench__wires" id="wires" aria-hidden="true"></svg>
            <figure class="bench__screen">
              <img id="shot" alt="" width="720" height="450" decoding="async" />
              <div class="bench__logo" id="logoPanel" hidden>
                <img id="logoMark" alt="" />
              </div>
              <figcaption class="bench__stamp">
                <span class="bench__tag" id="tag"></span>
                <h3 id="project-title"></h3>
                <p id="project-blurb"></p>
                <a id="project-live" href="#" target="_blank" rel="noreferrer">OPEN LIVE</a>
              </figcaption>
            </figure>
            <div class="bench__nodes" id="nodes"></div>
          </div>

          <ol class="pipeline" id="pipeline">
            <li data-step="idea"><span>01</span> IDEA</li>
            <li data-step="build"><span>02</span> BUILD</li>
            <li data-step="ship"><span>03</span> SHIP</li>
          </ol>
        </div>
      </div>
      <div class="bench-preload" hidden aria-hidden="true">
        <?php foreach ( talbyte_bench_projects() as $bench_project ) : ?>
          <?php if ( ! empty( $bench_project['image'] ) ) : ?>
        <img src="<?php echo esc_url( $bench_project['image'] ); ?>" alt="" width="720" height="450" decoding="async" loading="eager" />
          <?php endif; ?>
          <?php if ( ! empty( $bench_project['logo'] ) ) : ?>
        <img src="<?php echo esc_url( $bench_project['logo'] ); ?>" alt="" width="150" height="150" decoding="async" loading="eager" />
          <?php endif; ?>
          <?php if ( ! empty( $bench_project['aura'] ) ) : ?>
        <img src="<?php echo esc_url( $bench_project['aura'] ); ?>" alt="" width="720" height="450" decoding="async" loading="eager" />
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </section>

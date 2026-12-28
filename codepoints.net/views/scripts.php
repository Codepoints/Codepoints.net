<?php
/**
 * @var list<Array{"iso": string, "name": string, "abstract": string, "src": string, "count": int}> $scripts
 */

include 'partials/header.php'; ?>
<main class="main main--scripts">

  <h1><?=_q('Browse Codepoints by Script')?></h1>
  <section class="bk">
    <p><?=_q('See writing scripts and systems how they are used around the world.')?>
       <?=_q('Click on a script name for additional information.')?>
       <?php #=_q('Drag the globe to rotate it.')?>
       <?php #=_q('Click on a country to see scripts used there.')?>
    </p>
    <div id="space" hidden>
      <svg xmlns="http://www.w3.org/2000/svg" id="earth"
           width="100px" viewBox="0 0 800 800">
        <defs>
          <radialGradient id="reflect"
            r="75%" cx="35%" cy="20%">
            <stop stop-color="white" stop-opacity=".67" offset="0" />
            <stop stop-color="white" stop-opacity="0.0" offset=".3" />
            <stop stop-color="white" stop-opacity="0.0" offset=".8" />
            <stop stop-color="black" stop-opacity="0.2" offset="1" />
          </radialGradient>
        </defs>
        <circle cx="50%" cy="50%" r="50%" style="cursor: move" />
        <circle id="athmo" cx="50%" cy="50%" r="50%" style="pointer-events: none; fill: url(#reflect)" />
      </svg>
    </div>
  </section>
  <section class="bk">
    <ul class="bulletless">
      <?php foreach ($scripts as $sc): ?>
        <li>
          <details id="<?=q($sc['iso'])?>">
            <summary>
              <?=q(str_replace('_', ' ', $sc['name']))?><span class="visually-hidden">: </span>
              <span class="badge"><?=$sc['count']?><span class="visually-hidden"> <?=_q('code points')?></span></span>
            </summary>
            <p><?php if ($sc['count']):
              printf(__('%s%s%d%s characters%s are encoded in this script.'),
                '<a rel="nofollow" href="/search?sc='.q($sc['iso']).'">',
                '<span class="nchar">', $sc['count'], '</span>',
                '</a>');
              else:
                echo _q('Unicode does not contain characters for this script.') . ' ' .
                     _q('This can have several reasons, amongst others that this script is not encoded yet or that it might contain characters of a different, already encoded script.');
              endif ?></p>
            <?php if ($sc['abstract']): ?>
              <blockquote class="sc__abstract"><?=
                strip_tags($sc['abstract'], '<p><b><strong class="selflink"><strong><em><i><var><sup><sub><tt><ul><ol><li><samp><small><hr><h2><h3><h4><h5><dfn><dl><dd><dt><u><abbr><big><blockquote><br><center><del><ins><kbd>') ?>
                <?php if ($sc['src']): ?>
                  <p><small>(<a href="<?=q($sc['src'])?>">Wikipedia</a>)</small></p>
                <?php endif ?>
              </blockquote>
            <?php endif ?>
          </details>
        </li>
      <?php endforeach?>
    </ul>
  </section>

</main>
<?php include 'partials/footer.php'; ?>

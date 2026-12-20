    <footer>
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"
        >FINE SENSE<small>HAIR SALON · JINNAN, SHIBUYA</small></a
      >
      <p>
        架空サロンのデザインサンプルです。<br />電話番号・スタッフ・料金・営業情報はすべて仮の内容です。
        <span class="photo-credit"
          >Photos by Nataliya Vaitkevich, Neriman Ozaydin, Fokrul Bhuiyan via
          Pexels</span
        >
      </p>
      <small>© FINE SENSE</small
      ><a class="back-top" href="#top" aria-label="ページの先頭へ">↑</a>
    </footer>

    <dialog id="reservation-dialog" aria-labelledby="reservation-title">
      <button class="dialog-close" type="button" aria-label="閉じる">×</button
      ><span class="eyebrow">FINE SENSE</span>
      <h2 id="reservation-title">Reservation</h2>
      <p>ご予約ページのプレビューです。</p>
      <p>
        本サイトは架空のサロンのため、<br />実際のご予約は受け付けていません。
      </p>
      <button class="dialog-back" type="button">
        閉じる <span aria-hidden="true">↗</span>
      </button>
    </dialog>
    <script src="<?php echo get_theme_file_uri( 'script.js' ); ?>"></script>

    <dialog id="style-dialog" aria-labelledby="style-detail-title">
      <button
        class="style-modal-close"
        type="button"
        aria-label="スタイル詳細を閉じる"
        autofocus
      >
        <span aria-hidden="true">×</span>
      </button>
      <div class="style-modal-layout">
        <div class="style-modal-photo">
          <img id="style-detail-image" alt="" width="800" height="1000" />
        </div>
        <div class="style-modal-copy">
          <p class="eyebrow">FINE SENSE / STYLES</p>
          <h2 id="style-detail-title"></h2>
          <p id="style-detail-description" class="style-description"></p>
          <dl class="style-facts">
            <div>
              <dt>LENGTH</dt>
              <dd id="style-detail-length"></dd>
            </div>
            <div>
              <dt>COLOR</dt>
              <dd id="style-detail-color"></dd>
            </div>
            <div>
              <dt>STYLIST</dt>
              <dd id="style-detail-stylist"></dd>
            </div>
          </dl>
          <h3 class="styling-heading">Styling tips</h3>
          <p id="style-detail-tips" class="style-description"></p>
          <a class="style-menu-link" href="<?php echo esc_url( home_url( '/hair-menu/' ) ); ?>"
            >Hair Menu <span aria-hidden="true">→</span></a
          >
        </div>
      </div>
    </dialog>
    <script src="<?php echo get_theme_file_uri( 'style-gallery.js' ); ?>"></script>
    <?php wp_footer(); ?>
  </body>
</html>

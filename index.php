<!doctype html>
<html lang="ja">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta
      name="description"
      content="FINE SENSE。YOUR HAIR, YOUR SENSE. 渋谷・神南の少人数・完全予約制ヘアサロンをイメージしたサイト。"
    />
    <title>FINE SENSE — Hair salon in Jinnan, Shibuya</title>
    <link rel="icon" href="<?php echo get_theme_file_uri( 'assets/favicon.ico' ); ?>" sizes="any" />
    <link rel="icon" href="<?php echo get_theme_file_uri( 'assets/favicon.svg' ); ?>" type="image/svg+xml" />
    <link rel="preload" href="<?php echo get_theme_file_uri( 'assets/fonts/titillium-web-latin-400.woff2' ); ?>" as="font" type="font/woff2" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri( 'index.min.css' ); ?>" />
    <?php wp_head(); ?>
  </head>

  <body id="top" <?php body_class(); ?>>
    <a class="skip" href="#main">本文へ移動</a>
    <header>
      <a class="logo" href="#top"
        ><span>FINE SE</span><span id="logo-n">N</span><span>SE</span
        ><small>HAIR SALON · JINNAN, SHIBUYA</small></a
      >
      <h1 class="header-tagline">
        <span class="tagline-part">YOUR HAIR,</span>
        <span class="tagline-part">YOUR SENSE.</span>
      </h1>
    </header>

    <main id="main">
      <section
        class="hero"
        aria-label="FINE SENSEのイメージ"
        aria-roledescription="スライドショー"
      >
        <picture class="hero-slide is-active">
          <source media="(max-width: 768px)" srcset="<?php echo get_theme_file_uri( 'assets/pexels-cutting-hair_Nataliya-Vaitkevich-sp.webp' ); ?>" type="image/webp" />
          <source srcset="<?php echo get_theme_file_uri( 'assets/pexels-cutting-hair_Nataliya-Vaitkevich-pc.webp' ); ?>" type="image/webp" />
          <img src="<?php echo get_theme_file_uri( 'assets/pexels-cutting-hair_Nataliya-Vaitkevich-pc.jpg' ); ?>" width="1920" height="1432" alt="髪の毛先を丁寧にカットする手元" loading="eager" decoding="async" fetchpriority="high" />
        </picture>
        <template class="hero-slide-template">
          <picture class="hero-slide" aria-hidden="true">
            <source media="(max-width: 768px)" srcset="<?php echo get_theme_file_uri( 'assets/pexels-promenade_Neriman-Ozaydin-sp.webp' ); ?>" type="image/webp" />
            <source srcset="<?php echo get_theme_file_uri( 'assets/pexels-promenade_Neriman-Ozaydin-pc.webp' ); ?>" type="image/webp" />
            <img src="<?php echo get_theme_file_uri( 'assets/pexels-promenade_Neriman-Ozaydin-pc.jpg' ); ?>" width="1920" height="1279" alt="木漏れ日と影が重なる、緑に囲まれた遊歩道" loading="eager" decoding="async" fetchpriority="low" />
          </picture>
        </template>
        <template class="hero-slide-template">
          <picture class="hero-slide hero-slide-flowers" aria-hidden="true">
            <source media="(max-width: 768px)" srcset="<?php echo get_theme_file_uri( 'assets/pexels-fokrul-bhuiyan-785502-1649383-sp.webp' ); ?>" type="image/webp" />
            <source srcset="<?php echo get_theme_file_uri( 'assets/pexels-fokrul-bhuiyan-785502-1649383-pc.webp' ); ?>" type="image/webp" />
            <img src="<?php echo get_theme_file_uri( 'assets/pexels-fokrul-bhuiyan-785502-1649383-pc.jpg' ); ?>" width="1920" height="1281" alt="深い緑の葉に囲まれた、白い花" loading="eager" decoding="async" fetchpriority="low" />
          </picture>
        </template>
        <button
          class="hero-playback"
          type="button"
          aria-label="スライドショーを一時停止"
          hidden
        >
          <span aria-hidden="true">Ⅱ</span>
        </button>
      </section>
      <div class="hero-bottom">
        <button
          class="menu-toggle"
          type="button"
          aria-label="メニューを開く"
          aria-expanded="false"
          aria-haspopup="dialog"
          aria-controls="mobile-menu"
          hidden
        >
          <span aria-hidden="true"></span><span aria-hidden="true"></span>
        </button>
        <nav class="site-nav" aria-label="メインナビゲーション">
          <a href="#top" aria-current="page">Top</a>
          <a href="#styles">Styles</a>
          <a href="#staff">Staff</a>
          <a href="<?php echo esc_url( home_url( '/hair-menu/' ) ); ?>">Hair Menu</a>
          <a href="#news">News</a>
          <a href="#access">Access</a>
        </nav>
        <div class="booking">
          <a class="tel" href="tel:0300000000"
            ><small>TEL.</small> 03-0000-0000</a
          ><button
            class="reserve"
            type="button"
            data-reservation-open
            aria-haspopup="dialog"
            aria-controls="reservation-dialog"
          >
            RESERVE <span aria-hidden="true">↗</span>
          </button>
        </div>
      </div>
      <section class="concept wrap">
        <div class="concept-label">
          <span class="eyebrow">01 / CONCEPT</span>
          <p>Your style,<br />made to last.</p>
        </div>
        <div class="concept-body">
          <h2>日常をつくる、<br />あなたらしいスタイル。</h2>
          <p>
            好きな服や、日々の過ごし方。<br />その人らしさを手がかりに、自然となじむヘアスタイルを。
          </p>
          <p>
            キャリア15年以上のスタイリストが、<br />髪質や骨格、伸びた先まで考えてカット。<br />毎日の扱いやすさと、長く楽しめるかたちをつくります。
          </p>
          <p>
            街のにぎわいから少し離れた、少人数の空間。<br />完全予約制で、一人ひとりにゆとりのある時間をご用意しています。
          </p>
          <span class="signature">FINE SENSE</span>
        </div>
      </section>
      <section class="styles wrap" id="styles">
        <div class="section-heading">
          <div>
            <span class="eyebrow">02 / OUR WORK</span>
            <h2>Styles</h2>
          </div>
        </div>
        <div class="style-grid">
          <figure>
            <button
              class="style-image style-open"
              type="button"
              data-style="airy"
              aria-haspopup="dialog"
              aria-controls="style-dialog"
              aria-label="Airy layered bobの詳細を開く"
            >
              <picture>
                <source srcset="<?php echo get_theme_file_uri( 'assets/style-layered-bob.webp' ); ?>" type="image/webp" />
                <img
                  src="<?php echo get_theme_file_uri( 'assets/style-layered-bob.jpg' ); ?>"
                  width="800"
                  height="1000"
                  alt="赤いニットに合わせた、軽やかな動きのあるレイヤーボブの横顔"
                  loading="lazy"
                />
              </picture>
              <span class="style-expand" aria-hidden="true">＋</span>
            </button>
            <figcaption>
              <div>
                <h3>Airy layered bob</h3>
                <p>ラフな動きと、さりげないニュアンス。</p>
              </div>
              <small>SHORT / BOB</small>
            </figcaption>
          </figure>
          <figure>
            <button
              class="style-image style-open"
              type="button"
              data-style="rounded"
              aria-haspopup="dialog"
              aria-controls="style-dialog"
              aria-label="Soft rounded bobの詳細を開く"
            >
              <picture>
                <source srcset="<?php echo get_theme_file_uri( 'assets/style-short-bob-off-camera.webp' ); ?>" type="image/webp" />
                <img
                  src="<?php echo get_theme_file_uri( 'assets/style-short-bob-off-camera.jpg' ); ?>"
                  width="800"
                  height="1000"
                  alt="視線を自然に外したモデルの、柔らかな丸みと透ける前髪のショートボブ"
                  loading="lazy"
                />
              </picture>
              <span class="style-expand" aria-hidden="true">＋</span>
            </button>
            <figcaption>
              <div>
                <h3>Soft rounded bob</h3>
                <p>シンプルだからこそ、きれいな輪郭を。</p>
              </div>
              <small>SHORT / BOB</small>
            </figcaption>
          </figure>
          <figure>
            <button
              class="style-image style-open"
              type="button"
              data-style="sheer"
              aria-haspopup="dialog"
              aria-controls="style-dialog"
              aria-label="Sheer blunt bobの詳細を開く"
            >
              <picture>
                <source srcset="<?php echo get_theme_file_uri( 'assets/style-sheer-shirt-bob-dark-eyes.webp' ); ?>" type="image/webp" />
                <img
                  src="<?php echo get_theme_file_uri( 'assets/style-sheer-shirt-bob-dark-eyes.jpg' ); ?>"
                  width="800"
                  height="1000"
                  alt="シアーシャツに合わせた、軽やかな毛先とシースルーバングの切りっぱなしボブ"
                  loading="lazy"
                />
              </picture>
              <span class="style-expand" aria-hidden="true">＋</span>
            </button>
            <figcaption>
              <div>
                <h3>Sheer blunt bob</h3>
                <p>透ける前髪と、軽やかな毛先。</p>
              </div>
              <small>BOB</small>
            </figcaption>
          </figure>
          <figure>
            <button
              class="style-image style-open"
              type="button"
              data-style="inner"
              aria-haspopup="dialog"
              aria-controls="style-dialog"
              aria-label="Inner color layered bobの詳細を開く"
            >
              <picture>
                <source srcset="<?php echo get_theme_file_uri( 'assets/style-inner-color-layered-bob.webp' ); ?>" type="image/webp" />
                <img
                  src="<?php echo get_theme_file_uri( 'assets/style-inner-color-layered-bob.jpg' ); ?>"
                  width="800"
                  height="1000"
                  alt="顔まわりのレイヤーとアッシュベージュのインナーカラーを見せた、斜め横向きのボブスタイル"
                  loading="lazy"
                />
              </picture>
              <span class="style-expand" aria-hidden="true">＋</span>
            </button>
            <figcaption>
              <div>
                <h3>Inner color layered bob</h3>
                <p>顔まわりに、さりげないアクセント。</p>
              </div>
              <small>BOB / COLOR</small>
            </figcaption>
          </figure>
        </div>
        <div class="styles-more">
          <a class="more-styles" href="<?php echo esc_url( home_url( '/styles/' ) ); ?>"
            >More Styles <span aria-hidden="true">→</span></a
          >
        </div>
      </section>
      <section class="staff wrap" id="staff">
        <div class="section-heading">
          <div>
            <span class="eyebrow">03 / PEOPLE</span>
            <h2>Staff</h2>
          </div>
        </div>
        <div class="staff-content">
          <p class="staff-lead">
            経験を重ねた手で、<br />あなたの「似合う」をつくる。
          </p>
          <div>
            <p>
              在籍するのは、キャリア15年以上のスタイリストのみ。<br />髪のくせも、好みの変化も、丁寧に受けとめながら。<br />今のあなたに心地よいスタイルを、一緒に見つけていきます。
            </p>
          </div>
        </div>
        <div class="profiles">
          <figure class="staff-profile">
            <picture>
              <source srcset="<?php echo get_theme_file_uri( 'assets/staff-aoyama-long-wave-closeup.webp' ); ?>" type="image/webp" />
              <img
                src="<?php echo get_theme_file_uri( 'assets/staff-aoyama-long-wave-closeup.jpg' ); ?>"
                width="800"
                height="800"
                alt="ディレクター青山透。額を出した長めのウェーブヘアとチャコールのジャケットを合わせた、顔が大きく写るプロフィール写真。"
                loading="lazy"
              />
            </picture>
            <figcaption class="staff-caption">
              <span class="micro">DIRECTOR / 20 YEARS</span>
              <h3>青山 透<small>Toru Aoyama</small></h3>
            </figcaption>
          </figure>
          <figure class="staff-profile">
            <picture>
              <source srcset="<?php echo get_theme_file_uri( 'assets/staff-saeki-closeup-v3.webp' ); ?>" type="image/webp" />
              <img
                src="<?php echo get_theme_file_uri( 'assets/staff-saeki-closeup-v3.jpg' ); ?>"
                width="800"
                height="800"
                alt="スタイリスト佐伯紬。プラチナカラーのショートヘアと黒いベストを合わせた正面向きのプロフィール写真。"
                loading="lazy"
              />
            </picture>
            <figcaption class="staff-caption">
              <span class="micro">STYLIST / 16 YEARS</span>
              <h3>佐伯 紬<small>Tsumugi Saeki</small></h3>
            </figcaption>
          </figure>
        </div>
      </section>

      <section class="news wrap" id="news">
        <div class="section-heading">
          <div>
            <span class="eyebrow">04 / JOURNAL</span>
            <h2>News</h2>
          </div>
        </div>
        <div class="news-list">
          <?php
          // 管理画面の「投稿」から最新5件を取得する
          $news_query = new WP_Query( array(
            'post_type'      => 'post',
            'posts_per_page' => 5,
          ) );
          ?>

          <?php if ( $news_query->have_posts() ) : ?>
            <?php while ( $news_query->have_posts() ) : $news_query->the_post(); ?>

              <details>
                <summary>
                  <!-- 投稿日を 2026.12.20 の形式で出力 -->
                  <time datetime="<?php echo get_the_date( 'Y-m-d' ); ?>">
                    <?php echo get_the_date( 'Y.m.d' ); ?>
                  </time>
                  <!-- カテゴリー名を出力（未分類なら INFORMATION などのカテゴリー名が出る） -->
                  <span class="category">
                    <?php
                    $cats = get_the_category();
                    echo ! empty( $cats ) ? esc_html( strtoupper( $cats[0]->name ) ) : 'NEWS';
                    ?>
                  </span>
                  <!-- 記事のタイトルを出力 -->
                  <span><?php the_title(); ?></span>
                  <b aria-hidden="true">+</b>
                </summary>
                <!-- 記事の本文を出力 -->
                  <?php the_content(); ?>
              </details>

            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php else : ?>
            <p>現在お知らせはありません。</p>
          <?php endif; ?>
        </div>
      </section>

      <section class="access wrap" id="access">
        <div class="access-heading">
          <span class="eyebrow">05 / FIND US</span>
          <h2>Access</h2>
        </div>
        <div class="access-map">
          <a
            href="https://google.com"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Google Mapsで渋谷・神南1丁目周辺の地図を開く"
          >
            <img
              src="<?php echo get_theme_file_uri( 'assets/map-jinnan.webp' ); ?>"
              alt="渋谷・神南1丁目周辺の地図"
              width="600"
              height="450"
              style="width: 100%; height: 100%; object-fit: cover; display: block;"
              loading="lazy"
            />
          </a>
          <div class="map-caption">
            <span>神南周辺のエリアマップ / 店舗所在地ではありません</span>
            <a
              href="https://google.com"
              target="_blank"
              rel="noopener noreferrer"
              >Google Mapsで開く <span aria-hidden="true">↗</span></a
            >
          </div>
        </div>
        <div class="access-info">
          <p class="access-brand">FINE SENSE</p>
          <p>
            渋谷・神南 / 渋谷駅から徒歩8分を想定<br />東京都渋谷区神南（架空の所在地）
          </p>
          <dl>
            <div>
              <dt>OPEN</dt>
              <dd>11:00 – 20:00</dd>
            </div>
            <div>
              <dt>CLOSED</dt>
              <dd>火曜日・第1、第3水曜日</dd>
            </div>
            <div>
              <dt>TEL</dt>
              <dd><a href="tel:0300000000">03-0000-0000</a></dd>
            </div>
          </dl>
          <span class="micro">BY APPOINTMENT ONLY</span>
        </div>
      </section>
      <section class="reservation reservation-photo" id="reservation">
        <div class="wrap reservation-inner">
          <div>
            <span class="eyebrow">YOUR HAIR, YOUR SENSE</span>
            <h2>髪を整える、ひとときを。</h2>
            <p>一人ひとりの時間を大切にするため、完全予約制でお迎えします。</p>
          </div>
          <div class="reservation-actions">
            <button class="reserve" type="button" id="open-reservation">
              RESERVE <span>↗</span></button
            ><a class="tel" href="tel:0300000000"
              ><small>TEL.</small> 03-0000-0000</a
            >
          </div>
        </div>
      </section>
    </main>

    <?php get_footer(); ?>
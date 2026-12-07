<?php
/**
 * Top page: key visual (splash → scroll-linked scenes) → hero → news / business / journal / history / pickup.
 * News is static for now (to be linked to posts later).
 *
 * @package inabata_wp_theme
 */

get_header();
?>

  <main id="main">
    <!-- ===================== key visual: splash movie + scroll-linked brand story (Figma 112:7239 / 112:5867) ===================== -->
    <div class="key-visual" data-key-visual>
      <div class="key-visual__stage">
        <div class="key-visual__background" aria-hidden="true">
          <div class="key-visual__gradient"></div>
          <div class="key-visual__pattern">
            <div class="key-visual__pattern-layer key-visual__pattern-layer--01"><img src="<?php inabata_uri(); ?>/assets/images/key-visual/pattern-01.svg" alt="" width="1503.91" height="1503.91"></div>
            <div class="key-visual__pattern-layer key-visual__pattern-layer--02"><img src="<?php inabata_uri(); ?>/assets/images/key-visual/pattern-02.svg" alt="" width="1503.91" height="1503.91"></div>
            <div class="key-visual__pattern-layer key-visual__pattern-layer--03"><img src="<?php inabata_uri(); ?>/assets/images/key-visual/pattern-03.svg" alt="" width="1503.91" height="1503.91"></div>
            <div class="key-visual__pattern-layer key-visual__pattern-layer--04"><img src="<?php inabata_uri(); ?>/assets/images/key-visual/pattern-04.svg" alt="" width="1503.91" height="1503.91"></div>
          </div>
          <div class="key-visual__noise"></div>
        </div>
        <div class="key-visual__header-overlay" aria-hidden="true"></div>

        <img class="key-visual__wordmark" src="<?php inabata_uri(); ?>/assets/images/key-visual/wordmark.svg" alt="" width="600" height="49" aria-hidden="true">

        <div class="key-visual__scenes">
          <section class="key-visual__scene key-visual__scene--01" aria-label="ブランドメッセージ">
            <div class="key-visual__content">
              <p class="key-visual__brand"><img src="<?php inabata_uri(); ?>/assets/images/key-visual/brand.svg" alt="当たり前をつなぐ、未来を紡ぐ。INABATA" width="800" height="388"></p>
              <div class="key-visual__message">
                <div class="key-visual__message-window">
                  <div class="key-visual__message-body">
                    <p class="key-visual__message-lead">お客様の日常の側に、稲畑産業はいます。</p>
                    <p class="key-visual__message-intro">普段はもちろんのこと、不測の事態が起こっても、<br>「当たり前の日常」を守り抜くために。</p>
                    <p class="key-visual__message-description">誰よりも本気で、誰よりも近くで。<br>期待以上の提案力と、化学反応を起こす人間力。<br>そして、愛と敬の精神をもって、<br>お客様のビジネスの成功へ、より豊かな社会へ、<br>私たちは全力で動いていきます。</p>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- hero-02 (Figma 112:6798): statistics graphic → headline -->
          <section class="key-visual__scene key-visual__scene--02" aria-label="数字で知るINABATA">
            <img class="key-visual__statistics" src="<?php inabata_uri(); ?>/assets/images/key-visual/statistics.png" alt="" width="915" height="581">
            <p class="key-visual__headline key-visual__headline--center">
              <span class="key-visual__headline-line"><span class="key-visual__headline-text"><em>数字</em>で知れば見えてくる、</span></span>
              <span class="key-visual__headline-line key-visual__headline-line--accent"><span class="key-visual__headline-text"><em>INABATAの強み。</em></span></span>
            </p>
          </section>

          <!-- hero-03 (Figma 154:2460): illustration slides in → headline -->
          <section class="key-visual__scene key-visual__scene--03" aria-label="INABATAの専門性">
            <img class="key-visual__illustration" src="<?php inabata_uri(); ?>/assets/images/key-visual/illustration.png" alt="" width="1008" height="1145">
            <div class="key-visual__content">
              <p class="key-visual__headline">
                <span class="key-visual__headline-line"><span class="key-visual__headline-text">確かな<em>専門性</em>で、</span></span>
                <span class="key-visual__headline-line key-visual__headline-line--accent"><span class="key-visual__headline-text"><em>次の産業</em>を切り拓く。</span></span>
              </p>
            </div>
          </section>
        </div>

        <a class="key-visual__link key-visual__link--01" href="#">コーポレートメッセージ<span class="icon-circle icon-circle--white" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white.svg" alt="" width="10.7071" height="9.93788"></span></a>
        <a class="key-visual__link key-visual__link--02" href="#"><span class="key-visual__link-en">AT A&nbsp; GLANCE</span><span><span class="key-visual__link-sep">/&nbsp; </span>数字でわかる稲畑産業</span><span class="icon-circle icon-circle--white" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white.svg" alt="" width="10.7071" height="9.93788"></span></a>
        <a class="key-visual__link key-visual__link--03" href="#">こんなところにも稲畑産業<span class="icon-circle icon-circle--white" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white.svg" alt="" width="10.7071" height="9.93788"></span></a>
        <button class="key-visual__skip" type="button" role="switch" aria-checked="false" aria-label="アニメーションをスキップ" data-kv-skip>
          <span class="key-visual__skip-switch" aria-hidden="true"></span>
          <span class="key-visual__skip-label" aria-hidden="true">SKIP</span>
        </button>
      </div>
    </div>
    <!-- ===================== hero ===================== -->
    <section class="hero" aria-label="メインビジュアル">
      <div class="hero__background" aria-hidden="true">
        <video class="hero__video" autoplay muted loop playsinline preload="auto" width="1280" height="720" data-hero-video>
          <source src="<?php inabata_uri(); ?>/assets/movie/inabata_mov-compressed.webm" type="video/webm">
          <source src="<?php inabata_uri(); ?>/assets/movie/inabata_mov-compressed.mp4" type="video/mp4">
        </video>
      </div>

      <h1 class="hero__brand-copy">
        <img class="hero__brand-symbol" src="<?php inabata_uri(); ?>/assets/images/hero-brand-symbol.svg" alt="" width="430.386" height="152.117">
        <span class="hero__brand-container">
          <img class="hero__brand-wordmark" src="<?php inabata_uri(); ?>/assets/images/hero-brand-wordmark.svg" alt="当たり前をつなぐ、未来を紡ぐ。" width="594" height="38.5959">
          <span class="hero__brand-mark">
            <img class="hero__brand-mark-details" src="<?php inabata_uri(); ?>/assets/images/hero-brand-mark-details.svg" alt="" width="81.1746" height="20.9481">
            <img class="hero__brand-lettering" src="<?php inabata_uri(); ?>/assets/images/hero-brand-lettering.svg" alt="INABATA" width="164.827" height="20.9742">
          </span>
        </span>
      </h1>

      <ul class="hero__quick-links">
        <li>
          <a class="hero-link" href="#">
            <img class="hero-link__image" src="<?php inabata_uri(); ?>/assets/images/hero-link-sustainability.png" alt="" width="1000" height="558">
            <span class="hero-link__label">サステナビリティ<br class="u-sp-only">レポート</span>
            <span class="hero-link__icon icon-circle icon-circle--white" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white.svg" alt="" width="10.7071" height="9.93788"></span>
          </a>
        </li>
        <li>
          <a class="hero-link" href="#">
            <img class="hero-link__image" src="<?php inabata_uri(); ?>/assets/images/hero-link-investors.png" alt="" width="1000" height="624">
            <span class="hero-link__label">個人投資家の方へ</span>
            <span class="hero-link__icon icon-circle icon-circle--white" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white.svg" alt="" width="10.7071" height="9.93788"></span>
          </a>
        </li>
      </ul>

      <nav class="audience-nav" aria-label="対象者別メニュー">
        <ul class="audience-nav__list">
          <li>
            <a class="audience-nav__link" href="#">
              <img class="audience-nav__icon" src="<?php inabata_uri(); ?>/assets/images/icon-audience-investors.svg" alt="" width="32" height="32">
              <span class="audience-nav__label"><strong>株主・投資家</strong>の方</span>
            </a>
          </li>
          <li>
            <a class="audience-nav__link" href="#">
              <img class="audience-nav__icon" src="<?php inabata_uri(); ?>/assets/images/icon-audience-partners.svg" alt="" width="32" height="32">
              <span class="audience-nav__label"><strong>お取引先</strong>の方</span>
            </a>
          </li>
          <li>
            <a class="audience-nav__link" href="#">
              <img class="audience-nav__icon" src="<?php inabata_uri(); ?>/assets/images/icon-audience-careers.svg" alt="" width="32" height="32">
              <span class="audience-nav__label"><strong>求職者</strong>の方</span>
            </a>
          </li>
        </ul>
      </nav>
    </section>

    <div class="page-home__body">
      <!-- ===================== news ===================== -->
      <section class="news" aria-labelledby="news-title">
        <div class="l-container">
          <div class="news__header">
            <h2 class="section-heading" id="news-title">
              <span class="section-heading__en">NEWS</span>
              <span class="section-heading__ja">新着情報</span>
            </h2>
            <ul class="news__tabs" aria-label="カテゴリーで絞り込む">
              <li><button class="news__tab" type="button" data-filter="all" aria-pressed="true">すべて</button></li>
              <li><button class="news__tab" type="button" data-filter="announcements" aria-pressed="false">お知らせ</button></li>
              <li><button class="news__tab" type="button" data-filter="press-releases" aria-pressed="false">プレスリリース</button></li>
              <li><button class="news__tab" type="button" data-filter="business" aria-pressed="false">事業紹介</button></li>
              <li><button class="news__tab" type="button" data-filter="ir" aria-pressed="false">IRニュース</button></li>
              <li><button class="news__tab" type="button" data-filter="sustainability" aria-pressed="false">サステナビリティ</button></li>
              <li><button class="news__tab" type="button" data-filter="careers" aria-pressed="false">採用</button></li>
            </ul>
          </div>

          <ul class="news__list" data-news-list aria-live="polite">
            <li class="news__item" data-category="ir">
              <a class="news__link" href="#">
                <span class="news__item-content">
                  <span class="news__item-title">格付け維持のお知らせ</span>
                  <span class="news__item-meta">
                    <time class="news__item-date" datetime="2025-05-11">2025.05.11</time>
                    <span class="news__item-category">IRニュース</span>
                  </span>
                </span>
                <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
              </a>
            </li>
            <li class="news__item" data-category="ir">
              <a class="news__link" href="#" data-type="pdf">
                <span class="news__item-content">
                  <span class="news__item-title">2027年3月期 第1四半期決算短信〔日本基準〕（連結）<span class="u-visually-hidden">（PDF）</span></span>
                  <span class="news__item-meta">
                    <time class="news__item-date" datetime="2025-05-11">2025.05.11</time>
                    <span class="news__item-category">決算短信</span>
                  </span>
                </span>
                <img class="news__item-icon news__item-icon--pdf" src="<?php inabata_uri(); ?>/assets/images/icon-pdf.svg" alt="" width="24" height="24">
              </a>
            </li>
            <li class="news__item" data-category="announcements">
              <a class="news__link" href="#" target="_blank" rel="noopener">
                <span class="news__item-content">
                  <span class="news__item-title">国内グループ会社ノバセル(株) 本社移転のお知らせ<span class="u-visually-hidden">（新しいタブで開きます）</span></span>
                  <span class="news__item-meta">
                    <time class="news__item-date" datetime="2025-05-11">2025.05.11</time>
                    <span class="news__item-category">お知らせ</span>
                  </span>
                </span>
                <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-external-red.svg" alt="" width="15" height="16"></span>
              </a>
            </li>
            <li class="news__item" data-category="sustainability">
              <a class="news__link" href="#">
                <span class="news__item-content">
                  <span class="news__item-title">当社ESGサイトが4年連続で優秀企業に選出</span>
                  <span class="news__item-meta">
                    <time class="news__item-date" datetime="2025-05-11">2025.05.11</time>
                    <span class="news__item-category">サステナビリティ</span>
                  </span>
                </span>
                <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
              </a>
            </li>
            <li class="news__item" data-category="sustainability">
              <a class="news__link" href="#">
                <span class="news__item-content">
                  <span class="news__item-title">令和8年熊本地震被害に対する支援について</span>
                  <span class="news__item-meta">
                    <time class="news__item-date" datetime="2025-05-11">2025.05.11</time>
                    <span class="news__item-category">サステナビリティ</span>
                  </span>
                </span>
                <span class="icon-circle news__item-icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
              </a>
            </li>
          </ul>
          <p class="news__empty" data-news-empty hidden>該当するニュースはありません。</p>

          <div class="section-action">
            <a class="button" href="#">ニュース一覧<svg class="button__icon" width="14.4142" height="13.4142" viewBox="0 0 14.4142 13.4142" fill="none" aria-hidden="true" focusable="false"><path d="M0 6.70711L13 6.70711" stroke="currentColor" stroke-width="2"/><path d="M7 0.707107L13 6.70711L7 12.7071" stroke="currentColor" stroke-width="2"/></svg></a>
          </div>
        </div>
      </section>

      <!-- ===================== business ===================== -->
      <section class="business" aria-labelledby="business-title">
        <div class="business__background" aria-hidden="true">
          <img src="<?php inabata_uri(); ?>/assets/images/business-bg.png" alt="" width="1000" height="553" loading="lazy">
        </div>
        <canvas class="background-pattern" data-line-field data-color="200,16,66" aria-hidden="true"></canvas>

        <div class="l-container">
          <div class="section-intro">
            <h2 class="section-heading" id="business-title">
              <span class="section-heading__en">BUSINESS</span>
              <span class="section-heading__ja">INABATAの事業</span>
            </h2>
            <p class="section-intro__lead">4つの事業が交わり、<br>新しい価値が生まれる。</p>
          </div>

          <ul class="business__grid">
            <li>
              <a class="business-card" href="#">
                <img class="business-card__image" src="<?php inabata_uri(); ?>/assets/images/business-electronics.png" alt="" width="600" height="352" loading="lazy">
                <span class="business-card__overlay business-card__overlay--strong" aria-hidden="true"></span>
                <span class="business-card__body">
                  <span class="business-card__en" lang="en">INFORMATION &amp; ELECTRONICS</span>
                  <h3 class="business-card__title">情報電子</h3>
                </span>
              </a>
            </li>
            <li>
              <a class="business-card" href="#">
                <img class="business-card__image" src="<?php inabata_uri(); ?>/assets/images/business-chemicals.png" alt="" width="600" height="352" loading="lazy">
                <span class="business-card__overlay" aria-hidden="true"></span>
                <span class="business-card__body">
                  <span class="business-card__en" lang="en">CHEMICALS</span>
                  <h3 class="business-card__title">化学品</h3>
                </span>
              </a>
            </li>
            <li>
              <a class="business-card" href="#">
                <img class="business-card__image" src="<?php inabata_uri(); ?>/assets/images/business-life-industry.png" alt="" width="1000" height="545" loading="lazy">
                <span class="business-card__overlay" aria-hidden="true"></span>
                <span class="business-card__body">
                  <span class="business-card__en" lang="en">LIFE INDUSTRY</span>
                  <h3 class="business-card__title">生活産業</h3>
                </span>
              </a>
            </li>
            <li>
              <a class="business-card" href="#">
                <img class="business-card__image" src="<?php inabata_uri(); ?>/assets/images/business-plastics.png" alt="" width="600" height="352" loading="lazy">
                <span class="business-card__overlay" aria-hidden="true"></span>
                <span class="business-card__body">
                  <span class="business-card__en" lang="en">PLASTICS</span>
                  <h3 class="business-card__title">合成樹脂</h3>
                </span>
              </a>
            </li>
          </ul>

          <div class="section-action">
            <a class="button" href="<?php echo esc_url( inabata_business_url() ); ?>">INABATAの事業<svg class="button__icon" width="14.4142" height="13.4142" viewBox="0 0 14.4142 13.4142" fill="none" aria-hidden="true" focusable="false"><path d="M0 6.70711L13 6.70711" stroke="currentColor" stroke-width="2"/><path d="M7 0.707107L13 6.70711L7 12.7071" stroke="currentColor" stroke-width="2"/></svg></a>
          </div>
        </div>
      </section>

      <!-- ===================== journal ===================== -->
      <section class="journal" aria-labelledby="journal-title">
        <canvas class="background-pattern" data-line-field data-color="200,16,66" aria-hidden="true"></canvas>

        <div class="l-container">
          <div class="section-intro">
            <h2 class="section-heading" id="journal-title">
              <span class="section-heading__en">INABATA JOURNAL</span>
              <span class="section-heading__ja">INABATAジャーナル（公式note）</span>
            </h2>
            <p class="section-intro__lead">つなぐ力で、<br>未来の可能性をひらく。</p>
          </div>

          <div class="journal__carousel">
            <img class="journal__note-logo" src="<?php inabata_uri(); ?>/assets/images/journal-note-logo.png" alt="note" width="228" height="50" loading="lazy">
            <ul class="journal__track">
              <li>
                <a class="journal-card" href="#" target="_blank" rel="noopener">
                  <span class="journal-card__image"><img src="<?php inabata_uri(); ?>/assets/images/journal-resin-recycling.png" alt="" width="950" height="633" loading="lazy"></span>
                  <h3 class="journal-card__title">タイで展開する<br>高機能樹脂のリサイクル事業</h3>
                </a>
              </li>
              <li>
                <a class="journal-card" href="#" target="_blank" rel="noopener">
                  <span class="journal-card__image"><img src="<?php inabata_uri(); ?>/assets/images/journal-blueberry-01.png" alt="" width="1518" height="1012" loading="lazy"></span>
                  <h3 class="journal-card__title">カナダと地元の知恵を生かしたブルーベリー栽培</h3>
                </a>
              </li>
              <li>
                <a class="journal-card" href="#" target="_blank" rel="noopener">
                  <span class="journal-card__image"><img src="<?php inabata_uri(); ?>/assets/images/journal-sustainable-fashion.png" alt="" width="997" height="665" loading="lazy"></span>
                  <h3 class="journal-card__title">サステナブルファッション・パートナー会員になりました</h3>
                </a>
              </li>
              <li>
                <a class="journal-card" href="#" target="_blank" rel="noopener">
                  <span class="journal-card__image"><img src="<?php inabata_uri(); ?>/assets/images/journal-blueberry-02.png" alt="" width="982" height="737" loading="lazy"></span>
                  <h3 class="journal-card__title">カナダと地元の知恵を生かしたブルーベリー栽培</h3>
                </a>
              </li>
            </ul>
          </div>

          <div class="section-action">
            <a class="button" href="#" target="_blank" rel="noopener">INABATA JOURNAL（公式note）<svg class="button__icon" width="15" height="16" viewBox="0 0 15 16" fill="none" aria-hidden="true" focusable="false"><path d="M5.29453 3.13441L12.27 3.22996L12.3656 10.2055M2.0499 6.44984L9.0499 6.44984L9.0499 12.09H2.0499L2.0499 6.44984Z" stroke="currentColor"/></svg><span class="u-visually-hidden">（新しいタブで開きます）</span></a>
          </div>
        </div>
      </section>

      <!-- ===================== history ===================== -->
      <section class="history" aria-labelledby="history-title">
        <div class="history__background" aria-hidden="true">
          <img src="<?php inabata_uri(); ?>/assets/images/history-bg.png" alt="" width="1380" height="540" loading="lazy">
        </div>
        <canvas class="background-pattern" data-line-field data-color="255,255,255" aria-hidden="true"></canvas>

        <div class="l-container">
          <div class="section-intro">
            <h2 class="section-heading section-heading--white" id="history-title">
              <span class="section-heading__en">HISTORY</span>
              <span class="section-heading__ja">IKものがたり</span>
            </h2>
            <p class="section-intro__lead">136年の歴史、<br>その先へ広がる可能性。</p>
          </div>
        </div>

        <div class="history__carousel" data-marquee aria-roledescription="カルーセル" aria-label="IKものがたり">
          <div class="history__viewport">
            <ul class="history__track" data-marquee-track>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-at-a-glance.png" alt="" width="690" height="270" loading="lazy">
                  <span class="history-card__title">At a glance / 数字でわかる</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-logo-history.png" alt="" width="560" height="250" loading="lazy">
                  <span class="history-card__title">IKロゴヒストリー</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-founder-archives.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">創業者史料室</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-founder-manga.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">マンガで紐解く創業者の歴史「少年勝太郎」</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-founder-biography.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">稲畑勝太郎君伝</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-great-figures.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">偉人伝</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-inaho-library.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">いなほライブラリー</span>
                </a>
              </li>
              <li class="history__slide">
                <a class="history-card" href="#">
                  <img class="history-card__image" src="<?php inabata_uri(); ?>/assets/images/history-digital-gallery.png" alt="" width="1024" height="401" loading="lazy">
                  <span class="history-card__title">デジタルギャラリー</span>
                </a>
              </li>
            </ul>
          </div>

          <div class="history__controls">
            <div class="history__pagination">
              <p class="history__slide-count" aria-live="off">
                <span class="history__slide-current" data-marquee-current>1</span>
                <span class="history__slide-separator" aria-hidden="true">/</span>
                <span class="u-visually-hidden">枚中</span>
                <span class="history__slide-total" data-marquee-total>8</span>
              </p>
              <div class="history__playback-controls">
                <button class="history__control history__control--prev" type="button" data-marquee-prev aria-label="前のスライド">
                  <img src="<?php inabata_uri(); ?>/assets/images/icon-chevron-prev.svg" alt="" width="10.1213" height="17.4142">
                </button>
                <button class="history__control history__control--toggle" type="button" data-marquee-toggle aria-pressed="false" aria-label="自動スクロールを停止">
                  <span class="history__pause-icon" aria-hidden="true"></span>
                </button>
                <button class="history__control history__control--next" type="button" data-marquee-next aria-label="次のスライド">
                  <img src="<?php inabata_uri(); ?>/assets/images/icon-chevron-next.svg" alt="" width="10.1213" height="17.4142">
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="l-container">
          <div class="section-action">
            <a class="button button--white" href="#">IKものがたり一覧<svg class="button__icon" width="14.4142" height="13.4142" viewBox="0 0 14.4142 13.4142" fill="none" aria-hidden="true" focusable="false"><path d="M0 6.70711L13 6.70711" stroke="currentColor" stroke-width="2"/><path d="M7 0.707107L13 6.70711L7 12.7071" stroke="currentColor" stroke-width="2"/></svg></a>
          </div>
        </div>
      </section>

      <!-- ===================== pickup ===================== -->
      <section class="pickup" aria-labelledby="pickup-title">
        <div class="l-container">
          <h2 class="section-heading section-heading--center-y" id="pickup-title">
            <span class="section-heading__en">PickUp</span>
            <span class="section-heading__ja">注目コンテンツ</span>
          </h2>

          <ul class="pickup__grid">
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/pickup-ir.png" alt="" width="1000" height="624" loading="lazy">
                <span class="pickup-card__title">IR（投資家情報）</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/pickup-sustainability.png" alt="" width="1000" height="563" loading="lazy">
                <span class="pickup-card__title">サステナビリティ</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/pickup-careers.png" alt="" width="1000" height="543" loading="lazy">
                <span class="pickup-card__title">採用情報</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
          </ul>

          <form class="site-search" id="site-search" role="search" action="#" method="get">
            <label class="u-visually-hidden" for="site-search-input">サイト内検索</label>
            <input class="site-search__input" id="site-search-input" type="search" name="q" placeholder="INABATAの「知りたい」を調べる" autocomplete="off">
            <button class="site-search__submit" type="submit" aria-label="検索する">
              <img src="<?php inabata_uri(); ?>/assets/images/icon-search-white-32.svg" alt="" width="32" height="32">
            </button>
          </form>
        </div>
      </section>
    </div>
  </main>

<?php
get_footer();

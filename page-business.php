<?php
/**
 * Template Name: 事業紹介
 * Template for the fixed page "business" (事業紹介). WordPress picks it up for the page
 * with the slug business via page-business.php; it can also be chosen as a page template.
 *
 * @package inabata_wp_theme
 */

get_header();
?>

  <main id="main">
    <!-- ===================== page-hero ===================== -->
    <div class="page-hero">
      <div class="page-hero__heading">
        <img class="page-hero__image" src="<?php inabata_uri(); ?>/assets/images/business/page-hero.png" alt="" width="1000" height="500">
        <div class="page-hero__inner">
          <h1 class="page-hero__title">
            <span class="page-hero__title-en" lang="en">OUR BUSINESS</span>
            <span class="page-hero__title-ja">事業紹介</span>
          </h1>
        </div>
      </div>

      <nav class="breadcrumb" aria-label="パンくずリスト">
        <div class="l-container">
          <ol class="breadcrumb__list">
            <li class="breadcrumb__item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a><img class="breadcrumb__separator" src="<?php inabata_uri(); ?>/assets/images/icon-breadcrumb.svg" alt="" width="8" height="4"></li>
            <li class="breadcrumb__item"><a href="<?php echo esc_url( inabata_business_url() ); ?>" aria-current="page">事業紹介</a><img class="breadcrumb__separator" src="<?php inabata_uri(); ?>/assets/images/icon-breadcrumb.svg" alt="" width="8" height="4"></li>
          </ol>
        </div>
      </nav>
    </div>

    <div class="page-business__body">
      <!-- ===================== business-intro ===================== -->
      <section class="business-intro" aria-labelledby="business-intro-title">
        <div class="l-container">
          <h2 class="business-intro__title" id="business-intro-title">当たり前をつなぐ、未来を紡ぐ。</h2>
          <p class="business-intro__lead">稲畑産業は情報電子、化学品、生活産業、合成樹脂といった事業分野で常に斬新なソリューションやサービスを追求する商社です。1890年の創業以来、高度な専門知識やノウハウに基づくビジネスプランニング、マーケティング、ファイナンス、製造や物流を通し、幅広いニーズに応えるべく努力を続けてきました。これからも多様な機能を組み合わせ、グローバルにお客様の「当たり前」をつなぎ、未来を紡ぐため、全力で動き続けます。</p>
        </div>
      </section>

      <!-- ===================== business-search ===================== -->
      <section class="business-search" aria-labelledby="business-search-title">
        <div class="l-container">
          <h2 class="section-title" id="business-search-title">INABATAの事業を探す</h2>

          <div class="business-search__tabs" data-tabs>
            <div class="business-search__tab-list" role="tablist" aria-label="事業の探し方">
              <button class="business-search__tab" id="business-search-tab-market" type="button" role="tab" aria-selected="true" aria-controls="business-search-panel-market" data-tab><svg class="business-search__tab-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M16.477 12.4808L11.5385 7.54225L16.477 2.604L21.4152 7.54225L16.477 12.4808ZM3.80775 10.8077V3.80775H10.8077V10.8077H3.80775ZM13.1923 20.1923V13.1923H20.1923V20.1923H13.1923ZM3.80775 20.1923V13.1923H10.8077V20.1923H3.80775ZM5.30775 9.30775H9.30775V5.30775H5.30775V9.30775ZM16.502 10.3923L19.327 7.56725L16.502 4.74225L13.677 7.56725L16.502 10.3923ZM14.6923 18.6923H18.6923V14.6923H14.6923V18.6923ZM5.30775 18.6923H9.30775V14.6923H5.30775V18.6923Z" fill="currentColor"/></svg>市場・分野から探す</button>
              <button class="business-search__tab" id="business-search-tab-division" type="button" role="tab" aria-selected="false" aria-controls="business-search-panel-division" tabindex="-1" data-tab><svg class="business-search__tab-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M2.3655 20.577V3.077H11.8653V7.077H21.6345V20.577H2.3655ZM3.86525 19.077H10.3655V16.577H3.86525V19.077ZM3.86525 15.077H10.3655V12.577H3.86525V15.077ZM3.86525 11.077H10.3655V8.577H3.86525V11.077ZM3.86525 7.077H10.3655V4.577H3.86525V7.077ZM11.8653 19.077H20.1348V8.577H11.8653V19.077ZM14.0578 12.577V11.077H17.75V12.577H14.0578ZM14.0578 16.577V15.077H17.75V16.577H14.0578Z" fill="currentColor"/></svg>事業部門から探す</button>
              <button class="business-search__tab" id="business-search-tab-region" type="button" role="tab" aria-selected="false" aria-controls="business-search-panel-region" tabindex="-1" data-tab><svg class="business-search__tab-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M12 21.5C10.6858 21.5 9.45083 21.2507 8.295 20.752C7.13917 20.2533 6.13375 19.5766 5.27875 18.7218C4.42375 17.8669 3.74692 16.8617 3.24825 15.706C2.74942 14.5503 2.5 13.3156 2.5 12.0017C2.5 10.6877 2.74942 9.45267 3.24825 8.2965C3.74692 7.14033 4.42375 6.13467 5.27875 5.2795C6.13375 4.42433 7.13917 3.74725 8.295 3.24825C9.45083 2.74942 10.6858 2.5 12 2.5C13.1897 2.5 14.3192 2.70642 15.3885 3.11925C16.4577 3.53208 17.4115 4.1045 18.25 4.8365C19.0885 5.56867 19.7866 6.43442 20.3443 7.43375C20.9019 8.43308 21.2589 9.51925 21.4153 10.6923C21.1589 10.5603 20.8955 10.4519 20.625 10.3672C20.3545 10.2827 20.0757 10.2187 19.7885 10.175C19.491 8.89933 18.9233 7.76892 18.0855 6.78375C17.2477 5.79842 16.2192 5.06408 15 4.58075V5C15 5.55 14.8042 6.02083 14.4125 6.4125C14.0208 6.80417 13.55 7 13 7H11V9C11 9.28333 10.9042 9.52083 10.7125 9.7125C10.5208 9.90417 10.2833 10 10 10H8V12H14.4327C13.9494 12.527 13.577 13.1217 13.3155 13.7843C13.0538 14.4467 12.923 15.1424 12.923 15.8712C12.923 17.0494 13.1477 17.9856 13.597 18.6798C14.0465 19.3741 14.6507 20.1045 15.4095 20.871C14.8673 21.0788 14.3103 21.2356 13.7383 21.3413C13.1664 21.4471 12.587 21.5 12 21.5ZM11 19.95V18C10.45 18 9.97917 17.8042 9.5875 17.4125C9.19583 17.0208 9 16.55 9 16V15L4.2 10.2C4.15 10.5 4.10417 10.8 4.0625 11.1C4.02083 11.4 4 11.7 4 12C4 14.0167 4.6625 15.7833 5.9875 17.3C7.3125 18.8167 8.98333 19.7 11 19.95ZM19.7885 16.9423C20.0577 16.6731 20.1923 16.3462 20.1923 15.9615C20.1923 15.5768 20.0622 15.2499 19.802 14.9807C19.5417 14.7116 19.2202 14.577 18.8375 14.577C18.4393 14.577 18.1041 14.7116 17.8318 14.9807C17.5593 15.2499 17.423 15.5768 17.423 15.9615C17.423 16.3462 17.5577 16.6731 17.827 16.9423C18.0962 17.2116 18.4231 17.3462 18.8078 17.3462C19.1922 17.3462 19.5192 17.2116 19.7885 16.9423ZM18.8078 21.5C18.7577 21.5 18.6308 21.4179 18.427 21.2538L18.3372 21.0893C18.0086 20.4937 17.5852 19.9709 17.067 19.5207C16.5487 19.0704 16.1039 18.5628 15.7327 17.998C15.5186 17.684 15.3622 17.347 15.2635 16.987C15.1648 16.627 15.1155 16.2555 15.1155 15.8725C15.1155 14.8613 15.4751 14.0096 16.1943 13.3173C16.9134 12.6249 17.7846 12.2788 18.8078 12.2788C19.8307 12.2788 20.7018 12.6243 21.421 13.3155C22.1403 14.0065 22.5 14.8588 22.5 15.8723C22.5 16.2561 22.4507 16.6278 22.352 16.9875C22.2532 17.3472 22.0968 17.684 21.8827 17.998C21.5114 18.5628 21.0667 19.0704 20.5485 19.5207C20.0303 19.9709 19.6068 20.4937 19.278 21.0893L19.1885 21.2538C19.1552 21.3308 19.1042 21.391 19.0355 21.4345C18.967 21.4782 18.8911 21.5 18.8078 21.5Z" fill="currentColor"/></svg>エリアから探す</button>
            </div>
          </div>

          <div class="business-search__panels">
            <div class="business-search__panel" id="business-search-panel-market" role="tabpanel" aria-labelledby="business-search-tab-market" data-tab-panel>
              <ul class="business-search__grid">
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-semiconductors.jpg" alt="" width="1000" height="667" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">半導体・電子部品</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-display-optics.jpg" alt="" width="600" height="352" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">ディスプレイ・光学</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-automotive.jpg" alt="" width="1000" height="558" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">自動車・モビリティ・EV</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-home-appliances.png" alt="" width="512" height="369" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">家電・OA機器</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-environment.jpg" alt="" width="1000" height="560" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">環境・リサイクル・資源循環</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-paints.jpg" alt="" width="600" height="352" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">塗料・インキ・接着剤</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-packaging.jpg" alt="" width="600" height="352" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">包装・パッケージング</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-food.jpg" alt="" width="1000" height="667" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">食品・農産物・水産物</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
                <li>
                  <a class="search-card" href="#">
                    <span class="search-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/search-pharma.jpg" alt="" width="1000" height="558" loading="lazy"></span>
                    <span class="search-card__content">
                      <h3 class="search-card__title">医薬品・ライフサイエンス</h3>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                  </a>
                </li>
              </ul>
            </div>
            <div class="business-search__panel" id="business-search-panel-division" role="tabpanel" aria-labelledby="business-search-tab-division" data-tab-panel hidden>
              <div class="business-search__placeholder">内容未定</div>
            </div>
            <div class="business-search__panel" id="business-search-panel-region" role="tabpanel" aria-labelledby="business-search-tab-region" data-tab-panel hidden>
              <div class="business-search__placeholder">内容未定</div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== pickup ===================== -->
      <section class="pickup pickup--sub" aria-labelledby="pickup-title">
        <div class="l-container">
          <h2 class="section-title" id="pickup-title">注目コンテンツ</h2>

          <ul class="pickup__grid">
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/business/pickup-everyday-life.png" alt="" width="901" height="1024" loading="lazy">
                <span class="pickup-card__title">こんなところにもINABATA</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/business/pickup-manufacturing.png" alt="" width="1000" height="563" loading="lazy">
                <span class="pickup-card__title">製造加工・研究開発拠点</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
            <li>
              <a class="pickup-card" href="#">
                <img class="pickup-card__image" src="<?php inabata_uri(); ?>/assets/images/business/pickup-growth-strategy.png" alt="" width="1000" height="543" loading="lazy">
                <span class="pickup-card__title"><span lang="en">New Challenge 2026</span><br>セグメント別成長戦略</span>
                <span class="pickup-card__icon" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-white-32.svg" alt="" width="14.4142" height="13.4142"></span>
              </a>
            </li>
          </ul>
        </div>
      </section>

      <!-- ===================== journal ===================== -->
      <section class="journal journal--sub" aria-labelledby="journal-title">
        <div class="l-container">
          <h2 class="section-title" id="journal-title">INABATAジャーナル（公式note）</h2>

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
        </div>
      </section>

      <!-- ===================== business-network ===================== -->
      <section class="business-network" aria-labelledby="business-network-title">
        <div class="business-network__background" aria-hidden="true">
          <img src="<?php inabata_uri(); ?>/assets/images/business/network-bg.png" alt="" width="1024" height="615" loading="lazy">
        </div>
        <div class="l-container">
          <h2 class="section-title" id="business-network-title">INABATAの事業体制・拠点</h2>

          <div class="business-network__content">
            <section class="business-divisions" aria-labelledby="business-divisions-title">
              <h3 class="sub-title" id="business-divisions-title">事業本部一覧</h3>
              <ul class="business-divisions__list">
              <li class="business-divisions__group">
                <h4 class="business-divisions__group-heading">
                  <img class="business-divisions__group-icon" src="<?php inabata_uri(); ?>/assets/images/business/icon-division-electronics.svg" alt="" width="40" height="40" loading="lazy">
                  情報電子
                </h4>
                <ul class="business-divisions__links">
                  <li><a class="business-divisions__link" href="#">情報電子第一本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                  <li><a class="business-divisions__link" href="#">情報電子第二本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                  <li><a class="business-divisions__link" href="#">情報電子第三本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                </ul>
              </li>
              <li class="business-divisions__group">
                <h4 class="business-divisions__group-heading">
                  <img class="business-divisions__group-icon" src="<?php inabata_uri(); ?>/assets/images/business/icon-division-plastics.svg" alt="" width="40" height="40" loading="lazy">
                  合成樹脂
                </h4>
                <ul class="business-divisions__links">
                  <li><a class="business-divisions__link" href="#">合成樹脂第一本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                  <li><a class="business-divisions__link" href="#">合成樹脂第二本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                  <li><a class="business-divisions__link" href="#">コンパウンド統括室<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                </ul>
              </li>
              <li class="business-divisions__group">
                <h4 class="business-divisions__group-heading">
                  <img class="business-divisions__group-icon" src="<?php inabata_uri(); ?>/assets/images/business/icon-division-chemicals.svg" alt="" width="40" height="40" loading="lazy">
                  化学品本部
                </h4>
                <ul class="business-divisions__links">
                  <li><a class="business-divisions__link" href="#">化学品本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                </ul>
              </li>
              <li class="business-divisions__group">
                <h4 class="business-divisions__group-heading">
                  <img class="business-divisions__group-icon" src="<?php inabata_uri(); ?>/assets/images/business/icon-division-life.svg" alt="" width="40" height="40" loading="lazy">
                  生活産業
                </h4>
                <ul class="business-divisions__links">
                  <li><a class="business-divisions__link" href="#">生活産業本部<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a></li>
                </ul>
              </li>
              </ul>
            </section>

            <section class="business-regions" aria-labelledby="business-regions-title">
              <h3 class="sub-title" id="business-regions-title">エリア別一覧</h3>
              <ul class="business-regions__list">
              <li>
                <a class="region-card" href="#">
                  <span class="region-card__content">
                    <span class="region-card__heading">
                      <h4 class="region-card__title">東南アジア／インド／オーストラリア</h4>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                    <span class="region-card__description">域内に11の製造加工拠点を有し、<br>各事業におけるビジネス拡大に注力しています</span>
                  </span>
                  <span class="region-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/region-southeast-asia.jpg" alt="" width="690" height="270" loading="lazy"></span>
                </a>
              </li>
              <li>
                <a class="region-card" href="#">
                  <span class="region-card__content">
                    <span class="region-card__heading">
                      <h4 class="region-card__title">北東アジア</h4>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                    <span class="region-card__description">中国、台湾、韓国の20都市を結ぶネットワークを生かし、稲畑産業の中核事業を発展させています。</span>
                  </span>
                  <span class="region-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/region-northeast-asia.jpg" alt="" width="690" height="270" loading="lazy"></span>
                </a>
              </li>
              <li>
                <a class="region-card" href="#">
                  <span class="region-card__content">
                    <span class="region-card__heading">
                      <h4 class="region-card__title">米州</h4>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                    <span class="region-card__description">米国、メキシコでの展開に加え、ブラジルを中心とした南米事業の拡大に取り組んでいます。</span>
                  </span>
                  <span class="region-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/region-americas.jpg" alt="" width="690" height="270" loading="lazy"></span>
                </a>
              </li>
              <li>
                <a class="region-card" href="#">
                  <span class="region-card__content">
                    <span class="region-card__heading">
                      <h4 class="region-card__title">欧州／トルコ</h4>
                      <span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span>
                    </span>
                    <span class="region-card__description">化学品、エネルギー、自動車、ライフサイエンスなど独自の機動力を生かした事業を展開しています。</span>
                  </span>
                  <span class="region-card__image"><img src="<?php inabata_uri(); ?>/assets/images/business/region-europe.jpg" alt="" width="690" height="270" loading="lazy"></span>
                </a>
              </li>
              </ul>
            </section>
          </div>
        </div>
      </section>
    </div>
  </main>

<?php
get_footer();

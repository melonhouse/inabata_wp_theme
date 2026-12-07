<?php
/**
 * Site header (shared by every page): <head>, skip link, global navigation, mega menus, SP menu.
 * The top page uses the transparent header; other pages start with the solid one.
 *
 * @package inabata_wp_theme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="skip-link" href="#main">本文へスキップ</a>

  <!-- ===================== site-header ===================== -->
  <header class="<?php echo esc_attr( is_front_page() ? 'site-header' : 'site-header site-header--solid' ); ?>" data-header>
    <div class="site-header__inner">
      <div class="site-header__bar">
        <a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="稲畑産業株式会社 トップページ">
          <span class="logo logo--white">
            <img class="logo__mark" src="<?php inabata_uri(); ?>/assets/images/logo-white-mark.svg" alt="" width="99.922" height="8.24856">
            <img class="logo__tagline" src="<?php inabata_uri(); ?>/assets/images/logo-white-tagline.svg" alt="" width="100" height="6.63423">
          </span>
          <span class="logo logo--color">
            <img class="logo__mark" src="<?php inabata_uri(); ?>/assets/images/logo-color-mark.svg" alt="" width="99.922" height="8.24856">
            <img class="logo__tagline" src="<?php inabata_uri(); ?>/assets/images/logo-color-tagline.svg" alt="" width="100" height="6.63423">
          </span>
        </a>

        <div class="site-header__actions">
          <nav class="global-nav" aria-label="グローバルナビゲーション">
            <ul class="global-nav__list">
              <li class="global-nav__item">
                <button class="global-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-company">企業情報<span class="icon-toggle" aria-hidden="true"></span></button>
              </li>
              <li class="global-nav__item">
                <button class="global-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-business">事業紹介<span class="icon-toggle" aria-hidden="true"></span></button>
              </li>
              <li class="global-nav__item">
                <button class="global-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-ir">IR（投資家情報）<span class="icon-toggle" aria-hidden="true"></span></button>
              </li>
              <li class="global-nav__item">
                <button class="global-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-sustainability">サステナビリティ<span class="icon-toggle" aria-hidden="true"></span></button>
              </li>
              <li class="global-nav__item">
                <button class="global-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-history">IKものがたり<span class="icon-toggle" aria-hidden="true"></span></button>
              </li>
              <li class="global-nav__item">
                <a class="global-nav__link" href="#">採用情報</a>
              </li>
            </ul>
          </nav>

          <div class="site-header__utilities">
            <ul class="language-switcher" aria-label="言語切替">
              <li><a class="language-switcher__link" href="#" lang="ja" aria-current="true">JP</a></li>
              <li><a class="language-switcher__link" href="#" lang="en">EN</a></li>
              <li><a class="language-switcher__link" href="#" lang="zh">CN</a></li>
            </ul>
            <a class="site-header__search" href="#site-search" aria-label="サイト内検索">
              <svg class="site-header__search-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M20.5 18.4307L16.3301 14.294C17.1144 13.224 17.5781 11.908 17.5781 10.4867C17.5781 6.91 14.6447 4 11.0387 4C7.43334 4 4.5 6.91 4.5 10.4867C4.5 14.064 7.43334 16.9733 11.0387 16.9733C12.4056 16.9733 13.675 16.5553 14.726 15.8413L18.9181 20L20.5 18.4307ZM6.41793 10.4867C6.41793 7.95867 8.4911 5.902 11.0394 5.902C13.5877 5.902 15.6608 7.95867 15.6608 10.4867C15.6608 13.0147 13.5877 15.0713 11.0394 15.0713C8.49042 15.0713 6.41793 13.0147 6.41793 10.4867Z" fill="currentColor"/></svg>
            </a>
          </div>

          <a class="site-header__contact" href="#">お問い合わせ</a>
        </div>

        <button class="site-header__menu-toggle" type="button" aria-expanded="false" aria-controls="sp-menu" aria-label="メニューを開く">
          <span class="site-header__menu-line"></span>
          <span class="site-header__menu-line"></span>
        </button>
      </div>

      <!-- mega-menu -->
      <div class="mega-menu" id="mega-company" data-mega>
        <div class="mega-menu__inner">
          <a class="mega-menu__overview-link" href="#">企業情報<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a>
          <div class="mega-menu__content">
            <ul class="mega-menu__link-grid">
              <li><a class="mega-menu__link" href="#">社長メッセージ</a></li>
              <li><a class="mega-menu__link" href="#">経営理念</a></li>
              <li><a class="mega-menu__link" href="#">会社概要・所在地</a></li>
              <li><a class="mega-menu__link" href="#">役員・組織図</a></li>
              <li><a class="mega-menu__link" href="#">会社沿革</a></li>
              <li><a class="mega-menu__link" href="#">グローバルネットワーク</a></li>
              <li><a class="mega-menu__link" href="#">数字でわかる（At a glance）</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mega-menu" id="mega-business" data-mega>
        <div class="mega-menu__inner">
          <a class="mega-menu__overview-link" href="<?php echo esc_url( inabata_business_url() ); ?>">事業紹介<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a>
          <div class="mega-menu__content">
            <ul class="mega-menu__link-grid">
              <li><a class="mega-menu__link" href="#">こんなところにも稲畑産業</a></li>
              <li><a class="mega-menu__link" href="#">情報電子第一本部</a></li>
              <li><a class="mega-menu__link" href="#">情報電子第二本部</a></li>
              <li><a class="mega-menu__link" href="#">情報電子第三本部</a></li>
              <li><a class="mega-menu__link" href="#">化学品本部</a></li>
              <li><a class="mega-menu__link" href="#">生活産業本部</a></li>
              <li><a class="mega-menu__link" href="#">コンパウンド統括室</a></li>
              <li><a class="mega-menu__link" href="#">合成樹脂第二本部</a></li>
              <li><a class="mega-menu__link" href="#">東南アジア／インド／オーストラリア</a></li>
              <li><a class="mega-menu__link" href="#">北東アジア</a></li>
              <li><a class="mega-menu__link" href="#">米州</a></li>
              <li><a class="mega-menu__link" href="#">欧州／トルコ</a></li>
              <li><a class="mega-menu__link" href="#">日本</a></li>
              <li><a class="mega-menu__link" href="#">セグメント成長戦略</a></li>
              <li><a class="mega-menu__link" href="#">製造加工・研究開発拠点</a></li>
              <li><a class="mega-menu__link" href="#">いなほライブラリー</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mega-menu" id="mega-ir" data-mega>
        <div class="mega-menu__inner">
          <a class="mega-menu__overview-link" href="#">IR （投資家向け情報）<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a>
          <div class="mega-menu__content">
            <ul class="mega-menu__link-grid">
              <li><a class="mega-menu__link" href="#">IR NEWS</a></li>
              <li><a class="mega-menu__link" href="#">経営方針</a></li>
              <li><a class="mega-menu__link" href="#">業績・財務情報</a></li>
              <li><a class="mega-menu__link" href="#">IRライブラリ</a></li>
              <li><a class="mega-menu__link" href="#">IRイベント</a></li>
              <li><a class="mega-menu__link" href="#">株式情報</a></li>
              <li><a class="mega-menu__link" href="#">個人投資家のみなさまへ</a></li>
            </ul>
            <ul class="mega-menu__featured-links">
              <li>
                <a class="mega-menu-card" href="#">
                  <img class="mega-menu-card__image" src="<?php inabata_uri(); ?>/assets/images/mega-ir-stock.png" alt="" width="1000" height="449" loading="lazy">
                  <span class="mega-menu-card__label">株式情報</span>
                </a>
              </li>
              <li>
                <a class="mega-menu-card" href="#">
                  <img class="mega-menu-card__image" src="<?php inabata_uri(); ?>/assets/images/mega-ir-individual.png" alt="" width="1000" height="667" loading="lazy">
                  <span class="mega-menu-card__label">個人投資家のみなさまへ</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mega-menu" id="mega-sustainability" data-mega>
        <div class="mega-menu__inner">
          <a class="mega-menu__overview-link" href="#">サステナビリティ<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a>
          <div class="mega-menu__content">
            <ul class="mega-menu__link-grid">
              <li><a class="mega-menu__link" href="#">トップメッセージ</a></li>
              <li><a class="mega-menu__link" href="#">稲畑産業グループのサステナビリティ</a></li>
              <li><a class="mega-menu__link" href="#">環境</a></li>
              <li><a class="mega-menu__link" href="#">社会</a></li>
              <li><a class="mega-menu__link" href="#">ガバナンス</a></li>
              <li><a class="mega-menu__link" href="#">サステナビリティデータ</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mega-menu" id="mega-history" data-mega>
        <div class="mega-menu__inner">
          <a class="mega-menu__overview-link" href="#">IKものがたり<span class="icon-circle" aria-hidden="true"><img src="<?php inabata_uri(); ?>/assets/images/icon-arrow-circle-red.svg" alt="" width="10.7071" height="9.93788"></span></a>
          <div class="mega-menu__content">
            <ul class="mega-menu__link-grid">
              <li><a class="mega-menu__link" href="#">IKロゴヒストリー</a></li>
              <li><a class="mega-menu__link" href="#">創業者史料室</a></li>
              <li><a class="mega-menu__link" href="#">マンガで紐解く創業者の歴史「少年勝太郎」</a></li>
              <li><a class="mega-menu__link" href="#">稲畑勝太郎君伝</a></li>
              <li><a class="mega-menu__link" href="#">偉人伝</a></li>
              <li><a class="mega-menu__link" href="#">デジタルギャラリー</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- SP menu (accordion is built from the mega-menu by main.js) -->
    <div class="sp-menu" id="sp-menu" data-sp-menu>
      <nav class="sp-menu__nav" aria-label="グローバルナビゲーション（モバイル）">
        <ul class="sp-menu__list" data-sp-menu-list></ul>
      </nav>
      <div class="sp-menu__footer">
        <a class="sp-menu__contact" href="#">お問い合わせ</a>
        <ul class="sp-menu__language" aria-label="言語切替">
          <li><a href="#" lang="ja" aria-current="true">JP</a></li>
          <li><a href="#" lang="en">EN</a></li>
          <li><a href="#" lang="zh">CN</a></li>
        </ul>
      </div>
    </div>
  </header>

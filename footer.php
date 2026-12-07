<?php
/**
 * Site footer (shared by every page): breadcrumb + footer.
 *
 * @package inabata_wp_theme
 */
?>

  <!-- ===================== footer ===================== -->
  <nav class="breadcrumb" aria-label="<?php echo esc_attr( is_front_page() ? 'パンくずリスト' : 'パンくずリスト（フッター）' ); ?>">
    <div class="l-container">
      <ol class="breadcrumb__list">
        <?php foreach ( inabata_breadcrumb() as $i => $crumb ) : ?>
        <li class="breadcrumb__item"><a href="<?php echo esc_url( $crumb['url'] ); ?>"<?php echo $crumb['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $crumb['label'] ); ?></a><img class="breadcrumb__separator" src="<?php inabata_uri(); ?>/assets/images/icon-breadcrumb.svg" alt="" width="8" height="4"></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </nav>

  <footer class="site-footer">
    <div class="l-container">
      <div class="site-footer__main">
        <div class="site-footer__company">
          <a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="稲畑産業株式会社 トップページ">
            <span class="logo logo--footer">
              <img class="logo__mark" src="<?php inabata_uri(); ?>/assets/images/logo-footer-mark.svg" alt="" width="239.813" height="19.5361" loading="lazy">
              <img class="logo__tagline" src="<?php inabata_uri(); ?>/assets/images/logo-footer-tagline.svg" alt="" width="240" height="15.7127" loading="lazy">
            </span>
          </a>
          <p class="site-footer__name">稲畑産業株式会社<span lang="en">INABATA &amp; Co., Ltd.</span></p>
        </div>

        <nav class="footer-nav" aria-label="サイトマップ">
          <div class="footer-nav__column">
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">企業情報</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">社長メッセージ</a></li>
                <li><a href="#">経営理念</a></li>
                <li><a href="#">会社概要・所在地</a></li>
                <li><a href="#">役員・組織図</a></li>
                <li><a href="#">会社沿革</a></li>
                <li><a href="#">グローバルネットワーク</a></li>
                <li><a href="#">数字でわかる（At a glance）</a></li>
              </ul>
            </div>
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="<?php echo esc_url( inabata_business_url() ); ?>">事業紹介</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">こんなところにも稲畑産業</a></li>
                <li><a href="#">情報電子第一本部</a></li>
                <li><a href="#">情報電子第二本部</a></li>
                <li><a href="#">情報電子第三本部</a></li>
                <li><a href="#">化学品本部</a></li>
                <li><a href="#">生活産業本部</a></li>
                <li><a href="#">コンパウンド統括室</a></li>
                <li><a href="#">合成樹脂第二本部</a></li>
                <li><a href="#">東南アジア／インド／オーストラリア</a></li>
                <li><a href="#">北東アジア</a></li>
                <li><a href="#">米州</a></li>
                <li><a href="#">欧州／トルコ</a></li>
                <li><a href="#">日本</a></li>
                <li><a href="#">セグメント成長戦略</a></li>
                <li><a href="#">製造加工・研究開発拠点</a></li>
                <li><a href="#">いなほライブラリー</a></li>
              </ul>
            </div>
          </div>
          <div class="footer-nav__column">
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">IR （投資家向け情報）</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">経営方針</a></li>
                <li><a href="#">業績・財務情報</a></li>
                <li><a href="#">IRライブラリ</a></li>
                <li><a href="#">IRイベント</a></li>
                <li><a href="#">株式情報</a></li>
                <li><a href="#">個人投資家のみなさまへ</a></li>
              </ul>
            </div>
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">サステナビリティ</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">トップメッセージ</a></li>
                <li><a href="#">稲畑産業グループのサステナビリティ</a></li>
                <li><a href="#">環境</a></li>
                <li><a href="#">社会</a></li>
                <li><a href="#">ガバナンス</a></li>
                <li><a href="#">サステナビリティデータ</a></li>
              </ul>
            </div>
          </div>
          <div class="footer-nav__column">
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">IKものがたり</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">IKロゴヒストリー</a></li>
                <li><a href="#">創業者史料室</a></li>
                <li><a href="#">マンガで紐解く創業者の歴史「少年勝太郎」</a></li>
                <li><a href="#">稲畑勝太郎君伝</a></li>
                <li><a href="#">偉人伝</a></li>
                <li><a href="#">デジタルギャラリー</a></li>
              </ul>
            </div>
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">採用情報</a></h2>
              <ul class="footer-nav__list">
                <li><a href="#">新卒採用情報</a></li>
                <li><a href="#">キャリア採用情報</a></li>
              </ul>
            </div>
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">最新情報</a></h2>
            </div>
            <div class="footer-nav__group">
              <h2 class="footer-nav__heading"><a href="#">お問い合わせ</a></h2>
            </div>
          </div>
        </nav>
      </div>

      <div class="site-footer__bottom">
        <ul class="site-footer__policies">
          <li><a href="#">個人情報保護方針</a></li>
          <li><a href="#">個人情報の取扱いについて</a></li>
          <li><a href="#">Cookieポリシー</a></li>
          <li><a href="#">サイトポリシー</a></li>
        </ul>
        <p class="site-footer__copyright"><small>&copy; Copyright INABATA &amp; Co., Ltd.2018 All rights reserved.</small></p>
      </div>
    </div>
  </footer>
  <?php wp_footer(); ?>
</body>
</html>

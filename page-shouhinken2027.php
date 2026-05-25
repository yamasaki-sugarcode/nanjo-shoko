<?php
/*
Template Name: 商品券特設ページ
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>南城市ハートのまち商品券｜取扱店舗一覧</title>
	<meta name="description" content="南城市ハートのまち商品券が使える店舗一覧ページです。商品券の種類・カテゴリ・店舗名・住所から利用可能な店舗を検索できます。">
	<meta name="robots" content="noindex, nofollow">


	<?php wp_head(); ?>
</head>
<body <?php body_class('shouhinken2026-page'); ?>>

<?php
$ticket   = isset($_GET['ticket']) ? sanitize_text_field($_GET['ticket']) : '';
$category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '';
$keyword  = isset($_GET['keyword']) ? sanitize_text_field($_GET['keyword']) : '';

$meta_query = array('relation' => 'AND');

if (!empty($ticket)) {
	$meta_query[] = array(
		'key'     => 'ticket_type',
		'value'   => '"' . $ticket . '"',
		'compare' => 'LIKE'
	);
}

if (!empty($category)) {
	$meta_query[] = array(
		'key'     => 'shop_category',
		'value'   => $category,
		'compare' => '='
	);
}

$keyword_meta_query = array();
if (!empty($keyword)) {
	$keyword_meta_query = array(
		'relation' => 'OR',
		array(
			'key'     => 'shop_address',
			'value'   => $keyword,
			'compare' => 'LIKE'
		),
		array(
			'key'     => 'shop_message',
			'value'   => $keyword,
			'compare' => 'LIKE'
		),
	);
}

$args = array(
	'post_type'      => 'shouhinken_shop',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
);

if (!empty($keyword)) {
	$args['s'] = $keyword;
}

if (!empty($ticket) || !empty($category) || !empty($keyword_meta_query)) {
	if (!empty($keyword_meta_query)) {
		$meta_query[] = $keyword_meta_query;
	}
	$args['meta_query'] = $meta_query;
}

$shops_query = new WP_Query($args);
$found_count = $shops_query->found_posts;

$category_labels = array(
	'inshoku'            => '飲食',
	'super_convenience'  => 'スーパー・コンビニ',
	'stay'               => '宿泊',
	'gas_station'        => 'ガソリンスタンド',
	'sozai_sweets'       => '惣菜・スイーツ',
	'foods'              => '食料品等',
	'others'             => '家電・自動車・その他',
);

$theme_uri = get_template_directory_uri();
?>

<!-- loading -->
<div class="shouhinken-loading" id="shouhinken-loading">
	<div class="shouhinken-loading__inner">
		<img
			src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/load-nanji.gif"
			alt="読み込み中"
			width="190"
			height="216"
		>
	</div>
</div>

<main class="shouhinken-page" id="shouhinken-top">

	<!-- sec1 -->
	<section class="shouhinken-mv">
		<picture>
			<source media="(max-width: 767px)" srcset="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/MV_sp.webp">
			<img
				src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/MV_pc.webp"
				alt="南城市ハートのまち商品券"
				width="1920"
				height="829"
				class="shouhinken-mv__image"
			>
		</picture>
	</section>

	<!-- sec2 -->
	<section class="shouhinken-intro">
		<div class="shouhinken-container">
			<p class="shouhinken-intro__text">
				昨今の物価高騰の影響を受けている南城市民の皆様や市内事業者を応援し、<br>
				地域のお店をもっと身近に利用していただくための商品券です。</p>
			<p class="shouhinken-intro__text">このページでは、商品券をご利用いただける店舗を検索できます。</p>
		</div>
	</section>

	<!-- sec3 -->
	<section class="shouhinken-entry">
		<div class="shouhinken-container">
			<a href="https://nanjo-shoko.jp/news/n-5146/" class="shouhinken-entry__btn shouhinken-btn">
				加盟店は随時募集中！申込はこちら
				<img
					src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/link.svg"
					alt=""
					width="20"
					height="20"
					class="shouhinken-entry__icon"
				>
			</a>
		</div>
	</section>

	<div class="shouhinken-heart-bg">
		<!-- sec4 -->
		<section class="shouhinken-search">
			<div class="shouhinken-container">
				<div class="shouhinken-search__box">
					<div class="shouhinken-search__title">
						<img
							src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/search_title.webp"
							alt="加盟店を探す"
							width="286"
							height="120"
						>
					</div>

					<form method="get" action="<?php echo esc_url(get_permalink()); ?>" class="shouhinken-search__form">

						<div class="shouhinken-search__row shouhinken-search__row--top">
							<div class="shouhinken-search__group shouhinken-search__group--ticket">
								<p class="shouhinken-search__label">利用できる商品券から探す</p>
								<div class="shouhinken-search__toggle">
									<label class="shouhinken-search__toggle-item">
										<input type="radio" name="ticket" value="" <?php checked($ticket, ''); ?>>
										<span>すべて</span>
									</label>
									<label class="shouhinken-search__toggle-item">
										<input type="radio" name="ticket" value="common" <?php checked($ticket, 'common'); ?>>
										<span>共通券</span>
									</label>
									<label class="shouhinken-search__toggle-item">
										<input type="radio" name="ticket" value="ouen" <?php checked($ticket, 'ouen'); ?>>
										<span>応援券</span>
									</label>
								</div>
							</div>

							<div class="shouhinken-search__group shouhinken-search__group--category">
								<label for="category" class="shouhinken-search__label">カテゴリから探す</label>
								<select name="category" id="category" class="shouhinken-search__select">
									<option value="">すべてのカテゴリ</option>
									<option value="inshoku" <?php selected($category, 'inshoku'); ?>>飲食</option>
									<option value="super_convenience" <?php selected($category, 'super_convenience'); ?>>スーパー・コンビニ</option>
									<option value="stay" <?php selected($category, 'stay'); ?>>宿泊</option>
									<option value="gas_station" <?php selected($category, 'gas_station'); ?>>ガソリンスタンド</option>
									<option value="sozai_sweets" <?php selected($category, 'sozai_sweets'); ?>>惣菜・スイーツ</option>
									<option value="foods" <?php selected($category, 'foods'); ?>>食料品等</option>
									<option value="others" <?php selected($category, 'others'); ?>>家電・自動車・その他</option>
								</select>
							</div>
						</div>

						<div class="shouhinken-search__row shouhinken-search__row--keyword">
							<div class="shouhinken-search__group shouhinken-search__group--keyword">
								<label for="keyword" class="shouhinken-search__label">フリーワードで探す</label>
								<input
									type="text"
									name="keyword"
									id="keyword"
									class="shouhinken-search__input"
									placeholder="例）店舗名や地域を入力"
									value="<?php echo esc_attr($keyword); ?>"
								>
							</div>
						</div>

						<div class="shouhinken-search__actions">
							<button type="submit" class="shouhinken-search__btn shouhinken-search__btn--submit shouhinken-btn">検 索</button>
							<a href="<?php echo esc_url(get_permalink()); ?>" class="shouhinken-search__btn shouhinken-search__btn--clear">条件をクリア</a>
						</div>
					</form>
				</div>

				<div class="shouhinken-search__result">
					<?php if ($found_count > 0) : ?>
						<p class="shouhinken-search__count"><?php echo esc_html($found_count); ?>件の店舗が見つかりました。</p>
					<?php else : ?>
						<p class="shouhinken-search__count">該当する店舗が見つかりませんでした。</p>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<!-- sec5 -->
		<section class="shouhinken-list">
			<div class="shouhinken-container">

				<?php if ($shops_query->have_posts()) : ?>

					<!-- PC table -->
					<div class="shouhinken-list__pc">
						<div class="shouhinken-table-wrap">
							<table class="shouhinken-table">
								<thead class="shouhinken-table__head">
									<tr class="shouhinken-table__head-row">
										<th class="shouhinken-table__th shouhinken-table__th--name">店舗名</th>
										<th class="shouhinken-table__th shouhinken-table__th--category">カテゴリ</th>
										<th class="shouhinken-table__th shouhinken-table__th--ticket">商品券</th>
										<th class="shouhinken-table__th shouhinken-table__th--address">住所</th>
										<th class="shouhinken-table__th shouhinken-table__th--tel">電話番号</th>
										<th class="shouhinken-table__th shouhinken-table__th--message">メッセージ</th>
									</tr>
								</thead>
								<tbody class="shouhinken-table__body">
									<?php
									while ($shops_query->have_posts()) :
										$shops_query->the_post();

										$post_id       = get_the_ID();
										$ticket_types  = get_post_meta($post_id, 'ticket_type', true);
										$shop_category = get_post_meta($post_id, 'shop_category', true);
										$shop_address  = get_post_meta($post_id, 'shop_address', true);
										$shop_map_url  = get_post_meta($post_id, 'shop_map_url', true);
										$shop_tel      = get_post_meta($post_id, 'shop_tel', true);
										$shop_message  = get_post_meta($post_id, 'shop_message', true);

										if (!is_array($ticket_types)) {
											$ticket_types = array();
										}
									?>
										<tr class="shouhinken-table__row">
											<td class="shouhinken-table__td shouhinken-table__td--name">
												<?php the_title(); ?>
											</td>

											<td class="shouhinken-table__td shouhinken-table__td--category">
												<?php echo isset($category_labels[$shop_category]) ? esc_html($category_labels[$shop_category]) : ''; ?>
											</td>

											<td class="shouhinken-table__td shouhinken-table__td--ticket">
												<div class="shouhinken-ticket-icons">
													<?php if (in_array('common', $ticket_types)) : ?>
														<span class="shouhinken-ticket-icons__item shouhinken-ticket-icons__item--common">
															<img
																src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/badge_pink.webp"
																alt="共通券"
																width="23"
																height="23"
															>
														</span>
													<?php endif; ?>

													<?php if (in_array('ouen', $ticket_types)) : ?>
														<span class="shouhinken-ticket-icons__item shouhinken-ticket-icons__item--ouen">
															<img
																src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/badge_blue.webp"
																alt="応援券"
																width="24"
																height="23"
															>
														</span>
													<?php endif; ?>
												</div>
											</td>

											<td class="shouhinken-table__td shouhinken-table__td--address">
												<span class="shouhinken-table__address-text"><?php echo esc_html($shop_address); ?></span>
												<?php if (!empty($shop_map_url)) : ?>
													<a
														href="<?php echo esc_url($shop_map_url); ?>"
														target="_blank"
														rel="noopener noreferrer"
														class="shouhinken-table__map-link"
														aria-label="GoogleMapで見る"
													>
														<img
															src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/map.svg"
															alt="地図を見る"
															width="45"
															height="20"
														>
													</a>
												<?php endif; ?>
											</td>

											<td class="shouhinken-table__td shouhinken-table__td--tel">
												<?php echo esc_html($shop_tel); ?>
											</td>

											<td class="shouhinken-table__td shouhinken-table__td--message">
												<?php echo esc_html($shop_message); ?>
											</td>
										</tr>
									<?php endwhile; ?>
								</tbody>
							</table>
						</div>
					</div>

					<?php wp_reset_postdata(); ?>

					<!-- SP card -->
					<div class="shouhinken-list__sp">
						<?php
						$shops_query_sp = new WP_Query($args);
						if ($shops_query_sp->have_posts()) :
							while ($shops_query_sp->have_posts()) :
								$shops_query_sp->the_post();

								$post_id       = get_the_ID();
								$ticket_types  = get_post_meta($post_id, 'ticket_type', true);
								$shop_category = get_post_meta($post_id, 'shop_category', true);
								$shop_address  = get_post_meta($post_id, 'shop_address', true);
								$shop_map_url  = get_post_meta($post_id, 'shop_map_url', true);
								$shop_tel      = get_post_meta($post_id, 'shop_tel', true);
								$shop_message  = get_post_meta($post_id, 'shop_message', true);

								if (!is_array($ticket_types)) {
									$ticket_types = array();
								}
						?>
							<article class="shop-card">
								<div class="shop-card__row shop-card__row--name">
									<h2 class="shop-card__name"><?php the_title(); ?></h2>
								</div>

								<div class="shop-card__row shop-card__row--sub">
									<div class="shop-card__badges">
										<?php if (in_array('common', $ticket_types)) : ?>
											<span class="shop-card__badge shop-card__badge--common">
												<img
													src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/badge_pink.webp"
													alt="共通券"
													width="23"
													height="23"
												>
											</span>
										<?php endif; ?>

										<?php if (in_array('ouen', $ticket_types)) : ?>
											<span class="shop-card__badge shop-card__badge--ouen">
												<img
													src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/badge_blue.webp"
													alt="応援券"
													width="24"
													height="23"
												>
											</span>
										<?php endif; ?>
									</div>

									<div class="shop-card__category">
										<?php echo isset($category_labels[$shop_category]) ? esc_html($category_labels[$shop_category]) : ''; ?>
									</div>
								</div>

								<div class="shop-card__row shop-card__row--meta">
									<div class="shop-card__meta">
										<div class="shop-card__address-wrap">
											<span class="shop-card__address"><?php echo esc_html($shop_address); ?></span>
											<?php if (!empty($shop_map_url)) : ?>
												<a
													href="<?php echo esc_url($shop_map_url); ?>"
													target="_blank"
													rel="noopener noreferrer"
													class="shop-card__map-link"
													aria-label="GoogleMapで見る"
												>
													<img
														src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/map.svg"
														alt="地図を見る"
														width="45"
														height="20z "
													>
												</a>
											<?php endif; ?>
										</div>

										<?php if (!empty($shop_tel)) : ?>
											<span class="shop-card__divider">｜</span>
											<div class="shop-card__tel-wrap">
												<span class="shop-card__tel-icon">
													<img src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/tel.svg" alt="" width="17" height="17">
												</span>
												<span class="shop-card__tel"><?php echo esc_html($shop_tel); ?></span>
											</div>
										<?php endif; ?>
									</div>
								</div>

								<div class="shop-card__row shop-card__row--message">
									<p class="shop-card__message"><?php echo esc_html($shop_message); ?></p>
								</div>
							</article>
						<?php
							endwhile;
						endif;
						wp_reset_postdata();
						?>
					</div>

				<?php else : ?>
					<div class="shouhinken-list__empty">
						<p>該当する店舗が見つかりませんでした。検索条件を変更して再度お試しください。</p>
					</div>
				<?php endif; ?>

			</div>
		</section>
	</div>

	<!-- sec6 -->
	<section class="shouhinken-info">
		<div class="shouhinken-container">
			<div class="shouhinken-info__block">
				<h2 class="shouhinken-info__title">注意事項</h2>
				<ul class="shouhinken-info__list">
					<li>本券の利用期限は、2026年9月30日（水）までとなります。なお、期限を過ぎたものは無効となります。</li>
					<li>本券は、現金への換金等はできません。</li>
					<li>本券の第三者への転売・譲渡は禁止されております。</li>
					<li>本券の盗難、紛失又は滅失に対し、発行者はその責任を負いません。</li>
					<li>本券は、発行番号のないものは無効です。</li>
					<li>
						本券は、次のものにはご利用いただけません。</li>
				</ul>
				<p class="shouhinken-info__small">
					医療保険や介護保険等が適用されるサービス及び商品（処方箋が必要な医薬品を含む）／国や地方公共団体等への支払、公共料金（税金、電気、ガス、水道、通信、バス運賃等）の支払等／金・プラチナ・銀、有価証券、商品券（ビール券、図書券、店舗が独自発行する商品券等）、旅行券、乗車券、切手、印紙、プリペイドカード等の換金性の高いものの購入／たばこ事業法（昭和59年法律第68号）第2条第1項第3号に規定する製造たばこの購入／事業活動に伴って使用する原材料・機器類及び仕入商品等の購入（事業経費）／土地・家屋購入、家賃・地代・駐車料等の不動産に係る支払い／現金との交換、金融機関への預け入れ／風俗営業等の規制及び業務の適正化等に関する法律（昭和23年法律第122号）第2条に規定する営業に係る支払い／特定の宗教・政治団体と関わるものや公序良俗に反するもの／その他このクーポン券の発行趣旨にそぐわないもの／各参加店舗が指定するもの
				</p>
			</div>

			<div class="shouhinken-info__block">
				<h2 class="shouhinken-info__title">お問合せ先・実施主体</h2>

				<div class="shouhinken-info__contact">
					<div class="shouhinken-info__contact-item">
						<p class="shouhinken-info__contact-label">［問い合わせ先］</p>
						<p class="shouhinken-info__contact-text">
							<img
								src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/logo_shokokai.webp"
								alt="南城市商工会"
								width="45"
								height="44"
								class="shouhinken-info__logo"
							>
							<span>南城市商工会　TEL.098-947-1283（平日10:00～16:00）</span>
						</p>
					</div>

					<div class="shouhinken-info__contact-item">
						<p class="shouhinken-info__contact-label">［発行元］</p>
						<p class="shouhinken-info__contact-text">
							<img
								src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/logo_nanjo.webp"
								alt="南城市"
								width="41"
								height="43"
								class="shouhinken-info__logo"
							>
							<span>南城市</span>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<a href="#shouhinken-top" class="shouhinken-pagetop" aria-label="ページ上部へ戻る">
		<img
			src="<?php echo esc_url($theme_uri); ?>/image/shouhinken2026/pagetop.svg"
			alt="ページ上部へ戻る"
			width="64"
			height="64"
		>
	</a>

</main>

<?php wp_footer(); ?>
</body>
</html>

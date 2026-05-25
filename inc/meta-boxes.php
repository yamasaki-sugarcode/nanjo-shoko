<?php
/**
 * 商品券加盟店 メタボックス
 */

/**
 * メタボックス追加
 */
function my_add_shouhinken_shop_meta_boxes() {
    add_meta_box(
        'shouhinken_shop_details',
        '加盟店情報',
        'my_render_shouhinken_shop_meta_box',
        'shouhinken_shop',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'my_add_shouhinken_shop_meta_boxes');


/**
 * メタボックス表示
 */
function my_render_shouhinken_shop_meta_box($post) {
    wp_nonce_field('my_save_shouhinken_shop_meta', 'shouhinken_shop_meta_nonce');

    $ticket_type   = get_post_meta($post->ID, 'ticket_type', true);
    $shop_category = get_post_meta($post->ID, 'shop_category', true);
    $shop_address  = get_post_meta($post->ID, 'shop_address', true);
    $shop_map_url  = get_post_meta($post->ID, 'shop_map_url', true);
    $shop_tel      = get_post_meta($post->ID, 'shop_tel', true);
    $shop_message  = get_post_meta($post->ID, 'shop_message', true);

    if (!is_array($ticket_type)) {
        $ticket_type = array();
    }
    ?>
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label>商品券種別</label></th>
                <td>
                    <label style="margin-right: 20px;">
                        <input type="checkbox" name="ticket_type[]" value="common" <?php checked(in_array('common', $ticket_type)); ?>>
                        共通券
                    </label>
                    <label>
                        <input type="checkbox" name="ticket_type[]" value="ouen" <?php checked(in_array('ouen', $ticket_type)); ?>>
                        応援券
                    </label>
                    <p class="description">両方使える場合は両方にチェックを入れてください。</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="shop_category">カテゴリ</label></th>
                <td>
                    <select name="shop_category" id="shop_category">
                        <option value="">選択してください</option>
                        <option value="inshoku" <?php selected($shop_category, 'inshoku'); ?>>飲食</option>
                        <option value="super_convenience" <?php selected($shop_category, 'super_convenience'); ?>>スーパー・コンビニ</option>
                        <option value="stay" <?php selected($shop_category, 'stay'); ?>>宿泊</option>
                        <option value="gas_station" <?php selected($shop_category, 'gas_station'); ?>>ガソリンスタンド</option>
                        <option value="sozai_sweets" <?php selected($shop_category, 'sozai_sweets'); ?>>惣菜・スイーツ</option>
                        <option value="foods" <?php selected($shop_category, 'foods'); ?>>食料品等</option>
                        <option value="others" <?php selected($shop_category, 'others'); ?>>家電・自動車・その他</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="shop_address">住所</label></th>
                <td>
                    <input type="text" name="shop_address" id="shop_address" value="<?php echo esc_attr($shop_address); ?>" class="regular-text" />
                    <p class="description">南城市内の場合、「南城市」は省略してください。</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="shop_map_url">GoogleMapリンク</label></th>
                <td>
                    <input type="url" name="shop_map_url" id="shop_map_url" value="<?php echo esc_attr($shop_map_url); ?>" class="regular-text" />
                    <p class="description">urlを入れてください。</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="shop_tel">電話番号</label></th>
                <td>
                    <input type="text" name="shop_tel" id="shop_tel" value="<?php echo esc_attr($shop_tel); ?>" class="regular-text" />
                    <p class="description">カッコなし。ハイフンで統一してください。</p>
                </td>
            </tr>

            <tr>
                <th scope="row"><label for="shop_message">メッセージ</label></th>
                <td>
                    <input type="text" name="shop_message" id="shop_message" value="<?php echo esc_attr($shop_message); ?>" class="regular-text" />
                    <p class="description">20文字程度の短いメッセージを入力してください。</p>
                </td>
            </tr>
        </tbody>
    </table>
    <?php
}


/**
 * 保存処理
 */
function my_save_shouhinken_shop_meta($post_id) {

    // nonceチェック
    if (!isset($_POST['shouhinken_shop_meta_nonce']) || !wp_verify_nonce($_POST['shouhinken_shop_meta_nonce'], 'my_save_shouhinken_shop_meta')) {
        return;
    }

    // 自動保存は除外
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // 権限チェック
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // 対象投稿タイプ以外は除外
    if (get_post_type($post_id) !== 'shouhinken_shop') {
        return;
    }

    // 商品券種別（配列）
    $ticket_type = isset($_POST['ticket_type']) ? array_map('sanitize_text_field', $_POST['ticket_type']) : array();
    update_post_meta($post_id, 'ticket_type', $ticket_type);

    // カテゴリ
    $shop_category = isset($_POST['shop_category']) ? sanitize_text_field($_POST['shop_category']) : '';
    update_post_meta($post_id, 'shop_category', $shop_category);

    // 住所
    $shop_address = isset($_POST['shop_address']) ? sanitize_text_field($_POST['shop_address']) : '';
    update_post_meta($post_id, 'shop_address', $shop_address);

    // GoogleMapリンク
    $shop_map_url = isset($_POST['shop_map_url']) ? esc_url_raw($_POST['shop_map_url']) : '';
    update_post_meta($post_id, 'shop_map_url', $shop_map_url);

    // 電話番号
    $shop_tel = isset($_POST['shop_tel']) ? sanitize_text_field($_POST['shop_tel']) : '';
    update_post_meta($post_id, 'shop_tel', $shop_tel);

    // メッセージ
    $shop_message = isset($_POST['shop_message']) ? sanitize_text_field($_POST['shop_message']) : '';
    update_post_meta($post_id, 'shop_message', $shop_message);
}
add_action('save_post', 'my_save_shouhinken_shop_meta');



<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"]) . '/libs/init.php';

$list_api_stc = [
    'MB' => 'https://api.sieuthicode.net/historyapimbbankv2/',
    'BIDV' => 'https://api.sieuthicode.net/historyapibidvv2/',
    'VCB' => 'https://api.sieuthicode.net/historyapivcbv2/',
    'ICB' => 'https://api.sieuthicode.net/historyapiviettinv2/',
    'ACB' => 'https://api.sieuthicode.net/historyapiacbv2/',
    'VIETTEL' => 'https://api.sieuthicode.net/historyapiviettelv2/',
    'MSB' => 'https://api.sieuthicode.net/historyapimsbv2/',
    'VPB' => 'https://api.sieuthicode.net/historyapivpbv2/'
];

// Fetch banks and currencies
$banks = $db->get_list("SELECT * FROM banks ORDER BY name ASC");

$api_transactions = [];
if (isset($_GET['type']) && !empty($_GET['type'])) {
    $type = Anti_xss($_GET['type']);
    $bank = $db->get_row("SELECT * FROM `banks` WHERE `code` = '$type'");
    if (!$bank) {
        die(JsonMsg('error', 'Ngân hàng không tồn tại'));
    }
    if (empty($bank['token']) || empty($bank['prefix_autobank'])) {
        die(JsonMsg('error', 'Chưa cấu hình token hoặc nội dung nạp'));
    }
    $url_api = $list_api_stc[$bank['code']] ?? '';
    if (empty($url_api)) {
        die(JsonMsg('error', 'API URL không tồn tại cho ngân hàng này'));
    }
    $MEMO_PREFIX = $bank['prefix_autobank'];
    $url = $url_api . $bank['token'];

    $result = curl_get($url);
    $result = json_decode($result, true);
    if (!isset($result['transactions'])) {
        die(JsonMsg('error', 'Không thể lấy được dữ liệu'));
    }
   
    foreach ($result['transactions'] as $data) {
        if ($data['type'] == "OUT") continue;
        $des = $data['description'];
        $amount_vnd = $data['amount'];
        $tid = $data['transactionID'];
        $id = parse_order_id($des, $MEMO_PREFIX);
        if ($id) {
            $getUser = $db->get_row("SELECT * FROM `users` WHERE `id` = '$id'");
            if ($getUser) {
                if ($db->num_rows("SELECT * FROM `transactions` WHERE `trx_id` = '$tid' AND `transactional_type` = 'bank'") == 0) {
                    $commission_rate = $getUser['referral_percent'] ?? 0;
                    $commission = $amount_vnd * $commission_rate / 100;

                    $affiliate_code = $getUser['referred_by'] ?? '';

                    $db->begin_transaction();
                    try {

                        $db->cong('users', 'balance', $amount_vnd, "id = '$id'");
                        $transaction_data = [
                            'trx_id' => $tid,
                            'user_id' => $id,
                            'trx_type' => '+',
                            'amount' => $amount_vnd,
                            'remarks' => $des,
                            'transactional_type' => 'bank',
                            'charge' => 0,
                            'created_at' => gettime(),
                            'updated_at' => gettime()
                        ];
                        $db->insert('transactions', $transaction_data);

                        if ($affiliate_code) {
                            // Tìm user_id của người giới thiệu
                            $referrer = $db->get_row("SELECT u.id FROM users u JOIN affiliates a ON u.id = a.user_id WHERE a.affiliate_code = '$affiliate_code'");
                            if (!$referrer) {
                                throw new Exception("Không tìm thấy người giới thiệu.");
                            }
                            $referrer_id = $referrer['id'];

                            // Ghi nhận hoa hồng
                            $conversion_data = [
                                'affiliate_code' => $affiliate_code,
                                'amount' => $amount_vnd,
                                'commission' => $commission,
                                'status' => 'approved', // Đã cộng vào balance
                                'converted_at' => date('Y-m-d H:i:s')
                            ];
                            if (!$db->insert('affiliate_conversions', $conversion_data)) {
                                throw new Exception("Không thể ghi nhận hoa hồng.");
                            }

                            // Cộng hoa hồng vào balance của người giới thiệu
                            if (!$db->cong('users', 'balance_referred', $commission, "id = '$referrer_id'")) {
                                throw new Exception("Không thể cập nhật số dư cho người giới thiệu.");
                            }
                        }

                        $db->commit();
                        sendTelegramNotification(
                            '💸 Nạp tiền ngân hàng thành công',
                            [
                                'ID Giao dịch' => $tid,
                                'ID Người dùng' => $id,
                                'Ngân hàng' => $bank['name'],
                                'Số tiền' => formatCurrencyF($amount_vnd),
                                'Nội dung' => $des,
                                'Thời gian' => date('Y-m-d H:i:s')
                            ]
                        );
                        $api_transactions[] = [
                            'time' => $transaction_data['created_at'],
                            'amount' => $amount_vnd,
                            'content' => $des,
                            'status' => 'Thành công',
                        ];
                    } catch (Exception $e) {
                        $db->rollback();
                        die(JsonMsg('error', 'Lỗi cập nhật giao dịch: ' . $e->getMessage()));
                    }
                }
            }
        }
    }
    // Output API transactions as JSON
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'transactions' => $api_transactions]);
    exit;
}

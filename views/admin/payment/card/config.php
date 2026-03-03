<?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/views/admin/header.php'); ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $data_user['role'] == 1) {
    if ($general_data['status_demo'] == 1) {
        alertBack("Đây là trang web demo bạn không thể thực hiện thao tác");
    }
    // Lấy dữ liệu từ form
    $api_url = isset($_POST['api_url']) ? Anti_xss($_POST['api_url']) : '';
    $partner_id = isset($_POST['partner_id']) ? Anti_xss($_POST['partner_id']) : '';
    $partner_key = isset($_POST['partner_key']) ? Anti_xss($_POST['partner_key']) : '';

    // Lấy và sanitize dữ liệu phí thẻ
    $fees = isset($_POST['fees']) && is_array($_POST['fees']) ? $_POST['fees'] : [];
    $sanitized_fees = [
        'VIETTEL' => isset($fees['VIETTEL']) ? Anti_xss($fees['VIETTEL']) : '',
        'VINAPHONE' => isset($fees['VINAPHONE']) ? Anti_xss($fees['VINAPHONE']) : '',
        'MOBIFONE' => isset($fees['MOBIFONE']) ? Anti_xss($fees['MOBIFONE']) : '',
        'ZING' => isset($fees['ZING']) ? Anti_xss($fees['ZING']) : ''
    ];

    // Lấy dữ liệu cấu hình hiện tại
    $card_data = getConfig('charging_card');

    // Cập nhật các trường
    $card_data['api_url'] = $api_url;
    $card_data['partner_id'] = $partner_id;
    $card_data['partner_key'] = $partner_key;
    $card_data['fees'] = $sanitized_fees;

    // Lưu lại dữ liệu
    if (updateConfig('charging_card', $card_data)) {
        alertBack("Lưu cấu hình thành công!");
    } else {
        alertBack("Lưu cấu hình thất bại!");
    }
}
?>
<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li>
                <h5 class="bc-title">Cấu hình nạp thẻ</h5>
            </li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.125 6.375L8.5 1.41667L14.875 6.375V14.1667C14.875 14.5424 14.7257 14.9027 14.4601 15.1684C14.1944 15.4341 13.8341 15.5833 13.4583 15.5833H3.54167C3.16594 15.5833 2.80561 15.4341 2.53993 15.1684C2.27426 14.9027 2.125 14.5424 2.125 14.1667V6.375Z" stroke="#2C2C2C" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6.375 15.5833V8.5H10.625V15.5833" stroke="#2C2C2C" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Home </a>
            </li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Cấu hình nạp thẻ</a></li>
        </ol>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="alert alert-warning outline-dashed border-2 py-3 px-3 mt-3 mb-3 mb-0 text-dark d-flex align-items-center">
                    <div class="clearfix">
                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 30C18.9782 30 22.7936 28.4196 25.6066 25.6066C28.4196 22.7936 30 18.9782 30 15C30 11.0218 28.4196 7.20644 25.6066 4.3934C22.7936 1.58035 18.9782 0 15 0C11.0218 0 7.20644 1.58035 4.3934 4.3934C1.58035 7.20644 0 11.0218 0 15C0 18.9782 1.58035 22.7936 4.3934 25.6066C7.20644 28.4196 11.0218 30 15 30ZM12.6562 19.6875H14.0625V15.9375H12.6562C11.877 15.9375 11.25 15.3105 11.25 14.5312C11.25 13.752 11.877 13.125 12.6562 13.125H15.4688C16.248 13.125 16.875 13.752 16.875 14.5312V19.6875H17.3438C18.123 19.6875 18.75 20.3145 18.75 21.0938C18.75 21.873 18.123 22.5 17.3438 22.5H12.6562C11.877 22.5 11.25 21.873 11.25 21.0938C11.25 20.3145 11.877 19.6875 12.6562 19.6875ZM15 7.5C15.4973 7.5 15.9742 7.69754 16.3258 8.04918C16.6775 8.40081 16.875 8.87772 16.875 9.375C16.875 9.87228 16.6775 10.3492 16.3258 10.7008C15.9742 11.0525 15.4973 11.25 15 11.25C14.5027 11.25 14.0258 11.0525 13.6742 10.7008C13.3225 10.3492 13.125 9.87228 13.125 9.375C13.125 8.87772 13.3225 8.40081 13.6742 8.04918C14.0258 7.69754 14.5027 7.5 15 7.5Z" fill="#FF8A11"></path>
                        </svg>
                    </div>
                    <div class="mx-3">
                        <h6 class="mb-0 fw-semibold">Lưu ý!</h6>
                        <p class="mb-0">Link kiểm tra thẻ cào bạn chỉ có thể xài 1 trong 2 link bên dưới</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Cấu hình nạp thẻ</h3>
                    </div>
                    <form method="POST" action="">
                        <div class="card-body">
                            <div class="mb-3 row">
                                <div class="col-md-4">
                                    <label for="api_url" class="form-label">API Url</label>
                                    <input type="text" class="form-control" id="api_url" name="api_url" value="<?= $card_data['api_url'] ?>" placeholder="https://thesieure.com/chargingws/v2">
                                </div>
                                <div class="col-md-4">
                                    <label for="partner_id" class="form-label">Partner ID</label>
                                    <input type="text" class="form-control" id="partner_id" name="partner_id" value="<?= $card_data['partner_id'] ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="partner_key" class="form-label">Partner Key</label>
                                    <input type="text" class="form-control" id="partner_key" name="partner_key" value="<?= $card_data['partner_key'] ?>">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div class="col-md-3">
                                    <label for="fees_viettel" class="form-label">Phí Thẻ Viettel</label>
                                    <input type="text" class="form-control" id="fees_viettel" name="fees[VIETTEL]" value="<?= $card_data['fees']['VIETTEL'] ?>" placeholder="30">
                                </div>
                                <div class="col-md-3">
                                    <label for="fees_vinaphone" class="form-label">Phí Thẻ Vinaphone</label>
                                    <input type="text" class="form-control" id="fees_vinaphone" name="fees[VINAPHONE]" value="<?= $card_data['fees']['VINAPHONE'] ?>" placeholder="30">
                                </div>
                                <div class="col-md-3">
                                    <label for="fees_mobifone" class="form-label">Phí Thẻ Mobifone</label>
                                    <input type="text" class="form-control" id="fees_mobifone" name="fees[MOBIFONE]" value="<?= $card_data['fees']['MOBIFONE'] ?>" placeholder="30">
                                </div>
                                <div class="col-md-3">
                                    <label for="fees_zing" class="form-label">Phí Thẻ Zing</label>
                                    <input type="text" class="form-control" id="fees_zing" name="fees[ZING]" value="<?= $card_data['fees']['ZING'] ?>" placeholder="30">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="link_callback" class="form-label">Link Callback (GET)</label>
                                <input type="text" class="form-control" id="link_callback" name="link_callback" value="https://<?= $_SERVER['SERVER_NAME'] ?>/charge/callback" readonly="">
                            </div>
                            <div class="mb-3">
                                <label for="link_cron" class="form-label">Link Cron</label>
                                <input type="text" class="form-control" id="link_cron" name="link_cron" value="https://<?= $_SERVER['SERVER_NAME'] ?>/charge/check_card" readonly="">
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-start">
                                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
    $(document).ready(function() {
        // Initialize Select2 with Bootstrap 5 theme
        $('.select2').select2({
            placeholder: "Chọn một tùy chọn",
            allowClear: true,
            width: '100%'
        });
    })
</script>
<?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/views/admin/footer.php'); ?>
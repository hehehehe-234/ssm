<?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/views/admin/header.php');
if (isset($_GET['id']) && $data_user['role'] == 1) {
    $provider = $db->get_row(" SELECT * FROM `api_providers` WHERE `id` = '" . Anti_xss($_GET['id']) . "'  ");
    if (!$provider) {
        new Redirect('/admin/api-provider');
    }
} else {
    new Redirect('/admin/api-provider');
}
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $data_user['role'] == 1) {
    if ($general_data['status_demo'] == 1) {
        alertBack("Đây là trang web demo bạn không thể thực hiện thao tác");
    }

    $api_name = Anti_xss($_POST['api_name']);
    $api_key = Anti_xss($_POST['api_key']);
    $url = Anti_xss($_POST['url']);
    $conversion_rate = Anti_xss($_POST['conversion_rate']);
    $price_percentage_increase = Anti_xss($_POST['price_percentage_increase']);
    $rate_per_1k = Anti_xss($_POST['rate_per_1k']);
    $status = isset($_POST['status']) ? 1 : 0;

    $data = [
        'api_name' => $api_name,
        'api_key' => $api_key,
        'url' => $url,
        'conversion_rate' => $conversion_rate,
        'price_percentage_increase' => $price_percentage_increase,
        'rate_per_1k' => $rate_per_1k,
        'status' => $status,
        'created_at' => gettime(),
        'updated_at' => gettime()
    ];

    if ($db->update('api_providers', $data, "id = '" . $provider['id'] . "'")) {
        alertBack("Cập nhật nhà cung cấp thành công");
    } else {
        alertBack("Lỗi khi cập nhật nhà cung cấp");
    }
    $db->dis_connect();
}
?>
<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li>
                <h5 class="bc-title">Nhà cung cấp API</h5>
            </li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.125 6.375L8.5 1.41667L14.875 6.375V14.1667C14.875 14.5424 14.7257 14.9027 14.4601 15.1684C14.1944 15.4341 13.8341 15.5833 13.4583 15.5833H3.54167C3.16594 15.5833 2.80561 15.4341 2.53993 15.1684C2.27426 14.9027 2.125 14.5424 2.125 14.1667V6.375Z" stroke="#2C2C2C" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6.375 15.5833V8.5H10.625V15.5833" stroke="#2C2C2C" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Home </a>
            </li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">Nhà cung cấp API</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Chỉnh sửa nhà cung cấp API [<?= $provider['api_name'] ?>]</a></li>
        </ol>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="alert alert-primary outline-dashed border-2 py-3 px-3 mb-3 text-dark">
                    Tập lệnh này tương thích với hầu hết các nhà cung cấp API v2. Xin lưu ý, nó không hỗ trợ các nhà cung cấp API có các tham số hoặc cấu trúc khác nhau.
                </div>
            </div>
            <div class="col-xl-12">
                <div class="card card-collapse">
                    <div class="card-header">
                        <h3 class="card-title">Chỉnh sửa nhà cung cấp <span class="text-danger">[<?= $provider['api_name'] ?>]</span></h3>
                        <a class="collapse-indicator" data-bs-toggle="collapse" href="#collapseFilter" role="button" aria-expanded="true" aria-controls="collapseFilter">
                            <i class="fa fa-angle-down"></i>
                        </a>
                    </div>
                    <div class="collapsed collapse show" id="collapseFilter">
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">API Name</label>
                                            <input type="text" name="api_name" class="form-control" placeholder="API Name" value="<?= $provider['api_name'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">URL</label>
                                            <input type="text" name="url" class="form-control" placeholder="https://example.com/api/v2" value="<?= $provider['url'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">API Key</label>
                                            <input type="text" name="api_key" class="form-control" placeholder="API Key" value="<?= $provider['api_key'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tỷ giá</label>
                                            <div class="input-group">
                                                <span class="input-group-text"> 1 USD</span>
                                                <input type="number" name="conversion_rate" class="form-control" value="<?= $provider['conversion_rate'] ?>" aria-label="Conversion Rate" autocomplete="off">
                                                <span class="input-group-text">Provider's Currency</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">% Tăng giá</label>
                                            <input type="text" name="price_percentage_increase" class="form-control" placeholder="Nhập % tăng giá" value="<?= $provider['price_percentage_increase'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3">
                                            <label class="form-label">Loại giá</label>
                                            <select name="rate_per_1k" class="selectpicker form-select">
                                                <option value="1" <?= $provider['rate_per_1k'] == 1 ? 'selected':'' ?>>Giá cho 1k tương tác</option>
                                                <option value="0" <?= $provider['rate_per_1k'] == 0 ? 'selected':'' ?>>Giá cho 1 tương tác</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <label class="form-label">Trạng thái</label>
                                        <div class="form-check custom-checkbox mb-3">
                                            <input class="form-check-input" type="checkbox" name="status" id="checkboxDeactivation" value="1" <?= $provider['status'] == 1 ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="checkboxDeactivation">Hiển thị</label>
                                        </div>
                                        <div class="text-start">
                                            <button type="submit" class="btn btn-primary">Lưu Ngay</button>
                                            <a href="/admin/api-provider" type="button" class="btn btn-danger">Quay Lại</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/views/admin/footer.php'); ?>
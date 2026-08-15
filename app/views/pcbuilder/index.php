<div class="container">
    <div class="page-head">
        <h1>⚡ Xây dựng cấu hình PC</h1>
        <p>Chọn từng linh kiện, hệ thống tự tính tổng chi phí và công suất nguồn đề xuất — giống PCPartPicker.</p>
    </div>

    <div class="pcpp-wrap">
        <div class="pcpp-main">
            <table class="pcpp-table" id="pcBuilder">
                <thead>
                    <tr>
                        <th class="c-comp">Linh kiện</th>
                        <th class="c-sel">Lựa chọn</th>
                        <th class="c-price">Giá</th>
                        <th class="c-act"></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($parts as $part): ?>
                    <tr data-row data-watt="<?= (int)$part['watt'] ?>">
                        <td class="c-comp">
                            <span class="pcpp-ico"><?= $part['icon'] ?></span>
                            <span class="pcpp-name"><?= e($part['label']) ?><?= !empty($part['required']) ? ' <span class="req">*</span>' : '' ?></span>
                        </td>
                        <td class="c-sel">
                            <select data-part="<?= e($part['key']) ?>" class="pcpp-select">
                                <option value="" data-price="0" data-name="" data-image="">— Chọn <?= e($part['label']) ?> —</option>
                                <?php foreach ($options[$part['key']] as $opt): ?>
                                    <option value="<?= (int)$opt['id'] ?>"
                                            data-price="<?= (int)$opt['price'] ?>"
                                            data-name="<?= e($opt['name']) ?>"
                                            data-image="<?= e($opt['image']) ?>">
                                        <?= e($opt['name']) ?> — <?= formatPrice($opt['price']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="pcpp-chosen" data-chosen></div>
                        </td>
                        <td class="c-price" data-cell-price>—</td>
                        <td class="c-act">
                            <button type="button" class="pcpp-clear" data-clear title="Bỏ chọn">✕</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="pcpp-hint">* Linh kiện cần thiết để máy hoạt động. Đây là công cụ ước tính — liên hệ <strong>1800 1234</strong> để được tư vấn build PC chi tiết.</p>
        </div>

        <aside class="pcpp-summary">
            <h3>Tổng kết cấu hình</h3>
            <div class="pcpp-stat">
                <span>Linh kiện đã chọn</span>
                <strong id="builderCount">0 / <?= count($parts) ?></strong>
            </div>
            <div class="pcpp-stat">
                <span>Công suất ước tính</span>
                <strong id="builderWatt">0 W</strong>
            </div>
            <div class="pcpp-stat">
                <span>Nguồn đề xuất</span>
                <strong id="builderPsu">—</strong>
            </div>
            <div class="pcpp-total">
                <span>Tổng chi phí</span>
                <span id="builderTotal">0đ</span>
            </div>
            <button type="button" id="builderAddCart" class="btn btn-primary btn-block btn-lg" style="margin-top:14px" disabled>🛒 Thêm tất cả vào giỏ</button>
            <a href="<?= url('products') ?>" class="btn btn-outline btn-block" style="margin-top:10px">Xem thêm linh kiện</a>
        </aside>
    </div>
</div>

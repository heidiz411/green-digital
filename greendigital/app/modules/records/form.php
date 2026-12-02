<label class="form-label" for="org_id">องค์กร</label>
<select id="org_id" name="org_id" class="form-select">
    <?php foreach (Store::all('SELECT id,name FROM organizations ORDER BY name') as $o): ?>
        <option value="<?= (int) $o['id'] ?>"><?= esc($o['name']) ?></option>
    <?php endforeach; ?>
</select>

<label class="form-label" for="type_id">ประเภทขยะ</label>
<select id="type_id" name="type_id" class="form-select">
    <?php foreach (Store::all('SELECT id,name FROM types ORDER BY name') as $t): ?>
        <option value="<?= (int) $t['id'] ?>"><?= esc($t['name']) ?></option>
    <?php endforeach; ?>
</select>

<label class="form-label" for="weight">น้ำหนัก (กิโลกรัม)</label>
<input class="form-control" id="weight" name="weight" type="number" required min="0.001" max="1000000" step="0.001">

<label class="form-label" for="record_date">วันที่ส่ง</label>
<input
    class="form-control"
    id="record_date"
    name="record_date"
    type="date"
    required
    value="<?= date('Y-m-d') ?>"
    max="<?= date('Y-m-d') ?>"
>

<label class="form-label" for="note">หมายเหตุ</label>
<textarea class="form-control" id="note" name="note" rows="3"></textarea>

<label class="form-label" for="image">ภาพ JPG PNG WEBP ไม่เกิน 3 MB</label>
<input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">

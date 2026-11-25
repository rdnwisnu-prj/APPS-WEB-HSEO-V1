<div class="page-wrapper">

    <?php if ($this->session->flashdata('flash')): ?>
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-failed" data-flashdata="<?= $this->session->flashdata('error'); ?>"></div>
    <?php endif; ?>


    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1"><?= $header;?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);"><?= $header;?></a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);"><?= $subheader;?></a></li>
                    <li class="breadcrumb-item active">Target Sasaran Mutu</li>
                </ol>
            </nav>
        </div>

        <!-- Filter Section -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="get" action="<?= base_url('Setting/Target') ?>" class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label for="filter_tahun" class="form-label">Filter Tahun</label>
                                <select class="form-control" name="tahun" id="filter_tahun">
                                    <option value="">Semua Tahun</option>
                                    <?php for ($y = date('Y') - 1; $y <= date('Y') + 5; $y++): ?>
                                    <option value="<?= $y ?>"
                                        <?= (isset($filter_tahun) && $filter_tahun == $y) ? 'selected' : '' ?>>
                                        <?= $y ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_bulan" class="form-label">Filter Bulan</label>
                                <select class="form-control" name="bulan" id="filter_bulan">
                                    <option value="">Semua Bulan</option>
                                    <?php 
                                        $nama_bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                        for ($b = 1; $b <= 12; $b++): ?>
                                    <option value="<?= $b ?>"
                                        <?= (isset($filter_bulan) && $filter_bulan == $b) ? 'selected' : '' ?>>
                                        <?= $nama_bulan[$b-1] ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_user_id" class="form-label">Filter Karyawan</label>
                                <select class="form-control" name="user_id" id="filter_user_id">
                                    <option value="">Semua Karyawan</option>
                                    <?php foreach ($team as $t): ?>
                                    <option value="<?= $t['id_user']; ?>"
                                        <?= (isset($filter_user) && $filter_user == $t['id_user']) ? 'selected' : '' ?>>
                                        <?= $t['nama']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary me-2"><i class="ri-filter-line"></i>
                                    Filter</button>
                                <a href="<?= base_url('Setting/Target') ?>" class="btn btn-secondary"><i
                                        class="ri-refresh-line"></i> Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0"> <?= isset($edit_data) ? 'Edit' : 'Tambah' ?>
                            <?php echo $header;?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form
                            action="<?= isset($edit_data) ? base_url('Setting/Target/update') : base_url('Setting/Target/create') ?>"
                            method="post">
                            <?php if(isset($edit_data)): ?>
                            <input type="hidden" name="id_target" value="<?= $edit_data['id_target'] ?>">
                            <?php endif; ?>
                            <?php
                                $selected_sarmut = isset($edit_data) ? $edit_data['sarmut'] : set_value('sarmut');
                                $selected_is_percentage = false;

                                foreach ($sarmut as $item_sarmut) {
                                    if ((string) $selected_sarmut === (string) $item_sarmut['id_sarmut'] && strtolower(trim($item_sarmut['nama_sarmut'])) === strtolower('Jumlah Customer Repeat Order')) {
                                        $selected_is_percentage = true;
                                        break;
                                    }
                                }
                            ?>

                            <div class="mb-3">
                                <label for="user_id" class="form-label">Karyawan <span class="text-danger">
                                        *</span></label>
                                <select class="form-control <?= form_error('user_id') ? 'is-invalid' : '' ?>"
                                    name="user_id" id="filter_karyawan">
                                    <option value="">Pilih Karyawan</option>
                                    <?php foreach ($team as $t): ?>
                                    <option value="<?= $t['id_user']; ?>"
                                        <?= (isset($edit_data) && $edit_data['user_id'] == $t['id_user']) || set_value('user_id') == $t['id_user'] ? 'selected' : '' ?>>
                                        <?= $t['nama']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    <?= form_error('user_id') ?>
                                </div>
                            </div>


                            <div class="mb-3">
                                <label for="sarmut" class="form-label">Sasaran Mutu <span class="text-danger">
                                        *</span></label>
                                <select class="form-control <?= form_error('sarmut') ? 'is-invalid' : '' ?>"
                                    name="sarmut" id="sarmut">
                                    <option value="">Pilih Sasaran Mutu</option>
                                    <?php foreach ($sarmut as $s): ?>
                                    <option value="<?= $s['id_sarmut']; ?>"
                                        data-is-percentage="<?= strtolower(trim($s['nama_sarmut'])) === strtolower('Jumlah Customer Repeat Order') ? '1' : '0'; ?>"
                                        <?= (isset($edit_data) && $edit_data['sarmut'] == $s['id_sarmut']) || set_value('sarmut') == $s['id_sarmut'] ? 'selected' : '' ?>>
                                        <?= $s['nama_sarmut']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    <?= form_error('sarmut') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                                <select class="form-control <?= form_error('tahun') ? 'is-invalid' : '' ?>" name="tahun"
                                    id="tahun">
                                    <option value="">Pilih Tahun</option>
                                    <?php for ($y = date('Y') - 1; $y <= date('Y') + 5; $y++): ?>
                                    <option value="<?= $y ?>"
                                        <?= (isset($edit_data) && $edit_data['tahun'] == $y) || set_value('tahun') == $y ? 'selected' : '' ?>>
                                        <?= $y ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                                <div class="invalid-feedback">
                                    <?= form_error('tahun') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="bulan" class="form-label">Bulan <span class="text-danger">*</span></label>
                                <select class="form-control select2form <?= form_error('bulan') ? 'is-invalid' : '' ?>"
                                    name="bulan" id="bulan">
                                    <option value="">Pilih Bulan</option>
                                    <?php 
                                        $nama_bulan_form = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                        for ($b = 1; $b <= 12; $b++): ?>
                                    <option value="<?= $b ?>"
                                        <?= (isset($edit_data) && $edit_data['bulan'] == $b) || set_value('bulan') == $b ? 'selected' : '' ?>>
                                        <?= $nama_bulan_form[$b-1] ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                                <div class="invalid-feedback">
                                    <?= form_error('bulan') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="target" class="form-label">Target <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" id="target" name="target"
                                        class="form-control <?= form_error('target') ? 'is-invalid' : '' ?>"
                                        placeholder="<?= $selected_is_percentage ? 'Input Target Persentase' : 'Input Target Bulanan'; ?>"
                                        value="<?= isset($edit_data) ? $edit_data['target'] : set_value('target') ?>"
                                        min="0" step="<?= $selected_is_percentage ? '0.01' : '1'; ?>"
                                        <?= $selected_is_percentage ? 'max="100"' : ''; ?> />
                                    <span class="input-group-text" id="targetPercentSuffix"
                                        style="<?= $selected_is_percentage ? '' : 'display: none;'; ?>">%</span>
                                </div>
                                <small class="text-muted" id="targetHelpText"
                                    style="<?= $selected_is_percentage ? '' : 'display: none;'; ?>">Isi nilai 0 sampai 100.</small>
                                <div class="invalid-feedback">
                                    <?= form_error('target') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <?php if(isset($edit_data)): ?>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit" class="btn btn-custom w-100">Update</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="<?= base_url('Setting/Target') ?>"
                                            class="btn btn-light w-100">Batal</a>
                                    </div>
                                </div>
                                <?php else: ?>
                                <button type="submit" class="btn btn-custom w-100"><i
                                        class="ri ri-save-line align-bottom me-2"></i>
                                    Submit</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data <?= $header;?></h5>
                    </div>
                    <div class="card-body">
                        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Marketing</th>
                                    <th>Sasaran Mutu</th>
                                    <th>Tahun</th>
                                    <th>Bulan</th>
                                    <th>Target</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $no = 1;
                                    $nama_bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    ?>
                                <?php foreach ($target as $t): ?>
                                <tr>
                                    <td class="text-center" style="width: 5%;"> <?= $no++; ?></td>
                                    <td><?= $t['nama_user']; ?></td>
                                    <td><?= $t['nama_sarmut']; ?></td>
                                    <td><?= $t['tahun']; ?></td>
                                    <td><?= isset($nama_bulan[$t['bulan']]) ? $nama_bulan[$t['bulan']] : $t['bulan']; ?>
                                    </td>
                                    <td>
                                        <?php if (strtolower(trim($t['nama_sarmut'])) === strtolower('Jumlah Customer Repeat Order')): ?>
                                        <?= rtrim(rtrim(number_format((float) $t['target'], 2, ',', '.'), '0'), ','); ?>%
                                        <?php else: ?>
                                        <?= number_format($t['target'], 0, ',', '.'); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center" style="width: 10%;">
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-soft-primary btn-sm dropdown" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                <li><a class="dropdown-item"
                                                        href="<?= base_url(); ?>Setting/Target/edit/<?= $t['id_target']; ?>">
                                                        <i class="ri-pencil-line align-bottom me-2 text-muted"></i>
                                                        Edit</a>
                                                </li>
                                                <li><a class="dropdown-item btn-destroy"
                                                        href="<?= base_url('Setting/Target/destroy/' . $t['id_target']); ?>">
                                                        <i
                                                            class="ri-delete-bin-line align-bottom me-2 text-muted"></i>Delete</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var sarmutSelect = document.getElementById('sarmut');
        var targetInput = document.getElementById('target');
        var targetPercentSuffix = document.getElementById('targetPercentSuffix');
        var targetHelpText = document.getElementById('targetHelpText');

        function updateTargetMode() {
            if (!sarmutSelect || !targetInput) {
                return;
            }

            var selectedOption = sarmutSelect.options[sarmutSelect.selectedIndex];
            var isPercentage = selectedOption && selectedOption.getAttribute('data-is-percentage') === '1';

            targetInput.placeholder = isPercentage ? 'Input Target Persentase' : 'Input Target Bulanan';
            targetInput.step = isPercentage ? '0.01' : '1';
            targetInput.min = '0';

            if (isPercentage) {
                targetInput.max = '100';
                if (targetPercentSuffix) {
                    targetPercentSuffix.style.display = '';
                }
                if (targetHelpText) {
                    targetHelpText.style.display = '';
                }
            } else {
                targetInput.removeAttribute('max');
                if (targetPercentSuffix) {
                    targetPercentSuffix.style.display = 'none';
                }
                if (targetHelpText) {
                    targetHelpText.style.display = 'none';
                }
            }
        }

        if (sarmutSelect) {
            sarmutSelect.addEventListener('change', updateTargetMode);
            updateTargetMode();
        }
    });
    </script>

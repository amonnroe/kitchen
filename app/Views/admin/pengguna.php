<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-sm font-extrabold text-gray-900">Daftar Pengguna Terdaftar (<?= count($users ?? []) ?>)</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-[11px] text-gray-500 uppercase border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Telepon</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-5 py-3">Terdaftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach (($users ?? []) as $u): ?>
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-gray-900"><?= esc($u['nama_lengkap']) ?></td>
                        <td class="px-4 py-3.5 font-mono text-gray-600"><?= esc($u['username'] ?? '-') ?></td>
                        <td class="px-4 py-3.5 text-gray-600"><?= esc($u['email']) ?></td>
                        <td class="px-4 py-3.5 text-gray-600"><?= esc($u['no_telepon']) ?></td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase <?= ($u['role'] ?? 'customer') === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-700' ?>">
                                <?= esc($u['role'] ?? 'customer') ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500"><?= esc(date('d M Y', strtotime((string) $u['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

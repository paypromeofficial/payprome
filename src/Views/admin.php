<?php
$csrfToken = $_SESSION['csrf_token'] ?? '';
$e = static fn(string $str): string => htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <span class="inline-block bg-blue-100 text-promeBlue text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wide mb-2">
                Super Admin Control Center
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">PayProme &amp; Prilixa Partner Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Track Prilixa member levels, commission payouts, and direct PayProme users.</p>
        </div>
        <div class="text-xs bg-amber-50 border border-amber-200 text-amber-800 px-4 py-2.5 rounded-xl font-semibold">
            <i class="fa-solid fa-circle-info mr-1"></i> Rule Active: Only <strong>Prilixa Members</strong> receive commission. Direct users get <strong>₹0.00</strong> commission.
        </div>
    </div>

    <?php if ($alert !== null): ?>
        <div class="mb-6 p-4 rounded-xl text-sm font-semibold <?= $alertType === 'error' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
            <?= $e($alert) ?>
        </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-bold text-slate-400 uppercase">Total Registered Users</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2"><?= (int)($stats['total_users'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-bold text-amber-600 uppercase">Prilixa Partners (Commission Eligible)</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2"><?= (int)($stats['prilixa_users'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-bold text-promeBlue uppercase">Direct PayProme Users (No Commission)</p>
            <p class="text-3xl font-extrabold text-promeBlue mt-2"><?= (int)($stats['direct_users'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-xs font-bold text-emerald-600 uppercase">Total Commission Paid to Prilixa Users</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">₹<?= number_format((float)($stats['total_commission_paid'] ?? 0), 2) ?></p>
        </div>
    </div>

    <!-- Manual Prilixa Member Link / Level Update Box -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-10">
        <h2 class="text-lg font-bold text-slate-900 mb-1">Link / Update Prilixa Member Level</h2>
        <p class="text-xs text-slate-500 mb-4">Add a Prilixa user manually or update their level (Prilixa developer can also auto-sync via <code>POST /api/prilixa/sync-user</code>).</p>

        <form method="POST" action="/admin/sync-prilixa" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
            <input type="tel" name="mobile" maxlength="10" required placeholder="10-digit Mobile Number" class="border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-promeBlue">
            <input type="text" name="prilixa_user_id" required placeholder="Prilixa ID (e.g. PRX1024)" class="border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-promeBlue">
            <input type="text" name="prilixa_level" required placeholder="Level (e.g. Level 2 / Gold)" class="border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-promeBlue">
            <input type="text" name="full_name" placeholder="Member Name (Optional)" class="border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-promeBlue">
            <button type="submit" class="bg-promeBlue hover:bg-promeDark text-white font-bold text-sm rounded-xl px-4 py-2.5 transition cursor-pointer">
                Save Prilixa User
            </button>
        </form>
    </div>

    <!-- Table 1: Prilixa Members (Level & Commission) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-amber-50/50">
            <h2 class="text-base font-extrabold text-slate-900">Prilixa Registered Users — Level &amp; Commission Summary</h2>
            <span class="text-xs font-bold text-amber-700"><?= count($prilixaMembers) ?> Members</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Mobile Number</th>
                        <th class="py-3 px-4">Prilixa User ID</th>
                        <th class="py-3 px-4">Prilixa Level</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Total Commission Sent</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($prilixaMembers)): ?>
                        <tr><td colspan="7" class="py-6 px-4 text-center text-slate-400">No Prilixa members synced yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($prilixaMembers as $m): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-bold text-slate-900">+91-<?= $e((string)$m['mobile']) ?></td>
                                <td class="py-3 px-4 font-mono text-xs text-promeBlue font-bold"><?= $e((string)$m['prilixa_user_id']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="bg-amber-100 text-amber-800 text-xs font-extrabold px-2.5 py-1 rounded-md">
                                        <?= $e((string)($m['prilixa_rank'] ?? 'Standard')) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-600"><?= $e((string)($m['full_name'] ?? '—')) ?></td>
                                <td class="py-3 px-4 font-extrabold text-emerald-600">₹<?= number_format((float)$m['total_commission_earned'], 2) ?></td>
                                <td class="py-3 px-4">
                                    <span class="text-xs font-bold <?= $m['status'] === 'active' ? 'text-emerald-600' : 'text-red-600' ?>">
                                        <?= strtoupper($e((string)$m['status'])) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <form method="POST" action="/admin/toggle-status">
                                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                        <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
                                        <input type="hidden" name="status" value="<?= $m['status'] === 'active' ? 'blocked' : 'active' ?>">
                                        <button type="submit" class="text-xs font-bold px-2.5 py-1 rounded border <?= $m['status'] === 'active' ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' ?>">
                                            <?= $m['status'] === 'active' ? 'Block' : 'Unblock' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table 2: Commission Transaction History -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-emerald-50/50">
            <h2 class="text-base font-extrabold text-slate-900">Commission Ledger (Transaction-Wise Prilixa Payouts)</h2>
            <span class="text-xs font-bold text-emerald-700">Latest 100 Entries</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Mobile / Prilixa ID</th>
                        <th class="py-3 px-4">Level at Txn</th>
                        <th class="py-3 px-4">Service &amp; Txn Ref</th>
                        <th class="py-3 px-4">Bill Amount</th>
                        <th class="py-3 px-4">Commission Sent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($commissions)): ?>
                        <tr><td colspan="6" class="py-6 px-4 text-center text-slate-400">No commission transactions recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($commissions as $c): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 text-xs text-slate-500"><?= $e((string)$c['created_at']) ?></td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">+91-<?= $e((string)$c['mobile']) ?></div>
                                    <div class="text-xs text-promeBlue font-mono"><?= $e((string)$c['prilixa_user_id']) ?></div>
                                </td>
                                <td class="py-3 px-4"><span class="bg-amber-100 text-amber-800 text-xs font-bold px-2 py-0.5 rounded"><?= $e((string)$c['prilixa_level']) ?></span></td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800"><?= $e((string)$c['service_category']) ?></div>
                                    <div class="text-xs text-slate-400 font-mono"><?= $e((string)$c['transaction_ref']) ?></div>
                                </td>
                                <td class="py-3 px-4 font-semibold">₹<?= number_format((float)$c['transaction_amount'], 2) ?></td>
                                <td class="py-3 px-4 font-extrabold text-emerald-600">+₹<?= number_format((float)$c['commission_amount'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table 3: Direct PayProme Users (No Commission) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Direct PayProme Registered Users (No Commission Eligible)</h2>
            <span class="text-xs font-bold text-slate-500"><?= count($directUsers) ?> Users</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <th class="py-3 px-4">Mobile Number</th>
                        <th class="py-3 px-4">Account Type</th>
                        <th class="py-3 px-4">Commission</th>
                        <th class="py-3 px-4">Registered On</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($directUsers)): ?>
                        <tr><td colspan="5" class="py-6 px-4 text-center text-slate-400">No direct users registered yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($directUsers as $u): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-bold text-slate-900">+91-<?= $e((string)$u['mobile']) ?></td>
                                <td class="py-3 px-4"><span class="bg-blue-50 text-promeBlue text-xs font-bold px-2.5 py-1 rounded">Direct PayProme User</span></td>
                                <td class="py-3 px-4 text-slate-400 font-semibold">₹0.00 (Not Eligible)</td>
                                <td class="py-3 px-4 text-xs text-slate-500"><?= $e((string)$u['created_at']) ?></td>
                                <td class="py-3 px-4 text-xs font-bold <?= $u['status'] === 'active' ? 'text-emerald-600' : 'text-red-600' ?>"><?= strtoupper($e((string)$u['status'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
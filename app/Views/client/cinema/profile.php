<?php
/**
 * app/Views/client/cinema/profile.php - Trang Hồ sơ cá nhân (Profile Page)
 * Biến: $profileUser, $tier, $spent, $recentOrders, $completedOrdersCount, $errors, $success
 */
$pageTitle = 'Hồ Sơ Cá Nhân - MovieGo';
include __DIR__ . '/layouts/header.php';

use App\Core\Loyalty;

$profileUser          = $profileUser ?? [];
$tier                 = $tier ?? Loyalty::tier(0);
$spent                = (int)($spent ?? 0);
$recentOrders         = $recentOrders ?? [];
$completedOrdersCount = (int)($completedOrdersCount ?? 0);
$errors               = $errors ?? [];
$success              = $success ?? '';

$balance  = (int)($profileUser['points_balance'] ?? 0);
$next     = $tier['next'] ?? null;
$progress = $next ? min(100, (int)floor(($spent - $tier['min']) * 100 / max(1, $next['min'] - $tier['min']))) : 100;
$initial  = function_exists('first_letter_upper') ? first_letter_upper((string)($profileUser['full_name'] ?? 'U')) : 'U';

$err = fn($k) => !empty($errors[$k]) ? '<p class="text-[11px] text-red-400 mt-1">' . $h($errors[$k]) . '</p>' : '';
$inputCls = 'w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-amber-500 transition-colors';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
  <!-- ─── Header Card Hồ Sơ & Hạng Thành Viên ─── -->
  <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-amber-950/30 border border-gray-800 rounded-3xl p-6 sm:p-8 shadow-2xl">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="flex items-center gap-4 sm:gap-5">
        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-gray-950 font-black text-2xl sm:text-3xl flex items-center justify-center shadow-lg shadow-amber-500/20 shrink-0">
          <?= $h($initial) ?>
        </div>
        <div class="space-y-1">
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-xl sm:text-2xl font-black text-white"><?= $h($profileUser['full_name'] ?? '') ?></h1>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-500 text-gray-950 text-[11px] font-black">
              <?= $h($tier['name']) ?>
            </span>
            <?php if (($profileUser['role'] ?? '') === 'admin'): ?>
              <span class="px-2.5 py-0.5 rounded-full bg-blue-500/15 border border-blue-500/30 text-blue-300 text-[11px] font-bold">
                Quản trị viên
              </span>
            <?php endif; ?>
          </div>
          <p class="text-xs text-gray-400"><?= $h($profileUser['email'] ?? '') ?></p>
          <p class="text-[11px] text-gray-500">
            SĐT: <?= !empty($profileUser['phone']) ? $h($profileUser['phone']) : 'Chưa cập nhật' ?>
            <?php if (!empty($profileUser['created_at'])): ?>
              • Tham gia: <?= date('d/m/Y', strtotime($profileUser['created_at'])) ?>
            <?php endif; ?>
          </p>
        </div>
      </div>

      <!-- KPI nhanh -->
      <div class="grid grid-cols-3 gap-3 sm:gap-4 text-center">
        <a href="/cinema/points" class="bg-gray-950/70 border border-gray-800 hover:border-amber-500/40 rounded-2xl px-3.5 py-3 transition-colors">
          <p class="text-[11px] text-gray-400">Điểm thưởng</p>
          <p class="text-lg font-black text-amber-400 mt-0.5"><?= number_format($balance, 0, ',', '.') ?></p>
        </a>
        <div class="bg-gray-950/70 border border-gray-800 rounded-2xl px-3.5 py-3">
          <p class="text-[11px] text-gray-400">Tổng chi tiêu</p>
          <p class="text-sm sm:text-base font-black text-white mt-1"><?= number_format($spent, 0, ',', '.') ?>₫</p>
        </div>
        <div class="bg-gray-950/70 border border-gray-800 rounded-2xl px-3.5 py-3">
          <p class="text-[11px] text-gray-400">Đơn hoàn tất</p>
          <p class="text-lg font-black text-emerald-400 mt-0.5"><?= $completedOrdersCount ?></p>
        </div>
      </div>
    </div>

    <!-- Thanh tiến trình hạng -->
    <div class="mt-6 pt-5 border-t border-gray-800/80">
      <div class="flex items-center justify-between text-[11px] text-gray-400 mb-2">
        <span>Tiến trình hạng thành viên</span>
        <a href="/cinema/points" class="text-amber-400 hover:underline font-semibold">Xem lịch sử điểm &rarr;</a>
      </div>
      <div class="h-2 rounded-full bg-gray-800 overflow-hidden">
        <div class="h-full bg-gradient-to-r from-amber-500 to-yellow-400" style="width: <?= $progress ?>%"></div>
      </div>
      <p class="text-[11px] text-gray-400 mt-2">
        <?php if ($next): ?>
          Còn <strong class="text-white"><?= number_format($next['min'] - $spent, 0, ',', '.') ?>₫</strong> để lên hạng <strong class="text-amber-400"><?= $h($next['name']) ?></strong>
        <?php else: ?>
          Bạn đã đạt hạng cao nhất của MovieGo 🎉
        <?php endif; ?>
      </p>
    </div>
  </div>

  <!-- Thông báo -->
  <?php if ($success !== ''): ?>
    <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-xs font-semibold flex items-center gap-2">
      <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
      <span><?= $h($success) ?></span>
    </div>
  <?php endif; ?>

  <?php if (!empty($errors['form'])): ?>
    <div class="p-4 rounded-2xl bg-red-950/60 border border-red-500/40 text-red-300 text-xs font-semibold flex items-center gap-2">
      <i data-lucide="alert-circle" class="w-4 h-4 text-red-400 shrink-0"></i>
      <span><?= $h($errors['form']) ?></span>
    </div>
  <?php endif; ?>

  <!-- ─── Form Cập nhật thông tin & Đổi mật khẩu ─── -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Thông tin cá nhân -->
    <div class="bg-gray-900 border border-gray-800 rounded-3xl p-6 shadow-xl">
      <h2 class="text-base font-bold text-white mb-1 flex items-center gap-2">
        <i data-lucide="user" class="w-4 h-4 text-amber-400"></i>
        Thông tin cá nhân
      </h2>
      <p class="text-xs text-gray-400 mb-5">Thông tin này được tự động điền khi bạn đặt vé.</p>

      <form method="post" action="/cinema/profile" class="space-y-4 text-xs" novalidate>
        <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
        <input type="hidden" name="action" value="update_info">

        <div>
          <label class="block font-semibold text-gray-300 mb-1.5">Email đăng nhập</label>
          <input type="email" value="<?= $h($profileUser['email'] ?? '') ?>" disabled
                 class="w-full bg-gray-950/60 border border-gray-800 rounded-xl px-4 py-2.5 text-xs text-gray-500 cursor-not-allowed">
        </div>

        <div>
          <label for="full_name" class="block font-semibold text-gray-300 mb-1.5">Họ và tên <span class="text-red-400">*</span></label>
          <input type="text" id="full_name" name="full_name" required value="<?= $h($profileUser['full_name'] ?? '') ?>" class="<?= $inputCls ?>">
          <?= $err('full_name') ?>
        </div>

        <div>
          <label for="phone" class="block font-semibold text-gray-300 mb-1.5">Số điện thoại</label>
          <input type="tel" id="phone" name="phone" value="<?= $h($profileUser['phone'] ?? '') ?>" placeholder="0912345678" class="<?= $inputCls ?>">
          <?= $err('phone') ?>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-gray-950 font-bold text-xs transition-colors shadow-lg shadow-amber-500/15">
          Lưu thông tin
        </button>
      </form>
    </div>

    <!-- Đổi mật khẩu -->
    <div class="bg-gray-900 border border-gray-800 rounded-3xl p-6 shadow-xl">
      <h2 class="text-base font-bold text-white mb-1 flex items-center gap-2">
        <i data-lucide="lock" class="w-4 h-4 text-amber-400"></i>
        Bảo mật &amp; Đổi mật khẩu
      </h2>
      <p class="text-xs text-gray-400 mb-5">Mật khẩu mới cần tối thiểu 6 ký tự.</p>

      <form method="post" action="/cinema/profile" class="space-y-4 text-xs" novalidate>
        <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
        <input type="hidden" name="action" value="change_password">

        <div>
          <label for="current_password" class="block font-semibold text-gray-300 mb-1.5">Mật khẩu hiện tại</label>
          <div class="relative">
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="<?= $inputCls ?> pr-10">
            <button type="button" onclick="toggleProfilePw('current_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300" aria-label="Hiện/ẩn mật khẩu">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
          <?= $err('current_password') ?>
        </div>

        <div>
          <label for="new_password" class="block font-semibold text-gray-300 mb-1.5">Mật khẩu mới</label>
          <div class="relative">
            <input type="password" id="new_password" name="new_password" required autocomplete="new-password" class="<?= $inputCls ?> pr-10">
            <button type="button" onclick="toggleProfilePw('new_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300" aria-label="Hiện/ẩn mật khẩu">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
          <?= $err('new_password') ?>
        </div>

        <div>
          <label for="confirm_password" class="block font-semibold text-gray-300 mb-1.5">Nhập lại mật khẩu mới</label>
          <div class="relative">
            <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password" class="<?= $inputCls ?> pr-10">
            <button type="button" onclick="toggleProfilePw('confirm_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300" aria-label="Hiện/ẩn mật khẩu">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
          <?= $err('confirm_password') ?>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 text-amber-400 font-bold text-xs transition-colors">
          Cập nhật mật khẩu
        </button>
      </form>
    </div>
  </div>

  <!-- ─── Lịch sử đặt vé gần đây ─── -->
  <div class="bg-gray-900 border border-gray-800 rounded-3xl p-6 shadow-xl space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-800 pb-4">
      <div>
        <h2 class="text-base font-bold text-white flex items-center gap-2">
          <i data-lucide="ticket" class="w-4 h-4 text-amber-400"></i>
          Vé đã đặt gần đây
        </h2>
        <p class="text-xs text-gray-400 mt-0.5">Danh sách các đơn đặt vé gắn với tài khoản của bạn.</p>
      </div>
      <a href="/cinema/ticket" class="text-xs font-semibold text-amber-400 hover:underline">Tra cứu theo mã vé / SĐT &rarr;</a>
    </div>

    <?php if (empty($recentOrders)): ?>
      <div class="py-10 text-center space-y-3">
        <p class="text-xs text-gray-400">Bạn chưa có đơn đặt vé nào trên tài khoản này.</p>
        <a href="/cinema" class="inline-flex px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-gray-950 font-bold text-xs">Đặt vé ngay</a>
      </div>
    <?php else: ?>
      <div class="space-y-3">
        <?php foreach ($recentOrders as $od): ?>
          <div class="p-4 rounded-2xl bg-gray-950/70 border border-gray-800 hover:border-amber-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors">
            <div class="flex items-start gap-3.5">
              <img src="<?= $h($od['poster'] ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=500') ?>"
                   alt="<?= $h($od['movie_title']) ?>"
                   class="w-12 h-16 rounded-xl object-cover border border-gray-800 shrink-0 bg-gray-900">
              <div class="space-y-1 text-xs">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="font-mono font-bold text-amber-400"><?= $h($od['code']) ?></span>
                  <?php if ($od['status'] === 'completed'): ?>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Hợp lệ</span>
                  <?php elseif ($od['status'] === 'cancelled'): ?>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-500/15 text-red-400 border border-red-500/30">Đã hủy</span>
                  <?php else: ?>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">Chờ xử lý</span>
                  <?php endif; ?>
                </div>
                <h3 class="font-bold text-white text-sm"><?= $h($od['movie_title']) ?></h3>
                <p class="text-gray-400">
                  <?= $h($od['cinema_name']) ?> • <?= $h($od['screen_name']) ?> • <?= date('H:i - d/m/Y', strtotime($od['starts_at'])) ?>
                </p>
                <p class="text-gray-400">Ghế: <strong class="text-amber-400"><?= $h($od['seats_list'] ?: 'Không có') ?></strong></p>
              </div>
            </div>

            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-800">
              <span class="text-sm font-black text-amber-400"><?= number_format((int)$od['total'], 0, ',', '.') ?>₫</span>
              <a href="/cinema/ticket?code=<?= urlencode($od['code']) ?>" class="px-3.5 py-1.5 rounded-xl bg-gray-800 hover:bg-amber-500 hover:text-gray-950 text-white font-bold text-xs transition-colors">
                Xem vé QR
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function toggleProfilePw(id) {
    const el = document.getElementById(id);
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
  }
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>

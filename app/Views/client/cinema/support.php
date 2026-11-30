<?php
/**
 * app/Views/client/cinema/support.php - Trung Tâm Hỗ Trợ Khách Hàng MovieGo
 * Gồm 3 mục chính: Quy định đặt vé online, Chính sách bảo mật, Câu hỏi thường gặp (FAQ)
 */
$pageTitle = 'Hỗ Trợ Khách Hàng - MovieGo Cinema';
include __DIR__ . '/layouts/header.php';

use App\Core\Loyalty;

$faqs = [
    [
        'q' => 'Làm sao để tra cứu lại vé đã đặt nếu tôi lỡ đóng trang?',
        'a' => 'Bạn vào mục <a href="/cinema/ticket" class="text-amber-400 hover:underline font-semibold">Tra cứu vé</a> trên thanh menu, nhập mã đơn hàng (ví dụ: <code>ORD-...</code>) hoặc số điện thoại đã dùng khi đặt vé để xem lại vé điện tử và mã QR check-in.',
    ],
    [
        'q' => 'Tôi có được giữ ghế trong lúc nhập thông tin thanh toán không?',
        'a' => 'Có. Khi bạn chuyển sang trang thanh toán, hệ thống tự động giữ ghế cho bạn trong <strong>10 phút</strong>. Nếu quá thời gian giữ ghế mà chưa hoàn tất thanh toán, ghế sẽ được mở lại cho khách hàng khác.',
    ],
    [
        'q' => 'Cách tích lũy và sử dụng điểm thưởng thành viên như thế nào?',
        'a' => 'Thành viên đăng nhập khi đặt vé sẽ được tích <strong>' . Loyalty::EARN_TICKET_PCT . '%</strong> giá trị tiền vé và <strong>' . Loyalty::EARN_COMBO_PCT . '%</strong> giá trị bắp nước (trên số tiền thực trả). Mỗi <strong>1 điểm = ' . number_format(Loyalty::POINT_VALUE, 0, ',', '.') . '₫</strong>, dùng tối thiểu <strong>' . Loyalty::MIN_REDEEM . ' điểm</strong>/đơn và tối đa <strong>' . Loyalty::MAX_REDEEM_PERCENT . '%</strong> tổng giá trị đơn.',
    ],
    [
        'q' => 'Tôi có thể dùng mã giảm giá (Voucher) cùng lúc với điểm thưởng không?',
        'a' => 'Có! Tại bước thanh toán, bạn có thể vừa nhập mã khuyến mãi ở mục <a href="/cinema/promotions" class="text-amber-400 hover:underline font-semibold">Khuyến mãi</a> vừa áp dụng điểm thưởng thành viên trên cùng một đơn hàng.',
    ],
    [
        'q' => 'Vé đã thanh toán thành công có thể đổi suất hoặc hủy hoàn tiền không?',
        'a' => 'Theo quy định rạp, vé đã thanh toán thành công không hỗ trợ tự hủy trên website sau khi xuất mã QR. Trong trường hợp suất chiếu bị thay đổi hoặc sự cố kỹ thuật từ rạp, vui lòng liên hệ hotline <strong>1900 6017</strong> để được hỗ trợ hoàn vé và hoàn lại toàn bộ điểm thưởng đã dùng.',
    ],
    [
        'q' => 'Tôi cần xuất trình gì khi đến rạp xem phim?',
        'a' => 'Bạn chỉ cần đưa <strong>mã QR vé điện tử</strong> (tại trang Vé điện tử sau khi đặt hoặc trong mục Tra cứu vé) tại quầy soát vé trước giờ chiếu ít nhất 15 phút. Với phim giới hạn độ tuổi (T13/T16/T18), vui lòng mang theo giấy tờ tùy thân để xác minh.',
    ],
];
?>

<style>
  html {
    scroll-behavior: smooth;
  }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
  <!-- Banner Hỗ trợ -->
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 via-gray-900 to-amber-950/40 border border-gray-800 p-7 sm:p-10 shadow-2xl">
    <div class="relative z-10 max-w-3xl space-y-4">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider">
        <i data-lucide="life-buoy" class="w-3.5 h-3.5"></i> Trung tâm hỗ trợ MovieGo
      </span>
      <h1 class="text-2xl sm:text-4xl font-black text-white leading-tight">
        Hỗ Trợ Khách Hàng &amp; Quy Định Rạp
      </h1>
      <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
        Tổng hợp đầy đủ quy định đặt vé trực tuyến, chính sách bảo mật thông tin và giải đáp các thắc mắc thường gặp khi trải nghiệm dịch vụ tại hệ thống rạp MovieGo.
      </p>

      <!-- Điều hướng nhanh -->
      <div class="pt-2 flex flex-wrap gap-2.5">
        <a href="#booking-rules" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-gray-950 text-xs font-bold transition-colors">
          <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
          <span>Quy định đặt vé online</span>
        </a>
        <a href="#privacy-policy" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 text-gray-200 text-xs font-semibold transition-colors">
          <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
          <span>Chính sách bảo mật</span>
        </a>
        <a href="#faq" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 border border-gray-700 text-gray-200 text-xs font-semibold transition-colors">
          <i data-lucide="help-circle" class="w-3.5 h-3.5 text-blue-400"></i>
          <span>Câu hỏi thường gặp (FAQ)</span>
        </a>
        <a href="/cinema/ticket" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-950 hover:bg-gray-800 border border-gray-800 text-amber-400 text-xs font-semibold transition-colors">
          <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
          <span>Tra cứu vé ngay</span>
        </a>
      </div>
    </div>
  </div>

  <!-- 1. Quy định đặt vé online -->
  <section id="booking-rules" class="scroll-mt-24 bg-gray-900/80 border border-gray-800 rounded-3xl p-6 sm:p-8 space-y-6">
    <div class="flex items-center gap-3 border-b border-gray-800 pb-4">
      <div class="w-10 h-10 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
        <i data-lucide="file-text" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="text-lg sm:text-xl font-bold text-white">Quy định đặt vé online</h2>
        <p class="text-xs text-gray-400">Áp dụng trên toàn bộ hệ thống rạp MovieGo</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-gray-300 leading-relaxed">
      <div class="bg-gray-950/70 border border-gray-800/80 rounded-2xl p-5 space-y-2">
        <h3 class="text-sm font-bold text-amber-400 flex items-center gap-2">
          <i data-lucide="clock" class="w-4 h-4"></i>
          1. Thời gian giữ ghế &amp; thanh toán
        </h3>
        <p>Hệ thống giữ chỗ tối đa <strong>10 phút</strong> tại bước thanh toán. Sau thời gian này nếu giao dịch chưa hoàn tất, ghế sẽ tự động được giải phóng.</p>
      </div>

      <div class="bg-gray-950/70 border border-gray-800/80 rounded-2xl p-5 space-y-2">
        <h3 class="text-sm font-bold text-amber-400 flex items-center gap-2">
          <i data-lucide="user-check" class="w-4 h-4"></i>
          2. Quy định độ tuổi xem phim
        </h3>
        <p>Khách hàng vui lòng tuân thủ phân loại độ tuổi (<strong>P</strong>, <strong>T13</strong>, <strong>T16</strong>, <strong>T18</strong>). Nhân viên rạp có quyền kiểm tra CCCD/thẻ học sinh trước khi vào phòng chiếu.</p>
      </div>

      <div class="bg-gray-950/70 border border-gray-800/80 rounded-2xl p-5 space-y-2">
        <h3 class="text-sm font-bold text-amber-400 flex items-center gap-2">
          <i data-lucide="qr-code" class="w-4 h-4"></i>
          3. Nhận vé &amp; Check-in tại rạp
        </h3>
        <p>Sau khi đặt vé thành công, hệ thống cấp mã đơn hàng và mã QR điện tử. Vui lòng có mặt trước giờ chiếu <strong>15 phút</strong> để quét mã vào rạp và nhận bắp nước (nếu có).</p>
      </div>

      <div class="bg-gray-950/70 border border-gray-800/80 rounded-2xl p-5 space-y-2">
        <h3 class="text-sm font-bold text-amber-400 flex items-center gap-2">
          <i data-lucide="refresh-ccw" class="w-4 h-4"></i>
          4. Chính sách đổi trả &amp; điểm thưởng
        </h3>
        <p>Vé đã xuất không hỗ trợ đổi suất theo yêu cầu cá nhân. Nếu đơn bị hủy do lỗi hệ thống hoặc rạp, toàn bộ <strong>điểm thưởng đã dùng sẽ được hoàn lại</strong> vào tài khoản thành viên.</p>
      </div>
    </div>
  </section>

  <!-- 2. Chính sách bảo mật -->
  <section id="privacy-policy" class="scroll-mt-24 bg-gray-900/80 border border-gray-800 rounded-3xl p-6 sm:p-8 space-y-6">
    <div class="flex items-center gap-3 border-b border-gray-800 pb-4">
      <div class="w-10 h-10 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
        <i data-lucide="shield-check" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="text-lg sm:text-xl font-bold text-white">Chính sách bảo mật</h2>
        <p class="text-xs text-gray-400">Cam kết bảo vệ dữ liệu cá nhân và giao dịch của khách hàng</p>
      </div>
    </div>

    <div class="space-y-4 text-xs sm:text-sm text-gray-300 leading-relaxed">
      <div class="flex items-start gap-3">
        <span class="w-6 h-6 rounded-full bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
        <div>
          <h3 class="font-bold text-white mb-1">Phạm vi thu thập thông tin</h3>
          <p class="text-xs text-gray-400">MovieGo chỉ thu thập họ tên, email và số điện thoại cần thiết để phát hành vé điện tử, tra cứu đơn hàng, tích lũy điểm thành viên và hỗ trợ khi có sự cố suất chiếu.</p>
        </div>
      </div>

      <div class="flex items-start gap-3">
        <span class="w-6 h-6 rounded-full bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
        <div>
          <h3 class="font-bold text-white mb-1">Bảo vệ tài khoản &amp; phiên truy cập</h3>
          <p class="text-xs text-gray-400">Mật khẩu tài khoản được mã hóa một chiều an toàn; mọi biểu mẫu đăng nhập, đăng ký và đặt vé đều được bảo vệ chống giả mạo yêu cầu (CSRF) cùng cookie phiên HttpOnly.</p>
        </div>
      </div>

      <div class="flex items-start gap-3">
        <span class="w-6 h-6 rounded-full bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
        <div>
          <h3 class="font-bold text-white mb-1">Không chia sẻ cho bên thứ ba</h3>
          <p class="text-xs text-gray-400">Chúng tôi tuyệt đối không bán, trao đổi hoặc cung cấp thông tin cá nhân của bạn cho bên thứ ba vì mục đích thương mại khi chưa có sự đồng ý của bạn, trừ trường hợp theo yêu cầu của cơ quan pháp luật.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Câu hỏi thường gặp (FAQ) -->
  <section id="faq" class="scroll-mt-24 bg-gray-900/80 border border-gray-800 rounded-3xl p-6 sm:p-8 space-y-6">
    <div class="flex items-center gap-3 border-b border-gray-800 pb-4">
      <div class="w-10 h-10 rounded-2xl bg-blue-500/15 border border-blue-500/30 text-blue-400 flex items-center justify-center shrink-0">
        <i data-lucide="help-circle" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="text-lg sm:text-xl font-bold text-white">Câu hỏi thường gặp (FAQ)</h2>
        <p class="text-xs text-gray-400">Bấm vào từng câu hỏi để xem câu trả lời chi tiết</p>
      </div>
    </div>

    <div class="space-y-3">
      <?php foreach ($faqs as $idx => $item): ?>
        <div class="bg-gray-950/70 border border-gray-800 rounded-2xl overflow-hidden">
          <button type="button"
                  onclick="toggleFaq(<?= $idx ?>)"
                  aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                  id="faq-btn-<?= $idx ?>"
                  class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left hover:bg-gray-900/70 transition-colors">
            <span class="text-xs sm:text-sm font-bold text-white"><?= htmlspecialchars($item['q']) ?></span>
            <i data-lucide="chevron-down" id="faq-icon-<?= $idx ?>" class="w-4 h-4 text-amber-400 shrink-0 transition-transform duration-200 <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
          </button>
          <div id="faq-ans-<?= $idx ?>" class="<?= $idx === 0 ? '' : 'hidden' ?> px-5 pb-4 pt-1 text-xs text-gray-300 leading-relaxed border-t border-gray-800/70">
            <?= $item['a'] ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Liên hệ trực tiếp -->
  <section class="bg-gradient-to-r from-amber-500/15 via-gray-900 to-gray-900 border border-amber-500/30 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
    <div class="space-y-1.5">
      <h2 class="text-base sm:text-lg font-bold text-white">Vẫn cần hỗ trợ thêm?</h2>
      <p class="text-xs text-gray-300">Đội ngũ CSKH MovieGo làm việc từ <strong>8:00 - 22:00</strong> hằng ngày, sẵn sàng giải đáp mọi yêu cầu của bạn.</p>
      <div class="flex flex-wrap items-center gap-4 pt-1 text-xs text-amber-400 font-semibold">
        <span>Hotline: 1900 6017</span>
        <span>Email: support@moviego.vn</span>
      </div>
    </div>
    <a href="/cinema" class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-gray-950 text-xs font-bold transition-colors">
      <span>Về trang chủ đặt vé</span>
      <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </a>
  </section>
</div>

<script>
  function toggleFaq(idx) {
    const ans = document.getElementById('faq-ans-' + idx);
    const icon = document.getElementById('faq-icon-' + idx);
    const btn = document.getElementById('faq-btn-' + idx);
    if (!ans) return;

    const isHidden = ans.classList.contains('hidden');
    ans.classList.toggle('hidden');
    icon?.classList.toggle('rotate-180', isHidden);
    btn?.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
  }
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>

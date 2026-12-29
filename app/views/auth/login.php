<section class="form-card">
    <p class="eyebrow">Tài khoản</p>
    <h1>Đăng nhập</h1>
    <form>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required>

        <label for="password">Mật khẩu</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <button class="button" type="button" disabled>Đăng nhập (chưa nối xử lý)</button>
    </form>
    <p class="form-note">Chưa có tài khoản? <a href="<?= e(BASE_URL) ?>/register">Đăng ký</a></p>
</section>
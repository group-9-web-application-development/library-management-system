<?php
$registerErrors = isset($errors) && is_array($errors)
    ? $errors
    : (isset($_SESSION['registration_errors']) && is_array($_SESSION['registration_errors'])
        ? $_SESSION['registration_errors']
        : []);
$registerOld = isset($old) && is_array($old)
    ? $old
    : (isset($_SESSION['registration_old']) && is_array($_SESSION['registration_old'])
        ? $_SESSION['registration_old']
        : []);
$registerSuccess = isset($success) && is_string($success)
    ? $success
    : (isset($_SESSION['registration_success']) && is_string($_SESSION['registration_success'])
        ? $_SESSION['registration_success']
        : null);
unset($_SESSION['registration_errors'], $_SESSION['registration_old'], $_SESSION['registration_success']);
$registerCsrfToken = isset($csrfToken) && is_string($csrfToken) ? $csrfToken : '';

if ($registerCsrfToken === '') {
    if (!isset($_SESSION['register_csrf_token']) || !is_string($_SESSION['register_csrf_token'])) {
        $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
    }

    $registerCsrfToken = $_SESSION['register_csrf_token'];
}
?>
<div class="text-center mb-4">
    <h1 id="registerModalTitle" class="h3 fw-bold mb-2 text-primary-emphasis">Create Reader Account</h1>
    <p class="text-primary-emphasis mb-0">Register as a member to borrow books at PNV Library</p>
</div>

<?php if ($registerSuccess !== null): ?>
    <div class="alert alert-success" role="status"><?= e($registerSuccess) ?></div>
<?php endif; ?>

<?php if ($registerErrors): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($registerErrors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(BASE_URL) ?>/register">
    <input type="hidden" name="csrf_token" value="<?= e($registerCsrfToken) ?>">

    <div class="mb-3">
        <label for="register_full_name" class="form-label fw-semibold text-primary-emphasis">Full Name <span class="text-danger">*</span></label>
        <input id="register_full_name" name="full_name" type="text" class="form-control border-warning-subtle rounded-3" placeholder="e.g., Alex Nguyen" autocomplete="name" maxlength="100" value="<?= e($registerOld['full_name'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="register_email" class="form-label fw-semibold text-primary-emphasis">Email <span class="text-danger">*</span></label>
        <input id="register_email" name="email" type="email" class="form-control border-warning-subtle rounded-3" placeholder="e.g., an.nguyen@gmail.com" autocomplete="email" maxlength="150" value="<?= e($registerOld['email'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="register_phone" class="form-label fw-semibold text-primary-emphasis">Phone Number <span class="text-danger">*</span></label>
        <input id="register_phone" name="phone" type="tel" class="form-control border-warning-subtle rounded-3" placeholder="e.g., 0901122334" autocomplete="tel" maxlength="20" value="<?= e($registerOld['phone'] ?? '') ?>" required>
    </div>

    <div class="row">
        <div class="col-sm-6 mb-3">
            <label for="register_password" class="form-label fw-semibold text-primary-emphasis">Password <span class="text-danger">*</span></label>
            <input id="register_password" name="password" type="password" class="form-control border-warning-subtle rounded-3" placeholder="Minimum 6 characters" minlength="6" autocomplete="new-password" required>
        </div>
        <div class="col-sm-6 mb-3">
            <label for="register_confirm_password" class="form-label fw-semibold text-primary-emphasis">Confirm Password <span class="text-danger">*</span></label>
            <input id="register_confirm_password" name="confirm_password" type="password" class="form-control border-warning-subtle rounded-3" placeholder="Re-enter password" minlength="6" autocomplete="new-password" required>
        </div>
    </div>

    <div class="form-check mb-3">
        <input id="register_agree_rules" name="agree_rules" type="checkbox" class="form-check-input" value="1" <?= !empty($registerOld['agree_rules']) ? 'checked' : '' ?> required>
        <label for="register_agree_rules" class="form-check-label text-primary-emphasis">I agree to the library rules</label>
    </div>

    <button
        type="submit"
        class="btn w-100 fw-bold py-2"
        style="--bs-btn-bg: #f4e51c; --bs-btn-color: #101e4b; --bs-btn-border-color: #f4e51c; --bs-btn-hover-bg: #e9da0c; --bs-btn-hover-color: #101e4b; --bs-btn-hover-border-color: #e9da0c;">
        Sign Up
    </button>
</form>

<p class="text-center text-primary-emphasis mt-3 mb-0">
    Already have an account?
    <a href="<?= e(BASE_URL) ?>/login" class="fw-semibold text-primary-emphasis">Sign In</a>
</p>

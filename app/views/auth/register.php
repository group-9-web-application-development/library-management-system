<link rel="stylesheet" href="<?= e(BASE_URL) ?>/public/assets/css/register.css">

<main class="register-page">
    <section class="register-box">
        <a href="<?= e(BASE_URL) ?>/" class="register-close" aria-label="Close">&times;</a>

        <h1 class="register-title">Create Reader Account</h1>
        <p class="register-subtitle">Register as a member to borrow books at PNV Library</p>

        <?php if (!empty($success)): ?>
            <div class="register-success" role="status"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="register-error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e(BASE_URL) ?>/register">
            <div class="register-field">
                <label for="full_name">Full Name <span>*</span></label>
                <input id="full_name" name="full_name" type="text" placeholder="e.g., Alex Nguyen" maxlength="100" value="<?= e($old['full_name'] ?? '') ?>" required>
            </div>

            <div class="register-field">
                <label for="email">Email <span>*</span></label>
                <input id="email" name="email" type="email" placeholder="vd: an.nguyen@gmail.com" maxlength="150" value="<?= e($old['email'] ?? '') ?>" required>
            </div>

            <div class="register-field">
                <label for="phone">Phone Number <span>*</span></label>
                <input id="phone" name="phone" type="tel" placeholder="vd: 0901122334" maxlength="20" value="<?= e($old['phone'] ?? '') ?>" required>
            </div>

            <div class="register-row">
                <div class="register-field">
                    <label for="password">Password <span>*</span></label>
                    <input id="password" name="password" type="password" placeholder="Minimum 6 characters" minlength="6" required>
                </div>
                <div class="register-field">
                    <label for="confirm_password">Confirm Password <span>*</span></label>
                    <input id="confirm_password" name="confirm_password" type="password" placeholder="Re-enter password" minlength="6" required>
                </div>
            </div>

            <div class="register-agree">
                <input id="agree_rules" name="agree_rules" type="checkbox" value="1" <?= !empty($old['agree_rules']) ? 'checked' : '' ?> required>
                <label for="agree_rules">I agree to the <a href="#">library rules</a></label>
            </div>

            <button type="submit" class="register-button">Sign Up</button>
        </form>

<p class="register-signin">
    Already have an account? <a href="<?= e(BASE_URL) ?>/login">Sign In</a>
</p>    </section>
</main>

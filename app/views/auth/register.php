
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <section class="card border border-warning-subtle rounded-3 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2 text-primary-emphasis">
                            Create Reader Account
                        </h1>
                        <p class="text-primary-emphasis mb-0">
                            Register as a member to borrow books at PNV Library
                        </p>
                    </div>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success" role="status">
                            <?= e($success) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post"
                          action="<?= e(BASE_URL) ?>/register">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($csrfToken ?? '') ?>">

                        <div class="mb-3">
                            <label for="full_name"
                                   class="form-label fw-semibold text-primary-emphasis">
                                Full Name <span class="text-danger">*</span>
                            </label>

                            <input id="full_name"
                                   name="full_name"
                                   type="text"
                                   class="form-control border-warning-subtle rounded-3"
                                   placeholder="e.g., Alex Nguyen"
                                   autocomplete="name"
                                   maxlength="100"
                                   value="<?= e($old['full_name'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="email"
                                   class="form-label fw-semibold text-primary-emphasis">
                                Email <span class="text-danger">*</span>
                            </label>

                            <input id="email"
                                   name="email"
                                   type="email"
                                   class="form-control border-warning-subtle rounded-3"
                                   placeholder="e.g., an.nguyen@gmail.com"
                                   autocomplete="email"
                                   maxlength="150"
                                   value="<?= e($old['email'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="phone"
                                   class="form-label fw-semibold text-primary-emphasis">
                                Phone Number <span class="text-danger">*</span>
                            </label>

                            <input id="phone"
                                   name="phone"
                                   type="tel"
                                   class="form-control border-warning-subtle rounded-3"
                                   placeholder="e.g., 0901122334"
                                   autocomplete="tel"
                                   maxlength="20"
                                   value="<?= e($old['phone'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label for="password"
                                       class="form-label fw-semibold text-primary-emphasis">
                                    Password <span class="text-danger">*</span>
                                </label>

                                <input id="password"
                                       name="password"
                                       type="password"
                                       class="form-control border-warning-subtle rounded-3"
                                       placeholder="Minimum 6 characters"
                                       minlength="6"
                                       autocomplete="new-password"
                                       required>
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="confirm_password"
                                       class="form-label fw-semibold text-primary-emphasis">
                                    Confirm Password <span class="text-danger">*</span>
                                </label>

                                <input id="confirm_password"
                                       name="confirm_password"
                                       type="password"
                                       class="form-control border-warning-subtle rounded-3"
                                       placeholder="Re-enter password"
                                       minlength="6"
                                       autocomplete="new-password"
                                       required>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input id="agree_rules"
                                   name="agree_rules"
                                   type="checkbox"
                                   class="form-check-input"
                                   value="1"
                                   <?= !empty($old['agree_rules']) ? 'checked' : '' ?>
                                   required>

                            <label for="agree_rules"
                                   class="form-check-label text-primary-emphasis">
                                I agree to the library rules
                            </label>
                        </div>

                        <button type="submit"
                                class="btn w-100 fw-bold py-2"
                                style="--bs-btn-bg: #f4e51c;
                                       --bs-btn-color: #101e4b;
                                       --bs-btn-border-color: #f4e51c;
                                       --bs-btn-hover-bg: #e9da0c;
                                       --bs-btn-hover-color: #101e4b;
                                       --bs-btn-hover-border-color: #e9da0c;">
                            Sign Up
                        </button>
                    </form>

                    <p class="text-center text-primary-emphasis mt-3 mb-0">
                        Already have an account?
                        <a href="<?= e(BASE_URL) ?>/login"
                           class="fw-semibold text-primary-emphasis">
                            Sign In
                        </a>
                    </p>

                </div>
            </section>
        </div>
    </div>
</main>

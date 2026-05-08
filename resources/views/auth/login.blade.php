<!-- ✅ Bootstrap (REQUIRED) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    /* ===== BACKGROUND ===== */
    .bg-ims-gradient {
        background: linear-gradient(-45deg, #0f172a, #1f2937, #020617);
        background-size: 400% 400%;
        animation: gradientMove 10s ease infinite;
    }

    @keyframes gradientMove {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* ===== GLASS CARD ===== */
    .glass-card {
        backdrop-filter: blur(20px);
        background: rgba(17, 24, 39, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }

    /* ===== BANNER ===== */
    .ims-banner {
        height: 160px;
        position: relative;
    }

    .ims-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.6);
    }

    .ims-banner-overlay {
        position: absolute;
        bottom: 15px;
        left: 20px;
        color: #fff;
    }

    /* ===== INPUT ===== */
    .form-control {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.12);
        border-color: #f39c12;
        box-shadow: 0 0 0 2px rgba(243, 156, 18, 0.3);
        color: #fff;
    }

    /* ===== LABEL ===== */
    .form-floating label {
        color: #aaa;
    }

    /* ===== BUTTON ===== */
    .btn-ims-primary {
        background: linear-gradient(135deg, #f39c12, #ffb347);
        border: none;
        transition: 0.3s;
    }

    .btn-ims-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(243, 156, 18, 0.4);
    }

    /* btn back */

    .back-btn-top {
        position: absolute;
        top: 18px;
        left: 18px;

        display: flex;
        align-items: center;
        gap: 6px;

        padding: 6px 12px;
        font-size: 13px;
        font-weight: 500;

        color: #fff;
        text-decoration: none;

        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;

        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);

        transition: all 0.3s ease;
    }

    /* Hover effect 🔥 */
    .back-btn-top:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateX(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.3);
    }

    /* Icon animation */
    .back-btn-top i {
        transition: transform 0.3s;
    }

    .back-btn-top:hover i {
        transform: translateX(-3px);
    }

    /* ===== TEXT ===== */
    .text-muted-light {
        color: rgba(255, 255, 255, 0.6);
    }
</style>

<div class="min-vh-100 d-flex align-items-center justify-content-center bg-ims-gradient">

    <div class="container" style="max-width: 420px;">

        <div class="glass-card">

            <!-- Banner -->
            <div class="ims-banner">
                <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?q=80&w=800">

                <!-- BACK BUTTON TOP -->
                <a href="{{ url('/welcome') }}" class="back-btn-top">
                    <i class="bi bi-arrow-left"></i>
                    <span>Back</span>
                </a>

                <div class="ims-banner-overlay">
                    <h5 class="fw-bold">IMS Terminal</h5>
                    <small class="text-muted-light">Smart Inventory Control</small>
                </div>
            </div>

            <!-- Form -->
            <div class="p-4 text-white">

                <h3 class="fw-bold mb-1">Welcome Back</h3>
                <p class="text-muted-light mb-4">Login to continue</p>

                <!-- SESSION -->
                @if (session('status'))
                <div class="alert alert-success small">
                    {{ session('status') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="form-floating mb-3">
                        <input type="email" name="email" id="email"
                            class="form-control"
                            placeholder="Email"
                            value="{{ old('email') }}" required>
                        <label>Email Address</label>
                    </div>

                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <!-- PASSWORD -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="password" name="password" id="password"
                            class="form-control"
                            placeholder="Password" required>
                        <label>Password</label>

                        <span onclick="togglePassword()"
                            style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;">
                            <i id="eyeIcon" class="bi bi-eye"></i>
                        </span>
                    </div>

                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <!-- REMEMBER -->
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input">
                        <label class="form-check-label text-muted-light">
                            Remember me
                        </label>
                    </div>

                    <!-- FORGOT -->
                    @if (Route::has('password.request'))
                    <div class="text-end mb-3">
                        <a href="{{ route('password.request') }}" class="text-warning small">
                            Forgot password?
                        </a>
                    </div>
                    @endif

                    <!-- BUTTON -->
                    <button class="btn btn-ims-primary w-100 py-3 fw-bold rounded-3">
                        LOGIN
                    </button>
                </form>

                <!-- REGISTER -->
                <div class="text-center mt-4">
                    <small class="text-muted-light">
                        New user?
                        <a href="{{ route('register') }}" class="text-warning fw-bold">
                            Create account
                        </a>
                    </small>
                </div>

            </div>
        </div>

        <div class="text-center mt-4 text-muted-light small">
            © 2026 IMS • Secure Access System
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        let input = document.getElementById("password");
        input.type = input.type === "password" ? "text" : "password";
    }
</script>
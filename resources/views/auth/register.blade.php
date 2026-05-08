<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600;700&display=swap');

:root {
    --primary-coffee: #6F4E37;
    --secondary-mocha: #A68966;
    --artisan-cream: #FDFBF7;
    --text-dark: #2C2C2C;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #1f2937, #111827);
}

/* Card */
.art-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.2);
}

/* Header Image */
.art-header {
    height: 160px;
    background: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=600') center/cover;
    position: relative;
}

.art-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 20px;
    color: white;
}

/* Inputs */
.art-input {
    background: #fafafa;
    border: 1px solid #eee;
    padding: 12px 15px;
    border-radius: 10px;
    transition: 0.3s;
}

.art-input:focus {
    border-color: var(--secondary-mocha);
    box-shadow: 0 0 0 0.2rem rgba(166, 137, 102, 0.2);
}

/* Button */
.btn-coffee {
    background: var(--primary-coffee);
    border: none;
    color: white;
    transition: 0.3s;
}

.btn-coffee:hover {
    background: white;
    color: var(--primary-coffee);
    border: 1px solid var(--primary-coffee);
}
</style>


<div class="min-vh-100 d-flex align-items-center justify-content-center">

    <div style="width: 420px;">

        <div class="bg-white art-card">

            <!-- Header -->
            <div class="art-header">
                <div class="art-overlay">
                    <h4 class="fw-bold mb-0">Create Account</h4>
                    <small>Join Inventory System</small>
                </div>
            </div>

            <!-- Form -->
            <div class="p-4">

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control art-input">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control art-input">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="small fw-bold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control art-input">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="small fw-bold text-secondary">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control art-input">
                    </div>

                    <!-- Button -->
                    <button class="btn btn-coffee w-100 py-2 fw-bold rounded-3">
                        Register
                    </button>

                </form>

                <!-- Login -->
                <div class="text-center mt-4 border-top pt-3">
                    <small class="text-muted">
                        Already registered?
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: var(--primary-coffee);">
                            Login
                        </a>
                    </small>
                </div>

            </div>

        </div>

    </div>

</div>

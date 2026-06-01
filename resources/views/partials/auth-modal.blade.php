<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-dark" id="authModalLabel">Selamat Datang di REUSED.CO</h5>
                <button type="button" class="btn-close" data-bs-close="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Nav Tabs Antara Login & Register -->
                <nav>
                    <div class="nav nav-tabs border-bottom-0 mb-3" id="nav-tab" role="tablist">
                        <button class="nav-link active fw-bold text-dark w-50" id="nav-login-tab" data-bs-toggle="tab" data-bs-target="#nav-login" type="button" role="tab">Login</button>
                        <button class="nav-link fw-bold text-dark w-50" id="nav-register-tab" data-bs-toggle="tab" data-bs-target="#nav-register" type="button" role="tab">Register</button>
                    </div>
                </nav>

                <div class="tab-content" id="nav-tabContent">
                    <!-- Form Login -->
                    <div class="tab-pane fade show active" id="nav-login" role="tabpanel">
                        <form action="{{ url('/login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="login_email" class="form-label">Email</label>
                                <input type="email" name="email" id="login_email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="login_password" class="form-label">Password</label>
                                <input type="password" name="password" id="login_password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Masuk</button>
                        </form>
                    </div>

                    <!-- Form Register -->
                    <div class="tab-pane fade" id="nav-register" role="tabpanel">
                        <form action="{{ url('/register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="reg_name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" id="reg_name" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label for="reg_email" class="form-label">Email</label>
                                <input type="email" name="email" id="reg_email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="reg_password" class="form-label">Password</label>
                                <input type="password" name="password" id="reg_password" class="form-control" placeholder="Minimal 8 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label for="reg_role" class="form-label">Daftar Sebagai</label>
                                <select name="role" id="reg_role" class="form-select">
                                    <option value="user">Pembeli (User)</option>
                                    <option value="penjual">Penjual</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-bold text-warning">Daftar Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

</head>

<body class="bg-base-200 min-h-screen flex items-center justify-center">
    <div class="card w-full max-w-md bg-base-100 shadow-xl">
        <div class="card-body">
            <h1 class="text-3xl font-bold text-center mb-4">Crear cuenta</h1>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-error" id="error-message">
                    <span><?= htmlspecialchars($_SESSION['error']) ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div id="alert-container"></div>

            <form id="create-account-form" class="space-y-4">
                <div class="form-control">
                    <label for="name" class="label">
                        <span class="label-text">Nombre</span>
                    </label>
                    <input type="text" id="name" name="name" required
                        placeholder="Tu nombre completo"
                        class="input input-bordered w-full" />
                </div>

                <div class="form-control">
                    <label for="email" class="label">
                        <span class="label-text">Correo electrónico</span>
                    </label>
                    <input type="email" id="email" name="email" required
                        placeholder="tu@correo.com"
                        class="input input-bordered w-full" />
                </div>

                <div class="form-control">
                    <label for="password" class="label">
                        <span class="label-text">Contraseña</span>
                    </label>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        minlength="6"
                        class="input input-bordered w-full" />
                </div>

                <div class="form-control">
                    <label for="confirm-password" class="label">
                        <span class="label-text">Confirmar contraseña</span>
                    </label>
                    <input type="password" id="confirm-password" name="confirm_password" required
                        placeholder="••••••••"
                        minlength="6"
                        class="input input-bordered w-full" />
                </div>

                <div class="form-control mt-6">
                    <button type="submit" id="create-account-btn" class="btn btn-primary w-full">
                        <span id="btn-text">Crear cuenta</span>
                        <span id="btn-loading" class="loading loading-spinner loading-sm hidden"></span>
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="<?= url('/login') ?>" class="link link-primary text-sm">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('create-account-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const createBtn = document.getElementById('create-account-btn');
            const btnText = document.getElementById('btn-text');
            const btnLoading = document.getElementById('btn-loading');
            const alertContainer = document.getElementById('alert-container');
            const errorMessage = document.getElementById('error-message');

            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
            alertContainer.innerHTML = '';

            // validar que las contraseñas coincidan
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (password !== confirmPassword) {
                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        <span>Las contraseñas no coinciden</span>
                    </div>
                `;
                return;
            }

            // validar longitud minima de contraseña
            if (password.length < 6) {
                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        <span>La contraseña debe tener al menos 6 caracteres</span>
                    </div>
                `;
                return;
            }

            createBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');

            try {
                const form = e.currentTarget;
                const formData = new FormData(form);

                const response = await fetch('<?= url('/create-account') ?>', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    const redirectTo = data.data?.redirect ?? '<?= url('/dashboard') ?>';
                    window.location.href = redirectTo;
                    return;
                }

                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        <span>${data.message ?? 'No fue posible crear la cuenta.'}</span>
                    </div>
                `;
            } catch (error) {
                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        <span>Hubo un problema con la conexión. Intenta de nuevo.</span>
                    </div>
                `;
            }

            createBtn.disabled = false;
            btnText.classList.remove('hidden');
            btnLoading.classList.add('hidden');
        });
    </script>
</body>


</html>
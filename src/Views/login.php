<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

</head>

<body class="bg-base-200 min-h-screen flex items-center justify-center">
    <div class="card w-full max-w-md bg-base-100 shadow-xl">
        <div class="card-body">
            <h1 class="text-3xl font-bold text-center mb-4">Iniciar sesión</h1>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-error" id="error-message">
                    <span><?= htmlspecialchars($_SESSION['error']) ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div id="alert-container"></div>

            <form id="login-form" class="space-y-4">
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
                        class="input input-bordered w-full" />
                </div>

                <div class="form-control mt-6">
                    <button type="submit" id="login-btn" class="btn btn-primary w-full">
                        <span id="btn-text">Entrar</span>
                        <span id="btn-loading" class="loading loading-spinner loading-sm hidden"></span>
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="<?= url('/create-account') ?>" class="link link-primary text-sm">
                        ¿No tienes cuenta? Crear cuenta
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('login-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const loginBtn = document.getElementById('login-btn');
            const btnText = document.getElementById('btn-text');
            const btnLoading = document.getElementById('btn-loading');
            const alertContainer = document.getElementById('alert-container');
            const errorMessage = document.getElementById('error-message');

            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
            alertContainer.innerHTML = '';

            loginBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');

            try {
                const form = e.currentTarget;
                const formData = new FormData(form);

                const response = await fetch('<?= url('/login') ?>', {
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
                        <span>${data.message ?? 'No fue posible iniciar sesión.'}</span>
                    </div>
                `;
            } catch (error) {
                alertContainer.innerHTML = `
                    <div class="alert alert-error">
                        <span>Hubo un problema con la conexión. Intenta de nuevo.</span>
                    </div>
                `;
            }

            loginBtn.disabled = false;
            btnText.classList.remove('hidden');
            btnLoading.classList.add('hidden');
        });
    </script>
</body>


</html>
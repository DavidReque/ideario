<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Settings</title>

  <script src="https://cdn.tailwindcss.com"></script>


  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'settings'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-4xl mx-auto px-6 py-8">
          <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Configuración</h1>
            <p class="text-base-content/70">Administra tu cuenta y preferencias</p>
          </div>

          <div class="space-y-6">
            <div class="card bg-base-100 border border-base-300 shadow-sm">
              <div class="card-body">
                <h2 class="card-title mb-4">Información del Perfil</h2>
                <div id="profile-alert"></div>

                <form id="profile-form" method="POST" action="<?= url('/settings') ?>" class="space-y-4">
                  <div class="form-control">
                    <label class="label">
                      <span class="label-text font-semibold">Nombre completo</span>
                    </label>
                    <input
                      type="text"
                      name="name"
                      class="input input-bordered w-full"
                      value="<?= htmlspecialchars($user['name']) ?>"
                      required />
                  </div>

                  <div class="form-control">
                    <label class="label">
                      <span class="label-text font-semibold">Correo electrónico</span>
                    </label>
                    <input
                      type="email"
                      name="email"
                      class="input input-bordered w-full"
                      value="<?= htmlspecialchars($user['email']) ?>"
                      required />
                  </div>

                  <div class="card-actions justify-end mt-6">
                    <button type="submit" id="profile-submit" class="btn btn-primary">
                      <span id="profile-btn-text">Guardar cambios</span>
                      <span id="profile-btn-loading" class="loading loading-spinner loading-sm hidden"></span>
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="card bg-base-100 border border-base-300 shadow-sm">
              <div class="card-body">
                <h2 class="card-title mb-4">Cambiar Contraseña</h2>

                <div id="password-alert"></div>

                <form id="password-form" method="POST" action="<?= url('/settings/password') ?>" class="space-y-4">
                  <div class="form-control">
                    <label class="label">
                      <span class="label-text font-semibold">Contraseña actual</span>
                    </label>
                    <input
                      type="password"
                      name="current_password"
                      class="input input-bordered w-full"
                      placeholder="••••••••"
                      required />
                  </div>

                  <div class="form-control">
                    <label class="label">
                      <span class="label-text font-semibold">Nueva contraseña</span>
                    </label>
                    <input
                      type="password"
                      name="new_password"
                      class="input input-bordered w-full"
                      placeholder="••••••••"
                      minlength="8"
                      required />
                  </div>

                  <div class="form-control">
                    <label class="label">
                      <span class="label-text font-semibold">Confirmar nueva contraseña</span>
                    </label>
                    <input
                      type="password"
                      name="confirm_password"
                      class="input input-bordered w-full"
                      placeholder="••••••••"
                      minlength="8"
                      required />
                  </div>

                  <div class="card-actions justify-end mt-6">
                    <button type="submit" id="password-submit" class="btn btn-primary">
                      <span id="password-btn-text">Actualizar contraseña</span>
                      <span id="password-btn-loading" class="loading loading-spinner loading-sm hidden"></span>
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="card bg-base-100 border border-error shadow-sm">
              <div class="card-body">
                <h2 class="card-title text-error mb-4">Zona de Peligro</h2>

                <div class="space-y-4">
                  <div>
                    <p class="font-semibold mb-2">Eliminar cuenta</p>
                    <p class="text-sm text-base-content/70 mb-4">Una vez que elimines tu cuenta, no hay vuelta atrás. Por favor, ten cuidado.</p>
                    <div id="danger-alert"></div>
                    <button type="button" id="delete-account-btn" class="btn btn-error btn-outline">Eliminar mi cuenta</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/components/sidebar.php'; ?>
  </div>
<script>
  const profileForm = document.getElementById('profile-form');

  if (profileForm) {
    profileForm.addEventListener('submit', async (e) => {

      e.preventDefault();
      const alertBox = document.getElementById('profile-alert');
      const btn = document.getElementById('profile-submit');
      const btnText = document.getElementById('profile-btn-text');
      const btnLoading = document.getElementById('profile-btn-loading');

      alertBox.innerHTML = '';
      btn.disabled = true; btnText.classList.add('hidden'); btnLoading.classList.remove('hidden');
      try {
        const formData = new FormData(profileForm);
        const res = await fetch(profileForm.action, { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
          alertBox.innerHTML = `<div class="alert alert-success"><span>${data.message ?? 'Guardado'}</span></div>`;
          setTimeout(() => window.location.reload(), 700);
        } else {
          alertBox.innerHTML = `<div class="alert alert-error"><span>${data.message ?? 'No se pudo guardar'}</span></div>`;
        }
      } catch (err) {
        alertBox.innerHTML = `<div class=\"alert alert-error\"><span>Problema de conexión. Intenta de nuevo.</span></div>`;
      }
      btn.disabled = false; btnText.classList.remove('hidden'); btnLoading.classList.add('hidden');
    });
  }

  const passwordForm = document.getElementById('password-form');
  if (passwordForm) {
    passwordForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const alertBox = document.getElementById('password-alert');
      const btn = document.getElementById('password-submit');
      const btnText = document.getElementById('password-btn-text');
      const btnLoading = document.getElementById('password-btn-loading');

      alertBox.innerHTML = '';
      btn.disabled = true; btnText.classList.add('hidden'); btnLoading.classList.remove('hidden');
      try {
        const formData = new FormData(passwordForm);
        const res = await fetch(passwordForm.action, { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
          alertBox.innerHTML = `<div class="alert alert-success"><span>${data.message ?? 'Contraseña actualizada'}</span></div>`;
          passwordForm.reset();
        } else {
          alertBox.innerHTML = `<div class="alert alert-error"><span>${data.message ?? 'No se pudo actualizar'}</span></div>`;
        }
      } catch (err) {
        alertBox.innerHTML = `<div class=\"alert alert-error\"><span>Problema de conexión. Intenta de nuevo.</span></div>`;
      }
      btn.disabled = false; btnText.classList.remove('hidden'); btnLoading.classList.add('hidden');
    });
  }

  // eliminar cuenta soft delete
  const deleteBtn = document.getElementById('delete-account-btn');
  if (deleteBtn) {
    deleteBtn.addEventListener('click', async () => {
      if (!confirm('¿Seguro que quieres eliminar tu cuenta? Esta acción se puede revertir por soporte, pero desactiva tu acceso.')) {
        return;
      }
      const alertBox = document.getElementById('danger-alert');
      deleteBtn.disabled = true;
      try {
        const res = await fetch('<?= url('/settings/delete-account') ?>', { method: 'POST' });
        const data = await res.json();
        if (data.success) {
          alertBox.innerHTML = `<div class="alert alert-success"><span>${data.message ?? 'Cuenta eliminada'}</span></div>`;
          setTimeout(() => { window.location.href = data.data?.redirect ?? '<?= url('/login') ?>'; }, 600);
        } else {
          alertBox.innerHTML = `<div class="alert alert-error"><span>${data.message ?? 'No se pudo eliminar la cuenta'}</span></div>`;
          deleteBtn.disabled = false;
        }
      } catch (err) {
        alertBox.innerHTML = `<div class="alert alert-error"><span>Problema de conexión. Intenta de nuevo.</span></div>`;
        deleteBtn.disabled = false;
      }
    });
  }
</script>

</body>

</html>
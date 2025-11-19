<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración - Ideario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  
  <div class="drawer lg:drawer-open">
    <input id="admin-drawer" type="checkbox" class="drawer-toggle" />
    
    <div class="drawer-content flex flex-col">
      
      <!-- navbar -->
      <div class="navbar bg-base-100 shadow-sm">
        <div class="flex-none lg:hidden">
          <label for="admin-drawer" class="btn btn-square btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </label>
        </div>
        <div class="flex-1">
          <a href="<?= url('/admin/dashboard') ?>" class="text-xl lg:text-2xl font-bold px-2 lg:px-4">Ideario Admin</a>
        </div>
        <div class="flex-none gap-2">
          <a href="<?= url('/dashboard') ?>" class="btn btn-ghost btn-sm hidden sm:flex">Ver sitio</a>
          <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar placeholder">
              <div class="bg-primary text-primary-content w-10 rounded-full">
                <span><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
              </div>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 p-2 shadow">
              <li><a href="<?= url('/profile') ?>">Mi perfil</a></li>
              <li><a href="<?= url('/settings') ?>">Configuración</a></li>
              <li><a href="<?= url('/logout') ?>">Cerrar sesión</a></li>
            </ul>
          </div>
        </div>
      </div>

      <main class="flex-1 p-4 md:p-6 lg:p-8">
        <div class="mb-6 lg:mb-8">
          <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold mb-2">Dashboard Administrativo</h1>
          <p class="text-sm md:text-base text-base-content/70">Resumen general del sistema</p>
        </div>

        <!-- estadisticas de usuarios -->
      <div class="mb-6 lg:mb-8">
        <h2 class="text-xl md:text-2xl font-bold mb-4">Usuarios</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <div class="stat-title">Total Usuarios</div>
              <div class="stat-value text-primary"><?= $userStats['total'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
              </div>
              <div class="stat-title">Nuevos (30 días)</div>
              <div class="stat-value text-success"><?= $userStats['new_last_30_days'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </div>
              <div class="stat-title">Eliminados</div>
              <div class="stat-value text-error"><?= $userStats['deleted'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-title">Por Rol</div>
              <div class="stat-desc mt-2">
                <?php foreach ($userStats['by_role'] as $role): ?>
                  <div class="flex justify-between text-sm">
                    <span><?= htmlspecialchars($role['name']) ?>:</span>
                    <span class="font-semibold"><?= $role['count'] ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- estadisticas de articulos -->
      <div class="mb-6 lg:mb-8">
        <h2 class="text-xl md:text-2xl font-bold mb-4">Artículos</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <div class="stat-title">Total Artículos</div>
              <div class="stat-value text-secondary"><?= $storyStats['total'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div class="stat-title">Nuevos (30 días)</div>
              <div class="stat-value text-success"><?= $storyStats['new_last_30_days'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-figure text-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-8 w-8 stroke-current">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </div>
              <div class="stat-title">Eliminados</div>
              <div class="stat-value text-error"><?= $storyStats['deleted'] ?></div>
            </div>
          </div>

          <div class="stats shadow">
            <div class="stat">
              <div class="stat-title">Por Estado</div>
              <div class="stat-desc mt-2">
                <?php foreach ($storyStats['by_status'] as $status): ?>
                  <div class="flex justify-between text-sm">
                    <span class="capitalize"><?= htmlspecialchars($status['status']) ?>:</span>
                    <span class="font-semibold"><?= $status['count'] ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- acceso rapido -->
      <div>
        <h2 class="text-xl md:text-2xl font-bold mb-4">Acceso Rápido</h2>
        <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
          <a href="<?= url('/admin/users') ?>" class="btn btn-primary">Gestionar Usuarios</a>
          <a href="<?= url('/admin/stories') ?>" class="btn btn-secondary">Gestionar Artículos</a>
        </div>
      </div>
      </main>
    </div>

      <!-- Drawer Sidebar -->
    <div class="drawer-side z-40">
      <label for="admin-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
      <aside class="bg-base-100 min-h-full w-64">
        <div class="sticky top-0 z-20 bg-base-100 bg-opacity-90 backdrop-blur py-3 px-4 border-b border-base-300">
          <a href="<?= url('/admin/dashboard') ?>" class="text-xl font-bold">Ideario Admin</a>
        </div>
        <ul class="menu p-4">
          <li><a class="active" href="<?= url('/admin/dashboard') ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
            </svg>
            Dashboard
          </a></li>
          <li><a href="<?= url('/admin/users') ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            Usuarios
          </a></li>
          <li><a href="<?= url('/admin/stories') ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            Artículos
          </a></li>
        </ul>
      </aside>
    </div>
  </div>
</body>

</html>


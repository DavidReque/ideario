<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Artículos - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
  
  <!-- datatables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.min.css">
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
          <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold mb-2">Gestión de Artículos</h1>
          <p class="text-sm md:text-base text-base-content/70">Administra todos los artículos del sistema</p>
        </div>

        <!-- tabla de articulos -->
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body p-4 md:p-6">
            <div class="overflow-x-auto">
              <table id="storiesTable" class="table table-zebra w-full">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th class="hidden lg:table-cell">Autor</th>
                    <th>Estado</th>
                    <th class="hidden md:table-cell">Visibilidad</th>
                    <th class="hidden lg:table-cell">Fecha</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($stories as $s): ?>
                    <tr>
                      <td><?= $s['id'] ?></td>
                      <td>
                        <div class="max-w-xs">
                          <div class="font-semibold truncate"><?= htmlspecialchars($s['title']) ?></div>
                          <?php if ($s['summary']): ?>
                            <div class="text-xs text-base-content/70 truncate hidden sm:block"><?= htmlspecialchars($s['summary']) ?></div>
                          <?php endif; ?>
                          <?php if ($s['deleted_at']): ?>
                            <span class="badge badge-error badge-xs mt-1">Eliminado</span>
                          <?php endif; ?>
                        </div>
                      </td>
                      <td class="hidden lg:table-cell">
                        <div class="text-sm">
                          <div class="font-medium"><?= htmlspecialchars($s['author_name']) ?></div>
                          <div class="text-xs text-base-content/70"><?= htmlspecialchars($s['author_email']) ?></div>
                        </div>
                      </td>
                      <td>
                        <select class="select select-bordered select-xs md:select-sm" onchange="changeStatus(<?= $s['id'] ?>, this.value)" <?= $s['deleted_at'] ? 'disabled' : '' ?>>
                          <option value="draft" <?= $s['status'] === 'draft' ? 'selected' : '' ?>>Borrador</option>
                          <option value="published" <?= $s['status'] === 'published' ? 'selected' : '' ?>>Publicado</option>
                          <option value="archived" <?= $s['status'] === 'archived' ? 'selected' : '' ?>>Archivado</option>
                        </select>
                      </td>
                      <td class="hidden md:table-cell">
                        <?php if ($s['visibility'] === 'public'): ?>
                          <span class="badge badge-success badge-sm">Público</span>
                        <?php elseif ($s['visibility'] === 'followers'): ?>
                          <span class="badge badge-info badge-sm">Seguidores</span>
                        <?php else: ?>
                          <span class="badge badge-ghost badge-sm">Privado</span>
                        <?php endif; ?>
                      </td>
                      <td class="hidden lg:table-cell"><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
                      <td>
                        <div class="flex gap-1 md:gap-2">
                          <?php if (!$s['deleted_at']): ?>
                            <?php if ($s['status'] === 'published'): ?>
                              <a href="<?= url('/story?slug=' . urlencode($s['slug'])) ?>" class="btn btn-xs md:btn-sm btn-ghost" target="_blank" title="Ver">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                              </a>
                            <?php endif; ?>
                            <button onclick="deleteStory(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['title'])) ?>')" class="btn btn-xs md:btn-sm btn-ghost text-error" title="Eliminar">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                              </svg>
                            </button>
                          <?php else: ?>
                            <button onclick="restoreStory(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['title'])) ?>')" class="btn btn-xs md:btn-sm btn-success" title="Restaurar">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                              </svg>
                            </button>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- drawer sidebar -->
    <div class="drawer-side z-40">
      <label for="admin-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
      <aside class="bg-base-100 min-h-full w-64">
        <div class="sticky top-0 z-20 bg-base-100 bg-opacity-90 backdrop-blur py-3 px-4 border-b border-base-300">
          <a href="<?= url('/admin/dashboard') ?>" class="text-xl font-bold">Ideario Admin</a>
        </div>
        <ul class="menu p-4">
          <li><a href="<?= url('/admin/dashboard') ?>">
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
          <li><a class="active" href="<?= url('/admin/stories') ?>">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            Artículos
          </a></li>
        </ul>
      </aside>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
  
  <script>
    // inicializar DataTable
    $(document).ready(function() {
      $('#storiesTable').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json'
        },
        order: [[0, 'desc']],
        pageLength: 25,
        responsive: true
      });
    });

    // cambiar estado
    async function changeStatus(id, status) {
      try {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('status', status);
        
        const response = await fetch('<?= url('/admin/stories/change-status') ?>', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
          showToast(data.message, 'success');
        } else {
          showToast(data.message, 'error');
          setTimeout(() => window.location.reload(), 1000);
        }
      } catch (error) {
        showToast('Error al cambiar estado', 'error');
        setTimeout(() => window.location.reload(), 1000);
      }
    }

    async function deleteStory(id, title) {
      if (!confirm(`¿Estás seguro de eliminar el artículo "${title}"?`)) return;
      
      try {
        const formData = new FormData();
        formData.append('id', id);
        
        const response = await fetch('<?= url('/admin/stories/delete') ?>', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
          showToast(data.message, 'success');
          setTimeout(() => window.location.reload(), 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (error) {
        showToast('Error al eliminar artículo', 'error');
      }
    }

    async function restoreStory(id, title) {
      if (!confirm(`¿Restaurar el artículo "${title}"?`)) return;
      
      try {
        const formData = new FormData();
        formData.append('id', id);
        
        const response = await fetch('<?= url('/admin/stories/restore') ?>', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
          showToast(data.message, 'success');
          setTimeout(() => window.location.reload(), 1000);
        } else {
          showToast(data.message, 'error');
        }
      } catch (error) {
        showToast('Error al restaurar artículo', 'error');
      }
    }

    function showToast(message, type = 'info') {
      const toast = document.createElement('div');
      toast.className = `alert alert-${type === 'error' ? 'error' : 'success'} fixed top-4 right-4 w-auto max-w-md shadow-lg z-50`;
      toast.innerHTML = `<span>${message}</span>`;
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 3000);
    }
  </script>
</body>

</html>

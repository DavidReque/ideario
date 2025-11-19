<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Mis articulos</title>

  <script src="https://cdn.tailwindcss.com"></script>


  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'stories'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-6xl mx-auto px-6 py-8">
          <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
              <h1 class="text-4xl font-bold mb-2">Mis Artículos</h1>
              <p class="text-base-content/70">Administra tus publicaciones y borradores</p>
            </div>
            <a href="<?= url('/new-story') ?>" class="btn btn-primary gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
              Nuevo artículo
            </a>
          </div>

          <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="flex gap-2">
              <?php
                $status = $currentStatus ?? null;
                $isAll = !$status;
              ?>
              <a href="<?= url('/me/stories') ?>" class="btn btn-sm <?= $isAll ? 'btn-active' : 'btn-ghost' ?>">Todos</a>
              <a href="<?= url('/me/stories') ?>?status=published" class="btn btn-sm <?= $status === 'published' ? 'btn-active' : 'btn-ghost' ?>">Publicados</a>
              <a href="<?= url('/me/stories') ?>?status=draft" class="btn btn-sm <?= $status === 'draft' ? 'btn-active' : 'btn-ghost' ?>">Borradores</a>
              <a href="<?= url('/me/stories') ?>?status=archived" class="btn btn-sm <?= $status === 'archived' ? 'btn-active' : 'btn-ghost' ?>">Archivados</a>
            </div>
            <div class="stats stats-horizontal shadow-sm">
              <div class="stat py-2 px-4">
                <div class="stat-title text-xs">Total</div>
                <div class="stat-value text-lg"><?= (int)($counts['total'] ?? 0) ?></div>
              </div>
              <div class="stat py-2 px-4">
                <div class="stat-title text-xs">Publicados</div>
                <div class="stat-value text-lg text-primary"><?= (int)($counts['published'] ?? 0) ?></div>
              </div>
              <div class="stat py-2 px-4">
                <div class="stat-title text-xs">Borradores</div>
                <div class="stat-value text-lg text-warning"><?= (int)($counts['draft'] ?? 0) ?></div>
              </div>
              <div class="stat py-2 px-4">
                <div class="stat-title text-xs">Archivados</div>
                <div class="stat-value text-lg text-secondary"><?= (int)($counts['archived'] ?? 0) ?></div>
              </div>
            </div>
          </div>

          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($stories)): ?>
              <div class="card bg-base-100 border border-base-300 shadow-sm md:col-span-2 lg:col-span-3">
                <div class="card-body items-center text-center py-12">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                  </svg>
                  <h3 class="text-lg font-semibold mb-2">No tienes artículos <?= $status ? 'en este filtro' : 'aún' ?></h3>
                  <p class="text-base-content/70 mb-4">Comienza a escribir y comparte tus ideas con el mundo</p>
                  <a href="<?= url('/new-story') ?>" class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Crear mi primer artículo
                  </a>
                </div>
              </div>
            <?php else: ?>
              <?php foreach ($stories as $story): ?>
                <?php
                  $badgeClass = 'badge-ghost';
                  $badgeText = 'Archivado';
                  if ($story['status'] === 'draft') { $badgeClass = 'badge-warning'; $badgeText = 'Borrador'; }
                  if ($story['status'] === 'published') { $badgeClass = 'badge-success'; $badgeText = 'Publicado'; }
                  $whenText = $story['published_at'] ? date('d M Y', strtotime($story['published_at'])) : date('d M Y', strtotime($story['updated_at']));
                ?>
                <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
                  <div class="card-body p-4">
                    <div class="flex items-start justify-between mb-2">
                      <div class="flex items-center gap-2">
                        <span class="badge <?= $badgeClass ?> badge-sm"><?= $badgeText ?></span>
                        <span class="text-xs text-base-content/50"><?= htmlspecialchars($whenText) ?></span>
                      </div>
                      <div class="dropdown dropdown-end">
                        <div tabindex="0" role="button" class="btn btn-ghost btn-xs btn-circle">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                          </svg>
                        </div>
                        <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box z-[1] w-40 p-2 shadow border border-base-300">
                          <li><a class="text-sm" href="<?= url('/story') ?>?slug=<?= urlencode($story['slug']) ?>" target="_blank" rel="noopener">Mirar en vivo</a></li>
                          <li><a class="text-sm" href="<?= url('/edit-story') ?>?id=<?= (int)$story['id'] ?>">Editar</a></li>
                          <li><a class="text-sm text-error delete-story-btn" data-story-id="<?= (int)$story['id'] ?>" data-story-title="<?= htmlspecialchars($story['title'], ENT_QUOTES) ?>">Eliminar</a></li>
                        </ul>
                      </div>
                    </div>
                    <h3 class="font-bold text-lg mb-2 line-clamp-2"><?= htmlspecialchars($story['title']) ?></h3>
                    <?php if (!empty($story['summary'])): ?>
                      <p class="text-sm text-base-content/70 line-clamp-3 mb-3">
                        <?= htmlspecialchars($story['summary']) ?>
                      </p>
                    <?php endif; ?>
                    <div class="flex items-center justify-between">
                      <div class="flex gap-2">
                        <span class="badge badge-sm badge-outline"><?= htmlspecialchars($story['visibility']) ?></span>
                      </div>
                      <div class="flex items-center gap-2 text-xs text-base-content/50">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span><?= $story['published_at'] ? 'Publicado' : 'Actualizado' ?> <?= htmlspecialchars($whenText) ?></span>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/components/sidebar.php'; ?>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const deleteButtons = document.querySelectorAll('.delete-story-btn');
      
      deleteButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
          e.preventDefault();
          
          const storyId = btn.getAttribute('data-story-id');
          const storyTitle = btn.getAttribute('data-story-title');
          
          if (!confirm(`¿Estás seguro de que deseas eliminar "${storyTitle}"?\n\nEsta acción no se puede deshacer.`)) {
            return;
          }

          btn.disabled = true;
          btn.textContent = 'Eliminando...';

          try {
            const formData = new FormData();
            formData.append('id', storyId);

            const res = await fetch('<?= url('/delete-story') ?>', {
              method: 'POST',
              body: formData
            });

            const json = await res.json();

            if (!json.success) {
              alert(json.message || 'Error al eliminar el artículo');
              btn.disabled = false;
              btn.textContent = 'Eliminar';
              return;
            }

            alert('Artículo eliminado correctamente');
            
            window.location.reload();
          } catch (err) {
            alert('Error de red. Intenta nuevamente.');
            btn.disabled = false;
            btn.textContent = 'Eliminar';
          }
        });
      });
    });
  </script>
</body>

</html>
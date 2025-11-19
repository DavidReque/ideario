<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Dashboard - Ideario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'dashboard'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
          
          <!-- header del dashboard -->
          <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">¡Hola, <?= htmlspecialchars($user['name']) ?></h1>
            <p class="text-base-content/70">Aquí tienes un resumen de tu actividad y contenido reciente</p>
          </div>

          <!-- estadisticas principales -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <a href="<?= url('/me/stories?status=published') ?>" class="card bg-gradient-to-br from-primary to-primary-focus text-primary-content shadow-lg hover:shadow-xl transition-all hover:scale-105">
              <div class="card-body p-6">
                <div class="flex items-center justify-between mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 opacity-80">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                  </svg>
                </div>
                <div class="text-3xl font-bold mb-1"><?= (int)($storyCounts['published'] ?? 0) ?></div>
                <div class="text-sm opacity-90">Publicados</div>
              </div>
            </a>

            <!-- borradores -->
            <a href="<?= url('/me/stories?status=draft') ?>" class="card bg-gradient-to-br from-warning to-warning-focus text-warning-content shadow-lg hover:shadow-xl transition-all hover:scale-105">
              <div class="card-body p-6">
                <div class="flex items-center justify-between mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 opacity-80">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                  </svg>
                </div>
                <div class="text-3xl font-bold mb-1"><?= (int)($storyCounts['draft'] ?? 0) ?></div>
                <div class="text-sm opacity-90">Borradores</div>
              </div>
            </a>

            <a href="<?= url('/me/library') ?>" class="card bg-gradient-to-br from-accent to-accent-focus text-accent-content shadow-lg hover:shadow-xl transition-all hover:scale-105">
              <div class="card-body p-6">
                <div class="flex items-center justify-between mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 opacity-80">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                  </svg>
                </div>
                <div class="text-3xl font-bold mb-1"><?= (int)($libraryCount ?? 0) ?></div>
                <div class="text-sm opacity-90">Guardados</div>
              </div>
            </a>

            <a href="<?= url('/profile') ?>" class="card bg-gradient-to-br from-secondary to-secondary-focus text-secondary-content shadow-lg hover:shadow-xl transition-all hover:scale-105">
              <div class="card-body p-6">
                <div class="flex items-center justify-between mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 opacity-80">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                  </svg>
                </div>
                <div class="text-3xl font-bold mb-1"><?= (int)($followersCount ?? 0) ?></div>
                <div class="text-sm opacity-90">Seguidores</div>
              </div>
            </a>
          </div>

          <div class="grid lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
              
              <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body">
                  <h2 class="card-title mb-4">Acciones rápidas</h2>
                  <div class="grid md:grid-cols-2 gap-3">
                    <a href="<?= url('/new-story') ?>" class="btn btn-primary btn-lg justify-start gap-3">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                      </svg>
                      Nuevo artículo
                    </a>
                    <a href="<?= url('/me/stories') ?>" class="btn btn-outline btn-lg justify-start gap-3">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                      </svg>
                      Mis artículos
                    </a>
                    <a href="<?= url('/search-stories') ?>" class="btn btn-outline btn-lg justify-start gap-3">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                      </svg>
                      Buscar artículos
                    </a>
                    <a href="<?= url('/me/stats') ?>" class="btn btn-outline btn-lg justify-start gap-3">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                      </svg>
                      Ver estadísticas
                    </a>
                  </div>
                </div>
              </div>

              <?php if (!empty($draftStories)): ?>
                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body">
                    <div class="flex items-center justify-between mb-4">
                      <h2 class="card-title">Borradores pendientes</h2>
                      <a href="<?= url('/me/stories?status=draft') ?>" class="link link-primary text-sm">Ver todos</a>
                    </div>
                    <div class="space-y-3">
                      <?php foreach ($draftStories as $draft): ?>
                        <div class="alert shadow-sm">
                          <div class="flex-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-warning shrink-0 w-6 h-6">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div>
                              <h3 class="font-bold"><?= htmlspecialchars($draft['title']) ?></h3>
                              <div class="text-xs">Actualizado: <?= date('d/m/Y H:i', strtotime($draft['updated_at'])) ?></div>
                            </div>
                          </div>
                          <div class="flex-none">
                            <a href="<?= url('/edit-story?id=' . (int)$draft['id']) ?>" class="btn btn-sm btn-primary">Continuar</a>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

              <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body">
                  <div class="flex items-center justify-between mb-4">
                    <h2 class="card-title">Actividad reciente</h2>
                    <a href="<?= url('/me/stories') ?>" class="link link-primary text-sm">Ver todo</a>
                  </div>
                  
                  <?php if (empty($recentStories)): ?>
                    <div class="text-center py-8">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto text-base-content/30 mb-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                      </svg>
                      <h3 class="text-lg font-semibold mb-2">No tienes artículos todavía</h3>
                      <p class="text-base-content/70 mb-4">Empieza creando tu primer artículo</p>
                      <a href="<?= url('/new-story') ?>" class="btn btn-primary btn-sm">Crear artículo</a>
                    </div>
                  <?php else: ?>
                    <div class="space-y-3">
                      <?php foreach ($recentStories as $story): 
                        $statusBadge = match($story['status']) {
                          'published' => '<span class="badge badge-success badge-sm">Publicado</span>',
                          'draft' => '<span class="badge badge-warning badge-sm">Borrador</span>',
                          'archived' => '<span class="badge badge-ghost badge-sm">Archivado</span>',
                          default => '<span class="badge badge-sm">-</span>'
                        };
                        $storyLink = $story['status'] === 'published' 
                          ? url('/story?slug=' . urlencode($story['slug'])) 
                          : url('/edit-story?id=' . (int)$story['id']);
                      ?>
                        <div class="flex items-start gap-4 p-4 rounded-lg border border-base-300 hover:bg-base-200 transition-colors">
                          <?php if ($story['cover_url']): ?>
                            <img src="<?= htmlspecialchars($story['cover_url']) ?>" alt="" class="w-20 h-20 object-cover rounded-lg">
                          <?php else: ?>
                            <div class="w-20 h-20 bg-base-300 rounded-lg flex items-center justify-center">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-base-content/30">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                              </svg>
                            </div>
                          <?php endif; ?>
                          <div class="flex-1 min-w-0">
                            <a href="<?= $storyLink ?>" class="font-bold hover:text-primary transition-colors line-clamp-1 block">
                              <?= htmlspecialchars($story['title']) ?>
                            </a>
                            <p class="text-sm text-base-content/70 line-clamp-2 mt-1">
                              <?= htmlspecialchars($story['summary'] ?? 'Sin descripción') ?>
                            </p>
                            <div class="flex items-center gap-2 mt-2">
                              <?= $statusBadge ?>
                              <span class="text-xs text-base-content/60">
                                <?= date('d/m/Y', strtotime($story['updated_at'])) ?>
                              </span>
                            </div>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div class="space-y-6">

              <div class="card bg-base-100 border border-base-300 shadow-sm">
                <div class="card-body">
                  <h3 class="card-title mb-4">Tu actividad</h3>
                  <div class="space-y-4">
                    <div class="flex items-center justify-between">
                      <span class="text-sm text-base-content/70">Total artículos</span>
                      <span class="font-bold text-lg"><?= (int)($storyCounts['total'] ?? 0) ?></span>
                    </div>
                    <div class="divider my-0"></div>
                    <div class="flex items-center justify-between">
                      <span class="text-sm text-base-content/70">Publicados</span>
                      <span class="font-semibold text-success"><?= (int)($storyCounts['published'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-sm text-base-content/70">Borradores</span>
                      <span class="font-semibold text-warning"><?= (int)($storyCounts['draft'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-sm text-base-content/70">Archivados</span>
                      <span class="font-semibold text-base-content/50"><?= (int)($storyCounts['archived'] ?? 0) ?></span>
                    </div>
                    <div class="divider my-0"></div>
                    <div class="flex items-center justify-between">
                      <span class="text-sm text-base-content/70">Siguiendo</span>
                      <span class="font-semibold"><?= (int)($followingCount ?? 0) ?></span>
                    </div>
                  </div>
                </div>
              </div>

              <?php if ((int)($storyCounts['total'] ?? 0) === 0): ?>
                <div class="card bg-primary text-primary-content shadow-lg">
                  <div class="card-body">
                    <h3 class="card-title">🚀 ¡Comienza ahora!</h3>
                    <p class="text-sm opacity-90">
                      Estás a un clic de compartir tus ideas con el mundo. Crea tu primer artículo y únete a la comunidad.
                    </p>
                    <div class="card-actions justify-end mt-2">
                      <a href="<?= url('/new-story') ?>" class="btn btn-sm bg-white text-primary hover:bg-base-100">Crear artículo</a>
                    </div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/components/sidebar.php'; ?>
  </div>
</body>

</html>
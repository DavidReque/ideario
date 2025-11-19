<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'profile'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
          <div class="flex gap-8">
            <div class="flex-1">
              <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                  <h1 class="text-4xl font-bold text-base-content"><?= htmlspecialchars($user['name']) ?></h1>
                </div>

                <div class="tabs tabs-bordered">
                  <a class="tab tab-active">Inicio</a>
                </div>
              </div>

              <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4 text-center">
                    <div class="text-2xl font-bold text-primary"><?= (int)($followersCount ?? 0) ?></div>
                    <div class="text-xs text-base-content/70">Seguidores</div>
                  </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4 text-center">
                    <div class="text-2xl font-bold text-secondary"><?= (int)($followingCount ?? 0) ?></div>
                    <div class="text-xs text-base-content/70">Siguiendo</div>
                  </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4 text-center">
                    <div class="text-2xl font-bold text-success"><?= (int)($storyCounts['published'] ?? 0) ?></div>
                    <div class="text-xs text-base-content/70">Publicados</div>
                  </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4 text-center">
                    <div class="text-2xl font-bold text-accent"><?= (int)($libraryCount ?? 0) ?></div>
                    <div class="text-xs text-base-content/70">Guardados</div>
                  </div>
                </div>
              </div>

              <?php if (!empty($draftStories)): ?>
                <div class="mb-8">
                  <div class="flex items-center justify-between mb-4">
                    <h2 class="text-2xl font-bold">Borradores recientes</h2>
                    <a href="<?= url('/me/stories?status=draft') ?>" class="link link-primary text-sm">Ver todos</a>
                  </div>
                  <div class="space-y-3">
                    <?php foreach ($draftStories as $draft): ?>
                      <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
                        <div class="card-body p-4">
                          <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                              <a href="<?= url('/edit-story?id=' . (int)$draft['id']) ?>" class="font-bold text-lg hover:text-primary transition-colors line-clamp-1">
                                <?= htmlspecialchars($draft['title']) ?>
                              </a>
                              <?php if ($draft['summary']): ?>
                                <p class="text-sm text-base-content/70 mt-1 line-clamp-2">
                                  <?= htmlspecialchars($draft['summary']) ?>
                                </p>
                              <?php endif; ?>
                              <div class="flex items-center gap-3 mt-2 text-xs text-base-content/60">
                                <span class="badge badge-sm badge-ghost">Borrador</span>
                                <span>Actualizado: <?= date('d/m/Y', strtotime($draft['updated_at'])) ?></span>
                              </div>
                            </div>
                            <a href="<?= url('/edit-story?id=' . (int)$draft['id']) ?>" class="btn btn-sm btn-ghost">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                              </svg>
                            </a>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>

              <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                  <h2 class="text-2xl font-bold">Artículos publicados</h2>
                  <a href="<?= url('/me/stories?status=published') ?>" class="link link-primary text-sm">Ver todos</a>
                </div>
                
                <?php if (empty($publishedStories)): ?>
                  <div class="card bg-base-100 border border-base-300 shadow-sm">
                    <div class="card-body items-center text-center py-12">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                      </svg>
                      <h3 class="text-lg font-semibold mb-2">Aún no has publicado artículos</h3>
                      <p class="text-base-content/70 mb-4">Crea tu primer artículo y compártelo con el mundo</p>
                      <a href="<?= url('/new-story') ?>" class="btn btn-primary btn-sm">Crear artículo</a>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="grid md:grid-cols-2 gap-4">
                    <?php foreach ($publishedStories as $story): ?>
                      <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
                        <?php if ($story['cover_url']): ?>
                          <figure class="h-48">
                            <img src="<?= htmlspecialchars($story['cover_url']) ?>" alt="<?= htmlspecialchars($story['title']) ?>" class="w-full h-full object-cover">
                          </figure>
                        <?php endif; ?>
                        <div class="card-body p-4">
                          <a href="<?= url('/story?slug=' . urlencode($story['slug'])) ?>" class="font-bold text-lg hover:text-primary transition-colors line-clamp-2">
                            <?= htmlspecialchars($story['title']) ?>
                          </a>
                          <?php if ($story['summary']): ?>
                            <p class="text-sm text-base-content/70 line-clamp-3 mt-2">
                              <?= htmlspecialchars($story['summary']) ?>
                            </p>
                          <?php endif; ?>
                          <div class="flex items-center justify-between mt-4">
                            <div class="flex items-center gap-2 text-xs text-base-content/60">
                              <span class="badge badge-sm badge-success">Publicado</span>
                              <span><?= date('d/m/Y', strtotime($story['published_at'] ?? $story['created_at'])) ?></span>
                            </div>
                            <div class="flex gap-1">
                              <a href="<?= url('/story?slug=' . urlencode($story['slug'])) ?>" class="btn btn-ghost btn-xs" title="Ver artículo">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                              </a>
                              <a href="<?= url('/edit-story?id=' . (int)$story['id']) ?>" class="btn btn-ghost btn-xs" title="Editar">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="w-80 hidden lg:block">
              <div class="sticky top-6 space-y-4">
                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body items-center text-center">
                    <div class="avatar placeholder mb-4">
                      <div class="bg-primary text-primary-content w-24 rounded-full">
                        <span class="text-4xl font-bold"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                      </div>
                    </div>
                    <h2 class="card-title mb-2"><?= htmlspecialchars($user['name']) ?></h2>
                    <p class="text-sm text-base-content/70 mb-3"><?= htmlspecialchars($user['email']) ?></p>
                    <a href="<?= url('/settings') ?>" class="btn btn-primary btn-sm w-full">Editar perfil</a>
                  </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4">
                    <h3 class="font-bold mb-3">Accesos rápidos</h3>
                    <div class="space-y-2">
                      <a href="<?= url('/new-story') ?>" class="flex items-center gap-3 p-2 rounded-lg hover:bg-base-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-primary">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="text-sm">Nuevo artículo</span>
                      </a>
                      <a href="<?= url('/me/stories') ?>" class="flex items-center gap-3 p-2 rounded-lg hover:bg-base-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-secondary">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <span class="text-sm">Mis artículos</span>
                      </a>
                      <a href="<?= url('/me/library') ?>" class="flex items-center gap-3 p-2 rounded-lg hover:bg-base-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-accent">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                        </svg>
                        <span class="text-sm">Biblioteca</span>
                      </a>
                      <a href="<?= url('/me/stats') ?>" class="flex items-center gap-3 p-2 rounded-lg hover:bg-base-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-success">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                        <span class="text-sm">Estadísticas</span>
                      </a>
                    </div>
                  </div>
                </div>

                <div class="card bg-base-100 border border-base-300 shadow-sm">
                  <div class="card-body p-4">
                    <h3 class="font-bold mb-3">Resumen de actividad</h3>
                    <div class="space-y-3">
                      <div class="flex items-center justify-between">
                        <span class="text-sm text-base-content/70">Total artículos</span>
                        <span class="font-semibold"><?= (int)($storyCounts['total'] ?? 0) ?></span>
                      </div>
                      <div class="divider my-1"></div>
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
                    </div>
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
</body>

</html>
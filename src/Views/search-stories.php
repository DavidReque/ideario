<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buscar Artículos - Ideario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = isset($user) ? 'search' : ''; ?>
  
  <div class="<?php echo isset($user) ? 'drawer lg:drawer-open' : ''; ?>">
    <?php if (isset($user)): ?>
      <input id="my-drawer" type="checkbox" class="drawer-toggle" />
    <?php endif; ?>

    <div class="drawer-content flex flex-col">
      <?php if (isset($user)): ?>
        <?php require_once __DIR__ . '/components/navbar.php'; ?>
        <div class="border-t border-base-300"></div>
      <?php else: ?>
        <div class="navbar bg-base-100 shadow-sm">
          <div class="flex-1">
            <a href="<?= url('/login') ?>" class="text-2xl font-bold px-4">Ideario</a>
          </div>
          <div class="flex-none gap-2">
            <a href="<?= url('/login') ?>" class="btn btn-ghost btn-sm">Iniciar sesión</a>
            <a href="<?= url('/create-account') ?>" class="btn btn-primary btn-sm">Crear cuenta</a>
          </div>
        </div>
        <div class="border-t border-base-300"></div>
      <?php endif; ?>

      <div class="bg-base-100 flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
          
          <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Buscar Artículos</h1>
            <p class="text-base-content/70">Encuentra artículos publicados por la comunidad</p>
          </div>

          <div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
            <div class="card-body">
              <form method="GET" action="<?= url('/search-stories') ?>" class="space-y-4">
                
                <div class="grid md:grid-cols-3 gap-4">
                  
                  <div class="md:col-span-2">
                    <label for="q" class="label">
                      <span class="label-text font-semibold">Buscar por título o descripción</span>
                    </label>
                    <input 
                      type="text" 
                      name="q" 
                      id="q" 
                      class="input input-bordered w-full" 
                      placeholder="Escribe palabras clave..."
                      value="<?= htmlspecialchars($searchText ?? '') ?>"
                      maxlength="100"
                    >
                  </div>

                  <div>
                    <label for="visibility" class="label">
                      <span class="label-text font-semibold">Visibilidad</span>
                    </label>
                    <select name="visibility" id="visibility" class="select select-bordered w-full">
                      <option value="" <?= empty($visibility) ? 'selected' : '' ?>>-- Todas --</option>
                      <option value="public" <?= ($visibility ?? '') === 'public' ? 'selected' : '' ?>>Público</option>
                    </select>
                  </div>
                </div>

                <div class="flex gap-2 justify-end">
                  <button type="submit" class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    Buscar
                  </button>
                  <a href="<?= url('/search-stories') ?>" class="btn btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    Limpiar
                  </a>
                </div>
              </form>
            </div>
          </div>

          <div class="card bg-base-100 border border-base-300 shadow-sm">
            <div class="card-body">
              <div class="flex items-center justify-between mb-4">
                <h2 class="card-title">
                  Resultados de búsqueda
                  <?php if ($totalResults > 0): ?>
                    <span class="badge badge-primary"><?= $totalResults ?></span>
                  <?php endif; ?>
                </h2>
              </div>

              <?php if (empty($stories)): ?>
                <div class="text-center py-12">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto text-base-content/30 mb-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                  </svg>
                  <h3 class="text-lg font-semibold mb-2">No se encontraron resultados</h3>
                  <p class="text-base-content/70">Intenta con otros términos de búsqueda o filtros diferentes</p>
                </div>
              <?php else: ?>
                <div class="overflow-x-auto">
                  <table class="table table-zebra">
                    <thead>
                      <tr>
                        <th>Artículo</th>
                        <th>Autor</th>
                        <th>Fecha</th>
                        <th>Visibilidad</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($stories as $story): 
                        $authorInitial = strtoupper(substr($story['author_name'] ?? 'U', 0, 1));
                        $storyUrl = url('/story?slug=' . urlencode($story['slug']));
                        $profileUrl = url('/user?id=' . (int)$story['author_id']);
                      ?>
                        <tr class="hover">
                          <td>
                            <div class="flex items-center gap-3">
                              <?php if ($story['cover_url']): ?>
                                <div class="avatar">
                                  <div class="w-12 h-12 rounded">
                                    <img src="<?= htmlspecialchars($story['cover_url']) ?>" alt="<?= htmlspecialchars($story['title']) ?>">
                                  </div>
                                </div>
                              <?php else: ?>
                                <div class="avatar placeholder">
                                  <div class="bg-base-300 w-12 h-12 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                  </div>
                                </div>
                              <?php endif; ?>
                              <div>
                                <div class="font-bold line-clamp-1"><?= htmlspecialchars($story['title']) ?></div>
                                <?php if ($story['summary']): ?>
                                  <div class="text-sm text-base-content/70 line-clamp-1"><?= htmlspecialchars($story['summary']) ?></div>
                                <?php endif; ?>
                              </div>
                            </div>
                          </td>
                          <td>
                            <a href="<?= $profileUrl ?>" class="flex items-center gap-2 hover:opacity-80">
                              <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content w-8 rounded-full">
                                  <span class="text-xs"><?= $authorInitial ?></span>
                                </div>
                              </div>
                              <span class="text-sm"><?= htmlspecialchars($story['author_name']) ?></span>
                            </a>
                          </td>
                          <td>
                            <span class="text-sm">
                              <?php 
                              if ($story['published_at']) {
                                echo date('d/m/Y', strtotime($story['published_at']));
                              } else {
                                echo date('d/m/Y', strtotime($story['created_at']));
                              }
                              ?>
                            </span>
                          </td>
                          <td>
                            <?php if ($story['visibility'] === 'public'): ?>
                              <span class="badge badge-success badge-sm">Público</span>
                            <?php elseif ($story['visibility'] === 'followers'): ?>
                              <span class="badge badge-info badge-sm">Seguidores</span>
                            <?php else: ?>
                              <span class="badge badge-ghost badge-sm">Privado</span>
                            <?php endif; ?>
                          </td>
                          <td>
                            <a href="<?= $storyUrl ?>" class="btn btn-sm btn-primary">Ver</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>

                <div class="mt-4 text-sm text-base-content/70 text-center">
                  Mostrando <?= count($stories) ?> de <?= $totalResults ?> resultado(s)
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if (isset($user)): ?>
      <?php require_once __DIR__ . '/components/sidebar.php'; ?>
    <?php endif; ?>
  </div>
</body>

</html>


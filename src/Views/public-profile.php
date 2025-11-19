<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($profileUser['name']) ?> - Ideario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  <div class="navbar bg-base-100 shadow-sm">
    <div class="max-w-7xl mx-auto w-full flex items-center justify-between px-4">
      <div class="flex-1">
        <a href="<?= url('/dashboard') ?>" class="text-2xl font-bold">Ideario</a>
      </div>
      <div class="flex-none flex items-center gap-2">
        <?php if ($user): ?>
          <a href="<?= url('/dashboard') ?>" class="btn btn-ghost">Dashboard</a>
          <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
              <div class="w-10 rounded-full bg-neutral text-neutral-content">
                <span class="text-sm font-bold"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
              </div>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-60 p-2 shadow">
              <li class="menu-title mb-2 pb-2 border-b border-base-300">
                <a href="<?= url('/profile') ?>" class="flex items-center gap-3 px-2 py-1 hover:bg-base-200 rounded transition-colors">
                  <div class="w-10 h-10 rounded-full bg-neutral text-neutral-content flex items-center justify-center flex-shrink-0">
                    <span class="text-sm font-bold"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="font-bold text-sm truncate"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="text-xs text-base-content/70 break-all leading-tight"><?= htmlspecialchars($user['email']) ?></div>
                  </div>
                </a>
              </li>
              <li><a href="<?= url('/settings') ?>">Configuración</a></li>
              <li><a href="<?= url('/logout') ?>" class="text-error">Cerrar sesión</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= url('/login') ?>" class="btn btn-primary btn-sm">Iniciar sesión</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <main class="max-w-6xl mx-auto px-6 py-8">
    <div class="card bg-base-100 shadow-sm mb-6">
      <div class="card-body">
        <div class="flex flex-col md:flex-row gap-6 items-start">
          <div class="avatar placeholder">
            <div class="bg-neutral text-neutral-content w-24 rounded-full">
              <?php if (!empty($profileUser['avatar_url'])): ?>
                <img src="<?= htmlspecialchars($profileUser['avatar_url']) ?>" alt="<?= htmlspecialchars($profileUser['name']) ?>" />
              <?php else: ?>
                <span class="text-4xl font-bold"><?= strtoupper(substr($profileUser['name'], 0, 2)) ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="flex-1">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
              <div>
                <h1 class="text-3xl font-bold mb-1"><?= htmlspecialchars($profileUser['name']) ?></h1>
                <p class="text-base-content/70"><?= htmlspecialchars($profileUser['email']) ?></p>
              </div>

              <?php if ($user && !$isSelf): ?>
                <button 
                  id="follow-btn"
                  class="btn btn-sm <?= $isFollowing ? 'btn-ghost' : 'btn-primary' ?>"
                  data-user-id="<?= (int)$profileUser['id'] ?>"
                  data-is-following="<?= $isFollowing ? 'true' : 'false' ?>">
                  <?= $isFollowing ? 'Siguiendo' : 'Seguir' ?>
                </button>
              <?php elseif ($isSelf): ?>
                <a href="<?= url('/settings') ?>" class="btn btn-sm btn-ghost">Editar perfil</a>
              <?php endif; ?>
            </div>

            <?php if (!empty($profileUser['bio'])): ?>
              <p class="text-base-content/80 mb-4"><?= nl2br(htmlspecialchars($profileUser['bio'])) ?></p>
            <?php endif; ?>

            <div class="flex gap-6 text-sm">
              <div>
                <span class="font-bold text-lg"><?= $storiesCount ?></span>
                <span class="text-base-content/70"> artículos</span>
              </div>
              <div>
                <span class="font-bold text-lg"><?= $followersCount ?></span>
                <span class="text-base-content/70"> seguidores</span>
              </div>
              <div>
                <span class="font-bold text-lg"><?= $followingCount ?></span>
                <span class="text-base-content/70"> siguiendo</span>
              </div>
            </div>

            <div class="text-xs text-base-content/50 mt-4">
              Miembro desde <?= date('F Y', strtotime($profileUser['created_at'])) ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mb-6">
      <h2 class="text-2xl font-bold mb-4">Artículos Publicados</h2>

      <?php if (empty($stories)): ?>
        <div class="card bg-base-100 border border-base-300 shadow-sm">
          <div class="card-body items-center text-center py-12">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
            </svg>
            <h3 class="text-lg font-semibold mb-2">Sin artículos publicados</h3>
            <p class="text-base-content/70">Este usuario aún no ha publicado ningún artículo público</p>
          </div>
        </div>
      <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($stories as $story): ?>
            <?php
              $publishedDate = $story['published_at'] ? date('d M Y', strtotime($story['published_at'])) : date('d M Y', strtotime($story['created_at']));
            ?>
            <a href="<?= url('/story') ?>?slug=<?= urlencode($story['slug']) ?>" class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
              <?php if (!empty($story['cover_url'])): ?>
                <figure class="h-48 overflow-hidden bg-base-200">
                  <img 
                    src="<?= htmlspecialchars($story['cover_url']) ?>" 
                    alt="<?= htmlspecialchars($story['title']) ?>"
                    class="w-full h-full object-cover"
                  />
                </figure>
              <?php endif; ?>
              <div class="card-body p-4">
                <h3 class="font-bold text-lg line-clamp-2 mb-2"><?= htmlspecialchars($story['title']) ?></h3>
                <?php if (!empty($story['summary'])): ?>
                  <p class="text-sm text-base-content/70 line-clamp-3 mb-3">
                    <?= htmlspecialchars($story['summary']) ?>
                  </p>
                <?php endif; ?>
                <div class="flex items-center gap-2 text-xs text-base-content/50">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                  </svg>
                  <span><?= htmlspecialchars($publishedDate) ?></span>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php if ($user && !$isSelf): ?>
  <script>
    // manejar seguir/dejar de seguir
    document.addEventListener('DOMContentLoaded', () => {
      const followBtn = document.getElementById('follow-btn');
      
      if (!followBtn) return;

      followBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        
        const userId = followBtn.getAttribute('data-user-id');
        const isFollowing = followBtn.getAttribute('data-is-following') === 'true';
        const endpoint = isFollowing ? '<?= url('/unfollow') ?>' : '<?= url('/follow') ?>';
        
        followBtn.disabled = true;
        const originalText = followBtn.textContent;
        followBtn.textContent = '...';

        try {
          const formData = new FormData();
          formData.append('user_id', userId);

          const res = await fetch(endpoint, {
            method: 'POST',
            body: formData
          });

          const json = await res.json();

          if (!json.success) {
            alert(json.message || 'Error al procesar la solicitud');
            followBtn.disabled = false;
            followBtn.textContent = originalText;
            return;
          }

          if (isFollowing) {
            followBtn.classList.remove('btn-ghost');
            followBtn.classList.add('btn-primary');
            followBtn.textContent = 'Seguir';
            followBtn.setAttribute('data-is-following', 'false');
          } else {
            followBtn.classList.remove('btn-primary');
            followBtn.classList.add('btn-ghost');
            followBtn.textContent = 'Siguiendo';
            followBtn.setAttribute('data-is-following', 'true');
          }
          
          followBtn.disabled = false;

          setTimeout(() => {
            window.location.reload();
          }, 500);
        } catch (err) {
          console.error(err);
          alert('Error de red. Intenta nuevamente.');
          followBtn.disabled = false;
          followBtn.textContent = originalText;
        }
      });
    });
  </script>
  <?php endif; ?>
</body>

</html>


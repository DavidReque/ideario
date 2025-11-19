<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Buscar Usuarios - Ideario</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'search-users'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-5xl mx-auto px-6 py-8">
          <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Buscar Usuarios</h1>
            <p class="text-base-content/70">Encuentra y sigue a otros autores</p>
          </div>

          <?php if (empty($query)): ?>
            <div class="card bg-base-100 border border-base-300 shadow-sm">
              <div class="card-body items-center text-center py-12">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <h3 class="text-lg font-semibold mb-2">Comienza a buscar</h3>
                <p class="text-base-content/70">Escribe el nombre o email de un usuario en el buscador</p>
              </div>
            </div>
          <?php elseif (empty($results)): ?>
            <div class="card bg-base-100 border border-base-300 shadow-sm">
              <div class="card-body items-center text-center py-12">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 16.318A4.486 4.486 0 0 0 12.016 15a4.486 4.486 0 0 0-3.198 1.318M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                </svg>
                <h3 class="text-lg font-semibold mb-2">No se encontraron usuarios</h3>
                <p class="text-base-content/70">Intenta con otro término de búsqueda</p>
              </div>
            </div>
          <?php else: ?>
            <div class="space-y-4">
              <?php foreach ($results as $result): ?>
                <?php
                  $initials = strtoupper(substr($result['name'], 0, 2));
                  $isSelf = $result['is_self'] ?? false;
                  $isFollowing = $result['is_following'] ?? false;
                ?>
                <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow">
                  <div class="card-body p-4">
                    <div class="flex items-center gap-4">
                      <a href="<?= url('/user') ?>?id=<?= (int)$result['id'] ?>" class="avatar placeholder flex-shrink-0">
                        <div class="bg-neutral text-neutral-content w-16 rounded-full">
                          <?php if (!empty($result['avatar_url'])): ?>
                            <img src="<?= htmlspecialchars($result['avatar_url']) ?>" alt="<?= htmlspecialchars($result['name']) ?>" />
                          <?php else: ?>
                            <span class="text-xl font-bold"><?= $initials ?></span>
                          <?php endif; ?>
                        </div>
                      </a>
                      
                      <div class="flex-1 min-w-0">
                        <a href="<?= url('/user') ?>?id=<?= (int)$result['id'] ?>" class="hover:underline">
                          <h3 class="font-bold text-lg"><?= htmlspecialchars($result['name']) ?></h3>
                        </a>
                        <p class="text-sm text-base-content/70"><?= htmlspecialchars($result['email']) ?></p>
                        <?php if (!empty($result['bio'])): ?>
                          <p class="text-sm text-base-content/60 mt-1 line-clamp-2"><?= htmlspecialchars($result['bio']) ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-base-content/50 mt-1">
                          Miembro desde <?= date('M Y', strtotime($result['created_at'])) ?>
                        </p>
                      </div>

                      <div class="flex-none">
                        <?php if ($isSelf): ?>
                          <span class="badge badge-ghost">Tú</span>
                        <?php else: ?>
                          <button 
                            class="btn btn-sm follow-btn <?= $isFollowing ? 'btn-ghost' : 'btn-primary' ?>"
                            data-user-id="<?= (int)$result['id'] ?>"
                            data-is-following="<?= $isFollowing ? 'true' : 'false' ?>">
                            <?= $isFollowing ? 'Siguiendo' : 'Seguir' ?>
                          </button>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/components/sidebar.php'; ?>
  </div>

  <script>
    // manejar seguir/dejar de seguir
    document.addEventListener('DOMContentLoaded', () => {
      const followButtons = document.querySelectorAll('.follow-btn');
      
      followButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
          e.preventDefault();
          
          const userId = btn.getAttribute('data-user-id');
          const isFollowing = btn.getAttribute('data-is-following') === 'true';
          const endpoint = isFollowing ? '<?= url('/unfollow') ?>' : '<?= url('/follow') ?>';
          
          btn.disabled = true;
          const originalText = btn.textContent;
          btn.textContent = '...';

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
              btn.disabled = false;
              btn.textContent = originalText;
              return;
            }

            if (isFollowing) {
              btn.classList.remove('btn-ghost');
              btn.classList.add('btn-primary');
              btn.textContent = 'Seguir';
              btn.setAttribute('data-is-following', 'false');
            } else {
              btn.classList.remove('btn-primary');
              btn.classList.add('btn-ghost');
              btn.textContent = 'Siguiendo';
              btn.setAttribute('data-is-following', 'true');
            }
            
            btn.disabled = false;
          } catch (err) {
            console.error(err);
            alert('Error de red. Intenta nuevamente.');
            btn.disabled = false;
            btn.textContent = originalText;
          }
        });
      });
    });
  </script>
</body>

</html>


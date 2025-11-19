<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Mi Biblioteca</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />

</head>

<body class="bg-base-200 min-h-screen">
  <?php $currentPage = 'library'; ?>
  
  <div class="drawer lg:drawer-open">
    <input id="my-drawer" type="checkbox" class="drawer-toggle" />

    <div class="drawer-content flex flex-col">
      <?php require_once __DIR__ . '/components/navbar.php'; ?>

      <div class="border-t border-base-300"></div>

      <div class="bg-base-100 flex-1">
        <div class="max-w-6xl mx-auto px-6 py-8">
          <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Mi Biblioteca</h1>
            <p class="text-base-content/70">Artículos y publicaciones que has guardado (<?php echo $totalCount; ?>)</p>
          </div>

          <!-- filtros y busqueda -->
          <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="flex gap-2">
              <span class="badge badge-lg">Total: <?php echo $totalCount; ?></span>
            </div>
            <div class="flex gap-2">
              <select class="select select-bordered select-sm" id="orderSelect" onchange="changeOrder()">
                <option value="date">Ordenar por fecha</option>
                <option value="title">Ordenar por título</option>
                <option value="author">Ordenar por autor</option>
              </select>
            </div>
          </div>

          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($stories)): ?>
              <div class="card bg-base-100 border border-base-300 shadow-sm md:col-span-2 lg:col-span-3">
                <div class="card-body items-center text-center py-12">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-base-content/30 mb-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                  </svg>
                  <h3 class="text-lg font-semibold mb-2">Tu biblioteca está vacía</h3>
                  <p class="text-base-content/70 mb-4">Guarda artículos que te interesen para leerlos más tarde</p>
                  <a href="<?php echo url('/dashboard'); ?>" class="btn btn-primary btn-sm">Explorar artículos</a>
                </div>
              </div>
            <?php else: ?>
              <?php foreach ($stories as $story): 
                $authorInitial = strtoupper(substr($story['author_name'] ?? 'U', 0, 1));
                $storyUrl = url('/story?slug=' . urlencode($story['slug']));
                $profileUrl = url('/user?id=' . (int)$story['author_id']);
                
                // calcular tiempo transcurrido
                $savedDate = new DateTime($story['saved_at']);
                $now = new DateTime();
                $diff = $now->diff($savedDate);
                
                if ($diff->days == 0) {
                  $timeAgo = 'Hoy';
                } elseif ($diff->days == 1) {
                  $timeAgo = 'Ayer';
                } elseif ($diff->days < 7) {
                  $timeAgo = 'Hace ' . $diff->days . ' días';
                } elseif ($diff->days < 30) {
                  $weeks = floor($diff->days / 7);
                  $timeAgo = 'Hace ' . $weeks . ($weeks == 1 ? ' semana' : ' semanas');
                } else {
                  $months = floor($diff->days / 30);
                  $timeAgo = 'Hace ' . $months . ($months == 1 ? ' mes' : ' meses');
                }
              ?>
                <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-shadow" 
                     data-story-id="<?php echo (int)$story['id']; ?>"
                     data-title="<?php echo htmlspecialchars($story['title']); ?>"
                     data-author="<?php echo htmlspecialchars($story['author_name']); ?>"
                     data-date="<?php echo $story['saved_at']; ?>">
                  <div class="card-body p-4">
                    <div class="flex items-start justify-between mb-2">
                      <a href="<?php echo $profileUrl; ?>" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                        <div class="avatar placeholder">
                          <div class="bg-primary text-primary-content w-8 rounded-full">
                            <span class="text-xs"><?php echo $authorInitial; ?></span>
                          </div>
                        </div>
                        <div>
                          <p class="text-sm font-semibold"><?php echo htmlspecialchars($story['author_name']); ?></p>
                          <p class="text-xs text-base-content/70"><?php echo $timeAgo; ?></p>
                        </div>
                      </a>
                      <div class="dropdown dropdown-end">
                        <div tabindex="0" role="button" class="btn btn-ghost btn-xs btn-circle">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                          </svg>
                        </div>
                        <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box z-[1] w-40 p-2 shadow border border-base-300">
                          <li><a href="<?php echo $storyUrl; ?>" class="text-sm">Abrir</a></li>
                          <li><a onclick="removeFromLibrary(<?php echo (int)$story['id']; ?>)" class="text-sm text-error">Eliminar</a></li>
                        </ul>
                      </div>
                    </div>
                    
                    <?php if ($story['cover_url']): ?>
                      <a href="<?php echo $storyUrl; ?>">
                        <img src="<?php echo htmlspecialchars($story['cover_url']); ?>" alt="<?php echo htmlspecialchars($story['title']); ?>" class="w-full h-40 object-cover rounded-lg mb-3">
                      </a>
                    <?php endif; ?>
                    
                    <a href="<?php echo $storyUrl; ?>">
                      <h3 class="font-bold text-lg mb-2 line-clamp-2 hover:text-primary transition-colors">
                        <?php echo htmlspecialchars($story['title']); ?>
                      </h3>
                    </a>
                    
                    <?php if ($story['summary']): ?>
                      <p class="text-sm text-base-content/70 line-clamp-3 mb-3">
                        <?php echo htmlspecialchars($story['summary']); ?>
                      </p>
                    <?php endif; ?>
                    
                    <div class="flex items-center justify-between mt-auto">
                      <div class="text-xs text-base-content/60">
                        <?php 
                        if ($story['published_at']) {
                          echo date('d M Y', strtotime($story['published_at']));
                        }
                        ?>
                      </div>
                      <button onclick="removeFromLibrary(<?php echo (int)$story['id']; ?>)" class="btn btn-ghost btn-xs text-error" title="Eliminar de la biblioteca">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                        </svg>
                      </button>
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
    function changeOrder() {
      const select = document.getElementById('orderSelect');
      const order = select.value;
      const grid = document.querySelector('.grid');
      const cards = Array.from(grid.querySelectorAll('[data-story-id]'));
      
      cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'scale(0.95)';
        card.style.transition = 'all 0.2s ease';
      });
      
      setTimeout(() => {
        cards.sort((a, b) => {
          if (order === 'title') {
            const titleA = a.dataset.title.toLowerCase();
            const titleB = b.dataset.title.toLowerCase();
            return titleA.localeCompare(titleB);
          } else if (order === 'author') {
            const authorA = a.dataset.author.toLowerCase();
            const authorB = b.dataset.author.toLowerCase();
            return authorA.localeCompare(authorB);
          } else { 
            const dateA = new Date(a.dataset.date);
            const dateB = new Date(b.dataset.date);
            return dateB - dateA; 
          }
        });
        
        cards.forEach(card => grid.appendChild(card));
        
        setTimeout(() => {
          cards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'scale(1)';
          });
        }, 50);
      }, 200);
    }

    async function removeFromLibrary(storyId) {
      if (!confirm('¿Estás seguro de que deseas eliminar este artículo de tu biblioteca?')) {
        return;
      }

      try {
        const response = await fetch('<?php echo url('/library/remove'); ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `story_id=${storyId}`
        });

        const data = await response.json();

        if (data.success) {
          const card = document.querySelector(`[data-story-id="${storyId}"]`);
          if (card) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            card.style.transition = 'all 0.3s ease';
            
            setTimeout(() => {
              card.remove();
              
              const grid = document.querySelector('.grid');
              const remainingCards = grid.querySelectorAll('[data-story-id]');
              if (remainingCards.length === 0) {
                window.location.reload();
              }
            }, 300);
          }

          showToast(data.message || 'Artículo eliminado de tu biblioteca', 'success');
        } else {
          showToast(data.message || 'Error al eliminar el artículo', 'error');
        }
      } catch (error) {
        console.error('Error:', error);
        showToast('Error al conectar con el servidor', 'error');
      }
    }

    function showToast(message, type = 'info') {
      const toast = document.createElement('div');
      toast.className = `alert alert-${type === 'error' ? 'error' : 'success'} fixed top-4 right-4 w-auto max-w-md shadow-lg z-50`;
      toast.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${type === 'error' ? 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'}" />
        </svg>
        <span>${message}</span>
      `;
      
      document.body.appendChild(toast);
      
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s ease';
        setTimeout(() => toast.remove(), 300);
      }, 3000);
    }
  </script>
</body>

</html>
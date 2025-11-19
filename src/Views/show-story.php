<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($story['title']) ?> - Ideario</title>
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
        <a href="<?= url('/me/stories') ?>" class="btn btn-ghost">Mis artículos</a>
        <?php
          $viewerId = isset($user['id']) ? (int)$user['id'] : 0;
          $isAuthor = $viewerId > 0 && $viewerId === (int)$story['author_id'];
        ?>
        <?php if ($isAuthor): ?>
          <a href="<?= url('/edit-story') ?>?id=<?= (int)$story['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
        <?php elseif ($viewerId > 0): ?>
          <button 
            id="saveBtn" 
            class="btn btn-ghost btn-sm btn-circle" 
            data-story-id="<?= (int)$story['id'] ?>"
            data-in-library="<?= $isInLibrary ? '1' : '0' ?>"
            title="<?= $isInLibrary ? 'Quitar de biblioteca' : 'Guardar en biblioteca' ?>"
          >
            <?php if ($isInLibrary): ?>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93Z" clip-rule="evenodd" />
              </svg>
            <?php else: ?>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
              </svg>
            <?php endif; ?>
          </button>
          <button 
            id="followBtn" 
            class="btn btn-primary btn-sm" 
            data-user-id="<?= (int)$story['author_id'] ?>"
            data-following="<?= $isFollowing ? '1' : '0' ?>"
          >
            <?= $isFollowing ? 'Siguiendo' : 'Seguir' ?>
          </button>
        <?php else: ?>
          <a href="<?= url('/login') ?>" class="btn btn-primary btn-sm">Iniciar sesión</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php if (!empty($story['cover_url'])): ?>
    <div class="bg-base-100">
      <div class="max-w-5xl mx-auto px-4">
        <div class="w-full rounded-b-xl border border-base-300 overflow-hidden bg-base-200 flex items-center justify-center">
          <img 
            src="<?= htmlspecialchars($story['cover_url']) ?>" 
            alt="<?= htmlspecialchars($story['title']) ?>"
            class="w-full h-auto max-h-[600px] object-contain"
            loading="lazy"
          />
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php
    $authorName = $story['author_name'] ?? null;
    $authorAvatar = $story['author_avatar'] ?? null;
    $initials = $authorName ? strtoupper(substr($authorName, 0, 2)) : 'AU';
    $wordCount = str_word_count((string)($story['content'] ?? ''));
    $readingMinutes = max(1, (int)ceil($wordCount / 200));
  ?>

  <main class="max-w-3xl mx-auto px-4 py-10">
    <header class="mb-8">
      <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4"><?= htmlspecialchars($story['title']) ?></h1>
      <?php if (!empty($story['summary'])): ?>
        <div class="prose prose-lg max-w-none text-base-content/80 mb-6">
          <div id="summary-content"></div>
        </div>
      <?php endif; ?>
      <div class="flex items-center gap-4">
        <div class="avatar">
          <div class="w-10 rounded-full bg-neutral text-neutral-content flex items-center justify-center overflow-hidden">
            <?php if (!empty($authorAvatar)): ?>
              <img src="<?= htmlspecialchars($authorAvatar) ?>" alt="Autor" />
            <?php else: ?>
              <span class="text-sm font-bold"><?= $initials ?></span>
            <?php endif; ?>
          </div>
        </div>
        <div class="text-sm">
          <?php if ($authorName): ?>
            <div class="font-medium"><?= htmlspecialchars($authorName) ?></div>
          <?php endif; ?>
          <div class="text-base-content/60">
            <?php if (!empty($story['published_at'])): ?>
              Publicado el <?= date('d/m/Y', strtotime($story['published_at'])) ?>
            <?php else: ?>
              Actualizado el <?= date('d/m/Y', strtotime($story['updated_at'])) ?>
            <?php endif; ?>
            · <?= $readingMinutes ?> min de lectura
            · <?= htmlspecialchars($story['visibility']) ?>
          </div>
        </div>
      </div>
    </header>

    <article class="prose prose-lg max-w-none">
      <div id="article-content"></div>
      <?php if (empty($story['content'])): ?>
        <p class="text-base-content/60">Sin contenido.</p>
      <?php endif; ?>
    </article>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/dompurify@3.0.9/dist/purify.min.js"></script>
  <style>
    #article-content h1,
    #article-content h2,
    #article-content h3,
    #article-content h4,
    #article-content h5,
    #article-content h6 {
      margin-top: 2em;
      margin-bottom: 1em;
      font-weight: 700;
      line-height: 1.3;
    }
    #article-content h1 { font-size: 2.25em; }
    #article-content h2 { font-size: 1.875em; }
    #article-content h3 { font-size: 1.5em; }
    #article-content h4 { font-size: 1.25em; }
    
    #article-content p {
      margin-bottom: 1.25em;
      line-height: 1.75;
    }
    
    #article-content ul,
    #article-content ol {
      margin: 1.5em 0;
      padding-left: 1.625em;
    }
    
    #article-content ul {
      list-style-type: disc;
    }
    
    #article-content ol {
      list-style-type: decimal;
    }
    
    #article-content li {
      margin-bottom: 0.5em;
      line-height: 1.75;
    }
    
    #article-content li > ul,
    #article-content li > ol {
      margin-top: 0.5em;
      margin-bottom: 0.5em;
    }
    
    #article-content blockquote {
      border-left: 4px solid #e5e7eb;
      padding-left: 1em;
      margin: 1.5em 0;
      font-style: italic;
      color: #6b7280;
    }
    
    #article-content code {
      background-color: #f3f4f6;
      padding: 0.2em 0.4em;
      border-radius: 0.25em;
      font-size: 0.875em;
      font-family: 'Courier New', monospace;
    }
    
    #article-content pre {
      background-color: #f3f4f6;
      padding: 1em;
      border-radius: 0.5em;
      overflow-x: auto;
      margin: 1.5em 0;
    }
    
    #article-content pre code {
      background-color: transparent;
      padding: 0;
    }
    
    #article-content a {
      color: #3b82f6;
      text-decoration: underline;
    }
    
    #article-content strong {
      font-weight: 700;
    }
    
    #article-content em {
      font-style: italic;
    }
    
    #article-content hr {
      border: 0;
      border-top: 1px solid #e5e7eb;
      margin: 2em 0;
    }
  </style>
  <script>
  // guardar / quitar de biblioteca
  (function () {
    const btn = document.getElementById('saveBtn');
    if (!btn) return;
    btn.addEventListener('click', async () => {
      const storyId = btn.getAttribute('data-story-id');
      const inLibrary = btn.getAttribute('data-in-library') === '1';
      const endpoint = inLibrary ? '<?= url('/library/remove') ?>' : '<?= url('/library/save') ?>';

      btn.disabled = true;
      const originalTitle = btn.title;

      try {
        const form = new FormData();
        form.append('story_id', storyId);
        const res = await fetch(endpoint, { method: 'POST', body: form });
        const json = await res.json();
        if (!json.success) {
          alert(json.message || 'Operación no realizada');
          btn.disabled = false;
          return;
        }
        const newInLibrary = !inLibrary;
        btn.setAttribute('data-in-library', newInLibrary ? '1' : '0');
        btn.title = newInLibrary ? 'Quitar de biblioteca' : 'Guardar en biblioteca';
        
        if (newInLibrary) {
          btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93Z" clip-rule="evenodd" /></svg>';
        } else {
          btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" /></svg>';
        }
        
        btn.disabled = false;
        
        showToast(json.message || (newInLibrary ? 'Artículo guardado' : 'Artículo eliminado'), 'success');
      } catch (e) {
        alert('Error de red. Intenta nuevamente.');
        btn.disabled = false;
      }
    });
  })();

  // seguir / dejar de seguir
  (function () {
    const btn = document.getElementById('followBtn');
    if (!btn) return;
    btn.addEventListener('click', async () => {
      const authorId = btn.getAttribute('data-user-id');
      const isFollowing = btn.getAttribute('data-following') === '1';
      const endpoint = isFollowing ? '<?= url('/unfollow') ?>' : '<?= url('/follow') ?>';

      btn.disabled = true;
      const original = btn.textContent;
      btn.textContent = isFollowing ? 'Dejando de seguir...' : 'Siguiendo...';

      try {
        const form = new FormData();
        form.append('user_id', authorId);
        const res = await fetch(endpoint, { method: 'POST', body: form });
        const json = await res.json();
        if (!json.success) {
          alert(json.message || 'Operación no realizada');
          btn.disabled = false;
          btn.textContent = original;
          return;
        }
        // Toggle estado
        const newFollowing = !isFollowing;
        btn.setAttribute('data-following', newFollowing ? '1' : '0');
        btn.textContent = newFollowing ? 'Siguiendo' : 'Seguir';
        btn.disabled = false;
      } catch (e) {
        alert('Error de red. Intenta nuevamente.');
        btn.disabled = false;
        btn.textContent = original;
      }
    });
  })();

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
    (function () {
        // Render de contenido principal Markdown
      const target = document.getElementById('article-content');
      if (!target) return;
      const raw = <?= json_encode((string)($story['content'] ?? '')) ?>;
      try {
        // configuracion completa de marked 
        marked.setOptions({
          breaks: true,        // Convierte saltos de línea en <br>
          gfm: true,   
          headerIds: true,     // ids automaticos para headers
          mangle: false,      
          pedantic: false,   
          sanitize: false,    
          smartLists: true,   
          smartypants: false,  // no convertir comillas automaticamente
          xhtml: false
        });
        const html = DOMPurify.sanitize(marked.parse(raw || ''));
        target.innerHTML = html;
      } catch (e) {
        target.textContent = raw || '';
      }
    })();
    (function () {
      const summaryTarget = document.getElementById('summary-content');
      if (!summaryTarget) return;
      const summaryRaw = <?= json_encode((string)($story['summary'] ?? '')) ?>;
      try {
        marked.setOptions({
          breaks: true,
          gfm: true,
          smartLists: true
        });
        const html = DOMPurify.sanitize(marked.parse(summaryRaw || ''));
        summaryTarget.innerHTML = html;
      } catch (e) {
        summaryTarget.textContent = summaryRaw || '';
      }
    })();
  </script>
</body>
</html>



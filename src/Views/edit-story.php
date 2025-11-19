<!DOCTYPE html>
<html lang="es" data-theme="corporate">

<head>
  <meta charset="UTF-8">
  <title>Editar artículo</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.13/dist/full.min.css" rel="stylesheet" />
  <!-- cdn de libreria de markdown --> 
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
  
  <style>
    #editor {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      line-height: 1.6;
      letter-spacing: -0.003em;
    }
    
    #editor::placeholder {
      color: rgba(156, 163, 175, 0.5);
    }
    
    #editor:focus {
      outline: none;
    }

    #editor::-webkit-scrollbar {
      display: none;
    }
    
    #editor {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    #settingsPanel {
      transition: all 0.2s ease-in-out;
    }

    #preview {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      line-height: 1.6;
      letter-spacing: -0.003em;
    }

    #preview h1 {
      font-size: 2.25rem;
      font-weight: 700;
      margin-bottom: 1rem;
      margin-top: 1.5rem;
    }

    #preview h2 {
      font-size: 1.875rem;
      font-weight: 600;
      margin-bottom: 0.875rem;
      margin-top: 1.25rem;
    }

    #preview h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.75rem;
      margin-top: 1rem;
    }

    #preview h4 {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      margin-top: 0.875rem;
    }

    #preview p {
      margin-bottom: 1rem;
    }

    #preview ul, #preview ol {
      margin-bottom: 1rem;
      padding-left: 1.5rem;
    }

    #preview ul {
      list-style-type: disc;
    }

    #preview ol {
      list-style-type: decimal;
    }

    #preview li {
      margin-bottom: 0.25rem;
    }

    #preview blockquote {
      border-left: 4px solid currentColor;
      padding-left: 1rem;
      margin-bottom: 1rem;
      opacity: 0.8;
      font-style: italic;
    }

    #preview code {
      background-color: rgba(0, 0, 0, 0.05);
      padding: 0.125rem 0.25rem;
      border-radius: 0.25rem;
      font-size: 0.875em;
      font-family: 'Courier New', monospace;
    }

    #preview pre {
      background-color: rgba(0, 0, 0, 0.05);
      padding: 1rem;
      border-radius: 0.5rem;
      overflow-x: auto;
      margin-bottom: 1rem;
    }

    #preview pre code {
      background-color: transparent;
      padding: 0;
    }

    #preview a {
      color: #3b82f6;
      text-decoration: underline;
    }

    #preview strong {
      font-weight: 700;
    }

    #preview em {
      font-style: italic;
    }

    #preview hr {
      margin: 1.5rem 0;
      border: none;
      border-top: 1px solid currentColor;
      opacity: 0.2;
    }

    #preview img {
      max-width: 100%;
      height: auto;
      margin: 1rem 0;
      border-radius: 0.5rem;
    }

    .resizer {
      width: 4px;
      cursor: col-resize;
      background-color: transparent;
      transition: background-color 0.2s;
    }

    .resizer:hover {
      background-color: currentColor;
      opacity: 0.3;
    }
  </style>

</head>

<body class="bg-base-200 min-h-screen">
  <div class="flex flex-col">
    <div class="navbar bg-base-100 shadow-sm">
      <div class="max-w-7xl mx-auto w-full flex items-center justify-between px-4">
        <div class="flex-1">
          <a href="<?= url('/dashboard') ?>" class="text-4xl font-bold">
            Ideario
          </a>
        </div>

        <div class="flex-none flex items-center gap-2">
          <a href="<?= url('/new-story') ?>" class="btn btn-ghost gap-2 hover:bg-base-200">
            <div class="relative w-6 h-6 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </div>
            <span class="text-base-content font-normal">Publicar</span>
          </a>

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
                    <div class="font-bold text-sm truncate" title="<?= htmlspecialchars($user['name']) ?>"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="text-xs text-base-content/70 break-all leading-tight" title="<?= htmlspecialchars($user['email']) ?>"><?= htmlspecialchars($user['email']) ?></div>
                  </div>
                </a>
              </li>
              <li><a href="<?= url('/settings') ?>">Configuración</a></li>
              <li><a href="<?= url('/logout') ?>" class="text-error">Cerrar sesión</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="max-w-5xl mx-auto w-full h-[calc(100vh-64px)] flex flex-col">
      <input type="hidden" id="storyId" value="<?= (int)$story['id'] ?>" />
      
      <!-- Indicador de que se está editando un artículo existente -->
      <div class="px-6 py-2 bg-info/10 border-b border-info/30">
        <p class="text-sm text-info flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
          </svg>
          <span>Editando artículo existente (ID: <?= (int)$story['id'] ?>) - Estado: <strong><?= htmlspecialchars($story['status']) ?></strong></span>
        </p>
      </div>
      
      <div class="flex items-center justify-between px-6 py-3 border-b border-base-300 bg-base-100">
        <div class="flex items-center gap-4">
          <button type="button" id="backBtn" class="btn btn-ghost btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </button>
          <div class="flex items-center gap-2">
            <select id="statusSelect" class="select select-bordered select-sm">
              <option value="draft" <?= $story['status'] === 'draft' ? 'selected' : '' ?>>Borrador</option>
              <option value="published" <?= $story['status'] === 'published' ? 'selected' : '' ?>>Publicado</option>
              <option value="archived" <?= $story['status'] === 'archived' ? 'selected' : '' ?>>Archivado</option>
            </select>
            <select id="visibilitySelect" class="select select-bordered select-sm">
              <option value="public" <?= $story['visibility'] === 'public' ? 'selected' : '' ?>>Público</option>
              <option value="followers" <?= $story['visibility'] === 'followers' ? 'selected' : '' ?>>Solo seguidores</option>
              <option value="private" <?= $story['visibility'] === 'private' ? 'selected' : '' ?>>Privado</option>
            </select>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" id="previewToggleBtn" class="btn btn-ghost btn-sm" title="Activar/Desactivar vista previa">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </button>
          <button type="button" id="settingsBtn" class="btn btn-ghost btn-sm" title="Configuración de portada">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </button>
          <button type="button" id="saveBtn" class="btn btn-primary btn-sm">Guardar cambios</button>
        </div>
      </div>

      <div id="settingsPanel" class="hidden px-6 py-4 bg-base-100 border-b border-base-300">
        <div class="max-w-2xl space-y-4">
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Subir imagen de portada</span>
            </label>
            <div class="flex gap-2">
              <input id="coverFileInput" type="file" accept="image/*" class="file-input file-input-bordered file-input-sm flex-1" />
              <button type="button" id="uploadBtn" class="btn btn-primary btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                Subir
              </button>
            </div>
          </div>
          
          <div class="divider text-xs">O</div>
          
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">URL de imagen externa</span>
            </label>
            <input id="coverInput" type="url" placeholder="https://ejemplo.com/imagen.jpg" class="input input-bordered input-sm" value="<?= htmlspecialchars($story['cover_url'] ?? '') ?>" />
          </div>

          <div id="coverPreview" class="<?= !empty($story['cover_url']) ? '' : 'hidden' ?>">
            <label class="label">
              <span class="label-text font-medium">Vista previa</span>
            </label>
            <div class="relative border border-base-300 rounded-lg overflow-hidden bg-base-200">
              <img id="coverPreviewImg" src="<?= htmlspecialchars($story['cover_url'] ?? '') ?>" alt="Vista previa" class="w-full h-auto max-h-48 object-contain" />
              <button type="button" id="removeCoverBtn" class="btn btn-circle btn-sm btn-error absolute top-2 right-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="flex-1 overflow-hidden bg-base-100 flex">
        <div id="editorPanel" class="flex-1 overflow-y-auto">
          <div class="max-w-4xl mx-auto px-6 py-12">
            <textarea 
              id="editor" 
              class="w-full min-h-[70vh] bg-transparent border-none outline-none resize-none text-base-content text-lg leading-relaxed"
              placeholder="# Título de tu artículo

Escribe aquí tu contenido usando Markdown...

## Subtítulo

- Viñeta 1
- Viñeta 2

**Negrita** y *cursiva*"
              spellcheck="false"
            ></textarea>
          </div>
        </div>

        <div id="resizer" class="resizer hidden"></div>

        <div id="previewPanel" class="hidden flex-1 overflow-y-auto border-l border-base-300">
          <div class="max-w-4xl mx-auto px-6 py-12">
            <div id="previewCoverContainer" class="hidden mb-8">
              <img id="previewCoverImage" src="" alt="Portada del artículo" class="w-full h-auto max-h-96 object-cover rounded-lg shadow-lg" />
            </div>
            
            <div id="preview" class="prose prose-lg max-w-none text-base-content">
              <p class="text-base-content/50 italic">La vista previa aparecerá aquí mientras escribes...</p>
            </div>
          </div>
        </div>
      </div>

      <div id="alert" class="fixed bottom-4 right-4 hidden z-50"></div>
    </div>

    <script>
      const editor = document.getElementById('editor');
      const saveBtn = document.getElementById('saveBtn');
      const backBtn = document.getElementById('backBtn');
      const settingsBtn = document.getElementById('settingsBtn');
      const settingsPanel = document.getElementById('settingsPanel');
      const statusSelect = document.getElementById('statusSelect');
      const visibilitySelect = document.getElementById('visibilitySelect');
      const coverInput = document.getElementById('coverInput');
      const coverFileInput = document.getElementById('coverFileInput');
      const uploadBtn = document.getElementById('uploadBtn');
      const coverPreview = document.getElementById('coverPreview');
      const coverPreviewImg = document.getElementById('coverPreviewImg');
      const removeCoverBtn = document.getElementById('removeCoverBtn');
      const storyId = document.getElementById('storyId').value;
      const alertBox = document.getElementById('alert');
      const previewToggleBtn = document.getElementById('previewToggleBtn');
      const previewPanel = document.getElementById('previewPanel');
      const editorPanel = document.getElementById('editorPanel');
      const resizer = document.getElementById('resizer');
      const preview = document.getElementById('preview');
      const previewCoverContainer = document.getElementById('previewCoverContainer');
      const previewCoverImage = document.getElementById('previewCoverImage');
      
      let uploadedCoverUrl = coverInput.value || '';
      let isPreviewVisible = false;

      const existingTitle = <?= json_encode($story['title'] ?? '') ?>;
      const existingContent = <?= json_encode($story['content'] ?? '') ?>;
      
      let initialContent = '';
      if (existingTitle) {
        initialContent = '# ' + existingTitle + '\n\n';
      }
      initialContent += existingContent;
      editor.value = initialContent;
      
      if (coverInput.value.trim()) {
        previewCoverImage.src = coverInput.value.trim();
      }

      marked.setOptions({
        breaks: true,
        gfm: true,
        headerIds: true,
        mangle: false
      });

      function renderMarkdown() {
        const markdownText = editor.value;
        if (!markdownText.trim()) {
          preview.innerHTML = '<p class="text-base-content/50 italic">La vista previa aparecerá aquí mientras escribes...</p>';
          return;
        }
        
        try {
          const html = marked.parse(markdownText);
          preview.innerHTML = html;
        } catch (err) {
          preview.innerHTML = '<p class="text-error">Error al renderizar el markdown</p>';
        }
        
        updatePreviewCover();
      }

      function updatePreviewCover() {
        const coverUrl = coverInput.value.trim();
        if (coverUrl && isPreviewVisible) {
          previewCoverImage.src = coverUrl;
          previewCoverContainer.classList.remove('hidden');
        } else {
          previewCoverContainer.classList.add('hidden');
        }
      }

      previewToggleBtn.addEventListener('click', () => {
        isPreviewVisible = !isPreviewVisible;
        
        if (isPreviewVisible) {
          previewPanel.classList.remove('hidden');
          resizer.classList.remove('hidden');
          previewToggleBtn.classList.add('btn-active');
          renderMarkdown();
        } else {
          previewPanel.classList.add('hidden');
          resizer.classList.add('hidden');
          previewToggleBtn.classList.remove('btn-active');
        }
      });

      let renderTimeout;

      settingsBtn.addEventListener('click', () => {
        settingsPanel.classList.toggle('hidden');
      });

      uploadBtn.addEventListener('click', async () => {
        const file = coverFileInput.files[0];
        if (!file) {
          showAlert('Selecciona una imagen primero');
          return;
        }

        if (file.size > 5 * 1024 * 1024) {
          showAlert('La imagen no debe superar los 5MB');
          return;
        }

        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<span class="loading loading-spinner loading-xs"></span> Subiendo...';

        const formData = new FormData();
        formData.append('cover_image', file);

        try {
          const res = await fetch('<?= url('/upload-cover') ?>', {
            method: 'POST',
            body: formData
          });
          const json = await res.json();

          if (!json.success) {
            showAlert(json.message || 'Error al subir la imagen');
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg> Subir';
            return;
          }

          uploadedCoverUrl = json.data.url;
          coverInput.value = uploadedCoverUrl;
          
          coverPreviewImg.src = uploadedCoverUrl;
          coverPreview.classList.remove('hidden');
          
          updatePreviewCover();

          showAlert('Imagen subida correctamente ✓', 'success');
          uploadBtn.disabled = false;
          uploadBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg> Subir';
          coverFileInput.value = ''; // Limpiar input
        } catch (err) {
          showAlert('Error de red. Intenta nuevamente.');
          uploadBtn.disabled = false;
          uploadBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg> Subir';
        }
      });

      coverInput.addEventListener('input', () => {
        const url = coverInput.value.trim();
        if (url) {
          uploadedCoverUrl = url;
          coverPreviewImg.src = url;
          coverPreview.classList.remove('hidden');
        } else {
          coverPreview.classList.add('hidden');
        }
        
        updatePreviewCover();
      });

      removeCoverBtn.addEventListener('click', () => {
        uploadedCoverUrl = '';
        coverInput.value = '';
        coverFileInput.value = '';
        coverPreview.classList.add('hidden');
        
        previewCoverContainer.classList.add('hidden');
      });

      backBtn.addEventListener('click', () => {
        if (hasChanges() && !confirm('¿Deseas salir sin guardar? Los cambios se perderán.')) {
          return;
        }
        localStorage.removeItem(AUTOSAVE_KEY); 
        window.location.href = '<?= url('/me/stories') ?>';
      });

      const originalContent = editor.value;
      function hasChanges() {
        return editor.value !== originalContent;
      }

      editor.addEventListener('input', () => {
        editor.style.height = 'auto';
        editor.style.height = editor.scrollHeight + 'px';
        
        if (isPreviewVisible) {
          clearTimeout(renderTimeout);
          renderTimeout = setTimeout(renderMarkdown, 300);
        }
      });

      editor.addEventListener('keydown', (e) => {
        if (e.key === 'Tab') {
          e.preventDefault();
          const start = editor.selectionStart;
          const end = editor.selectionEnd;
          editor.value = editor.value.substring(0, start) + '  ' + editor.value.substring(end);
          editor.selectionStart = editor.selectionEnd = start + 2;
        }
      });

      function showAlert(message, type = 'error') {
        alertBox.className = '';
        alertBox.classList.add('alert', 'shadow-lg', 'max-w-md', type === 'success' ? 'alert-success' : 'alert-error');
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
        setTimeout(() => {
          alertBox.classList.add('hidden');
        }, 4000);
      }

      function parseContent(text) {
        const lines = text.split('\n');
        let title = '';
        let content = '';
        let summary = '';
        
        let titleIndex = -1;
        for (let i = 0; i < lines.length; i++) {
          const line = lines[i].trim();
          if (line.startsWith('#')) {
            title = line.replace(/^#+\s*/, '').trim();
            titleIndex = i;
            break;
          }
        }

        if (!title) {
          for (let i = 0; i < lines.length; i++) {
            const line = lines[i].trim();
            if (line) {
              title = line;
              titleIndex = i;
              break;
            }
          }
        }

        if (titleIndex >= 0) {
          content = lines.slice(titleIndex + 1).join('\n').trim();
        } else {
          content = text;
        }

        const contentLines = content.split('\n').filter(l => l.trim());
        if (contentLines.length > 0) {
          summary = contentLines.slice(0, 3).join('\n').substring(0, 300);
        }

        return { title, content, summary };
      }

      saveBtn.addEventListener('click', async () => {
        const editorText = editor.value.trim();
        
        if (!editorText) {
          showAlert('Por favor escribe algo antes de guardar');
          return;
        }

        const { title, content, summary } = parseContent(editorText);
        
        if (!title) {
          showAlert('Por favor incluye un titulo (usa # al inicio de una linea)');
          return;
        }

        saveBtn.disabled = true;
        saveBtn.textContent = 'Guardando...';

        const formData = new FormData();
        formData.append('id', storyId);
        formData.append('title', title);
        formData.append('content', content);
        formData.append('summary', summary);
        formData.append('status', statusSelect.value);
        formData.append('visibility', visibilitySelect.value);
        formData.append('cover_url', coverInput.value);

        try {
          const res = await fetch('<?= url('/edit-story') ?>', {
            method: 'POST',
            body: formData
          });
          
          if (!res.ok) {
            if (res.status === 413) {
              showAlert('El artículo es demasiado grande. Intenta reducir el contenido o las imágenes.');
            } else if (res.status === 500) {
              showAlert('Error del servidor. Verifica los límites de PHP o contacta al administrador.');
            } else {
              showAlert(`Error del servidor (${res.status}). Por favor intenta de nuevo.`);
            }
            saveBtn.disabled = false;
            saveBtn.textContent = 'Guardar cambios';
            return;
          }

          const json = await res.json();
          
          if (!json.success) {
            showAlert(json.message || 'No fue posible actualizar el articulo');
            saveBtn.disabled = false;
            saveBtn.textContent = 'Guardar cambios';
            return;
          }
          
          showAlert('Artículo actualizado correctamente', 'success');
          setTimeout(() => {
            const redirect = (json.data && json.data.redirect) ? json.data.redirect : '<?= url('/me/stories') ?>';
            window.location.href = redirect;
          }, 800);
        } catch (err) {
          console.error('Error al guardar:', err);
          showAlert('Error de red o el contenido es demasiado grande. Intenta reducir el tamaño del artículo.');
          saveBtn.disabled = false;
          saveBtn.textContent = 'Guardar cambios';
        }
      });

      editor.focus();
      editor.setSelectionRange(editor.value.length, editor.value.length);

      const AUTOSAVE_KEY = 'ideario_edit_content_' + storyId;
      const AUTOSAVE_INTERVAL = 3000; 

      const savedDraft = localStorage.getItem(AUTOSAVE_KEY);
      if (savedDraft && savedDraft !== originalContent) {
        const shouldRestore = confirm('Se encontro un borrador mas reciente guardado. ¿Deseas restaurarlo?');
        if (shouldRestore) {
          editor.value = savedDraft;
        } else {
          localStorage.removeItem(AUTOSAVE_KEY);
        }
      }

      let autosaveTimeout;
      editor.addEventListener('input', () => {
        clearTimeout(autosaveTimeout);
        autosaveTimeout = setTimeout(() => {
          if (editor.value.trim()) {
            localStorage.setItem(AUTOSAVE_KEY, editor.value);
          }
        }, AUTOSAVE_INTERVAL);
      });

      document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
          e.preventDefault();
          saveBtn.click();
        }
      });

      window.addEventListener('beforeunload', (e) => {
        if (hasChanges()) {
          e.preventDefault();
          e.returnValue = '';
        }
      });

    </script>
  </div>
</body>
</html>



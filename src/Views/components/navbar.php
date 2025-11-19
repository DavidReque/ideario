<?php
use App\Models\User;
?>

<div class="navbar bg-base-100 shadow-sm">
  <div class="max-w-7xl mx-auto w-full flex items-center justify-between px-4">
    <div class="flex-none lg:hidden">
      <label for="my-drawer" class="btn btn-square btn-ghost">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </label>
    </div>

    <div class="flex-1 max-w-md mx-auto">
      <form method="GET" action="<?= url('/search-users') ?>" class="w-full">
        <label class="input input-bordered flex items-center gap-2 w-full">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-4 h-4 opacity-70">
            <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
            <path d="m21 21-4.3-4.3" stroke-width="2"></path>
          </svg>
          <input type="search" name="q" placeholder="Buscar usuarios..." class="grow" />
        </label>
      </form>
    </div>

    <div class="flex-none flex items-center gap-1 sm:gap-2">
      <a href="<?= url('/new-story') ?>" class="btn btn-ghost btn-circle sm:btn-square gap-0 sm:gap-2 hover:bg-base-200">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
        </svg>
        <span class="hidden sm:inline text-base-content font-normal">Escribir</span>
      </a>

      <?php if (User::isAdmin($user['id'])): ?>
      <a href="<?= url('/admin/dashboard') ?>" class="btn btn-ghost btn-circle sm:btn-square gap-0 sm:gap-2 hover:bg-base-200">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        <span class="hidden sm:inline text-base-content font-normal">Admin</span>
      </a>
      <?php endif; ?>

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


<div class="managefirm-topbar">
  <div class="managefirm-top-left">
    <button type="button" class="managefirm-toggle-btn" id="managefirmToggleBtn" aria-label="Toggle Sidebar">
      <svg viewBox="0 0 24 24" fill="none">
        <path d="M4 6H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
        <path d="M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
        <path d="M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
      </svg>
    </button>
    <div class="managefirm-search">
<input type="text" id="managefirmMainSearch" placeholder="Search..." />   <svg viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="7"></circle>
        <path d="M20 20l-3.5-3.5"></path>
      </svg>
    </div>
  </div>

  <div class="managefirm-top-right">
    <!-- Language dropdown -->
    <div class="managefirm-dropdown" id="managefirmLangDrop">
      <button class="managefirm-dropdown-btn" type="button" id="managefirmLangBtn">
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="9"></circle>
          <path d="M3 12h18"></path>
          <path d="M12 3a15 15 0 0 1 0 18"></path>
          <path d="M12 3a15 15 0 0 0 0 18"></path>
        </svg>
        <span id="managefirmCurrentLang">English</span>
        <svg class="managefirm-down" viewBox="0 0 24 24">
          <path d="M6 9l6 6 6-6"></path>
        </svg>
      </button>

      <div class="managefirm-dropdown-menu">
        <button type="button" class="managefirm-lang-option" data-lang="English">English</button>
        <button type="button" class="managefirm-lang-option" data-lang="Hindi">Hindi</button>
        <button type="button" class="managefirm-lang-option" data-lang="Marathi">Marathi</button>
        <button type="button" class="managefirm-lang-option" data-lang="Gujarati">Gujarati</button>
      </div>
    </div>

    <!-- Admin dropdown -->
    <div class="managefirm-dropdown" id="managefirmAdminDrop">

      <button class="managefirm-dropdown-btn managefirm-user" type="button" id="managefirmAdminBtn">
        <div class="managefirm-user-avatar">A</div>
        <div class="managefirm-user-text">
          <div class="managefirm-user-name">Admin</div>
          <div class="managefirm-user-mail">admin@sirsonite.com</div>
        </div>
        <svg class="managefirm-down" viewBox="0 0 24 24">
          <path d="M6 9l6 6 6-6"></path>
        </svg>
      </button>

      <div class="managefirm-dropdown-menu">
        <a href="#">My Profile</a>
        <a href="#">Settings</a>
        <a href="#">Change Password</a>
        <a href="#">Logout</a>
      </div>
    </div>
  </div>
</div>
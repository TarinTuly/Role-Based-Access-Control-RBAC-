<aside class="sidebar">
  <div class="sidebar__logo">
    <a href="{{route('admin')}}">
      <img src="{{asset(getSetting('logo','assets/images/logo/logo.png'))}}" alt="logo" />
    </a>
  </div>
  <div class="sidebar__body">
    <nav class="sidebar__nav">
      <ul class="menu-nav" id="menu-nav">
        {{ AdminSidebar::renderVerMenu(config('left_sidebar_menus')) }}
      </ul>
    </nav>
  </div>
  <div class="sidebar__close">
    <i class="lni lni-close"></i>
  </div>
</aside>
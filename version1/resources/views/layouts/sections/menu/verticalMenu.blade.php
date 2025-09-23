<style>/* style the toggle icon */
/* Menu header base */
/* Menu header base */
.menu-header-toggle {
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 15px;
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 1px;
}

/* Remove button style */
.menu-header-btn {
  all: unset;
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  cursor: pointer;
}

/* Chevron icon */
.toggle-icon {
  font-size: 18px;
  color: #6c757d;
  transition: transform 0.3s ease, color 0.3s ease;
}

/* Open state */
.menu-header-toggle.open .toggle-icon {
  transform: rotate(180deg);
  color: #0f5132;
}

/* Optional highlight */
.menu-header-toggle.open .menu-header-btn {
  font-weight: 700;
  color: #0f5132;
}

/* Hide submenus by default */
.menu-header-toggle + li {
  display: none;
}

</style>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme menu-collapsed">
  <!-- ! Hide app brand if navbar-full -->
  <div class="app-brand demo">
    <a href="{{url('/dashboard')}}" class="app-brand-link">
      <span class="app-brand-logo demo me-1">
      </span>
      <span class="app-brand-text demo menu-text fw-semibold ms-0" style="margin-top: 10px;">
      <img src="{{ asset(config('custom.appIcon')) }}" alt="App Icon" style="width: 50px; height: 50px;">
    {{ config('custom.appName') }}
</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="mdi menu-toggle-icon d-xl-block align-middle mdi-20px"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @foreach ($menuData[0]->menu as $menu)

    {{-- adding active and open class if child is active --}}

    {{-- menu headers --}}
    @if (isset($menu->menuHeader))
  <li class="menu-header fw-medium mt-1 menu-header-toggle" data-header="{{ __($menu->menuHeader) }}">
  <button type="button" class="menu-header-btn">
    <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
    <i class="mdi mdi-chevron-down toggle-icon"></i>
  </button>
</li>



    @else

    {{-- active menu method --}}
    @php
      $activeClass = null;
      $currentRouteName =  Request::segment(count(Request::segments()));

      if ($currentRouteName === $menu->slug) {
          $activeClass = 'active';
      }
      elseif (isset($menu->submenu)) {
        if (gettype($menu->slug) === 'array') {
          foreach($menu->slug as $slug){
            if (str_contains($currentRouteName,$slug) and strpos($currentRouteName,$slug) === 0) {
              $activeClass = 'active open';
            }
          }
        }
        else{
          if (str_contains($currentRouteName,$menu->slug) and strpos($currentRouteName,$menu->slug) === 0) {
            $activeClass = 'active open';
          }
        }

      }
    @endphp

    {{-- main menu --}}
    <li class="menu-item {{$activeClass}}">
      <a href="{{ isset($menu->url) ? url($menu->url . '?id=' . $menu->id) : 'javascript:void(0);' }}" class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
        @isset($menu->icon)
        <i class="{{ $menu->icon }}"></i>
        @endisset
        <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
        @isset($menu->badge)
        <div class="badge bg-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>

        @endisset
      </a>

      {{-- submenu --}}
      @isset($menu->submenu)
      @include('layouts.sections.menu.submenu',['menu' => $menu->submenu])
      @endisset
    </li>
    @endif
    @endforeach
  </ul>

</aside>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const headers = document.querySelectorAll(".menu-header-toggle");

  headers.forEach(header => {
    const headerKey = "menu-header-" + header.dataset.header;

    // Restore state from localStorage
    const savedState = localStorage.getItem(headerKey);
    const isOpen = savedState === "open";

    toggleHeader(header, isOpen);
    header.classList.toggle("open", isOpen);

    // Event listener
    header.addEventListener("click", function() {
      const currentlyOpen = header.classList.contains("open");
      const newState = !currentlyOpen;

      toggleHeader(header, newState);
      header.classList.toggle("open", newState);

      // Save state
      localStorage.setItem(headerKey, newState ? "open" : "closed");
    });
  });

  function toggleHeader(header, open) {
    let sibling = header.nextElementSibling;
    const items = [];

    // Collect all submenu items until next header
    while (sibling && !sibling.classList.contains("menu-header-toggle")) {
      items.push(sibling);
      sibling = sibling.nextElementSibling;
    }

    items.forEach(item => {
      item.style.display = open ? "block" : "none";
    });
  }
});
</script>

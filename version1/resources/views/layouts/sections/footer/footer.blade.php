<!-- Footer-->
<footer class="content-footer footer bg-footer-theme">
  <div class="{{ (!empty($containerNav) ? $containerNav : 'container-fluid') }}">
    <div class="footer-container d-flex align-items-center justify-content-between py-3 flex-md-row flex-column">
      <div class="text-body mb-2 mb-md-0">
        © <script>
          document.write(new Date().getFullYear())
        </script>,<span class="text-danger"> <i class="tf-icons mdi mdi-heart"></i> </span><a href="{{ (!empty(config('custom.appWebsite')) ? config('custom.appWebsite') : '') }}" target="_blank" class="footer-link fw-medium"><strong>{{ (!empty(config('custom.appName')) ? config('custom.appName') : '') }}</strong></a>
        <span class="text-danger">,</span><a href="https://themeselection.com/" target="_blank" class="footer-link fw-medium"><strong>ThemeSelection</strong></a>
      </div>
      <div  class="d-none d-lg-inline-block">
        <a href="{{ config('custom.emailLink') ? config('custom.emailLink') : '#' }}" class="footer-link me-3" target="_blank"><strong><i class="tf-icons mdi mdi-email"></i> {{ config('custom.appEmail') ? config('custom.appEmail') : '' }}</strong></a>
        <a href="{{ config('custom.wapp') ? config('custom.wapp') : '#' }}" target="_blank" class="footer-link me-3"><strong><i class="tf-icons mdi mdi-phone"></i> +91 {{ config('custom.appMobile') ? config('custom.appMobile') : '' }}</strong></a>
        <a href="{{ config('custom.support') ? config('custom.support') : '#' }}" target="_blank" class="footer-link d-none d-sm-inline-block"><strong><i class="tf-icons mdi mdi-headset"></i> Support</strong></a>
      </div>
    </div>
  </div>
</footer>
<!--/ Footer-->

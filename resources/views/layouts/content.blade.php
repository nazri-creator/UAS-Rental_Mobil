      <main class="app-main">
          <!--begin::App Content Header-->
          <div class="app-content-header">
              <!--begin::Container-->
              <div class="container-fluid">
                  <h1 class="mb-0 fs-3"> @yield('title')</h1>
              </div>
              <!--end::Container-->
          </div>
          <!--end::App Content Header-->
          <div class = "app-content">
              <div class="container-fluid">

                  @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                  @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
                  @yield('content')
              </div>
          </div>
          <!--begin::App Content-->
          <!--end::App Content-->
      </main>

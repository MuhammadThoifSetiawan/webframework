<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.html">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
            
    </li>
 

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Interface
    </div>
<!-- DATA FAKULTAS -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFakultas"
        aria-expanded="true" aria-controls="collapseFakultas">
        <i class="fas fa-university"></i>
        <span style="font-weight: bold;">Data Fakultas</span>
    </a>
    <div id="collapseFakultas" class="collapse" aria-labelledby="headingFakultas" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Fakultas</h6>
            <a class="collapse-item" href="{{ route('datafakultas.index') }}">Lihat Data Fakultas</a>
            <a class="collapse-item" href="{{ route('datafakultas.create') }}">Tambah Fakultas</a>
            <a class="collapse-item" href="{{ route('datafakultas.edit.index') }}">Edit Fakultas</a>
        </div>
    </div>
</li>

<!-- DATA PROGRAM STUDI -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProdi"
        aria-expanded="true" aria-controls="collapseProdi">
        <i class="fas fa-graduation-cap"></i>
        <span style="font-weight: bold;">Data Program Studi</span>
    </a>
    <div id="collapseProdi" class="collapse" aria-labelledby="headingProdi" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Program Studi</h6>
            <a class="collapse-item" href="{{ route('dataprodi.index') }}">Lihat Data Prodi</a>
            <a class="collapse-item" href="{{ route('dataprodi.create') }}">Tambah Prodi</a>
            <a class="collapse-item" href="{{ route('dataprodi.edit.index') }}">Edit Prodi</a>
        </div>
    </div>
</li>

<!-- DATA DOSEN -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDosen"
        aria-expanded="true" aria-controls="collapseDosen">
        <i class="fas fa-chalkboard-teacher"></i>
        <span style="font-weight: bold;">Data Dosen</span>
    </a>
    <div id="collapseDosen" class="collapse" aria-labelledby="headingDosen" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Dosen</h6>
            <a class="collapse-item" href="{{ route('datadosen.index') }}">Lihat Data Dosen</a>
            <a class="collapse-item" href="{{ route('datadosen.create') }}">Tambah Dosen</a>
            <a class="collapse-item" href="{{ route('datadosen.edit.index') }}">Edit Dosen</a>
        </div>
    </div>
</li>

<!-- DATA MAHASISWA -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMahasiswa"
        aria-expanded="true" aria-controls="collapseMahasiswa">
        <i class="fas fa-user-graduate"></i>
        <span style="font-weight: bold;">Data Mahasiswa</span>
    </a>
    <div id="collapseMahasiswa" class="collapse" aria-labelledby="headingMahasiswa" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Mahasiswa</h6>
            <a class="collapse-item" href="{{ route('datamahasiswa.index') }}">Lihat Data Mahasiswa</a>
            <a class="collapse-item" href="{{ route('datamahasiswa.create') }}">Tambah Mahasiswa</a>
            <a class="collapse-item" href="{{ route('datamahasiswa.edit.index') }}">Edit Mahasiswa</a>
        </div>
    </div>
</li>
  

    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Utilities</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Utilities:</h6>
                <a class="collapse-item" href="utilities-color.html">Colors</a>
                <a class="collapse-item" href="utilities-border.html">Borders</a>
                <a class="collapse-item" href="utilities-animation.html">Animations</a>
                <a class="collapse-item" href="utilities-other.html">Other</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Addons
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
            aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Pages</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Login Screens:</h6>
                <a class="collapse-item" href="login.html">Login</a>
                <a class="collapse-item" href="register.html">Register</a>
                <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                <div class="collapse-divider"></div>
                <h6 class="collapse-header">Other Pages:</h6>
                <a class="collapse-item" href="404.html">404 Page</a>
                <a class="collapse-item" href="blank.html">Blank Page</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="charts.html">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Charts</span></a>
    </li>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link" href="tables.html">
            <i class="fas fa-fw fa-table"></i>
            <span>Tables</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
        <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!
        </p>
        <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
    </div>

</ul>

<ul>

</ul>
<!-- End of Sidebar -->
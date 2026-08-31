<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <title>Inventaris | Barang Inventaris </title>

          <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css') }}">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
        </head>
        <body class="hold-transition sidebar-mini">
        <div class="wrapper">
        </head>
        <body>
            <!-- Navbar -->
          <nav class="main-header navbar navbar-expand navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
              </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->
                <li class="nav-item">
                  <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                    <i class="fas fa-search"></i>
                  </a>
                  <div class="navbar-search-block">
                    <form class="form-inline">
                      <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                          <button class="btn btn-navbar" type="submit">
                            <i class="fas fa-search"></i>
                          </button>
                          <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </li>

                <!-- Messages Dropdown Menu -->
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fas fa-user-cog"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                      <a class="dropdown-item dropdown-header" href="#">{{Auth::user()->name}}</a>
                      <a class="dropdown-item" href="{{ route('logout') }}">
                        <p>Logout
                         <i class="fas fa-power-off" alt="Logout">
                         </i></p>
                    </a>
                    </div>
                  </li>
              </ul>
            </nav>

            <aside class="main-sidebar sidebar-dark-primary elevation-4">
                <!-- Brand Logo -->
                <a href="#" class="brand-link">
                    <img src="{{asset('dist/img/logo-web.png')}}" alt=" Logo" class="brand-image img-circle elevation-3" style="opacity: .8; color:white;">
                  <span class="brand-text font-weight-light"> Inventaris </span>
                </a>

                <!-- Sidebar -->
                <div class="sidebar">
                  <!-- Sidebar user panel (optional) -->


                  <!-- SidebarSearch Form -->

                  <!-- Sidebar Menu -->
                  <nav class="mt-2"><nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                      <!-- Add icons to the links using the .nav-icon class
                           with font-awesome or any other icon font library -->
                      <li class="nav-item">
                        <a href="home" class="nav-link">
                          <i class="nav-icon fas fa-home"></i>
                          <p> Dashboard</p>
                        </a>
                          </li>
                      </li>
                      @if(auth()->user()->id_level == "1")
                      <li class="nav-item">
                        <a href="#" class="nav-link">
                          <i class="nav-icon fas fa-user"></i>
                          <p>
                            User
                            <i class="fas fa-angle-left right"></i>
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                              <a href="petugas" class="nav-link ">
                                <i class="far fa-circle nav-icon"></i>
                                <p> Petugas </p>
                              </a>
                            </li>
                            <li class="nav-item">
                                <a href="pegawai" class="nav-link">
                                  <i class="far fa-circle nav-icon"></i>
                                  <p> Pegawai </p>
                              </a>
                            </li>
                        </ul>
                      </li>

                      <li class="nav-item">
                        <a href="#" class="nav-link active">
                          <i class="nav-icon fas fa-copy"></i>
                          <p>
                            Inventarisir
                            <i class="fas fa-angle-left right"></i>
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="/inventaris" class="nav-link active" >
                                  <i class="far fa-circle nav-icon"></i>
                                  <p> Inventaris </p>
                                </a>
                              </li>
                          <li class="nav-item">
                            <a href="/jenis" class="nav-link" >
                              <i class="far fa-circle nav-icon"></i>
                              <p> Jenis Barang </p>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="/ruang" class="nav-link">
                              <i class="far fa-circle nav-icon"></i>
                              <p> Ruangan</p>
                            </a>
                          </li>
                        </ul>
                    </li>
                    @endif
                      <li class="nav-header"> Menu Lain</li>
                      @if(auth()->user()->id_level == "1")
                      <li class="nav-item">
                        <a href="/peminjaman" class="nav-link">
                          <i class="nav-icon fas fa-clipboard-list"></i>
                          <p>
                            Peminjaman
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "2")
                      <li class="nav-item">
                        <a href="/peminjaman" class="nav-link">
                          <i class="nav-icon fas fa-clipboard-list"></i>
                          <p>
                            Peminjaman
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "1")
                      <li class="nav-item">
                        <a href="/validasi" class="nav-link">
                          <i class="nav-icon fas fa-clipboard-check"></i>
                          <p>
                            Validasi
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "3")
                      <li class="nav-item">
                        <a href="/validasi" class="nav-link">
                          <i class="nav-icon fas fa-clipboard-check"></i>
                          <p>
                            Validasi
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "1")
                      <li class="nav-item">
                        <a href="/pengembalian" class="nav-link">
                          <i class="nav-icon fas fa-exchange-alt"></i>
                          <p>
                            Pengembalian
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "2")
                      <li class="nav-item">
                        <a href="/pengembalian" class="nav-link">
                          <i class="nav-icon fas fa-exchange-alt"></i>
                          <p>
                            Pengembalian
                            <span class="badge badge-info right"></span>
                          </p>
                        </a>
                      </li>
                      @endif

                      @if(auth()->user()->id_level == "1")
                      <li class="nav-header"> Cetak </li>
                      <li class="nav-item">
                        <a href="/laporan" class="nav-link">
                          <i class="nav-icon fas fa-folder"></i>
                          <p>Laporan </p>
                        </a>
                      </li>
                    @endif

                      @if(auth()->user()->id_level == "3")
                      <li class="nav-header"> Cetak </li>
                      <li class="nav-item">
                        <a href="/laporan" class="nav-link">
                          <i class="nav-icon fas fa-folder"></i>
                          <p>Laporan </p>
                        </a>
                      </li>
                    @endif
                    </ul>
                </nav>
                  <!-- /.sidebar-menu -->
                </div>
                <!-- /.sidebar -->
              </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">

          <div class="col-sm-6">
            <h1> Barang Inventaris </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <a href="/inventaris"> <button type="button" class="btn btn-danger btn-sm" ><i class="fas fa-arrow-left"></i>
                  Back
                </button></a>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
          <div class="row justify-content-center align-items-center">
            <!-- left column -->
            <div class="col-md-10">
              <!-- general form elements -->
              <div class="card card-success ">
                <div class="card-header text-center">
                  <h3 class="card-title"> Edit Barang Inventaris</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{route('inventaris.updateinventaris')}}" method="POST">
                    @csrf
                    <input type="hidden" name="id_inventaris" value="{{ $inventaris->id_inventaris }}">
                    <div class="card-body">
                        <div class="form-group">
                          <label for=""><strong>Nama Barang </strong></label>
                          <input type="text" name="nama" class="form-control" placeholder=" Nama Barang " value="{{$inventaris->nama}}">
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Kondisi</strong></label>
                          <input type="text" name="kondisi" class="form-control" placeholder=" Kondisi Barang " value="{{$inventaris->kondisi}}" >
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Keterangan</strong></label>
                          <input type="text" name="keterangan" class="form-control" placeholder=" Keterangan " value="{{$inventaris->keterangan}}" >
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Jumlah</strong></label>
                          <input type="text" name="jumlah" class="form-control" placeholder=" Jumlah" value="{{$inventaris->jumlah}}">
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Jenis Barang</strong></label>
                          <div class="input-group-append">
                              <select class="form-control" name="id_jenis">
                                  <option>Pilih Jenis Barang</option>
                                  @foreach ($jenis as $jeniss => $value)
                                  <option value="{{ $jeniss }}" {{ ( $jeniss == $inventaris->id_jenis) ? 'selected' : '' }}>
                                    {{ $value }}
                                    </option>
                                  @endforeach
                                </select>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for=""><strong>Tanggal</strong></label>
                          <input type="date" name="tanggal_register" class="form-control" placeholder="Tanggal Barang Masuk" value="{{$inventaris->tanggal_register}}" >
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Ruangan</strong></label>
                          <div class="input-group-append">
                              <select class="form-control" name="id_ruang">
                                  <option>Pilih Ruang</option>
                                  @foreach ($ruang as $ruangs => $value)
                                  <option value="{{ $ruangs }}" {{ ( $ruangs == $inventaris->id_ruang) ? 'selected' : '' }}>
                                    {{ $value }}
                                    </option>
                                  @endforeach
                                </select>
                          </div>
                        </div>
                      <div class="form-group">
                          <label for=""><strong>Kode</strong></label>
                          <input type="text" name="kode_inventaris" class="form-control" placeholder=" Kode Inventaris" value="{{$inventaris->kode_inventaris}}" >
                      </div>
                      <div class="form-group">
                          <label for=""><strong>Nama Petugas</strong></label>
                          <div class="input-group-append">
                              <select class="form-control" name="id">
                                  <option>Pilih Petugas</option>
                                  @foreach ($users as $userss => $value)
                                  <option value="{{ $userss }}" {{ ( $userss == $inventaris->id ) ? 'selected' : '' }}>
                                    {{ $value }}
                                    </option>
                                  @endforeach
                                </select>
                          </div>
                        </div>
                      <br>
                          <div class="input-group-append">
                            <button type="submit" class="btn btn-primary" value="simpan">Submit</button>
                        </div>
                     </div>
                 </div>
                </form>
            </div>
          </div>
        </div>
    </section>
  </div>

  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b></b>
    </div>
    <strong>Copyright &copy; 2021 <a href="#">Badra Pandu Ramadhan</a>.</strong> REKAYASA PERANGKAT LUNAK
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- bs-custom-file-input -->
<script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
</body>
</html>

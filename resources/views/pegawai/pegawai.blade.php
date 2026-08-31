<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventaris | Pegawai Inventaris </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
</head>
<body>

    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="dist/img/logo-web.png" alt="AdminLTELogo" width="10%">
      </div>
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
                <a href="#" class="nav-link active">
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
                        <a href="pegawai" class="nav-link active">
                          <i class="far fa-circle nav-icon"></i>
                          <p> Pegawai </p>
                      </a>
                    </li>
                </ul>
              </li>

              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-copy"></i>
                  <p>
                    Inventarisir
                    <i class="fas fa-angle-left right"></i>
                    <span class="badge badge-info right"></span>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="/inventaris" class="nav-link" >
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

      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
                @if (Session::has('error'))
                <div class="col-12">
                  <div class="alert alert-warning text-center">
                    <i class="fa fa-exclamation-triangle"></i> <strong> Error!! </strong> {{ session('error') }}
                  </div>
                </div>
            @endif
            @if (Session::has('sukses'))
                <div class="col-12">
                  <div class="alert alert-success text-center">
                    <i class="fa fa-check"></i> <strong> Sukses </strong>{{ session('sukses') }}
                  </div>
                </div>
            @endif
              <div class="col-sm-6">
                <h1 class="m-0"> Daftar Pegawai Inventaris ... </h1>
              </div><!-- /.col -->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus-circle"></i>
                        Add Employees
                      </button>

                      <!-- Modal -->
                      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel" style="text-align: center;"><b>Tambah Pegawai</b></h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                              </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('pegawai.pegawai')}}" method="POST">
                                    @csrf
                                    <div class="card-body">
                                      <div class="form-group">
                                          <label for=""><strong>Nama Lengkap</strong></label>
                                          <input type="text" name="nama_pegawai" class="form-control" placeholder="Masukkan Nama Lengkap Anda">
                                      </div>
                                      <div class="form-group">
                                          <label for=""><strong>NIP</strong></label>
                                          <input type="number" name="nip" class="form-control" placeholder=" Masukkan Nomor Induk Pegawai Anda">
                                      </div>
                                      <div class="form-group">
                                          <label for=""><strong>Alamat</strong></label>
                                          <input type="text" name="alamat" class="form-control" placeholder=" Masukkan Alamat Rumah Anda">
                                      </div>
                                  </div>
                                      <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1" required>Saya Setuju</label>
                                      </div>
                                      <br>
                                          <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary" value="simpan">Submit</button>
                                        </div>
                                        <br>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                          </div>
                                      </div>
                                    <!-- /.card-body -->
                                  </form>
                            </div>
                          </div>
                   </ol>
              </div><!-- /.col -->
            </div><!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
              <div class="row">
                <div class="col-12">
                  <div class="card">
                  </div>
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">  </h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example2" class="table table-bordered table-hover">
                          <thead class="thead-dark">
                          <tr>
                            <th> Nama Pegawai</th>
                            <th> NIP</th>
                            <th> Alamat</th>
                            <th> Aksi</th>
                          </tr>
                          </thead>
                          <tbody>
                            @foreach ( $pegawai as $awai )
                            <tr>
                              <td>{{$awai->nama_pegawai}}</td>
                              <td>{{$awai->nip}}</td>
                              <td>{{$awai->alamat}}</td>
                              <td>
                                  <div class="btn-group">
                                    <a href="editpegawai/{{$awai->id_pegawai}}"><button type="button" class="btn btn-warning btn-sm"><i class="far fa-edit"></i></button></a>
                                    <a href="hapuspegawai/{{$awai->id_pegawai}}" onclick="return confirm('Apakah Anda Yakin ingin menghapus data ini??')"><button type="button" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i></button></a>
                                    </div>
                              </td>
                            </tr>
                          @endforeach
                          </tbody>
                          <tfoot>
                          </tfoot>
                        </table>
                      </div>
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

            </div>
            <!-- /.container-fluid -->
          </section>
        <!-- /.content -->
      </div>

      <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
      </aside>
      <footer class="main-footer">
        <div class="float-right d-none d-sm-block">
        </div>
        <strong>Copyright &copy; 2021 <a href="#">Badra Pandu Ramadhan</a>.</strong> REKAYASA PERANGKAT LUNAK
      </footer>
      <!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="plugins/raphael/raphael.min.js"></script>
<script src="plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard2.js"></script>
<script>
    $(function () {
      $('#example2').DataTable({
      });
    });
  </script>
</body>
</html>

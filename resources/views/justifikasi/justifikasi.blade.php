<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        <!-- Sidebar -->
        <nav id="sidebar" class="bg-dark text-white p-3" style="width: 250px;">
            <h4>JusKeb v.1</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="#" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Create Justifikasi</a></li>
                <li class="nav-item"><a href="#" class="nav-link text-white">Approval Justifikasi</a></li>
            </ul>
        </nav>

        <!-- Main content -->
        <div class="flex-grow-1">
            <!-- Navbar -->
            <nav class="navbar navbar-expand navbar-light bg-light shadow-sm px-4">
                <button class="btn btn-outline-secondary me-3" id="toggleSidebar">☰</button>
                <span class="navbar-brand">Dashboard</span>
                <div class="ms-auto">
                    <span class="me-3">Hi, {{ Auth::user()->name ?? 'Guest' }}</span>
                    <a href="{{ route('logout') }}" 
                       class="btn btn-outline-danger btn-sm"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </nav>

            <!-- Content -->
            <main class="p-4">
                <table id="myTable" class="table table-bordered w-100">
                    <thead>
                        <tr class="filter-row">
                            <th><input type="text" placeholder="Cari Nama" class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Cari Spesifikasi" class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Cari Volume" class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Cari Harga" class="form-control form-control-sm" /></th>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Spesifikasi</th>
                            <th>Volume</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <!-- footer tabel -->
                    </tfoot>
                    <tbody>
                        <tr><td>Printer</td><td>Canon LBP2900</td><td>2</td><td>1500000</td></tr>
                        <tr><td>Laptop</td><td>HP i5</td><td>1</td><td>8000000</td></tr>
                        <tr><td>Monitor</td><td>Samsung 24"</td><td>3</td><td>2000000</td></tr>
                        <!-- Tambah data lain -->
                    </tbody>
                </table>
            </main>
        </div>
    </div>

    <!--bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script>
        $(document).ready(function () {
            var table = $('#myTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['copy', 'excel', 'pdf', 'print']
            });

            // Filter per kolom
            $('#myTable thead tr.filter-row th').each(function (i) {
                var input = $(this).find('input');
                var select = $(this).find('select');
                
                if (input.length > 0) {
                    input.on('keyup change', function () {
                        table.column(i).search(this.value).draw();
                    });
                }

                if (select.length > 0) {
                    select.on('change', function () {
                        table.column(i).search(this.value).draw();
                    });
                }
            });

            // Toggle sidebar
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');

            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('d-none');

                setTimeout(function () {
                    table.columns.adjust().draw(); // pakai instance yang sama
                }, 0);
            });
        });
    </script>

    <!-- copy, excell, pdf, print css dan JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

</body>
</html>


<!--<th>
                                <select class="form-select form-select-sm">
                                    <option value="">All</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>    
                                </select>
                            </th>
    -->
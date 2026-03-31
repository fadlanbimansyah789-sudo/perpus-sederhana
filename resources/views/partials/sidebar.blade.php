@php
    $prefix = Auth::user()->role === 'admin' ? 'admin' : 'petugas';
    $currentPage = request()->segment(2); // Get second segment of URL
@endphp

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-crown"></i> {{ Auth::user()->role === 'admin' ? 'Admin' : 'Petugas' }} Panel</h2>
    </div>
    <div class="sidebar-menu">
        <a href="/dashboard/{{ Auth::user()->role }}" class="menu-item {{ $currentPage === null ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="/{{ $prefix }}/buku" class="menu-item {{ $currentPage === 'buku' ? 'active' : '' }}">
            <i class="fas fa-book"></i>
            <span>Kelola Buku</span>
        </a>
        <a href="/{{ $prefix }}/kategori" class="menu-item {{ $currentPage === 'kategori' ? 'active' : '' }}">
            <i class="fas fa-tags"></i>
            <span>Kelola Kategori</span>
        </a>
        <a href="/{{ $prefix }}/users" class="menu-item {{ $currentPage === 'users' ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Kelola User</span>
        </a>
        @if(Auth::user()->role === 'admin')
        <a href="/{{ $prefix }}/petugas" class="menu-item {{ $currentPage === 'petugas' ? 'active' : '' }}">
            <i class="fas fa-user-tie"></i>
            <span>Kelola Petugas</span>
        </a>
        @endif
        <a href="/{{ $prefix }}/ulasan" class="menu-item {{ $currentPage === 'ulasan' ? 'active' : '' }}">
            <i class="fas fa-star"></i>
            <span>Kelola Ulasan</span>
        </a>
        <a href="/{{ $prefix }}/peminjaman" class="menu-item {{ $currentPage === 'peminjaman' ? 'active' : '' }}">
            <i class="fas fa-arrow-right"></i>
            <span>Peminjaman</span>
        </a>
        <a href="/{{ $prefix }}/pengembalian" class="menu-item {{ $currentPage === 'pengembalian' ? 'active' : '' }}">
            <i class="fas fa-arrow-left"></i>
            <span>Pengembalian</span>
        </a>
        <a href="/{{ $prefix }}/laporan" class="menu-item {{ $currentPage === 'laporan' ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i>
            <span>Laporan</span>
        </a>
    </div>
</div>

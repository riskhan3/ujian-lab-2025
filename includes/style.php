<style>
    :root { --primary: #1a3c5e; --primary-dark: #122840; --accent: #f0a500; --sidebar-w: 220px; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; }
    .topbar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 999; height: 56px;
        background: var(--primary); display: flex; align-items: center; padding: 0 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,.3);
    }
    .topbar .brand { color: #fff; font-weight: 700; font-size: 1.1rem; margin-right: auto; display: flex; align-items: center; gap: 8px; }
    .topbar .brand i { color: var(--accent); font-size: 1.3rem; }
    .topbar .user-info { color: #cdd9e5; font-size: .85rem; }
    .sidebar { position: fixed; top: 56px; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--primary-dark); overflow-y: auto; padding: 12px 0; }
    .sidebar a { display: flex; align-items: center; gap: 10px; color: #b0c4d8; text-decoration: none; padding: 10px 20px; font-size: .9rem; transition: background .2s, color .2s; }
    .sidebar a:hover { background: #1f4f7a; color: #fff; }
    .sidebar a.active { background: var(--accent); color: #fff; font-weight: 600; border-left: 4px solid #fff; }
    .sidebar a i { font-size: 1rem; width: 20px; text-align: center; }
    .sidebar .nav-label { color: #6a8aaa; font-size: .7rem; font-weight: 700; padding: 14px 20px 4px; text-transform: uppercase; letter-spacing: .08em; }
    .main-content { margin-left: var(--sidebar-w); margin-top: 56px; padding: 24px; min-height: calc(100vh - 56px - 42px); }
    .card { border: none; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    .card-header { background: var(--primary); color: #fff; border-radius: 10px 10px 0 0 !important; font-weight: 600; font-size: .95rem; padding: 12px 18px; }
    .btn-primary { background: var(--primary); border-color: var(--primary); }
    .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
    .table thead th { background: #e8eef4; font-size: .85rem; }
    footer { text-align: center; padding: 10px; margin-left: var(--sidebar-w); background: var(--primary); color: #b0c4d8; font-size: .82rem; }
</style>

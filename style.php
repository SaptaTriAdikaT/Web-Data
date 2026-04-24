<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background: #f4f6fb;
  color: #1a1a2e;
  display: flex;
  min-height: 100vh;
}

/* ── Sidebar ── */
.sidebar {
  width: 240px;
  background: #1a1a2e;
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0; left: 0; bottom: 0;
  z-index: 100;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: rgba(255,255,255,0.15) transparent;
}

.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

.sidebar .logo {
  padding: 28px 24px 22px;
  border-bottom: 1px solid rgba(255,255,255,0.07);
}

.sidebar .logo .logo-icon {
  width: 36px; height: 36px;
  background: #3b82f6;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  margin-bottom: 12px;
}

.sidebar .logo span {
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  display: block;
  line-height: 1.3;
}

.sidebar .logo small {
  font-size: 11px;
  color: rgba(255,255,255,0.4);
  margin-top: 2px;
  display: block;
}

.sidebar nav {
  margin-top: 12px;
  flex: 1;
  padding: 0 12px;
}

.sidebar nav .nav-label {
  font-size: 10px;
  font-weight: 600;
  color: rgba(255,255,255,0.3);
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 14px 12px 6px;
}

.sidebar nav a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  color: rgba(255,255,255,0.55);
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  border-radius: 8px;
  margin-bottom: 2px;
  transition: all 0.15s;
}

.sidebar nav a .icon {
  width: 28px; height: 28px;
  display: flex; align-items: center; justify-content: center;
  border-radius: 7px;
  font-size: 14px;
  background: rgba(255,255,255,0.05);
  flex-shrink: 0;
}

.sidebar nav a:hover {
  background: rgba(255,255,255,0.07);
  color: #fff;
}

.sidebar nav a.active {
  background: #3b82f6;
  color: #fff;
}

.sidebar nav a.active .icon {
  background: rgba(255,255,255,0.2);
}

/* ── Sidebar Footer ── */
.sidebar-footer {
  padding: 16px 20px;
  border-top: 1px solid rgba(255,255,255,0.07);
  margin: 0 0 4px;
}

.user-role {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
}

.user-avatar {
  width: 32px; height: 32px;
  border-radius: 50%;
  background: #3b82f6;
  display: flex; align-items: center; justify-content: center;
  font-size: 13px;
  font-weight: 700;
  color: #fff;
  flex-shrink: 0;
}

.user-info-side {
  flex: 1;
  min-width: 0;
}

.role-name {
  font-size: 12.5px;
  font-weight: 600;
  color: rgba(255,255,255,0.85);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  display: block;
}

.role-badge {
  font-size: 10px;
  font-weight: 600;
  padding: 1px 7px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 2px;
}

.badge-admin { background: #fef3c7; color: #92400e; }
.badge-user  { background: #dbeafe; color: #1e40af; }

.logout-link {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  color: rgba(255,255,255,0.4);
  text-decoration: none;
  padding: 7px 10px;
  border-radius: 7px;
  transition: all 0.15s;
}

.logout-link:hover {
  background: rgba(239,68,68,0.15);
  color: #f87171;
}

/* ── Main ── */
.main {
  margin-left: 240px;
  flex: 1;
  padding: 32px 36px;
  min-height: 100vh;
}

/* ── Topbar ── */
.topbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}

.topbar h1 {
  font-size: 20px;
  font-weight: 700;
  color: #1a1a2e;
}

.topbar .user-info {
  font-size: 13px;
  color: #64748b;
  background: #fff;
  padding: 8px 16px;
  border-radius: 20px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.07);
  border: 1px solid #e8ecf4;
}

.topbar .user-info strong { color: #3b82f6; }

/* ── Stats ── */
.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: #fff;
  border-radius: 14px;
  padding: 20px 22px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  border: 1px solid #eef0f6;
  display: flex;
  align-items: center;
  gap: 16px;
  transition: box-shadow 0.2s;
}

.stat-card:hover {
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.stat-card .ico {
  width: 48px; height: 48px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.stat-card .ico.blue   { background: #eff6ff; }
.stat-card .ico.green  { background: #f0fdf4; }
.stat-card .ico.yellow { background: #fefce8; }
.stat-card .ico.red    { background: #fef2f2; }
.stat-card .ico.orange { background: #fff7ed; }
.stat-card .ico.purple { background: #faf5ff; }

.stat-card .info .num {
  font-size: 26px;
  font-weight: 700;
  color: #1a1a2e;
  line-height: 1;
}

.stat-card .info .label {
  font-size: 12px;
  color: #94a3b8;
  margin-top: 4px;
  font-weight: 500;
}

/* ── Section / Card ── */
.section {
  background: #fff;
  border-radius: 14px;
  padding: 22px 24px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  border: 1px solid #eef0f6;
}

.section h3 {
  font-size: 15px;
  font-weight: 700;
  color: #1a1a2e;
  margin-bottom: 16px;
}

/* ── Form Fields ── */
.field { margin-bottom: 4px; }

.field label {
  display: block;
  font-size: 12.5px;
  font-weight: 600;
  color: #475569;
  margin-bottom: 6px;
}

.field input,
.field select,
.field textarea {
  width: 100%;
  padding: 9px 13px;
  border: 1.5px solid #e2e8f0;
  border-radius: 8px;
  font-size: 13.5px;
  color: #1a1a2e;
  background: #f8fafc;
  font-family: inherit;
  transition: border-color 0.2s, background 0.2s;
}

.field input:focus,
.field select:focus,
.field textarea:focus {
  outline: none;
  border-color: #3b82f6;
  background: #fff;
}

/* ── Table ── */
table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}

thead th {
  text-align: left;
  padding: 10px 14px;
  background: #f8fafc;
  color: #64748b;
  font-weight: 600;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  border-bottom: 1px solid #eef0f6;
}

tbody td {
  padding: 12px 14px;
  border-bottom: 1px solid #f1f5f9;
  color: #334155;
  vertical-align: middle;
}

tbody tr:last-child td { border-bottom: none; }
tbody tr:hover td { background: #f8fafc; }

/* ── Badge Status ── */
.badge-status {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11.5px;
  font-weight: 600;
}

.badge-status.aktif     { background: #dcfce7; color: #15803d; }
.badge-status.pindah    { background: #fef9c3; color: #a16207; }
.badge-status.meninggal { background: #fee2e2; color: #b91c1c; }
.badge-status.other     { background: #f1f5f9; color: #64748b; }

/* ── Buttons ── */
.btn-primary {
  padding: 9px 20px;
  background: #3b82f6;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
  font-family: inherit;
}

.btn-primary:hover { background: #2563eb; }

.btn-secondary {
  padding: 9px 20px;
  background: #f1f5f9;
  color: #475569;
  border: none;
  border-radius: 8px;
  font-size: 13.5px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  font-family: inherit;
  transition: background 0.2s;
}

.btn-secondary:hover { background: #e2e8f0; }

.aksi-edit {
  font-size: 12.5px;
  color: #3b82f6;
  text-decoration: none;
  font-weight: 500;
  margin-right: 10px;
}

.aksi-hapus {
  font-size: 12.5px;
  color: #ef4444;
  text-decoration: none;
  font-weight: 500;
}

/* ── Responsive ── */
@media (max-width: 900px) {
  .stats { grid-template-columns: repeat(2, 1fr); }
  .sidebar { display: none; }
  .main { margin-left: 0; padding: 20px; }
}
</style>

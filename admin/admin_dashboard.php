<?php
// admin/dashboard.php
if (session_status() === PHP_SESSION_NONE) session_start();
// Auth check inline (no include path issues)
if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php?err=access'); exit;
}

// Go up one level for db
include '../db.php';
$today = date("Y-m-d");

// ── Stats ─────────────────────────────────────────────────────────
$med = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total,
    SUM(CASE WHEN expiry_date < '$today' THEN 1 ELSE 0 END) as expired,
    SUM(CASE WHEN expiry_date >= '$today' AND expiry_date <= DATE_ADD('$today',INTERVAL 30 DAY) THEN 1 ELSE 0 END) as near30,
    SUM(CASE WHEN expiry_date > DATE_ADD('$today',INTERVAL 30 DAY) THEN 1 ELSE 0 END) as safe,
    SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) as out_stock,
    SUM(CASE WHEN quantity > 0 AND quantity <= 5 THEN 1 ELSE 0 END) as low_stock,
    SUM(quantity) as total_units
    FROM medicines"));

$usr = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total,
    SUM(CASE WHEN role='admin' THEN 1 ELSE 0 END) as admins,
    SUM(CASE WHEN role='user'  THEN 1 ELSE 0 END) as users
    FROM users"));

// ── Monthly expiry ─────────────────────────────────────────────────
$monthly = mysqli_query($conn,"
    SELECT DATE_FORMAT(expiry_date,'%b %Y') as ml, DATE_FORMAT(expiry_date,'%Y-%m') as mk, COUNT(*) as cnt
    FROM medicines WHERE expiry_date>='$today' AND expiry_date<=DATE_ADD('$today',INTERVAL 6 MONTH)
    GROUP BY mk,ml ORDER BY mk");
$ml=[]; $mc=[];
while($r=mysqli_fetch_assoc($monthly)){ $ml[]=$r['ml']; $mc[]=(int)$r['cnt']; }

// ── Soonest expiring ───────────────────────────────────────────────
$soon = mysqli_query($conn,"
    SELECT medicine_name,expiry_date,quantity,company,
           DATEDIFF(expiry_date,'$today') as dl
    FROM medicines WHERE expiry_date>='$today' ORDER BY expiry_date ASC LIMIT 10");

// ── Recent users ───────────────────────────────────────────────────
$recent_users = mysqli_query($conn,"SELECT name,email,role,created_at FROM users ORDER BY id DESC LIMIT 8");

// ── All users for management ───────────────────────────────────────
// Handle role toggle
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['toggle_role'])) {
    $uid  = (int)$_POST['toggle_uid'];
    $role = $_POST['toggle_role'] === 'admin' ? 'user' : 'admin';
    // Prevent self-demotion
    if ($uid !== (int)$_SESSION['user_id']) {
        mysqli_query($conn,"UPDATE users SET role='$role' WHERE id=$uid");
    }
    header('Location: dashboard.php'); exit;
}
// Handle delete user
if (isset($_GET['del_user'])) {
    $uid = (int)$_GET['del_user'];
    if ($uid !== (int)$_SESSION['user_id']) {
        mysqli_query($conn,"DELETE FROM users WHERE id=$uid");
    }
    header('Location: dashboard.php'); exit;
}

$all_users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Medicine Expiry System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Segoe UI',Arial,sans-serif;background:#f0f4f9;color:#1e2d45;}

/* ── Sidebar ── */
.sidebar{
    position:fixed;top:0;left:0;height:100vh;width:240px;
    background:linear-gradient(180deg,#0a1628 0%,#0a58ca 100%);
    display:flex;flex-direction:column;z-index:200;
    transition:transform 0.3s;
}
.sidebar-logo{
    padding:24px 20px 20px;border-bottom:1px solid rgba(255,255,255,0.12);
}
.sidebar-logo h2{color:#fff;font-size:1rem;font-weight:700;margin-bottom:3px;}
.sidebar-logo p{color:rgba(255,255,255,0.6);font-size:0.75rem;}
.sidebar nav{flex:1;padding:16px 0;overflow-y:auto;}
.nav-section{padding:8px 20px 4px;color:rgba(255,255,255,0.45);font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;}
.nav-link{
    display:flex;align-items:center;gap:12px;padding:11px 20px;
    color:rgba(255,255,255,0.8);text-decoration:none;font-size:0.88rem;
    font-weight:500;transition:background 0.15s,color 0.15s;border-left:3px solid transparent;
}
.nav-link:hover,.nav-link.active{
    background:rgba(255,255,255,0.12);color:#fff;
    border-left-color:#fff;
}
.nav-link i{font-size:1rem;width:20px;text-align:center;}
.sidebar-foot{
    padding:16px 20px;border-top:1px solid rgba(255,255,255,0.12);
}
.user-chip{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.user-chip .av{
    width:36px;height:36px;background:rgba(255,255,255,0.2);
    border-radius:50%;display:flex;align-items:center;justify-content:center;
    font-size:1rem;color:#fff;font-weight:700;flex-shrink:0;
}
.user-chip .info small{color:rgba(255,255,255,0.55);font-size:0.72rem;}
.user-chip .info p{color:#fff;font-size:0.85rem;font-weight:600;}
.btn-logout{
    display:flex;align-items:center;gap:8px;width:100%;
    padding:9px 14px;background:rgba(220,53,69,0.2);color:#ff8080;
    border:1px solid rgba(220,53,69,0.3);border-radius:8px;
    text-decoration:none;font-size:0.84rem;font-weight:600;
    transition:background 0.2s;cursor:pointer;
}
.btn-logout:hover{background:rgba(220,53,69,0.4);color:#fff;}

/* ── Main Content ── */
.main{margin-left:240px;padding:24px;min-height:100vh;}
.topbar{
    display:flex;justify-content:space-between;align-items:center;
    margin-bottom:24px;flex-wrap:wrap;gap:12px;
}
.topbar h1{font-size:1.5rem;font-weight:700;color:#0a58ca;}
.topbar p{font-size:0.85rem;color:#6c7a8d;margin-top:2px;}
.date-badge{
    background:#fff;padding:8px 16px;border-radius:20px;
    font-size:0.82rem;font-weight:600;color:#0a58ca;
    box-shadow:0 2px 8px rgba(10,88,202,0.12);
}

/* ── Stat Grid ── */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;margin-bottom:24px;}
.scard{
    background:#fff;border-radius:12px;padding:18px 16px;text-align:center;
    box-shadow:0 3px 12px rgba(0,0,0,0.07);transition:transform 0.15s,box-shadow 0.15s;
    cursor:default;
}
.scard:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,0.1);}
.scard .num{font-size:2.2rem;font-weight:800;line-height:1.1;}
.scard .lbl{font-size:0.75rem;font-weight:600;margin-top:5px;text-transform:uppercase;letter-spacing:0.5px;color:#6c7a8d;}
.scard.total  {border-top:4px solid #0a58ca;}.scard.total .num  {color:#0a58ca;}
.scard.exp    {border-top:4px solid #dc3545;}.scard.exp .num    {color:#dc3545;}
.scard.near   {border-top:4px solid #e6a817;}.scard.near .num   {color:#e6a817;}
.scard.safe   {border-top:4px solid #0b9e6e;}.scard.safe .num   {color:#0b9e6e;}
.scard.oos    {border-top:4px solid #b02a37;}.scard.oos .num    {color:#b02a37;}
.scard.low    {border-top:4px solid #7c3aed;}.scard.low .num    {color:#7c3aed;}
.scard.units  {border-top:4px solid #0891b2;}.scard.units .num  {color:#0891b2;}
.scard.users  {border-top:4px solid #059669;}.scard.users .num  {color:#059669;}

/* ── Quick Actions ── */
.qa-grid{display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;}
.qa-btn{
    display:inline-flex;align-items:center;gap:8px;
    padding:11px 20px;border-radius:9px;font-weight:600;
    font-size:0.87rem;text-decoration:none;
    transition:transform 0.15s,box-shadow 0.15s;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}
.qa-btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.15);}
.qa-btn.blue  {background:#0a58ca;color:#fff;}
.qa-btn.green {background:#0b9e6e;color:#fff;}
.qa-btn.red   {background:#dc3545;color:#fff;}
.qa-btn.orange{background:#e6a817;color:#1a1a1a;}
.qa-btn.purple{background:#7c3aed;color:#fff;}
.qa-btn.grey  {background:#6c757d;color:#fff;}

/* ── Charts ── */
.chart-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;}
@media(max-width:900px){.chart-grid{grid-template-columns:1fr;}}
.card{background:#fff;border-radius:12px;padding:20px;box-shadow:0 3px 12px rgba(0,0,0,0.07);}
.card-title{font-size:0.92rem;font-weight:700;color:#1e2d45;margin-bottom:14px;display:flex;align-items:center;gap:8px;}

/* ── Tables ── */
.tbl-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;}
@media(max-width:900px){.tbl-grid{grid-template-columns:1fr;}}
.dtbl{width:100%;border-collapse:collapse;font-size:0.85rem;}
.dtbl th{background:#1e2d45;color:#fff;padding:9px 12px;text-align:left;font-size:0.8rem;}
.dtbl td{padding:8px 12px;border-bottom:1px solid #edf1f7;vertical-align:middle;}
.dtbl tr:last-child td{border-bottom:none;}
.dtbl tbody tr:hover td{background:#f7f9fd;}

/* ── Users Table ── */
.users-section{margin-bottom:24px;}
.badge{padding:3px 10px;border-radius:20px;font-size:0.76rem;font-weight:700;display:inline-block;}
.badge.admin {background:#dbeafe;color:#0a58ca;}
.badge.user  {background:#f0fdf5;color:#07835c;}
.badge.exp   {background:#fff0f0;color:#b02a37;}
.badge.near  {background:#fffbec;color:#9b6f0a;}
.badge.safe  {background:#f0fdf5;color:#07835c;}
.badge.oos   {background:#fee2e2;color:#b02a37;}
.badge.low   {background:#ede9fe;color:#6d28d9;}

.action-link{
    display:inline-flex;align-items:center;gap:4px;
    padding:4px 10px;border-radius:5px;font-size:0.78rem;font-weight:600;
    text-decoration:none;cursor:pointer;border:none;transition:background 0.15s;
}
.action-link.promote{background:#dbeafe;color:#0a58ca;}
.action-link.demote {background:#fff3cd;color:#9b6f0a;}
.action-link.del    {background:#fee2e2;color:#b02a37;}
.action-link:hover  {filter:brightness(0.9);}

/* ── Print styles ── */
@media print{
    .sidebar,.topbar .qa-grid,.no-print{display:none!important;}
    .main{margin:0;padding:0;}
    body{background:#fff;}
    .scard,.card{box-shadow:none;border:1px solid #ddd;}
}

/* ── Mobile ── */
@media(max-width:768px){
    .sidebar{transform:translateX(-100%);}
    .sidebar.open{transform:translateX(0);}
    .main{margin-left:0;}
    .ham-btn{display:flex!important;}
}
.ham-btn{
    display:none;position:fixed;top:14px;left:14px;z-index:300;
    background:#0a58ca;color:#fff;border:none;border-radius:8px;
    padding:10px 12px;cursor:pointer;font-size:1.1rem;
}
</style>
</head>
<body>

<!-- Mobile hamburger -->
<button class="ham-btn" onclick="document.querySelector('.sidebar').classList.toggle('open')">
    <i class="bi bi-list"></i>
</button>

<!-- ── SIDEBAR ──────────────────────────────────── -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <h2>🏥 New Keshri Medical</h2>
        <p>Admin Control Panel</p>
    </div>
    <nav>
        <div class="nav-section">Main</div>
        <a href="dashboard.php"         class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="../index.php"           class="nav-link"><i class="bi bi-house-fill"></i> Medicine Home</a>

        <div class="nav-section">Medicine</div>
        <a href="../index.php"           class="nav-link"><i class="bi bi-list-ul"></i> Medicine List</a>
        <a href="../alerts.php"          class="nav-link"><i class="bi bi-bell-fill"></i> Expiry Alerts</a>
        <a href="../low_stock.php"       class="nav-link"><i class="bi bi-box-seam"></i> Low Stock</a>

        <div class="nav-section">Reports</div>
        <a href="../print.php"           class="nav-link"><i class="bi bi-printer-fill"></i> Print Report</a>
        <a href="../export.php?filter=all" class="nav-link"><i class="bi bi-download"></i> Export CSV</a>
        <a href="print_dashboard.php"    class="nav-link"><i class="bi bi-file-earmark-pdf"></i> Print Dashboard</a>

        <div class="nav-section">Pages</div>
        <a href="../about.php"           class="nav-link"><i class="bi bi-info-circle"></i> About</a>
        <a href="../medicine.php"        class="nav-link"><i class="bi bi-capsule"></i> Medicines</a>
        <a href="../contact.php"         class="nav-link"><i class="bi bi-telephone"></i> Contact</a>

        <div class="nav-section">Admin</div>
        <a href="#users"                 class="nav-link"><i class="bi bi-people-fill"></i> Manage Users</a>
    </nav>
    <div class="sidebar-foot">
        <div class="user-chip">
            <div class="av"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <div class="info">
                <small>Logged in as</small>
                <p><?= htmlspecialchars($_SESSION['user_name']) ?></p>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>

<!-- ── MAIN ─────────────────────────────────────── -->
<main class="main">

    <!-- Top Bar -->
    <div class="topbar">
        <div>
            <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
        </div>
        <div class="date-badge"><i class="bi bi-calendar3"></i> <?= date('d M Y, l') ?></div>
    </div>

    <!-- Quick Actions -->
    <div class="qa-grid no-print">
        <a href="../index.php"                 class="qa-btn blue">  <i class="bi bi-list-ul"></i>        Medicine List</a>
        <a href="../alerts.php"                class="qa-btn orange"><i class="bi bi-bell-fill"></i>       Alerts</a>
        <a href="../low_stock.php"             class="qa-btn purple"><i class="bi bi-box-seam-fill"></i>  Low Stock</a>
        <a href="print_dashboard.php"          class="qa-btn green"> <i class="bi bi-printer-fill"></i>   Print Dashboard</a>
        <a href="../export.php?filter=all"     class="qa-btn green"> <i class="bi bi-download"></i>       Export CSV</a>
        <a href="../export.php?filter=expired" class="qa-btn red">   <i class="bi bi-file-earmark-x"></i> Export Expired</a>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="scard total"><div class="num"><?=$med['total']?></div>      <div class="lbl">📦 Total Medicines</div></div>
        <div class="scard exp">  <div class="num"><?=$med['expired']?></div>    <div class="lbl">❌ Expired</div></div>
        <div class="scard near"> <div class="num"><?=$med['near30']?></div>     <div class="lbl">⚠ Near Expiry (30d)</div></div>
        <div class="scard safe"> <div class="num"><?=$med['safe']?></div>       <div class="lbl">✅ Safe</div></div>
        <div class="scard oos">  <div class="num"><?=$med['out_stock']?></div>  <div class="lbl">🚫 Out of Stock</div></div>
        <div class="scard low">  <div class="num"><?=$med['low_stock']?></div>  <div class="lbl">📉 Low Stock (≤5)</div></div>
        <div class="scard units"><div class="num"><?=number_format($med['total_units'])?></div><div class="lbl">🔢 Total Units</div></div>
        <div class="scard users"><div class="num"><?=$usr['total']?></div>      <div class="lbl">👥 Total Users</div></div>
    </div>

    <!-- Charts -->
    <div class="chart-grid">
        <div class="card">
            <div class="card-title"><i class="bi bi-pie-chart-fill" style="color:#0a58ca"></i> Stock Status</div>
            <canvas id="pieChart" height="200"></canvas>
        </div>
        <div class="card">
            <div class="card-title"><i class="bi bi-bar-chart-fill" style="color:#0b9e6e"></i> Expiring — Next 6 Months</div>
            <canvas id="barChart" height="200"></canvas>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="tbl-grid">
        <div class="card">
            <div class="card-title"><i class="bi bi-alarm-fill" style="color:#e6a817"></i> Expiring Soonest (Top 10)</div>
            <table class="dtbl">
                <tr><th>Medicine</th><th>Company</th><th>Expiry</th><th>Stock</th><th>Days</th></tr>
                <?php while($r=mysqli_fetch_assoc($soon)):
                    $dl=(int)$r['dl']; $qty=(int)$r['quantity'];
                    $bc=$dl<=30?'near':'safe';
                    $qbc=$qty===0?'oos':($qty<=5?'low':'safe');
                ?>
                <tr>
                    <td><?=htmlspecialchars($r['medicine_name'])?></td>
                    <td style="color:#888;font-size:0.8rem"><?=htmlspecialchars($r['company']??'')?:'—'?></td>
                    <td><?=$r['expiry_date']?></td>
                    <td><span class="badge <?=$qbc?>"><?=$qty?></span></td>
                    <td><span class="badge <?=$bc?>"><?=$dl?>d</span></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="card">
            <div class="card-title"><i class="bi bi-people-fill" style="color:#059669"></i> Recent Users</div>
            <table class="dtbl">
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                <?php while($r=mysqli_fetch_assoc($recent_users)): ?>
                <tr>
                    <td><?=htmlspecialchars($r['name'])?></td>
                    <td style="font-size:0.78rem;color:#888"><?=htmlspecialchars($r['email'])?></td>
                    <td><span class="badge <?=$r['role']?>"><?=ucfirst($r['role'])?></span></td>
                    <td style="font-size:0.78rem;color:#888"><?=date('d M Y',strtotime($r['created_at']))?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- ── USER MANAGEMENT ─────────────────────── -->
    <div class="card users-section" id="users">
        <div class="card-title" style="justify-content:space-between;flex-wrap:wrap;gap:8px;">
            <span><i class="bi bi-people-fill" style="color:#0a58ca"></i> User Management</span>
            <a href="../register.php" class="qa-btn blue" style="padding:7px 14px;font-size:0.8rem;">
                <i class="bi bi-person-plus-fill"></i> Add User
            </a>
        </div>
        <table class="dtbl">
            <tr>
                <th>#</th><th>Name</th><th>Email</th><th>Role</th>
                <th>Joined</th><th>Actions</th>
            </tr>
            <?php
            $i=1;
            while($r=mysqli_fetch_assoc($all_users)):
                $is_me = ($r['id'] == $_SESSION['user_id']);
            ?>
            <tr>
                <td><?=$i++?></td>
                <td style="font-weight:600"><?=htmlspecialchars($r['name'])?>
                    <?php if($is_me): ?><span style="background:#dbeafe;color:#0a58ca;font-size:0.72rem;padding:1px 7px;border-radius:10px;margin-left:4px;">You</span><?php endif; ?>
                </td>
                <td style="color:#888;font-size:0.82rem"><?=htmlspecialchars($r['email'])?></td>
                <td><span class="badge <?=$r['role']?>"><?=ucfirst($r['role'])?></span></td>
                <td style="color:#888;font-size:0.8rem"><?=date('d M Y',strtotime($r['created_at']))?></td>
                <td>
                    <?php if (!$is_me): ?>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="toggle_uid"  value="<?=$r['id']?>">
                        <input type="hidden" name="toggle_role" value="<?=$r['role']?>">
                        <button type="submit" class="action-link <?=$r['role']==='admin'?'demote':'promote'?>"
                                onclick="return confirm('Change role for <?=htmlspecialchars($r['name'])?>?')">
                            <i class="bi bi-arrow-repeat"></i>
                            <?=$r['role']==='admin'?'→ User':'→ Admin'?>
                        </button>
                    </form>
                    &nbsp;
                    <a href="?del_user=<?=$r['id']?>" class="action-link del"
                       onclick="return confirm('Delete user <?=htmlspecialchars($r['name'])?>?')">
                        <i class="bi bi-trash3"></i> Delete
                    </a>
                    <?php else: ?>
                    <span style="color:#aaa;font-size:0.8rem;">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</main>

<script>
// Pie Chart
new Chart(document.getElementById('pieChart'),{
    type:'doughnut',
    data:{
        labels:['❌ Expired','⚠ Near (30d)','✅ Safe','🚫 Out of Stock','📉 Low (≤5)'],
        datasets:[{
            data:[<?=$med['expired']?>,<?=$med['near30']?>,<?=$med['safe']?>,<?=$med['out_stock']?>,<?=$med['low_stock']?>],
            backgroundColor:['#dc3545','#e6a817','#0b9e6e','#b02a37','#7c3aed'],
            borderWidth:3,borderColor:'#fff'
        }]
    },
    options:{ responsive:true, plugins:{ legend:{ position:'bottom', labels:{ font:{size:11}, padding:10 } } } }
});
// Bar Chart
new Chart(document.getElementById('barChart'),{
    type:'bar',
    data:{
        labels:<?=json_encode($ml)?>,
        datasets:[{ label:'Expiring', data:<?=json_encode($mc)?>, backgroundColor:'rgba(10,88,202,0.75)', borderColor:'#0a58ca', borderWidth:1.5, borderRadius:6 }]
    },
    options:{ responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{ stepSize:1 } }, x:{ grid:{ display:false } } } }
});
</script>
</body>
</html>
<?php
// index.php — Role-aware Medicine Expiry Home
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$isAdmin = ($_SESSION['user_role'] === 'admin');

include 'db.php';

/* ── ADD (Admin only) ─────────────────────── */
if ($isAdmin && isset($_POST['save'])) {
    $medicine = mysqli_real_escape_string($conn, trim($_POST['medicine']));
    $expiry   = mysqli_real_escape_string($conn, trim($_POST['expiry']));
    $qty      = (int)($_POST['quantity'] ?? 0);
    $company  = mysqli_real_escape_string($conn, trim($_POST['company'] ?? ''));
    mysqli_query($conn,
        "INSERT INTO medicines (medicine_name, expiry_date, quantity, company)
         VALUES ('$medicine', '$expiry', $qty, '$company')");
}

/* ── DELETE (Admin only) ──────────────────── */
if ($isAdmin && isset($_POST['delete_selected']) && !empty($_POST['delete_ids'])) {
    $ids = implode(",", array_map('intval', $_POST['delete_ids']));
    mysqli_query($conn, "DELETE FROM medicines WHERE id IN ($ids)");
    echo "<script>alert('Deleted successfully'); window.location='index.php';</script>"; exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<title>Home | Medicine Expiry System</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<style>
body.dark-mode{background:#1a1f2e!important;color:#d0d8e8!important;}
body.dark-mode form,body.dark-mode .bottom-action-bar{background:#232b3e!important;color:#d0d8e8!important;}
body.dark-mode table{background:#232b3e!important;}
body.dark-mode th{background:#111827!important;}
body.dark-mode td{border-color:#333d55!important;color:#d0d8e8;}
body.dark-mode .safe{background:#0d2e1f!important;}
body.dark-mode .near{background:#2e2208!important;}
body.dark-mode .expired{background:#2e0d0d!important;}
body.dark-mode .low-stock-row{background:#2e1a00!important;}
body.dark-mode h2{color:#93b4ff!important;}
body.dark-mode input,body.dark-mode select{background:#1a1f2e!important;color:#d0d8e8!important;border-color:#3a4a6a!important;}
body.dark-mode .search-wrap{background:#232b3e!important;}
body.dark-mode .highlight{background:#665500;color:#ffe082;}
body.dark-mode .toolbar a{border-color:#3a4a6a!important;}

.dm-toggle{position:fixed;top:70px;right:14px;z-index:999;background:#1e2d45;color:#fff;border:none;border-radius:50px;padding:7px 14px;font-size:0.82rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;box-shadow:0 3px 12px rgba(0,0,0,0.25);transition:background 0.2s;}
.dm-toggle:hover{background:#0a58ca;}
.toolbar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:10px 0;}
.toolbar a{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:7px;font-size:0.84rem;font-weight:600;text-decoration:none;transition:0.15s;}
.toolbar a.t-orange{background:#fff3cd;color:#9b6f0a;border:1.5px solid #e6a817;}
.toolbar a.t-green{background:#d1fae5;color:#07835c;border:1.5px solid #0b9e6e;}
.toolbar a.t-blue{background:#dbeafe;color:#0a58ca;border:1.5px solid #0a58ca;}
.toolbar a.t-red{background:#fee2e2;color:#b02a37;border:1.5px solid #dc3545;}
.toolbar a.t-purple{background:#ede9fe;color:#6d28d9;border:1.5px solid #7c3aed;}
.toolbar a:hover{filter:brightness(0.92);transform:translateY(-1px);}
.search-wrap{background:#fff;padding:14px 16px;border-radius:8px;margin-bottom:4px;box-shadow:0 0 10px rgba(0,0,0,0.08);display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
#live-search{flex:1;min-width:220px;max-width:360px;padding:10px 14px;border-radius:7px;border:1.5px solid #c8d3e8;font-size:0.92rem;}
.sort-select{padding:10px 14px;border-radius:7px;border:1.5px solid #c8d3e8;font-size:0.88rem;background:#f7f9fd;cursor:pointer;}
#result-count{color:#888;font-size:0.85rem;}
.stock-badge-zero{background:#fee2e2;color:#b02a37;padding:3px 10px;border-radius:20px;font-size:0.8rem;font-weight:700;}
.stock-badge-low{background:#fff3cd;color:#9b6f0a;padding:3px 10px;border-radius:20px;font-size:0.8rem;font-weight:700;}
.stock-badge-ok{background:#d1fae5;color:#07835c;padding:3px 10px;border-radius:20px;font-size:0.8rem;font-weight:700;}
.low-stock-row{border-left:4px solid #e6a817!important;}
.highlight{background:#fff176;border-radius:3px;padding:0 2px;}
#no-results{display:none;text-align:center;color:#888;padding:24px;font-style:italic;}

/* User read-only banner */
.user-banner{
    background:#dbeafe;border:1px solid #93c5fd;color:#0a58ca;
    padding:10px 16px;border-radius:8px;margin-bottom:12px;
    font-size:0.88rem;font-weight:600;display:flex;align-items:center;gap:8px;
}
#q-input{width:90px;padding:10px;border-radius:6px;border:1.5px solid #c8d3e8;font-size:0.9rem;}
#c-input{width:190px;padding:10px;border-radius:6px;border:1.5px solid #c8d3e8;font-size:0.9rem;}
</style>
</head>
<body>

<button class="dm-toggle" onclick="toggleDark()" id="dm-btn">
    <i class="bi bi-moon-fill"></i> Dark
</button>

<!-- Carousel -->
<div class="container-fluid px-lg-4 mt-5" style="margin-top:1%;margin-bottom:0;height:500px;">
    <div class="swiper swiper-container">
        <div class="swiper-wrapper">
            <?php foreach(['11.jpg','12.png','13.png','14.png','15.png','16.jpg','17.jpg','18.jpg'] as $s): ?>
            <div class="swiper-slide"><img src="images/carousel/<?=$s?>" class="w-100 d-block"></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script>new Swiper(".swiper-container",{spaceBetween:30,effect:"fade",loop:true,autoplay:{delay:3500,disableOnInteraction:false}});</script>

<div class="tracker-header">
    <h2><i class="bi bi-calendar-check"></i> MEDICINE EXPIRY TRACKER SYSTEM</h2>
</div>
<hr>

<?php if (!$isAdmin): ?>
<div class="user-banner">
    <i class="bi bi-eye-fill"></i>
    You are logged in as <b>User</b> — View only mode. Contact admin to make changes.
</div>
<?php endif; ?>

<!-- Toolbar — Admin only sees full toolbar -->
<?php if ($isAdmin): ?>
<div class="toolbar">
    <a href="admin/dashboard.php" class="t-blue">  <i class="bi bi-speedometer2"></i>   Dashboard</a>
    <a href="alerts.php"          class="t-orange"><i class="bi bi-bell-fill"></i>       Alerts</a>
    <a href="export.php?filter=all" class="t-green"><i class="bi bi-download"></i>       Export CSV</a>
    <a href="print.php"           class="t-blue">  <i class="bi bi-printer-fill"></i>    Print</a>
    <a href="export.php?filter=expired" class="t-red"><i class="bi bi-file-earmark-x"></i> Expired CSV</a>
    <a href="low_stock.php"       class="t-purple"><i class="bi bi-box-seam"></i>        Low Stock</a>
</div>
<hr>

<!-- CSV Upload — Admin only -->
<h2><i class="bi bi-cloud-upload"></i> UPLOAD MEDICINE CSV</h2>
<form action="upload_csv.php" method="POST" enctype="multipart/form-data">
    <b>Upload CSV:</b>
    <input type="file" name="csv_file" accept=".csv" required>
    <button class="btn1" type="submit" name="upload">Add CSV <i class="bi bi-filetype-csv"></i></button>
</form>
<hr>

<!-- Add Medicine — Admin only -->
<h2><i class="bi bi-capsule"></i> ADD MEDICINE</h2>
<form method="POST">
    <b>Medicine Name:</b>
    <input type="text" id="m-input" name="medicine" placeholder="Enter medicine name" required>
    <b>Expiry Date:</b>
    <input type="date" id="e-input" name="expiry" required>
    <b>Qty (pcs):</b>
    <input type="number" id="q-input" name="quantity" placeholder="0" min="0" value="">
    <b>Company:</b>
    <input type="text" id="c-input" name="company" placeholder="Manufacturer (optional)">
    <button class="btn" type="submit" name="save" style="width:100px;">
        <i class="bi bi-plus-circle"></i> Add
    </button>
</form>
<hr>
<?php endif; ?>

<!-- Search + Sort (everyone) -->
<div class="search-wrap">
    <i class="bi bi-search" style="color:#0a58ca;font-size:1.1rem;"></i>
    <input type="text" id="live-search" placeholder="🔍 Search medicine name…" autocomplete="off">
    <select class="sort-select" id="sort-select" onchange="applySort()">
        <option value="default">Sort: Default</option>
        <option value="expiry_asc">Expiry ↑ Soonest</option>
        <option value="expiry_desc">Expiry ↓ Latest</option>
        <option value="name_asc">Name A→Z</option>
        <option value="name_desc">Name Z→A</option>
        <option value="qty_asc">Stock ↑ Low first</option>
        <option value="qty_desc">Stock ↓ High first</option>
    </select>
    <span id="result-count"></span>
</div>

<!-- Table -->
<form method="POST" onsubmit="return confirm('Delete selected medicines?');">
<h2 style="margin-top:14px;"><i class="bi bi-list-ul"></i> MEDICINE LIST</h2>
<table border="1" id="med-table">
    <thead>
        <tr><th colspan="<?=$isAdmin?8:6?>">📋 Medicine List</th></tr>
        <tr>
            <th>Medicine Name</th>
            <th>Company</th>
            <th>Expiry Date <i class="bi bi-calendar2-check"></i></th>
            <th>Stock <i class="bi bi-box-seam"></i></th>
            <th>Status <i class="bi bi-radioactive"></i></th>
            <?php if ($isAdmin): ?>
            <th>Action <i class="bi bi-check-square"></i></th>
            <th>Select</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody id="table-body">
<?php
$today    = date("Y-m-d");
$sort_map = ['expiry_asc'=>'expiry_date ASC','expiry_desc'=>'expiry_date DESC','name_asc'=>'medicine_name ASC','name_desc'=>'medicine_name DESC','qty_asc'=>'quantity ASC','qty_desc'=>'quantity DESC','default'=>'id DESC'];
$sort_key = $_GET['sort']  ?? 'default';
$order_by = $sort_map[$sort_key] ?? 'id DESC';
$limit    = 20;
$page     = max(1,(int)($_GET['page']??1));
$start    = ($page-1)*$limit;
$total    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM medicines"))['t'];
$total_pg = ceil($total/$limit);

$result = mysqli_query($conn,"SELECT * FROM medicines ORDER BY $order_by LIMIT $start,$limit");
while($row=mysqli_fetch_assoc($result)):
    $expiry  = $row['expiry_date'];
    $qty     = (int)($row['quantity']??0);
    $company = htmlspecialchars($row['company']??'');
    $dl      = ($expiry&&$expiry!=='0000-00-00')?(strtotime($expiry)-strtotime($today))/86400:-9999;
    if($dl<0){$status='❌ Expired';$class='expired';}
    elseif($dl<=30){$status='⚠ Near Expiry';$class='near';}
    else{$status='✅ Safe';$class='safe';}
    $sbadge   = $qty===0?'stock-badge-zero':($qty<=5?'stock-badge-low':'stock-badge-ok');
    $row_xtra = $qty<=5?' low-stock-row':'';
?>
    <tr class="<?=$class.$row_xtra?>" data-name="<?=strtolower(htmlspecialchars($row['medicine_name']))?>">
        <td class="med-name"><?=htmlspecialchars($row['medicine_name'])?></td>
        <td><?=$company?:'—'?></td>
        <td><?=$expiry?:'—'?></td>
        <td><span class="<?=$sbadge?>"><?=$qty?> pcs</span></td>
        <td><?=$status?></td>
        <?php if ($isAdmin): ?>
        <td>
            <a href="update.php?id=<?=$row['id']?>">Update <i class="bi bi-pencil"></i></a>
            &nbsp;
            <a href="delete.php?id=<?=$row['id']?>" onclick="return confirm('Delete?')">Delete <i class="bi bi-trash3"></i></a>
        </td>
        <td><input type="checkbox" name="delete_ids[]" value="<?=$row['id']?>"></td>
        <?php endif; ?>
    </tr>
<?php endwhile; ?>
    </tbody>
</table>
<p id="no-results">No medicines found matching your search.</p>

<div class="bottom-action-bar">
    <div class="pagination">
        <?php if($page>1): ?><a href="?page=<?=$page-1?>&sort=<?=$sort_key?>" class="page-btn">« Prev</a><?php endif; ?>
        <?php for($i=1;$i<=$total_pg;$i++): ?><a href="?page=<?=$i?>&sort=<?=$sort_key?>" class="page-btn <?=($page==$i)?'active':''?>"><?=$i?></a><?php endfor; ?>
        <?php if($page<$total_pg): ?><a href="?page=<?=$page+1?>&sort=<?=$sort_key?>" class="page-btn">Next »</a><?php endif; ?>
    </div>
    <?php if ($isAdmin): ?>
    <div class="action-buttons">
        <button type="submit" name="delete_selected" class="btn-delete"><i class="bi bi-trash-fill"></i> Delete Selected</button>
        <button type="button" class="btn-cancel" onclick="cancelSelection()"><i class="bi bi-x-circle-fill"></i> Cancel</button>
    </div>
    <?php endif; ?>
</div>
</form>
<hr>
<?php include 'footer.php'; ?>

<script>
function toggleDark(){
    document.body.classList.toggle('dark-mode');
    const on=document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode',on?'1':'0');
    document.getElementById('dm-btn').innerHTML=on?'<i class="bi bi-sun-fill"></i> Light':'<i class="bi bi-moon-fill"></i> Dark';
}
if(localStorage.getItem('darkMode')==='1'){document.body.classList.add('dark-mode');document.getElementById('dm-btn').innerHTML='<i class="bi bi-sun-fill"></i> Light';}
const SI=document.getElementById('live-search'),TB=document.getElementById('table-body'),NR=document.getElementById('no-results'),CS=document.getElementById('result-count');
SI.addEventListener('input',function(){
    const q=this.value.trim().toLowerCase();
    let v=0;
    TB.querySelectorAll('tr').forEach(r=>{
        const n=r.getAttribute('data-name')||'';
        if(!q||n.includes(q)){
            r.style.display='';
            const c=r.querySelector('.med-name');
            if(c&&q){const t=c.textContent;c.innerHTML=t.replace(new RegExp('('+q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')+')','gi'),'<span class="highlight">$1</span>');}
            else if(c){c.innerHTML=c.textContent;}
            v++;
        } else r.style.display='none';
    });
    NR.style.display=v===0?'block':'none';
    CS.textContent=q?`${v} result(s)`:'';
});
function applySort(){const v=document.getElementById('sort-select').value;const u=new URL(window.location.href);u.searchParams.set('sort',v);u.searchParams.set('page','1');window.location.href=u.toString();}
document.getElementById('sort-select').value=new URLSearchParams(window.location.search).get('sort')||'default';
function cancelSelection(){document.getElementsByName('delete_ids[]').forEach(c=>c.checked=false);}
</script>
</body>
</html>
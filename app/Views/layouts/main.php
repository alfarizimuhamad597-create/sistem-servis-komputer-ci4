<?php
/**
 * app/Views/layouts/main.php — Al Service (CodeIgniter 4 + Bootstrap 5.3)
 * Opsional dari view anak: $title (judul), section 'head', section 'scripts'.
 * Kelas bantu: .stat-card, .card-hover, .panel-title, .empty-state, .skeleton
 */
$segs  = array_values(array_filter(explode('/', trim(uri_string(), '/'))));
$seg1  = $segs[0] ?? '';
$seg2  = $segs[1] ?? '';
$menu  = [
    'Utama' => [['', base_url('/'), 'Beranda', 'bi-grid-1x2']],
    'Master Data' => [
        ['pengguna',    base_url('pengguna'),    'Pengguna',    'bi-people'],
        ['teknisi',     base_url('teknisi'),     'Teknisi',     'bi-person-gear'],
        ['suku-cadang', base_url('suku-cadang'), 'Suku Cadang', 'bi-box-seam'],
        ['pelanggan',   base_url('pelanggan'),   'Pelanggan',   'bi-person-vcard'],
        ['perangkat',   base_url('perangkat'),   'Perangkat',   'bi-pc-display'],
    ],
];
$isHome = in_array($seg1, ['', 'dashboard', 'home'], true);
$label = 'Beranda'; $group = null; $palette = [];
foreach ($menu as $g => $items) foreach ($items as [$slug, $href, $text, $icon]) {
    $palette[] = ['label' => $text, 'group' => $g, 'href' => $href, 'icon' => $icon];
    if ($slug === '' ? $isHome : $slug === $seg1) { $label = $text; $group = $g === 'Master Data' ? $g : null; }
}
if (! empty($title)) $label = $title;
$acts = ['create'=>'Tambah','new'=>'Tambah','tambah'=>'Tambah','edit'=>'Ubah','ubah'=>'Ubah','show'=>'Detail','detail'=>'Detail','view'=>'Detail'];
$act  = $acts[strtolower($seg2)] ?? null;

$uName = session()->get('nama') ?? session()->get('username') ?? 'Administrator';
$uRole = session()->get('role') ?? 'Admin';
$uInit = mb_strtoupper(mb_substr((string) $uName, 0, 1));

$flash = [];
foreach (['success', 'error', 'warning', 'info'] as $t) {
    $m = session()->getFlashdata($t);
    if (! empty($m)) $flash[] = ['type' => $t, 'message' => is_array($m) ? implode(' ', $m) : (string) $m];
}
$J = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
?>
<!DOCTYPE html>
<html lang="id" class="preload">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($label) ?> | Al Service</title>
<meta name="theme-color" content="#070D14">
<script>try{if(innerWidth>=992&&localStorage.getItem('as.sb')==='1')document.documentElement.classList.add('sb-collapsed')}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{
  --ink:#070D14;--ink2:#0E1824;--bg:#F5F7FA;--surf:#fff;--line:#E3E8EF;--line2:#CBD5E1;
  --tx:#0B1320;--tx2:#334155;--mut:#64748B;
  --ac:#0F766E;--ac-h:#115E59;--ac-d:#134E4A;--ac-50:#F0FDFA;--glow:#2DD4BF;
  --ok:#16A34A;--warn:#D97706;--err:#DC2626;
  --ease:cubic-bezier(.4,0,.2,1);--sb:264px;--tb:64px;
  --bs-body-font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;
  --bs-body-font-size:.9375rem;--bs-body-color:var(--tx);--bs-body-bg:var(--bg);--bs-border-color:var(--line);
  --bs-primary:#0F766E;--bs-primary-rgb:15,118,110;--bs-link-color:#0F766E;--bs-link-color-rgb:15,118,110;
  --bs-link-hover-color:#115E59;--bs-link-hover-color-rgb:17,94,89;--bs-border-radius:10px;
}
@media(min-width:992px){html.sb-collapsed{--sb:76px}}
html.preload *{transition:none!important}
body{-webkit-font-smoothing:antialiased;letter-spacing:-.003em}
h1,h2,h3,h4,h5,h6{font-weight:700;letter-spacing:-.022em}
::selection{background:rgba(45,212,191,.28)}
:focus-visible{outline:2px solid var(--ac);outline-offset:2px}
*{scrollbar-width:thin;scrollbar-color:var(--line2) transparent}

/* ---------- Sidebar ---------- */
.sidebar{position:fixed;inset:0 auto 0 0;width:var(--sb);z-index:1040;display:flex;flex-direction:column;
  background:radial-gradient(130% 55% at 0% 0%,rgba(45,212,191,.17),transparent 60%),
    linear-gradient(rgba(255,255,255,.028) 1px,transparent 1px) 0 0/100% 28px,
    linear-gradient(90deg,rgba(255,255,255,.028) 1px,transparent 1px) 0 0/28px 100%,var(--ink);
  border-right:1px solid rgba(255,255,255,.07);transition:width .28s var(--ease),transform .28s var(--ease)}
.sb-brand{display:flex;align-items:center;gap:.75rem;height:var(--tb);padding:0 1.1rem;flex-shrink:0;overflow:hidden;white-space:nowrap;
  color:#fff;text-decoration:none;border-bottom:1px solid rgba(255,255,255,.07)}
.sb-brand:hover{color:#fff}
.sb-mark{width:36px;height:36px;flex-shrink:0;display:grid;place-items:center;border-radius:11px;
  background:linear-gradient(145deg,#2DD4BF,#0F766E);box-shadow:0 0 0 1px rgba(255,255,255,.22) inset,0 6px 20px -4px rgba(45,212,191,.55);
  transition:transform .3s var(--ease)}
.sb-brand:hover .sb-mark{transform:rotate(-8deg) scale(1.06)}
.sb-name{font-weight:800;font-size:1.08rem;letter-spacing:-.025em;line-height:1.05}
.sb-name small{display:block;margin-top:3px;font-size:.66rem;font-weight:500;letter-spacing:.02em;color:#6B8795}
.sb-nav{position:relative;flex:1;overflow:hidden auto;padding:1.1rem 12px}
.sb-pill{position:absolute;left:12px;right:12px;top:0;height:0;border-radius:11px;background:rgba(255,255,255,.065);
  opacity:0;pointer-events:none;transition:transform .28s var(--ease),height .28s var(--ease),opacity .2s}
.sb-group+.sb-group{margin-top:1.5rem}
.sb-gl{padding:0 .85rem .5rem;font-size:.72rem;font-weight:600;color:#59707D;white-space:nowrap}
.sb-link{position:relative;z-index:1;display:flex;align-items:center;gap:.8rem;padding:.65rem .85rem;margin-bottom:3px;border-radius:11px;
  color:#8DA2AE;font-weight:500;font-size:.9rem;text-decoration:none;white-space:nowrap;transition:color .18s}
.sb-link i{font-size:1.12rem;width:1.25rem;text-align:center;flex-shrink:0;transition:color .18s,filter .18s}
.sb-link:hover{color:#E6F1F4}
.sb-link.active{color:#fff;font-weight:600;background:linear-gradient(90deg,rgba(45,212,191,.2),rgba(45,212,191,.03));
  box-shadow:0 0 0 1px rgba(45,212,191,.22) inset}
.sb-link.active i{color:var(--glow);filter:drop-shadow(0 0 6px rgba(45,212,191,.7))}
.sb-link.active::before{content:'';position:absolute;left:-12px;top:10px;bottom:10px;width:3px;border-radius:0 4px 4px 0;
  background:var(--glow);box-shadow:0 0 12px var(--glow);animation:bar .4s var(--ease) both}
@keyframes bar{from{transform:scaleY(0)}}
.sb-foot{padding:.75rem 12px;border-top:1px solid rgba(255,255,255,.07)}
.sb-col{width:100%;display:flex;align-items:center;gap:.8rem;padding:.55rem .85rem;border:0;border-radius:10px;background:transparent;
  color:#59707D;font:500 .85rem/1.2 var(--bs-body-font-family);white-space:nowrap;transition:background .18s,color .18s}
.sb-col:hover{background:rgba(255,255,255,.06);color:#E6F1F4}
.sb-col i{font-size:1.05rem;width:1.25rem;text-align:center;transition:transform .28s var(--ease)}
.sb-ov{position:fixed;inset:0;z-index:1030;background:rgba(2,6,23,.55);backdrop-filter:blur(2px);opacity:0;visibility:hidden;transition:.25s}
@media(min-width:992px){
  html.sb-collapsed :is(.sb-name,.sb-label,.sb-col span){display:none}
  html.sb-collapsed .sb-brand{padding:0;justify-content:center}
  html.sb-collapsed .sb-gl{height:1px;padding:0;margin:0 .85rem .75rem;background:rgba(255,255,255,.09);font-size:0}
  html.sb-collapsed :is(.sb-link,.sb-col){justify-content:center;padding-left:0;padding-right:0}
  html.sb-collapsed .sb-col i{transform:rotate(180deg)}
  html.sb-collapsed .sb-link:hover::after{content:attr(data-label);position:absolute;left:calc(100% + 14px);top:50%;transform:translateY(-50%);
    padding:.3rem .65rem;border-radius:8px;background:var(--ink2);border:1px solid rgba(255,255,255,.1);color:#E6F1F4;font-size:.78rem;white-space:nowrap;pointer-events:none}
}
@media(max-width:991.98px){
  .sidebar{width:272px;transform:translateX(-100%)}
  html.sb-open .sidebar{transform:none}html.sb-open .sb-ov{opacity:1;visibility:visible}
  .sb-col{display:none}.app{margin-left:0!important}
}

/* ---------- App + topbar ---------- */
.app{margin-left:var(--sb);min-height:100vh;transition:margin-left .28s var(--ease);
  background:radial-gradient(60% 280px at 15% 0%,rgba(45,212,191,.09),transparent 70%),
    radial-gradient(rgba(100,116,139,.16) 1px,transparent 1px) 0 0/22px 22px,var(--bg)}
.topbar{position:sticky;top:0;z-index:1020;height:var(--tb);display:flex;align-items:center;gap:1rem;padding:0 clamp(16px,3vw,36px);
  background:rgba(245,247,250,.7);backdrop-filter:blur(16px) saturate(1.5);-webkit-backdrop-filter:blur(16px) saturate(1.5);
  border-bottom:1px solid rgba(226,232,240,.9)}
.tb-burger{display:none;width:38px;height:38px;flex-shrink:0;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:10px;
  background:var(--surf);color:var(--tx2);font-size:1.15rem}
@media(max-width:991.98px){.tb-burger{display:inline-flex}}
.crumbs{display:flex;align-items:center;gap:.5rem;min-width:0;font-size:.875rem;color:var(--mut);white-space:nowrap}
.crumbs a{color:var(--mut);text-decoration:none}.crumbs a:hover{color:var(--tx)}
.crumbs i{font-size:.62rem;opacity:.6}.crumbs strong{color:var(--tx);font-weight:700;font-size:.95rem}
@media(max-width:575.98px){.crumb-trail{display:none!important}}
.tb-r{margin-left:auto;display:flex;align-items:center;gap:.7rem}
.clock{display:flex;align-items:center;gap:.5rem;height:38px;padding:0 .85rem;border-radius:10px;border:1px solid var(--line);
  background:rgba(255,255,255,.7);font-size:.8rem;font-weight:600;color:var(--tx2);font-variant-numeric:tabular-nums}
.clock i{color:var(--ac)}.clock em{font-style:normal;color:var(--mut);font-weight:500}
@media(max-width:1199.98px){.clock em{display:none}}@media(max-width:767.98px){.clock{display:none}}
.cmd{display:flex;align-items:center;gap:.6rem;width:240px;height:38px;padding:0 .5rem 0 .8rem;border:1px solid var(--line);border-radius:10px;
  background:rgba(255,255,255,.85);color:var(--mut);font:inherit;font-size:.85rem;text-align:left;transition:.15s}
.cmd:hover{border-color:var(--ac);box-shadow:0 0 0 4px rgba(15,118,110,.1);background:#fff}.cmd span{flex:1}
kbd.k{padding:.15rem .45rem;border:1px solid var(--line);border-bottom-width:2px;border-radius:6px;background:var(--bg);color:var(--mut);font:600 .7rem/1.2 var(--bs-body-font-family)}
@media(max-width:767.98px){.cmd{width:38px;padding:0;justify-content:center}.cmd span,.cmd kbd{display:none}}
.ub{display:flex;align-items:center;gap:.6rem;padding:.25rem .8rem .25rem .25rem;border:1px solid var(--line);border-radius:999px;background:rgba(255,255,255,.85)}
.ua{position:relative;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:.8rem;font-weight:700;
  background:linear-gradient(145deg,#12303A,var(--ink))}
.ua::after{content:'';position:absolute;right:-1px;bottom:-1px;width:9px;height:9px;border-radius:50%;background:var(--glow);border:2px solid #fff}
.um{line-height:1.15}.um b{display:block;font-size:.8rem}.um small{font-size:.7rem;color:var(--mut)}
@media(max-width:575.98px){.um{display:none}.ub{padding:.25rem}}
.page{padding:28px clamp(16px,3vw,36px) 56px;max-width:1440px;margin:0 auto;animation:pin .34s var(--ease) both}
@keyframes pin{from{opacity:0;transform:translateY(5px)}}
#np{position:fixed;top:0;left:0;height:2px;width:0;z-index:2000;opacity:0;pointer-events:none;background:linear-gradient(90deg,var(--ac),var(--glow));box-shadow:0 0 10px var(--glow)}

/* ---------- Komponen Bootstrap ---------- */
.card{--bs-card-border-color:var(--line);--bs-card-border-radius:16px;--bs-card-inner-border-radius:15px;--bs-card-cap-bg:transparent;
  box-shadow:0 1px 0 #fff inset,0 1px 2px rgba(11,19,32,.04),0 12px 28px -16px rgba(11,19,32,.12)}
.card-header{padding:1rem 1.3rem;font-weight:700;border-bottom:1px solid var(--line)}
.card-body{padding:1.3rem}.card-footer{border-top:1px solid var(--line);padding:.85rem 1.3rem}
.card-hover,.stat-card{transition:transform .2s var(--ease),box-shadow .2s var(--ease),border-color .2s}
.card-hover:hover,.stat-card:hover{transform:translateY(-3px);border-color:#99E0D6;box-shadow:0 1px 0 #fff inset,0 18px 36px -18px rgba(15,118,110,.35)}
.stat-card{position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;inset:0 0 auto;height:3px;background:linear-gradient(90deg,var(--ac),var(--glow))}
.panel-title{font-size:1rem;font-weight:700;margin:0}
.empty-state{padding:3rem 1rem;text-align:center;color:var(--mut)}.empty-state i{display:block;font-size:2rem;margin-bottom:.6rem;color:var(--line2)}
.btn{--bs-btn-border-radius:10px;--bs-btn-font-weight:600;--bs-btn-font-size:.875rem;--bs-btn-padding-x:1.05rem;--bs-btn-padding-y:.55rem;
  transition:background-color .15s,border-color .15s,color .15s,box-shadow .2s,transform .12s}
.btn-sm{--bs-btn-padding-x:.75rem;--bs-btn-padding-y:.38rem;--bs-btn-font-size:.8rem;--bs-btn-border-radius:8px}
.btn:hover{transform:translateY(-1px)}.btn:active{transform:scale(.97)}
.btn:focus-visible{box-shadow:0 0 0 4px rgba(15,118,110,.25);outline:0}
.btn-primary{--bs-btn-color:#fff;--bs-btn-hover-color:#fff;--bs-btn-active-color:#fff;--bs-btn-border-color:#0B5F58;--bs-btn-hover-border-color:#0A4F49;
  --bs-btn-active-border-color:#0A4F49;--bs-btn-bg:#0F766E;--bs-btn-hover-bg:#115E59;--bs-btn-active-bg:#134E4A;--bs-btn-focus-shadow-rgb:15,118,110;
  background-image:linear-gradient(180deg,rgba(255,255,255,.16),transparent);box-shadow:0 1px 0 rgba(255,255,255,.2) inset}
.btn-primary:hover{box-shadow:0 1px 0 rgba(255,255,255,.2) inset,0 8px 20px -6px rgba(15,118,110,.7)}
.btn-outline-primary{--bs-btn-color:#0F766E;--bs-btn-border-color:#99E0D6;--bs-btn-hover-bg:var(--ac-50);--bs-btn-hover-color:#115E59;
  --bs-btn-hover-border-color:#5EEAD4;--bs-btn-active-bg:#CCFBF1;--bs-btn-active-color:#134E4A;--bs-btn-active-border-color:#5EEAD4}
.btn-light,.btn-secondary,.btn-outline-secondary{--bs-btn-bg:#fff;--bs-btn-color:var(--tx2);--bs-btn-border-color:var(--line2);--bs-btn-hover-bg:var(--bg);
  --bs-btn-hover-color:var(--tx);--bs-btn-hover-border-color:#94A3B8;--bs-btn-active-bg:#EEF2F6;--bs-btn-active-color:var(--tx);--bs-btn-active-border-color:#94A3B8}
.btn.ld{pointer-events:none;opacity:.8}
.sp{display:inline-block;width:.95em;height:.95em;margin-right:.5em;vertical-align:-.12em;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;animation:rot .6s linear infinite}
@keyframes rot{to{transform:rotate(360deg)}}
.form-label{font-size:.8125rem;font-weight:600;color:var(--tx2);margin-bottom:.4rem}
.form-control,.form-select{border-color:var(--line2);border-radius:10px;padding:.62rem .9rem;font-size:.9rem;transition:border-color .15s,box-shadow .15s}
.form-control::placeholder{color:#94A3B8}
.form-control:hover:not(:focus):not(:disabled),.form-select:hover:not(:focus):not(:disabled){border-color:#94A3B8}
.form-control:focus,.form-select:focus{border-color:var(--ac);box-shadow:0 0 0 4px rgba(15,118,110,.15)}
.form-control:disabled,.form-select:disabled{background:#F1F5F9}
.form-control-sm,.form-select-sm{border-radius:8px;padding:.4rem .7rem;font-size:.82rem}
.form-check-input:checked{background-color:var(--ac);border-color:var(--ac)}.form-check-input:focus{box-shadow:0 0 0 4px rgba(15,118,110,.15);border-color:var(--ac)}
.input-group-text{background:var(--bg);border-color:var(--line2);color:var(--mut)}
.table{--bs-table-bg:transparent;--bs-table-color:var(--tx);--bs-table-border-color:var(--line);--bs-table-striped-bg:transparent;--bs-table-hover-bg:transparent;margin-bottom:0}
.table>:not(caption)>*>*{padding:1.05rem 1.2rem;border:0;border-bottom:1px solid var(--line);box-shadow:none;vertical-align:middle;background:transparent}
.table>thead>tr>th{padding-top:.8rem;padding-bottom:.8rem;background:#F8FAFC;color:var(--mut);font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;white-space:nowrap}
.table>tbody>tr>*{transition:background-color .15s,box-shadow .15s}
.table>tbody>tr:hover>*{background:#F6FBFA}
.table>tbody>tr:hover>:first-child{box-shadow:inset 3px 0 0 var(--ac)}
.table>tbody>tr:last-child>*{border-bottom:0}
.badge{font-weight:600;font-size:.72rem;padding:.4em .8em;border-radius:999px;letter-spacing:0}
.alert{border-radius:12px;font-size:.9rem;padding:.85rem 1.1rem}
.dropdown-menu{border:1px solid var(--line);border-radius:12px;padding:.4rem;box-shadow:0 16px 36px -14px rgba(11,19,32,.25)}
.dropdown-item{border-radius:8px;font-size:.875rem;padding:.5rem .75rem}
.modal-content{border:1px solid var(--line);border-radius:18px;box-shadow:0 28px 70px -20px rgba(7,13,20,.45)}
.modal-header{border-bottom:1px solid var(--line);padding:1.1rem 1.4rem}.modal-footer{border-top:1px solid var(--line)}
.modal-backdrop.show{opacity:.5;backdrop-filter:blur(3px);background:var(--ink)}
.pagination{gap:4px;margin:0}.page-link{border:1px solid var(--line);border-radius:8px!important;color:var(--tx2);font-size:.85rem;font-weight:500;padding:.4rem .75rem;transition:.15s}
.page-link:hover{background:var(--ac-50);border-color:#99E0D6;color:var(--ac-h)}.page-link:focus{box-shadow:0 0 0 4px rgba(15,118,110,.15)}
.page-item.active .page-link{background:var(--ac);border-color:var(--ac);color:#fff}.page-item.disabled .page-link{background:transparent;color:#94A3B8}
.skeleton{display:block;min-height:1em;border-radius:8px;background:linear-gradient(90deg,#ECF0F4 25%,#F7F9FB 37%,#ECF0F4 63%) 0 0/400% 100%;animation:sh 1.4s ease infinite}
@keyframes sh{to{background-position:-100% 0}}

/* ---------- Toast (gelap) ---------- */
#ts{position:fixed;top:calc(var(--tb) + 12px);right:20px;z-index:1100;display:flex;flex-direction:column;gap:.6rem;width:min(380px,calc(100vw - 32px));pointer-events:none}
.tt{--c:var(--glow);position:relative;overflow:hidden;pointer-events:auto;display:flex;align-items:flex-start;gap:.8rem;padding:.9rem 1rem;color:#E6F1F4;
  background:linear-gradient(180deg,rgba(255,255,255,.05),transparent),var(--ink2);border:1px solid rgba(255,255,255,.09);border-radius:14px;
  box-shadow:0 18px 40px -14px rgba(7,13,20,.6),0 0 0 1px color-mix(in srgb,var(--c) 18%,transparent);animation:tin .4s var(--ease) both}
.tt.error{--c:#F87171}.tt.warning{--c:#FBBF24}.tt.info{--c:#60A5FA}.tt.out{animation:tout .26s var(--ease) forwards}
.tt>i{color:var(--c);font-size:1.2rem;line-height:1.3;filter:drop-shadow(0 0 6px color-mix(in srgb,var(--c) 70%,transparent))}
.tt .b{flex:1;min-width:0}.tt .h{font-size:.85rem;font-weight:700}.tt .m{font-size:.83rem;color:#9FB4BF;line-height:1.45;word-wrap:break-word}
.tt .x{border:0;background:transparent;color:#6B8795;padding:2px;line-height:1;border-radius:6px}.tt .x:hover{color:#fff;background:rgba(255,255,255,.08)}
.tt .p{position:absolute;left:0;bottom:0;height:2px;width:100%;background:var(--c);transform-origin:left;animation:tb var(--d,4500ms) linear forwards}
.tt:hover .p{animation-play-state:paused}
@keyframes tin{from{opacity:0;transform:translateX(30px) scale(.98)}}@keyframes tout{to{opacity:0;transform:translateX(30px)}}@keyframes tb{to{transform:scaleX(0)}}

/* ---------- Command palette ---------- */
#ck{position:fixed;inset:0;z-index:1200;display:flex;justify-content:center;align-items:flex-start;padding:14vh 16px 16px;
  background:rgba(2,6,23,.5);backdrop-filter:blur(4px);opacity:0;visibility:hidden;transition:.18s}
#ck.on{opacity:1;visibility:visible}
.ckb{width:min(560px,100%);max-height:70vh;display:flex;flex-direction:column;background:var(--surf);border:1px solid var(--line);border-radius:18px;
  box-shadow:0 34px 80px -20px rgba(2,6,23,.55);overflow:hidden;transform:translateY(10px) scale(.985);transition:transform .2s var(--ease)}
#ck.on .ckb{transform:none}
.cki{display:flex;align-items:center;gap:.7rem;padding:1rem 1.15rem;border-bottom:1px solid var(--line)}.cki i{color:var(--ac)}
.cki input{flex:1;border:0;outline:0;background:transparent;font:inherit;font-size:.95rem}
.ckl{overflow-y:auto;padding:.5rem}
.cke{display:flex;align-items:center;gap:.75rem;padding:.7rem .8rem;border-radius:11px;color:var(--tx2);text-decoration:none;font-size:.9rem;font-weight:500}
.cke i{color:var(--mut);width:1.25rem;text-align:center}.cke small{margin-left:auto;color:var(--mut);font-size:.75rem}
.cke.sel{background:var(--ac-50);color:var(--ac-d)}.cke.sel i{color:var(--ac)}
.ckn{padding:1.6rem 1rem;text-align:center;color:var(--mut);font-size:.875rem}
.ckf{display:flex;gap:1rem;padding:.6rem 1rem;border-top:1px solid var(--line);background:var(--bg);font-size:.75rem;color:var(--mut)}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
</style>
<?= $this->renderSection('head') ?>
</head>
<body>
<div id="np"></div>
<div id="ts" aria-live="polite"></div>

<aside class="sidebar" id="sb" aria-label="Navigasi utama">
  <a href="<?= base_url('/') ?>" class="sb-brand" aria-label="Al Service, ke beranda">
    <span class="sb-mark">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="6" y="6" width="12" height="12" rx="2.5"/><path d="M9.5 2.5v3M14.5 2.5v3M9.5 18.5v3M14.5 18.5v3M2.5 9.5h3M2.5 14.5h3M18.5 9.5h3M18.5 14.5h3M9.8 15l2.2-6 2.2 6M10.5 13.2h3"/>
      </svg>
    </span>
    <span class="sb-name">Al Service<small>Servis &amp; perbaikan</small></span>
  </a>
  <nav class="sb-nav" id="nav">
    <span class="sb-pill" id="pill"></span>
    <?php foreach ($menu as $g => $items): ?>
      <div class="sb-group">
        <div class="sb-gl"><?= esc($g) ?></div>
        <?php foreach ($items as [$slug, $href, $text, $icon]):
          $on = $slug === '' ? $isHome : $slug === $seg1; ?>
          <a href="<?= $href ?>" class="sb-link<?= $on ? ' active' : '' ?>" data-label="<?= esc($text) ?>"<?= $on ? ' aria-current="page"' : '' ?>>
            <i class="bi <?= $icon ?>"></i><span class="sb-label"><?= esc($text) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </nav>
  <div class="sb-foot">
    <button type="button" class="sb-col" id="col" aria-label="Ciutkan sidebar"><i class="bi bi-chevron-bar-left"></i><span>Ciutkan menu</span></button>
  </div>
</aside>
<div class="sb-ov" id="ov"></div>

<div class="app">
  <header class="topbar">
    <button type="button" class="tb-burger" id="burger" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <nav class="crumbs" aria-label="Breadcrumb">
      <?php if ($isHome && ! $act): ?>
        <strong><?= esc($label) ?></strong>
      <?php else: ?>
        <span class="crumb-trail d-flex align-items-center gap-2">
          <a href="<?= base_url('/') ?>">Beranda</a>
          <?php if ($group): ?><i class="bi bi-chevron-right"></i><span><?= esc($group) ?></span><?php endif; ?>
          <i class="bi bi-chevron-right"></i>
        </span>
        <?php if ($act): ?>
          <a href="<?= base_url($seg1) ?>"><?= esc($label) ?></a><i class="bi bi-chevron-right"></i><strong><?= esc($act) ?></strong>
        <?php else: ?><strong><?= esc($label) ?></strong><?php endif; ?>
      <?php endif; ?>
    </nav>
    <div class="tb-r">
      <div class="clock" id="clock"><i class="bi bi-clock"></i><span id="clT">--:--</span><em id="clD"></em></div>
      <button type="button" class="cmd" id="cmdOpen" aria-label="Cari halaman">
        <i class="bi bi-search"></i><span>Cari halaman...</span><kbd class="k" id="cmdHint">Ctrl K</kbd>
      </button>
      <!-- Dropdown logout bisa ditambah di sini kalau route-nya sudah ada -->
      <div class="ub"><div class="ua"><?= esc($uInit) ?></div><div class="um"><b><?= esc($uName) ?></b><small><?= esc($uRole) ?></small></div></div>
    </div>
  </header>
  <main class="page" id="main"><?= $this->renderSection('content') ?></main>
</div>

<div id="ck" role="dialog" aria-modal="true" aria-label="Cari halaman">
  <div class="ckb">
    <div class="cki"><i class="bi bi-search"></i><input type="text" id="ckIn" placeholder="Cari halaman, mis. teknisi" autocomplete="off" spellcheck="false"><kbd class="k">Esc</kbd></div>
    <div class="ckl" id="ckList"></div>
    <div class="ckf"><span><kbd class="k">↑</kbd> <kbd class="k">↓</kbd> pilih</span><span><kbd class="k">Enter</kbd> buka</span></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
'use strict';
var R=document.documentElement,$=function(s){return document.querySelector(s)};
requestAnimationFrame(function(){requestAnimationFrame(function(){R.classList.remove('preload')})});
var desk=function(){return innerWidth>=992};

/* Sidebar */
$('#col').onclick=function(){var c=R.classList.toggle('sb-collapsed');try{localStorage.setItem('as.sb',c?'1':'0')}catch(e){}setTimeout(rest,300)};
$('#burger').onclick=function(){R.classList.add('sb-open');setTimeout(rest,300)};
$('#ov').onclick=function(){R.classList.remove('sb-open')};
var nav=$('#nav'),pill=$('#pill'),links=nav.querySelectorAll('.sb-link'),act=nav.querySelector('.sb-link.active');
function mv(el,now){
  if(!el||(!desk()&&!R.classList.contains('sb-open'))){pill.style.opacity=0;return}
  if(now)pill.style.transition='none';
  pill.style.height=el.offsetHeight+'px';pill.style.transform='translateY('+el.offsetTop+'px)';pill.style.opacity=(el===act?0:1);
  if(now){void pill.offsetHeight;pill.style.transition=''}
}
function rest(now){mv(act,now)}
links.forEach(function(a){a.onmouseenter=a.onfocus=function(){mv(a)}});
nav.onmouseleave=function(){pill.style.opacity=0};
addEventListener('resize',function(){rest(true)});addEventListener('load',function(){rest(true)});

/* Progress bar */
var bar=$('#np'),bt;
function go(){clearInterval(bt);var w=8;bar.style.transition='none';bar.style.opacity=1;bar.style.width=w+'%';void bar.offsetWidth;bar.style.transition='width .3s ease';
  bt=setInterval(function(){w+=(90-w)*.12;bar.style.width=w+'%'},220)}
document.addEventListener('click',function(e){
  var a=e.target.closest('a[href]');
  if(!a||e.defaultPrevented||e.metaKey||e.ctrlKey||e.shiftKey||e.button!==0||a.target==='_blank'||a.hasAttribute('download')||a.hasAttribute('data-bs-toggle'))return;
  var h=a.getAttribute('href');if(h.charAt(0)==='#'||h.indexOf('javascript:')===0||a.origin!==location.origin)return;
  go();R.classList.remove('sb-open');
});
function rb(b){b.classList.remove('ld');b.disabled=false;if(b.dataset.h)b.innerHTML=b.dataset.h}
addEventListener('pageshow',function(e){clearInterval(bt);bar.style.opacity=0;bar.style.width=0;if(e.persisted)document.querySelectorAll('.btn.ld').forEach(rb)});
document.addEventListener('submit',function(e){
  var f=e.target;if(e.defaultPrevented||f.hasAttribute('data-no-loading'))return;
  var b=f.querySelector('button[type="submit"],button:not([type])');if(!b||b.classList.contains('ld'))return;
  setTimeout(function(){b.dataset.h=b.innerHTML;b.classList.add('ld');b.innerHTML='<span class="sp"></span>'+b.innerHTML},0);go();
});

/* Toast */
var ts=$('#ts'),TT={success:['bi-check-circle-fill','Berhasil'],error:['bi-x-circle-fill','Gagal'],warning:['bi-exclamation-triangle-fill','Perhatian'],info:['bi-info-circle-fill','Info']};
function close(el){if(el.classList.contains('out'))return;el.classList.add('out');setTimeout(function(){el.remove()},260)}
window.alToast=function(type,msg,ms){
  var c=TT[type]||TT.info,el=document.createElement('div');
  el.className='tt '+(TT[type]?type:'info');el.setAttribute('role',type==='error'?'alert':'status');el.style.setProperty('--d',(ms||4500)+'ms');
  el.innerHTML='<i class="bi '+c[0]+'"></i><div class="b"><div class="h"></div><div class="m"></div></div><button type="button" class="x" aria-label="Tutup"><i class="bi bi-x-lg"></i></button><span class="p"></span>';
  el.querySelector('.h').textContent=c[1];el.querySelector('.m').textContent=msg;
  el.querySelector('.x').onclick=function(){close(el)};el.querySelector('.p').onanimationend=function(){close(el)};ts.appendChild(el);
};
<?= json_encode($flash, $J) ?>.forEach(function(f,i){setTimeout(function(){alToast(f.type,f.message)},120+i*140)});

/* Jam */
function tick(){var d=new Date();
  $('#clT').textContent=d.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}).replace('.',':');
  $('#clD').textContent=d.toLocaleDateString('id-ID',{weekday:'short',day:'numeric',month:'short'})}
tick();setInterval(tick,15000);

/* Command palette */
var items=<?= json_encode($palette, $J) ?>,ck=$('#ck'),ci=$('#ckIn'),cl=$('#ckList'),sel=0,shown=items;
$('#cmdHint').textContent=/Mac|iPhone|iPad/i.test(navigator.platform||navigator.userAgent)?'⌘ K':'Ctrl K';
function draw(){
  cl.innerHTML='';if(!shown.length){cl.innerHTML='<div class="ckn">Halaman tidak ditemukan.</div>';return}
  shown.forEach(function(it,i){
    var a=document.createElement('a');a.className='cke'+(i===sel?' sel':'');a.href=it.href;
    a.innerHTML='<i class="bi '+it.icon+'"></i><span></span><small></small>';a.children[1].textContent=it.label;a.children[2].textContent=it.group;
    a.onmousemove=function(){if(sel!==i){sel=i;draw()}};cl.appendChild(a)});
  var s=cl.querySelector('.sel');if(s)s.scrollIntoView({block:'nearest'});
}
function open(){ck.classList.add('on');ci.value='';shown=items;sel=0;draw();setTimeout(function(){ci.focus()},30)}
function shut(){ck.classList.remove('on')}
$('#cmdOpen').onclick=open;ck.onmousedown=function(e){if(e.target===ck)shut()};
ci.oninput=function(){var q=ci.value.trim().toLowerCase();shown=items.filter(function(it){return(it.label+' '+it.group).toLowerCase().indexOf(q)>-1});sel=0;draw()};
ci.onkeydown=function(e){
  if(e.key==='ArrowDown'){e.preventDefault();sel=Math.min(sel+1,shown.length-1);draw()}
  else if(e.key==='ArrowUp'){e.preventDefault();sel=Math.max(sel-1,0);draw()}
  else if(e.key==='Enter'&&shown[sel]){e.preventDefault();go();location.href=shown[sel].href}
};
document.addEventListener('keydown',function(e){
  if((e.metaKey||e.ctrlKey)&&e.key.toLowerCase()==='k'){e.preventDefault();ck.classList.contains('on')?shut():open()}
  else if(e.key==='Escape'){shut();R.classList.remove('sb-open')}
});
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
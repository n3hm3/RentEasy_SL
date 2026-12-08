<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) { session_name('renteasy_session'); session_start(); }
$config = require __DIR__ . '/../config/config.php';
// Derive the public URL from the current script so nested XAMPP extraction folders work.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$config['base_url'] = ($scriptDir === '/' || $scriptDir === '.' ? '' : rtrim($scriptDir, '/'));
function cfg(string $key) { global $config; return $config[$key] ?? null; }
function db(): PDO { static $pdo; if (!$pdo) { $pdo = new PDO('mysql:host='.cfg('db_host').';dbname='.cfg('db_name').';charset=utf8mb4', cfg('db_user'), cfg('db_pass'), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]); } return $pdo; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path=''): string { return rtrim((string)cfg('base_url'),'/').($path!==''?'/'.ltrim($path,'/'):''); }
function go(string $path): never { header('Location: '.url($path)); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function need_login(): void { if (!user()) { flash('error','Please sign in first.'); go('index.php?page=login'); } }
function need_role(string ...$roles): void { need_login(); if (!in_array(user()['role'],$roles,true)) { http_response_code(403); page_header('Access denied'); echo '<section class="panel"><h2>403 – Access denied</h2><p>Your account does not have permission to access this page.</p></section>'; page_footer(); exit; } }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) { http_response_code(419); exit('Session expired. Go back, refresh the page and try again.'); } }
function flash(string $type,string $msg): void { $_SESSION['flash'][]=['type'=>$type,'msg'=>$msg]; }
function flashes(): array { $x=$_SESSION['flash']??[]; unset($_SESSION['flash']); return $x; }
function audit(string $action,?string $type=null,?int $id=null,array $details=[]): void { try { $s=db()->prepare('INSERT INTO audit_logs(actor_id,action,subject_type,subject_id,details) VALUES(?,?,?,?,?)'); $s->execute([user()['id']??null,$action,$type,$id,json_encode($details)]); } catch(Throwable $e){} }
function money($amount): string { return 'Le '.number_format((float)$amount,2); }
function property_image(array $p): string { return !empty($p['cover_image']) ? url('uploads/properties/'.rawurlencode($p['cover_image'])) : url('assets/brand/renteasy_sl_logo.png'); }
function page_header(string $title): void { $u=user(); ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> · RentEasy SL</title><link rel="stylesheet" href="<?=e(url('assets/css/style.css'))?>"></head><body><header class="topbar"><a class="brand" href="<?=e(url('index.php'))?>"><img src="<?=e(url('assets/brand/renteasy_sl_icon.png'))?>" alt=""><span>RentEasy <b>SL</b><small>FIND · RENT · MANAGE</small></span></a><nav><?php if($u): ?><a href="<?=e(url('index.php?page=dashboard'))?>">Dashboard</a><?php if($u['role']==='tenant'): ?><a href="<?=e(url('index.php?page=properties'))?>">Find properties</a><?php endif; ?><span class="user-pill"><?=e(ucfirst($u['role']))?> · <?=e($u['name'])?></span><a href="<?=e(url('index.php?page=logout'))?>">Sign out</a><?php else: ?><a href="<?=e(url('index.php?page=properties'))?>">Browse properties</a><a href="<?=e(url('index.php?page=login'))?>">Sign in</a><a class="nav-cta" href="<?=e(url('index.php?page=join'))?>">Create account</a><?php endif; ?></nav></header><main class="container"><?php foreach(flashes() as $f): ?><div class="alert <?=e($f['type'])?>"><?=e($f['msg'])?></div><?php endforeach; ?><?php }
function page_footer(): void { ?></main><footer class="footer">© <?=date('Y')?> RentEasy SL</footer></body></html><?php }

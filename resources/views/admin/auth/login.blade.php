<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk | SiRUNA Administrator</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
.login-page{margin:0;min-height:100vh;background:#f3f6fc;color:#182943;font-family:Poppins,sans-serif;display:grid;grid-template-columns:1.08fr 1fr}.login-visual{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between;padding:clamp(30px,5vw,76px);color:white;background:#102c57 url('{{ asset('images/gedung_home.png') }}') center/cover no-repeat;min-height:100vh;overflow:hidden}.login-visual:before{content:'';position:absolute;inset:0;z-index:-1;background:linear-gradient(155deg,#091d3df5 0%,#123c85b8 48%,#091d3df0 100%)}.login-brand{display:flex;align-items:center;gap:14px;font-size:30px;font-weight:700;letter-spacing:-1px}.login-brand small{display:block;font-size:11px;font-weight:400;letter-spacing:1px;color:#d2e2ff}.login-mark{display:grid;place-items:center;width:52px;height:52px;border-radius:15px;background:#2164df;flex:none}.login-mark svg{width:28px;height:28px}.login-story{max-width:590px;padding:60px 0}.login-kicker{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:600;letter-spacing:2px;color:#d0e1ff}.login-kicker:before{content:'';width:24px;height:3px;border-radius:3px;background:#ff792d}.login-story h1{font-size:clamp(32px,4.1vw,64px);font-weight:700;line-height:1.16;letter-spacing:-1.8px;margin:22px 0}.login-story h1 span{color:#ff9a54}.login-story p{max-width:460px;line-height:1.9;color:#e0eaff;font-size:14px}.login-visual-footer{font-size:11px;color:#d1dff5;line-height:1.8}.login-side{display:flex;align-items:center;justify-content:center;padding:42px clamp(24px,5vw,82px);min-width:0}.login-box{width:100%;max-width:440px;animation:login-enter .4s ease-out}.login-mobile-brand{display:none}.login-label{font-size:11px;letter-spacing:1.6px;font-weight:600;color:#2164df}.login-box h2{font-size:clamp(26px,3vw,36px);font-weight:700;letter-spacing:-1px;margin:10px 0}.login-description{color:#71839d;font-size:13px;line-height:1.7;margin-bottom:32px}.login-field{display:block;margin-bottom:20px}.login-field>span{display:block;font-size:12px;font-weight:600;margin-bottom:8px}.login-input{display:flex;align-items:center;gap:12px;border:1px solid #dce4f0;background:white;border-radius:12px;padding:0 15px;min-height:54px;transition:border-color .2s,box-shadow .2s}.login-input:focus-within{border-color:#2164df;box-shadow:0 0 0 3px #2164df18}.login-input input{width:100%;min-width:0;outline:none;background:transparent;font-size:13px;padding:15px 0}.login-input svg{width:19px;height:19px;color:#71839d;flex:none}.login-password-toggle{display:grid;place-items:center;background:none;border:0;padding:8px;cursor:pointer;border-radius:6px}.login-password-toggle:focus-visible{outline:2px solid #2164df}.login-submit{display:flex;align-items:center;justify-content:center;gap:12px;width:100%;min-height:54px;background:#1764e8;color:white;font-size:14px;font-weight:600;border-radius:12px;cursor:pointer;box-shadow:0 8px 20px #1764e82a;transition:background .2s,transform .2s}.login-submit:hover{background:#104fc3;transform:translateY(-1px)}.login-submit svg{width:18px;height:18px}.login-alert{padding:14px;border:1px solid #fecdd3;background:#fff1f2;color:#9f1239;border-radius:10px;font-size:12px;margin-bottom:20px}.login-bottom{margin-top:30px;padding-top:22px;border-top:1px solid #dce4f0;color:#71839d;font-size:11px;line-height:1.8;display:flex;gap:9px;align-items:flex-start}.login-bottom svg{width:17px;height:17px;flex:none;color:#2164df}@keyframes login-enter{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}@media(max-width:760px){.login-page{grid-template-columns:1fr}.login-visual{min-height:0;padding:24px 26px}.login-brand{font-size:23px}.login-mark{width:42px;height:42px}.login-story{padding:30px 0 8px}.login-story h1{font-size:30px;margin:12px 0}.login-story p,.login-visual-footer{display:none}.login-side{padding:34px 24px}.login-description{margin-bottom:24px}}@media(prefers-reduced-motion:reduce){.login-box{animation:none}.login-submit{transition:none}}

/* LOGIN FINAL START */
.login-page{min-height:100dvh}.login-visual{min-height:100dvh;padding:clamp(24px,4vw,54px)}.login-story{padding:24px 0}.login-story h1{font-size:clamp(30px,4vw,56px);margin:16px 0}.login-side{padding:28px clamp(24px,4vw,64px)}.login-box h2{line-height:1.25}.login-description{margin-bottom:24px}.login-field{margin-bottom:16px}.login-bottom{margin-top:20px;padding-top:16px}.login-input input{flex:1;min-width:0}.login-input input:-webkit-autofill{-webkit-box-shadow:0 0 0 1000px white inset;-webkit-text-fill-color:#182943}
@media(min-width:761px) and (max-height:780px){.login-visual{padding:24px 36px}.login-story{padding:16px 0}.login-story h1{font-size:clamp(30px,4vw,48px)}.login-side{padding-block:22px}.login-description{margin-bottom:18px}.login-input,.login-submit{min-height:48px}.login-input input{padding:10px 0}.login-field{margin-bottom:12px}.login-bottom{margin-top:16px;padding-top:12px}}
@media(max-width:760px){.login-visual{min-height:0;padding:22px}.login-story{padding:18px 0 0}.login-story h1{font-size:30px}.login-side{padding:26px 22px}.login-box h2{font-size:27px}}
/* LOGIN FINAL END */
</style>
<style id="siruna-login-fit-v1">
.login-page{box-sizing:border-box;min-height:100dvh;grid-template-rows:minmax(0,1fr)}
.login-visual{min-height:0;padding:clamp(24px,5vh,64px) clamp(24px,4vw,72px)}
.login-story{padding:clamp(12px,3vh,40px) 0}
.login-story h1{font-size:clamp(28px,min(4vw,7vh),60px);margin:12px 0}
.login-side{padding:clamp(16px,3vh,40px) clamp(20px,4vw,72px)}
.login-box h2{line-height:1.18;margin:8px 0}
.login-description{margin-bottom:clamp(12px,3vh,26px)}
.login-field{margin-bottom:clamp(10px,2vh,18px)}
.login-bottom{margin-top:clamp(10px,2vh,22px);padding-top:12px}
.login-input,.login-submit{min-height:46px}
.login-input input{padding:11px 0}
@media(min-width:761px) and (min-height:550px){.login-page{height:100dvh;overflow:hidden}.login-side{overflow-y:auto}.login-visual{overflow:hidden}}
@media(max-width:760px){
.login-page{grid-template-columns:1fr;grid-template-rows:auto minmax(0,1fr);min-height:100dvh}
.login-visual{padding:clamp(12px,2.5vh,24px) 20px}
.login-brand{font-size:21px}.login-mark{width:36px;height:36px}.login-mark svg{width:22px;height:22px}
.login-story{padding:clamp(8px,2vh,20px) 0 0}.login-kicker{font-size:9px;letter-spacing:1px}
.login-story h1{font-size:clamp(20px,3.7vh,30px);margin:6px 0 0;line-height:1.15}
.login-side{padding:clamp(12px,2.5vh,24px) 20px}.login-box h2{font-size:clamp(21px,3.5vh,28px)}
.login-description{font-size:12px;line-height:1.5;margin-bottom:clamp(10px,2vh,20px)}
.login-field>span{margin-bottom:5px}.login-field{margin-bottom:12px}.login-input,.login-submit{min-height:44px}.login-input input{padding:9px 0}
.login-bottom{font-size:10px;line-height:1.4;margin-top:12px;padding-top:10px}
}
@media(max-width:760px) and (max-height:650px){.login-kicker{display:none}.login-story{padding-top:6px}.login-story h1{font-size:21px}.login-visual{padding:12px 18px}.login-side{padding:12px 18px}.login-bottom{margin-top:8px;padding-top:8px}.login-description{margin-bottom:10px}}
@media(max-height:549px) and (min-width:761px){.login-story h1{font-size:28px}.login-story{padding:8px 0}.login-visual-footer{display:none}.login-side{padding:12px 24px}}
</style>
</head>
<body class="login-page">
<section class="login-visual" aria-label="SiRUNA UBBG">
<div class="login-brand"><span class="login-mark"><i data-lucide="building-2"></i></span><div>SiRUNA<small>UBBG ADMINISTRATOR</small></div></div>
<div class="login-story"><span class="login-kicker">PORTAL PENGELOLAAN HUNIAN</span><h1>Kelola hunian.<br>Bangun <span>kenyamanan.</span></h1><p>Sistem informasi pengelolaan rumah susun mahasiswa Universitas Bina Bangsa Getsempena.</p></div>
<div class="login-visual-footer">SiRUNA &bull; Universitas Bina Bangsa Getsempena<br>Sistem Informasi RUSUNAWA</div>
</section>
<main class="login-side"><div class="login-box">
<p class="login-label">ADMINISTRATOR PORTAL</p><h2>Selamat datang kembali.</h2><p class="login-description">Masuk menggunakan akun administrator untuk mengelola RUSUNAWA UBBG.</p>
@if($errors->any())<div class="login-alert" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.login.submit') }}">
@csrf
<label class="login-field" for="admin-email"><span>Email admin</span><div class="login-input"><i data-lucide="users"></i><input id="admin-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required placeholder="Masukkan email admin"></div></label>
<div class="login-field"><label for="admin-password" style="display:block;font-size:12px;font-weight:600;margin-bottom:8px">Password</label><div class="login-input"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg><input id="admin-password" type="password" name="password" autocomplete="current-password" required placeholder="Masukkan password"><button class="login-password-toggle" id="password-toggle" type="button" aria-label="Tampilkan password" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path id="password-slash" d="M3 3l18 18" hidden/></svg></button></div></div>
<button type="submit" class="login-submit">Masuk Dashboard <i data-lucide="arrow-right"></i></button>
</form>
<div class="login-bottom"><i data-lucide="building-2"></i><span>Portal ini khusus administrator RUSUNAWA UBBG.</span></div>
</div></main>
<script>
const passwordInput=document.getElementById('admin-password');
const passwordToggle=document.getElementById('password-toggle');
passwordToggle.addEventListener('click',()=>{const visible=passwordInput.type==='password';passwordInput.type=visible?'text':'password';passwordToggle.setAttribute('aria-pressed',String(visible));passwordToggle.setAttribute('aria-label',visible?'Sembunyikan password':'Tampilkan password');document.getElementById('password-slash').toggleAttribute('hidden',!visible);});
</script>
</body>
</html>
@php
  use Axcore\CoreSaas\Support\Currencies;
  use Axcore\CoreSaas\Support\Locales;
  $loc = Locales::current();
  $cur = Currencies::normalize(request()->attributes->get('display_currency'));
  $price = Currencies::price($cur);
  $home = url('/');
  $mockDay = \Illuminate\Support\Carbon::create(2026, 6, 15);
  $mockWhen = \App\Support\Fmt::weekday($mockDay->copy()->addDay()).' '.\App\Support\Fmt::time('2026-06-16 10:20:00');
  $usd = Currencies::PRICES['USD'];
  $ic = ['link' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    'file' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 13h4M10 17h4"/>',
    'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    'zap' => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
    'cal' => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
    'card' => '<rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/>',
    'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16M18 17V9M13 17V5M8 17v-3"/>',
    'check' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
    'lock' => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-10 6L2 7"/>',
    'qr' => '<rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3M12 7v3a2 2 0 0 1-2 2H7"/>',
    'brief' => '<rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
    'clip' => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
    'steth' => '<path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/>',
    'globe' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>'];
  $svg = fn (string $k, int $sz = 22) => '<svg width="'.$sz.'" height="'.$sz.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ic[$k].'</svg>';
  $qrN = 11; $qr = '';
  for ($r = 0; $r < $qrN; $r++) { for ($c = 0; $c < $qrN; $c++) {
    $fr = ($r < 3 || $r >= $qrN - 3); $fc = ($c < 3 || $c >= $qrN - 3);
    if ($fr && $fc && !($r >= 3 && $c >= 3)) { $a = $r < 3 ? $r : $r - ($qrN - 3); $b = $c < 3 ? $c : $c - ($qrN - 3); $on = !($a === 1 && $b === 1); }
    else { $on = (crc32($r.'-'.$c.'-dl') & 3) !== 0; }
    if ($on) { $qr .= '<rect x="'.$c.'" y="'.$r.'" width="1" height="1"/>'; }
  } }
  $ldFaq = [];
  foreach (range(1, 10) as $n) {
    $ldFaq[] = ['@type' => 'Question', 'name' => __('landing.faq.q'.$n), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => __('landing.faq.a'.$n)]];
  }
  $ldApp = ['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'Doclink', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web', 'url' => 'https://doclink.axcore.org/', 'inLanguage' => Locales::htmlLang(), 'description' => __('landing.meta.ld_description'), 'publisher' => ['@type' => 'Organization', 'name' => 'Axcore Solutions', 'url' => 'https://axcore.org'], 'offers' => [['@type' => 'Offer', 'name' => __('landing.pricing.monthly'), 'price' => (string) $usd[0], 'priceCurrency' => 'USD'], ['@type' => 'Offer', 'name' => __('landing.pricing.yearly'), 'price' => (string) $usd[1], 'priceCurrency' => 'USD']]];
  $ldApp['featureList'] = [__('landing.bene.b1_t'), __('landing.bene.b2_t'), __('landing.bene.b3_t'), __('landing.vf.c3_t'), __('landing.vf.c6_t')];
  $ldApp['image'] = 'https://doclink.axcore.org/assets/brand/og-image.png';
  $ldApp['offers'][0]['description'] = $ldApp['offers'][1]['description'] = __('landing.pricing.trial_note');
  $ldOrg = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Axcore Solutions', 'url' => 'https://axcore.org', 'logo' => 'https://doclink.axcore.org/assets/brand/axcore-logo.png', 'email' => 'mail@axcore.org'];
  $ldCrumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Axcore Solutions', 'item' => 'https://axcore.org/'], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Doclink', 'item' => 'https://doclink.axcore.org/']]];
  $ldFaqDoc = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'inLanguage' => Locales::htmlLang(), 'mainEntity' => $ldFaq];
  $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
@endphp
<!DOCTYPE html>
<html lang="{{ Locales::htmlLang() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ __('landing.meta.title') }}</title>
<meta name="description" content="{{ __('landing.meta.description', ['price' => $price['monthly']]) }}">
<link rel="canonical" href="https://doclink.axcore.org/">
@foreach (Locales::ALL as $code => $row)
<link rel="alternate" hreflang="{{ $row[2] }}" href="https://doclink.axcore.org/?lang={{ $code }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="https://doclink.axcore.org/">
<meta name="theme-color" content="#08161f">
@include('partials.theme-head')
<link rel="icon" href="/assets/brand/favicon.ico" sizes="any">
<link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Doclink">
<meta property="og:locale" content="{{ $loc }}">
<meta property="og:title" content="{{ __('landing.meta.og_title') }}">
<meta property="og:description" content="{{ __('landing.meta.og_description') }}">
<meta property="og:url" content="https://doclink.axcore.org/">
<meta property="og:image" content="https://doclink.axcore.org/assets/brand/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ __('landing.meta.og_alt') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ __('landing.meta.og_title') }}">
<meta name="twitter:description" content="{{ __('landing.meta.og_description') }}">
<meta name="twitter:image" content="https://doclink.axcore.org/assets/brand/og-image.png">
<meta name="twitter:image:alt" content="{{ __('landing.meta.og_alt') }}">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="preload" href="/assets/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
<style>
@font-face{font-family:'Inter';font-weight:100 900;font-display:swap;src:url('/assets/fonts/inter-latin-wght.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Inter';font-weight:100 900;font-display:swap;src:url('/assets/fonts/inter-latin-ext-wght.woff2') format('woff2');unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+1E00-1E9F,U+20A0-20AB,U+20AD-20C0,U+2C60-2C7F,U+A720-A7FF}
@font-face{font-family:'Poppins';font-weight:500;font-display:swap;src:url('/assets/fonts/poppins-latin-500.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Poppins';font-weight:600;font-display:swap;src:url('/assets/fonts/poppins-latin-600.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Poppins';font-weight:700;font-display:swap;src:url('/assets/fonts/poppins-latin-700.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Poppins';font-weight:600;font-display:swap;src:url('/assets/fonts/poppins-latin-ext-600.woff2') format('woff2');unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+1E00-1E9F,U+20A0-20AB,U+20AD-20C0,U+2C60-2C7F,U+A720-A7FF}
:root{--teal:#0f8f80;--teal-d:#0b7468;--teal-l:#14a392;--teal-50:#e6f7f4;--teal-100:#c7efe8;--blue:#1e8fdc;--blue-50:#e8f4fd;--navy:#08161f;--navy-2:#0d2230;--ink:#0f1a22;--ink-5:#506270;--ink-4:#66757f;--line:#e3e9ee;--line-2:#d3dde4;--bg:#f5f8fa;--white:#fff;--page:#fff;--card:#fff;--label:#2a3a45;--err:#b42f2f;--accent:#0b7468;--btn:#0d8374;--btn-d:#0a6f63;--red:#e5484d;--amber:#f2a516;--green:#20b26b;--ease:cubic-bezier(.2,.7,.2,1);--sh:0 10px 30px -14px rgba(8,22,31,.25);color-scheme:light}
@media screen{html[data-theme="dark"]{color-scheme:dark;--ink:#e8eef2;--ink-5:#a9b7c2;--ink-4:#8e9ca8;--line:#1f323f;--line-2:#2c4252;--bg:#0d1a22;--white:#091218;--page:#091218;--card:#12212b;--label:#c5d1da;--err:#ff9a9a;--accent:#4fe6d0;--teal-50:#0f2b29;--teal-100:#134039;--teal-d:#7fe0d2;--blue-50:#0f2538;--sh:0 10px 30px -14px rgba(0,0,0,.6)}}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{margin:0;font:400 16px/1.6 'Inter',system-ui,sans-serif;color:var(--ink);background:var(--page);-webkit-font-smoothing:antialiased;overflow-x:hidden}
h1,h2,h3,h4{font-family:'Poppins','Inter',sans-serif;font-weight:600;letter-spacing:-.02em;line-height:1.15;margin:0;color:var(--ink)}
p{margin:0}a{color:inherit;text-decoration:none}img{display:block;max-width:100%}
:focus-visible{outline:2px solid var(--blue);outline-offset:3px;border-radius:6px}
.wrap{width:100%;max-width:1160px;margin:0 auto;padding:0 20px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:46px;padding:0 22px;border-radius:12px;border:1px solid transparent;font:600 15px 'Inter',sans-serif;cursor:pointer;white-space:nowrap;transition:transform .2s var(--ease),box-shadow .25s var(--ease),background .2s}
.btn:hover{transform:translateY(-2px)}
.btn-p{background:linear-gradient(180deg,var(--btn),var(--btn-d));color:#fff;box-shadow:0 8px 20px -8px rgba(15,143,128,.8)}
.btn-p:hover{box-shadow:0 14px 28px -10px rgba(15,143,128,.9)}
.btn-g{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.2)}
.btn-g:hover{background:rgba(255,255,255,.14)}
.btn-o{background:var(--card);color:var(--ink);border-color:var(--line-2)}
.btn-lg{height:54px;padding:0 28px;font-size:16px;border-radius:14px}
/* header */
.hdr{position:sticky;top:0;z-index:50;background:rgba(8,22,31,.82);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid rgba(255,255,255,.06);transition:background .3s,box-shadow .3s}
.hdr.sc{background:rgba(8,22,31,.96);box-shadow:0 8px 24px -12px rgba(0,0,0,.5)}
.hdr-in{display:flex;align-items:center;justify-content:space-between;height:76px;transition:height .3s}
.hdr.sc .hdr-in{height:64px}
.hdr img.logo{height:42px;width:auto}
.nav{display:none;gap:4px}
.nav a{padding:11px 13px;border-radius:10px;font-size:14px;font-weight:500;color:rgba(255,255,255,.75);transition:color .2s,background .2s}
.nav a:hover{color:#fff;background:rgba(255,255,255,.07)}
.hdr-cta{display:flex;gap:8px;align-items:center}
.hdr-cta .btn{height:44px;padding:0 16px;font-size:14px}
.burger,.tbtn{flex:none;width:44px;height:44px;border-radius:11px;border:1px solid rgba(255,255,255,.18);background:transparent;color:#fff;display:inline-grid;place-items:center;cursor:pointer}
.tbtn .i-sun{display:none}html[data-theme="dark"] .tbtn .i-sun{display:block}html[data-theme="dark"] .tbtn .i-moon{display:none}
.tbtn:hover{background:rgba(255,255,255,.08)}
.mnav{display:none;flex-direction:column;gap:2px;padding:10px 20px 18px;background:var(--navy);border-bottom:1px solid rgba(255,255,255,.08)}
.mnav.open{display:flex;animation:down .25s var(--ease)}
.mnav a{padding:13px 12px;border-radius:10px;color:rgba(255,255,255,.85);font-weight:500}
.mnav a:hover{background:rgba(255,255,255,.07)}
@keyframes down{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
@media (min-width:1180px){.nav{display:flex}.burger,.mnav{display:none!important}}
@media (max-width:1179px){.hdr-cta .btn-g{display:none}}
@media (max-width:640px){.sws{display:none}}
@media (max-width:440px){.hdr-cta .btn-p{display:none}}
/* language + currency switchers */
.sws{display:flex;gap:6px;align-items:center}
.sw,.sw[open]{position:relative;background:none;border:0;border-radius:0;margin:0}
.sw summary{list-style:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;height:44px;padding:0 12px;border-radius:10px;border:1px solid rgba(255,255,255,.18);color:rgba(255,255,255,.85);font-size:13px;font-weight:600;white-space:nowrap;display:inline-flex;justify-content:flex-start}
.sw summary:after{content:"";width:6px;height:6px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg) translateY(-2px);margin-left:2px;padding:0;font-size:0}
.sw[open] summary:after{transform:rotate(-135deg)}
.sw summary:hover{background:rgba(255,255,255,.08);color:#fff}
.swm{position:absolute;right:0;top:calc(100% + 8px);min-width:170px;padding:6px;border-radius:14px;background:var(--navy-2);border:1px solid rgba(255,255,255,.12);box-shadow:0 20px 40px -16px rgba(0,0,0,.6);display:grid;gap:2px;z-index:70}
.swm a{display:flex;align-items:center;min-height:44px;padding:9px 12px;border-radius:9px;font-size:13.5px;font-weight:500;color:rgba(255,255,255,.8)}
.swm a:hover{background:rgba(255,255,255,.08);color:#fff}
.swm a.cur,.mrow a.cur{color:#4fe6d0;font-weight:700}
.mnav .mdemo{background:var(--btn);color:#fff;text-align:center;font-weight:600;margin-bottom:6px}
.mnav .mdemo:hover{background:var(--btn-d)}
.mrow{padding:10px 12px 4px;border-top:1px solid rgba(255,255,255,.08);margin-top:6px}
.mrow>span{display:block;font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:6px}
.mrow>div{display:flex;flex-wrap:wrap;gap:6px}
.mrow a{display:inline-flex;align-items:center;min-height:44px;padding:8px 12px;border:1px solid rgba(255,255,255,.16);border-radius:10px;font-size:13.5px}
/* long translations must wrap, never overflow */
body{overflow-wrap:break-word;hyphens:auto}
.hdr-cta,.wrap>*,.fc,.step,.pc,.vs>div,.form,.toast{min-width:0}
.hero h1,h2,h3,.amt{overflow-wrap:anywhere}
.amt{font-size:clamp(32px,9vw,44px)}
.hero-btns .btn{white-space:normal;height:auto;min-height:54px;padding-top:10px;padding-bottom:10px;text-align:center}
.copy>span{min-width:0}
@media (max-width:640px){.copy{flex-direction:column}}
/* hero */
.hero{position:relative;overflow:hidden;color:#fff;background:radial-gradient(70% 60% at 10% 0%,rgba(15,143,128,.5),transparent 60%),radial-gradient(60% 50% at 100% 20%,rgba(30,143,220,.32),transparent 60%),var(--navy);padding:60px 0 84px}
.hero:before{content:"";position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32'%3E%3Ccircle cx='2' cy='2' r='1' fill='%23fff' fill-opacity='.06'/%3E%3C/svg%3E");mask-image:linear-gradient(180deg,#000,transparent 85%);-webkit-mask-image:linear-gradient(180deg,#000,transparent 85%)}
.orb{position:absolute;border-radius:50%;filter:blur(70px);opacity:.5;animation:float 12s ease-in-out infinite}
.orb.a{width:340px;height:340px;background:var(--teal);left:-120px;top:20px}.orb.b{width:280px;height:280px;background:var(--blue);right:-80px;bottom:-60px;animation-delay:-5s}
@keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(24px,-28px)}}
.hero-grid{position:relative;display:grid;gap:44px;align-items:center}
.pill{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);font-size:13px;font-weight:500;color:rgba(255,255,255,.88)}
.pill i{width:7px;height:7px;border-radius:50%;background:#4fe6d0;box-shadow:0 0 10px #4fe6d0}
.hero h1{color:#fff;font-size:clamp(31px,4.7vw,50px);line-height:1.1;letter-spacing:-.025em;margin:20px 0 18px;text-wrap:balance;max-width:640px}
.hero h1 span{background:linear-gradient(90deg,#4fe6d0,#6bbcf3);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero .lead{font-size:18px;color:rgba(255,255,255,.72);max-width:560px}
.hero-btns{display:flex;gap:12px;flex-wrap:wrap;margin:28px 0 20px}
.hero-note{display:flex;gap:10px;font-size:13.5px;color:rgba(255,255,255,.62);max-width:520px}
.ticks{display:flex;gap:10px 22px;flex-wrap:wrap;margin-top:22px;font-size:13.5px;color:rgba(255,255,255,.8)}
.ticks span:before{content:"\2713";color:#4fe6d0;font-weight:700;margin-right:7px}
@media (min-width:980px){.hero{padding:84px 0 110px}.hero-grid{grid-template-columns:1.18fr .82fr}}
/* phone mock */
.stage{position:relative;display:flex;justify-content:center;perspective:1200px}
.phone{width:min(330px,100%);background:var(--card);border-radius:30px;padding:10px;box-shadow:0 40px 80px -30px rgba(0,0,0,.7),0 0 0 1px rgba(255,255,255,.1);transform:rotateY(-8deg) rotateX(3deg);animation:tilt 8s ease-in-out infinite}
@keyframes tilt{0%,100%{transform:rotateY(-8deg) rotateX(3deg) translateY(0)}50%{transform:rotateY(-4deg) rotateX(1deg) translateY(-8px)}}
.scr{background:var(--bg);border-radius:22px;overflow:hidden;color:var(--ink)}
.scr-top{display:flex;align-items:center;gap:6px;padding:9px 12px;background:var(--card);border-bottom:1px solid var(--line);font-size:10.5px;color:var(--ink-4)}
.scr-top b{flex:1;text-align:center;font-weight:500;background:var(--bg);border-radius:6px;padding:3px 0}
.scr-top i{width:7px;height:7px;border-radius:50%;background:var(--line)}
.dr{display:flex;gap:12px;align-items:center;padding:14px 14px 10px;background:var(--card)}
.dr .ph{width:54px;height:54px;border-radius:16px;background:linear-gradient(135deg,var(--teal-l),var(--blue));display:grid;place-items:center;color:#fff;font:700 20px 'Poppins'}
.dr b{display:block;font:600 14px 'Poppins'}.dr small{display:block;font-size:11.5px;color:var(--ink-5);line-height:1.4}
.chips{display:flex;gap:6px;flex-wrap:wrap;padding:0 14px 12px;background:var(--card)}
.chips span{font-size:10.5px;font-weight:600;padding:3px 9px;border-radius:99px;background:var(--teal-50);color:var(--teal-d)}
.days{display:flex;gap:6px;padding:12px 14px 4px}
.days div{flex:1;text-align:center;padding:7px 0;border-radius:11px;border:1.5px solid var(--line);background:var(--card);font-size:10px;color:var(--ink-4);font-weight:600}
.days div b{display:block;font:600 15px 'Poppins';color:var(--ink)}
.days div.on{background:var(--btn);border-color:var(--btn);color:rgba(255,255,255,.85)}.days div.on b{color:#fff}
.slots{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;padding:8px 14px 12px}
.slots div{padding:8px 0;text-align:center;font-size:11.5px;font-weight:600;border-radius:9px;border:1.5px solid var(--line);background:var(--card);transition:all .4s}
.slots div.off{opacity:.38;text-decoration:line-through}
.slots div.pick{background:var(--btn);color:#fff;border-color:var(--btn);box-shadow:0 8px 16px -8px rgba(15,143,128,.8);animation:pick 6s infinite}
@keyframes pick{0%,35%{background:var(--card);color:var(--ink);border-color:var(--line);box-shadow:none}45%,100%{background:var(--btn);color:#fff;border-color:var(--btn)}}
.book{margin:0 14px 14px;padding:11px;border-radius:12px;background:linear-gradient(180deg,var(--btn),var(--btn-d));color:#fff;text-align:center;font-size:12.5px;font-weight:600}
.toast{position:absolute;display:flex;gap:10px;align-items:center;background:var(--card);color:var(--ink);padding:10px 13px;border-radius:14px;box-shadow:0 18px 40px -16px rgba(0,0,0,.55);font-size:12px;line-height:1.35;animation:bob 6s ease-in-out infinite}
.toast b{display:block;font-weight:600;font-size:12.5px}.toast small{color:var(--ink-5)}
.toast .ic{width:30px;height:30px;border-radius:9px;display:grid;place-items:center;flex:none}
.t1{left:-26px;bottom:-14px}.t1 .ic{background:var(--teal-50);color:var(--teal)}
.t2{right:-18px;top:-12px;animation-delay:-3s}.t2 .ic{background:var(--blue-50);color:var(--blue)}
@keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
@media (max-width:520px){.t1{left:-4px;bottom:-26px}.t2{right:-4px;top:-22px}.toast{font-size:11px;padding:8px 10px}.stage{padding:26px 0 34px}}
/* sections */
section{padding:78px 0}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:var(--accent)}
.eyebrow:before{content:"";width:22px;height:2px;background:var(--accent)}
.sh{max-width:700px;margin:0 auto 44px;text-align:center}.sh .eyebrow{margin-bottom:12px}
h2{font-size:clamp(26px,4.4vw,40px);text-wrap:balance}
.sh p{margin-top:14px;color:var(--ink-5);font-size:17px}
.split{display:grid;gap:40px;align-items:center}
@media (min-width:900px){.split{grid-template-columns:1fr 1fr}}
.problem p{color:var(--ink-5);font-size:17px;margin-top:16px}
.vs{display:grid;gap:14px}@media (min-width:560px){.vs{grid-template-columns:1fr 1fr}}
.vs>div{border-radius:20px;padding:20px;border:1px solid var(--line);background:var(--bg)}
.vs>div.good{background:var(--card);border-color:var(--teal-100);box-shadow:var(--sh)}
.vs h4{font-size:14px;margin-bottom:12px}.vs ul{list-style:none;margin:0;padding:0;display:grid;gap:11px;font-size:14px;color:var(--ink-5)}
.vs li{padding-left:24px;position:relative}.vs li:before{position:absolute;left:0;font-weight:700}
.vs .bad li:before{content:"\2715";color:var(--red)}.vs .good li:before{content:"\2713";color:var(--accent)}
.feats{background:var(--bg)}
.fgrid{display:grid;gap:16px}
@media (min-width:640px){.fgrid{grid-template-columns:1fr 1fr}}@media (min-width:1000px){.fgrid{grid-template-columns:repeat(3,1fr)}}
.fc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:24px;transition:transform .3s var(--ease),box-shadow .3s var(--ease),border-color .3s}
.fc:hover{transform:translateY(-4px);box-shadow:var(--sh);border-color:var(--teal-100)}
.fi{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--teal-50);color:var(--accent);margin-bottom:16px}
.fc:nth-child(3n+2) .fi{background:var(--blue-50);color:var(--blue)}
.fc h3{font-size:17px;margin-bottom:8px}.fc p{font-size:14.5px;color:var(--ink-5)}
.steps{display:grid;gap:16px;counter-reset:s}
@media (min-width:760px){.steps{grid-template-columns:repeat(4,1fr)}}
.step{position:relative;background:var(--card);border:1px solid var(--line);border-radius:20px;padding:26px 22px}
.step:before{counter-increment:s;content:counter(s);display:grid;place-items:center;width:36px;height:36px;border-radius:11px;background:linear-gradient(135deg,var(--btn),#1675b8);color:#fff;font:700 15px 'Poppins';margin-bottom:14px}
.step h3{font-size:16.5px;margin-bottom:6px}.step p{font-size:14.5px;color:var(--ink-5)}
.price-wrap{background:radial-gradient(60% 80% at 100% 0%,rgba(30,143,220,.12),transparent 60%),radial-gradient(60% 80% at 0% 100%,rgba(15,143,128,.12),transparent 60%),var(--bg)}
.pgrid{display:grid;gap:18px;max-width:820px;margin:0 auto}@media (min-width:700px){.pgrid{grid-template-columns:1fr 1fr}}
.pc{background:var(--card);border:1px solid var(--line);border-radius:24px;padding:30px;position:relative}
.pc.best{border:2px solid var(--btn);box-shadow:0 24px 50px -28px rgba(15,143,128,.7)}
.pc .rib{position:absolute;top:-13px;right:22px;background:var(--btn-d);color:#fff;font-size:12px;font-weight:700;padding:4px 12px;border-radius:99px}
.pc .ptrial{font-size:13px;font-weight:600;color:var(--teal-d);margin:0 0 14px}html[data-theme="dark"] .pc .ptrial{color:var(--teal-l)}
.pc h3{font-size:18px}.amt{font:700 44px/1.1 'Poppins';letter-spacing:-.03em;margin:12px 0 4px}.amt small{font:500 15px 'Inter';color:var(--ink-5);letter-spacing:0}
.pc>p{color:var(--ink-5);font-size:14px}.pc ul{list-style:none;margin:20px 0 24px;padding:0;display:grid;gap:10px;font-size:14.5px}
.pc li{padding-left:26px;position:relative}.pc li:before{content:"\2713";position:absolute;left:0;color:var(--accent);font-weight:700}
.pnote{max-width:820px;margin:26px auto 0;text-align:center;color:var(--ink-5);font-size:14.5px}
.faq{max-width:780px;margin:0 auto}
details{border:1px solid var(--line);border-radius:16px;margin-bottom:12px;background:var(--card);transition:border-color .2s}
details[open]{border-color:var(--teal-100)}
summary{cursor:pointer;list-style:none;padding:18px 22px;font-weight:600;font-size:16px;display:flex;justify-content:space-between;gap:14px;align-items:center}
summary::-webkit-details-marker{display:none}summary:after{content:"+";font-size:22px;color:var(--accent);transition:transform .25s}details[open] summary:after{transform:rotate(45deg)}
details p{padding:0 22px 20px;color:var(--ink-5);font-size:15px}
.cta{color:#fff;background:radial-gradient(60% 70% at 0% 0%,rgba(15,143,128,.5),transparent 60%),radial-gradient(50% 60% at 100% 100%,rgba(30,143,220,.35),transparent 60%),var(--navy)}
.cta-grid{display:grid;gap:36px;align-items:center}@media (min-width:900px){.cta-grid{grid-template-columns:1fr 440px}}
.cta h2{color:#fff}.cta .t p{color:rgba(255,255,255,.72);font-size:17px;margin-top:14px}.cta .fine{font-size:13.5px;margin-top:14px;color:rgba(255,255,255,.55)}
.form{background:var(--card);color:var(--ink);border-radius:22px;padding:26px;box-shadow:0 30px 70px -30px rgba(0,0,0,.7)}
.form h3{font-size:19px}.form .sub{font-size:13.5px;color:var(--ink-5);margin:4px 0 12px}
.form label{display:block;font-size:13px;font-weight:600;color:var(--label);margin:12px 0 5px}
.form input,.form textarea{width:100%;min-height:48px;padding:11px 13px;border-radius:11px;border:1px solid var(--line-2);background:var(--bg);font:400 16px 'Inter',sans-serif;color:var(--ink);transition:border-color .2s,box-shadow .2s}
.form input:focus,.form textarea:focus{outline:none;border-color:var(--teal-l);box-shadow:0 0 0 4px rgba(15,143,128,.2);background:var(--card)}
.form input::placeholder,.form textarea::placeholder{color:var(--ink-4);opacity:1}
.form input:-webkit-autofill,.form textarea:-webkit-autofill{-webkit-text-fill-color:var(--ink);box-shadow:0 0 0 1000px var(--bg) inset}
.form .err{color:var(--err);font-size:12.5px;margin-top:4px}
.form .ok{background:var(--teal-50);color:var(--teal-d);border-radius:12px;padding:12px 14px;font-size:14px;font-weight:600;margin-bottom:10px}
.form button{width:100%;margin-top:18px}
footer{background:#050f16;color:rgba(255,255,255,.62);padding:48px 0 30px;font-size:14px}
.fgrid2{display:grid;gap:28px}@media (min-width:760px){.fgrid2{grid-template-columns:1.4fr 1fr 1fr}}
footer img.logo{width:168px;max-width:100%;height:auto;aspect-ratio:960/313;margin:-8px 0 6px -1px}
footer h4{color:#fff;font-size:13px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:12px;font-family:'Inter'}
footer a:hover{color:#fff}footer li{margin-bottom:2px;list-style:none}footer li a{display:inline-flex;align-items:center;min-height:44px}.copy a{display:inline-flex;align-items:center;min-height:44px}footer ul{padding:0;margin:0}
.by{display:flex;align-items:center;gap:9px;margin-top:16px;min-height:44px;color:rgba(255,255,255,.8)}.by img{height:22px;width:22px;margin:0}
.copy{margin-top:34px;padding-top:20px;border-top:1px solid rgba(255,255,255,.08);display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font-size:13px}
.rv{opacity:0;transform:translateY(18px);transition:opacity .7s var(--ease),transform .7s var(--ease)}
.rv.in{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rv{opacity:1;transform:none}html{scroll-behavior:auto}.phone{transform:none}.slots div.pick{background:var(--teal);color:#fff;border-color:var(--teal)}}
@media (max-width:640px){.hdr .sws{display:none}}
/* ---- v2 landing: hero composition, benefits, visual cards, showcase, roles, devices, bands, sticky bar ---- */
.hero{padding-bottom:104px}
@media (min-width:980px){.hero{padding-bottom:128px}}
.micro{font-size:13px;color:rgba(255,255,255,.7);margin-top:14px}
.stage{min-height:420px;align-items:flex-start}
.phone{width:min(290px,100%)}
.hd{display:none}
@media (min-width:1100px){.stage{justify-content:flex-end;max-width:500px;margin-left:auto;width:100%}.hd{display:block;position:absolute;left:-52px;top:110px;z-index:3;width:226px;background:var(--card);color:var(--ink);border-radius:18px;padding:12px;box-shadow:0 30px 60px -24px rgba(0,0,0,.65),0 0 0 1px rgba(255,255,255,.08)}.t1{left:30px;bottom:-24px}}
.hd h4{font:600 12.5px 'Poppins';margin:0 0 8px;display:flex;justify-content:space-between;align-items:center}
.hd h4 i{font-style:normal;font:600 10px 'Inter';color:var(--accent);background:var(--teal-50);padding:2px 8px;border-radius:99px}
.hrow{display:flex;align-items:center;gap:8px;padding:7px 0;border-top:1px solid var(--line);font-size:11.5px}
.hrow:first-of-type{border-top:0}
.hrow>span:nth-child(2){flex:1;min-width:0;line-height:1.25}
.hrow b{display:block;font-weight:600;font-size:12px}.hrow small{color:var(--ink-4);font-size:10.5px}
.av{flex:none;width:28px;height:28px;border-radius:9px;display:grid;place-items:center;font:600 11px 'Poppins';color:#fff;background:linear-gradient(135deg,var(--teal-l),var(--blue))}
.av.c2{background:linear-gradient(135deg,#7c6cf0,#c26be0)}.av.c3{background:linear-gradient(135deg,#f2a516,#e5484d)}.av.c4{background:linear-gradient(135deg,#20b26b,#14a392)}
.bd{flex:none;font-size:10px;font-weight:700;padding:2px 8px;border-radius:99px;white-space:nowrap}
.bd.b{background:var(--blue-50);color:var(--blue)}.bd.w{background:#fdf1d6;color:#8a5a00}.bd.g{background:#dcf5e8;color:#127a49}.bd.r{background:#fde4e4;color:#b42f2f}
html[data-theme="dark"] .bd.w{background:#3a2c0c;color:#f6c65a}html[data-theme="dark"] .bd.g{background:#0f3324;color:#6fe0a6}html[data-theme="dark"] .bd.r{background:#3d1717;color:#ff9a9a}
.htrust{position:relative;margin-top:56px;padding-top:22px;border-top:1px solid rgba(255,255,255,.1)}
.htrust p{font-size:12.5px;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:12px}
.htrust ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:10px 26px}
.htrust li{display:flex;align-items:center;gap:9px;font-size:14px;color:rgba(255,255,255,.85);min-width:0}
.htrust li svg{flex:none;color:#4fe6d0}
/* benefits */
.bene{padding:0;margin-top:-64px;position:relative;z-index:5}
.bgrid{display:grid;gap:14px;grid-template-columns:1fr}
@media (min-width:600px){.bgrid{grid-template-columns:1fr 1fr}}@media (min-width:1000px){.bgrid{grid-template-columns:repeat(4,1fr)}}
.bc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:22px;box-shadow:var(--sh);min-width:0}
.bc .fi{margin-bottom:14px}
.bc h3{font-size:16.5px;margin-bottom:6px}.bc p{font-size:14px;color:var(--ink-5)}
.bc:nth-child(2) .fi,.bc:nth-child(4) .fi{background:var(--blue-50);color:var(--blue)}
.problem{padding-top:90px}
/* visual cards */
.vgrid{display:grid;gap:16px;grid-template-columns:1fr}
@media (min-width:640px){.vgrid{grid-template-columns:1fr 1fr}.vc.w2{grid-column:span 2}}
@media (min-width:1000px){.vgrid{grid-template-columns:repeat(12,1fr)}.vc{grid-column:span 4}.vc.w2{grid-column:span 7}.vc.w3{grid-column:span 5}}
.vc{display:flex;flex-direction:column;min-width:0;padding:22px}
.vc .vh{display:flex;gap:12px;align-items:center;margin-bottom:10px}.vc .vh .fi{margin:0;flex:none;width:42px;height:42px;border-radius:13px}
.vc h3{font-size:17px;margin:0}.vc>p{font-size:14.5px;color:var(--ink-5);margin-bottom:16px}
.vc:nth-child(3n+2) .fi{background:var(--teal-50);color:var(--accent)}.vc:nth-child(even) .fi{background:var(--blue-50);color:var(--blue)}
.vis{margin-top:auto;background:var(--bg);border:1px solid var(--line);border-radius:16px;padding:14px;font-size:12.5px;color:var(--ink);min-width:0;overflow:hidden}
.vis small{color:var(--ink-4);font-size:11px}
.vrow{display:flex;align-items:center;gap:10px;padding:8px 0;border-top:1px solid var(--line);min-width:0}
.vrow:first-child{border-top:0;padding-top:0}.vrow:last-child{padding-bottom:0}
.vrow>div{flex:1;min-width:0;line-height:1.3}.vrow b{display:block;font-weight:600;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.vrow time{font-weight:600;font-size:12px;color:var(--ink-5)}
.mdoc{display:flex;gap:10px;align-items:center;margin-bottom:10px}.mdoc b{font:600 13.5px 'Poppins'}
.mchips{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px}
.mchips span{font-size:10.5px;font-weight:600;padding:3px 9px;border-radius:99px;background:var(--teal-50);color:var(--teal-d)}
.mdays{display:flex;gap:6px;margin-bottom:8px}
.mdays div{flex:1;text-align:center;padding:6px 0;border-radius:10px;border:1.5px solid var(--line);background:var(--card);font-size:10px;color:var(--ink-4);font-weight:600}
.mdays div b{display:block;font:600 14px 'Poppins';color:var(--ink)}
.mdays div.on{background:var(--btn);border-color:var(--btn);color:rgba(255,255,255,.85)}.mdays div.on b{color:#fff}
.mslots{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:12px}
@media (min-width:1000px){.vc.w2 .mslots{grid-template-columns:repeat(6,1fr)}}
.mslots div{padding:7px 0;text-align:center;font-size:11.5px;font-weight:600;border-radius:9px;border:1.5px solid var(--line);background:var(--card)}
.mslots div.off{opacity:.4;text-decoration:line-through}.mslots div.pick{background:var(--btn);color:#fff;border-color:var(--btn)}
.mbtns{display:flex;gap:8px;flex-wrap:wrap}
.mbtn{flex:1 1 auto;display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:36px;padding:6px 12px;border-radius:10px;font-size:12px;font-weight:600;text-align:center;background:linear-gradient(180deg,var(--btn),var(--btn-d));color:#fff}
.mbtn.o{background:var(--card);color:var(--ink);border:1px solid var(--line-2)}
.mfield{display:flex;justify-content:space-between;gap:10px;align-items:center;padding:9px 11px;border-radius:10px;border:1px solid var(--line-2);background:var(--card);margin:6px 0 10px;font-weight:600}
.mpay{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0 12px}
.mpay span{padding:6px 10px;border-radius:99px;border:1.5px solid var(--line-2);background:var(--card);font-size:11px;font-weight:600;color:var(--ink-5)}
.mpay span.on{border-color:var(--btn);color:var(--accent);background:var(--teal-50)}
.tl{position:relative;margin:8px 0 0;padding:0 0 0 18px;list-style:none}
.tl:before{content:"";position:absolute;left:5px;top:6px;bottom:6px;width:2px;background:var(--line-2)}
.tl li{position:relative;padding:5px 0;display:flex;justify-content:space-between;gap:8px;min-width:0}
.tl li:before{content:"";position:absolute;left:-18px;top:11px;width:12px;height:12px;border-radius:50%;background:var(--card);border:2.5px solid var(--btn)}
.tl li b{font-weight:600;font-size:12.5px}
.mlab{font-size:11px;font-weight:700;color:var(--ink-4);text-transform:uppercase;letter-spacing:.05em;margin-top:8px}
.mfile{display:inline-flex;align-items:center;gap:7px;padding:6px 10px;border-radius:9px;border:1px dashed var(--line-2);background:var(--card);font-weight:600;font-size:11.5px;margin-top:4px;max-width:100%}
.mok{display:flex;gap:7px;align-items:center;margin-top:10px;font-size:11.5px;font-weight:600;color:var(--green)}
.mkpi{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px}
.mkpi div{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:9px 11px}
.mkpi small{display:block}.mkpi b{font:600 17px 'Poppins'}
.mbars{display:flex;align-items:flex-end;gap:6px;height:96px;padding:6px 2px 0;border-bottom:1px solid var(--line-2)}
.mbars span{flex:1;display:flex;align-items:flex-end;gap:2px;height:100%}
.mbars i{flex:1;border-radius:4px 4px 0 0;background:var(--btn)}.mbars i+i{background:#7cc4f2}
.mleg{display:flex;gap:14px;flex-wrap:wrap;margin-top:8px;font-size:11px;color:var(--ink-5)}
.mleg span:before{content:"";display:inline-block;width:9px;height:9px;border-radius:3px;background:var(--btn);margin-right:6px}.mleg span+span:before{background:#7cc4f2}
.mexp{display:flex;gap:6px;margin-top:10px;flex-wrap:wrap}.mexp span{font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:7px;border:1px solid var(--line-2);color:var(--ink-5);background:var(--card)}
.mwho{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:10px;background:var(--teal-50);color:var(--teal-d);font-weight:600;font-size:12px;margin-bottom:10px}
.mlock{opacity:.55}.mlock b{filter:blur(4px);user-select:none}
.mlock p{display:flex;gap:7px;align-items:center;font-size:11.5px;color:var(--ink-4);padding-top:8px;border-top:1px solid var(--line)}
/* band */
.cband{display:flex;flex-direction:column;gap:18px;align-items:flex-start;margin-top:36px;padding:26px;border-radius:22px;background:radial-gradient(60% 120% at 0% 0%,rgba(15,143,128,.45),transparent 60%),radial-gradient(50% 100% at 100% 100%,rgba(30,143,220,.32),transparent 60%),var(--navy);color:#fff}
.cband h3{color:#fff;font-size:clamp(20px,3vw,26px);max-width:520px}
.cband .acts{display:flex;gap:10px;flex-wrap:wrap}
.cband .btn{white-space:normal;text-align:center;height:auto;min-height:48px}
.cband small{display:block;margin-top:10px;font-size:12.5px;color:rgba(255,255,255,.62)}
@media (min-width:900px){.cband{flex-direction:row;align-items:center;justify-content:space-between;padding:30px 36px}}
.cband .btn-o{background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.25)}
/* showcase */
.show{color:#fff;position:relative;overflow:hidden;background:radial-gradient(60% 70% at 85% 20%,rgba(15,143,128,.4),transparent 60%),radial-gradient(50% 60% at 0% 100%,rgba(30,143,220,.28),transparent 60%),var(--navy)}
.show h2{color:#fff}.show .eyebrow{color:#4fe6d0}.show .eyebrow:before{background:#4fe6d0}
.show .txt>p{margin-top:14px;color:rgba(255,255,255,.72);font-size:17px}
.sfeat{display:grid;gap:14px;margin-top:26px}
.sfeat div{display:flex;gap:14px;align-items:flex-start}
.sfeat .si{flex:none;width:42px;height:42px;border-radius:13px;display:grid;place-items:center;background:rgba(79,230,208,.12);color:#4fe6d0}
.sfeat b{display:block;font:600 15.5px 'Poppins';color:#fff}.sfeat span{font-size:14px;color:rgba(255,255,255,.66)}
.docs{position:relative;min-height:380px;display:flex;align-items:center;justify-content:center}
.rx{position:relative;width:min(300px,78%);background:#fff;color:#16222b;border-radius:10px;padding:18px 18px 16px;box-shadow:0 40px 80px -30px rgba(0,0,0,.8);transform:rotate(-3deg);transition:transform .4s var(--ease);margin-right:70px;font-size:11px}
.rx .lh{display:flex;align-items:center;gap:9px;padding-bottom:10px;border-bottom:2px solid #0f8f80}
.rx .lh img{width:30px;height:30px;border-radius:8px}.rx .lh b{display:block;font:600 12.5px 'Poppins'}.rx .lh small{color:#667;font-size:9.5px}
.rx h5{margin:12px 0 4px;font:700 13px 'Poppins';color:#0b7468;letter-spacing:.02em}
.rx .l{height:7px;border-radius:4px;background:#e4eaee;margin:7px 0}.rx .l.s{width:62%}.rx .l.m{width:82%}
.rx .meta{display:flex;justify-content:space-between;color:#556;font-size:10.5px;margin-top:6px}
.rx .sig{margin-top:16px;display:flex;justify-content:space-between;align-items:flex-end;font-size:9.5px;color:#667}
.rx .sig svg{color:#16222b}
.pcard{position:absolute;right:0;bottom:12px;width:min(250px,68%);aspect-ratio:1.586;border-radius:16px;padding:14px;color:#fff;background:linear-gradient(135deg,#0c5854,#114a70);box-shadow:0 36px 60px -24px rgba(0,0,0,.85),0 0 0 1px rgba(255,255,255,.14);transform:rotate(4deg);transition:transform .4s var(--ease);display:flex;flex-direction:column;justify-content:space-between}
.pcard .t{display:flex;align-items:center;gap:8px;font:600 11.5px 'Poppins'}.pcard .t img{width:22px;height:22px;border-radius:6px}
.pcard .n{font:600 14px 'Poppins'}.pcard small{display:block;font-size:9.5px;color:rgba(255,255,255,.7)}
.pcard .qr{position:absolute;right:12px;bottom:12px;width:62px;height:62px;background:#fff;border-radius:8px;padding:5px}
.pcard .qr svg{width:100%;height:100%;display:block}
@media (hover:hover){.docs:hover .rx{transform:rotate(-1.5deg) translateY(-4px)}.docs:hover .pcard{transform:rotate(2deg) translateY(-4px)}}
@media (max-width:420px){.rx{margin-right:44px}.pcard{width:62%}}
/* roles */
.rgrid{display:grid;gap:16px}@media (min-width:640px){.rgrid{grid-template-columns:1fr 1fr}}@media (min-width:1000px){.rgrid{grid-template-columns:repeat(4,1fr)}}
.rc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:24px;min-width:0;transition:transform .3s var(--ease),box-shadow .3s var(--ease),border-color .3s}
.rc:hover{transform:translateY(-4px);box-shadow:var(--sh);border-color:var(--teal-100)}
.rc .fi{margin-bottom:14px}.rc:nth-child(even) .fi{background:var(--blue-50);color:var(--blue)}
.rc h3{font-size:18px}.rc>p{font-size:14px;color:var(--ink-5);margin:4px 0 14px}
.rc ul{list-style:none;margin:0;padding:0;display:grid;gap:9px;font-size:14px}
.rc li{padding-left:24px;position:relative}.rc li:before{content:"\2713";position:absolute;left:0;color:var(--accent);font-weight:700}
/* devices */
.devs{background:var(--bg)}
.dsplit{display:grid;gap:44px;align-items:center}@media (min-width:960px){.dsplit{grid-template-columns:.85fr 1.15fr}}
.dsplit .txt>p{margin-top:14px;color:var(--ink-5);font-size:17px}
.dlist{list-style:none;margin:22px 0 0;padding:0;display:grid;gap:10px;font-size:15px}.dlist li{padding-left:28px;position:relative}.dlist li:before{content:"\2713";position:absolute;left:0;color:var(--accent);font-weight:700}
.trio{position:relative;display:grid;grid-template-columns:1fr 1fr;gap:14px;align-items:end}
.trio img{width:100%;height:auto;border-radius:12px;border:1px solid var(--line-2);box-shadow:var(--sh);background:var(--card)}
.trio .d{grid-column:1/-1}
.trio .t img{border-radius:16px}.trio .p{justify-self:center;width:70%}.trio .p img{border-radius:20px}
@media (min-width:640px){.trio{display:block;padding-bottom:60px;min-height:0}.trio .d{width:84%}.trio .t{position:absolute;right:3%;bottom:0;width:34%}.trio .p{position:absolute;right:-1%;bottom:-18px;width:19%;z-index:2}}
/* sticky mobile bar */
.sbar{position:fixed;left:0;right:0;bottom:0;z-index:60;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 16px calc(10px + env(safe-area-inset-bottom));background:rgba(8,22,31,.96);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-top:1px solid rgba(255,255,255,.1);transform:translateY(110%);transition:transform .3s var(--ease)}
.sbar.on{transform:none}.sbar span{font-size:12.5px;color:rgba(255,255,255,.75);line-height:1.3;min-width:0}
.sbar .btn{height:46px;padding:0 18px;flex:none}
@media (min-width:760px){.sbar{display:none}}
@media (max-width:759px){body{padding-bottom:70px}}
@media (prefers-reduced-motion:reduce){.sbar{transition:none}.rx,.pcard{transition:none}}
</style>
</head>
<body>
<header class="hdr" id="hdr">
  <div class="wrap hdr-in">
    <a href="/" aria-label="{{ __('landing.nav.home') }}"><img class="logo" src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="129" height="42"></a>
    <nav class="nav" aria-label="{{ __('landing.nav.main') }}"><a href="#features">{{ __('landing.nav.features') }}</a><a href="#how">{{ __('landing.nav.how') }}</a><a href="#pricing">{{ __('landing.nav.pricing') }}</a><a href="#faq">{{ __('landing.nav.faq') }}</a></nav>
    <div class="hdr-cta">
      <button class="tbtn" id="theme-btn" type="button" data-label-dark="{{ __('app.theme.to_dark') }}" data-label-light="{{ __('app.theme.to_light') }}" aria-label="{{ __('app.theme.to_dark') }}" title="{{ __('app.theme.to_dark') }}" style="border:1px solid rgba(255,255,255,.18);background:transparent;color:#fff;border-radius:11px;display:inline-grid;place-items:center;cursor:pointer"><svg class="i-moon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg><svg class="i-sun" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg></button>
      <div class="sws">
        <details class="sw">
          <summary aria-label="{{ __('landing.nav.language') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>{{ Locales::ALL[$loc][1] }}</summary>
          <div class="swm">@foreach (Locales::ALL as $code => $row)<a href="{{ route('locale.set', $code) }}" hreflang="{{ $row[2] }}" lang="{{ $row[2] }}" @if ($code === $loc) class="cur" aria-current="true" @endif>{{ $row[0] }}</a>@endforeach</div>
        </details>
        <details class="sw">
          <summary aria-label="{{ __('landing.nav.currency') }}">{{ $cur }} {{ Currencies::symbol($cur) }}</summary>
          <div class="swm">@foreach (Currencies::codes() as $code)<a href="{{ route('currency.set', $code) }}" @if ($code === $cur) class="cur" aria-current="true" @endif>{{ $code }} {{ Currencies::symbol($code) }}</a>@endforeach</div>
        </details>
      </div>
      <a href="/login" class="btn btn-g">{{ __('landing.nav.login') }}</a>
      <a href="/signup" class="btn btn-p">{{ __('landing.nav.start_trial') }}</a>
      <button class="burger" id="burger" type="button" aria-label="{{ __('landing.nav.open_menu') }}" aria-expanded="false"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
  </div>
  <div class="mnav" id="mnav">
    <a href="/signup" class="mdemo">{{ __('landing.nav.start_trial') }}</a><a href="#demo">{{ __('landing.nav.demo') }}</a><a href="#features">{{ __('landing.nav.features') }}</a><a href="#how">{{ __('landing.nav.how') }}</a><a href="#pricing">{{ __('landing.nav.pricing') }}</a><a href="#faq">{{ __('landing.nav.faq') }}</a><a href="/login">{{ __('landing.nav.login') }}</a>
    <div class="mrow"><span>{{ __('landing.nav.language') }}</span><div>@foreach (Locales::ALL as $code => $row)<a href="{{ route('locale.set', $code) }}" hreflang="{{ $row[2] }}" lang="{{ $row[2] }}" @if ($code === $loc) class="cur" aria-current="true" @endif>{{ $row[0] }}</a>@endforeach</div></div>
    <div class="mrow"><span>{{ __('landing.nav.currency') }}</span><div>@foreach (Currencies::codes() as $code)<a href="{{ route('currency.set', $code) }}" @if ($code === $cur) class="cur" aria-current="true" @endif>{{ $code }} {{ Currencies::symbol($code) }}</a>@endforeach</div></div>
  </div>
</header>

<main>
<section class="hero">
  <span class="orb a"></span><span class="orb b"></span>
  <div class="wrap">
   <div class="hero-grid">
    <div>
      <span class="pill"><i></i> {{ __('landing.hero.pill') }}</span>
      <h1>{{ __('landing.hero.h1_a') }}<span>{{ __('landing.hero.h1_b') }}</span></h1>
      <p class="lead">{{ __('landing.hero.lead') }}</p>
      <div class="hero-btns"><a href="/signup" class="btn btn-p btn-lg">{{ __('landing.hero.btn_trial') }}</a><a href="#demo" class="btn btn-g btn-lg">{{ __('landing.hero.btn_demo') }}</a></div>
      <div class="hero-note"><span aria-hidden="true">&#9432;</span><span>{{ __('landing.hero.note', ['price' => $price['monthly']]) }}</span></div>
      <div class="ticks"><span>{{ __('landing.hero.tick1') }}</span><span>{{ __('landing.hero.tick2') }}</span><span>{{ __('landing.hero.tick3') }}</span></div>
      <p class="micro">{{ __('landing.hero2.micro') }}</p>
    </div>
    <div class="stage" aria-hidden="true">
      <div class="hd"><h4>{{ __('landing.hero2.appts_title') }} <i>{{ \App\Support\Fmt::dayMonth('2026-06-16') }}</i></h4>
        @foreach ([['M', 'Marco B.', '09:00', 'completed', 'g', ''], ['E', 'Elena V.', '09:20', 'checked_in', 'w', 'c2'], ['S', 'Sam K.', '09:40', 'booked', 'b', 'c3']] as [$ini, $nm, $tm, $st, $tone, $cc])
        <div class="hrow"><span class="av {{ $cc }}">{{ $ini }}</span><span><b>{{ $nm }}</b><small>{{ \App\Support\Fmt::time('2026-06-16 '.$tm) }}</small></span><span class="bd {{ $tone }}">{{ __('common.status.'.$st) }}</span></div>
        @endforeach
      </div>
      <div class="phone"><div class="scr">
        <div class="scr-top"><i></i><i></i><i></i><b>doclink.axcore.org/d/dr-sara-rossi</b></div>
        <div class="dr"><span class="ph">S</span><div><b>Dr. Sara Rossi</b><small>{{ __('landing.mock.role') }}</small><small>{{ __('landing.mock.langs') }}</small></div></div>
        <div class="chips"><span>{{ __('landing.mock.chip_clinic') }}</span><span>{{ __('landing.mock.chip_online') }}</span><span>{{ __('landing.mock.chip_slots') }}</span></div>
        <div class="days"><div>{{ \App\Support\Fmt::weekday($mockDay) }}<b>15</b></div><div class="on">{{ \App\Support\Fmt::weekday($mockDay->copy()->addDay()) }}<b>16</b></div><div>{{ \App\Support\Fmt::weekday($mockDay->copy()->addDays(2)) }}<b>17</b></div><div>{{ \App\Support\Fmt::weekday($mockDay->copy()->addDays(3)) }}<b>18</b></div></div>
        <div class="slots"><div>{{ \App\Support\Fmt::time('2026-06-16 09:00') }}</div><div class="off">{{ \App\Support\Fmt::time('2026-06-16 09:20') }}</div><div>{{ \App\Support\Fmt::time('2026-06-16 09:40') }}</div><div>{{ \App\Support\Fmt::time('2026-06-16 10:00') }}</div><div class="pick">{{ \App\Support\Fmt::time('2026-06-16 10:20') }}</div><div class="off">{{ \App\Support\Fmt::time('2026-06-16 10:40') }}</div></div>
        <div class="book">{{ __('landing.mock.book') }}</div>
      </div></div>
      <div class="toast t1"><span class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span><div><b>{{ __('landing.mock.toast1_title') }}</b><small>{{ __('landing.mock.toast1_sub', ['when' => $mockWhen]) }}</small></div></div>
      <div class="toast t2"><span class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span><div><b>{{ __('landing.mock.toast2_title') }}</b><small>{{ __('landing.mock.toast2_sub') }}</small></div></div>
    </div>
   </div>
   <div class="htrust"><p>{{ __('landing.hero2.trust_label') }}</p><ul>
     @foreach ([['t1', 'cal'], ['t2', 'file'], ['t3', 'users'], ['t4', 'globe']] as [$tk, $ti])<li>{!! $svg($ti, 18) !!}<span>{{ __('landing.hero2.'.$tk) }}</span></li>@endforeach
   </ul></div>
  </div>
</section>

<section class="bene" aria-label="{{ __('landing.hero2.trust_label') }}">
  <div class="wrap bgrid">
    @foreach ([['b1', 'link'], ['b2', 'file'], ['b3', 'shield'], ['b4', 'zap']] as [$bk, $bi])
    <div class="bc rv"><div class="fi">{!! $svg($bi) !!}</div><h3>{{ __('landing.bene.'.$bk.'_t') }}</h3><p>{{ __('landing.bene.'.$bk.'_p') }}</p></div>
    @endforeach
  </div>
</section>

<section class="problem">
  <div class="wrap split">
    <div class="rv">
      <span class="eyebrow">{{ __('landing.problem.eyebrow') }}</span>
      <h2 style="margin-top:12px">{{ __('landing.problem.title') }}</h2>
      <p>{{ __('landing.problem.text') }}</p>
    </div>
    <div class="vs rv">
      <div class="bad"><h4>{{ __('landing.problem.without') }}</h4><ul><li>{{ __('landing.problem.b1') }}</li><li>{{ __('landing.problem.b2') }}</li><li>{{ __('landing.problem.b3') }}</li><li>{{ __('landing.problem.b4') }}</li></ul></div>
      <div class="good"><h4>{{ __('landing.problem.with') }}</h4><ul><li>{{ __('landing.problem.g1') }}</li><li>{{ __('landing.problem.g2') }}</li><li>{{ __('landing.problem.g3') }}</li><li>{{ __('landing.problem.g4') }}</li></ul></div>
    </div>
  </div>
</section>

<section class="feats" id="features">
  <div class="wrap">
    <div class="sh rv"><span class="eyebrow">{{ __('landing.vf.eyebrow') }}</span><h2>{{ __('landing.vf.title') }}</h2><p>{{ __('landing.vf.sub') }}</p></div>
    <div class="vgrid">
      <article class="fc vc w2 rv">
        <div class="vh"><div class="fi">{!! $svg('cal') !!}</div><h3>{{ __('landing.vf.c1_t') }}</h3></div>
        <p>{{ __('landing.vf.c1_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c1_t') }}">
          <div class="mdoc"><span class="av">S</span><div><b>Dr. Sara Rossi</b><br><small>{{ __('landing.mock.role') }}</small></div></div>
          <div class="mchips"><span>{{ __('landing.mock.chip_clinic') }}</span><span>{{ __('landing.mock.chip_online') }}</span><span>{{ __('landing.mock.chip_slots') }}</span></div>
          <div class="mdays"><div>{{ \App\Support\Fmt::weekday($mockDay) }}<b>15</b></div><div class="on">{{ \App\Support\Fmt::weekday($mockDay->copy()->addDay()) }}<b>16</b></div><div>{{ \App\Support\Fmt::weekday($mockDay->copy()->addDays(2)) }}<b>17</b></div><div>{{ \App\Support\Fmt::weekday($mockDay->copy()->addDays(3)) }}<b>18</b></div></div>
          <div class="mslots"><div>{{ \App\Support\Fmt::time('2026-06-16 09:00') }}</div><div class="off">{{ \App\Support\Fmt::time('2026-06-16 09:20') }}</div><div>{{ \App\Support\Fmt::time('2026-06-16 09:40') }}</div><div>{{ \App\Support\Fmt::time('2026-06-16 10:00') }}</div><div class="pick">{{ \App\Support\Fmt::time('2026-06-16 10:20') }}</div><div class="off">{{ \App\Support\Fmt::time('2026-06-16 10:40') }}</div></div>
          <div class="mbtns"><span class="mbtn">{{ __('landing.mock.book') }}</span><span class="mbtn o">{!! $svg('cal', 14) !!} {{ __('landing.mk.add_cal') }}</span></div>
        </div>
      </article>
      <article class="fc vc w3 rv">
        <div class="vh"><div class="fi">{!! $svg('list') !!}</div><h3>{{ __('landing.vf.c2_t') }}</h3></div>
        <p>{{ __('landing.vf.c2_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c2_t') }}">
          @foreach ([['M', 'Marco B.', '09:00', 'completed', 'g', ''], ['E', 'Elena V.', '09:20', 'checked_in', 'w', 'c2'], ['S', 'Sam K.', '09:40', 'booked', 'b', 'c3'], ['A', 'Anna L.', '10:00', 'cancelled', 'r', 'c4']] as [$ini, $nm, $tm, $st, $tone, $cc])
          <div class="vrow"><span class="av {{ $cc }}">{{ $ini }}</span><div><b>{{ $nm }}</b><small>{{ \App\Support\Fmt::time('2026-06-16 '.$tm) }}</small></div><span class="bd {{ $tone }}">{{ __('common.status.'.$st) }}</span></div>
          @endforeach
        </div>
      </article>
      <article class="fc vc rv">
        <div class="vh"><div class="fi">{!! $svg('card') !!}</div><h3>{{ __('landing.vf.c3_t') }}</h3></div>
        <p>{{ __('landing.vf.c3_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c3_t') }}">
          <div class="vrow"><span class="av c2">E</span><div><b>Elena V.</b><small>{{ \App\Support\Fmt::time('2026-06-16 09:20') }}</small></div><span class="bd w">{{ __('landing.mk.waiting_now') }}</span></div>
          <div class="mlab">{{ __('landing.mk.fee') }}</div><div class="mfield"><span>{{ \App\Support\Fmt::number(40, 2) }}</span></div>
          <div class="mlab">{{ __('landing.mk.method') }}</div>
          <div class="mpay"><span class="on">{{ __('common.method.cash') }}</span><span>{{ __('common.method.card') }}</span><span>{{ __('common.method.bank_transfer') }}</span></div>
          <div class="mbtns"><span class="mbtn">{{ __('landing.mk.checkin_pay') }}</span></div>
        </div>
      </article>
      <article class="fc vc rv">
        <div class="vh"><div class="fi">{!! $svg('users') !!}</div><h3>{{ __('landing.vf.c4_t') }}</h3></div>
        <p>{{ __('landing.vf.c4_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c4_t') }}">
          <div class="vrow"><span class="av c2">E</span><div><b>Elena V.</b><small>{{ __('landing.mk.phone') }} +39 ••• ••• 4821</small></div></div>
          <ul class="tl">
            <li><b>{{ __('landing.mk.v3') }}</b><small>{{ \App\Support\Fmt::dayMonth('2026-06-16') }}</small></li>
            <li><b>{{ __('landing.mk.v2') }}</b><small>{{ \App\Support\Fmt::dayMonth('2026-05-12') }}</small></li>
            <li><b>{{ __('landing.mk.v1') }}</b><small>{{ \App\Support\Fmt::dayMonth('2026-03-03') }}</small></li>
          </ul>
        </div>
      </article>
      <article class="fc vc rv">
        <div class="vh"><div class="fi">{!! $svg('file') !!}</div><h3>{{ __('landing.vf.c5_t') }}</h3></div>
        <p>{{ __('landing.vf.c5_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c5_t') }}">
          <div class="mlab" style="margin-top:0">{{ __('landing.mk.diag') }}</div><div class="mfield"><span>{{ __('landing.mk.diag_v') }}</span></div>
          <div class="mlab">{{ __('landing.mk.meds') }}</div><div class="mpay"><span class="on">Amoxicillin 500 mg</span><span class="on">Ibuprofen 400 mg</span></div>
          <div class="mlab">{{ __('landing.mk.lab') }}</div><span class="mfile">{!! $svg('file', 15) !!} {{ __('landing.mk.lab_f') }}</span>
          <div class="mok">{!! $svg('check', 15) !!} {{ __('landing.mk.rx_sent') }}</div>
        </div>
      </article>
      <article class="fc vc w2 rv">
        <div class="vh"><div class="fi">{!! $svg('chart') !!}</div><h3>{{ __('landing.vf.c6_t') }}</h3></div>
        <p>{{ __('landing.vf.c6_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c6_t') }}">
          <div class="mkpi"><div><small>{{ __('landing.mk.income') }}</small><b>{{ \App\Support\Fmt::number(12480) }}</b></div><div><small>{{ __('landing.mk.expenses') }}</small><b>{{ \App\Support\Fmt::number(4310) }}</b></div></div>
          <div class="mbars">@foreach ([[48, 30], [56, 34], [52, 28], [66, 36], [72, 34], [64, 40], [84, 38]] as [$in, $ex])<span><i style="height:{{ $in }}%"></i><i style="height:{{ $ex }}%"></i></span>@endforeach</div>
          <div class="mleg"><span>{{ __('landing.mk.income') }}</span><span>{{ __('landing.mk.expenses') }}</span></div>
          <div class="mexp"><span>CSV</span><span>PDF</span><span>Print</span></div>
        </div>
      </article>
      <article class="fc vc w3 rv">
        <div class="vh"><div class="fi">{!! $svg('shield') !!}</div><h3>{{ __('landing.vf.c7_t') }}</h3></div>
        <p>{{ __('landing.vf.c7_p') }}</p>
        <div class="vis" role="img" aria-label="{{ __('landing.vf.c7_t') }}">
          <div class="mwho">{!! $svg('user', 16) !!} {{ __('landing.mk.signed_as') }}</div>
          <div class="mlab" style="margin:0 0 6px">{{ __('landing.mk.mine') }}</div>
          <div class="vrow"><span class="av">M</span><div><b>Marco B.</b><small>{{ \App\Support\Fmt::time('2026-06-16 09:00') }}</small></div></div>
          <div class="vrow"><span class="av c3">S</span><div><b>Sam K.</b><small>{{ \App\Support\Fmt::time('2026-06-16 09:40') }}</small></div></div>
          <div class="mlock"><div class="vrow"><span class="av c4">J</span><div><b>Julia Moretti</b></div></div><p>{!! $svg('lock', 14) !!} {{ __('landing.mk.hidden') }}</p></div>
        </div>
      </article>
    </div>
    @include('partials.landing-band', ['k' => 'b1'])
  </div>
</section>

<section class="show" id="showcase">
  <div class="wrap split">
    <div class="txt rv">
      <span class="eyebrow">{{ __('landing.show.eyebrow') }}</span>
      <h2 style="margin-top:12px">{{ __('landing.show.title') }}</h2>
      <p>{{ __('landing.show.text') }}</p>
      <div class="sfeat">
        @foreach ([['p1', 'file'], ['p2', 'mail'], ['p3', 'qr']] as [$pk, $pi])
        <div><span class="si">{!! $svg($pi, 20) !!}</span><p><b>{{ __('landing.show.'.$pk.'_t') }}</b><span>{{ __('landing.show.'.$pk.'_p') }}</span></p></div>
        @endforeach
      </div>
    </div>
    <div class="docs rv" role="img" aria-label="{{ __('landing.show.rx') }} / {{ __('landing.show.card') }}">
      <div class="rx" aria-hidden="true">
        <div class="lh"><img src="/assets/brand/apple-touch-icon.png" alt="" width="30" height="30" loading="lazy"><div><b>{{ __('landing.show.letterhead') }}</b><small>Via Roma 1 · +39 000 000 0000</small></div></div>
        <h5>{{ __('landing.show.rx') }}</h5>
        <div class="meta"><span>{{ __('landing.show.rx_patient') }}: Elena V.</span><span>{{ \App\Support\Fmt::date('2026-06-16') }}</span></div>
        <div class="l"></div><div class="l m"></div><div class="l s"></div>
        <div class="l m"></div><div class="l s"></div>
        <div class="sig"><span>{{ __('landing.show.rx_doc') }}<br>{{ __('landing.show.rx_sig') }}</span><svg width="70" height="26" viewBox="0 0 70 26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 18c6-14 10-14 8-4s4 8 9-2 6 6 12-4c3-5 5 3 9 0s6-4 10 0 8 2 11-3"/></svg></div>
      </div>
      <div class="pcard" aria-hidden="true">
        <div class="t"><img src="/assets/brand/apple-touch-icon.png" alt="" width="22" height="22" loading="lazy">{{ __('landing.show.letterhead') }}</div>
        <div><small>{{ __('landing.show.card') }}</small><div class="n">Elena V.</div><small>{{ __('landing.show.card_id') }} DL-0421</small></div>
        <div class="qr"><svg viewBox="0 0 {{ $qrN }} {{ $qrN }}" shape-rendering="crispEdges" fill="#0b1a24">{!! $qr !!}</svg></div>
      </div>
    </div>
  </div>
</section>

<section id="roles">
  <div class="wrap">
    <div class="sh rv"><span class="eyebrow">{{ __('landing.roles.eyebrow') }}</span><h2>{{ __('landing.roles.title') }}</h2><p>{{ __('landing.roles.sub') }}</p></div>
    <div class="rgrid">
      @foreach ([['owner', 'o', 'brief', 'o'], ['reception', 'r', 'clip', 'r'], ['doctor', 'd', 'steth', 'd'], ['patient', 'p', 'user', 'p']] as [$rk, $rp, $ri])
      <article class="rc rv"><div class="fi">{!! $svg($ri) !!}</div><h3>{{ __('landing.roles.'.$rk) }}</h3><p>{{ __('landing.roles.'.$rk.'_s') }}</p><ul><li>{{ __('landing.roles.'.$rp.'1') }}</li><li>{{ __('landing.roles.'.$rp.'2') }}</li><li>{{ __('landing.roles.'.$rp.'3') }}</li></ul></article>
      @endforeach
    </div>
    @include('partials.landing-band', ['k' => 'b2'])
  </div>
</section>

<section class="devs" id="devices">
  <div class="wrap dsplit">
    <div class="txt rv">
      <span class="eyebrow">{{ __('landing.dev.eyebrow') }}</span>
      <h2 style="margin-top:12px">{{ __('landing.dev.title') }}</h2>
      <p>{{ __('landing.dev.text') }}</p>
      <ul class="dlist"><li>{{ __('landing.dev.d1') }}</li><li>{{ __('landing.dev.d2') }}</li><li>{{ __('landing.dev.d3') }}</li></ul>
    </div>
    <div class="trio rv">
      <div class="d"><img src="/assets/landing/doclink-dashboard.webp" alt="{{ __('landing.dev.alt_desktop') }}" width="1280" height="800" loading="lazy" decoding="async"></div>
      <div class="t"><img src="/assets/landing/doclink-tablet.webp" alt="{{ __('landing.dev.alt_tablet') }}" width="820" height="1180" loading="lazy" decoding="async"></div>
      <div class="p"><img src="/assets/landing/doclink-mobile.webp" alt="{{ __('landing.dev.alt_phone') }}" width="780" height="1688" loading="lazy" decoding="async"></div>
    </div>
  </div>
</section>

<section id="how">
  <div class="wrap">
    <div class="sh rv"><span class="eyebrow">{{ __('landing.how.eyebrow') }}</span><h2>{{ __('landing.how.title') }}</h2></div>
    <div class="steps">
      @foreach ([1, 2, 3, 4] as $n)
      <div class="step rv"><h3>{{ __('landing.how.s'.$n.'_t') }}</h3><p>{{ __('landing.how.s'.$n.'_p') }}</p></div>
      @endforeach
    </div>
    @include('partials.landing-band', ['k' => 'b3'])
  </div>
</section>

<section class="price-wrap" id="pricing">
  <div class="wrap">
    <div class="sh rv"><span class="eyebrow">{{ __('landing.pricing.eyebrow') }}</span><h2>{{ __('landing.pricing.title') }}</h2><p>{{ __('landing.pricing.sub') }}</p></div>
    <div class="pgrid">
      <div class="pc rv"><h3>{{ __('landing.pricing.monthly') }}</h3><div class="amt">{{ $price['monthly'] }}<small>{{ __('landing.pricing.per_month') }}</small></div><p>{{ __('landing.pricing.monthly_desc') }}</p>
        <ul><li>{{ __('landing.pricing.i1') }}</li><li>{{ __('landing.pricing.i2') }}</li><li>{{ __('landing.pricing.i3') }}</li><li>{{ __('landing.pricing.i4') }}</li></ul><p class="ptrial">{{ __('landing.pricing.trial_note') }}</p><a href="/signup" class="btn btn-o btn-block" style="width:100%">{{ __('landing.hero.btn_trial') }}</a></div>
      <div class="pc best rv"><span class="rib">{{ __('landing.pricing.best') }}</span><h3>{{ __('landing.pricing.yearly') }}</h3><div class="amt">{{ $price['yearly'] }}<small>{{ __('landing.pricing.per_year') }}</small></div><p>{{ __('landing.pricing.yearly_desc') }}</p>
        <ul><li>{{ __('landing.pricing.i1') }}</li><li>{{ __('landing.pricing.i2') }}</li><li>{{ __('landing.pricing.i3') }}</li><li>{{ __('landing.pricing.i4') }}</li></ul><p class="ptrial">{{ __('landing.pricing.trial_note') }}</p><a href="/signup" class="btn btn-p" style="width:100%">{{ __('landing.hero.btn_trial') }}</a></div>
    </div>
    <p class="pnote">{{ __('landing.pricing.billing_note') }}</p>
    <p class="pnote" style="margin-top:12px"><strong>{{ __('landing.pricing.no_trial') }}</strong>{{ __('landing.pricing.no_trial_text') }}</p>
  </div>
</section>

<section id="faq">
  <div class="wrap">
    <div class="sh rv"><span class="eyebrow">{{ __('landing.faq.eyebrow') }}</span><h2>{{ __('landing.faq.title') }}</h2></div>
    <div class="faq rv">
      @foreach (range(1, 10) as $n)
      <details><summary>{{ __('landing.faq.q'.$n) }}</summary><p>{{ __('landing.faq.a'.$n) }}</p></details>
      @endforeach
    </div>
  </div>
</section>

<section class="cta" id="demo" @if (session('status') || $errors->any()) data-goto="demo" @endif>
  <div class="wrap cta-grid">
    <div class="t rv">
      <h2>{{ __('landing.cta.title') }}</h2>
      <p>{{ __('landing.cta.text') }}</p>
      <p class="fine">{{ __('landing.cta.fine') }}</p>
    </div>
    <form class="form rv" method="POST" action="{{ route('demo-requests.store') }}" novalidate>
      @csrf
      <h3>{{ __('landing.form.title') }}</h3>
      <p class="sub">{{ __('landing.form.sub') }}</p>
      @if (session('status'))
        <div class="ok" role="status">{{ __('landing.form.ok') }}</div>
      @endif
      <label for="d_name">{{ __('landing.form.name') }}</label>
      <input id="d_name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
      @error('name')<div class="err">{{ $message }}</div>@enderror
      <label for="d_clinic">{{ __('landing.form.clinic') }}</label>
      <input id="d_clinic" type="text" name="clinic_name" value="{{ old('clinic_name') }}" required>
      @error('clinic_name')<div class="err">{{ $message }}</div>@enderror
      <label for="d_email">{{ __('landing.form.email') }}</label>
      <input id="d_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
      @error('email')<div class="err">{{ $message }}</div>@enderror
      <label for="d_phone">{{ __('landing.form.phone') }}</label>
      <input id="d_phone" type="tel" inputmode="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel">
      <label for="d_msg">{{ __('landing.form.message') }}</label>
      <textarea id="d_msg" name="message" rows="3">{{ old('message') }}</textarea>
      <button type="submit" class="btn btn-p btn-lg">{{ __('landing.form.submit') }}</button>
    </form>
  </div>
</section>
</main>

<footer>
  <div class="wrap">
    <div class="fgrid2">
      <div><img class="logo" src="/assets/brand/doclink-logo-white.png" alt="Doclink" width="960" height="313" loading="lazy"><p style="max-width:340px">{{ __('landing.footer.tagline') }}</p>
        <a class="by" href="https://axcore.org" target="_blank" rel="noopener"><img src="/assets/brand/axcore-mark-white.png" alt="" width="22" height="22"><span>{{ __('landing.footer.built_by') }}</span></a></div>
      <div><h4>{{ __('landing.footer.product') }}</h4><ul><li><a href="/signup">{{ __('landing.nav.start_trial') }}</a></li><li><a href="#features">{{ __('landing.nav.features') }}</a></li><li><a href="#pricing">{{ __('landing.nav.pricing') }}</a></li><li><a href="#faq">{{ __('landing.nav.faq') }}</a></li><li><a href="/login">{{ __('landing.nav.login') }}</a></li><li><a href="https://axcore.org/doclink/" target="_blank" rel="noopener">{{ __('landing.footer.product_page') }}</a></li></ul></div>
      <div><h4>{{ __('landing.footer.contact') }}</h4><ul><li><a href="mailto:mail@axcore.org">mail@axcore.org</a></li><li><a href="https://wa.me/393522011812" target="_blank" rel="noopener">{{ __('landing.footer.whatsapp') }}</a></li><li><a href="https://axcore.org" target="_blank" rel="noopener">axcore.org</a></li></ul></div>
    </div>
    <div class="copy"><span>&copy; {{ date('Y') }} {{ __('landing.footer.copyright') }}</span><span><a href="https://axcore.org/privacy-policy/" target="_blank" rel="noopener">{{ __('landing.footer.privacy') }}</a> &nbsp;&middot;&nbsp; <a href="https://axcore.org/terms-conditions/" target="_blank" rel="noopener">{{ __('landing.footer.terms') }}</a> &nbsp;&middot;&nbsp; <a href="https://db-ip.com" target="_blank" rel="noopener">{{ __('landing.footer.geo_credit') }}</a></span></div>
  </div>
</footer>

<div class="sbar" id="sbar"><span>{{ __('landing.sticky.text') }}</span><a href="/signup" class="btn btn-p">{{ __('landing.nav.start_trial') }}</a></div>

<script type="application/ld+json">{!! json_encode($ldApp, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($ldFaqDoc, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($ldOrg, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($ldCrumb, $jsonFlags) !!}</script>
<script>
(function () {
  var h = document.getElementById('hdr'), b = document.getElementById('burger'), m = document.getElementById('mnav');
  var sb = document.getElementById('sbar');
  function s() { h.classList.toggle('sc', window.scrollY > 20); if (sb) sb.classList.toggle('on', window.scrollY > 520); }
  window.addEventListener('scroll', s, { passive: true }); s();
  b.addEventListener('click', function () { var o = m.classList.toggle('open'); b.setAttribute('aria-expanded', o ? 'true' : 'false'); });
  [].forEach.call(m.querySelectorAll('a[href^="#"]'), function (a) { a.addEventListener('click', function () { m.classList.remove('open'); b.setAttribute('aria-expanded', 'false'); }); });
  var sw = document.querySelectorAll('.sw');
  document.addEventListener('click', function (e) { [].forEach.call(sw, function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); }); });
  [].forEach.call(sw, function (d) { d.addEventListener('toggle', function () { if (d.open) [].forEach.call(sw, function (o) { if (o !== d) o.removeAttribute('open'); }); }); });
  var els = document.querySelectorAll('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
    [].forEach.call(els, function (e, i) { e.style.transitionDelay = ((i % 3) * 70) + 'ms'; io.observe(e); });
  } else { [].forEach.call(els, function (e) { e.classList.add('in'); }); }
  var tb = document.getElementById('theme-btn');
  function paintTheme() { var dark = document.documentElement.getAttribute('data-theme') === 'dark', l = dark ? tb.dataset.labelLight : tb.dataset.labelDark; tb.setAttribute('aria-label', l); tb.setAttribute('title', l); tb.setAttribute('aria-pressed', dark ? 'true' : 'false'); var m = document.querySelector('meta[name="theme-color"]'); if (m) m.setAttribute('content', dark ? '#050f16' : '#08161f'); }
  tb.addEventListener('click', function () { var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'; try { localStorage.setItem('axcore-theme', next); } catch (e) {} document.documentElement.setAttribute('data-theme', next); document.documentElement.setAttribute('data-theme-pref', next); document.documentElement.style.colorScheme = next; paintTheme(); });
  paintTheme();
  var g = document.querySelector('[data-goto]'); if (g) { setTimeout(function () { g.scrollIntoView(); }, 50); }
})();
</script>
<script src="https://axcore.org/wp-content/plugins/axcore-sales-bot/assets/axb-widget.js" data-axb-rest="https://axcore.org/wp-json/axcore-bot/v1/" data-axb-product="doclink" data-axb-name="Doclink assistant" defer></script>
</body>
</html>

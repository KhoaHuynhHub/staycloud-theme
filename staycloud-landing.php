<?php

/**
 * Template Name: StayCloud Landing
 * Description: Landing page chính của StayCloud – SPA embed mode (Hướng 1)
 *
 * @package StayCloud
 */

if (! defined('ABSPATH')) {
  exit;
}

// ── Helper: lấy SCF field với fallback ─────────────────────────────────────
function sc_field($name, $default = '')
{
  if (! function_exists('get_field')) {
    return $default;
  }
  $val = get_field($name);
  return ($val !== null && $val !== '' && $val !== false) ? $val : $default;
}

// ── Biến dùng chung trên toàn template ─────────────────────────────────────
$sc_logo_url       = sc_field('sc_logo_url', '');
$sc_hotline        = sc_field('sc_hotline', '0919 601 909');
$sc_hotline_href   = sc_field('sc_hotline_href', '0919601909');
$sc_email          = sc_field('sc_email', 'support@staycloud.vn');
$sc_address        = sc_field('sc_address', 'Tầng 10, Saigon Trade Center, 37 Tôn Đức Thắng, Q.1, TP.HCM');
$sc_zalo_url       = sc_field('sc_zalo_url', 'https://zalo.me/0919601909');
$sc_messenger_url  = sc_field('sc_messenger_url', 'https://m.me/');
$sc_hero_title     = sc_field('sc_hero_title', 'Phần mềm quản lý lưu trú chuyên nghiệp');
$sc_hero_subtitle  = sc_field('sc_hero_subtitle', 'Chuẩn hóa vận hành, an toàn pháp lý, phát triển bền vững cho mọi mô hình lưu trú tại Việt Nam.');
$sc_cta_primary    = sc_field('sc_cta_primary_text', 'Dùng thử miễn phí');
$sc_price_basic    = sc_field('sc_price_basic', '199.000');
$sc_price_pro      = sc_field('sc_price_pro', '399.000');
$sc_price_premium  = sc_field('sc_price_premium', '799.000');
$sc_mst            = sc_field('sc_mst', '0123456789');
$sc_copyright_year = sc_field('sc_copyright_year', date('Y'));
$sc_uploads_url    = content_url('uploads/2026/04');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,400&display=swap"
    rel="stylesheet">
  <style>
    :root {
      /* ── Brand core (from logo) ── */
      --sky: #0092D1;
      --sky-dark: #0079B8;
      --sky-deep: #005A8A;
      --sky-light: #E0F4FD;
      --sky-mid: #BAE8FA;
      --orange: #F0A014;
      --orange-dark: #D4880A;
      --orange-light: #FFF0D0;

      /* ── Light surface palette ── */
      --navy: #F4F8FF;
      /* page background: icy white-blue */
      --navy-mid: #FFFFFF;
      /* card background: pure white */
      --navy-light: #EAF4FB;
      /* subtle surface: sky-tinted */

      /* ── Text ── */
      --white: #0F2133;
      /* primary text: deep navy (replaces white) */
      --slate-light: #3A5570;
      /* secondary text */
      --slate: #7A98B2;
      /* muted text */

      /* ── Functional ── */
      --green: #059669;
      --red: #DC2626;

      /* ── Borders ── */
      --border: rgba(0, 146, 209, 0.25);
      --border-sub: rgba(0, 146, 209, 0.12);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Lexend', sans-serif;
      background: var(--navy);
      color: var(--white);
      overflow-x: hidden;
      font-size: 16px;
      line-height: 1.65;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 0;
      opacity: 0.08;
    }

    h1,
    h2,
    h3 {
      font-family: 'Fraunces', serif;
      font-weight: 600;
      line-height: 1.15;
    }

    .sky {
      color: var(--sky);
    }

    .orange {
      color: var(--orange);
    }

    .slate-c {
      color: var(--slate);
    }

    nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      padding: 0.9rem max(1.5rem, calc((100vw - 1200px) / 2 + 1.5rem));
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--border-sub);
      box-shadow: 0 1px 12px rgba(0, 146, 209, 0.1);
      transition: background 0.3s;
    }

    .nav-logo {
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 0;
      list-style: none;
    }

    .nav-item {
      position: relative;
    }

    .nav-item>a {
      color: var(--slate);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 500;
      padding: 0.5rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      transition: color 0.2s;
      white-space: nowrap;
    }

    .nav-item>a:hover {
      color: var(--sky);
    }

    .nav-item>a svg {
      transition: transform 0.2s;
    }

    .nav-item:hover>a svg {
      transform: rotate(180deg);
    }

    .dropdown {
      position: absolute;
      top: calc(100% + 4px);
      left: 0;
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.15);
      border-radius: 10px;
      padding: 0.5rem;
      min-width: 230px;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px);
      transition: all 0.2s;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
      z-index: 200;
    }

    .nav-item:hover .dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown a {
      display: block;
      padding: 0.5rem 0.75rem;
      border-radius: 6px;
      color: var(--white);
      text-decoration: none;
      font-size: 0.83rem;
      transition: all 0.15s;
    }

    .dropdown a:hover {
      background: rgba(14, 165, 233, 0.1);
      color: var(--sky);
    }

    .nav-cta {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      padding: 0.6rem 1.4rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.875rem;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.2s;
      box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);
    }

    .nav-cta:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.45);
    }

    .hero {
      min-height: 100vh;
      padding: 7rem 2rem 4rem;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      background: linear-gradient(160deg, #E8F6FD 0%, #F4F8FF 50%, #FFFFFF 100%);
    }

    .hero-grid-bg {
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(0, 146, 209, 0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 146, 209, 0.08) 1px, transparent 1px);
      background-size: 52px 52px;
      mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, black 20%, transparent 100%);
    }

    .hero-glow {
      position: absolute;
      width: 700px;
      height: 500px;
      background: radial-gradient(ellipse, rgba(0, 146, 209, 0.15) 0%, transparent 70%);
      top: 40%;
      left: 50%;
      transform: translate(-50%, -60%);
      pointer-events: none;
    }

    .hero-content {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(0, 146, 209, 0.08);
      border: 1px solid var(--border);
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      font-size: 0.78rem;
      color: var(--sky-dark);
      margin-bottom: 1.4rem;
      animation: fadeUp 0.5s ease both;
    }

    .badge-pulse {
      width: 6px;
      height: 6px;
      background: var(--green);
      border-radius: 50%;
      animation: pulse 2s infinite;
    }

    .hero-title {
      font-size: clamp(2.2rem, 4.5vw, 3.6rem);
      margin-bottom: 1.2rem;
      animation: fadeUp 0.5s 0.08s ease both;
      opacity: 0;
    }

    .hero-sub {
      color: var(--slate);
      font-size: 1rem;
      margin-bottom: 1rem;
      max-width: 500px;
      animation: fadeUp 0.5s 0.16s ease both;
      opacity: 0;
    }

    .hero-tagline {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 2rem;
      animation: fadeUp 0.5s 0.22s ease both;
      opacity: 0;
    }

    .tagline-item {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.82rem;
      color: var(--slate);
    }

    .tagline-item svg {
      color: var(--sky);
    }

    .hero-ctas {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      animation: fadeUp 0.5s 0.28s ease both;
      opacity: 0;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      padding: 0.85rem 2rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      border: none;
      text-decoration: none;
      transition: all 0.25s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(14, 165, 233, 0.4);
    }

    .btn-ghost {
      background: transparent;
      color: var(--white);
      padding: 0.85rem 2rem;
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.95rem;
      cursor: pointer;
      border: 1px solid var(--border);
      text-decoration: none;
      transition: all 0.25s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-ghost:hover {
      border-color: var(--sky-dark);
      color: var(--sky-dark);
      background: var(--sky-light);
    }

    .hero-stats {
      display: flex;
      gap: 2.5rem;
      margin-top: 2.5rem;
      animation: fadeUp 0.5s 0.36s ease both;
      opacity: 0;
    }

    .stat-item {
      border-left: 2px solid var(--sky);
      padding-left: 1rem;
    }

    .stat-num {
      font-family: 'Fraunces', serif;
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--orange-dark);
    }

    .stat-label {
      font-size: 0.78rem;
      color: var(--slate);
      font-weight: 500;
    }

    .hero-visual {
      position: relative;
      animation: fadeIn 0.8s 0.3s ease both;
      opacity: 0;
    }

    .dash-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 16px 60px rgba(0, 92, 160, 0.15);
      transform: perspective(1000px) rotateY(-4deg) rotateX(2deg);
      transition: transform 0.4s;
    }

    .dash-card:hover {
      transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
    }

    .dash-bar {
      background: var(--sky-light);
      padding: 0.7rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border-bottom: 1px solid var(--border-sub);
    }

    .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .dash-bar-title {
      font-size: 0.75rem;
      color: var(--sky-dark);
      margin: 0 auto;
      font-weight: 600;
    }

    .dash-body {
      padding: 1.1rem;
    }

    .metrics-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.65rem;
      margin-bottom: 1rem;
    }

    .metric {
      background: var(--sky-light);
      border-radius: 8px;
      padding: 0.75rem;
      border: 1px solid var(--border);
    }

    .metric-l {
      font-size: 0.68rem;
      color: var(--sky-deep);
      margin-bottom: 0.2rem;
      font-weight: 600;
      letter-spacing: 0.04em;
    }

    .metric-v {
      font-family: 'Fraunces', serif;
      font-size: 1.3rem;
      font-weight: 700;
    }

    .metric-c {
      font-size: 0.68rem;
      margin-top: 0.15rem;
    }

    .up {
      color: var(--green);
    }

    .dn {
      color: var(--red);
    }

    .room-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 0.35rem;
      margin-bottom: 0.9rem;
    }

    .rc {
      aspect-ratio: 1;
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.58rem;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.15s;
    }

    .rc:hover {
      transform: scale(1.1);
    }

    .occ {
      background: rgba(14, 165, 233, 0.18);
      border: 1px solid rgba(14, 165, 233, 0.35);
      color: var(--sky-dark);
    }

    .vac {
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.3);
      color: var(--green);
    }

    .maint {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.25);
      color: var(--red);
    }

    .legend-row {
      display: flex;
      gap: 0.8rem;
      font-size: 0.68rem;
      color: var(--slate);
      margin-bottom: 0.8rem;
      font-weight: 500;
    }

    .ld {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 0.25rem;
    }

    .act-row {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.45rem 0;
      border-bottom: 1px solid rgba(0, 146, 209, 0.12);
      font-size: 0.72rem;
    }

    .act-row:last-child {
      border-bottom: none;
    }

    .av {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: var(--sky-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.62rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .ai {
      flex: 1;
    }

    .an {
      font-weight: 600;
      color: var(--white);
    }

    .as {
      font-size: 0.65rem;
      color: var(--slate);
      font-weight: 400;
    }

    .ab {
      padding: 0.12rem 0.45rem;
      border-radius: 3px;
      font-size: 0.62rem;
      font-weight: 600;
    }

    .bg-g {
      background: rgba(16, 185, 129, 0.15);
      color: var(--green);
    }

    .bg-o {
      background: rgba(245, 158, 11, 0.15);
      color: var(--orange);
    }

    .bg-b {
      background: rgba(14, 165, 233, 0.15);
      color: var(--sky);
    }

    .float-c {
      position: absolute;
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0.7rem 0.9rem;
      box-shadow: 0 8px 28px rgba(0, 92, 160, 0.18);
      animation: float 4s ease-in-out infinite;
    }

    .fc1 {
      bottom: -18px;
      left: -36px;
      animation-delay: 0s;
    }

    .fc2 {
      top: 55px;
      right: -28px;
      animation-delay: 2s;
    }

    .fc-icon {
      font-size: 1.1rem;
      margin-bottom: 0.2rem;
      color: var(--sky);
      display: flex;
      align-items: center;
    }

    .fc-num {
      font-family: 'Fraunces', serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--orange);
    }

    .fc-sub {
      font-size: 0.68rem;
      color: var(--slate);
    }

    section {
      position: relative;
      z-index: 1;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 2rem;
    }

    .sec {
      padding: 3rem 0;
    }

    #standout {
      padding-top: 0;
    }


    .sec-eye {
      font-size: 0.75rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--sky-dark);
      font-weight: 600;
      margin-bottom: 0.9rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sec-eye::before {
      content: '';
      width: 22px;
      height: 2px;
      background: var(--sky-dark);
      display: inline-block;
    }

    .sec-title {
      font-size: clamp(1.7rem, 3.5vw, 2.7rem);
      color: var(--white);
    }

    .logos-strip {
      padding: 2.2rem 0;
      background: var(--sky-light);

      border-bottom: 1px solid var(--border-sub);
    }

    .logos-label {
      text-align: center;
      font-size: 0.78rem;
      color: var(--slate);
      margin-bottom: 1.4rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .logos-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 3rem;
      flex-wrap: wrap;
    }

    .logo-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--slate);
      font-weight: 600;
      font-size: 0.9rem;
      opacity: 0.65;
      transition: opacity 0.2s;
    }

    .logo-item:hover {
      opacity: 1;
    }

    .probs {
      background: linear-gradient(to bottom, #EDF6FC, #FFFFFF);
    }

    .probs-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
      margin-top: 3rem;
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }

    .prob-item {
      padding: 1.6rem 1.8rem;
      border-bottom: 1px solid rgba(0, 146, 209, 0.1);
      border-right: 1px solid rgba(0, 146, 209, 0.1);
      transition: background 0.2s;
      display: flex;
      gap: 1rem;
      align-items: flex-start;
      background: #fff;
    }

    .prob-item:hover {
      background: var(--sky-light);
    }

    .prob-item:nth-child(2n) {
      border-right: none;
    }

    .prob-item:nth-last-child(-n+2) {
      border-bottom: none;
    }

    .prob-num {
      font-family: 'Fraunces', serif;
      font-size: 1.8rem;
      color: rgba(0, 146, 209, 0.25);
      font-weight: 700;
      line-height: 1;
      flex-shrink: 0;
      width: 2rem;
    }

    .prob-title {
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.3rem;
      color: var(--white);
    }

    .prob-desc {
      font-size: 0.82rem;
      color: var(--slate);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.2rem;
      margin-top: 3rem;
    }

    .feat-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 14px;
      padding: 1.6rem;
      transition: all 0.3s;
      box-shadow: 0 2px 12px rgba(0, 146, 209, 0.07);
      cursor: pointer;
    }

    .feat-card:hover {
      border-color: var(--sky);
      transform: translateY(-4px);
      box-shadow: 0 8px 28px rgba(0, 146, 209, 0.15);
    }

    a.feat-card {
      text-decoration: none;
      color: inherit;
    }

    .feat-icon-w {
      width: 46px;
      height: 46px;
      background: var(--sky-light);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      border: 1px solid var(--border);
    }

    .feat-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      font-family: 'Lexend', sans-serif;
      color: var(--white);
    }

    .feat-desc {
      font-size: 0.85rem;
      color: var(--slate);
      line-height: 1.6;
    }

    .feat-view {
      display: flex;
      justify-content: center;
      margin-top: 2.5rem;
    }

    /* Pill-style trial CTA button */
    .trial-pill-btn {
      display: inline-flex;
      align-items: center;
      background: #FFFFFF;
      border: 2px solid #F0A014;
      border-radius: 50px;
      padding: 0.5rem 0.5rem 0.5rem 2rem;
      gap: 1rem;
      box-shadow: 0 4px 20px rgba(240, 160, 20, 0.2);
      transition: box-shadow 0.25s, transform 0.25s;
    }

    .trial-pill-btn:hover {
      box-shadow: 0 8px 32px rgba(240, 160, 20, 0.3);
      transform: translateY(-2px);
    }

    .trial-pill-text {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--white);
      white-space: nowrap;
    }

    .trial-pill-cta {
      background: #F0A014;
      color: #FFFFFF;
      font-size: 1rem;
      font-weight: 700;
      padding: 0.75rem 1.75rem;
      border-radius: 50px;
      text-decoration: none;
      white-space: nowrap;
      transition: background 0.2s, transform 0.2s;
      display: inline-block;
    }

    .trial-pill-cta:hover {
      background: #D4880A;
      transform: scale(1.03);
    }

    @media (max-width: 480px) {
      .trial-pill-btn {
        flex-direction: column;
        border-radius: 20px;
        padding: 1.25rem 1.5rem;
        text-align: center;
        gap: 0.75rem;
      }
    }

    .solutions-bg {
      background: linear-gradient(to bottom, #FFFFFF, var(--sky-light));
    }

    .solutions-intro {
      max-width: 680px;
      margin-top: 0.8rem;
      color: var(--slate);
      font-size: 0.95rem;
    }

    .sol-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.2rem;
      margin-top: 3rem;
    }

    .sol-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      padding: 2rem;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
      box-shadow: 0 2px 16px rgba(0, 146, 209, 0.08);
    }

    .sol-card:hover {
      border-color: var(--sky);
      transform: translateY(-3px);
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.15);
    }

    .sol-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--sky), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .sol-card:hover::before {
      opacity: 1;
    }

    .sol-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: var(--sky-light);
      border: 1px solid var(--border);
      color: var(--sky-dark);
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.25rem 0.7rem;
      border-radius: 4px;
      margin-bottom: 1rem;
    }

    .sol-title {
      font-family: 'Lexend', sans-serif;
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 0.4rem;
    }

    .sol-sub {
      font-size: 0.85rem;
      color: var(--slate);
      margin-bottom: 1.2rem;
    }

    .sol-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }

    .sol-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.5rem;
      font-size: 0.84rem;
      color: var(--slate);
    }

    .sol-list .ck {
      color: var(--orange);
      flex-shrink: 0;
      margin-top: 2px;
    }

    .sol-link {
      font-size: 0.84rem;
      color: var(--sky-dark);
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: gap 0.2s;
    }

    .sol-link:hover {
      gap: 0.7rem;
    }

    .sol-link-orange {
      color: var(--orange-dark);
      border-color: var(--orange-dark);
    }

    /* --- Alternating image/text row layout for solutions --- */
    .sol-row {
      display: grid;
      grid-template-columns: 45% 1fr;
      gap: 3rem;
      align-items: center;
      background: #fff;
      border-radius: 20px;
      padding: 2rem 2.5rem;
      margin-bottom: 1.75rem;
      max-width: 920px;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 2px 20px rgba(14, 165, 233, 0.07);
    }

    .sol-row-reverse {
      background: #fff9f2;
    }

    .sol-row-reverse .sol-row-img {
      order: 2;
    }

    .sol-row-reverse .sol-row-content {
      order: 1;
    }

    .sol-row-img {
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .sol-row-img img {
      width: 100%;
      height: auto;
      border-radius: 12px;
      display: block;
      object-fit: cover;
    }

    .sol-row-content .sol-tag {
      font-size: 0.78rem;
    }

    .sol-row-content .sol-title {
      font-size: clamp(1.15rem, 2vw, 1.5rem);
      line-height: 1.3;
      margin-bottom: 0.6rem;
    }

    .sol-row-content .sol-sub {
      margin-bottom: 1rem;
    }

    .sol-row-content .sol-link {
      margin-top: 1.2rem;
      font-size: 0.9rem;
      border: 1.5px solid var(--sky-dark);
      padding: 0.5rem 1.2rem;
      border-radius: 8px;
      display: inline-flex;
      transition: background 0.2s, color 0.2s, gap 0.2s;
    }

    .sol-row-content .sol-link:hover {
      background: var(--sky-dark);
      color: #fff;
    }

    .sol-row-content .sol-link-orange {
      border-color: var(--orange-dark);
    }

    .sol-row-content .sol-link-orange:hover {
      background: var(--orange-dark);
      color: #fff;
    }

    @media (max-width: 768px) {
      .sol-row {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 1.5rem;
      }

      .sol-row-reverse .sol-row-img {
        order: 0;
      }

      .sol-row-reverse .sol-row-content {
        order: 1;
      }
    }

    .standout-grid {
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 4rem;
      align-items: center;
      margin-top: 3rem;
    }

    .standout-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(240, 160, 20, 0.1);
      border: 1px solid rgba(240, 160, 20, 0.3);
      color: var(--orange-dark);
      font-size: 0.75rem;
      font-weight: 600;
      padding: 0.3rem 0.75rem;
      border-radius: 4px;
      margin-bottom: 1rem;
    }

    .standout-title {
      font-size: clamp(1.5rem, 3vw, 2.2rem);
      margin-bottom: 1rem;
    }

    .standout-desc {
      font-size: 0.92rem;
      color: var(--slate);
      margin-bottom: 2rem;
      line-height: 1.7;
    }

    .feature-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.9rem;
    }

    .feature-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 10px;
      padding: 0.9rem 1rem;
      transition: border-color 0.2s;
      box-shadow: 0 1px 6px rgba(0, 146, 209, 0.07);
    }

    .feature-list li:hover {
      border-color: var(--sky);
    }

    .fl-icon {
      font-size: 1.3rem;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .fl-title {
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.2rem;
    }

    .fl-desc {
      font-size: 0.82rem;
      color: var(--slate);
      line-height: 1.55;
    }

    .standout-mock {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 40px rgba(0, 146, 209, 0.15);
    }

    .mock-header {
      background: var(--sky-light);
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--border-sub);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .mock-title {
      font-size: 0.78rem;
      color: var(--slate);
      font-weight: 600;
      letter-spacing: 0.05em;
    }

    .mock-export {
      background: var(--sky);
      color: white;
      font-size: 0.68rem;
      font-weight: 700;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      transition: background 0.2s;
    }

    .mock-export:hover {
      background: var(--sky-dark);
    }

    .mock-body {
      padding: 1rem;
    }

    .mock-row {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.6rem 0.75rem;
      border-radius: 8px;
      margin-bottom: 0.4rem;
      background: var(--navy);
      border: 1px solid var(--border-sub);
      font-size: 0.78rem;
      transition: background 0.15s;
    }

    .mock-row:hover {
      background: var(--navy-light);
    }

    .mock-av {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.68rem;
      font-weight: 700;
      border: 1px solid var(--border);
    }

    .mock-info {
      flex: 1;
    }

    .mock-name {
      font-weight: 600;
      color: var(--white);
      margin-bottom: 0.1rem;
      font-size: 0.8rem;
    }

    .mock-meta {
      font-size: 0.68rem;
      color: var(--slate);
    }

    .status-badge {
      padding: 0.18rem 0.5rem;
      border-radius: 4px;
      font-size: 0.65rem;
      font-weight: 700;
    }

    .s-green {
      background: rgba(16, 185, 129, 0.15);
      color: var(--green);
    }

    .s-orange {
      background: rgba(245, 158, 11, 0.15);
      color: var(--orange);
    }

    .s-red {
      background: rgba(239, 68, 68, 0.12);
      color: var(--red);
    }

    .mock-footer {
      padding: 0.75rem 1rem;
      border-top: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .mock-count {
      font-size: 0.72rem;
      color: var(--white);
      font-weight: 500;
    }

    .mock-btn {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.35rem 0.9rem;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    /* ── Benefits SiteMinder-style layout ── */
    .benefits-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5rem;
      align-items: center;
      margin-top: 0;
    }

    .benefits-left {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .benefits-left .sec-title {
      text-align: left;
      margin-bottom: 2rem;
    }

    .benefits-ctas {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .benefits-right {
      display: flex;
      flex-direction: column;
    }

    .benefit-row {
      display: flex;
      align-items: center;
      gap: 1.2rem;
      padding: 1.2rem 0;
      border-bottom: 1px solid var(--border-sub);
    }

    .benefit-row:first-child {}

    .ben-icon-wrap {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: linear-gradient(135deg, #c8f5b0, #a8e680);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      flex-shrink: 0;
    }

    .ben-title {
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
    }

    /* Keep ben-desc hidden (removed from HTML) */
    .ben-desc {
      display: none;
    }

    .audience-bg {
      background: linear-gradient(to bottom, var(--sky-light), #EDF6FC);
    }

    .audience-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 1rem;
      margin-top: 3rem;
    }

    .aud-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 12px;
      padding: 1.5rem;
      text-align: center;
      transition: all 0.3s;
      box-shadow: 0 2px 8px rgba(0, 146, 209, 0.07);
    }

    .aud-card:hover {
      border-color: var(--sky);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 146, 209, 0.15);
    }

    .aud-icon {
      font-size: 2rem;
      margin-bottom: 0.7rem;
      color: var(--sky);
    }

    .aud-title {
      font-size: 0.85rem;
      font-weight: 600;
      line-height: 1.4;
    }

    .cta-section {
      background: linear-gradient(135deg, #0079B8, #0092D1, #00ADEF);

      border-bottom: 1px solid var(--border-sub);
      position: relative;
      overflow: hidden;
    }

    .cta-glow {
      position: absolute;
      width: 600px;
      height: 400px;
      background: radial-gradient(ellipse, rgba(0, 146, 209, 0.15) 0%, transparent 70%);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      pointer-events: none;
    }

    .cta-inner {
      text-align: center;
      padding: 6rem 2rem;
      position: relative;
      z-index: 1;
    }

    .cta-title {
      font-size: clamp(1.9rem, 4vw, 3rem);
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .cta-sub {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.85);
      margin-bottom: 2.5rem;
      max-width: 540px;
      margin-left: auto;
      margin-right: auto;
    }

    .cta-btns {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-ghost-white {
      color: #fff;
      border-color: rgba(255, 255, 255, 0.4);
    }

    .btn-ghost-white:hover {
      color: var(--sky) !important;
      border-color: var(--sky) !important;
    }

    .cta-note {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 1.5rem;
    }

    .trust-row {
      display: flex;
      gap: 2rem;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 2rem;
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.85);
    }

    .trust-check {
      color: #6EF0C4;
    }

    footer {
      background: #0F2133;
      padding: 4rem 2rem 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.3);
    }

    .footer-wrap {
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    .footer-brand p {
      font-size: 0.85rem;
      color: #7A98B2;
      max-width: 260px;
      line-height: 1.6;
      margin-top: 0.8rem;
    }

    .footer-col h4 {
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .footer-col ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.55rem;
    }

    .footer-col a {
      font-size: 0.83rem;
      color: #7A98B2;
      text-decoration: none;
      transition: color 0.2s;
    }

    .footer-col a:hover {
      color: #BAE8FA;
    }

    .footer-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.78rem;
      color: #7A98B2;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(18px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-7px);
      }
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.4;
      }
    }

    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 1024px) {
      .hero-content {
        grid-template-columns: 1fr;
      }

      .hero-visual {
        display: none;
      }

      .features-grid {
        grid-template-columns: 1fr 1fr;
      }

      .standout-grid {
        grid-template-columns: 1fr;
      }

      .benefits-layout {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }

      .audience-grid {
        grid-template-columns: repeat(3, 1fr);
      }

      .footer-top {
        grid-template-columns: 1fr 1fr;
      }

      .probs-grid {
        grid-template-columns: 1fr;
      }

      .prob-item {
        border-right: none;
      }

      .prob-item:nth-last-child(-n+2) {
        border-bottom: 1px solid var(--border-sub);
      }

      .prob-item:last-child {
        border-bottom: none;
      }
    }

    /* ===== HAMBURGER MENU STYLES ===== */
    .hamburger-btn {
      display: none;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 5px;
      width: 40px;
      height: 40px;
      background: none;
      border: none;
      cursor: pointer;
      padding: 6px;
      border-radius: 8px;
      transition: background 0.2s;
      flex-shrink: 0;
    }

    .hamburger-btn:hover {
      background: var(--sky-light);
    }

    .hamburger-btn span {
      display: block;
      width: 22px;
      height: 2px;
      background: var(--white);
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    .hamburger-btn.open span:nth-child(1) {
      transform: translateY(7px) rotate(45deg);
    }

    .hamburger-btn.open span:nth-child(2) {
      opacity: 0;
      transform: scaleX(0);
    }

    .hamburger-btn.open span:nth-child(3) {
      transform: translateY(-7px) rotate(-45deg);
    }

    /* Mobile menu overlay */
    .mobile-menu {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 99;
      background: #fff;
      overflow-y: auto;
      padding-top: 64px;
      transform: translateX(100%);
      transition: transform 0.3s ease;
    }

    .mobile-menu.open {
      transform: translateX(0);
    }

    .mobile-menu-inner {
      padding: 1rem 1.5rem 2rem;
    }

    .mobile-nav-item {
      border-bottom: 1px solid var(--border-sub);
    }

    .mobile-nav-link {
      font-weight: 600 !important;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 0;
      color: var(--white);
      font-size: 0.95rem;

      text-decoration: none;
      cursor: pointer;
      background: none;
      border: none;
      width: 100%;
      text-align: left;
      transition: color 0.2s;
    }

    .mobile-nav-link:hover {
      color: var(--sky);
    }

    .mobile-nav-link svg {
      transition: transform 0.25s;
      flex-shrink: 0;
    }

    .mobile-nav-item.expanded .mobile-nav-link svg {
      transform: rotate(180deg);
    }

    .mobile-dropdown {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .mobile-nav-item.expanded .mobile-dropdown {
      max-height: 500px;
    }

    .mobile-dropdown a {
      display: block;
      padding: 0.6rem 0.75rem 0.6rem 1.25rem;
      font-size: 0.85rem;
      color: var(--slate);
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.15s, color 0.15s;
    }

    .mobile-dropdown a:hover {
      background: var(--sky-light);
      color: var(--sky);
    }

    .mobile-menu-actions {
      display: flex;
      gap: 0.75rem;
      margin-top: 1.5rem;
      padding-top: 1.5rem;

    }

    .mobile-menu-actions .btn-ghost {
      flex: 1;
      justify-content: center;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
    }

    .mobile-menu-actions .nav-cta {
      flex: 1;
      text-align: center;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }

      .hamburger-btn {
        display: flex;
      }

      .mobile-menu {
        display: block;
      }

      #main-nav>.nav-cta {
        display: none;
      }

      /* Shrink logo on mobile */
      .nav-logo img {
        height: 32px !important;
      }

      /* Nav layout: logo left, cta + hamburger right */
      nav {
        padding: 0.75rem 1rem;
        gap: 0;
      }

      .nav-cta {
        white-space: nowrap;
        padding: 0.5rem 0.85rem;
        font-size: 0.8rem;
        margin-right: 0.5rem;
      }

      .sol-grid {
        grid-template-columns: 1fr;
      }

      .features-grid {
        grid-template-columns: 1fr;
      }

      .audience-grid {
        grid-template-columns: 1fr 1fr;
      }

      .footer-top {
        grid-template-columns: 1fr;
      }

      .hero-stats {
        flex-wrap: wrap;
        gap: 1.5rem;
      }
    }


    /* ===== DETAIL PAGE STYLES ===== */
    #app-detail {
      display: none;
    }

    #app-main {
      display: block;
    }

    body.detail-mode #app-detail {
      display: block;
    }

    body.detail-mode #app-main {
      display: none;
    }

    /* ---- Detail Hero Banner ---- */
    .dp-hero {
      position: relative;
      background: #05101E;
      padding: 4rem 2rem 3rem 4rem;
      overflow: hidden;
      min-height: 324px;
      display: flex;
      align-items: center;
    }

    .dp-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .dp-hero-inner {
      max-width: 780px;
      margin: 0;
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr;
      gap: 4rem;
      align-items: center;
      width: 100%;
    }

    .dp-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.35rem 0.9rem;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.3);
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 1.2rem;
    }

    .dp-hero-title {
      font-size: clamp(2rem, 4vw, 3rem);
      color: #FFFFFF;
      line-height: 1.15;
      margin-bottom: 1rem;
    }

    .dp-hero-sub {
      font-size: 1.05rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.7;
      margin-bottom: 2rem;
      max-width: 580px;
    }

    .dp-hero-cta {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .dp-hero-cta .btn-white {
      background: #1565C0;
      color: #FFFFFF;
      padding: 0.9rem 2.2rem;
      border-radius: 10px;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      transition: all 0.2s;
      border: 2px solid transparent;
    }

    .dp-hero-cta .btn-white:hover {
      background: #0D47A1;
      color: #FFFFFF;
      border-color: transparent;
    }

    .dp-hero-cta .btn-outline-white {
      background: transparent;
      color: rgba(255, 255, 255, 0.9);
      padding: 0.85rem 2rem;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.95rem;
      text-decoration: none;
      border: 2px solid rgba(255, 255, 255, 0.4);
      transition: all 0.2s;
    }

    .dp-hero-cta .btn-outline-white:hover {
      border-color: rgba(255, 255, 255, 0.8);
      color: #FFFFFF;
    }

    .dp-hero-visual {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 16px;
      padding: 2rem;
      backdrop-filter: blur(8px);
    }

    .dp-stats-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .dp-stat-box {
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 1rem 0.5rem;
    }

    .dp-stat-val {
      font-family: 'Fraunces', serif;
      font-size: 1.6rem;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1;
    }

    .dp-stat-lbl {
      font-size: 0.72rem;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 0.3rem;
    }

    .dp-hero-note {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.6);
      text-align: center;
      font-style: italic;
    }

    /* ---- Overview 4-cards section ---- */
    .dp-overview {
      background: linear-gradient(180deg, #EAF4FB 0%, #FFFFFF 100%);
      padding: 4rem 2rem;
    }

    .dp-overview-inner {
      max-width: 960px;
      margin: 0 auto;
    }

    .dp-section-label {
      font-size: 0.72rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--sky-dark);
      font-weight: 700;
      text-align: center;
      margin-bottom: 0.5rem;
    }

    .dp-section-title {
      text-align: center;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      color: var(--sky-dark);
      margin-bottom: 2rem;
    }

    .dp-cards-4 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }

    .dp-card {
      background: #FFFFFF;
      border: 1px solid var(--border-sub);
      border-radius: 16px;
      padding: 1.8rem 2rem 2rem;
      transition: all 0.25s;
      box-shadow: 0 2px 12px rgba(0, 146, 209, 0.06);
    }

    .dp-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.14);
      border-color: rgba(0, 146, 209, 0.25);
    }

    .dp-card-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.4rem;
    }

    .dp-card-title {
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 0.6rem;
      color: #0F2133;
    }

    .dp-card-desc {
      font-size: 0.875rem;
      color: var(--slate-light);
      line-height: 1.65;
    }

    /* ---- Alternating feature sections ---- */
    .dp-feature-section {
      padding: 4rem 2rem;
    }

    .dp-feature-section {
      background: #FFFFFF;
    }

    .dp-feature-section.alt-bg {
      background: #F4F8FF;
    }

    .dp-feature-inner {
      max-width: 960px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .dp-feature-inner.reverse {
      direction: rtl;
    }

    .dp-feature-inner.reverse>* {
      direction: ltr;
    }

    .dp-feature-text {}

    .dp-feature-label {
      font-size: 0.72rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--sky);
      font-weight: 700;
      margin-bottom: 0.75rem;
    }

    .dp-feature-title {
      font-size: clamp(1.4rem, 2.5vw, 1.9rem);
      color: var(--white);
      margin-bottom: 1rem;
      line-height: 1.3;
    }

    .dp-feature-desc {
      font-size: 0.9rem;
      color: var(--slate-light);
      line-height: 1.75;
      margin-bottom: 1.5rem;
    }

    .dp-feature-list {
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .dp-feature-list-item {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      font-size: 0.87rem;
      color: var(--slate-light);
      line-height: 1.55;
    }

    .dp-feature-list-item .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--sky);
      flex-shrink: 0;
      margin-top: 5px;
    }

    .dp-feature-img {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      position: relative;
    }

    .dp-feature-img img {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 12px;
    }

    .dp-mock-screen {
      background: linear-gradient(135deg, #1A3A5C, #0092D1);
      border-radius: 16px;
      padding: 1.5rem;
      min-height: 280px;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .dp-mock-header {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      padding: 0.6rem 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .dp-mock-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .dp-mock-dot.r {
      background: #FF5F57;
    }

    .dp-mock-dot.y {
      background: #FEBC2E;
    }

    .dp-mock-dot.g {
      background: #28C840;
    }

    .dp-mock-title-bar {
      flex: 1;
      background: rgba(255, 255, 255, 0.15);
      height: 8px;
      border-radius: 4px;
    }

    .dp-mock-row {
      background: rgba(255, 255, 255, 0.08);
      border-radius: 8px;
      padding: 0.75rem 1rem;
      display: flex;
      gap: 0.75rem;
      align-items: center;
    }

    .dp-mock-row-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.15);
      flex-shrink: 0;
    }

    .dp-mock-row-lines {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }

    .dp-mock-line {
      height: 7px;
      border-radius: 3px;
      background: rgba(255, 255, 255, 0.2);
    }

    .dp-mock-line.short {
      width: 55%;
    }

    .dp-mock-line.medium {
      width: 75%;
    }

    .dp-mock-line.long {
      width: 90%;
    }

    .dp-mock-badge {
      padding: 0.2rem 0.6rem;
      border-radius: 20px;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.06em;
    }

    .dp-mock-badge.green {
      background: rgba(5, 150, 105, 0.3);
      color: #6EE7B7;
    }

    .dp-mock-badge.blue {
      background: rgba(0, 146, 209, 0.3);
      color: #BAE8FA;
    }

    .dp-mock-badge.orange {
      background: rgba(240, 160, 20, 0.3);
      color: #FCD34D;
    }



    /* ---- Support / Team section ---- */
    .dp-support-section {
      background: linear-gradient(135deg, #F0F8FD 0%, #EAF4FB 100%);
      padding: 5rem 2rem;
    }

    .dp-support-inner {
      max-width: 960px;
      margin: 0 auto;
    }

    /* Top: centered heading + subtitle */
    .dp-support-heading {
      text-align: center;
      margin-bottom: 3.5rem;
    }

    .dp-support-heading h2 {
      font-family: 'Fraunces', serif;
      font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      color: var(--sky-dark);
      line-height: 1.25;
      margin-bottom: 1.2rem;
    }

    .dp-support-heading p {
      font-size: 0.95rem;
      color: var(--slate-light);
      max-width: 620px;
      margin: 0 auto;
      line-height: 1.75;
    }

    /* Bottom: image left + checklist right */
    .dp-support-body {
      display: grid;
      grid-template-columns: 340px 1fr;
      gap: 3rem;
      align-items: center;
    }

    .dp-support-img {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 146, 209, 0.12);
      background: linear-gradient(135deg, #BAE8FA, #EAF4FB);
      aspect-ratio: 4/3;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dp-support-img-inner {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Placeholder illustration when no real image */
    .dp-support-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      padding: 2rem;
      background: linear-gradient(135deg, #EAF4FB 0%, #FFFFFF 100%);
    }

    .dp-support-placeholder-icon {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: linear-gradient(135deg, #0079B8, #0092D1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.8rem;
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.3);
    }

    .dp-support-placeholder p {
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
      text-align: center;
    }

    .dp-support-checklist {
      display: flex;
      flex-direction: column;
      gap: 1.1rem;
    }

    .dp-support-check-item {
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
      font-size: 0.9rem;
      color: var(--slate-light);
      line-height: 1.6;
    }

    .dp-check-icon {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: var(--sky);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: #FFFFFF;
      margin-top: 1px;
    }

    /* ---- CTA Banner ---- */
    .dp-cta-banner {
      background: linear-gradient(135deg, #002D55, #0079B8 60%, #0092D1);
      padding: 5rem 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .dp-cta-banner::before {
      content: '';
      position: absolute;
      width: 600px;
      height: 300px;
      background: radial-gradient(ellipse, rgba(255, 255, 255, 0.06) 0%, transparent 70%);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    .dp-cta-inner {
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .dp-cta-title {
      font-size: clamp(1.6rem, 3.5vw, 2.4rem);
      color: #FFFFFF;
      margin-bottom: 1rem;
    }

    .dp-cta-sub {
      font-size: 0.95rem;
      color: rgba(255, 255, 255, 0.8);
      line-height: 1.7;
      margin-bottom: 2rem;
    }

    .dp-cta-btns {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    /* ---- FAQ section ---- */
    .dp-faq-section {
      background: #FFFFFF;
      padding: 4rem 2rem;
    }

    .dp-faq-inner {
      max-width: 900px;
      margin: 0 auto;
    }

    .dp-faq-item {
      border: 1px solid var(--border-sub);
      border-radius: 12px;
      margin-bottom: 0.75rem;
      overflow: hidden;
      transition: box-shadow 0.2s;
    }

    .dp-faq-item:hover {
      box-shadow: 0 4px 16px rgba(0, 146, 209, 0.1);
    }

    .dp-faq-q {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.2rem 1.5rem;
      background: none;
      border: none;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--white);
      text-align: left;
      gap: 1rem;
      font-family: 'Lexend', sans-serif;
    }

    .dp-faq-icon {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: var(--sky-light);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      color: var(--sky-dark);
      font-size: 1.1rem;
      line-height: 1;
      transition: transform 0.25s;
    }

    .dp-faq-item.open .dp-faq-icon {
      transform: rotate(45deg);
    }

    .dp-faq-a {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease, padding 0.3s;
      font-size: 0.88rem;
      color: var(--slate-light);
      line-height: 1.7;
      padding: 0 1.5rem;
    }

    .dp-faq-item.open .dp-faq-a {
      max-height: 200px;
      padding: 0 1.5rem 1.2rem;
    }



    /* ---- Detail page Footer ---- */
    .dp-footer {
      background: #0F2133;
      padding: 4rem 2rem 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.3);
    }

    .dp-footer-wrap {
      max-width: 1200px;
      margin: 0 auto;
    }

    .dp-footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    .dp-footer-logo {
      font-size: 1.5rem;
      font-weight: 700;
      font-family: 'Fraunces', serif;
      margin-bottom: 0.8rem;
      letter-spacing: -0.01em;
    }

    .dp-footer-brand p {
      font-size: 0.85rem;
      color: #7A98B2;
      max-width: 260px;
      line-height: 1.65;
      margin-top: 0.4rem;
    }

    .dp-footer-col h4 {
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      margin-bottom: 1rem;
      color: #FFFFFF;
    }

    .dp-footer-col ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .dp-footer-col a {
      font-size: 0.83rem;
      color: #7A98B2;
      text-decoration: none;
      transition: color 0.2s;
    }

    .dp-footer-col a:hover {
      color: #BAE8FA;
    }

    .dp-footer-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 2rem;
      border-top: 1px solid rgba(0, 146, 209, 0.2);
      font-size: 0.78rem;
      color: #7A98B2;
    }

    /* ---- Responsive ---- */
    @media (max-width: 900px) {
      .dp-hero-inner {
        grid-template-columns: 1fr;
      }

      .dp-hero-visual {
        display: none;
      }

      .dp-cards-4 {
        grid-template-columns: 1fr;
      }

      .dp-feature-inner,
      .dp-feature-inner.reverse {
        grid-template-columns: 1fr;
        direction: ltr;
      }


      .dp-support-body {
        grid-template-columns: 1fr;
      }

      .dp-footer-top {
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
      }
    }

    @media (max-width: 600px) {
      .dp-hero {
        padding: 7rem 1.5rem 3rem;
      }

      .dp-cards-4 {
        grid-template-columns: 1fr;
      }

      .dp-footer-top {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .dp-footer-bottom {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
      }

      .dp-stats-grid {
        grid-template-columns: 1fr 1fr 1fr;
      }

      .dp-cta-btns {
        flex-direction: column;
        align-items: center;
      }

      .dp-hero-cta {
        flex-direction: column;
      }

      .dp-feature-section {
        padding: 2.5rem 1.25rem;
      }

      .dp-overview,

      .dp-support-section,
      .dp-faq-section,
      .dp-cta-banner {
        padding: 2.5rem 1.25rem;
      }

      .dp-support-img {
        display: none;
      }

    }

    /* ---- Detail page entry animation ---- */
    @keyframes dpSlideUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    body.detail-mode #app-detail {
      animation: dpSlideUp 0.4s ease both;
    }

    /* ---- Scrollbar styling for detail page ---- */
    body.detail-mode ::-webkit-scrollbar {
      width: 6px;
    }

    body.detail-mode ::-webkit-scrollbar-track {
      background: var(--navy);
    }

    body.detail-mode ::-webkit-scrollbar-thumb {
      background: rgba(0, 146, 209, 0.4);
      border-radius: 3px;
    }

    /* ---- Global Floating Action Buttons ---- */
    @keyframes fab-pulse {
      0% {
        box-shadow: 0 0 0 0 var(--pulse-color), 0 4px 14px rgba(0, 0, 0, 0.22);
      }

      65% {
        box-shadow: 0 0 0 14px rgba(0, 0, 0, 0), 0 4px 14px rgba(0, 0, 0, 0.22);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(0, 0, 0, 0), 0 4px 14px rgba(0, 0, 0, 0.22);
      }
    }

    .global-float-btns {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .global-float-btns a {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-decoration: none;
      animation: fab-pulse 2.2s ease-out infinite;
      transition: transform 0.2s;
    }

    .global-float-btns a:hover {
      transform: scale(1.12);
      animation-play-state: paused;
    }

    .global-float-messenger {
      background: linear-gradient(135deg, #c040fb 0%, #0084ff 100%);
      --pulse-color: rgba(120, 60, 255, 0.45);
      animation-delay: 0s;
    }

    .global-float-zalo {
      background: #0088FF;
      --pulse-color: rgba(0, 136, 255, 0.45);
      animation-delay: 0.5s;
    }

    .global-float-phone {
      background: #0066CC;
      --pulse-color: rgba(0, 102, 204, 0.45);
      animation-delay: 1s;
    }

    @media (max-width: 600px) {
      .global-float-btns {
        bottom: 1.5rem;
        right: 1.5rem;
        gap: 0.8rem;
      }

      .global-float-btns a {
        width: 50px;
        height: 50px;
      }
    }

    /* ---- Progress bar at top of detail page ---- */
    /* ====== Contact Page ====== */
    .contact-hero {
      position: relative;
      min-height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 9rem 2rem 4rem;
      background:
        linear-gradient(rgba(5, 10, 30, 0.58), rgba(5, 10, 30, 0.58)),
        url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80&auto=format&fit=crop') center/cover no-repeat;
      overflow: hidden;
    }

    .contact-hero h1 {
      font-size: clamp(2.4rem, 5vw, 3.6rem);
      color: #fff;
      font-family: 'Fraunces', serif;
      font-weight: 700;
      letter-spacing: -0.01em;
      margin: 0;
    }

    .contact-hero-line {
      width: 56px;
      height: 2px;
      background: rgba(255, 255, 255, 0.55);
      margin: 1.1rem auto 0;
      border-radius: 2px;
    }

    .contact-form-section {
      background: white;
      padding: 5rem 2rem 4.5rem;
    }

    .contact-form-inner {
      max-width: 680px;
      margin: 0 auto;
    }

    .contact-form-inner>h2 {
      font-size: clamp(1.6rem, 3vw, 2.1rem);
      color: var(--sky-dark);
      font-family: 'Fraunces', serif;
      text-align: center;
      margin-bottom: 0.7rem;
    }

    .contact-form-inner>p {
      text-align: center;
      color: #6b7280;
      font-size: 0.93rem;
      line-height: 1.7;
      margin-bottom: 2.5rem;
    }

    .contact-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
      margin-bottom: 1.25rem;
    }

    .contact-field {
      display: flex;
      flex-direction: column;
      margin-bottom: 1.25rem;
    }

    .contact-field label {
      font-size: 0.81rem;
      color: #6b7280;
      font-weight: 500;
      margin-bottom: 0.45rem;
      letter-spacing: 0.02em;
    }

    .contact-field input,
    .contact-field textarea {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 0.78rem 1rem;
      color: #1f2937;
      font-size: 0.93rem;
      font-family: inherit;
      outline: none;
      transition: border-color 0.18s;
    }

    .contact-field input::placeholder,
    .contact-field textarea::placeholder {
      color: #94a3b8;
    }

    .contact-field input:focus,
    .contact-field textarea:focus {
      border-color: #0079B8;
    }

    .contact-field textarea {
      resize: vertical;
      min-height: 130px;
    }

    .contact-submit-btn {
      display: block;
      width: 100%;
      padding: 1rem;
      background: #1565C0;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      letter-spacing: 0.06em;
      transition: background 0.2s;
      margin-top: 0.3rem;
    }

    .contact-submit-btn:hover {
      background: #0D47A1;
    }

    .contact-map-section {
      background: #f8fafc;
      padding: 4rem 2rem 5rem;
    }

    .contact-map-inner {
      max-width: 900px;
      margin: 0 auto;
    }

    .contact-map-address {
      text-align: center;
      margin-bottom: 2rem;
    }

    .contact-map-address h3 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #1a2332;
      line-height: 1.7;
    }

    .contact-map-embed {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 28px rgba(0, 0, 0, 0.10);
    }

    .contact-map-embed iframe {
      width: 100%;
      height: 420px;
      border: none;
      display: block;
    }

    @media (max-width: 640px) {
      .contact-row {
        grid-template-columns: 1fr;
        gap: 0;
      }
    }

    /* ====== PRICING PAGE ====== */
    .pricing-hero {
      background: linear-gradient(135deg, #0F2133 0%, #005A8A 60%, #0092D1 100%);
      padding: 6rem 2rem 4rem;
      text-align: center;
      color: white;
      position: relative;
      overflow: hidden;
    }

    .pricing-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
      background-size: 48px 48px;
      mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
    }

    .pricing-hero-inner {
      position: relative;
      z-index: 1;
      max-width: 700px;
      margin: 0 auto;
    }

    .pricing-hero h1 {
      font-size: clamp(2rem, 4vw, 3rem);
      color: white;
      margin-bottom: 1rem;
    }

    .pricing-hero p {
      font-size: 1.1rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.7;
    }

    .pricing-toggle-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      margin: 2rem 0 0;
    }

    .pricing-toggle-label {
      font-size: 0.9rem;
      color: rgba(255, 255, 255, 0.75);
    }

    .pricing-toggle-label.active {
      color: white;
      font-weight: 600;
    }

    .pricing-badge-save {
      background: var(--orange);
      color: white;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.15rem 0.55rem;
      border-radius: 20px;
      margin-left: 0.3rem;
    }

    .toggle-switch {
      position: relative;
      width: 48px;
      height: 26px;
      cursor: pointer;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.25);
      border-radius: 26px;
      transition: 0.3s;
    }

    .toggle-slider::before {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      left: 3px;
      top: 3px;
      background: white;
      border-radius: 50%;
      transition: 0.3s;
    }

    .toggle-switch input:checked+.toggle-slider {
      background: var(--orange);
    }

    .toggle-switch input:checked+.toggle-slider::before {
      transform: translateX(22px);
    }

    .pricing-section {
      padding: 4rem 2rem;
      background: var(--navy);
    }

    .pricing-inner {
      max-width: 1150px;
      margin: 0 auto;
    }

    .pricing-subtitle {
      text-align: center;
      color: var(--sky);
      font-weight: 700;
      font-size: 0.875rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
    }

    .pricing-title {
      text-align: center;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      color: var(--white);
      margin-bottom: 0.75rem;
      padding-bottom: 2rem;
    }

    .pricing-desc {
      text-align: center;
      color: var(--slate);
      max-width: 560px;
      margin: 0 auto 3rem;
      font-size: 0.95rem;
    }

    .pricing-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      align-items: stretch;
    }

    .pricing-card {
      background: white;
      border-radius: 16px;
      border: 2px solid var(--border-sub);
      padding: 2rem;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.25s, transform 0.25s;
    }

    .pricing-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 48px rgba(0, 146, 209, 0.14);
    }

    .pricing-card.featured {
      border-color: var(--sky);
      box-shadow: 0 8px 40px rgba(0, 146, 209, 0.18);
      position: relative;
    }

    .pricing-card.featured::before {
      content: 'Phổ biến nhất';
      position: absolute;
      top: -1px;
      right: 1.5rem;
      background: var(--sky);
      color: white;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.25rem 0.75rem;
      border-radius: 0 0 8px 8px;
      letter-spacing: 0.04em;
    }

    .pricing-card-header {
      margin-bottom: 1.5rem;
    }

    .pricing-tier {
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--slate);
      margin-bottom: 0.35rem;
    }

    .pricing-card.featured .pricing-tier {
      color: var(--sky);
    }

    .pricing-price {
      display: flex;
      align-items: flex-end;
      gap: 0.25rem;
      margin-bottom: 0.25rem;
    }

    .pricing-amount {
      font-size: 2.6rem;
      font-weight: 800;
      color: var(--white);
      font-family: 'Lexend', sans-serif;
      line-height: 1;
    }

    .pricing-currency {
      font-size: 1rem;
      color: var(--slate);
      margin-bottom: 0.4rem;
    }

    .pricing-period {
      font-size: 0.85rem;
      color: var(--slate);
    }

    .pricing-rooms {
      font-size: 0.82rem;
      color: var(--slate-light);
      margin-top: 0.4rem;
    }

    .pricing-card-desc {
      font-size: 0.85rem;
      color: var(--slate);
      line-height: 1.6;
      margin-bottom: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border-sub);
    }

    .pricing-features {
      list-style: none;
      flex: 1;
      margin-bottom: 2rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .pricing-features li {
      font-size: 0.85rem;
      color: var(--slate-light);
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
    }

    .pricing-features li .check {
      width: 18px;
      height: 18px;
      border-radius: 50%;
      background: rgba(5, 150, 105, 0.1);
      color: #059669;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .pricing-features li .check svg {
      width: 10px;
      height: 10px;
    }

    .pricing-features li.muted {
      color: var(--slate);
      opacity: 0.55;
    }

    .pricing-features li.muted .check {
      background: rgba(0, 0, 0, 0.05);
      color: var(--slate);
    }

    .pricing-btn {
      display: block;
      text-align: center;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
      text-decoration: none;
    }

    .pricing-btn-ghost {
      background: transparent;
      border: 2px solid var(--border);
      color: var(--sky);
    }

    .pricing-btn-ghost:hover {
      background: var(--sky-light);
      border-color: var(--sky);
    }

    .pricing-btn-primary {
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      box-shadow: 0 4px 16px rgba(0, 146, 209, 0.3);
    }

    .pricing-btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.4);
    }

    .pricing-btn-orange {
      background: linear-gradient(135deg, var(--orange), var(--orange-dark));
      color: white;
      box-shadow: 0 4px 16px rgba(240, 160, 20, 0.3);
    }

    .pricing-btn-orange:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(240, 160, 20, 0.4);
    }

    .pricing-note {
      text-align: center;
      margin-top: 2.5rem;
      color: var(--slate);
      font-size: 0.85rem;
    }

    .pricing-note a {
      color: var(--sky);
      text-decoration: none;
    }

    .pricing-compare {
      padding: 3rem 2rem 4rem;
      background: white;
    }

    .pricing-compare-inner {
      max-width: 950px;
      margin: 0 auto;
    }

    .pricing-compare h2 {
      text-align: center;
      font-size: 1.6rem;
      color: var(--white);
      margin-bottom: 2.5rem;
    }

    .compare-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.875rem;
    }

    .compare-table th {
      padding: 0.75rem 1rem;
      text-align: center;
      font-weight: 700;
      color: var(--slate-light);
      border-bottom: 2px solid var(--border-sub);
    }

    .compare-table th:first-child {
      text-align: left;
    }

    .compare-table th.featured-col {
      color: var(--sky);
    }

    .compare-table td {
      padding: 0.7rem 1rem;
      border-bottom: 1px solid var(--border-sub);
      color: var(--slate-light);
    }

    .compare-table td:first-child {
      font-weight: 500;
      color: var(--white);
    }

    .compare-table td:not(:first-child) {
      text-align: center;
    }

    .compare-table tr:hover {
      background: var(--sky-light);
    }

    .compare-table .cat-row td {
      background: var(--navy);
      color: var(--sky);
      font-weight: 700;
      font-size: 0.78rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      padding: 0.5rem 1rem;
    }

    .check-yes {
      color: #059669;
      font-size: 1.1rem;
    }

    .check-no {
      color: #ccc;
      font-size: 1.1rem;
    }

    .pricing-faq {
      padding: 3rem 2rem 4rem;
      background: var(--navy);
    }

    .pricing-faq-inner {
      max-width: 760px;
      margin: 0 auto;
    }

    .pricing-faq h2 {
      text-align: center;
      font-size: 1.6rem;
      color: var(--white);
      margin-bottom: 2rem;
    }

    .pfaq-item {
      border-bottom: 1px solid var(--border-sub);
    }

    .pfaq-q {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.1rem 0;
      cursor: pointer;
      font-weight: 500;
      color: var(--white);
      font-size: 0.95rem;
      gap: 1rem;
    }

    .pfaq-q svg {
      flex-shrink: 0;
      transition: transform 0.25s;
      color: var(--sky);
    }

    .pfaq-item.open .pfaq-q svg {
      transform: rotate(180deg);
    }

    .pfaq-a {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      color: var(--slate-light);
      font-size: 0.875rem;
      line-height: 1.75;
    }

    .pfaq-item.open .pfaq-a {
      max-height: 300px;
      padding-bottom: 1rem;
    }

    @media (max-width: 900px) {
      .pricing-cards {
        grid-template-columns: 1fr;
        max-width: 440px;
        margin: 0 auto;
      }

      .pricing-card.featured {
        order: -1;
      }

      .compare-table {
        font-size: 0.78rem;
      }

      .compare-table th,
      .compare-table td {
        padding: 0.55rem 0.5rem;
      }
    }

    /* ====== REGISTRATION PAGE ====== */
    .reg-hero {
      background: linear-gradient(135deg, #E8F6FD 0%, #F4F8FF 100%);
      padding: 5.5rem 2rem 3rem;
      text-align: center;
    }

    .reg-hero h1 {
      font-size: clamp(1.8rem, 3.5vw, 2.6rem);
      color: var(--sky-dark);
      margin-bottom: 0.75rem;
    }

    .reg-hero p {
      color: var(--slate-light);
      font-size: 0.95rem;
      max-width: 500px;
      margin: 0 auto;
    }

    .reg-section {
      margin-top: 86px;
      min-height: calc(100vh - 86px);
      padding: 2.25rem;
      background: linear-gradient(160deg, #f0f8ff 0%, #ffffff 100%);
    }

    .reg-inner {
      max-width: 1120px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      align-items: start;
    }

    .reg-form-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 40px rgba(0, 146, 209, 0.12);
      padding: 2.5rem;
    }

    .reg-form-card h2 {
      font-size: 1.4rem;
      color: var(--white);
      margin-bottom: 0.5rem;
    }

    .reg-form-card p {
      font-size: 0.875rem;
      color: var(--slate);
      margin-bottom: 2rem;
    }

    .reg-plan-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: var(--sky-light);
      color: var(--sky-dark);
      font-size: 0.8rem;
      font-weight: 600;
      padding: 0.3rem 0.75rem;
      border-radius: 20px;
      margin-bottom: 1.5rem;
      border: 1px solid var(--border);
    }

    .reg-field {
      margin-bottom: 1.25rem;
    }

    .reg-field label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--slate-light);
      margin-bottom: 0.4rem;
    }

    .reg-field input,
    .reg-field select {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-family: inherit;
      font-size: 0.9rem;
      color: var(--white);
      background: white;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .reg-field input:focus,
    .reg-field select:focus {
      border-color: var(--sky);
      box-shadow: 0 0 0 3px rgba(0, 146, 209, 0.12);
    }

    .reg-field input::placeholder {
      color: var(--slate);
    }

    .reg-submit-btn {
      width: 100%;
      padding: 0.95rem;
      background: linear-gradient(135deg, var(--sky), var(--sky-dark));
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 0.5rem;
    }

    .reg-submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 146, 209, 0.4);
    }

    .reg-disclaimer {
      font-size: 0.75rem;
      color: var(--slate);
      text-align: center;
      margin-top: 1rem;
      line-height: 1.5;
    }

    .reg-partners {
      padding-top: 0.5rem;
    }

    .reg-partners h3 {
      font-size: 1.1rem;
      color: var(--white);
      margin-bottom: 1rem;
      text-align: center;
    }

    .reg-partner-list {
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .reg-partner-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0.6rem;
    }

    .reg-partner-item {
      background: white;
      border-radius: 10px;
      border: 1px solid var(--border-sub);
      padding: 0.5rem 0.4rem;
      box-shadow: 0 2px 8px rgba(0, 146, 209, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 58px;
    }

    .reg-partner-item svg {
      width: 100%;
      height: auto;
      max-height: 44px;
      display: block;
    }

    @media (max-width: 820px) {
      .reg-section {
        margin-top: 74px;
        min-height: calc(100vh - 74px);
        padding: 1.5rem;
      }

      .reg-inner {
        grid-template-columns: 1fr;
        gap: 2.5rem;
      }

      .reg-partner-item {
        min-height: 52px;
      }
    }

    @media (max-width: 480px) {
      .reg-section {
        padding: 1rem;
      }

      .reg-partner-row {
        gap: 0.4rem;
      }

      .reg-partner-item {
        min-height: 46px;
        padding: 0.4rem 0.3rem;
      }
    }

    /* ====== BLOG PAGES ====== */
    /* Breadcrumb — sits below fixed nav (nav ≈ 65px), no sticky */
    .blog-page-container {
      background: #fff;
      min-height: 100vh;
    }

    .blog-breadcrumb-bar {
      background: #fff;
      padding-top: 72px;
    }

    .blog-breadcrumb-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 22px 1.5rem 8px;
      font-size: 0.875rem;
      color: #555;
      display: flex;
      align-items: center;
      gap: 0.35rem;
      flex-wrap: wrap;
    }

    .blog-breadcrumb-inner a {
      color: #222;
      text-decoration: none;
      transition: color 0.2s;
    }

    .blog-breadcrumb-inner a:hover {
      color: var(--sky);
    }

    .blog-breadcrumb-sep {
      color: #aaa;
      font-size: 0.8rem;
    }

    .blog-breadcrumb-current {
      color: #222;
      font-weight: 500;
    }

    /* Card */
    .blog-card {
      display: flex;
      flex-direction: column;
      background: #fff;
      border-radius: 10px;
      border: 1px solid #e8e8e8;
      overflow: hidden;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      text-decoration: none;
    }

    .blog-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 28px rgba(0, 0, 0, 0.10);
    }

    .blog-card-img-wrap {
      overflow: hidden;
      width: 100%;
      aspect-ratio: 16/9;
      position: relative;
    }

    .blog-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.45s ease;
    }

    .blog-card:hover .blog-card-img {
      transform: scale(1.06);
    }

    .blog-card-content {
      padding: 0.9rem 1rem 1rem;
      display: flex;
      flex-direction: column;
      flex: 1;
      background: #fff;
    }

    .blog-card-category {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: #111;
      margin-bottom: 0.45rem;
    }

    .blog-card-title {
      font-size: 0.975rem;
      font-weight: 700;
      color: #111;
      line-height: 1.45;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 0.5rem;
      transition: color 0.2s;
    }

    .blog-card:hover .blog-card-title {
      color: var(--sky);
    }

    .blog-card-date {
      font-size: 0.8rem;
      color: #888;
      margin-top: auto;
    }

    .blog-empty {
      text-align: center;
      padding: 4rem 1rem;
      grid-column: 1 / -1;
    }

    .blog-empty p {
      font-size: 1rem;
      color: #888;
    }

    @media (max-width: 768px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 480px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr;
      }
    }

    /* ====== BLOG KIOTVIET-STYLE LAYOUT ====== */
    .blog-page-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 3rem;
      align-items: start;
      background: #fff;
    }

    .blog-cat-section {
      margin-bottom: 3.5rem;
    }

    .blog-cat-section:last-child {
      margin-bottom: 0;
    }

    .blog-section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 0.75rem;
      border-bottom: 2px solid var(--sky);
    }

    .blog-section-header h2 {
      font-size: 1.3rem;
      font-weight: 700;
      color: #111;
      margin: 0;
    }

    .blog-section-viewall {
      font-size: 0.875rem;
      font-weight: 600;
      color: #111;
      text-decoration: none;
      white-space: nowrap;
      display: flex;
      align-items: center;
      gap: 0.3rem;
      transition: color 0.2s, gap 0.2s;
    }

    .blog-section-viewall:hover {
      color: var(--sky);
      gap: 0.5rem;
    }

    .blog-section-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }

    /* Sidebar */
    .blog-page-sidebar {
      position: sticky;
      top: 80px;
    }

    .blog-sidebar-box {
      background: #fff;
      border: 1px solid #e8e8e8;
      border-radius: 10px;
      padding: 1.25rem 1.5rem;
      margin-bottom: 1.5rem;
    }

    .blog-sidebar-box h3 {
      font-size: 1rem;
      font-weight: 700;
      color: #111;
      margin-bottom: 1rem;
      padding-bottom: 0.6rem;
      border-bottom: 1px solid #e8e8e8;
    }

    .blog-sidebar-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    .blog-sidebar-list li {
      padding: 0.6rem 0;
      border-bottom: 1px solid #f0f0f0;
    }

    .blog-sidebar-list li:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .blog-sidebar-list li a {
      font-size: 0.875rem;
      color: #222;
      text-decoration: none;
      line-height: 1.45;
      display: block;
      transition: color 0.2s;
    }

    .blog-sidebar-list li a:hover {
      color: var(--sky);
    }

    /* Category detail view (single category) */
    .blog-cat-detail-header {
      margin-bottom: 1.5rem;
    }

    .blog-cat-detail-header h2 {
      font-size: 1.6rem;
      font-weight: 700;
      color: #111;
      margin: 0;
    }

    .blog-section-grid--wide {
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      display: grid;
    }

    @media (max-width: 900px) {
      .blog-page-wrap {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .blog-page-sidebar {
        position: static;
      }
    }

    @media (max-width: 600px) {

      .blog-section-grid,
      .blog-section-grid--wide {
        grid-template-columns: 1fr;
      }

      .blog-page-wrap {
        padding: 2rem 1rem;
      }
    }
  </style>
  <?php wp_head(); ?>
</head>

<body>
  <?php wp_body_open(); ?>
  <div id="app-detail"></div>

  <nav id="main-nav">
    <a class="nav-logo" href="#"
      onclick="if(document.body.classList.contains('detail-mode')){showMain();return false;}"><img
        src="<?php $custom_logo_id = get_theme_mod('custom_logo');
              if ($custom_logo_id) {
                echo esc_url(wp_get_attachment_image_url($custom_logo_id, 'full'));
              } ?>"
        id="nav-logo-img" alt="StayCloud" style="height:30px;width:auto;display:block;"></a>
    <ul class="nav-links">
      <li class="nav-item">
        <a href="#features">Tính năng <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="#">Quản lý phòng &amp; sơ đồ tòa nhà</a>
          <a href="#">Quản lý người thuê &amp; hồ sơ cư trú</a>
          <a href="#">Quản lý hợp đồng &amp; tiền cọc</a>
          <a href="#">Quản lý điện nước &amp; dịch vụ</a>
          <a href="#">Quản lý thu chi &amp; công nợ</a>
          <a href="#">Dashboard &amp; báo cáo vận hành</a>
          <a href="#">Phân quyền &amp; bảo mật dữ liệu</a>
        </div>
      </li>
      <li class="nav-item">
        <a href="#solutions">Giải pháp <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="#">Nhà trọ</a><a href="#">Homestay</a>
          <a href="#">Căn hộ dịch vụ</a><a href="#">Ký túc xá</a>
        </div>
      </li>
      <li class="nav-item"><a href="#" onclick="showPricingPage();return false;">Bảng giá</a></li>
      <li class="nav-item">
        <a href="#blog" onclick="showBlogPage(); return false;">Blog <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg></a>
        <div class="dropdown">
          <a href="#" onclick="showBlogPage('tin-tuc-nganh-luu-tru'); return false;">Tin tức ngành lưu trú</a>
          <a href="#" onclick="showBlogPage('kien-thuc-van-hanh'); return false;">Kiến thức vận hành</a>
          <a href="#" onclick="showBlogPage('phap-ly-an-toan'); return false;">Pháp lý &amp; An toàn</a>
          <a href="#" onclick="showBlogPage('meo-hay-toi-uu'); return false;">Mẹo hay &amp; Tối ưu</a>
          <a href="#" onclick="showBlogPage('cau-chuyen-thanh-cong'); return false;">Câu chuyện thành công</a>
          <a href="#" onclick="showBlogPage('khuyen-mai-uu-dai'); return false;">Khuyến mãi &amp; Ưu đãi</a>
        </div>
      </li>
      <li class="nav-item"><a href="#" onclick="showContact();return false;">Liên hệ</a></li>
    </ul>
    <a href="#" class="nav-cta" onclick="showRegistrationPage();return false;">Đăng ký Demo</a>
    <button class="hamburger-btn" id="hamburger-btn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </nav>

  <!-- Mobile Menu Overlay -->
  <div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu-inner">
      <!-- Tính năng -->
      <div class="mobile-nav-item" id="mob-features">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-features')">
          Tính năng
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="#" onclick="closeMobileMenu()">Quản lý phòng &amp; sơ đồ tòa nhà</a>
          <a href="#" onclick="closeMobileMenu()">Quản lý người thuê &amp; hồ sơ cư trú</a>
          <a href="#" onclick="closeMobileMenu()">Quản lý hợp đồng &amp; tiền cọc</a>
          <a href="#" onclick="closeMobileMenu()">Quản lý điện nước &amp; dịch vụ</a>
          <a href="#" onclick="closeMobileMenu()">Quản lý thu chi &amp; công nợ</a>
          <a href="#" onclick="closeMobileMenu()">Dashboard &amp; báo cáo vận hành</a>
          <a href="#" onclick="closeMobileMenu()">Phân quyền &amp; bảo mật dữ liệu</a>
        </div>
      </div>
      <!-- Giải pháp -->
      <div class="mobile-nav-item" id="mob-solutions">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-solutions')">
          Giải pháp
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="#" onclick="closeMobileMenu()">Nhà trọ</a>
          <a href="#" onclick="closeMobileMenu()">Homestay</a>
          <a href="#" onclick="closeMobileMenu()">Căn hộ dịch vụ</a>
          <a href="#" onclick="closeMobileMenu()">Ký túc xá</a>
        </div>
      </div>
      <!-- Simple links -->
      <div class="mobile-nav-item">
        <a href="#" class="mobile-nav-link"
          onclick="closeMobileMenu();showPricingPage();return false;">Bảng giá</a>
      </div>
      <div class="mobile-nav-item" id="mob-blog">
        <button class="mobile-nav-link" onclick="toggleMobileDropdown('mob-blog')">
          Blog
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 9l6 6 6-6" />
          </svg>
        </button>
        <div class="mobile-dropdown">
          <a href="#" onclick="closeMobileMenu();showBlogPage('tin-tuc-nganh-luu-tru');return false;">Tin tức ngành lưu trú</a>
          <a href="#" onclick="closeMobileMenu();showBlogPage('kien-thuc-van-hanh');return false;">Kiến thức vận hành</a>
          <a href="#" onclick="closeMobileMenu();showBlogPage('phap-ly-an-toan');return false;">Pháp lý &amp; An toàn</a>
          <a href="#" onclick="closeMobileMenu();showBlogPage('meo-hay-toi-uu');return false;">Mẹo hay &amp; Tối ưu</a>
          <a href="#" onclick="closeMobileMenu();showBlogPage('cau-chuyen-thanh-cong');return false;">Câu chuyện thành công</a>
          <a href="#" onclick="closeMobileMenu();showBlogPage('khuyen-mai-uu-dai');return false;">Khuyến mãi &amp; Ưu đãi</a>
        </div>
      </div>
      <div class="mobile-nav-item">
        <a href="#" class="mobile-nav-link" onclick="closeMobileMenu();showContact();return false;">Liên hệ</a>
      </div>
      <div class="mobile-menu-actions">
        <a href="#" class="nav-cta" onclick="closeMobileMenu();showRegistrationPage();return false;">Đăng ký Demo</a>
      </div>
    </div>
  </div>

  <div id="app-main">

    <section class="hero">
      <div class="hero-grid-bg"></div>
      <div class="hero-glow"></div>
      <div class="hero-content container">
        <div>
          <div class="hero-badge"><span class="badge-pulse"></span>Nền tảng mới – Phiên bản 2.0 vừa ra mắt</div>
          <h1 class="hero-title">Phần mềm quản lý lưu trú<br><span class="sky">chuyên nghiệp</span> –<br><em
              style="font-weight:300;font-style:italic;">Chuẩn hóa vận hành,<br>an toàn pháp lý</em></h1>
          <p class="hero-sub">Giải pháp công nghệ dành cho nhà trọ, homestay, căn hộ dịch vụ, ký túc xá mini. Quản lý
            phòng, hợp đồng, thu chi, điện nước và đặc biệt là <strong style="color:var(--sky-dark)">quản lý cư trú –
              tạm trú, tạm vắng</strong> theo quy định.</p>
          <div class="hero-tagline">
            <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)"
                stroke-width="2.5">
                <path d="M5 13l4 4L19 7" />
              </svg>Đơn giản hóa quản lý</span>
            <span style="color:var(--border-sub)">·</span>
            <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)"
                stroke-width="2.5">
                <path d="M5 13l4 4L19 7" />
              </svg>Minh bạch dữ liệu</span>
            <span style="color:var(--border-sub)">·</span>
            <span class="tagline-item"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--sky)"
                stroke-width="2.5">
                <path d="M5 13l4 4L19 7" />
              </svg>Giảm rủi ro pháp lý</span>
          </div>
          <div class="hero-ctas">
            <a href="#" class="btn-primary" onclick="showRegistrationPage();return false;">Đăng ký dùng thử</a>
            <a href="tel:<?php echo esc_attr($sc_hotline_href); ?>" class="btn-ghost"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path
                  d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
              </svg>Hotline: <?php echo esc_html($sc_hotline); ?></a>
          </div>
          <div class="hero-stats">
            <div class="stat-item">
              <div class="stat-num">2,500+</div>
              <div class="stat-label">Chủ cơ sở tin dùng</div>
            </div>
            <div class="stat-item">
              <div class="stat-num">85,000+</div>
              <div class="stat-label">Phòng đang quản lý</div>
            </div>
            <div class="stat-item">
              <div class="stat-num">99.9%</div>
              <div class="stat-label">Uptime đảm bảo</div>
            </div>
          </div>
        </div>
        <div class="hero-visual">
          <div class="dash-card">
            <div class="dash-bar">
              <div class="dot" style="background:#EF4444"></div>
              <div class="dot" style="background:#F59E0B;margin-left:4px"></div>
              <div class="dot" style="background:#10B981;margin-left:4px"></div>
              <div class="dash-bar-title">StayCloud – Dashboard Tổng quan</div>
            </div>
            <div class="dash-body">
              <div class="metrics-row">
                <div class="metric">
                  <div class="metric-l">Tổng phòng</div>
                  <div class="metric-v">48</div>
                  <div class="metric-c up">↑ 4 tháng này</div>
                </div>
                <div class="metric">
                  <div class="metric-l">Đang ở</div>
                  <div class="metric-v" style="color:var(--sky)">41</div>
                  <div class="metric-c" style="font-size:.65rem;color:var(--slate)">85.4% lấp đầy</div>
                </div>
                <div class="metric">
                  <div class="metric-l">Thu tháng</div>
                  <div class="metric-v" style="color:var(--green)">128M</div>
                  <div class="metric-c up">↑ 12%</div>
                </div>
              </div>
              <div
                style="font-size:.68rem;color:var(--slate);font-weight:600;margin-bottom:.45rem;letter-spacing:.06em">SƠ
                ĐỒ PHÒNG – TÒA A</div>
              <div class="room-grid">
                <div class="rc occ">A01</div>
                <div class="rc occ">A02</div>
                <div class="rc vac">A03</div>
                <div class="rc occ">A04</div>
                <div class="rc occ">A05</div>
                <div class="rc maint">A06</div>
                <div class="rc occ">B01</div>
                <div class="rc vac">B02</div>
                <div class="rc occ">B03</div>
                <div class="rc occ">B04</div>
                <div class="rc occ">B05</div>
                <div class="rc occ">B06</div>
              </div>
              <div class="legend-row">
                <span><span class="ld" style="background:var(--sky)"></span>Đang ở</span>
                <span><span class="ld" style="background:var(--green)"></span>Trống</span>
                <span><span class="ld" style="background:var(--red)"></span>Bảo trì</span>
              </div>
              <div style="font-size:.68rem;color:var(--slate);font-weight:600;margin-bottom:.4rem;letter-spacing:.06em">
                HOẠT ĐỘNG GẦN ĐÂY</div>
              <div class="act-row">
                <div class="av" style="color:var(--sky)">NT</div>
                <div class="ai">
                  <div class="an">Nguyễn Thị Lan</div>
                  <div class="as">P.A03 · Khai báo tạm trú</div>
                </div>
                <div class="ab bg-g">Hoàn thành</div>
              </div>
              <div class="act-row">
                <div class="av" style="color:var(--slate)">TM</div>
                <div class="ai">
                  <div class="an">Trần Minh Quân</div>
                  <div class="as">P.B02 · Hóa đơn tháng 3</div>
                </div>
                <div class="ab bg-o">Chờ TT</div>
              </div>
              <div class="act-row">
                <div class="av" style="color:var(--green)">LH</div>
                <div class="ai">
                  <div class="an">Lê Hoàng Nam</div>
                  <div class="as">P.B05 · Gia hạn hợp đồng</div>
                </div>
                <div class="ab bg-b">Đã ký</div>
              </div>
            </div>
          </div>
          <div class="float-c fc1">
            <div class="fc-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg></div>
            <div class="fc-num">3 phút</div>
            <div class="fc-sub">Xuất báo cáo tạm trú</div>
          </div>
          <div class="float-c fc2">
            <div class="fc-icon" style="color:var(--orange)"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
            <div class="fc-num">-70%</div>
            <div class="fc-sub">Thời gian vận hành</div>
          </div>
        </div>
      </div>
    </section>

    <div class="logos-strip">
      <div class="container">
        <div class="logos-label">Tin dùng bởi các chủ nhà trọ và đơn vị vận hành lưu trú hàng đầu</div>
        <div class="logos-row">
          <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M3 12l9-9 9 9" stroke="currentColor" stroke-width="1.5" />
              <path d="M5 10v9h4v-5h6v5h4v-9" stroke="currentColor" stroke-width="1.5" />
            </svg>HomeCity Group</div>
          <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="3" width="20" height="18" rx="3" stroke="currentColor" stroke-width="1.5" />
              <path d="M7 8h10M7 12h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>TrọHappy Saigon</div>
          <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
              <path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>CityNest Hanoi</div>
          <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor"
                stroke-width="1.5" />
            </svg>StarHome Premium</div>
          <div class="logo-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <rect x="3" y="6" width="18" height="15" rx="2" stroke="currentColor" stroke-width="1.5" />
              <path d="M8 6V4a2 2 0 014 0v2" stroke="currentColor" stroke-width="1.5" />
            </svg>QuickRent 247</div>
        </div>
      </div>
    </div>

    <section class="sec" id="features">
      <div class="container">
        <h2 class="sec-title reveal" style="text-align: center">Mọi thứ bạn cần để<br><span class="sky">vận hành chuyên
            nghiệp</span></h2>
        <div class="features-grid">
          <a href="feature-room-management.html" class="feat-card reveal">
            <div class="feat-icon-w">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"
                style="color: var(--sky);">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M19.5 20.5V3.25c0-.69-.56-1.25-1.25-1.25H5.75c-.69 0-1.25.56-1.25 1.25V20.5H2V22h20v-1.5h-2.5Zm-5 0h-5v-2h5v2Zm1.5 0V17H8v3.5H6v-17h12v17h-2Zm0-6.5h-3v1.5h3V14Zm-8 0h3v1.5H8V14Zm8-3h-3v1.5h3V11Zm-8 0h3v1.5H8V11Zm8-3h-3v1.5h3V8ZM8 8h3v1.5H8V8Zm8-3h-3v1.5h3V5ZM8 5h3v1.5H8V5Z" />
              </svg>
            </div>
            <div class="feat-title">Quản lý phòng &amp; sơ đồ tòa nhà</div>
            <div class="feat-desc">Theo dõi tình trạng phòng theo thời gian thực, kiểm soát tỷ lệ lấp đầy trực quan qua
              sơ đồ 2D.</div>
          </a>
          <a href="feature-tenant-profile.html" class="feat-card reveal">
            <div class="feat-icon-w">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"
                style="color: var(--sky);">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M9.5 13c-2.755 0-5-2.245-5-5s2.245-5 5-5 5 2.245 5 5-2.245 5-5 5Zm0-8.5C7.57 4.5 6 6.07 6 8s1.57 3.5 3.5 3.5S13 9.93 13 8s-1.57-3.5-3.5-3.5Zm5.5 7V13c2.756 0 5-2.245 5-5s-2.244-5-5-5v1.5c1.93 0 3.5 1.57 3.5 3.5s-1.57 3.5-3.5 3.5Zm5.815 9.694v.001h-.005l.005-.001Zm0 0-.945-3.524A2.258 2.258 0 0 0 17.695 16v-1.5a3.751 3.751 0 0 1 3.62 2.78l.945 3.525-1.445.389Zm-5-.002v.003h-.01l.01-.003Zm-.944-3.522.944 3.522 1.44-.387-.944-3.525a3.751 3.751 0 0 0-3.62-2.78H6.295a3.76 3.76 0 0 0-3.62 2.78l-.945 3.525 1.45.39.945-3.525A2.257 2.257 0 0 1 6.3 16h6.395c1.02 0 1.91.69 2.175 1.67Z" />
              </svg>
            </div>
            <div class="feat-title">Quản lý người thuê &amp; hồ sơ cư trú</div>
            <div class="feat-desc">Lưu trữ thông tin đầy đủ, quản lý nhiều người ở chung, lịch sử cư trú rõ ràng và dễ
              tra cứu.</div>
          </a>
          <div class="feat-card reveal">
            <div class="feat-icon-w">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"
                style="color: var(--sky);">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M7.105 5H5.5v15.5h5V22H4V3.5h3V2h10v1.5h3V11h-1.5V5h-1.605c-.33 1.15-1.39 2-2.645 2h-4.5c-1.26 0-2.315-.85-2.645-2ZM15.5 3.5h-7v.75c0 .69.56 1.25 1.25 1.25h4.5c.69 0 1.25-.56 1.25-1.25V3.5Zm2.22 9.72a2.164 2.164 0 1 1 3.06 3.06l-5.125 5.125-2.22.74a1.237 1.237 0 0 1-1.28-.3c-.335-.34-.45-.83-.3-1.28l.74-2.22 5.125-5.125Zm-2.875 6.875 4.875-4.875a.664.664 0 1 0-.94-.94l-4.875 4.875-.47 1.41 1.41-.47Z" />
              </svg>
            </div>
            <div class="feat-title">Quản lý hợp đồng &amp; tiền cọc</div>
            <div class="feat-desc">Tạo hợp đồng từ mẫu, theo dõi thời hạn và nhắc nhở tự động trước khi hết hạn.</div>
          </div>
          <div class="feat-card reveal">
            <div class="feat-icon-w"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--sky)"
                stroke-width="1.5">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
              </svg></div>
            <div class="feat-title">Quản lý điện nước &amp; dịch vụ</div>
            <div class="feat-desc">Tự động tính toán điện nước theo chỉ số, hạn chế sai sót thủ công và xuất hóa đơn
              nhanh chóng.</div>
          </div>
          <div class="feat-card reveal">
            <div class="feat-icon-w">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"
                style="color: var(--sky);">
                <path
                  d="M15.75 9.5c-.085 0-.165.01-.25.015V5.75c0-1.855-2.685-3.25-6.25-3.25S3 3.895 3 5.75v12C3 19.605 5.685 21 9.25 21c.94 0 1.865-.105 2.695-.305A6.209 6.209 0 0 0 15.75 22 6.259 6.259 0 0 0 22 15.75a6.259 6.259 0 0 0-6.25-6.25ZM9.25 4C12.15 4 14 5.035 14 5.75c0 .715-1.85 1.75-4.75 1.75S4.5 6.465 4.5 5.75C4.5 5.035 6.35 4 9.25 4ZM4.5 7.905C5.63 8.585 7.305 9 9.25 9c1.945 0 3.62-.42 4.75-1.095v.845c0 .715-1.85 1.75-4.75 1.75S4.5 9.465 4.5 8.75v-.845Zm0 3C5.63 11.585 7.305 12 9.25 12c.555 0 1.085-.035 1.59-.1a6.178 6.178 0 0 0-.905 1.58c-.225.015-.455.025-.685.025-2.9 0-4.75-1.035-4.75-1.75v-.85Zm0 3C5.63 14.585 7.305 15 9.25 15c.1 0 .2-.005.3-.01-.03.25-.05.5-.05.76s.02.495.045.735c-.1 0-.195.015-.295.015-2.9 0-4.75-1.035-4.75-1.75v-.845Zm0 3.845v-.845C5.63 17.585 7.305 18 9.25 18c.225 0 .45-.005.67-.02.195.51.455.985.77 1.42-.465.06-.95.095-1.44.095-2.9 0-4.75-1.035-4.75-1.75v.005Zm11.25 2.75c-2.62 0-4.75-2.13-4.75-4.75S13.13 11 15.75 11s4.75 2.13 4.75 4.75-2.13 4.75-4.75 4.75Z" />
              </svg>
            </div>
            <div class="feat-title">Quản lý thu chi &amp; công nợ</div>
            <div class="feat-desc">Báo cáo thu chi minh bạch, kiểm soát dòng tiền hiệu quả và theo dõi công nợ từng
              người thuê.</div>
          </div>
          <div class="feat-card reveal">
            <div class="feat-icon-w">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor"
                style="color: var(--sky);">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M5.75 21H20.5v-1.5H5.75c-.69 0-1.25-.56-1.25-1.25V3.5H3v14.75A2.755 2.755 0 0 0 5.75 21Zm1.75-8H9v4.5H7.5V13Zm6-6.5H12v11h1.5v-11Zm3 3.5H18v7.5h-1.5V10Z" />
              </svg>
            </div>
            <div class="feat-title">Dashboard &amp; báo cáo vận hành</div>
            <div class="feat-desc">Nắm toàn cảnh hoạt động chỉ trong một màn hình – doanh thu, lấp đầy, công nợ theo
              thời gian thực.</div>
          </div>
        </div>
        <div class="feat-view reveal">
          <div class="trial-pill-btn">
            <span class="trial-pill-text">Dùng thử 7 ngày miễn phí</span>
            <a href="#" class="trial-pill-cta" onclick="showRegistrationPage();return false;">Đăng ký ngay</a>
          </div>
        </div>
      </div>
    </section>

    <section class="sec" id="standout" style="background:#F4F8FF;">
      <div class="container">
        <div class="standout-grid">
          <div>
            <div class="standout-tag reveal">Điểm nổi bật khác biệt</div>
            <h2 class="standout-title reveal">Quản lý Tạm trú – Tạm vắng<br><span class="orange">theo đúng quy định cư
                trú</span></h2>
            <p class="standout-desc reveal">Tính năng độc quyền giúp StayCloud vượt trội so với các giải pháp chỉ dừng ở
              quản lý phòng – bạn luôn sẵn sàng cho kiểm tra hành chính bất kỳ lúc nào.</p>
            <ul class="feature-list">
              <li class="reveal">
                <div class="fl-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M7.75 18h11.5A2.755 2.755 0 0 0 22 15.25v-7.5A2.755 2.755 0 0 0 19.25 5h-5.69l-2-2H7.75A2.755 2.755 0 0 0 5 5.75v9.5A2.755 2.755 0 0 0 7.75 18ZM6.5 5.75c0-.69.56-1.25 1.25-1.25h3.19l2 2h6.31c.69 0 1.25.56 1.25 1.25v7.5c0 .69-.56 1.25-1.25 1.25H7.75c-.69 0-1.25-.56-1.25-1.25v-9.5ZM4.75 21H19v-1.5H4.75c-.69 0-1.25-.56-1.25-1.25V7H2v11.25A2.755 2.755 0 0 0 4.75 21Z" />
                  </svg>
                </div>
                <div>
                  <div class="fl-title">Hồ sơ cư trú tập trung</div>
                  <div class="fl-desc">Lưu trữ đầy đủ thông tin cá nhân, giấy tờ tùy thân, quốc tịch, nghề nghiệp trong
                    một hệ thống tập trung – dễ quản lý và tra cứu nhanh.</div>
                </div>
              </li>
              <li class="reveal">
                <div class="fl-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M12 2c-2.42 0-4.705.86-6.5 2.4V2H4v3.75C4 6.44 4.56 7 5.25 7H9V5.5H6.535c1.52-1.28 3.435-2 5.465-2 4.685 0 8.5 3.815 8.5 8.5 0 .945-.155 1.875-.46 2.76l1.42.485c.36-1.045.54-2.135.54-3.25 0-5.515-4.485-10-10-10V2Zm-.75 4.495v5.815l3.47 3.47 1.06-1.06-3.03-3.03V6.495h-1.5ZM15 17h3.75v.005c.69 0 1.25.56 1.25 1.25v3.75h-1.5v-2.4a9.945 9.945 0 0 1-6.5 2.4c-5.515 0-10-4.485-10-10 0-1.115.18-2.205.54-3.25l1.42.485A8.457 8.457 0 0 0 3.5 12c0 4.685 3.815 8.5 8.5 8.5 2.03 0 3.945-.72 5.465-2H15V17Z" />
                  </svg>
                </div>
                <div>
                  <div class="fl-title">Theo dõi cư trú rõ ràng</div>
                  <div class="fl-desc">Cập nhật trạng thái: Đang ở · Tạm vắng · Đã rời đi. Lưu lại toàn bộ lịch sử và
                    thay đổi trạng thái để tra cứu nhanh khi cần.</div>
                </div>
              </li>
              <li class="reveal">
                <div class="fl-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M17 2v1.5h3V22H4V3.5h3V2h10Zm-1.5 1.5h-7v.75c0 .69.56 1.25 1.25 1.25h4.5c.69 0 1.25-.56 1.25-1.25V3.5Zm-10 17h13V5h-1.605c-.33 1.15-1.39 2-2.645 2h-4.5c-1.26 0-2.315-.85-2.645-2H5.5v15.5Zm2.5-5h1.5v3H8v-3Zm4.75-5h-1.5v8h1.5v-8Zm1.75 3H16v5h-1.5v-5Z" />
                  </svg>
                </div>
                <div>
                  <div class="fl-title">Khai báo hành chính chuẩn mẫu</div>
                  <div class="fl-desc">Chuẩn hóa dữ liệu và tự động xuất danh sách khai báo tạm trú – tạm vắng theo mẫu
                    chuẩn, nhanh và chính xác.</div>
                </div>
              </li>
            </ul>
          </div>
          <div class="reveal">
            <div class="standout-mock">
              <div class="mock-header">
                <div class="mock-title">DANH SÁCH CƯ TRÚ – PHÒNG A03</div>
                <div class="mock-export"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" /></svg>Xuất khai báo</div>
              </div>
              <div class="mock-body">
                <div class="mock-row">
                  <div class="mock-av" style="background:rgba(14,165,233,0.15);color:var(--sky)">NL</div>
                  <div class="mock-info">
                    <div class="mock-name">Nguyễn Thị Lan</div>
                    <div class="mock-meta">CCCD: ••••••••1234 · Vào: 01/10/2024</div>
                  </div>
                  <div class="status-badge s-green">Đang ở</div>
                </div>
                <div class="mock-row">
                  <div class="mock-av" style="background:rgba(245,158,11,0.15);color:var(--orange)">PM</div>
                  <div class="mock-info">
                    <div class="mock-name">Phạm Văn Minh</div>
                    <div class="mock-meta">CCCD: ••••••••5678 · Vắng từ: 05/03/2025</div>
                  </div>
                  <div class="status-badge s-orange">Tạm vắng</div>
                </div>
                <div class="mock-row">
                  <div class="mock-av" style="background:rgba(239,68,68,0.12);color:var(--red)">TH</div>
                  <div class="mock-info">
                    <div class="mock-name">Trần Thanh Hoa</div>
                    <div class="mock-meta">Rời đi: 10/02/2025 · Lý do: Chuyển nơi ở</div>
                  </div>
                  <div class="status-badge s-red">Đã rời</div>
                </div>
                <div class="mock-row">
                  <div class="mock-av" style="background:rgba(16,185,129,0.15);color:var(--green)">BT</div>
                  <div class="mock-info">
                    <div class="mock-name">Bùi Thanh Tùng</div>
                    <div class="mock-meta">CCCD: ••••••••9012 · Vào: 15/03/2025</div>
                  </div>
                  <div class="status-badge s-green">Đang ở</div>
                </div>
              </div>
              <div class="mock-footer">
                <div class="mock-count">4 người · 2 đang ở · 1 tạm vắng · 1 đã rời</div>
                <div class="mock-btn"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" />
                  </svg>Xuất danh sách</div>
              </div>
            </div>
            <div
              style="background:#FFFFFF;border:1px solid var(--border);border-radius:12px;padding:1.1rem;margin-top:1rem;box-shadow:0 2px 8px rgba(0,146,209,0.08);">
              <div
                style="font-size:.72rem;color:var(--slate);font-weight:600;letter-spacing:.07em;margin-bottom:.8rem;">
                TIẾN ĐỘ KHAI BÁO THÁNG 3</div>
              <div style="margin-bottom:.6rem;">
                <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Tạm
                    trú mới</span><span style="color:var(--green)">12/14</span></div>
                <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;">
                  <div style="width:86%;height:100%;background:var(--sky);border-radius:3px;"></div>
                </div>
              </div>
              <div style="margin-bottom:.6rem;">
                <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Cập
                    nhật tạm vắng</span><span style="color:var(--orange)">5/7</span></div>
                <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;">
                  <div style="width:71%;height:100%;background:var(--orange);border-radius:3px;"></div>
                </div>
              </div>
              <div>
                <div style="display:flex;justify-content:space-between;font-size:.75rem;margin-bottom:.3rem;"><span>Hồ
                    sơ hoàn chỉnh</span><span style="color:var(--green)">38/41</span></div>
                <div style="height:5px;background:var(--sky-mid);border-radius:3px;overflow:hidden;">
                  <div style="width:93%;height:100%;background:var(--green);border-radius:3px;"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="sec solutions-bg" id="solutions">
      <div class="container">
        <div style="text-align: center; padding: 3rem 3rem;">
          <h2 class="sec-title reveal">StayCloud – Giải pháp quản lý lưu trú <span class="sky">toàn diện</span></h2>
          <p class="solutions-intro reveal" style="margin-left: auto; margin-right: auto;">Dành riêng cho nhà trọ,
            homestay, căn hộ dịch vụ, ký túc xá mini tại Việt Nam.
            Chuẩn hóa vận hành, minh bạch dữ liệu và hỗ trợ quản lý cư trú bài bản khi quy mô tăng lên.</p>
        </div>
        <!-- Solution 1: image left, text right -->
        <div class="sol-row reveal">
          <div class="sol-row-img">
            <img src="<?php echo esc_url($sc_uploads_url); ?>/solution_nhatro.jpg" alt="Quản lý nhà trọ" loading="lazy">
          </div>
          <div class="sol-row-content">
            <div class="sol-title">Quản lý nhà trọ rõ phòng, rõ người, rõ công nợ</div>
            <div class="sol-sub">Phù hợp với mô hình nhiều phòng, nhiều người ở ghép, biến động khách thuê thường xuyên.
            </div>
            <ul class="sol-list">
              <li><span class="ck">✓</span>Theo dõi phòng trống, đang ở, sắp hết hạn</li>
              <li><span class="ck">✓</span>Quản lý người thuê và người ở cùng</li>
              <li><span class="ck">✓</span>Tính điện nước, nhắc công nợ, tiền cọc</li>
              <li><span class="ck">✓</span>Hỗ trợ quản lý tạm trú – tạm vắng có hệ thống</li>
            </ul>
            <a href="solution-nhatro.html" class="sol-link">Xem chi tiết <svg width="14" height="14" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg></a>
          </div>
        </div>

        <!-- Solution 2: text left, image right -->
        <div class="sol-row sol-row-reverse reveal">
          <div class="sol-row-img">
            <img src="<?php echo esc_url($sc_uploads_url); ?>/solution_homestay.jpg" alt="Quản lý homestay" loading="lazy">
          </div>
          <div class="sol-row-content">
            <div class="sol-title">Vận hành homestay gọn gàng, linh hoạt và chuyên nghiệp</div>
            <div class="sol-sub">Dành cho mô hình lưu trú ngắn hạn cần kiểm soát check-in, check-out và doanh thu phát
              sinh.</div>
            <ul class="sol-list">
              <li><span class="ck">✓</span>Quản lý trạng thái phòng theo ngày</li>
              <li><span class="ck">✓</span>Theo dõi khách đến – đi – phòng cần dọn</li>
              <li><span class="ck">✓</span>Lưu thông tin khách lưu trú tập trung</li>
              <li><span class="ck">✓</span>Quản lý doanh thu và dịch vụ phát sinh</li>
            </ul>
            <a href="solution-homestay.html" class="sol-link sol-link-orange">Xem chi tiết <svg width="14" height="14"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg></a>
          </div>
        </div>

        <!-- Solution 3: image left, text right -->
        <div class="sol-row reveal">
          <div class="sol-row-img">
            <img src="<?php echo esc_url($sc_uploads_url); ?>/solution_canho.jpg" alt="Quản lý căn hộ dịch vụ" loading="lazy">
          </div>
          <div class="sol-row-content">
            <div class="sol-title">Quản lý căn hộ dịch vụ bài bản, vận hành chuyên nghiệp</div>
            <div class="sol-sub">Phù hợp với đơn vị cho thuê trung – dài hạn cần kiểm soát hợp đồng, dịch vụ và dữ liệu
              khách thuê.</div>
            <ul class="sol-list">
              <li><span class="ck">✓</span>Quản lý hợp đồng, phụ lục, tiền cọc</li>
              <li><span class="ck">✓</span>Theo dõi khách thuê theo từng căn</li>
              <li><span class="ck">✓</span>Tổng hợp tiền thuê, điện nước, phí dịch vụ</li>
              <li><span class="ck">✓</span>Phân quyền đội vận hành nhiều cơ sở</li>
            </ul>
            <a href="#" class="sol-link">Xem chi tiết <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg></a>
          </div>
        </div>

        <!-- Solution 4: text left, image right -->
        <div class="sol-row sol-row-reverse reveal">
          <div class="sol-row-img">
            <img src="<?php echo esc_url($sc_uploads_url); ?>/solution_ktx.jpg" alt="Quản lý ký túc xá" loading="lazy">
          </div>
          <div class="sol-row-content">
            <div class="sol-title">Quản lý ký túc xá tập trung, minh bạch số người ở</div>
            <div class="sol-sub">Phù hợp với mô hình nhiều giường, nhiều người ở chung, cần kiểm soát chặt danh sách cư
              trú.</div>
            <ul class="sol-list">
              <li><span class="ck">✓</span>Quản lý theo phòng, giường và người ở</li>
              <li><span class="ck">✓</span>Theo dõi biến động vào ở, chuyển phòng, rời đi</li>
              <li><span class="ck">✓</span>Quản lý danh sách cư trú theo khu/phòng</li>
              <li><span class="ck">✓</span>Hỗ trợ thu phí và tổng hợp báo cáo nhanh</li>
            </ul>
            <a href="#" class="sol-link sol-link-orange">Xem chi tiết <svg width="14" height="14" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7" />
              </svg></a>
          </div>
        </div>

      </div>
    </section>

    <section class="sec probs" id="problems">
      <div class="container">
        <div class="sec-eye reveal">Vấn đề thị trường</div>
        <h2 class="sec-title reveal">Quản lý thủ công đang khiến bạn<br><span class="sky">mất nhiều hơn bạn nghĩ</span>
        </h2>
        <div class="probs-grid reveal">
          <div class="prob-item">
            <div class="prob-num">01</div>
            <div>
              <div class="prob-title">Dữ liệu không tập trung</div>
              <div class="prob-desc">Quản lý bằng Excel hoặc sổ tay, dễ mất thông tin quan trọng, không có cái nhìn tổng
                thể.</div>
            </div>
          </div>
          <div class="prob-item">
            <div class="prob-num">02</div>
            <div>
              <div class="prob-title">Không kiểm soát số người ở</div>
              <div class="prob-desc">Không biết chính xác số người thực tế đang cư trú, dễ gặp rủi ro pháp luật và an
                toàn.</div>
            </div>
          </div>
          <div class="prob-item">
            <div class="prob-num">03</div>
            <div>
              <div class="prob-title">Thất thoát tiền phòng</div>
              <div class="prob-desc">Khó theo dõi công nợ, thanh toán và tính lãi suất chính xác, dễ thất thoát doanh
                thu.</div>
            </div>
          </div>
          <div class="prob-item">
            <div class="prob-num">04</div>
            <div>
              <div class="prob-title">Thiếu quản lý hợp đồng</div>
              <div class="prob-desc">Hợp đồng hết hạn, người rời đi mà không cập nhật – không có hệ thống nhắc nhở tự
                động.</div>
            </div>
          </div>
          <div class="prob-item">
            <div class="prob-num">05</div>
            <div>
              <div class="prob-title">Rủi ro khai báo tạm trú</div>
              <div class="prob-desc">Không đủ hồ sơ, dữ liệu không chính xác khi cơ quan chức năng kiểm tra cư trú.
              </div>
            </div>
          </div>
          <div class="prob-item">
            <div class="prob-num">06</div>
            <div>
              <div class="prob-title">Khó mở rộng quy mô</div>
              <div class="prob-desc">Thiếu dữ liệu tập trung và quy trình chuẩn hóa – cách quản lý cũ không hiệu quả khi
                tăng phòng.</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="sec" style="background:linear-gradient(to bottom,#FFFFFF,var(--sky-light));">
      <div class="container">
        <div class="benefits-layout">
          <!-- Left: title + CTAs -->
          <div class="benefits-left reveal">
            <h2 class="sec-title">Tại Sao Chọn<br><span class="sky">Hệ Thống StayCloud</span></h2>
            <div class="benefits-ctas">
              <a href="#" class="btn-primary" onclick="showRegistrationPage();return false;">
                Dùng thử miễn phí<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2">
                  <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
              </a>
            </div>
          </div>
          <!-- Right: benefit rows -->
          <div class="benefits-right reveal">
            <div class="benefit-row">
              <div class="ben-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="m20.285 6.28-1.77 1.77h.005a8.464 8.464 0 0 1 1.985 5.45c0 4.685-3.815 8.5-8.5 8.5-4.685 0-8.5-3.815-8.5-8.5 0-4.43 3.415-8.08 7.75-8.46V3.5h-2.25V2h6v1.5h-2.25v1.54a8.455 8.455 0 0 1 4.7 1.95l1.77-1.77 1.06 1.06ZM5 13.5c0 3.86 3.14 7 7 7s7-3.14 7-7-3.14-7-7-7-7 3.14-7 7Zm6.25-5h1.5v6h-1.5v-6Z" />
                </svg>
              </div>
              <div class="ben-title">Tiết kiệm thời gian quản lý</div>
            </div>
            <div class="benefit-row">
              <div class="ben-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M15.75 9.5c-.085 0-.165.01-.25.015V5.75c0-1.855-2.685-3.25-6.25-3.25S3 3.895 3 5.75v12C3 19.605 5.685 21 9.25 21c.94 0 1.865-.105 2.695-.305A6.209 6.209 0 0 0 15.75 22 6.259 6.259 0 0 0 22 15.75a6.259 6.259 0 0 0-6.25-6.25ZM9.25 4C12.15 4 14 5.035 14 5.75c0 .715-1.85 1.75-4.75 1.75S4.5 6.465 4.5 5.75C4.5 5.035 6.35 4 9.25 4ZM4.5 7.905C5.63 8.585 7.305 9 9.25 9c1.945 0 3.62-.42 4.75-1.095v.845c0 .715-1.85 1.75-4.75 1.75S4.5 9.465 4.5 8.75v-.845Zm0 3C5.63 11.585 7.305 12 9.25 12c.555 0 1.085-.035 1.59-.1a6.178 6.178 0 0 0-.905 1.58c-.225.015-.455.025-.685.025-2.9 0-4.75-1.035-4.75-1.75v-.85Zm0 3C5.63 14.585 7.305 15 9.25 15c.1 0 .2-.005.3-.01-.03.25-.05.5-.05.76s.02.495.045.735c-.1 0-.195.015-.295.015-2.9 0-4.75-1.035-4.75-1.75v-.845Zm0 3.845v-.845C5.63 17.585 7.305 18 9.25 18c.225 0 .45-.005.67-.02.195.51.455.985.77 1.42-.465.06-.95.095-1.44.095-2.9 0-4.75-1.035-4.75-1.75v.005Zm11.25 2.75c-2.62 0-4.75-2.13-4.75-4.75S13.13 11 15.75 11s4.75 2.13 4.75 4.75-2.13 4.75-4.75 4.75Z" />
                </svg>
              </div>
              <div class="ben-title">Giảm thất thoát công nợ</div>
            </div>
            <div class="benefit-row">
              <div class="ben-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M2 12c0 5.515 4.485 10 10 10s10-4.485 10-10S17.515 2 12 2 2 6.485 2 12Zm1.5 0c0-4.685 3.815-8.5 8.5-8.5 4.685 0 8.5 3.815 8.5 8.5 0 4.685-3.815 8.5-8.5 8.5-4.685 0-8.5-3.815-8.5-8.5Zm6.115 3.175c.245.245.565.365.885.365.32 0 .64-.12.885-.365L17.28 9.28l-1.06-1.06-5.72 5.72-2.22-2.22-1.06 1.06 2.395 2.395Z" />
                </svg>
              </div>
              <div class="ben-title">Chuẩn hóa quy trình</div>
            </div>
            <div class="benefit-row">
              <div class="ben-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M6.375 19.115 12 22.365v.005l5.625-3.25A6.768 6.768 0 0 0 21 13.275V5.1c0-.565-.38-1.065-.925-1.21L12 1.725l-8.075 2.16C3.38 4.035 3 4.53 3 5.095v8.175a6.768 6.768 0 0 0 3.375 5.845ZM4.5 13.27V5.285l7.5-2.01 7.5 2.01v7.985a5.26 5.26 0 0 1-2.625 4.545L12 20.63l-4.875-2.815A5.26 5.26 0 0 1 4.5 13.27Zm5.366.655c.245.245.565.365.885.365.32 0 .64-.12.885-.365L16.78 8.78l-1.06-1.06-4.97 4.97-1.97-1.97-1.06 1.06 2.145 2.145Z" />
                </svg>
              </div>
              <div class="ben-title">Hạn chế rủi ro pháp lý</div>
            </div>
            <div class="benefit-row">
              <div class="ben-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M5.75 21H20.5v-1.5H5.75c-.69 0-1.25-.56-1.25-1.25V3.5H3v14.75A2.755 2.755 0 0 0 5.75 21Zm1.75-8H9v4.5H7.5V13Zm6-6.5H12v11h1.5v-11Zm3 3.5H18v7.5h-1.5V10Z" />
                </svg>
              </div>
              <div class="ben-title">Sẵn sàng mở rộng quy mô</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section" id="demo">
      <div class="cta-glow"></div>
      <div class="cta-inner">
        <h2 class="cta-title reveal">Đừng để quản lý thủ công<br>làm chậm <span style="color: #F0A014;">sự phát triển của
            bạn</span>
        </h2>
        <div class="cta-btns reveal" style="padding-top: 2rem;">
          <a href="#" class="btn-primary" style="font-size:1rem;padding:1rem 2.4rem;" onclick="showRegistrationPage();return false;">Đăng ký dùng thử</a>
          <a href="tel:<?php echo esc_attr($sc_hotline_href); ?>" class="btn-ghost btn-ghost-white"
            style="font-size:1rem;padding:1rem 2.4rem; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path
                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
            </svg>
            <?php echo esc_html($sc_hotline); ?>
          </a>
        </div>
    </section>

    <footer>
      <div class="footer-wrap">
        <div class="footer-top">
          <div class="footer-brand">
            <img id="footer-logo-img" alt="StayCloud" style="height:36px;width:auto;display:block;margin-bottom:0.75rem;">
            <p>Phần mềm quản lý lưu trú chuyên nghiệp. Chuẩn hóa vận hành, an toàn pháp lý, phát triển bền vững cho mọi mô hình lưu trú tại Việt Nam.</p>
            <ul style="list-style:none;padding:0;margin-top:1rem;display:flex;flex-direction:column;gap:0.45rem;">
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">MST:</span><?php echo esc_html($sc_mst); ?></li>
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">Hotline:</span><a href="tel:<?php echo esc_attr($sc_hotline_href); ?>" style="color:#7A98B2;text-decoration:none;"><?php echo esc_html($sc_hotline); ?></a></li>
              <li style="font-size:0.82rem;color:#7A98B2;"><span style="color:#a0b4c8;font-weight:600;margin-right:0.4rem;">Email:</span><a href="mailto:<?php echo esc_attr($sc_email); ?>" style="color:#7A98B2;text-decoration:none;"><?php echo esc_html($sc_email); ?></a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Sản phẩm</h4>
            <ul>
              <li><a href="#">Quản lý phòng</a></li>
              <li><a href="#">Hợp đồng &amp; cọc</a></li>
              <li><a href="#">Điện nước</a></li>
              <li><a href="#">Tạm trú – Tạm vắng</a></li>
              <li><a href="#">Dashboard</a></li>
              <li><a href="#" onclick="showPricingPage();return false;">Bảng giá</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Giải pháp</h4>
            <ul>
              <li><a href="#">Nhà trọ</a></li>
              <li><a href="#">Homestay</a></li>
              <li><a href="#">Căn hộ dịch vụ</a></li>
              <li><a href="#">Ký túc xá</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Hỗ trợ</h4>
            <ul>
              <li><a href="#">Blog</a></li>
              <li><a href="#">Hướng dẫn sử dụng</a></li>
              <li><a href="#" onclick="showContact();return false;">Liên hệ</a></li>
              <li><a href="#">Chính sách bảo mật</a></li>
              <li><a href="#">Điều khoản dịch vụ</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom"><span>Copyright &copy; <?php echo esc_html($sc_copyright_year); ?> StayCloud. All Rights Reserved</span></div>
      </div>
    </footer>
  </div><!-- #app-main -->


  <!-- SCF → JavaScript bridge -->
  <script>
    /* global */
    var SC_DATA = {
      logo: "<?php echo esc_js($sc_logo_url); ?>",
      hotline: "<?php echo esc_js($sc_hotline); ?>",
      hotlineHref: "<?php echo esc_js($sc_hotline_href); ?>",
      email: "<?php echo esc_js($sc_email); ?>",
      address: "<?php echo esc_js($sc_address); ?>",
      zaloUrl: "<?php echo esc_js($sc_zalo_url); ?>",
      messengerUrl: "<?php echo esc_js($sc_messenger_url); ?>",
      heroTitle: "<?php echo esc_js($sc_hero_title); ?>",
      heroSubtitle: "<?php echo esc_js($sc_hero_subtitle); ?>",
      ctaPrimary: "<?php echo esc_js($sc_cta_primary); ?>",
      priceBasic: "<?php echo esc_js($sc_price_basic); ?>",
      priceBasicRaw: <?php echo (int) str_replace(array('.', ',', ' '), '', $sc_price_basic); ?>,
      pricePro: "<?php echo esc_js($sc_price_pro); ?>",
      priceProRaw: <?php echo (int) str_replace(array('.', ',', ' '), '', $sc_price_pro); ?>,
      pricePremium: "<?php echo esc_js($sc_price_premium); ?>",
      pricePremiumRaw: <?php echo (int) str_replace(array('.', ',', ' '), '', $sc_price_premium); ?>,
      mst: "<?php echo esc_js($sc_mst); ?>",
      copyrightYear: "<?php echo esc_js($sc_copyright_year); ?>",
      mediaBase: "<?php echo esc_js($sc_uploads_url); ?>",
    };
  </script>

  <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
  <script>
    // ===== SPA ROUTING FOR DETAIL PAGES =====
    const PAGES = {
      // FEATURES
      'feature-room': {
        type: 'feature',
        title: 'Quản lý phòng & sơ đồ tòa nhà',
        subtitle: 'Nắm trạng thái từng phòng, từng khu, từng tầng trong một màn hình trực quan.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/></svg>`,
        pains: [
          'Không có sơ đồ tổng thể để biết phòng nào đang trống, đang ở, đang giữ chỗ, đang sửa chữa hoặc sắp hết hạn.',
          'Khi quy mô lên vài chục đến vài trăm phòng, rà soát thủ công bằng Excel dễ bỏ sót phòng trống hoặc nhầm tình trạng khai thác.',
          'Khó đối chiếu giữa dữ liệu phòng và dữ liệu cư trú khi một phòng có nhiều người ở ghép, nhiều lần chuyển phòng.',
          'Không nhìn được công suất sử dụng theo từng khu để ra quyết định điều chỉnh giá hoặc cải tạo phòng.'
        ],
        supports: [
          'Thiết lập cấu trúc theo cơ sở, dãy, tầng, phòng và giường để phản ánh đúng mô hình lưu trú thực tế.',
          'Hiển thị trạng thái phòng rõ ràng: đang trống, đang ở, giữ chỗ, sắp hết hạn, đang bảo trì.',
          'Liên kết mỗi phòng với người thuê, hợp đồng, tiền cọc, công nợ và trạng thái cư trú theo một điểm nhìn duy nhất.',
          'Theo dõi tỷ lệ lấp đầy theo khu hoặc toàn cơ sở để hỗ trợ điều hành và mở rộng quy mô.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/></svg>`,
            title: 'Sơ đồ trực quan',
            desc: 'Sơ đồ tòa nhà hoặc sơ đồ khu lưu trú theo khu – tầng – phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M3 4h18M3 10h18M3 16h18"/></svg>`,
            title: 'Danh sách & bộ lọc',
            desc: 'Lọc theo trạng thái, loại phòng, mức giá, người phụ trách.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 9v4l3 2M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Cảnh báo sắp trống',
            desc: 'Cảnh báo phòng sắp hết hợp đồng để chuẩn bị quay vòng khách.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>`,
            title: 'Thống kê công suất',
            desc: 'Tỷ lệ lấp đầy theo khu, theo tầng hoặc theo toàn cơ sở.'
          }
        ],
        benefits: [
          'Giảm thời gian kiểm tra thủ công, nhìn toàn cảnh cơ sở trong vài giây.',
          'Hạn chế thất thoát doanh thu do bỏ sót phòng trống.',
          'Hỗ trợ ra quyết định nhanh hơn về lấp phòng và bảo trì.',
          'Tạo nền dữ liệu sạch để các phân hệ hợp đồng và công nợ đồng bộ.'
        ],
        audience: ['Chủ nhà trọ từ 20 – 200 phòng', 'Đơn vị vận hành nhiều dãy trọ', 'Mô hình ký túc xá mini', 'Căn hộ dịch vụ cần quản lý theo phòng – giường'],
        cta: 'Đừng để quản lý thủ công làm chậm sự phát triển của bạn',
        stats: [{
          val: '85%',
          lbl: 'Giảm thời gian kiểm tra'
        }, {
          val: '100%',
          lbl: 'Minh bạch trạng thái phòng'
        }, {
          val: '2x',
          lbl: 'Tốc độ quay vòng phòng'
        }]
      },

      'feature-tenant': {
        type: 'feature',
        title: 'Quản lý người thuê & hồ sơ cư trú',
        subtitle: 'Chuẩn hóa hồ sơ người ở, lịch sử cư trú và trạng thái tạm trú – tạm vắng trong một hệ thống tập trung.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>`,
        pains: [
          'Thông tin người thuê, người ở cùng và giấy tờ tùy thân nằm rải rác ở sổ tay, Zalo, file ảnh hoặc nhiều file Excel.',
          'Khó xác định chính xác mỗi phòng đang có bao nhiêu người ở thực tế, ai đang tạm vắng, ai đã rời đi chưa cập nhật.',
          'Khi cần tra cứu hồ sơ để hỗ trợ khai báo cư trú, đội vận hành mất nhiều thời gian tìm kiếm.',
          'Không có lịch sử cư trú rõ ràng nên khó kiểm soát các lần chuyển phòng, đổi người ở cùng.'
        ],
        supports: [
          'Lưu hồ sơ tập trung cho từng người thuê và người ở cùng: thông tin cá nhân, giấy tờ, liên hệ khẩn cấp.',
          'Theo dõi trạng thái cư trú: đang ở, tạm vắng, đã rời đi; lưu lại lịch sử cập nhật để dễ đối chiếu.',
          'Liên kết hồ sơ cư trú với phòng, hợp đồng, tiền cọc, khoản phải thu.',
          'Hỗ trợ chuẩn hóa dữ liệu phục vụ quản lý cư trú bài bản khi cơ sở mở rộng quy mô.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
            title: 'Hồ sơ cá nhân đầy đủ',
            desc: 'CCCD/hộ chiếu, nghề nghiệp, quê quán, số điện thoại, liên hệ khẩn cấp.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>`,
            title: 'Người ở cùng',
            desc: 'Danh sách người ở cùng theo từng phòng và từng đợt vào ở.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 8v4l3 3M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Lịch sử cư trú',
            desc: 'Ngày vào ở, chuyển phòng, tạm vắng, rời đi, quay lại đầy đủ.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`,
            title: 'Bộ lọc & cảnh báo',
            desc: 'Lọc theo trạng thái cư trú, cảnh báo hồ sơ còn thiếu thông tin.'
          }
        ],
        benefits: [
          'Dữ liệu người ở được tổ chức rõ ràng và dễ tra cứu khi cần xác minh.',
          'Giảm rủi ro sai lệch giữa số người trong hệ thống và số người ở thực tế.',
          'Tạo nền tảng cho quản lý tạm trú – tạm vắng bài bản, nhất là mô hình ở ghép.',
          'Tăng tính minh bạch giữa chủ cơ sở, nhân viên vận hành và khách thuê.'
        ],
        audience: ['Nhà trọ nhiều người ở ghép', 'Ký túc xá mini theo phòng và theo giường', 'Căn hộ dịch vụ và homestay cần hồ sơ tập trung'],
        cta: 'Đăng ký Demo để xem luồng quản lý hồ sơ người thuê, người ở cùng và lịch sử cư trú trên StayCloud.',
        stats: [{
          val: '100%',
          lbl: 'Dữ liệu cư trú tập trung'
        }, {
          val: '-80%',
          lbl: 'Thời gian tra cứu hồ sơ'
        }, {
          val: '3x',
          lbl: 'Nhanh hơn khi kiểm tra'
        }]
      },

      'feature-contract': {
        type: 'feature',
        title: 'Quản lý hợp đồng & tiền cọc',
        subtitle: 'Theo dõi hiệu lực hợp đồng, phụ lục, đặt cọc và hoàn cọc minh bạch theo từng phòng và từng khách thuê.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>`,
        pains: [
          'Hợp đồng nằm rải rác theo file cá nhân hoặc bản giấy, khó kiểm tra tình trạng hiệu lực.',
          'Dễ quên ngày hết hạn, ngày gia hạn, điều khoản đặc biệt hoặc thay đổi về số người ở.',
          'Tiền cọc không được theo dõi tập trung dẫn đến nhầm lẫn khi khấu trừ hoặc hoàn trả.',
          'Khi khách chuyển phòng hoặc đổi người đứng tên, hồ sơ hợp đồng rất dễ đứt mạch.'
        ],
        supports: [
          'Lưu hợp đồng theo từng phòng, từng khách thuê và từng thời điểm hiệu lực.',
          'Theo dõi nhắc hạn, gia hạn, phụ lục phát sinh, điều chỉnh giá thuê hoặc thay đổi thành viên ở cùng.',
          'Quản lý số tiền cọc, trạng thái giữ cọc, khấu trừ, hoàn cọc và liên kết với công nợ cuối kỳ.',
          'Cho phép đội vận hành tra cứu hồ sơ nhanh khi xử lý tranh chấp, thanh lý hoặc quay vòng phòng.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M9 12l2 2 4-4M7 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2h-3"/></svg>`,
            title: 'Tổng quan hợp đồng',
            desc: 'Hợp đồng đang hiệu lực, sắp hết hạn, đã thanh lý theo từng cơ sở.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Tiền cọc minh bạch',
            desc: 'Thông tin tiền cọc, trạng thái giữ, khấu trừ và hoàn cọc từng hợp đồng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 9v4l3 2M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Nhắc hạn thông minh',
            desc: 'Cảnh báo hợp đồng sắp hết hạn 7, 15 hoặc 30 ngày trước.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>`,
            title: 'Lịch sử phụ lục',
            desc: 'Điều chỉnh giá thuê, gia hạn thời gian, thay đổi thành viên ở.'
          }
        ],
        benefits: [
          'Chủ động trong việc gia hạn, tái lấp phòng và giữ dòng tiền ổn định.',
          'Giảm thất thoát hoặc tranh cãi liên quan đến tiền cọc và chi phí cuối kỳ.',
          'Dễ theo dõi vòng đời thuê của từng khách, từng phòng và từng cơ sở.',
          'Tăng độ chuyên nghiệp khi làm việc với khách thuê trung hạn, dài hạn.'
        ],
        audience: ['Nhà trọ cao cấp, căn hộ dịch vụ', 'Đơn vị quản lý nhiều hợp đồng cùng lúc', 'Cơ sở cần chuẩn hóa từ nhận cọc đến thanh lý'],
        cta: 'Đăng ký Demo để xem luồng hợp đồng, nhắc hạn, phụ lục và quản lý tiền cọc trên StayCloud.',
        stats: [{
          val: '0',
          lbl: 'Hợp đồng hết hạn bị bỏ sót'
        }, {
          val: '100%',
          lbl: 'Minh bạch tiền cọc'
        }, {
          val: '-65%',
          lbl: 'Rủi ro tranh chấp'
        }]
      },

      'feature-utilities': {
        type: 'feature',
        title: 'Quản lý điện nước & dịch vụ',
        subtitle: 'Tính đúng, tính đủ và lưu lịch sử chỉ số minh bạch cho từng phòng, từng hợp đồng.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>`,
        pains: [
          'Nhập số điện nước thủ công dễ nhầm phòng, nhầm chỉ số hoặc sai công thức tính.',
          'Mỗi kỳ tính tiền phải cộng thêm nhiều dịch vụ như internet, gửi xe, vệ sinh, phí quản lý, máy giặt.',
          'Không có lịch sử rõ ràng để đối chiếu khi khách thuê hỏi lại hoặc nghi ngờ sai lệch.',
          'Khó xử lý các trường hợp đổi người thuê giữa kỳ hoặc chốt tiền khi khách rời đi.'
        ],
        supports: [
          'Ghi nhận chỉ số theo kỳ và lưu lịch sử đầy đủ để đối chiếu dễ dàng.',
          'Thiết lập biểu phí điện, nước và dịch vụ theo mô hình từng cơ sở hoặc từng loại phòng.',
          'Tự động cộng các khoản phát sinh vào khoản phải thu theo phòng hoặc theo hợp đồng.',
          'Liên kết dữ liệu điện nước với công nợ để hỗ trợ chốt tiền nhanh và minh bạch.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>`,
            title: 'Lịch sử chỉ số',
            desc: 'Chỉ số đầu kỳ, cuối kỳ, mức tiêu thụ và số tiền theo từng phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Biểu phí linh hoạt',
            desc: 'Thiết lập biểu giá riêng cho từng cơ sở hoặc từng nhóm phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 9v4l3 2M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Nhiều loại dịch vụ',
            desc: 'Internet, gửi xe, vệ sinh, phí quản lý và các dịch vụ phát sinh.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>`,
            title: 'Cảnh báo bất thường',
            desc: 'Phát hiện chỉ số bất thường để kiểm tra lại trước khi chốt phí.'
          }
        ],
        benefits: [
          'Giảm sai sót thủ công và rút ngắn thời gian tính phí hàng tháng.',
          'Tăng tính minh bạch với khách thuê nhờ có lịch sử đối chiếu rõ ràng.',
          'Giúp chủ cơ sở kiểm soát doanh thu dịch vụ tốt hơn.',
          'Hỗ trợ vận hành ổn định khi số lượng phòng tăng và nhiều nhân sự tham gia.'
        ],
        audience: ['Nhà trọ có từ vài chục phòng trở lên', 'Căn hộ dịch vụ nhiều loại phí phát sinh', 'Mô hình cần chốt chi phí nhanh khi khách đổi phòng hoặc rời đi'],
        cta: 'Đăng ký Demo để xem cách StayCloud ghi nhận chỉ số, tính phí điện nước và gộp dịch vụ phát sinh cho từng phòng.',
        stats: [{
          val: '-90%',
          lbl: 'Sai sót tính điện nước'
        }, {
          val: '5 phút',
          lbl: 'Chốt phí toàn cơ sở'
        }, {
          val: '100%',
          lbl: 'Minh bạch với khách thuê'
        }]
      },

      'feature-finance': {
        type: 'feature',
        title: 'Quản lý thu chi & công nợ',
        subtitle: 'Kiểm soát dòng tiền, khoản phải thu và tình trạng thanh toán minh bạch theo từng khách và từng cơ sở.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
        pains: [
          'Không theo dõi được đầy đủ khoản phải thu của từng phòng sau khi cộng tiền thuê, điện nước và dịch vụ.',
          'Khó phân biệt khách nào đã thanh toán một phần, khách nào nợ kéo dài hoặc lịch sử thanh toán không ổn định.',
          'Các khoản chi vận hành như sửa chữa, vệ sinh, bảo trì thường bị ghi rời rạc, khó đánh giá hiệu quả.',
          'Khi làm báo cáo cuối tháng, số liệu thu – chi không đồng nhất giữa nhiều file và nhiều người phụ trách.'
        ],
        supports: [
          'Quản lý khoản phải thu theo từng phòng, từng hợp đồng và từng kỳ thanh toán.',
          'Theo dõi lịch sử thanh toán, tình trạng nợ, số tiền còn thiếu và các nhắc nhở công nợ.',
          'Ghi nhận các khoản chi vận hành để kiểm soát lợi nhuận thực tế của từng cơ sở.',
          'Kết nối với dữ liệu điện nước, dịch vụ, hợp đồng và tiền cọc để tạo dòng dữ liệu tài chính xuyên suốt.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>`,
            title: 'Khoản phải thu',
            desc: 'Đến hạn, quá hạn, đã thu một phần hoặc đã thu đủ theo từng phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/></svg>`,
            title: 'Lịch sử thanh toán',
            desc: 'Theo dõi từng giao dịch thu của từng người thuê và từng phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Sổ quỹ thu – chi',
            desc: 'Ghi nhận thu chi vận hành theo từng cơ sở hoặc toàn hệ thống.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>`,
            title: 'Thống kê tuổi nợ',
            desc: 'Phân tích công nợ tồn và tuổi nợ để ưu tiên xử lý đúng trọng tâm.'
          }
        ],
        benefits: [
          'Minh bạch dòng tiền và giảm thất thoát do bỏ sót khoản phải thu.',
          'Biết chính xác doanh thu thực nhận và áp lực công nợ hiện tại.',
          'Tăng khả năng kiểm soát khi nhiều nhân viên cùng tham gia thu tiền.',
          'Tạo nền tảng cho báo cáo vận hành và quyết định mở rộng quy mô.'
        ],
        audience: ['Chủ nhà trọ cần kiểm soát công nợ hàng tháng chặt chẽ', 'Đơn vị vận hành nhiều cơ sở', 'Mô hình cần tách rõ thu – chi và lợi nhuận vận hành'],
        cta: 'Đăng ký Demo để xem cách StayCloud theo dõi khoản phải thu, lịch sử thanh toán và công nợ theo từng phòng.',
        stats: [{
          val: '-70%',
          lbl: 'Thất thoát công nợ'
        }, {
          val: '100%',
          lbl: 'Minh bạch dòng tiền'
        }, {
          val: '3x',
          lbl: 'Nhanh hơn chốt tháng'
        }]
      },

      'feature-dashboard': {
        type: 'feature',
        title: 'Dashboard & báo cáo vận hành',
        subtitle: 'Nắm toàn cảnh cơ sở trên một màn hình để điều hành nhanh và ra quyết định dựa trên dữ liệu.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><rect x="14" y="7" width="5" height="5" rx="1"/><path d="M6 8h4M6 11h3"/></svg>`,
        pains: [
          'Số liệu nằm rải rác ở nhiều file, người quản lý không có cái nhìn tức thời về tình hình cơ sở.',
          'Khó biết hôm nay có bao nhiêu phòng trống, hợp đồng sắp hết hạn, khoản công nợ quá hạn.',
          'Không đo được hiệu quả vận hành theo từng khu để ra quyết định phân bổ nguồn lực.',
          'Mỗi lần cần báo cáo cuối tuần hoặc cuối tháng đều phải ghép dữ liệu thủ công.'
        ],
        supports: [
          'Tổng hợp dữ liệu phòng, cư trú, hợp đồng, công nợ và thu chi lên dashboard tập trung.',
          'Hiển thị các chỉ số quan trọng như tỷ lệ lấp đầy, phòng sắp trống, hợp đồng sắp hết hạn.',
          'Cho phép lọc theo cơ sở, khu, thời gian hoặc nhóm phòng để phục vụ điều hành chi tiết.',
          'Hỗ trợ xuất báo cáo nhanh cho chủ cơ sở, quản lý vùng hoặc đội vận hành.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>`,
            title: 'Dashboard tổng quan',
            desc: 'Theo dõi theo ngày, tuần, tháng với đầy đủ chỉ số vận hành.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>`,
            title: 'Báo cáo lấp phòng',
            desc: 'Tỷ lệ lấp đầy, biến động người ở và tỷ lệ gia hạn theo kỳ.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Báo cáo doanh thu',
            desc: 'Thu – chi, công nợ, khoản đã thu và khoản còn thiếu theo cơ sở.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>`,
            title: 'Bảng cảnh báo',
            desc: 'Hợp đồng sắp hết hạn, hồ sơ thiếu, nợ quá hạn cần xử lý ngay.'
          }
        ],
        benefits: [
          'Ra quyết định nhanh hơn thay vì dựa vào cảm tính hoặc số liệu chậm.',
          'Giảm đáng kể thời gian tổng hợp báo cáo cho chủ cơ sở.',
          'Nhìn rõ điểm nghẽn theo từng khu để xử lý đúng trọng tâm.',
          'Tăng khả năng kiểm soát khi mở rộng lên nhiều cơ sở.'
        ],
        audience: ['Chủ cơ sở muốn màn hình điều hành tổng quan', 'Quản lý vùng theo dõi nhiều cơ sở cùng lúc', 'Mô hình đang mở rộng, cần quyết định dựa trên dữ liệu'],
        cta: 'Đăng ký Demo để xem dashboard điều hành và bộ báo cáo vận hành của StayCloud trong bối cảnh cơ sở lưu trú tại TP.HCM.',
        stats: [{
          val: '1 màn hình',
          lbl: 'Toàn cảnh cơ sở'
        }, {
          val: '-85%',
          lbl: 'Thời gian tổng hợp báo cáo'
        }, {
          val: 'Real-time',
          lbl: 'Cập nhật số liệu'
        }]
      },

      'feature-security': {
        type: 'feature',
        title: 'Phân quyền & bảo mật dữ liệu',
        subtitle: 'Kiểm soát ai được xem, ai được sửa, ai được duyệt trên từng nhóm dữ liệu nhạy cảm.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>`,
        pains: [
          'Nhiều người cùng thao tác trên dữ liệu nhưng không có ranh giới rõ giữa người xem, người sửa và người duyệt.',
          'Hồ sơ cư trú, giấy tờ tùy thân và công nợ là dữ liệu nhạy cảm đang được chia sẻ theo cách thủ công.',
          'Khó truy vết ai đã cập nhật thông tin, xóa dữ liệu hoặc thay đổi trạng thái hợp đồng, công nợ.',
          'Khi mở rộng lên nhiều cơ sở, quản lý truy cập bằng một tài khoản chung trở nên rất rủi ro.'
        ],
        supports: [
          'Phân quyền theo vai trò và theo phạm vi cơ sở: chủ cơ sở, quản lý, lễ tân, vận hành, kế toán.',
          'Giới hạn quyền xem và quyền sửa trên từng nhóm dữ liệu như hồ sơ cư trú, hợp đồng, công nợ.',
          'Hỗ trợ truy vết thao tác để tăng tính minh bạch trong quá trình vận hành.',
          'Góp phần chuẩn hóa quy trình làm việc nội bộ khi cơ sở tăng nhân sự.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>`,
            title: 'Ma trận phân quyền',
            desc: 'Phân quyền theo vai trò và theo từng cơ sở cụ thể.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 8v4l3 3M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Nhật ký thao tác',
            desc: 'Lịch sử cập nhật cho các nhóm dữ liệu quan trọng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>`,
            title: 'Giới hạn truy cập',
            desc: 'Cơ chế kiểm soát truy cập đối với thông tin nhạy cảm.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>`,
            title: 'Tài khoản cá nhân',
            desc: 'Tạo tài khoản riêng cho từng nhân sự thay vì dùng chung.'
          }
        ],
        benefits: [
          'Bảo vệ dữ liệu người thuê và giảm rủi ro lộ lọt thông tin nhạy cảm.',
          'Giảm sai sót do nhân sự thao tác ngoài phạm vi được giao.',
          'Tăng trách nhiệm và khả năng truy vết khi có tranh chấp.',
          'Tạo nền tảng quản trị bài bản khi mô hình phát triển từ nhỏ lẻ lên chuyên nghiệp.'
        ],
        audience: ['Đơn vị có từ hai nhân sự vận hành trở lên', 'Cơ sở cần quản lý chặt hợp đồng và công nợ', 'Mô hình nhiều cơ sở, tách phạm vi quyền theo địa điểm'],
        cta: 'Đăng ký Demo để xem cách StayCloud thiết kế quyền truy cập theo vai trò và theo cơ sở.',
        stats: [{
          val: '5 cấp',
          lbl: 'Phân quyền theo vai trò'
        }, {
          val: '100%',
          lbl: 'Dữ liệu được bảo vệ'
        }, {
          val: '0',
          lbl: 'Rủi ro lộ lọt'
        }]
      },

      // SOLUTIONS
      'solution-nhatro': {
        type: 'solution',
        title: 'Giải pháp cho Nhà trọ',
        subtitle: 'Quản lý nhà trọ rõ phòng, rõ người, rõ công nợ và rõ trạng thái cư trú.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>`,
        pains: [
          'Chủ trọ không nắm rõ phòng nào đang trống, phòng nào sắp hết hạn hoặc phòng nào đang nợ tiền.',
          'Một phòng có nhiều người ở nhưng chỉ lưu thông tin người đứng tên, dẫn đến thiếu dữ liệu cư trú thực tế.',
          'Tiền điện nước, dịch vụ và công nợ được ghi chép rời rạc, dễ thất thoát.',
          'Khi cơ sở tăng số lượng phòng, cách quản lý thủ công quá tải và rủi ro pháp lý tăng lên.'
        ],
        supports: [
          'Quản lý trạng thái phòng và công suất lấp đầy trong một màn hình trực quan theo dãy – tầng – phòng.',
          'Lưu hồ sơ người thuê, người ở cùng, lịch sử cư trú và trạng thái tạm vắng hoặc rời đi.',
          'Theo dõi hợp đồng, tiền cọc, điện nước, dịch vụ và công nợ theo từng phòng.',
          'Tổng hợp báo cáo vận hành để chủ trọ biết khu nào đang tốt, khu nào cần xử lý ngay.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/></svg>`,
            title: 'Sơ đồ dãy – tầng – phòng',
            desc: 'Tổ chức dữ liệu phù hợp mô hình nhà trọ thực tế tại TP.HCM.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>`,
            title: 'Người ở ghép',
            desc: 'Quản lý người ở ghép và số người ở thực tế theo từng phòng.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 9v4l3 2M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Nhắc hạn & cảnh báo',
            desc: 'Nhắc hạn hợp đồng, theo dõi nợ và cảnh báo hồ sơ còn thiếu.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>`,
            title: 'Điện nước minh bạch',
            desc: 'Bảng kê điện nước rõ ràng để gửi khách hoặc lưu đối chiếu.'
          }
        ],
        benefits: [
          'Tiết kiệm thời gian quản lý hàng ngày đáng kể.',
          'Giảm thất thoát công nợ và hạn chế sai sót điện nước.',
          'Kiểm soát tốt hơn số người đang ở thực tế, giảm rủi ro pháp lý.',
          'Sẵn sàng mở rộng từ mô hình nhỏ lên mô hình nhiều cơ sở.'
        ],
        audience: ['Chủ nhà trọ từ 5 đến 200 phòng', 'Mô hình nhiều người ở ghép, biến động khách thuê cao', 'Chủ cơ sở muốn chuyển từ quản lý thủ công sang bài bản'],
        cta: 'Đăng ký Demo để xem StayCloud được cấu hình riêng cho mô hình nhà trọ của bạn.',
        stats: [{
          val: '5–200',
          lbl: 'Phòng được hỗ trợ'
        }, {
          val: '-70%',
          lbl: 'Thời gian quản lý'
        }, {
          val: '0',
          lbl: 'Rủi ro bỏ sót công nợ'
        }]
      },

      'solution-homestay': {
        type: 'solution',
        title: 'Giải pháp cho Homestay',
        subtitle: 'Quản lý homestay linh hoạt, gọn vận hành và vẫn kiểm soát tốt thông tin lưu trú.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>`,
        pains: [
          'Khó theo dõi trạng thái phòng theo ngày khi vừa có khách mới, vừa có phòng cần dọn, vừa có dịch vụ phát sinh.',
          'Thông tin khách đến – khách đi nằm ở nhiều kênh khác nhau, đội vận hành dễ bỏ sót.',
          'Doanh thu ngắn hạn và chi phí phát sinh không được tổng hợp rõ theo từng booking hoặc từng phòng.',
          'Thiếu dữ liệu khách lưu trú tập trung làm giảm chất lượng chăm sóc và kiểm soát vận hành.'
        ],
        supports: [
          'Theo dõi phòng theo trạng thái sử dụng trong ngày để hỗ trợ check-in, check-out và chuẩn bị phòng.',
          'Lưu thông tin khách lưu trú tập trung, phục vụ vận hành và tra cứu lại khi cần.',
          'Quản lý doanh thu và dịch vụ phát sinh theo từng lượt lưu trú hoặc từng phòng.',
          'Giúp đội vận hành nhìn nhanh lịch sử phòng, khách đã ở và tình trạng sẵn sàng của phòng.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`,
            title: 'Trạng thái phòng theo ngày',
            desc: 'Đang ở, sắp đến, sắp trả, cần dọn – rõ ràng theo từng ngày.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
            title: 'Hồ sơ khách lưu trú',
            desc: 'Thời gian lưu trú, ghi chú đặc biệt, số lượng người ở đầy đủ.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Dịch vụ phát sinh',
            desc: 'Phụ thu, giặt ủi, thuê xe, minibar và các tiện ích khác.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>`,
            title: 'Doanh thu theo phòng',
            desc: 'Tổng hợp doanh thu theo phòng, theo ngày, theo kỳ.'
          }
        ],
        benefits: [
          'Vận hành gọn hơn và giảm nhầm lẫn giữa các ca làm việc.',
          'Tăng khả năng kiểm soát phòng theo ngày mà không cần ghép nhiều bảng thủ công.',
          'Lưu được dữ liệu khách lưu trú tập trung để phục vụ chăm sóc và quản lý.',
          'Phù hợp cho homestay muốn chuyên nghiệp hóa nhưng chưa muốn dùng hệ thống quá nặng.'
        ],
        audience: ['Homestay nhỏ và vừa tại TP.HCM', 'Mô hình lưu trú ngắn hạn cần quy trình check-in/out rõ ràng', 'Đơn vị cần theo dõi doanh thu và dịch vụ phát sinh theo từng phòng'],
        cta: 'Đăng ký Demo để xem StayCloud vận hành như thế nào với mô hình homestay tại TP.HCM.',
        stats: [{
          val: '< 5 phút',
          lbl: 'Check-in / Check-out'
        }, {
          val: '100%',
          lbl: 'Theo dõi theo ngày'
        }, {
          val: '0',
          lbl: 'Bỏ sót khách đến – đi'
        }]
      },

      'solution-canhoden': {
        type: 'solution',
        title: 'Giải pháp cho Căn hộ dịch vụ',
        subtitle: 'Quản lý căn hộ dịch vụ bài bản, rõ hợp đồng, rõ khách thuê và rõ chi phí vận hành.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>`,
        pains: [
          'Khó quản lý đồng bộ hợp đồng, phụ lục, tiền cọc và phí dịch vụ theo từng căn.',
          'Nhiều khoản thu hàng tháng cần cộng gộp như tiền thuê, điện nước, phí dịch vụ, gửi xe.',
          'Khi vận hành nhiều căn hoặc nhiều tòa, dữ liệu người thuê và trạng thái hợp đồng dễ phân mảnh.',
          'Thiếu phân quyền rõ ràng khi có lễ tân, vận hành, kế toán và quản lý cùng tham gia hệ thống.'
        ],
        supports: [
          'Quản lý từng căn hộ như một đơn vị kinh doanh gắn với hợp đồng, khách thuê và chi phí đi kèm.',
          'Theo dõi tiền cọc, gia hạn, phụ lục, thay đổi người ở và tình trạng thanh toán theo từng căn.',
          'Tổng hợp điện nước, phí dịch vụ và công nợ hàng tháng để chốt tiền chính xác.',
          'Hỗ trợ phân quyền và báo cáo vận hành phù hợp mô hình nhiều nhân sự hoặc nhiều cơ sở.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>`,
            title: 'Hợp đồng theo căn',
            desc: 'Quản lý hợp đồng, tiền cọc và phụ lục theo từng căn hộ.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Bảng kê chi phí',
            desc: 'Tiền thuê, điện nước và phí dịch vụ hàng tháng rõ ràng theo căn.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>`,
            title: 'Dashboard nhiều tòa',
            desc: 'Doanh thu, tỷ lệ lấp căn và công nợ theo từng tòa.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>`,
            title: 'Phân quyền vai trò',
            desc: 'Phân quyền theo vai trò để hạn chế rủi ro dữ liệu.'
          }
        ],
        benefits: [
          'Tăng tính chuyên nghiệp trong vận hành và giao tiếp với khách thuê.',
          'Giảm thất thoát do quản lý rời rạc nhiều khoản phí.',
          'Dễ mở rộng lên nhiều căn, nhiều tòa mà vẫn kiểm soát được chất lượng dữ liệu.',
          'Phù hợp với đơn vị muốn vận hành căn hộ dịch vụ theo chuẩn chuyên nghiệp hơn.'
        ],
        audience: ['Đơn vị cho thuê căn hộ dịch vụ trung hạn, dài hạn', 'Mô hình nhiều căn hoặc nhiều tòa cần báo cáo tập trung', 'Đội vận hành có từ hai vai trò trở lên cần phân quyền rõ'],
        cta: 'Đăng ký Demo để xem StayCloud phù hợp thế nào với mô hình căn hộ dịch vụ của bạn.',
        stats: [{
          val: '100%',
          lbl: 'Minh bạch từng căn'
        }, {
          val: 'Multi-tòa',
          lbl: 'Hỗ trợ nhiều tòa nhà'
        }, {
          val: '5 vai trò',
          lbl: 'Phân quyền linh hoạt'
        }]
      },

      'solution-kytucxa': {
        type: 'solution',
        title: 'Giải pháp cho Ký túc xá mini',
        subtitle: 'Quản lý ký túc xá tập trung, minh bạch số người ở thực tế và kiểm soát cư trú chặt chẽ.',
        icon: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>`,
        pains: [
          'Một phòng có nhiều giường, nhiều người ở nên dữ liệu rất dễ rối nếu chỉ quản lý theo phòng.',
          'Khó biết thời điểm nào còn chỗ trống, ai đã chuyển giường, ai tạm vắng hoặc đã rời đi.',
          'Danh sách cư trú không cập nhật kịp dẫn đến chênh lệch giữa thực tế vận hành và hồ sơ lưu.',
          'Thu phí và đối chiếu công nợ trở nên phức tạp khi số lượng người ở lớn và biến động liên tục.'
        ],
        supports: [
          'Quản lý theo phòng, giường và người ở để phản ánh đúng thực tế ký túc xá mini.',
          'Theo dõi biến động vào ở, chuyển giường, chuyển phòng, tạm vắng và rời đi có lịch sử rõ ràng.',
          'Lưu danh sách cư trú tập trung theo từng khu, từng phòng, từng giường.',
          'Kết nối dữ liệu cư trú với khoản phải thu, công nợ và báo cáo vận hành tổng thể.'
        ],
        focuses: [{
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9M15 9v12"/></svg>`,
            title: 'Sơ đồ phòng – giường',
            desc: 'Sơ đồ phòng – giường – người ở trực quan, dễ theo dõi.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>`,
            title: 'Danh sách cư trú thực tế',
            desc: 'Người đang ở thực tế và danh sách chỗ trống theo thời gian.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 8v4l3 3M12 2a10 10 0 100 20A10 10 0 0012 2z"/></svg>`,
            title: 'Lịch sử chuyển chỗ',
            desc: 'Chuyển giường, chuyển phòng, rời đi đầy đủ lịch sử.'
          },
          {
            icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--sky)" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>`,
            title: 'Thu phí theo người',
            desc: 'Bảng thu phí theo từng người hoặc từng chỗ ở riêng biệt.'
          }
        ],
        benefits: [
          'Kiểm soát chặt số người ở thực tế và giảm rủi ro sai lệch dữ liệu cư trú.',
          'Giảm áp lực quản lý thủ công với mô hình có mật độ người ở cao.',
          'Hỗ trợ vận hành minh bạch hơn khi có nhiều đợt vào ở, chuyển chỗ và rời đi.',
          'Tạo nền tảng để mở rộng mô hình ký túc xá mini theo hướng chuyên nghiệp.'
        ],
        audience: ['Ký túc xá mini cho sinh viên hoặc người đi làm', 'Mô hình nhiều giường, nhiều người ở chung cần kiểm soát chặt', 'Đơn vị muốn chuẩn hóa danh sách cư trú và quy trình thu phí'],
        cta: 'Đăng ký Demo để xem StayCloud quản lý phòng – giường – người ở trong mô hình ký túc xá mini như thế nào.',
        stats: [{
          val: 'Theo giường',
          lbl: 'Quản lý chi tiết'
        }, {
          val: '100%',
          lbl: 'Minh bạch danh sách cư trú'
        }, {
          val: '-80%',
          lbl: 'Thời gian kiểm tra'
        }]
      }
    };

    function renderDetailPage(pageKey) {
      const p = PAGES[pageKey];
      if (!p) return;

      const isFeature = p.type === 'feature';
      const badgeText = isFeature ? 'Tính năng' : 'Giải pháp';

      // Related pages
      const relatedFeatures = Object.entries(PAGES).filter(([k, v]) => v.type === 'feature' && k !== pageKey);
      const relatedSolutions = Object.entries(PAGES).filter(([k, v]) => v.type === 'solution' && k !== pageKey);
      const related = isFeature ? relatedFeatures.slice(0, 6) : relatedSolutions;

      // Build 4 overview cards from focuses
      // Icon circle colors matching the reference layout (soft pastel circles)
      const cardCircleColors = [{
          bg: 'rgba(100,210,230,0.25)',
          stroke: 'var(--sky)'
        },
        {
          bg: 'rgba(240,160,20,0.2)',
          stroke: '#D4880A'
        },
        {
          bg: 'rgba(180,140,240,0.22)',
          stroke: '#7C3AED'
        },
        {
          bg: 'rgba(80,200,130,0.2)',
          stroke: '#059669'
        },
      ];

      const overviewCards = p.focuses.map((f, i) => {
        const c = cardCircleColors[i % cardCircleColors.length];
        return `
          <div class="dp-card">
            <div class="dp-card-icon" style="background:${c.bg};">
              ${f.icon.replace('stroke="var(--sky)"', 'stroke="' + c.stroke + '"')}
            </div>
            <div class="dp-card-title">${f.title}</div>
            <div class="dp-card-desc">${f.desc}</div>
          </div>
        `;
      }).join('');

      // Map page keys to their specific images (pain section index 0)
      // TODO: Upload ảnh lên WP Media Library rồi thay thế path tương đối bằng URL tuyệt đối
      // Ví dụ: SC_DATA.mediaBase + '/feature-room.jpg' → 'https://yourdomain.com/wp-content/uploads/staycloud/feature-room.jpg'
      // Các ảnh cần upload:
      //   images/feature-{room,tenant,contract,utilities,finance,dashboard,security}.png
      //   images/solution-{nhatro,homestay,canhoden,kytucxa}.png
      //   images/feature-*-{2,3,4}.png (pain section images)
      //   images/solution-*-{2,3,4}.png
      //   http://staycloud-landing.local/wp-content/uploads/2026/04/solution_nhatro.jpg, solution_homestay.png, solution_canho.png, solution_ktx.jpg
      const pageImages = {
        'feature-room': SC_DATA.mediaBase + '/feature-room.jpg',
        'feature-tenant': SC_DATA.mediaBase + '/feature-tenant.jpg',
        'feature-contract': SC_DATA.mediaBase + '/feature-contract.jpg',
        'feature-utilities': SC_DATA.mediaBase + '/feature-utilities.jpg',
        'feature-finance': SC_DATA.mediaBase + '/feature-finance.jpg',
        'feature-dashboard': SC_DATA.mediaBase + '/feature-dashboard.jpg',
        'feature-security': SC_DATA.mediaBase + '/feature-security.jpg',
        'solution-nhatro': SC_DATA.mediaBase + '/solution-nhatro.jpg',
        'solution-homestay': SC_DATA.mediaBase + '/solution-homestay.jpg',
        'solution-canhoden': SC_DATA.mediaBase + '/solution-canhoden.jpg',
        'solution-kytucxa': SC_DATA.mediaBase + '/solution-kytucxa.jpg',
      };
      // Per-pain-section images (index 1,2,3 = bài toán/thách thức 2,3,4)
      const painImages = {
        'feature-room': {
          1: SC_DATA.mediaBase + '/feature-room-2.jpg',
          2: SC_DATA.mediaBase + '/feature-room-3.jpg',
          3: SC_DATA.mediaBase + '/feature-room-4.jpg'
        },
        'feature-tenant': {
          1: SC_DATA.mediaBase + '/feature-tenant-2.jpg',
          2: SC_DATA.mediaBase + '/feature-tenant-3.jpg',
          3: SC_DATA.mediaBase + '/feature-tenant-4.jpg'
        },
        'feature-contract': {
          1: SC_DATA.mediaBase + '/feature-contract-2.svg',
          2: SC_DATA.mediaBase + '/feature-contract-3.svg',
          3: SC_DATA.mediaBase + '/feature-contract-4.svg'
        },
        'feature-utilities': {
          1: SC_DATA.mediaBase + '/feature-utilities-2.svg',
          2: SC_DATA.mediaBase + '/feature-utilities-3.svg',
          3: SC_DATA.mediaBase + '/feature-utilities-4.svg'
        },
        'feature-finance': {
          1: SC_DATA.mediaBase + '/feature-finance-2.jpg',
          2: SC_DATA.mediaBase + '/feature-finance-3.jpg',
          3: SC_DATA.mediaBase + '/feature-finance-4.jpg'
        },
        'feature-dashboard': {
          1: SC_DATA.mediaBase + '/feature-dashboard-2.jpg',
          2: SC_DATA.mediaBase + '/feature-dashboard-3.jpg',
          3: SC_DATA.mediaBase + '/feature-dashboard-4.jpg'
        },
        'feature-security': {
          1: SC_DATA.mediaBase + '/feature-security-2.jpg',
          2: SC_DATA.mediaBase + '/feature-security-3.jpg',
          3: SC_DATA.mediaBase + '/feature-security-4.jpg'
        },
        'solution-nhatro': {
          1: SC_DATA.mediaBase + '/solution-nhatro-2.jpg',
          2: SC_DATA.mediaBase + '/solution-nhatro-3.jpg',
          3: SC_DATA.mediaBase + '/solution-nhatro-4.jpg'
        },
        'solution-homestay': {
          1: SC_DATA.mediaBase + '/solution-homestay-2.jpg',
          2: SC_DATA.mediaBase + '/solution-homestay-3.jpg',
          3: SC_DATA.mediaBase + '/solution-homestay-4.jpg'
        },
        'solution-canhoden': {
          1: SC_DATA.mediaBase + '/solution-canhoden-2.jpg',
          2: SC_DATA.mediaBase + '/solution-canhoden-3.jpg',
          3: SC_DATA.mediaBase + '/solution-canhoden-3.jpg'
        },
        'solution-kytucxa': {
          1: SC_DATA.mediaBase + '/solution-kytucxa.jpg',
          2: SC_DATA.mediaBase + '/solution-kytucxa.jpg',
          3: SC_DATA.mediaBase + '/solution-kytucxa.jpg'
        }
      };
      const pageImg = pageImages[pageKey] || null;

      const buildMockScreen = (idx) => {
        // Use pain-specific image if available
        const painImg = (painImages[pageKey] || {})[idx];
        if (painImg) {
          return `<img src="${painImg}" alt="${p.title} – bài toán ${idx + 1}" style="width:100%;border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,0.25);" loading="lazy"/>`;
        }
        if (pageImg && idx === 0) {
          return `<img src="${pageImg}" alt="${p.title}" style="width:100%;border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,0.25);" loading="lazy"/>`;
        }

        // --- High-Quality HTML/CSS Mockups for missing images ---
        const colors = [
          ['#0f172a', '#1e293b'], // Dark Navy
          ['#059669', '#10b981'], // Emerald
          ['#ea580c', '#f97316'], // Orange
          ['#4f46e5', '#6366f1'], // Indigo
          ['#0284c7', '#0ea5e9'], // Sky
        ];
        const theme = colors[Math.floor(Math.random() * colors.length)];

        // Layout variables based on context
        let contentHtml = '';
        const layoutType = (idx + pageKey.length) % 4; // pseudo-random layout type

        if (layoutType === 0) {
          // Dashboard / Chart Layout
          contentHtml = `
            <div style="display:flex; gap:10px; margin-bottom:15px; height:80px;">
              <div style="flex:1; background:rgba(255,255,255,0.1); border-radius:6px; display:flex; align-items:flex-end; padding:8px; gap:4px;">
                <div style="width:20%; height:40%; background:var(--sky); border-radius:3px;"></div>
                <div style="width:20%; height:70%; background:var(--sky); border-radius:3px;"></div>
                <div style="width:20%; height:50%; background:rgba(255,255,255,0.3); border-radius:3px;"></div>
                <div style="width:20%; height:90%; background:var(--sky); border-radius:3px;"></div>
                <div style="width:20%; height:60%; background:var(--orange); border-radius:3px;"></div>
              </div>
              <div style="width:80px; background:rgba(255,255,255,0.05); border-radius:6px; display:flex; align-items:center; justify-content:center;">
                <div style="width:50px; height:50px; border-radius:50%; border:4px solid var(--sky); border-top-color:var(--orange); transform:rotate(45deg);"></div>
              </div>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
              <div style="width:40%; height:12px; background:rgba(255,255,255,0.2); border-radius:4px;"></div>
              <div style="width:20%; height:12px; background:var(--sky); border-radius:4px;"></div>
            </div>
            <div style="width:100%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px; margin-bottom:8px;"></div>
            <div style="width:80%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px;"></div>
          `;
        } else if (layoutType === 1) {
          // Data Grid / List Layout
          contentHtml = `
            <div style="display:flex; gap:8px; margin-bottom:12px;">
              <div style="padding:4px 12px; background:var(--sky); border-radius:12px; height:16px; width:40px;"></div>
              <div style="padding:4px 12px; background:rgba(255,255,255,0.1); border-radius:12px; height:16px; width:60px;"></div>
              <div style="padding:4px 12px; background:rgba(255,255,255,0.1); border-radius:12px; height:16px; width:50px;"></div>
            </div>
            ${[1, 2, 3, 4].map(j => `
              <div style="display:flex; align-items:center; padding:10px; background:rgba(255,255,255,0.05); border-radius:6px; margin-bottom:8px; gap:12px;">
                <div style="width:24px; height:24px; border-radius:50%; background:rgba(255,255,255,0.2);"></div>
                <div style="flex:1;">
                  <div style="width:60%; height:8px; background:rgba(255,255,255,0.3); border-radius:4px; margin-bottom:6px;"></div>
                  <div style="width:40%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px;"></div>
                </div>
                <div style="width:20%; height:16px; background:var(--sky-dark); border-radius:4px;"></div>
              </div>
            `).join('')}
          `;
        } else if (layoutType === 2) {
          // Contract / Document Layout
          contentHtml = `
            <div style="display:flex; gap:15px; height:100%;">
              <div style="flex:2; background:rgba(255,255,255,0.05); border-radius:6px; padding:15px;">
                <div style="width:30%; height:14px; background:rgba(255,255,255,0.3); border-radius:4px; margin-bottom:15px;"></div>
                <div style="width:100%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px; margin-bottom:8px;"></div>
                <div style="width:90%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px; margin-bottom:8px;"></div>
                <div style="width:95%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px; margin-bottom:15px;"></div>
                <div style="display:flex; gap:10px;">
                  <div style="width:40px; height:40px; border-radius:6px; background:rgba(255,255,255,0.1);"></div>
                  <div style="width:40px; height:40px; border-radius:6px; background:rgba(255,255,255,0.1);"></div>
                </div>
              </div>
              <div style="flex:1; display:flex; flex-direction:column; gap:10px;">
                <div style="padding:10px; background:rgba(255,255,255,0.1); border-radius:6px; border-left:3px solid var(--orange);">
                  <div style="width:80%; height:8px; background:rgba(255,255,255,0.4); border-radius:4px; margin-bottom:6px;"></div>
                  <div style="width:50%; height:6px; background:rgba(255,255,255,0.2); border-radius:3px;"></div>
                </div>
                <div style="padding:10px; background:rgba(255,255,255,0.05); border-radius:6px; border-left:3px solid var(--sky);">
                  <div style="width:70%; height:8px; background:rgba(255,255,255,0.3); border-radius:4px; margin-bottom:6px;"></div>
                  <div style="width:60%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px;"></div>
                </div>
              </div>
            </div>
          `;
        } else {
          // Kanban / Cards Layout
          contentHtml = `
            <div style="display:flex; gap:10px; overflow:hidden;">
              ${[1, 2, 3].map(col => `
                <div style="flex:1; background:rgba(255,255,255,0.03); border-radius:8px; padding:10px;">
                  <div style="width:50%; height:10px; background:rgba(255,255,255,0.2); border-radius:4px; margin-bottom:12px;"></div>
                  <div style="background:rgba(255,255,255,0.1); border-radius:6px; padding:10px; margin-bottom:8px;">
                     <div style="width:80%; height:6px; background:rgba(255,255,255,0.4); border-radius:3px; margin-bottom:6px;"></div>
                     <div style="width:40%; height:6px; background:rgba(255,255,255,0.2); border-radius:3px; margin-bottom:10px;"></div>
                     <div style="display:flex; justify-content:space-between;">
                        <div style="width:16px; height:16px; border-radius:50%; background:var(${col===1?'--green':col===2?'--orange':'--sky'});"></div>
                        <div style="width:30px; height:12px; background:rgba(255,255,255,0.1); border-radius:10px;"></div>
                     </div>
                  </div>
                  ${col < 3 ? `
                  <div style="background:rgba(255,255,255,0.05); border-radius:6px; padding:10px;">
                     <div style="width:90%; height:6px; background:rgba(255,255,255,0.3); border-radius:3px; margin-bottom:6px;"></div>
                     <div style="width:60%; height:6px; background:rgba(255,255,255,0.1); border-radius:3px;"></div>
                  </div>
                  ` : ''}
                </div>
              `).join('')}
            </div>
          `;
        }

        return `
          <div class="dp-mock-screen" style="background:linear-gradient(135deg,${theme[0]},${theme[1]}); padding:0; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 15px 35px rgba(0,0,0,0.2);">
            <div class="dp-mock-header" style="background:rgba(0,0,0,0.2); padding:10px 15px; border-bottom:1px solid rgba(255,255,255,0.05);">
              <div class="dp-mock-dot r"></div>
              <div class="dp-mock-dot y"></div>
              <div class="dp-mock-dot g"></div>
              <div class="dp-mock-title-bar" style="background:rgba(255,255,255,0.1);"></div>
            </div>
            <div style="padding:20px; flex:1; display:flex; flex-direction:column;">
              ${contentHtml}
            </div>
          </div>
        `;
      };

      const painSections = p.pains.map((pain, i) => {
        const isReverse = i % 2 === 1;
        const altBg = i % 2 === 1 ? 'alt-bg' : '';
        const support = p.supports[i] || '';
        return `
          <div class="dp-feature-section ${altBg}">
            <div class="dp-feature-inner ${isReverse ? 'reverse' : ''}">
              <div class="dp-feature-text">
                <div class="dp-feature-label">${isFeature ? 'Bài toán ' + (i + 1) : 'Thách thức ' + (i + 1)}</div>
                <h3 class="dp-feature-title">${(pain.split('. ')[0].length < 60 ? pain.split('. ')[0] : pain.split('. ')[0].substring(0, 55) + '...')}.</h3>
                <p class="dp-feature-desc">${pain}</p>
                ${support ? `
                  <div class="dp-feature-list">
                    <div class="dp-feature-list-item">
                      <div class="dot"></div>
                      <span>${support}</span>
                    </div>
                  </div>
                ` : ''}
              </div>
              <div class="dp-feature-img">
                ${buildMockScreen(i)}
              </div>
            </div>
          </div>
        `;
      }).join('');

      // FAQ items from focuses
      const faqItems = [{
          q: `${p.title} giải quyết vấn đề gì?`,
          a: p.subtitle
        },
        ...p.focuses.map(f => ({
          q: `${f.title} hoạt động như thế nào?`,
          a: f.desc
        })),
        {
          q: 'Ai nên sử dụng tính năng này?',
          a: p.audience.join(', ') + '.'
        },
        {
          q: p.cta.split('?')[0] + '?',
          a: p.cta
        },
      ].slice(0, 5);

      const heroPhotos = {
        'feature-room': 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1400&q=80&auto=format&fit=crop',
        'feature-tenant': 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=1400&q=80&auto=format&fit=crop',
        'feature-contract': 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1400&q=80&auto=format&fit=crop',
        'feature-utilities': 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1400&q=80&auto=format&fit=crop',
        'feature-finance': 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1400&q=80&auto=format&fit=crop',
        'feature-dashboard': 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1400&q=80&auto=format&fit=crop',
        'feature-security': 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=1400&q=80&auto=format&fit=crop',
        'solution-nhatro': 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1400&q=80&auto=format&fit=crop',
        'solution-homestay': 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80&auto=format&fit=crop',
        'solution-canhoden': 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=1400&q=80&auto=format&fit=crop',
        'solution-kytucxa': 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1400&q=80&auto=format&fit=crop',
      };
      const heroPhoto = heroPhotos[pageKey] || '';
      const heroBgStyle = heroPhoto ?
        `background: linear-gradient(to right, rgba(5,15,40,0.96) 0%, rgba(5,15,40,0.92) 32%, rgba(5,15,40,0.55) 55%, rgba(5,15,40,0.08) 72%, rgba(5,15,40,0.0) 85%), url('${heroPhoto}') center/cover no-repeat;` :
        '';

      const html = `
        <!-- Hero Banner -->
        <div class="dp-hero" style="${heroBgStyle}">
          <div class="dp-hero-inner">
            <div>
              <h1 class="dp-hero-title">${p.title}</h1>
              <p class="dp-hero-sub">${p.subtitle}</p>
              <div class="dp-hero-cta">
                <a href="#" class="btn-white" onclick="showRegistrationPage();return false;">Dùng thử miễn phí</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Overview 4-card section -->
        <div class="dp-overview">
          <div class="dp-overview-inner">
            <h2 class="dp-section-title">Quản lý & vận hành tự động</h2>
            <div class="dp-cards-4">
              ${overviewCards}
            </div>
          </div>
        </div>

        <!-- Alternating feature sections -->
        ${painSections}



        <!-- Support / Team section -->
        <div class="dp-support-section">
          <div class="dp-support-inner">
            <!-- Centered heading -->
            <div class="dp-support-heading">
              <h2>Đội ngũ chăm sóc khách hàng<br>đồng hành cùng bạn</h2>
              <p><p>Quản lý dễ dàng – Vận hành hiệu quả – Dữ liệu minh bạch.</p></p>
            </div>
            <!-- Image left + checklist right -->
            <div class="dp-support-body">
              <img src="<?php echo esc_url($sc_uploads_url); ?>/tu-van-scaled.jpg" alt="Hỗ trợ tận tâm mọi lúc mọi nơi" style="width: 100%; max-width: 360px; height: 380px; object-fit: cover; border-radius: 16px; align-self: center;" />
              <div class="dp-support-checklist">
                ${p.supports.map(s => `
                  <div class="dp-support-check-item">
                    <div class="dp-check-icon">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span>${s}</span>
                  </div>
                `).join('')}
              </div>
            </div>
          </div>
        </div>



        <!-- CTA Banner -->
        <div class="dp-cta-banner">
          <div class="dp-cta-inner">
            <h2 class="dp-cta-title">Đơn giản hóa quản lý & vận hành cùng StayCloud</h2>
            <p class="dp-cta-sub">${p.cta}</p>
            <div class="dp-cta-btns">
              <a href="tel:${SC_DATA.hotlineHref}" class="btn-primary" style="font-size:0.95rem;padding:0.9rem 2rem; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path
                    d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                </svg>
                ${SC_DATA.hotline}
              </a>
              <a href="#" class="btn-ghost btn-ghost-white" onclick="showPricingPage();return false;" style="font-size:0.95rem;padding:0.9rem 2rem;">
                Bảng giá →
              </a>
            </div>
          </div>
        </div>

        <!-- FAQ Section -->
        <div class="dp-faq-section">
          <div class="dp-faq-inner">
            <div class="dp-section-label">Hỏi & Đáp</div>
            <h2 class="dp-section-title" style="color:var(--sky-dark);margin-bottom:2rem;text-align:left;">Câu hỏi thường gặp về ${p.title}</h2>
            ${faqItems.map((item, i) => `
              <div class="dp-faq-item" id="dp-faq-${i}">
                <button class="dp-faq-q" onclick="toggleDpFaq('dp-faq-${i}')">
                  <span>${item.q}</span>
                  <div class="dp-faq-icon">+</div>
                </button>
                <div class="dp-faq-a">${item.a}</div>
              </div>
            `).join('')}
          </div>
        </div>

        ${buildDpFooter()}
      `;

      document.getElementById('app-detail').innerHTML = html;
    }

    function toggleDpFaq(id) {
      const el = document.getElementById(id);
      if (!el) return;
      const isOpen = el.classList.contains('open');
      document.querySelectorAll('.dp-faq-item.open').forEach(x => x.classList.remove('open'));
      if (!isOpen) el.classList.add('open');
    }

    function navigateTo(pageKey) {
      document.body.classList.add('detail-mode');
      renderDetailPage(pageKey);
      window.scrollTo({
        top: 0,
        behavior: 'instant'
      });
      // Update nav active state
      document.querySelectorAll('.dropdown a').forEach(a => a.classList.remove('nav-dropdown-item-active'));
    }

    function showMain(anchor) {
      document.body.classList.remove('detail-mode');
      document.getElementById('app-detail').innerHTML = '';
      if (anchor) {
        setTimeout(() => {
          const el = document.querySelector(anchor);
          if (el) el.scrollIntoView({
            behavior: 'smooth'
          });
        }, 50);
      } else {
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      }
    }

    function showContact() {
      document.body.classList.add('detail-mode');
      renderContactPage();
      window.scrollTo({
        top: 0,
        behavior: 'instant'
      });
    }

    const BLOG_DATA = [
      // Tin tức ngành lưu trú
      {
        id: 1,
        category: 'tin-tuc-nganh-luu-tru',
        catName: 'Tin tức ngành lưu trú',
        title: 'Thị trường thuê phòng trọ tiếp tục tăng trưởng mạnh trong năm 2026',
        excerpt: 'Những biến động và cơ hội mới cho các chủ đầu tư phòng trọ, căn hộ mini trong bối cảnh nhu cầu nhà ở đô thị nâng cao.',
        image: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '10 Tháng 3, 2026',
        author: 'Nguyễn Văn A'
      },
      {
        id: 2,
        category: 'tin-tuc-nganh-luu-tru',
        catName: 'Tin tức ngành lưu trú',
        title: 'Xu hướng Homestay kết hợp trải nghiệm văn hoá địa phương lên ngôi',
        excerpt: 'Khách du lịch ngày càng ưa chuộng lưu trú gắn với bản sắc địa phương thay vì các khách sạn truyền thống đồng nhất.',
        image: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '05 Tháng 3, 2026',
        author: 'Nguyễn Văn A'
      },
      {
        id: 3,
        category: 'tin-tuc-nganh-luu-tru',
        catName: 'Tin tức ngành lưu trú',
        title: 'Cơn sốt đầu tư căn hộ dịch vụ tại các thành phố vệ tinh',
        excerpt: 'Nhu cầu thuê ngắn hạn và dài hạn tại các khu công nghiệp ven đô đang tạo ra làn sóng đầu tư căn hộ dịch vụ mới.',
        image: 'https://images.unsplash.com/photo-1486325212027-8081e485255e?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '28 Tháng 2, 2026',
        author: 'Trần Bình'
      },

      // Kiến thức vận hành
      {
        id: 4,
        category: 'kien-thuc-van-hanh',
        catName: 'Kiến thức vận hành',
        title: '5 Mẹo tối ưu chi phí vận hành cho chuỗi Homestay',
        excerpt: 'Cắt giảm chi phí không cần thiết từ điện nước đến nhân sự mà vẫn đảm bảo chất lượng phục vụ cho khách lưu trú.',
        image: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='700' height='394' viewBox='0 0 700 394'%3E%3Cdefs%3E%3ClinearGradient id='bg4' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%230092D1'/%3E%3Cstop offset='100%25' stop-color='%23004F8C'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='700' height='394' fill='url(%23bg4)'/%3E%3Ccircle cx='80' cy='80' r='120' fill='white' fill-opacity='0.05'/%3E%3Ccircle cx='640' cy='330' r='140' fill='white' fill-opacity='0.05'/%3E%3Ccircle cx='580' cy='60' r='60' fill='white' fill-opacity='0.06'/%3E%3Cg transform='translate(100,80)'%3E%3Crect x='0' y='80' width='200' height='140' rx='8' fill='white' fill-opacity='0.15'/%3E%3Cpolygon points='100,10 210,85 -10,85' fill='white' fill-opacity='0.25'/%3E%3Crect x='40' y='150' width='50' height='70' rx='4' fill='white' fill-opacity='0.3'/%3E%3Crect x='110' y='130' width='55' height='40' rx='4' fill='white' fill-opacity='0.2'/%3E%3Crect x='40' y='115' width='50' height='30' rx='4' fill='white' fill-opacity='0.2'/%3E%3C/g%3E%3Cg transform='translate(370,60)'%3E%3Ccircle cx='60' cy='60' r='52' fill='%23F0A014' fill-opacity='0.9'/%3E%3Ctext x='60' y='72' text-anchor='middle' fill='white' font-size='38' font-weight='bold' font-family='sans-serif'%3E%E2%82%AB%3C/text%3E%3Cline x1='60' y1='125' x2='60' y2='185' stroke='%234ADE80' stroke-width='5' stroke-linecap='round'/%3E%3Cpolygon points='45,168 60,192 75,168' fill='%234ADE80'/%3E%3Ctext x='60' y='220' text-anchor='middle' fill='%234ADE80' font-size='13' font-weight='700' font-family='sans-serif'%3ETI%E1%BA%BET KI%E1%BB%86M%3C/text%3E%3C/g%3E%3Cg transform='translate(490,55)'%3E%3Crect x='0' y='0' width='160' height='100' rx='10' fill='white' fill-opacity='0.12'/%3E%3Crect x='12' y='18' width='136' height='10' rx='5' fill='white' fill-opacity='0.4'/%3E%3Crect x='12' y='36' width='100' height='8' rx='4' fill='%234ADE80' fill-opacity='0.7'/%3E%3Crect x='12' y='52' width='136' height='8' rx='4' fill='white' fill-opacity='0.3'/%3E%3Crect x='12' y='68' width='80' height='8' rx='4' fill='%23F0A014' fill-opacity='0.7'/%3E%3Ctext x='80' y='96' text-anchor='middle' fill='white' fill-opacity='0.5' font-size='10' font-family='sans-serif'%3EBÁO CÁO CHI PHÍ%3C/text%3E%3C/g%3E%3Cg transform='translate(370,230)'%3E%3Crect x='0' y='0' width='60' height='50' rx='6' fill='white' fill-opacity='0.13'/%3E%3Ctext x='30' y='32' text-anchor='middle' fill='white' font-size='22' font-family='sans-serif'%3E%F0%9F%92%A1%3C/text%3E%3C/g%3E%3Cg transform='translate(450,230)'%3E%3Crect x='0' y='0' width='60' height='50' rx='6' fill='white' fill-opacity='0.13'/%3E%3Ctext x='30' y='32' text-anchor='middle' fill='white' font-size='22' font-family='sans-serif'%3E%F0%9F%94%8C%3C/text%3E%3C/g%3E%3Cg transform='translate(530,230)'%3E%3Crect x='0' y='0' width='60' height='50' rx='6' fill='white' fill-opacity='0.13'/%3E%3Ctext x='30' y='32' text-anchor='middle' fill='white' font-size='22' font-family='sans-serif'%3E%F0%9F%93%8A%3C/text%3E%3C/g%3E%3Crect x='60' y='310' width='580' height='2' rx='1' fill='white' fill-opacity='0.15'/%3E%3Ctext x='350' y='348' text-anchor='middle' fill='white' fill-opacity='0.95' font-size='20' font-weight='700' font-family='sans-serif'%3E5 M%E1%BA%B9o T%E1%BB%91i %C6%AFu Chi Ph%C3%AD V%E1%BA%ADn H%C3%A0nh%3C/text%3E%3Ctext x='350' y='372' text-anchor='middle' fill='white' fill-opacity='0.6' font-size='13' font-family='sans-serif'%3EChu%E1%BB%97i Homestay%3C/text%3E%3C/svg%3E",
        date: '08 Tháng 3, 2026',
        author: 'Trần Bình'
      },
      {
        id: 5,
        category: 'kien-thuc-van-hanh',
        catName: 'Kiến thức vận hành',
        title: 'Quy trình check-in check-out chuyên nghiệp giúp khách hài lòng ngay lần đầu',
        excerpt: 'Xây dựng quy trình đón tiếp chuẩn mực, giao nhận phòng rõ ràng giúp hạn chế tranh chấp và tạo ấn tượng tốt với khách thuê.',
        image: 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '01 Tháng 3, 2026',
        author: 'Phạm Trang'
      },
      {
        id: 6,
        category: 'kien-thuc-van-hanh',
        catName: 'Kiến thức vận hành',
        title: 'Phần mềm quản lý lưu trú – chìa khóa vận hành nhiều cơ sở cùng lúc',
        excerpt: 'So sánh các giải pháp phần mềm hiện có và hướng dẫn lựa chọn công cụ phù hợp khi mở rộng từ 1 lên nhiều cơ sở lưu trú.',
        image: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '22 Tháng 2, 2026',
        author: 'StayCloud Team'
      },

      // Pháp lý & An toàn
      {
        id: 7,
        category: 'phap-ly-an-toan',
        catName: 'Pháp lý & An toàn',
        title: 'Lưu ý khi ký hợp đồng thuê nhà dài hạn',
        excerpt: 'Phân tích các điều khoản quan trọng trong hợp đồng thuê nhà giúp chủ nhà tránh rủi ro tranh chấp với người thuê.',
        image: 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '05 Tháng 3, 2026',
        author: 'Luật sư Lê Linh'
      },
      {
        id: 8,
        category: 'phap-ly-an-toan',
        catName: 'Pháp lý & An toàn',
        title: 'Thủ tục đăng ký kinh doanh cho mô hình nhà trọ theo quy định mới 2026',
        excerpt: 'Hướng dẫn từng bước đăng ký hộ kinh doanh hoặc thành lập doanh nghiệp cho mô hình cho thuê phòng trọ, căn hộ.',
        image: 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '27 Tháng 2, 2026',
        author: 'Luật sư Lê Linh'
      },
      {
        id: 9,
        category: 'phap-ly-an-toan',
        catName: 'Pháp lý & An toàn',
        title: 'PCCC cho nhà trọ: Chủ nhà cần biết gì để không bị phạt?',
        excerpt: 'Tổng hợp các quy định phòng cháy chữa cháy bắt buộc áp dụng cho cơ sở lưu trú nhỏ và vừa theo Nghị định hiện hành.',
        image: 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '18 Tháng 2, 2026',
        author: 'Ban Biên Tập'
      },

      // Mẹo hay & Tối ưu
      {
        id: 10,
        category: 'meo-hay-toi-uu',
        catName: 'Mẹo hay & Tối ưu',
        title: 'Cách setup phòng trọ 15m² đầy đủ tiện nghi',
        excerpt: 'Hướng dẫn sử dụng đồ nội thất thông minh để tối ưu không gian sống cho phòng trọ nhỏ, thu hút khách thuê giá cao.',
        image: 'https://images.unsplash.com/photo-1540518614846-7eded433c457?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '01 Tháng 3, 2026',
        author: 'Phạm Trang'
      },
      {
        id: 11,
        category: 'meo-hay-toi-uu',
        catName: 'Mẹo hay & Tối ưu',
        title: 'Bí quyết đăng tin cho thuê phòng trên các nền tảng để nhanh chóng có khách',
        excerpt: 'Cách viết mô tả hấp dẫn, chụp ảnh đẹp và tối ưu giá thuê để bài đăng luôn xuất hiện đầu trang tìm kiếm.',
        image: 'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '24 Tháng 2, 2026',
        author: 'Nguyễn Văn A'
      },
      {
        id: 12,
        category: 'meo-hay-toi-uu',
        catName: 'Mẹo hay & Tối ưu',
        title: 'Tự động hoá thu tiền thuê: Hết cảnh nhắc nợ mỗi tháng',
        excerpt: 'Ứng dụng các công cụ thanh toán tự động và nhắc nhở thông minh giúp chủ trọ thu tiền đúng hạn mà không mất công theo dõi.',
        image: 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '15 Tháng 2, 2026',
        author: 'StayCloud Team'
      },

      // Câu chuyện thành công
      {
        id: 13,
        category: 'cau-chuyen-thanh-cong',
        catName: 'Câu chuyện thành công',
        title: 'Từ 1 đến 50 phòng trọ: Hành trình của anh Hoàng',
        excerpt: 'Câu chuyện khởi nghiệp quản lý lưu trú đầy cảm hứng và những bài học cần nhớ để mở rộng quy mô kinh doanh hiệu quả.',
        image: 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '25 Tháng 2, 2026',
        author: 'Ban Biên Tập'
      },
      {
        id: 14,
        category: 'cau-chuyen-thanh-cong',
        catName: 'Câu chuyện thành công',
        title: 'Chị Lan và chuỗi 3 Homestay ven hồ: Doanh thu tăng 200% nhờ số hoá vận hành',
        excerpt: 'Từ quản lý thủ công bằng giấy tờ, chị Lan đã chuyển đổi hoàn toàn sang phần mềm và tăng gấp đôi khả năng tiếp nhận khách.',
        image: 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '10 Tháng 2, 2026',
        author: 'Ban Biên Tập'
      },
      {
        id: 15,
        category: 'cau-chuyen-thanh-cong',
        catName: 'Câu chuyện thành công',
        title: 'Anh Minh khởi nghiệp với nhà trọ công nhân: 80 phòng, 1 người quản lý',
        excerpt: 'Bí quyết để một mình điều hành 80 phòng trọ cho công nhân mà không cần nhân viên nhờ quy trình và công nghệ đúng đắn.',
        image: 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '03 Tháng 2, 2026',
        author: 'Ban Biên Tập'
      },

      // Khuyến mãi & Ưu đãi
      {
        id: 16,
        category: 'khuyen-mai-uu-dai',
        catName: 'Khuyến mãi & Ưu đãi',
        title: 'Tặng ngay 3 tháng sử dụng StayCloud miễn phí',
        excerpt: 'Chương trình tri ân khách hàng mới nhân dịp kỷ niệm 2 năm thành lập. Đăng ký ngay để nhận ưu đãi phần mềm StayCloud.',
        image: 'https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '20 Tháng 2, 2026',
        author: 'StayCloud Team'
      },
      {
        id: 17,
        category: 'khuyen-mai-uu-dai',
        catName: 'Khuyến mãi & Ưu đãi',
        title: 'Giảm 30% gói năm – Ưu đãi đặc biệt cho chủ trọ mới đăng ký tháng 3',
        excerpt: 'Chỉ trong tháng 3/2026, khách hàng mới đăng ký gói năm StayCloud được giảm ngay 30% và tặng kèm khoá học vận hành.',
        image: 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '01 Tháng 3, 2026',
        author: 'StayCloud Team'
      },
      {
        id: 18,
        category: 'khuyen-mai-uu-dai',
        catName: 'Khuyến mãi & Ưu đãi',
        title: 'Giới thiệu bạn – Cùng nhận quà: Chương trình referral mới của StayCloud',
        excerpt: 'Giới thiệu 1 chủ trọ đăng ký StayCloud thành công, cả hai cùng được tặng 1 tháng sử dụng miễn phí không giới hạn.',
        image: 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80',
        date: '15 Tháng 1, 2026',
        author: 'StayCloud Team'
      },
    ];

    function blogCardHtml(b) {
      return `
        <a href="#" class="blog-card" onclick="return false;">
          <div class="blog-card-img-wrap">
            <img src="${b.image}" alt="${b.title}" class="blog-card-img" loading="lazy">
          </div>
          <div class="blog-card-content">
            <h3 class="blog-card-title">${b.title}</h3>
            <span class="blog-card-date">${b.date}</span>
          </div>
        </a>`;
    }

    function sidebarItemHtml(b) {
      return '<li><a href="#" onclick="return false;">' + b.title + '</a></li>';
    }

    function sidebarHtml(excludeCategory) {
      const sideItems = BLOG_DATA.filter(b => b.category !== excludeCategory).slice(0, 8);
      return `
        <aside class="blog-page-sidebar">
          <div class="blog-sidebar-box">
            <h3>Bài viết nổi bật</h3>
            <ul class="blog-sidebar-list">
              ${sideItems.map(sidebarItemHtml).join('')}
            </ul>
          </div>
        </aside>`;
    }

    function showBlogPage(category = null) {
      document.body.classList.add('detail-mode');

      const categories = [{
          id: null,
          name: 'Tất cả'
        },
        {
          id: 'tin-tuc-nganh-luu-tru',
          name: 'Tin tức ngành lưu trú'
        },
        {
          id: 'kien-thuc-van-hanh',
          name: 'Kiến thức vận hành'
        },
        {
          id: 'phap-ly-an-toan',
          name: 'Pháp lý & An toàn'
        },
        {
          id: 'meo-hay-toi-uu',
          name: 'Mẹo hay & Tối ưu'
        },
        {
          id: 'cau-chuyen-thanh-cong',
          name: 'Câu chuyện thành công'
        },
        {
          id: 'khuyen-mai-uu-dai',
          name: 'Khuyến mãi & Ưu đãi'
        },
      ];


      let mainContent = '';

      if (category) {
        // Single category view: breadcrumb + grid + sidebar
        const catObj = categories.find(c => c.id === category) || {
          name: category
        };
        const articles = BLOG_DATA.filter(b => b.category === category);
        const cardsHtml = articles.length ?
          articles.map(blogCardHtml).join('') :
          `<div class="blog-empty" style="grid-column:1/-1">
               <p>Chưa có bài viết nào trong chuyên mục này.</p>
             </div>`;

        mainContent = `
          <div class="blog-page-wrap">
            <div class="blog-page-main">
              <div class="blog-cat-detail-header">
                <h2>${catObj.name}</h2>
              </div>
              <div class="blog-section-grid blog-section-grid--wide">
                ${cardsHtml}
              </div>
            </div>
            ${sidebarHtml(category)}
          </div>`;
      } else {
        // All articles view: one section per category
        const catSections = categories.filter(c => c.id !== null).map(c => {
          const arts = BLOG_DATA.filter(b => b.category === c.id).slice(0, 4);
          if (!arts.length) return '';
          return `
            <div class="blog-cat-section">
              <div class="blog-section-header">
                <h2>${c.name}</h2>
                <a href="#" class="blog-section-viewall" onclick="showBlogPage('${c.id}');return false;">
                  Xem tất cả &rsaquo;
                </a>
              </div>
              <div class="blog-section-grid">
                ${arts.map(blogCardHtml).join('')}
              </div>
            </div>`;
        }).join('');

        mainContent = `
          <div class="blog-page-wrap">
            <div class="blog-page-main">
              ${catSections}
            </div>
            ${sidebarHtml(null)}
          </div>`;
      }

      const catLabel = category ?
        (categories.find(c => c.id === category) || {
          name: category
        }).name :
        null;

      const breadcrumb = `
        <div class="blog-breadcrumb-bar">
          <div class="blog-breadcrumb-inner">
            <a href="#" onclick="showMain();return false;">Trang chủ</a>
            <span class="blog-breadcrumb-sep">&rsaquo;</span>
            <span class="blog-breadcrumb-current">${catLabel || 'Blog'}</span>
          </div>
        </div>`;

      const html = `
        <div class="blog-page-container">
          ${breadcrumb}
          ${mainContent}
          ${buildDpFooter()}
        </div>
      `;

      document.getElementById('app-detail').innerHTML = html;
      window.scrollTo({
        top: 0,
        behavior: 'instant'
      });
    }

    function buildDpFooter() {
      return `
        <footer class="dp-footer">
          <div class="dp-footer-wrap">
            <div class="dp-footer-top">
              <div class="dp-footer-brand">
                <img src="" class="dp-footer-logo-img" alt="StayCloud" style="height:34px;width:auto;display:block;margin-bottom:0.75rem;">
                <p>Phần mềm quản lý lưu trú chuyên nghiệp. Chuẩn hóa vận hành, an toàn pháp lý, phát triển bền vững cho mọi mô hình lưu trú tại Việt Nam.</p>
                <ul style="list-style:none;padding:0;margin-top:1rem;display:flex;flex-direction:column;gap:0.45rem;">
                  <li style="font-size:0.82rem;color:rgba(255,255,255,0.55);"><span style="color:rgba(255,255,255,0.75);font-weight:600;margin-right:0.4rem;">MST:</span>${SC_DATA.mst}</li>
                  <li style="font-size:0.82rem;color:rgba(255,255,255,0.55);"><span style="color:rgba(255,255,255,0.75);font-weight:600;margin-right:0.4rem;">Hotline:</span><a href="tel:${SC_DATA.hotlineHref}" style="color:rgba(255,255,255,0.55);text-decoration:none;">${SC_DATA.hotline}</a></li>
                  <li style="font-size:0.82rem;color:rgba(255,255,255,0.55);"><span style="color:rgba(255,255,255,0.75);font-weight:600;margin-right:0.4rem;">Email:</span><a href="mailto:${SC_DATA.email}" style="color:rgba(255,255,255,0.55);text-decoration:none;">${SC_DATA.email}</a></li>
                </ul>
              </div>
              <div class="dp-footer-col">
                <h4>Sản phẩm</h4>
                <ul>
                  <li><a href="#" onclick="navigateTo('feature-room');return false;">Quản lý phòng</a></li>
                  <li><a href="#" onclick="navigateTo('feature-contract');return false;">Hợp đồng &amp; cọc</a></li>
                  <li><a href="#" onclick="navigateTo('feature-utilities');return false;">Điện nước &amp; dịch vụ</a></li>
                  <li><a href="#" onclick="navigateTo('feature-finance');return false;">Thu chi &amp; công nợ</a></li>
                  <li><a href="#" onclick="navigateTo('feature-dashboard');return false;">Dashboard &amp; báo cáo</a></li>
                  <li><a href="#" onclick="navigateTo('feature-security');return false;">Phân quyền &amp; bảo mật</a></li>
                </ul>
              </div>
              <div class="dp-footer-col">
                <h4>Giải pháp</h4>
                <ul>
                  <li><a href="#" onclick="navigateTo('solution-nhatro');return false;">Nhà trọ</a></li>
                  <li><a href="#" onclick="navigateTo('solution-homestay');return false;">Homestay</a></li>
                  <li><a href="#" onclick="navigateTo('solution-canhoden');return false;">Căn hộ dịch vụ</a></li>
                  <li><a href="#" onclick="navigateTo('solution-kytucxa');return false;">Ký túc xá</a></li>
                </ul>
              </div>
              <div class="dp-footer-col">
                <h4>Hỗ trợ</h4>
                <ul>
                  <li><a href="#">Blog</a></li>
                  <li><a href="#">Hướng dẫn sử dụng</a></li>
                  <li><a href="#" onclick="showContact();return false;">Liên hệ</a></li>
                  <li><a href="#">Chính sách bảo mật</a></li>
                  <li><a href="#">Điều khoản dịch vụ</a></li>
                </ul>
              </div>
            </div>
            <div class="dp-footer-bottom"><span>© 2025 StayCloud. Bảo lưu mọi quyền.</span></div>
          </div>
        </footer>`;
    }

    function renderContactPage() {
      document.getElementById('app-detail').innerHTML = `
        <div class="contact-hero">
          <div>
            <h1>Liên hệ</h1>
            <div class="contact-hero-line"></div>
          </div>
        </div>

        <div class="contact-form-section">
          <div class="contact-form-inner">
            <h2>Liên hệ với chúng tôi</h2>
            <form onsubmit="event.preventDefault();">
              <div class="contact-row">
                <div class="contact-field">
                  <label for="c-name">Họ và Tên</label>
                  <input id="c-name" name="name" type="text" placeholder="Nhập họ và tên của bạn" required>
                </div>
                <div class="contact-field">
                  <label for="c-phone">Số điện thoại</label>
                  <input id="c-phone" name="phone" type="tel" placeholder="Nhập số điện thoại" required pattern="^(0|[+]84)[0-9]{9,10}$" title="Vui lòng nhập số điện thoại hợp lệ (0xxxxxxxxx hoặc +84xxxxxxxxx)">
                </div>
              </div>
              <div class="contact-field">
                <label for="c-email">Email</label>
                <input id="c-email" name="email" type="email" placeholder="Nhập địa chỉ email" required>
              </div>
              <div class="contact-field">
                <label for="c-message">Lời nhắn</label>
                <textarea id="c-message" name="message" placeholder="Nhập lời nhắn của bạn..." required minlength="10"></textarea>
              </div>
              <button type="submit" class="contact-submit-btn">Gửi liên hệ</button>
            </form>
          </div>
        </div>

        <div class="contact-map-section">
          <div class="contact-map-inner">
            <div class="contact-map-address">
              <h3>Tầng 19 – Tòa nhà Saigon Trade Center<br>37 Tôn Đức Thắng – Phường Sài Gòn – TP. HCM</h3>
            </div>
            <div class="contact-map-embed">
              <iframe
                title="Bản đồ Saigon Trade Center"
                src="https://maps.google.com/maps?q=Saigon+Trade+Center,+37+Ton+Duc+Thang,+Quan+1,+Ho+Chi+Minh+City&output=embed&hl=vi&z=16"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>

        ${buildDpFooter()}
      `;
    }

    // ====== PRICING PAGE ======
    function showPricingPage() {
      document.body.classList.add('detail-mode');
      document.getElementById('app-detail').innerHTML = buildPricingPage();
      window.scrollTo({
        top: 0,
        behavior: 'instant'
      });
      // FAQ accordion
      document.querySelectorAll('.pfaq-item').forEach(item => {
        item.querySelector('.pfaq-q').addEventListener('click', () => {
          const isOpen = item.classList.contains('open');
          document.querySelectorAll('.pfaq-item.open').forEach(x => x.classList.remove('open'));
          if (!isOpen) item.classList.add('open');
        });
      });
      // Toggle monthly/yearly
      const tog = document.getElementById('billing-toggle');
      if (tog) {
        tog.addEventListener('change', () => {
          const yearly = tog.checked;
          document.querySelectorAll('.pricing-amount[data-monthly]').forEach(el => {
            const m = parseInt(el.dataset.monthly);
            const y = Math.round(m * 10 / 12 / 1000) * 1000;
            el.textContent = (yearly ? y : m).toLocaleString('vi-VN');
          });
          document.getElementById('billing-label-monthly').classList.toggle('active', !yearly);
          document.getElementById('billing-label-yearly').classList.toggle('active', yearly);
        });
      }
    }

    function buildPricingPage() {
      const check = `<span class="check"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1,6 4.5,9.5 11,2"/></svg></span>`;
      const dash = `<span class="check" style="background:rgba(0,0,0,0.04);color:#ccc;">—</span>`;

      return `
        <div class="pricing-hero">
          <div class="pricing-hero-inner">
            <h1>Bảng giá StayCloud</h1>
          </div>
        </div>

        <div class="pricing-section">
          <div class="pricing-inner">
            <h2 class="pricing-title">Lựa chọn gói phù hợp với quy mô của bạn</h2>

            <div class="pricing-cards">

              <!-- GÓI CƠ BẢN -->
              <div class="pricing-card">
                <div class="pricing-card-header">
                  <div class="pricing-tier">Gói Cơ Bản</div>
                  <div class="pricing-price">
                    <span class="pricing-amount" data-monthly="${SC_DATA.priceBasicRaw}">${SC_DATA.priceBasic}</span>
                    <span class="pricing-currency">đ</span>
                  </div>
                  <div class="pricing-period">/ tháng · tối đa 15 phòng</div>
                  <div class="pricing-rooms">Dành cho nhà trọ nhỏ, hộ kinh doanh cá thể</div>
                </div>
                <p class="pricing-card-desc">Bộ công cụ thiết yếu giúp bạn bắt đầu số hóa vận hành lưu trú nhanh chóng, tiết kiệm chi phí.</p>
                <ul class="pricing-features">
                  <li>${check} Quản lý tối đa 15 phòng</li>
                  <li>${check} Sơ đồ phòng trực quan</li>
                  <li>${check} Quản lý hợp đồng & tiền cọc</li>
                  <li>${check} Ghi nhận điện – nước – dịch vụ</li>
                  <li>${check} Thu chi & công nợ cơ bản</li>
                  <li>${check} 2 tài khoản nhân viên</li>
                  <li>${check} Hỗ trợ qua hotline & chat</li>
                  <li class="muted">${dash} Quản lý cư trú (tạm trú/vắng)</li>
                  <li class="muted">${dash} Báo cáo nâng cao & AI</li>
                  <li class="muted">${dash} Tích hợp thanh toán online</li>
                  <li class="muted">${dash} Quản lý đa cơ sở</li>
                </ul>
                <button class="pricing-btn pricing-btn-ghost" onclick="showRegistrationPage('Gói Cơ Bản')">Dùng thử miễn phí</button>
              </div>

              <!-- GÓI CHUYÊN NGHIỆP -->
              <div class="pricing-card featured">
                <div class="pricing-card-header">
                  <div class="pricing-tier">Gói Chuyên Nghiệp</div>
                  <div class="pricing-price">
                    <span class="pricing-amount" data-monthly="${SC_DATA.priceProRaw}">${SC_DATA.pricePro}</span>
                    <span class="pricing-currency">đ</span>
                  </div>
                  <div class="pricing-period">/ tháng · tối đa 60 phòng</div>
                  <div class="pricing-rooms">Dành cho homestay, căn hộ dịch vụ</div>
                </div>
                <p class="pricing-card-desc">Đầy đủ tính năng vận hành chuyên nghiệp – quản lý cư trú pháp lý, tích hợp thanh toán, báo cáo thông minh.</p>
                <ul class="pricing-features">
                  <li>${check} Quản lý tối đa 60 phòng</li>
                  <li>${check} Sơ đồ phòng nâng cao</li>
                  <li>${check} Hợp đồng điện tử & chữ ký số</li>
                  <li>${check} Điện – nước – dịch vụ tự động</li>
                  <li>${check} Thu chi, công nợ & xuất hóa đơn</li>
                  <li>${check} Không giới hạn tài khoản nhân viên</li>
                  <li>${check} Quản lý cư trú – tạm trú/tạm vắng</li>
                  <li>${check} Báo cáo vận hành & Dashboard</li>
                  <li>${check} Tích hợp VNPAY, MoMo, ZaloPay</li>
                  <li>${check} Hỗ trợ ưu tiên 24/7</li>
                  <li class="muted">${dash} Quản lý đa cơ sở</li>
                </ul>
                <button class="pricing-btn pricing-btn-primary" onclick="showRegistrationPage('Gói Chuyên Nghiệp')">Dùng thử miễn phí</button>
              </div>

              <!-- GÓI CAO CẤP -->
              <div class="pricing-card">
                <div class="pricing-card-header">
                  <div class="pricing-tier">Gói Cao Cấp</div>
                  <div class="pricing-price">
                    <span class="pricing-amount" data-monthly="${SC_DATA.pricePremiumRaw}">${SC_DATA.pricePremium}</span>
                    <span class="pricing-currency">đ</span>
                  </div>    
                  <div class="pricing-period">/ tháng · không giới hạn phòng</div>
                  <div class="pricing-rooms">Dành cho chuỗi cơ sở, ký túc xá lớn</div>
                </div>
                <p class="pricing-card-desc">Toàn bộ sức mạnh StayCloud – quản lý đa cơ sở, phân tích AI, tích hợp API và hỗ trợ triển khai tận nơi.</p>
                <ul class="pricing-features">
                  <li>${check} Không giới hạn số phòng</li>
                  <li>${check} Quản lý đa cơ sở (nhiều địa điểm)</li>
                  <li>${check} Toàn bộ tính năng Chuyên Nghiệp</li>
                  <li>${check} Phân tích kinh doanh thông minh AI</li>
                  <li>${check} Tích hợp kênh OTA (Booking, Agoda…)</li>
                  <li>${check} Tích hợp API mở (ERP, kế toán…)</li>
                  <li>${check} Phân quyền chi tiết đa cấp</li>
                  <li>${check} Báo cáo tùy chỉnh theo yêu cầu</li>
                  <li>${check} SLA cam kết uptime 99.9%</li>
                  <li>${check} Hỗ trợ triển khai & đào tạo tận nơi</li>
                  <li>${check} Account Manager riêng</li>
                </ul>
                <button class="pricing-btn pricing-btn-orange" onclick="showRegistrationPage('Gói Cao Cấp')">Dùng thử miễn phí</button>
              </div>

            </div>

            <p class="pricing-note">Bạn có hơn 60 phòng hoặc cần giải pháp riêng? <a href="#" onclick="showContact();return false;">Liên hệ tư vấn doanh nghiệp →</a></p>
          </div>
        </div>

        <!-- SO SÁNH TÍNH NĂNG -->
        <div class="pricing-compare">
          <div class="pricing-compare-inner">
            <h2>So sánh chi tiết các gói</h2>
            <table class="compare-table">
              <thead>
                <tr>
                  <th style="width:44%">Tính năng</th>
                  <th>Cơ Bản</th>
                  <th class="featured-col">Chuyên Nghiệp</th>
                  <th>Cao Cấp</th>
                </tr>
              </thead>
              <tbody>
                <tr class="cat-row"><td colspan="4">Quản lý phòng & tài sản</td></tr>
                <tr><td>Số phòng tối đa</td><td>15</td><td>60</td><td>Không giới hạn</td></tr>
                <tr><td>Sơ đồ phòng trực quan</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Quản lý đa cơ sở</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>

                <tr class="cat-row"><td colspan="4">Hợp đồng & cư trú</td></tr>
                <tr><td>Hợp đồng thuê phòng</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Hợp đồng điện tử & chữ ký số</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Quản lý tạm trú / tạm vắng</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Lịch sử cư trú & hồ sơ khách</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>

                <tr class="cat-row"><td colspan="4">Điện – nước – dịch vụ</td></tr>
                <tr><td>Ghi nhận chỉ số điện nước</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Tự động tính phí theo kỳ</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Thông báo đến ngày thanh toán</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>

                <tr class="cat-row"><td colspan="4">Tài chính & báo cáo</td></tr>
                <tr><td>Thu chi & công nợ</td><td class="check-yes">✓</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Xuất hóa đơn điện tử</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Dashboard vận hành</td><td class="check-yes">Cơ bản</td><td class="check-yes">Nâng cao</td><td class="check-yes">AI + tùy chỉnh</td></tr>
                <tr><td>Tích hợp thanh toán online</td><td class="check-no">—</td><td class="check-yes">✓</td><td class="check-yes">✓</td></tr>
                <tr><td>Tích hợp kênh OTA</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>
                <tr><td>Tích hợp API mở</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>

                <tr class="cat-row"><td colspan="4">Hỗ trợ & triển khai</td></tr>
                <tr><td>Số tài khoản nhân viên</td><td>2</td><td>Không giới hạn</td><td>Không giới hạn</td></tr>
                <tr><td>Hỗ trợ kỹ thuật</td><td>Chat & hotline</td><td>Ưu tiên 24/7</td><td>Account Manager</td></tr>
                <tr><td>Đào tạo & triển khai tận nơi</td><td class="check-no">—</td><td class="check-no">—</td><td class="check-yes">✓</td></tr>
                <tr><td>SLA uptime</td><td>99.5%</td><td>99.7%</td><td>99.9%</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        ${buildDpFooter()}
      `;
    }

    // ====== REGISTRATION PAGE ======
    function showRegistrationPage(plan) {
      document.body.classList.add('detail-mode');
      document.getElementById('app-detail').innerHTML = buildRegistrationPage(plan || '');
      window.scrollTo({
        top: 0,
        behavior: 'instant'
      });
    }

    function buildRegistrationPage(plan) {
      const partnerSVGs = [
        // Row 1
        [
          /* Google */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 38" aria-label="Google">
            <text font-family="Arial,sans-serif" font-size="29" font-weight="bold" y="30">
              <tspan fill="#4285F4">G</tspan><tspan fill="#EA4335">o</tspan><tspan fill="#FBBC05">o</tspan><tspan fill="#4285F4">g</tspan><tspan fill="#34A853">l</tspan><tspan fill="#EA4335">e</tspan>
            </text>
          </svg>`,
          /* Sun Group */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="Sun Group">
            <circle cx="24" cy="24" r="9" fill="#F5A623"/>
            <g stroke="#F5A623" stroke-width="2.5" stroke-linecap="round">
              <line x1="24" y1="5" x2="24" y2="11"/><line x1="24" y1="37" x2="24" y2="43"/>
              <line x1="5" y1="24" x2="11" y2="24"/><line x1="37" y1="24" x2="43" y2="24"/>
              <line x1="11" y1="11" x2="15.5" y2="15.5"/><line x1="32.5" y1="32.5" x2="37" y2="37"/>
              <line x1="37" y1="11" x2="32.5" y2="15.5"/><line x1="15.5" y1="32.5" x2="11" y2="37"/>
            </g>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#F5A623">
              <tspan x="50" y="20" font-size="12">SUN</tspan>
              <tspan x="50" y="34" font-size="12">GROUP</tspan>
            </text>
          </svg>`,
          /* TNG */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 44" aria-label="TNG">
            <text x="8" y="18" font-family="Arial,sans-serif" font-size="16" fill="#D4230A">✦</text>
            <text x="28" y="30" font-family="Arial,sans-serif" font-size="22" font-weight="900" fill="#222">TNG</text>
            <text x="85" y="18" font-family="Arial,sans-serif" font-size="9" fill="#555">®</text>
          </svg>`,
          /* TC Group */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="TC Group">
            <ellipse cx="22" cy="22" rx="20" ry="12" fill="none" stroke="#1B3A6B" stroke-width="3"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#1B3A6B">
              <tspan x="48" y="20" font-size="13">TC</tspan>
              <tspan x="48" y="35" font-size="11">GROUP</tspan>
            </text>
          </svg>`,
        ],
        // Row 2
        [
          /* Geleximco */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 44" aria-label="Geleximco">
            <rect x="2" y="8" width="28" height="28" rx="5" fill="#C8102E"/>
            <text x="5" y="27" font-family="Arial,sans-serif" font-size="18" font-weight="bold" fill="white">G</text>
            <text x="35" y="27" font-family="Arial,sans-serif" font-size="11" font-weight="bold" fill="#C8102E">GELEXIMCO</text>
          </svg>`,
          /* Nova Group */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="Nova Group">
            <circle cx="20" cy="22" r="16" fill="#1A5276"/>
            <text x="10" y="27" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="white">N</text>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#1A5276">
              <tspan x="42" y="20" font-size="13">NOVA</tspan>
              <tspan x="42" y="34" font-size="11">GROUP</tspan>
            </text>
          </svg>`,
          /* Sun World */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="Sun World">
            <circle cx="24" cy="24" r="9" fill="#FF6B00"/>
            <g stroke="#FF6B00" stroke-width="2.5" stroke-linecap="round">
              <line x1="24" y1="5" x2="24" y2="11"/><line x1="24" y1="37" x2="24" y2="43"/>
              <line x1="5" y1="24" x2="11" y2="24"/><line x1="37" y1="24" x2="43" y2="24"/>
              <line x1="11" y1="11" x2="15.5" y2="15.5"/><line x1="32.5" y1="32.5" x2="37" y2="37"/>
              <line x1="37" y1="11" x2="32.5" y2="15.5"/><line x1="15.5" y1="32.5" x2="11" y2="37"/>
            </g>
            <path d="M50 26 Q65 20 80 26 Q65 32 50 26Z" fill="#FF6B00" opacity="0.3"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#FF6B00">
              <tspan x="50" y="20" font-size="12">SUN</tspan>
              <tspan x="50" y="34" font-size="12">WORLD</tspan>
            </text>
          </svg>`,
          /* Vietnam Tourism (green emblem) */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 48" aria-label="Vietnam Tourism">
            <circle cx="24" cy="24" r="20" fill="none" stroke="#2E8B57" stroke-width="3"/>
            <circle cx="24" cy="24" r="14" fill="#2E8B57"/>
            <text x="17" y="28" font-family="Arial,sans-serif" font-size="11" font-weight="bold" fill="white">VN</text>
            <text x="50" y="20" font-family="Arial,sans-serif" font-size="9" fill="#2E8B57" font-weight="bold">DU LỊCH</text>
            <text x="50" y="32" font-family="Arial,sans-serif" font-size="9" fill="#2E8B57">VIỆT NAM</text>
          </svg>`,
        ],
        // Row 3
        [
          /* Dragon Ocean / Đồi Rồng Đồ Sơn */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="Dragon Ocean">
            <circle cx="22" cy="24" r="18" fill="#0077B6"/>
            <path d="M10 28 Q18 18 26 22 Q30 24 26 28 Q22 32 18 28Z" fill="#90E0EF" opacity="0.8"/>
            <path d="M14 32 Q22 26 28 30" stroke="white" stroke-width="1.5" fill="none"/>
            <text font-family="Arial,sans-serif" fill="#0077B6" font-size="8" font-weight="bold">
              <tspan x="46" y="18">ĐỒI RỒNG</tspan>
              <tspan x="46" y="28">ĐỒ SƠN</tspan>
              <tspan x="46" y="38" fill="#90E0EF">DRAGON OCEAN</tspan>
            </text>
          </svg>`,
          /* Asia Park */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 48" aria-label="Asia Park">
            <circle cx="22" cy="24" r="18" fill="none" stroke="#E63946" stroke-width="2.5"/>
            <circle cx="22" cy="24" r="4" fill="#E63946"/>
            <circle cx="14" cy="17" r="3" fill="#F4A261"/>
            <circle cx="30" cy="17" r="3" fill="#2A9D8F"/>
            <circle cx="30" cy="31" r="3" fill="#E9C46A"/>
            <circle cx="14" cy="31" r="3" fill="#264653"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#E63946">
              <tspan x="46" y="20" font-size="13">Asia</tspan>
              <tspan x="46" y="34" font-size="13">Park</tspan>
            </text>
          </svg>`,
          /* Baden Mountain */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 48" aria-label="Baden Mountain">
            <polygon points="22,8 8,36 36,36" fill="#8B6914"/>
            <polygon points="28,16 18,36 38,36" fill="#A0522D"/>
            <path d="M5 36 Q22 32 39 36" stroke="#6B8E23" stroke-width="2" fill="none"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#8B6914">
              <tspan x="44" y="22" font-size="13">BADEN</tspan>
              <tspan x="44" y="36" font-size="10">MOUNTAIN</tspan>
            </text>
          </svg>`,
          /* NovaWorld */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="NovaWorld">
            <circle cx="20" cy="22" r="16" fill="none" stroke="#1A5276" stroke-width="2.5"/>
            <ellipse cx="20" cy="22" rx="8" ry="16" fill="none" stroke="#1A5276" stroke-width="1.5"/>
            <line x1="4" y1="22" x2="36" y2="22" stroke="#1A5276" stroke-width="1.5"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#1A5276">
              <tspan x="42" y="20" font-size="11">Nova</tspan>
              <tspan x="42" y="34" font-size="11">World</tspan>
            </text>
          </svg>`,
        ],
        // Row 4
        [
          /* VNPAY QR */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="VNPAY QR">
            <rect x="4" y="4" width="18" height="18" rx="2" fill="none" stroke="#003087" stroke-width="2"/>
            <rect x="8" y="8" width="10" height="10" rx="1" fill="#003087"/>
            <rect x="4" y="26" width="18" height="18" rx="2" fill="none" stroke="#003087" stroke-width="2"/>
            <rect x="8" y="30" width="10" height="10" rx="1" fill="#003087"/>
            <rect x="26" y="4" width="18" height="18" rx="2" fill="none" stroke="#003087" stroke-width="2"/>
            <rect x="30" y="8" width="10" height="10" rx="1" fill="#003087"/>
            <rect x="26" y="26" width="5" height="5" fill="#003087"/>
            <rect x="33" y="26" width="5" height="5" fill="#003087"/>
            <rect x="26" y="33" width="5" height="5" fill="#003087"/>
            <rect x="33" y="33" width="11" height="11" rx="1" fill="none" stroke="#003087" stroke-width="1.5"/>
            <text x="50" y="20" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#003087">VNPAY</text>
            <text x="50" y="35" font-family="Arial,sans-serif" font-size="11" fill="#E30613">QR Scan to Pay</text>
          </svg>`,
          /* Napas */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 44" aria-label="Napas">
            <rect x="2" y="8" width="40" height="28" rx="4" fill="#003087"/>
            <rect x="10" y="12" width="12" height="20" rx="2" fill="#E30613"/>
            <rect x="24" y="12" width="12" height="20" rx="2" fill="#F5A623"/>
            <text x="48" y="28" font-family="Arial,sans-serif" font-size="18" font-weight="bold" fill="#003087">napas</text>
          </svg>`,
          /* MoMo */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 44" aria-label="MoMo">
            <circle cx="22" cy="22" r="20" fill="#A50064"/>
            <text x="8" y="28" font-family="Arial,sans-serif" font-size="16" font-weight="900" fill="white">mo</text>
            <text x="52" y="28" font-family="Arial,sans-serif" font-size="16" font-weight="900" fill="#A50064">Mo</text>
          </svg>`,
          /* Viettel Money */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="Viettel Money">
            <rect x="2" y="8" width="30" height="28" rx="5" fill="#E30613"/>
            <text x="6" y="27" font-family="Arial,sans-serif" font-size="10" font-weight="bold" fill="white">VTT</text>
            <text font-family="Arial,sans-serif" font-weight="bold">
              <tspan x="38" y="20" font-size="12" fill="#E30613">Viettel</tspan>
              <tspan x="38" y="34" font-size="11" fill="#333">Money</tspan>
            </text>
          </svg>`,
        ],
        // Row 5
        [
          /* MegaPay */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 44" aria-label="MegaPay">
            <polygon points="6,22 22,8 22,16 38,16 38,28 22,28 22,36" fill="#FF6B00"/>
            <text font-family="Arial,sans-serif" font-weight="bold">
              <tspan x="46" y="20" font-size="12" fill="#FF6B00">mega</tspan>
              <tspan x="46" y="34" font-size="12" fill="#333">Pay</tspan>
            </text>
          </svg>`,
          /* Da Nang Tourism / blue circle */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 48" aria-label="Da Nang Tourism">
            <circle cx="24" cy="24" r="20" fill="#1565C0"/>
            <path d="M12 28 Q24 16 36 28" stroke="white" stroke-width="2" fill="none"/>
            <path d="M12 32 Q24 22 36 32" stroke="#64B5F6" stroke-width="1.5" fill="none"/>
            <circle cx="24" cy="20" r="5" fill="white" opacity="0.9"/>
            <text x="50" y="20" font-family="Arial,sans-serif" font-size="9" font-weight="bold" fill="#1565C0">ĐÀ NẴNG</text>
            <text x="50" y="32" font-family="Arial,sans-serif" font-size="8" fill="#1565C0">TOURISM</text>
          </svg>`,
          /* Vietnam National Convention Center */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 48" aria-label="VNCC">
            <circle cx="22" cy="24" r="20" fill="#0D2B5E"/>
            <rect x="14" y="20" width="16" height="12" fill="none" stroke="white" stroke-width="1.5"/>
            <rect x="17" y="24" width="3" height="8" fill="white"/>
            <rect x="22" y="24" width="3" height="8" fill="white"/>
            <rect x="27" y="24" width="3" height="8" fill="white"/>
            <line x1="14" y1="20" x2="22" y2="14" stroke="white" stroke-width="1.5"/>
            <line x1="30" y1="20" x2="22" y2="14" stroke="white" stroke-width="1.5"/>
            <text x="48" y="20" font-family="Arial,sans-serif" font-size="8" font-weight="bold" fill="#0D2B5E">TRUNG TÂM</text>
            <text x="48" y="30" font-family="Arial,sans-serif" font-size="7" fill="#0D2B5E">HỘI NGHỊ QG</text>
          </svg>`,
          /* VTUT Travel */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="VTUT Travel">
            <circle cx="20" cy="22" r="16" fill="none" stroke="#006699" stroke-width="2"/>
            <ellipse cx="20" cy="22" rx="7" ry="16" fill="none" stroke="#006699" stroke-width="1.5"/>
            <line x1="4" y1="22" x2="36" y2="22" stroke="#006699" stroke-width="1.5"/>
            <line x1="20" y1="6" x2="20" y2="38" stroke="#006699" stroke-width="1.5"/>
            <text font-family="Arial,sans-serif" font-weight="bold" fill="#006699">
              <tspan x="42" y="20" font-size="13">VTUT</tspan>
              <tspan x="42" y="34" font-size="10">TRAVEL</tspan>
            </text>
          </svg>`,
        ],
        // Row 6
        [
          /* Du Lịch Tầm Nhìn Việt */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="Tam Nhin Viet">
            <circle cx="20" cy="24" r="16" fill="none" stroke="#E30613" stroke-width="2.5"/>
            <ellipse cx="20" cy="24" rx="10" ry="7" fill="#E30613"/>
            <circle cx="20" cy="24" r="4" fill="white"/>
            <circle cx="20" cy="24" r="2" fill="#E30613"/>
            <text font-family="Arial,sans-serif" fill="#E30613" font-size="8" font-weight="bold">
              <tspan x="42" y="17">DU LỊCH</tspan>
              <tspan x="42" y="27">TẦM NHÌN</tspan>
              <tspan x="42" y="37">VIỆT</tspan>
            </text>
          </svg>`,
          /* VTVC */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 44" aria-label="VTVC">
            <path d="M8 10 Q22 38 36 10" stroke="#006699" stroke-width="3" fill="none"/>
            <path d="M4 26 Q22 44 40 26" stroke="#0092D1" stroke-width="2" fill="none" opacity="0.5"/>
            <text x="48" y="28" font-family="Arial,sans-serif" font-size="18" font-weight="bold" fill="#006699">VTVC</text>
          </svg>`,
          /* Saigontourist */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 48" aria-label="Saigontourist">
            <rect x="2" y="8" width="30" height="32" rx="4" fill="#D4380D"/>
            <path d="M10 28 Q17 16 24 28" stroke="white" stroke-width="2" fill="none"/>
            <circle cx="17" cy="20" r="4" fill="white" opacity="0.85"/>
            <text x="38" y="20" font-family="Arial,sans-serif" font-size="9" font-weight="bold" fill="#D4380D">SAIGON</text>
            <text x="38" y="32" font-family="Arial,sans-serif" font-size="9" fill="#D4380D">TOURIST</text>
          </svg>`,
          /* Vietravel */
          `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 44" aria-label="Vietravel">
            <polygon points="8,36 20,8 32,36" fill="#003087"/>
            <polygon points="14,36 20,18 26,36" fill="#E30613"/>
            <text font-family="Arial,sans-serif" font-weight="bold">
              <tspan x="40" y="20" font-size="12" fill="#003087">Viet</tspan>
              <tspan x="40" y="34" font-size="12" fill="#E30613">travel</tspan>
            </text>
          </svg>`,
        ],
      ];
      const partnerHTML = partnerSVGs.map(row => {
        const items = row.map(svg => '<div class="reg-partner-item">' + svg + '</div>').join('');
        return '<div class="reg-partner-row">' + items + '</div>';
      }).join('');

      const planBadge = plan ?
        `<div class="reg-plan-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg> ${plan}</div>` :
        '';

      return `
        <div class="reg-section">
          <div class="reg-inner">

            <!-- FORM -->
            <div class="reg-form-card">
              <h2>Đăng ký dùng thử miễn phí</h2>
              <p>Điền thông tin bên dưới – chuyên viên StayCloud sẽ liên hệ hỗ trợ kích hoạt trong vòng 30 phút.</p>
              ${planBadge}
              <form onsubmit="handleRegSubmit(event)">
                <div class="reg-field">
                  <label for="reg-name">Họ và tên <span style="color:#DC2626">*</span></label>
                  <input id="reg-name" name="name" type="text" placeholder="Nhập họ và tên" required>
                </div>
                <div class="reg-field">
                  <label for="reg-phone">Số điện thoại <span style="color:#DC2626">*</span></label>
                  <input id="reg-phone" name="phone" type="tel" placeholder="0912 345 678" required pattern="^(0|[+]84)[0-9]{8,10}$" title="Vui lòng nhập số điện thoại hợp lệ">
                </div>
                <div class="reg-field">
                  <label for="reg-email">Email</label>
                  <input id="reg-email" name="email" type="email" placeholder="example@gmail.com">
                </div>
                <button type="submit" class="reg-submit-btn">Đăng ký dùng thử ngay</button>
              </form>
            </div>

            <!-- PARTNERS -->
            <div class="reg-partners">
              <h3>Đối tác & Khách hàng tiêu biểu</h3>
              <div class="reg-partner-list">${partnerHTML}</div>
            </div>

          </div>
        </div>

        ${buildDpFooter()}
      `;
    }

    function handleRegSubmit(e) {
      e.preventDefault();
      const btn = e.target.querySelector('.reg-submit-btn');
      btn.textContent = 'Đang gửi...';
      btn.disabled = true;
      setTimeout(() => {
        btn.textContent = 'Đăng ký thành công!';
        btn.style.background = 'linear-gradient(135deg,#059669,#047857)';
        e.target.reset();
        setTimeout(() => {
          btn.textContent = 'Đăng ký dùng thử ngay';
          btn.style.background = '';
          btn.disabled = false;
        }, 3000);
      }, 1200);
    }

    // Mobile menu logic
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    function closeMobileMenu() {
      hamburgerBtn.classList.remove('open');
      mobileMenu.classList.remove('open');
      document.body.style.overflow = '';
    }

    hamburgerBtn.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.contains('open');
      if (isOpen) {
        closeMobileMenu();
      } else {
        hamburgerBtn.classList.add('open');
        mobileMenu.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
    });

    function toggleMobileDropdown(id) {
      const item = document.getElementById(id);
      const isExpanded = item.classList.contains('expanded');
      // Close all
      document.querySelectorAll('.mobile-nav-item.expanded').forEach(el => el.classList.remove('expanded'));
      if (!isExpanded) item.classList.add('expanded');
    }

    // Wire up dropdown items for mobile menu to navigate
    document.addEventListener('DOMContentLoaded', () => {
      const navMap = {
        'Quản lý phòng & sơ đồ tòa nhà': 'feature-room',
        'Quản lý người thuê & hồ sơ cư trú': 'feature-tenant',
        'Quản lý hợp đồng & tiền cọc': 'feature-contract',
        'Quản lý điện nước & dịch vụ': 'feature-utilities',
        'Quản lý thu chi & công nợ': 'feature-finance',
        'Dashboard & báo cáo vận hành': 'feature-dashboard',
        'Phân quyền & bảo mật dữ liệu': 'feature-security',
        'Nhà trọ': 'solution-nhatro',
        'Homestay': 'solution-homestay',
        'Căn hộ dịch vụ': 'solution-canhoden',
        'Ký túc xá': 'solution-kytucxa',
      };

      document.querySelectorAll('.dropdown a, .mobile-dropdown a').forEach(a => {
        const text = a.textContent.trim().replace(/&amp;/g, '&');
        const key = navMap[text];
        if (key) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            closeMobileMenu();
            navigateTo(key);
          };
        }
      });

      // Wire up feat-cards in main
      const featLinks = {
        'feature-room-management.html': 'feature-room',
        'feature-tenant-profile.html': 'feature-tenant',
      };
      document.querySelectorAll('.feat-card[href]').forEach(a => {
        const href = a.getAttribute('href');
        const key = featLinks[href];
        if (key) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            navigateTo(key);
          };
        }
      });

      // Wire up sol-links
      document.querySelectorAll('.sol-link').forEach(a => {
        const text = a.textContent.trim();
        if (text.includes('nhà trọ')) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            navigateTo('solution-nhatro');
          };
        }
        if (text.includes('homestay')) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            navigateTo('solution-homestay');
          };
        }
        if (text.includes('căn hộ')) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            navigateTo('solution-canhoden');
          };
        }
        if (text.includes('ký túc')) {
          a.href = '#';
          a.onclick = (e) => {
            e.preventDefault();
            navigateTo('solution-kytucxa');
          };
        }
      });

      // Also wire feat-cards without href (contract, utilities, finance, dashboard, security)
      document.querySelectorAll('.feat-card:not([href])').forEach(card => {
        const title = card.querySelector('.feat-title');
        if (!title) return;
        const t = title.textContent.trim().replace(/&amp;/g, '&');
        const map2 = {
          'Quản lý hợp đồng & tiền cọc': 'feature-contract',
          'Quản lý điện nước & dịch vụ': 'feature-utilities',
          'Quản lý thu chi & công nợ': 'feature-finance',
          'Dashboard & báo cáo vận hành': 'feature-dashboard',
        };
        const k2 = map2[t];
        if (k2) {
          card.style.cursor = 'pointer';
          card.onclick = () => navigateTo(k2);
        }
      });

      // Wire "Xem chi tiết" button
      document.querySelectorAll('.feat-view a').forEach(a => {
        a.href = '#';
        if (a.classList.contains('trial-pill-cta')) {
          a.onclick = (e) => {
            e.preventDefault();
            showRegistrationPage();
          };
          return;
        }
        a.onclick = (e) => {
          e.preventDefault();
          navigateTo('feature-room');
        };
      });

      // Reveal observer
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
          if (e.isIntersecting) {
            setTimeout(() => e.target.classList.add('visible'), i * 55);
            obs.unobserve(e.target);
          }
        });
      }, {
        threshold: 0.08
      });
      document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
    });
  </script>

  <!-- Global Floating Actions -->
  <div class="global-float-btns">
    <!-- Messenger — đổi href thành link Messenger của bạn -->
    <a href="<?php echo esc_url($sc_messenger_url); ?>" target="_blank" class="global-float-messenger" title="Messenger">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="white">
        <path d="M12 0C5.374 0 0 4.975 0 11.111c0 3.497 1.745 6.616 4.472 8.652V24l4.086-2.242c1.09.301 2.246.464 3.442.464 6.626 0 12-4.974 12-11.111C24 4.975 18.626 0 12 0zm1.194 14.963l-3.055-3.26-5.963 3.26L10.732 8l3.131 3.259L19.752 8l-6.558 6.963z" />
      </svg>
    </a>
    <a href="<?php echo esc_url($sc_zalo_url); ?>" target="_blank" class="global-float-zalo" title="Zalo">
      <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="48" height="48" viewBox="0,0,256,256">
        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
          <g transform="scale(5.33333,5.33333)">
            <path d="M15,36v-29.173l-1.211,-0.811c-5.149,2.067 -8.789,7.096 -8.789,12.984v10c0,7.732 6.268,14 14,14h10c4.722,0 8.883,-2.348 11.417,-5.931v-1.069z" fill="#ffffff"></path>
            <path d="M29,5h-10c-1.845,0 -3.601,0.366 -5.214,1.014c-3.333,3.236 -5.786,8.514 -5.786,12.986c0,6.771 0.936,10.735 3.712,14.607c0.216,0.301 0.357,0.653 0.376,1.022c0.043,0.835 -0.129,2.365 -1.634,3.742c-0.162,0.148 -0.059,0.419 0.16,0.428c0.942,0.041 2.843,-0.014 4.797,-0.877c0.557,-0.246 1.191,-0.203 1.729,0.083c3.313,1.759 7.193,1.995 10.86,1.995c4.676,0 9.339,-1.04 12.417,-2.916c1.621,-2.285 2.583,-5.07 2.583,-8.084v-10c0,-7.732 -6.268,-14 -14,-14z" fill="#0088ff"></path>
            <path d="M36.75,27c-2.067,0 -3.75,-1.683 -3.75,-3.75c0,-2.067 1.683,-3.75 3.75,-3.75c2.067,0 3.75,1.683 3.75,3.75c0,2.067 -1.683,3.75 -3.75,3.75zM36.75,21c-1.24,0 -2.25,1.01 -2.25,2.25c0,1.24 1.01,2.25 2.25,2.25c1.24,0 2.25,-1.01 2.25,-2.25c0,-1.24 -1.01,-2.25 -2.25,-2.25z" fill="#ffffff"></path>
            <path d="M31.5,27h-1c-0.276,0 -0.5,-0.224 -0.5,-0.5v-8.5h1.5z" fill="#ffffff"></path>
            <path d="M27,19.75v0.519c-0.629,-0.476 -1.403,-0.769 -2.25,-0.769c-2.067,0 -3.75,1.683 -3.75,3.75c0,2.067 1.683,3.75 3.75,3.75c0.847,0 1.621,-0.293 2.25,-0.769v0.269c0,0.276 0.224,0.5 0.5,0.5h1v-7.25zM24.75,25.5c-1.24,0 -2.25,-1.01 -2.25,-2.25c0,-1.24 1.01,-2.25 2.25,-2.25c1.24,0 2.25,1.01 2.25,2.25c0,1.24 -1.01,2.25 -2.25,2.25z" fill="#ffffff"></path>
            <path d="M21.25,18h-8v1.5h5.321l-5.571,6.5h0.026c-0.163,0.211 -0.276,0.463 -0.276,0.75v0.25h7.5c0.276,0 0.5,-0.224 0.5,-0.5v-1h-5.321l5.571,-6.5h-0.026c0.163,-0.211 0.276,-0.463 0.276,-0.75z" fill="#ffffff"></path>
          </g>
        </g>
      </svg>
    </a>
    <a href="tel:<?php echo esc_attr($sc_hotline_href); ?>" class="global-float-phone" title="Hotline">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
      </svg>
    </a>
  </div>

  <script>
    (function syncFooterLogo() {
      function doSync() {
        // Use SCF logo if configured, else fallback to embedded base64 nav img
        var scLogo = (typeof SC_DATA !== 'undefined' && SC_DATA.logo) ? SC_DATA.logo : '';
        var navImg = document.getElementById('nav-logo-img');
        var src = scLogo || ((navImg || {}).src) || '';
        if (!src) return;
        if (scLogo && navImg) navImg.src = scLogo;
        var staticLogo = document.getElementById('footer-logo-img');
        if (staticLogo) staticLogo.src = src;
        document.querySelectorAll('.dp-footer-logo-img').forEach(function(el) {
          el.src = src;
        });
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', doSync);
      } else {
        doSync();
      }
      const obs = new MutationObserver(doSync);
      obs.observe(document.body, {
        childList: true,
        subtree: true
      });
    })();
  </script>

  <?php
  // Filtered wp_footer(): strip WP CSS/JS, keep form plugin scripts
  ob_start();
  wp_footer();
  $wp_footer_out = ob_get_clean();
  $wp_footer_out = preg_replace('/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wp_footer_out);
  $keep_kw = array('rocket', 'lazyload', 'wpcf7', 'contact-form-7', 'wp-i18n', 'wp-hooks', 'wp-polyfill', 'fluentform', 'wpforms');
  $wp_footer_out = preg_replace_callback(
    '/<script\\b[^>]*>.*?<\\/script>/si',
    function ($m) use ($keep_kw) {
      foreach ($keep_kw as $k) {
        if (stripos($m[0], $k) !== false) {
          return $m[0];
        }
      }
      return '';
    },
    $wp_footer_out
  );
  echo $wp_footer_out;
  ?>
</body>

</html>